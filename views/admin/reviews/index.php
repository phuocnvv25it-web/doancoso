<?php
use App\Helpers\Format;
use App\Helpers\Session;
use App\Helpers\Url;
?>

<div class="admin-card" style="margin-bottom:20px;">
  <div class="admin-card-header">
    <h3 class="admin-card-title"><i class="fa-solid fa-star" style="color:#f59e0b"></i> Đánh Giá Sản Phẩm (<?= number_format($totalReviews) ?>)</h3>
  </div>
  <div class="admin-card-body">
    <form method="GET" action="<?= Url::to('admin/reviews') ?>" class="admin-review-filters">
      <input class="form-control" type="search" name="q" value="<?= htmlspecialchars($filters['search']) ?>" placeholder="Tìm khách hàng, email, sản phẩm...">
      <select class="form-control" name="rating">
        <option value="0">Tất cả số sao</option>
        <?php for ($star = 5; $star >= 1; $star--): ?><option value="<?= $star ?>" <?= (int)$filters['rating'] === $star ? 'selected' : '' ?>><?= $star ?> sao</option><?php endfor; ?>
      </select>
      <select class="form-control" name="status">
        <option value="">Mọi trạng thái</option>
        <option value="visible" <?= $filters['status'] === 'visible' ? 'selected' : '' ?>>Đang hiển thị</option>
        <option value="hidden" <?= $filters['status'] === 'hidden' ? 'selected' : '' ?>>Đang ẩn</option>
      </select>
      <select class="form-control" name="product_id">
        <option value="0">Tất cả sản phẩm</option>
        <?php foreach ($products as $product): ?><option value="<?= (int)$product['id'] ?>" <?= (int)$filters['product_id'] === (int)$product['id'] ? 'selected' : '' ?>><?= htmlspecialchars($product['name']) ?></option><?php endforeach; ?>
      </select>
      <button class="btn btn-primary" type="submit"><i class="fa-solid fa-filter"></i> Lọc</button>
      <a class="btn btn-outline" href="<?= Url::to('admin/reviews') ?>">Xóa lọc</a>
    </form>
  </div>
</div>

<?php if (!empty($reviews)): ?>
  <?php foreach ($reviews as $review): ?>
    <article class="admin-card admin-review-card" id="review-<?= (int)$review['id'] ?>">
      <div class="admin-card-header">
        <div>
          <h3 class="admin-card-title"><?= htmlspecialchars($review['product_name'] ?? 'Sản phẩm đã xóa') ?></h3>
          <small><?= htmlspecialchars($review['user_name']) ?> · <?= htmlspecialchars($review['user_email']) ?> · <?= Format::datetime($review['created_at']) ?></small>
        </div>
        <div class="admin-review-stars" aria-label="<?= (int)$review['rating'] ?> sao"><?= str_repeat('★', (int)$review['rating']) . str_repeat('☆', 5 - (int)$review['rating']) ?></div>
      </div>
      <div class="admin-card-body">
        <p class="admin-review-comment"><?= $review['comment'] !== null && $review['comment'] !== '' ? nl2br(htmlspecialchars($review['comment'])) : 'Khách hàng không để lại nội dung.' ?></p>
        <?php if (!empty($review['media'])): ?>
          <div class="admin-review-media">
            <?php foreach ($review['media'] as $media): $mediaUrl = Url::upload($media['file_path'], 'reviews'); ?>
              <?php if ($media['media_type'] === 'image'): ?><a href="<?= htmlspecialchars($mediaUrl) ?>" target="_blank" rel="noopener"><img src="<?= htmlspecialchars($mediaUrl) ?>" alt="Ảnh khách gửi" loading="lazy"></a>
              <?php else: ?><video controls preload="metadata"><source src="<?= htmlspecialchars($mediaUrl) ?>" type="<?= strtolower(pathinfo($media['file_path'], PATHINFO_EXTENSION)) === 'webm' ? 'video/webm' : 'video/mp4' ?>">Trình duyệt không hỗ trợ video.</video><?php endif; ?>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
        <form method="POST" action="<?= Url::to('admin/reviews/reply/' . (int)$review['id']) ?>" class="admin-review-reply-form">
          <input type="hidden" name="_csrf_token" value="<?= Session::csrfToken() ?>">
          <label class="form-label" for="reply-<?= (int)$review['id'] ?>">Phản hồi của cửa hàng (tối đa 2.000 ký tự)</label>
          <textarea class="form-control" id="reply-<?= (int)$review['id'] ?>" name="admin_reply" rows="2" maxlength="2000" placeholder="Nhập phản hồi hiển thị công khai..."><?= htmlspecialchars($review['admin_reply'] ?? '') ?></textarea>
          <button class="btn btn-sm btn-primary" type="submit"><i class="fa-solid fa-reply"></i> Lưu phản hồi</button>
        </form>
        <div class="admin-review-actions">
          <form method="POST" action="<?= Url::to('admin/reviews/status/' . (int)$review['id']) ?>">
            <input type="hidden" name="_csrf_token" value="<?= Session::csrfToken() ?>">
            <input type="hidden" name="status" value="<?= $review['status'] === 'visible' ? 'hidden' : 'visible' ?>">
            <button class="btn btn-sm btn-outline" type="submit"><i class="fa-solid fa-eye-slash"></i> <?= $review['status'] === 'visible' ? 'Ẩn đánh giá' : 'Hiện đánh giá' ?></button>
          </form>
          <span class="badge <?= $review['status'] === 'visible' ? 'in-stock' : 'out-of-stock' ?>"><?= $review['status'] === 'visible' ? 'Đang hiển thị' : 'Đang ẩn' ?></span>
          <form method="POST" action="<?= Url::to('admin/reviews/delete/' . (int)$review['id']) ?>" data-confirm="Xóa đánh giá và toàn bộ tệp đính kèm?">
            <input type="hidden" name="_csrf_token" value="<?= Session::csrfToken() ?>">
            <button class="btn btn-sm btn-danger" type="submit"><i class="fa-solid fa-trash"></i> Xóa</button>
          </form>
        </div>
      </div>
    </article>
  <?php endforeach; ?>
  <?php if ($totalPages > 1): ?>
    <nav class="admin-pagination">
      <?php for ($pageNo = 1; $pageNo <= $totalPages; $pageNo++): $query = array_filter(['q' => $filters['search'] ?: null, 'rating' => $filters['rating'] ?: null, 'status' => $filters['status'] ?: null, 'product_id' => $filters['product_id'] ?: null, 'page' => $pageNo]); ?>
        <a class="<?= $page === $pageNo ? 'active' : '' ?>" href="<?= Url::to('admin/reviews', $query) ?>"><?= $pageNo ?></a>
      <?php endfor; ?>
    </nav>
  <?php endif; ?>
<?php else: ?>
  <div class="admin-card"><div class="admin-card-body" style="text-align:center;padding:36px;color:#64748b">Chưa có đánh giá nào khớp với bộ lọc.</div></div>
<?php endif; ?>
