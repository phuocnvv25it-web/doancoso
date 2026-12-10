<?php
use App\Helpers\Format;
use App\Helpers\Session;
use App\Helpers\Url;

$siteName = $siteSettings['site_name'] ?? 'DaNang PC';
$csrfToken = Session::csrfToken();
?>

<!-- 1. Homepage slider -->
<?php
$heroSlides = [
  [
    'eyebrow' => 'DaNang PC • Linh kiện chính hãng',
    'title' => 'Siêu Thị Linh Kiện &amp; Phụ Kiện Máy Tính Đà Nẵng',
    'copy' => 'CPU, VGA, Mainboard, RAM và Gaming Gear từ các thương hiệu hàng đầu. Chọn đúng linh kiện cho cấu hình của bạn.',
    'cta' => 'Khám Phá Sản Phẩm', 'icon' => 'fa-microchip',
    'card_title' => 'Tư Vấn &amp; Tối Ưu Cấu Hình',
    'card_copy' => 'Lắp ráp dàn máy cho đồ họa, kiến trúc, văn phòng và gaming.',
    'stats' => [['14+', 'Danh mục'], ['36T', 'Bảo hành'], ['0đ', 'Giao nội thành']],
  ],
  [
    'eyebrow' => 'Chọn máy theo đúng nhu cầu',
    'title' => 'Xây Dựng Cấu Hình PC Của Riêng Bạn',
    'copy' => 'Khám phá linh kiện tương thích, từ bộ máy gaming gọn nhẹ đến workstation cho công việc sáng tạo.',
    'cta' => 'Xem Toàn Bộ Linh Kiện', 'icon' => 'fa-screwdriver-wrench',
    'card_title' => 'Tương Thích Từng Chi Tiết',
    'card_copy' => 'Thông số rõ ràng giúp bạn tự tin chọn CPU, bo mạch chủ, RAM và nguồn.',
    'stats' => [['60+', 'Sản phẩm mẫu'], ['14', 'Danh mục'], ['100%', 'Chính hãng']],
  ],
  [
    'eyebrow' => 'Mua sắm an tâm tại Đà Nẵng',
    'title' => 'Giao Nhanh, Bảo Hành Rõ Ràng',
    'copy' => 'Đội ngũ DaNang PC đồng hành từ lúc chọn linh kiện đến khi hoàn thiện bộ máy của bạn.',
    'cta' => 'Tìm Linh Kiện Phù Hợp', 'icon' => 'fa-truck-fast',
    'card_title' => 'Hỗ Trợ Tận Tâm',
    'card_copy' => 'Đơn hàng được theo dõi minh bạch; sản phẩm có chính sách bảo hành cụ thể.',
    'stats' => [['30 ngày', 'Đổi mới'], ['36 tháng', 'Bảo hành'], ['Đà Nẵng', 'Giao nhanh']],
  ],
];
?>
<section class="hero-banner" data-hero-slider aria-label="Giới thiệu DaNang PC" aria-roledescription="carousel">
  <div class="container">
    <div class="hero-carousel">
      <div class="hero-track" data-hero-track>
        <?php foreach ($heroSlides as $index => $slide): ?>
          <article class="hero-slide <?= $index === 0 ? 'is-active' : '' ?>" data-hero-slide aria-hidden="<?= $index === 0 ? 'false' : 'true' ?>">
            <div class="hero-wrapper">
              <div class="hero-content">
                <span class="hero-eyebrow"><i class="fa-solid fa-bolt"></i> <?= $slide['eyebrow'] ?></span>
                <h1><?= $slide['title'] ?></h1>
                <p><?= $slide['copy'] ?></p>
                <a href="<?= Url::to('products') ?>" class="hero-cta">
                  <span><?= $slide['cta'] ?></span><i class="fa-solid fa-arrow-right"></i>
                </a>
              </div>
              <div class="hero-graphic" aria-hidden="true">
                <div class="hero-card-preview">
                  <i class="fa-solid <?= htmlspecialchars($slide['icon']) ?> hero-card-icon"></i>
                  <h3><?= $slide['card_title'] ?></h3>
                  <p><?= $slide['card_copy'] ?></p>
                  <div class="hero-specs-list">
                    <?php foreach ($slide['stats'] as [$value, $label]): ?>
                      <div class="hero-spec-item"><strong><?= htmlspecialchars($value) ?></strong><span><?= htmlspecialchars($label) ?></span></div>
                    <?php endforeach; ?>
                  </div>
                </div>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
      <button type="button" class="hero-arrow hero-arrow-prev" data-slider-prev aria-label="Slide trước"><i class="fa-solid fa-chevron-left"></i></button>
      <button type="button" class="hero-arrow hero-arrow-next" data-slider-next aria-label="Slide tiếp theo"><i class="fa-solid fa-chevron-right"></i></button>
      <div class="hero-pagination" role="group" aria-label="Chọn nội dung giới thiệu">
        <?php foreach ($heroSlides as $index => $_slide): ?>
          <button type="button" class="hero-dot <?= $index === 0 ? 'is-active' : '' ?>" data-slider-dot="<?= $index ?>" aria-label="Slide <?= $index + 1 ?>" aria-current="<?= $index === 0 ? 'true' : 'false' ?>"></button>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<!-- 2. Product Categories Grid -->
