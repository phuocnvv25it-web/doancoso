<?php
namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Helpers\Session;
use App\Helpers\Upload;
use App\Helpers\Url;
use App\Middleware\AdminMiddleware;
use App\Models\Product;
use App\Models\Review;
use Throwable;

class ReviewController extends Controller
{
    private Review $reviewModel;

    public function __construct()
    {
        parent::__construct();
        AdminMiddleware::handle();
        $this->reviewModel = new Review();
    }

    public function index(): void
    {
        $filters = [
            'rating' => (int)($_GET['rating'] ?? 0),
            'status' => in_array($_GET['status'] ?? '', ['visible', 'hidden'], true) ? $_GET['status'] : '',
            'product_id' => (int)($_GET['product_id'] ?? 0),
            'search' => trim((string)($_GET['q'] ?? '')),
        ];
        $page = max(1, (int)($_GET['page'] ?? 1));
        $limit = 12;
        $reviews = $this->reviewModel->getAdminReviews($filters, $limit, ($page - 1) * $limit);
        $total = $this->reviewModel->countAdminReviews($filters);
        $products = (new Product())->getFilteredProducts(['include_inactive' => true], 1000, 0);

        $this->render('admin.reviews.index', [
            'pageTitle' => 'Quản Lý Đánh Giá - DaNang PC Admin',
            'reviews' => $reviews,
            'filters' => $filters,
            'products' => $products,
            'page' => $page,
            'totalPages' => max(1, (int)ceil($total / $limit)),
            'totalReviews' => $total,
        ], 'admin');
    }

    public function updateStatus(string $id): void
    {
        $this->validateCsrf();
        $reviewId = (int)$id;
        $status = (string)($_POST['status'] ?? '');
        if ($reviewId <= 0 || !$this->reviewModel->setStatus($reviewId, $status)) {
            Session::setFlash('error', 'Không thể cập nhật trạng thái đánh giá.');
        } else {
            Session::setFlash('success', $status === 'hidden' ? 'Đã ẩn đánh giá.' : 'Đã hiển thị đánh giá.');
        }
        Url::redirect('admin/reviews#review-' . $reviewId);
    }

    public function reply(string $id): void
    {
        $this->validateCsrf();
        $reviewId = (int)$id;
        $reply = trim((string)($_POST['admin_reply'] ?? ''));
        $length = function_exists('mb_strlen') ? mb_strlen($reply, 'UTF-8') : preg_match_all('/./us', $reply);
        if ($reviewId <= 0 || $length > 2000) {
            Session::setFlash('error', 'Phản hồi không hợp lệ hoặc dài quá 2.000 ký tự.');
        } elseif (!$this->reviewModel->setAdminReply($reviewId, $reply !== '' ? $reply : null)) {
            Session::setFlash('error', 'Không thể lưu phản hồi đánh giá.');
        } else {
            Session::setFlash('success', 'Đã lưu phản hồi của cửa hàng.');
        }
        Url::redirect('admin/reviews#review-' . $reviewId);
    }

    public function delete(string $id): void
    {
        $this->validateCsrf();
        $reviewId = (int)$id;
        if ($reviewId <= 0 || !$this->reviewModel->getReview($reviewId)) {
            Session::setFlash('error', 'Đánh giá không tồn tại.');
            Url::redirect('admin/reviews');
            return;
        }
        try {
            foreach ($this->reviewModel->deleteReview($reviewId) as $filename) Upload::delete($filename, 'reviews');
            Session::setFlash('success', 'Đã xóa đánh giá và các tệp đính kèm.');
        } catch (Throwable $e) {
            Session::setFlash('error', 'Không thể xóa đánh giá lúc này.');
        }
        Url::redirect('admin/reviews');
    }
}
