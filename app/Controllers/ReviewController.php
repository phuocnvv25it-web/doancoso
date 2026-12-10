<?php
namespace App\Controllers;

use App\Helpers\Auth;
use App\Helpers\Session;
use App\Helpers\Upload;
use App\Helpers\Url;
use App\Middleware\AuthMiddleware;
use App\Models\Product;
use App\Models\Review;
use RuntimeException;
use Throwable;

class ReviewController extends Controller
{
    private Review $reviewModel;

    public function __construct()
    {
        parent::__construct();
        AuthMiddleware::handle();
        $this->reviewModel = new Review();
    }

    public function store(): void
    {
        if ($this->rejectOversizedRequest()) return;
        $this->validateCsrf();

        $productId = filter_var($_POST['product_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $orderItemId = filter_var($_POST['order_item_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $rating = filter_var($_POST['rating'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 5]]);
        $comment = trim((string)($_POST['comment'] ?? ''));
        if ($productId === false || $orderItemId === false || $rating === false || $this->textLength($comment) > 1000) {
            $this->flashAndReturn('Vui lòng chọn từ 1 đến 5 sao; nhận xét tối đa 1.000 ký tự.', (int)$productId);
            return;
        }

        $eligibleItem = $this->reviewModel->canReview((int)Auth::id(), (int)$productId);
        if (!$eligibleItem || (int)$eligibleItem['order_item_id'] !== (int)$orderItemId) {
            $this->flashAndReturn('Chỉ khách đã mua sản phẩm trong đơn hàng hoàn thành mới có thể đánh giá.', (int)$productId);
            return;
        }

        $savedFiles = [];
        try {
            $media = $this->saveReviewMedia($savedFiles);
            $this->reviewModel->createReview((int)Auth::id(), (int)$orderItemId, (int)$rating, $comment !== '' ? $comment : null, $media);
            Session::setFlash('success', 'Cảm ơn bạn đã gửi đánh giá sản phẩm!');
            $this->redirectToProduct((int)$productId);
        } catch (Throwable $e) {
            foreach ($savedFiles as $filename) Upload::delete($filename, 'reviews');
            Session::setFlash('error', $e instanceof RuntimeException ? $e->getMessage() : 'Chưa thể lưu đánh giá. Vui lòng thử lại.');
            $this->redirectToProduct((int)$productId);
        }
    }

    public function update(string $id): void
    {
        if ($this->rejectOversizedRequest()) return;
        $this->validateCsrf();
        $reviewId = filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $rating = filter_var($_POST['rating'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 5]]);
        $comment = trim((string)($_POST['comment'] ?? ''));
        $review = $reviewId ? $this->reviewModel->getReview((int)$reviewId) : null;
        if (!$review || (int)$review['user_id'] !== (int)Auth::id()) {
            Session::setFlash('error', 'Đánh giá không tồn tại hoặc không thuộc tài khoản của bạn.');
            Url::redirect('products');
            return;
        }
        if ($rating === false || $this->textLength($comment) > 1000) {
            Session::setFlash('error', 'Vui lòng chọn từ 1 đến 5 sao; nhận xét tối đa 1.000 ký tự.');
            $this->redirectToProduct((int)$review['product_id']);
            return;
        }

        $savedFiles = [];
        try {
            $media = $this->saveReviewMedia($savedFiles);
            $oldFiles = $this->reviewModel->updateOwnReview((int)$reviewId, (int)Auth::id(), (int)$rating, $comment !== '' ? $comment : null, $media);
            foreach ($oldFiles as $filename) Upload::delete($filename, 'reviews');
            Session::setFlash('success', 'Đánh giá của bạn đã được cập nhật.');
        } catch (Throwable $e) {
            foreach ($savedFiles as $filename) Upload::delete($filename, 'reviews');
            Session::setFlash('error', $e instanceof RuntimeException ? $e->getMessage() : 'Chưa thể cập nhật đánh giá. Vui lòng thử lại.');
        }
        $this->redirectToProduct((int)$review['product_id']);
    }

    public function delete(string $id): void
    {
        $this->validateCsrf();
        $reviewId = filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($reviewId === false) {
            Session::setFlash('error', 'Đánh giá không hợp lệ.');
            Url::redirect('products');
            return;
        }

        $review = $this->reviewModel->getReview((int)$reviewId);
        if (!$review || (int)$review['user_id'] !== (int)Auth::id()) {
            Session::setFlash('error', 'Đánh giá không tồn tại hoặc không thuộc tài khoản của bạn.');
            Url::redirect('products');
            return;
        }

        try {
            $files = $this->reviewModel->deleteOwnReview((int)$reviewId, (int)Auth::id());
            foreach ($files as $filename) Upload::delete($filename, 'reviews');
            Session::setFlash('success', 'Đã xóa đánh giá của bạn.');
        } catch (Throwable $e) {
            Session::setFlash('error', 'Chưa thể xóa đánh giá. Vui lòng thử lại.');
        }
        $this->redirectToProduct((int)$review['product_id']);
    }

    private function saveReviewMedia(array &$savedFiles): array
    {
        $media = [];
        $imageFiles = $this->normalizeFiles($_FILES['images'] ?? null);
        $selectedImages = array_values(array_filter($imageFiles, static fn(array $file): bool => (int)($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE));
        if (count($selectedImages) > 5) throw new RuntimeException('Mỗi đánh giá chỉ được đính kèm tối đa 5 ảnh.');

        foreach ($selectedImages as $file) {
            $filename = Upload::store($file, 'reviews', ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'], 5 * 1024 * 1024, 'review');
            $savedFiles[] = $filename;
            $media[] = ['file_path' => $filename, 'media_type' => 'image'];
        }

        if (!empty($_FILES['video']) && (int)($_FILES['video']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            $filename = Upload::store($_FILES['video'], 'reviews', ['video/mp4' => 'mp4', 'video/webm' => 'webm'], 30 * 1024 * 1024, 'review_video');
            $savedFiles[] = $filename;
            $media[] = ['file_path' => $filename, 'media_type' => 'video'];
        }
        return $media;
    }

    private function normalizeFiles(mixed $files): array
    {
        if (!is_array($files) || !isset($files['name']) || !is_array($files['name'])) return [];
        $normalized = [];
        foreach ($files['name'] as $index => $name) {
            $normalized[] = [
                'name' => $name,
                'type' => $files['type'][$index] ?? '',
                'tmp_name' => $files['tmp_name'][$index] ?? '',
                'error' => $files['error'][$index] ?? UPLOAD_ERR_NO_FILE,
                'size' => $files['size'][$index] ?? 0,
            ];
        }
        return $normalized;
    }

    private function rejectOversizedRequest(): bool
    {
        if (!Upload::requestExceedsPostMaxSize()) return false;
        Session::setFlash('error', 'Tổng dung lượng tải lên vượt quá post_max_size của PHP. Hãy tăng post_max_size trong php.ini rồi khởi động lại máy chủ.');
        Url::back();
        return true;
    }

    private function flashAndReturn(string $message, int $productId): void
    {
        Session::setFlash('error', $message);
        $this->redirectToProduct($productId);
    }

    private function redirectToProduct(int $productId): void
    {
        $product = $productId > 0 ? (new Product())->findById($productId) : null;
        Url::redirect($product ? 'product/' . rawurlencode($product['slug']) . '#reviews' : 'products');
    }

    private function textLength(string $text): int
    {
        return function_exists('mb_strlen') ? mb_strlen($text, 'UTF-8') : preg_match_all('/./us', $text);
    }
}