<section class="section">
  <div class="container">
    <div class="section-header">
      <h2 class="section-title">
        <i class="fa-solid fa-layer-group"></i> Danh Mục Linh Kiện &amp; Phụ Kiện
      </h2>
      <a href="<?= Url::to('products') ?>" class="section-more">
        Xem tất cả danh mục <i class="fa-solid fa-arrow-right"></i>
      </a>
    </div>

    <div class="category-grid">
      <?php if (!empty($navCategories)): ?>
        <?php foreach ($navCategories as $cat): ?>
          <a href="<?= Url::to('products', ['category' => $cat['slug']]) ?>" class="category-card">
            <div class="category-card-icon">
              <i class="fa-solid <?= htmlspecialchars($cat['icon'] ?: 'fa-microchip') ?>"></i>
            </div>
            <span class="category-card-name"><?= htmlspecialchars($cat['name']) ?></span>
          </a>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- 3. Section: Featured Products (Sản Phẩm Nổi Bật) -->
<section class="section">
  <div class="container">
    <div class="section-header">
      <h2 class="section-title">
        <i class="fa-solid fa-star"></i> Linh Kiện Máy Tính Nổi Bật
      </h2>
      <a href="<?= Url::to('products') ?>" class="section-more">
        Xem tất cả <i class="fa-solid fa-arrow-right"></i>
      </a>
    </div>

    <div class="product-grid">
      <?php if (!empty($featuredProducts)): ?>
        <?php foreach ($featuredProducts as $product): ?>
          <?php include dirname(__DIR__) . '/products/_card.php'; ?>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- 4. Section: Products On Sale (Khuyến Mãi & Giảm Giá) -->
<?php if (!empty($onSaleProducts)): ?>
<section class="section">
  <div class="container">
    <div class="section-header">
      <h2 class="section-title title-sale">
        <i class="fa-solid fa-fire"></i> Sản Phẩm Giảm Giá Sốc
      </h2>
      <a href="<?= Url::to('products', ['sort' => 'price_asc']) ?>" class="section-more">
        Xem ưu đãi <i class="fa-solid fa-arrow-right"></i>
      </a>
    </div>

    <div class="product-grid">
      <?php foreach ($onSaleProducts as $product): ?>
        <?php include dirname(__DIR__) . '/products/_card.php'; ?>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- 5. Section: Best Sellers (Sản Phẩm Bán Chạy) -->
<section class="section">
  <div class="container">
    <div class="section-header">
      <h2 class="section-title">
        <i class="fa-solid fa-chart-line"></i> Sản Phẩm Bán Chạy Nhất
      </h2>
      <a href="<?= Url::to('products') ?>" class="section-more">
        Xem thêm <i class="fa-solid fa-arrow-right"></i>
      </a>
    </div>

    <div class="product-grid">
      <?php if (!empty($bestSellers)): ?>
        <?php foreach ($bestSellers as $product): ?>
          <?php include dirname(__DIR__) . '/products/_card.php'; ?>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- 6. Section: New Arrivals (Sản Phẩm Mới Về) -->
