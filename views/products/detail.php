<?php
use App\Helpers\Format;
use App\Helpers\Session;
use App\Helpers\Url;

$isDiscounted = ($product['sale_price'] > 0 && $product['sale_price'] < $product['price']);
$currentPrice = $isDiscounted ? $product['sale_price'] : $product['price'];
$discountPct  = $isDiscounted ? Format::discountPercent($product['price'], $product['sale_price']) : null;
$inStock      = ($product['stock_quantity'] > 0);
$csrfToken    = Session::csrfToken();
?>

<div class="container">
  <!-- Breadcrumbs -->
  <div style="margin: 20px 0 10px; font-size: 0.85rem; color: #64748b;">
    <a href="<?= Url::to('/') ?>"><i class="fa-solid fa-house"></i> Trang Chủ</a>
    <span style="margin: 0 6px;">/</span>
    <a href="<?= Url::to('products', ['category' => $product['category_slug']]) ?>"><?= htmlspecialchars($product['category_name']) ?></a>
    <span style="margin: 0 6px;">/</span>
    <span style="color: #0f172a; font-weight: 600;"><?= htmlspecialchars($product['name']) ?></span>
  </div>

  <!-- Product Main Info Card -->
  <div class="product-detail-layout">
    <!-- Gallery -->
    <div class="detail-gallery">
      <div class="main-image">
        <img 
          src="<?= Url::upload($product['thumbnail'], 'products') ?>" 
          alt="<?= htmlspecialchars($product['name']) ?>" 
          id="detail-main-img" 
        />
      </div>
      <?php if (count($galleryImages ?? []) > 1): ?>
        <div class="product-gallery-thumbnails" aria-label="Ảnh sản phẩm">
          <?php foreach ($galleryImages as $index => $image): ?>
            <button type="button" class="product-gallery-thumb <?= $index === 0 ? 'active' : '' ?>" data-product-gallery-thumb data-gallery-src="<?= htmlspecialchars(Url::upload($image['image_url'], 'products')) ?>" aria-label="Xem ảnh <?= $index + 1 ?>">
              <img src="<?= Url::upload($image['image_url'], 'products') ?>" alt="<?= htmlspecialchars($product['name']) ?> - ảnh <?= $index + 1 ?>">
            </button>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
      <div style="font-size: 0.8rem; color: #94a3b8; text-align: center;">
        <i class="fa-solid fa-camera"></i> Hình ảnh thực tế linh kiện chính hãng DaNang PC
      </div>
    </div>

    <!-- Product Purchasing Info -->
    <div class="detail-info">
      <h1><?= htmlspecialchars($product['name']) ?></h1>

      <div class="detail-meta">
        <span>Mã SP (SKU): <strong><?= htmlspecialchars($product['sku']) ?></strong></span>
        <span>Thương hiệu: <strong><?= htmlspecialchars($product['brand_name'] ?: 'Chính Hãng') ?></strong></span>
        <span>Danh mục: <strong><?= htmlspecialchars($product['category_name']) ?></strong></span>
        <span>Lượt xem: <?= number_format($product['view_count']) ?></span>
      </div>

      <!-- Pricing Box -->
      <div class="detail-price-box">
        <span class="detail-price-current"><?= Format::currency($currentPrice) ?></span>
        <?php if ($isDiscounted): ?>
          <span class="detail-price-original"><?= Format::currency($product['price']) ?></span>
          <span class="badge badge-discount" style="font-size: 0.85rem; padding: 4px 10px;">
            Tiết kiệm <?= $discountPct ?>%
          </span>
        <?php endif; ?>
      </div>

      <!-- Stock Status -->
      <div class="detail-stock-status">
        <span style="font-weight: 600; margin-right: 8px;">Tình trạng:</span>
        <?php if ($inStock): ?>
          <span class="badge in-stock" style="font-size: 0.85rem; padding: 4px 10px;">
            <i class="fa-solid fa-circle-check"></i> Còn hàng (Kho: <?= $product['stock_quantity'] ?> sản phẩm)
          </span>
        <?php else: ?>
          <span class="badge out-of-stock" style="font-size: 0.85rem; padding: 4px 10px;">
            <i class="fa-solid fa-circle-xmark"></i> Tạm hết hàng
          </span>
        <?php endif; ?>
      </div>

      <!-- Short Description -->
      <?php if (!empty($product['short_description'])): ?>
        <div style="margin-bottom: 24px; color: #475569; font-size: 0.95rem; line-height: 1.6;">
          <?= nl2br(htmlspecialchars($product['short_description'])) ?>
        </div>
      <?php endif; ?>

      <!-- Purchase Form -->
      <?php if ($inStock): ?>
        <form action="<?= Url::to('cart/add') ?>" method="POST">
          <input type="hidden" name="_csrf_token" value="<?= $csrfToken ?>">
          <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
          <input type="hidden" name="product_slug" value="<?= htmlspecialchars($product['slug']) ?>">

          <div class="quantity-control">
            <span style="font-weight: 600; font-size: 0.95rem;">Số lượng:</span>
            <div class="qty-input-wrap">
              <button type="button" class="qty-btn" data-action="minus">-</button>
              <input 
                type="number" 
                name="quantity" 
                class="qty-input" 
                value="1" 
                min="1" 
                max="<?= $product['stock_quantity'] ?>" 
                readonly
              />
              <button type="button" class="qty-btn" data-action="plus">+</button>
            </div>
            <span style="font-size: 0.85rem; color: #64748b;">(Tối đa <?= $product['stock_quantity'] ?> món)</span>
          </div>

          <div style="display: flex; gap: 14px; margin-top: 10px; flex-wrap: wrap;">
            <button type="submit" class="btn btn-primary" style="flex: 1; padding: 14px 20px; font-size: 1rem;">
              <i class="fa-solid fa-cart-shopping"></i> Thêm Vào Giỏ Hàng
            </button>
            <button type="submit" formaction="<?= Url::to('checkout/buy-now') ?>" class="btn btn-buy-now" style="flex: 1; padding: 14px 20px; font-size: 1rem;">
              <i class="fa-solid fa-bolt"></i> Mua Ngay
            </button>
          </div>
        </form>
      <?php else: ?>
        <div style="background-color: #fef2f2; border: 1px solid #fecaca; border-radius: 8px; padding: 16px; color: #991b1b; margin-top: 10px;">
          <i class="fa-solid fa-bell"></i> Sản phẩm hiện đang tạm hết hàng tại kho Đà Nẵng. Quý khách vui lòng liên hệ hotline <strong><?= htmlspecialchars($siteSettings['store_phone'] ?? '0905.123.456') ?></strong> để đặt trước linh kiện.
        </div>
      <?php endif; ?>

      <!-- Commitment Badges -->
      <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px; margin-top: 24px; padding-top: 20px; border-top: 1px solid #e2e8f0; font-size: 0.85rem; color: #475569;">
        <div><i class="fa-solid fa-truck-fast" style="color: #2563eb; margin-right: 6px;"></i> Giao hàng hỏa tốc trong ngày tại Đà Nẵng</div>
        <div><i class="fa-solid fa-shield-check" style="color: #16a34a; margin-right: 6px;"></i> Bảo hành chính hãng 100% linh kiện</div>
        <div><i class="fa-solid fa-arrows-rotate" style="color: #d97706; margin-right: 6px;"></i> Lỗi 1 đổi 1 trong 30 ngày đầu</div>
        <div><i class="fa-solid fa-wrench" style="color: #0284c7; margin-right: 6px;"></i> Hỗ trợ kỹ thuật &amp; tra keo miễn phí</div>
      </div>
    </div>
  </div>

  <!-- Specifications & Description Tabs/Cards -->
  <div style="display: grid; grid-template-columns: 1fr 1.5fr; gap: 30px; margin-bottom: 50px;">
    <!-- Technical Specifications Table -->
    <div class="card-box">
      <h3 style="font-size: 1.2rem; font-weight: 700; color: #0f172a; margin-bottom: 16px; display: flex; align-items: center; gap: 8px;">
        <i class="fa-solid fa-sliders" style="color: #2563eb;"></i> Thông Số Kỹ Thuật
      </h3>
      <?php if (!empty($specs)): ?>
        <table class="specs-table">
          <tbody>
            <?php foreach ($specs as $spec): ?>
              <tr>
                <td><?= htmlspecialchars($spec['spec_name']) ?></td>
                <td><?= htmlspecialchars($spec['spec_value']) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      <?php else: ?>
        <p style="color: #94a3b8; font-style: italic;">Đang cập nhật bảng thông số chi tiết cho sản phẩm này.</p>
      <?php endif; ?>
    </div>

    <!-- Detailed Product Description -->
    <div class="card-box">
      <h3 style="font-size: 1.2rem; font-weight: 700; color: #0f172a; margin-bottom: 16px; display: flex; align-items: center; gap: 8px;">
        <i class="fa-solid fa-circle-info" style="color: #2563eb;"></i> Mô Tả Chi Tiết Sản Phẩm
      </h3>
      <div style="color: #334155; line-height: 1.7; font-size: 0.95rem;">
        <?php if (!empty($product['description'])): ?>
          <?= $product['description'] ?>
        <?php else: ?>
          <p>Linh kiện máy tính chính hãng, đầy đủ hóa đơn chứng từ và tem bảo hành chính thức tại Việt Nam. Vui lòng liên hệ showroom DaNang PC để được hỗ trợ kiểm tra tương thích phần cứng chi tiết.</p>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <?php
    $reviewTotal = (int)($reviewSummary['total'] ?? 0);
    $reviewAverage = (float)($reviewSummary['average_rating'] ?? 0);
    $reviewDistribution = $reviewSummary['distribution'] ?? array_fill(1, 5, 0);
    $maskReviewEmail = static function (string $email): string {
      $at = strrpos($email, '@');
      if ($at === false) return 'Khách hàng';
      $name = substr($email, 0, $at);
      return ($name !== '' ? substr($name, 0, 1) : '') . '***' . substr($email, $at);
    };
    $reviewBaseUrl = Url::to('product/' . $product['slug']);
  ?>
  <section class="reviews-section card-box" id="reviews">
    <div class="reviews-heading">
      <div>
        <h2><i class="fa-solid fa-star" style="color:#f59e0b"></i> Đánh giá &amp; Nhận xét</h2>
        <p>Ý kiến từ khách hàng đã mua sản phẩm tại DaNang PC.</p>
      </div>
      <a class="btn btn-outline" href="#review-form"><i class="fa-regular fa-pen-to-square"></i> Viết đánh giá</a>
    </div>

    <div class="review-summary">
      <div class="review-average">
        <strong><?= $reviewTotal > 0 ? number_format($reviewAverage, 1) : '—' ?></strong>
        <span class="review-stars" aria-label="<?= number_format($reviewAverage, 1) ?> trên 5 sao"><?= $reviewTotal > 0 ? str_repeat('★', (int)round($reviewAverage)) . str_repeat('☆', 5 - (int)round($reviewAverage)) : '☆☆☆☆☆' ?></span>
        <span><?= number_format($reviewTotal) ?> lượt đánh giá</span>
      </div>
      <div class="review-distribution">
        <?php for ($star = 5; $star >= 1; $star--): $count = (int)($reviewDistribution[$star] ?? 0); $percent = $reviewTotal > 0 ? ($count / $reviewTotal) * 100 : 0; ?>
          <div class="review-distribution-row">
            <span><?= $star ?> <i class="fa-solid fa-star"></i></span>
            <div class="review-progress"><span style="width:<?= number_format($percent, 2, '.', '') ?>%"></span></div>
            <small><?= $count ?></small>
          </div>
        <?php endfor; ?>
      </div>
    </div>

    <nav class="review-filters" aria-label="Lọc đánh giá">
      <a class="<?= empty($reviewFilters['rating']) && empty($reviewFilters['has_media']) ? 'active' : '' ?>" href="<?= $reviewBaseUrl ?>#reviews">Tất cả</a>
      <?php for ($star = 5; $star >= 1; $star--): ?>
        <a class="<?= (int)$reviewFilters['rating'] === $star ? 'active' : '' ?>" href="<?= Url::to('product/' . $product['slug'], ['rating' => $star]) ?>#reviews"><?= $star ?> sao</a>
      <?php endfor; ?>
      <a class="<?= !empty($reviewFilters['has_media']) ? 'active' : '' ?>" href="<?= Url::to('product/' . $product['slug'], ['has_media' => 1]) ?>#reviews"><i class="fa-regular fa-image"></i> Có hình ảnh/video</a>
    </nav>

    <div class="review-form-box" id="review-form">
      <?php if (empty($isLoggedIn) || (!$myReview && empty($reviewOrderItem))): ?>
        <p class="review-eligibility"><i class="fa-solid fa-circle-info"></i> Đăng nhập và mua sản phẩm để đánh giá. Chỉ đơn hàng đã hoàn thành mới được gửi nhận xét.</p>
      <?php else: ?>
        <h3><?= $myReview ? 'Chỉnh sửa đánh giá của bạn' : 'Chia sẻ trải nghiệm của bạn' ?></h3>
        <form action="<?= Url::to($myReview ? 'reviews/update/' . (int)$myReview['id'] : 'reviews/store') ?>" method="POST" enctype="multipart/form-data" class="review-form" data-review-form>
          <input type="hidden" name="_csrf_token" value="<?= Session::csrfToken() ?>">
          <?php if ($myReview): ?>
            <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
          <?php else: ?>
            <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
            <input type="hidden" name="order_item_id" value="<?= (int)$reviewOrderItem['order_item_id'] ?>">
          <?php endif; ?>
          <label class="form-label">Mức đánh giá <span style="color:#dc2626">*</span></label>
          <div class="review-star-picker" role="radiogroup" aria-label="Chọn số sao">
            <?php for ($star = 1; $star <= 5; $star++): ?>
              <button type="button" class="review-star-button <?= $star <= (int)($myReview['rating'] ?? 5) ? 'selected' : '' ?>" data-rating="<?= $star ?>" aria-label="<?= $star ?> sao">★</button>
            <?php endfor; ?>
          </div>
          <input type="hidden" name="rating" value="<?= (int)($myReview['rating'] ?? 5) ?>" required data-rating-input>
          <div class="form-group">
            <label class="form-label" for="review-comment">Nhận xét (tối đa 1.000 ký tự)</label>
            <textarea class="form-control" id="review-comment" name="comment" rows="4" maxlength="1000" placeholder="Chia sẻ cảm nhận về chất lượng, hiệu năng và dịch vụ..."><?= htmlspecialchars($myReview['comment'] ?? '') ?></textarea>
          </div>
          <div class="review-upload-grid">
            <div class="form-group">
              <label class="form-label" for="review-images">Ảnh sản phẩm (tối đa 5 ảnh, mỗi ảnh 5MB)</label>
              <input class="form-control" type="file" id="review-images" name="images[]" accept="image/jpeg,image/png,image/webp" multiple data-review-images>
              <div class="review-preview-grid" data-image-preview></div>
            </div>
            <div class="form-group">
              <label class="form-label" for="review-video">Video (tối đa 1 video, 30MB)</label>
              <input class="form-control" type="file" id="review-video" name="video" accept="video/mp4,video/webm" data-review-video>
              <div data-video-preview></div>
            </div>
          </div>
          <?php if ($myReview && !empty($myReview['media'])): ?>
            <p class="review-edit-note">Khi lưu chỉnh sửa, tệp đính kèm hiện tại sẽ được thay bằng các tệp mới đã chọn.</p>
          <?php endif; ?>
          <div data-upload-error class="review-upload-error" role="alert"></div>
          <div class="review-form-actions">
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-paper-plane"></i> <?= $myReview ? 'Lưu chỉnh sửa' : 'Gửi đánh giá' ?></button>
            <?php if ($myReview): ?>
              <button type="submit" formaction="<?= Url::to('reviews/delete/' . (int)$myReview['id']) ?>" formnovalidate class="btn btn-danger" data-confirm="Bạn có chắc chắn muốn xóa đánh giá này và các tệp đã tải lên?"><i class="fa-solid fa-trash"></i> Xóa đánh giá</button>
            <?php endif; ?>
          </div>
        </form>
        <?php if ($myReview && !empty($reviewOrderItem)): ?>
          <details class="review-another-purchase">
            <summary>Bạn còn lượt mua hoàn thành chưa đánh giá</summary>
            <form action="<?= Url::to('reviews/store') ?>" method="POST" enctype="multipart/form-data" class="review-form" data-review-form>
              <input type="hidden" name="_csrf_token" value="<?= Session::csrfToken() ?>">
              <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
              <input type="hidden" name="order_item_id" value="<?= (int)$reviewOrderItem['order_item_id'] ?>">
              <label class="form-label">Mức đánh giá <span style="color:#dc2626">*</span></label>
              <div class="review-star-picker" role="radiogroup" aria-label="Chọn số sao">
                <?php for ($star = 1; $star <= 5; $star++): ?><button type="button" class="review-star-button <?= $star === 5 ? 'selected' : '' ?>" data-rating="<?= $star ?>" aria-label="<?= $star ?> sao">★</button><?php endfor; ?>
              </div>
              <input type="hidden" name="rating" value="5" required data-rating-input>
              <div class="form-group"><label class="form-label" for="review-comment-new">Nhận xét (tối đa 1.000 ký tự)</label><textarea class="form-control" id="review-comment-new" name="comment" rows="3" maxlength="1000"></textarea></div>
              <div class="review-upload-grid">
                <div class="form-group"><label class="form-label" for="review-images-new">Ảnh (tối đa 5 ảnh, 5MB/ảnh)</label><input class="form-control" type="file" id="review-images-new" name="images[]" accept="image/jpeg,image/png,image/webp" multiple data-review-images><div class="review-preview-grid" data-image-preview></div></div>
                <div class="form-group"><label class="form-label" for="review-video-new">Video (MP4/WEBM, tối đa 30MB)</label><input class="form-control" type="file" id="review-video-new" name="video" accept="video/mp4,video/webm" data-review-video><div data-video-preview></div></div>
              </div>
              <div data-upload-error class="review-upload-error" role="alert"></div>
              <button type="submit" class="btn btn-primary"><i class="fa-solid fa-paper-plane"></i> Gửi đánh giá cho lần mua khác</button>
            </form>
          </details>
        <?php endif; ?>
      <?php endif; ?>
    </div>

    <div class="review-list">
      <?php if (!empty($reviews)): ?>
        <?php foreach ($reviews as $review): ?>
          <article class="review-item">
            <div class="review-item-heading">
              <div>
                <strong><?= htmlspecialchars($review['user_name']) ?></strong>
                <span class="review-email"><?= htmlspecialchars($maskReviewEmail($review['user_email'])) ?></span>
                <span class="verified-review"><i class="fa-solid fa-circle-check"></i> Đã mua hàng</span>
              </div>
              <time datetime="<?= htmlspecialchars($review['created_at']) ?>"><?= Format::datetime($review['created_at']) ?></time>
            </div>
            <div class="review-stars" aria-label="<?= (int)$review['rating'] ?> trên 5 sao"><?= str_repeat('★', (int)$review['rating']) . str_repeat('☆', 5 - (int)$review['rating']) ?></div>
            <?php if (!empty($review['comment'])): ?><p class="review-comment"><?= nl2br(htmlspecialchars($review['comment'])) ?></p><?php endif; ?>
            <?php if (!empty($review['media'])): ?>
              <div class="review-media-grid">
                <?php foreach ($review['media'] as $media): $mediaUrl = Url::upload($media['file_path'], 'reviews'); ?>
                  <?php if ($media['media_type'] === 'image'): ?>
                    <button type="button" class="review-media-image" data-lightbox-src="<?= htmlspecialchars($mediaUrl) ?>" aria-label="Phóng to hình đánh giá"><img src="<?= htmlspecialchars($mediaUrl) ?>" alt="Ảnh khách hàng gửi" loading="lazy"></button>
                  <?php else: ?>
                    <video class="review-media-video" controls preload="metadata"><source src="<?= htmlspecialchars($mediaUrl) ?>" type="<?= strtolower(pathinfo($media['file_path'], PATHINFO_EXTENSION)) === 'webm' ? 'video/webm' : 'video/mp4' ?>">Trình duyệt không hỗ trợ phát video.</video>
                  <?php endif; ?>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>
            <?php if (!empty($review['admin_reply'])): ?>
              <div class="review-admin-reply"><strong><i class="fa-solid fa-store"></i> Phản hồi từ cửa hàng</strong><p><?= nl2br(htmlspecialchars($review['admin_reply'])) ?></p></div>
            <?php endif; ?>
          </article>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="review-empty"><i class="fa-regular fa-comment-dots"></i><p>Chưa có đánh giá phù hợp. Hãy là người đầu tiên chia sẻ trải nghiệm!</p></div>
      <?php endif; ?>
    </div>

    <?php if ($reviewTotal > 0 && $reviewTotalPages > 1): ?>
      <nav class="review-pagination" aria-label="Trang đánh giá">
        <?php for ($pageNo = 1; $pageNo <= $reviewTotalPages; $pageNo++): $query = array_filter(['rating' => $reviewFilters['rating'] ?: null, 'has_media' => $reviewFilters['has_media'] ? 1 : null, 'review_page' => $pageNo]); ?>
          <a class="<?= $reviewPage === $pageNo ? 'active' : '' ?>" href="<?= Url::to('product/' . $product['slug'], $query) ?>#reviews"><?= $pageNo ?></a>
        <?php endfor; ?>
      </nav>
    <?php endif; ?>
  </section>

  <div class="review-lightbox" data-review-lightbox aria-hidden="true">
    <button type="button" data-lightbox-close aria-label="Đóng ảnh">&times;</button>
    <img src="" alt="Ảnh đánh giá phóng to">
  </div>

  <!-- Related Products (Same Category) -->
  <?php if (!empty($relatedProducts)): ?>
    <section class="section" style="margin-bottom: 60px;">
      <div class="section-header">
        <h2 class="section-title">
          <i class="fa-solid fa-boxes-stacked"></i> Sản Phẩm Cùng Danh Mục Liên Quan
        </h2>
        <a href="<?= Url::to('products', ['category' => $product['category_slug']]) ?>" class="section-more">
          Xem tất cả <i class="fa-solid fa-arrow-right"></i>
        </a>
      </div>

      <div class="product-grid">
        <?php foreach ($relatedProducts as $product): ?>
          <?php include dirname(__DIR__) . '/products/_card.php'; ?>
        <?php endforeach; ?>
      </div>
    </section>
  <?php endif; ?>

  <?php if (!empty($recentlyViewed)): ?>
    <section class="section" style="margin-bottom: 60px;">
      <div class="section-header">
        <h2 class="section-title"><i class="fa-solid fa-clock-rotate-left"></i> Sản phẩm đã xem gần đây</h2>
      </div>
      <div class="product-grid">
        <?php foreach ($recentlyViewed as $product): ?>
          <?php include dirname(__DIR__) . '/products/_card.php'; ?>
        <?php endforeach; ?>
      </div>
    </section>
  <?php endif; ?>
</div>