<section class="section">
  <div class="container">
    <div class="section-header">
      <h2 class="section-title">
        <i class="fa-solid fa-sparkles"></i> Linh Kiện Mới Về
      </h2>
      <a href="<?= Url::to('products', ['sort' => 'newest']) ?>" class="section-more">
        Xem mới nhất <i class="fa-solid fa-arrow-right"></i>
      </a>
    </div>

    <div class="product-grid">
      <?php if (!empty($newArrivals)): ?>
        <?php foreach ($newArrivals as $product): ?>
          <?php include dirname(__DIR__) . '/products/_card.php'; ?>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- 7. Section: Featured customer reviews -->
<?php if (!empty($featuredReviews)): ?>
<section class="section featured-reviews-section">
  <div class="container">
    <div class="section-header">
      <h2 class="section-title"><i class="fa-solid fa-star"></i> Đánh Giá Nổi Bật</h2>
      <a href="<?= Url::to('products') ?>" class="section-more">Khám phá sản phẩm <i class="fa-solid fa-arrow-right"></i></a>
    </div>
    <div class="featured-reviews-grid">
      <?php foreach ($featuredReviews as $review): ?>
        <article class="featured-review-card">
          <div class="featured-review-top">
            <span class="featured-review-stars" aria-label="<?= (int)$review['rating'] ?> trên 5 sao"><?= str_repeat('★', (int)$review['rating']) . str_repeat('☆', 5 - (int)$review['rating']) ?></span>
            <span class="featured-review-verified"><i class="fa-solid fa-circle-check"></i> Đã mua hàng</span>
          </div>
          <p class="featured-review-copy">“<?= htmlspecialchars(Format::excerpt($review['comment'], 190)) ?>”</p>
          <div class="featured-review-product">
            <img src="<?= Url::upload($review['product_thumbnail']) ?>" alt="" loading="lazy">
            <div><strong><?= htmlspecialchars($review['user_name']) ?></strong><a href="<?= Url::to('product/' . $review['product_slug']) ?>"><?= htmlspecialchars($review['product_name']) ?></a></div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- 8. Section: Technology News (Tin Tức Công Nghệ & Phần Cứng) -->
<section class="section" style="margin-bottom: 60px;">
  <div class="container">
    <div class="section-header">
      <h2 class="section-title">
        <i class="fa-solid fa-newspaper"></i> Tin Tức Công Nghệ &amp; Thị Trường Phần Cứng
      </h2>
      <a href="<?= Url::to('news') ?>" class="section-more">
        Xem thêm tin tức <i class="fa-solid fa-arrow-right"></i>
      </a>
    </div>

    <div class="news-grid">
      <?php if (!empty($latestNews)): ?>
        <?php foreach ($latestNews as $article): ?>
          <article class="news-card">
            <a href="<?= Url::to('news/' . $article['slug']) ?>" class="news-thumb">
              <img src="<?= Url::upload($article['thumbnail'], 'news') ?>" alt="<?= htmlspecialchars($article['title']) ?>" loading="lazy" />
            </a>
            <div class="news-content">
              <div class="news-meta">
                <span><i class="fa-regular fa-calendar"></i> <?= Format::date($article['published_at']) ?></span>
                <?php if (!empty($article['category_name'])): ?>
                  <span>&bull;</span>
                  <span><?= htmlspecialchars($article['category_name']) ?></span>
                <?php endif; ?>
              </div>
              <h3 class="news-title">
                <a href="<?= Url::to('news/' . $article['slug']) ?>">
                  <?= htmlspecialchars($article['title']) ?>
                </a>
              </h3>
              <p class="news-excerpt">
                <?= htmlspecialchars(Format::excerpt($article['summary'], 110)) ?>
              </p>
              <a href="<?= Url::to('news/' . $article['slug']) ?>" class="news-read-more">
                <span>Đọc bài viết</span>
                <i class="fa-solid fa-arrow-right"></i>
              </a>
            </div>
          </article>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
</section>
