<?php
use App\Helpers\Url;
?>

<div class="container stores-page">
  <div class="stores-breadcrumb"><a href="<?= Url::to('/') ?>">Trang Chủ</a><span>/</span><strong>Hệ Thống Cửa Hàng</strong></div>
  <header class="stores-heading">
    <span class="stores-kicker"><i class="fa-solid fa-location-dot"></i> DaNang PC • Đà Nẵng</span>
    <h1>Hệ Thống Cửa Hàng</h1>
    <p>Ghé showroom để được tư vấn trực tiếp, xem linh kiện và chọn cấu hình phù hợp với nhu cầu của bạn.</p>
  </header>

  <div class="stores-layout">
    <section class="stores-info-card card-box" aria-labelledby="stores-contact-title">
      <h2 id="stores-contact-title"><i class="fa-solid fa-store"></i> Showroom Đà Nẵng</h2>
      <div class="store-detail-row">
        <span class="store-detail-icon"><i class="fa-solid fa-map-marker-alt"></i></span>
        <div><strong>Địa chỉ</strong><p><?= htmlspecialchars($storeAddress) ?></p></div>
      </div>
      <div class="store-detail-row">
        <span class="store-detail-icon"><i class="fa-regular fa-clock"></i></span>
        <div><strong>Giờ mở cửa</strong><p><?= nl2br(htmlspecialchars($workingHours)) ?></p></div>
      </div>
      <?php if ($storePhone !== ''): ?>
        <div class="store-detail-row">
          <span class="store-detail-icon"><i class="fa-solid fa-phone"></i></span>
          <div><strong>Hotline</strong><p><?= htmlspecialchars($storePhone) ?></p></div>
        </div>
      <?php endif; ?>
      <?php if ($storeEmail !== ''): ?>
        <div class="store-detail-row">
          <span class="store-detail-icon"><i class="fa-regular fa-envelope"></i></span>
          <div><strong>Email</strong><p><a href="mailto:<?= htmlspecialchars($storeEmail) ?>"><?= htmlspecialchars($storeEmail) ?></a></p></div>
        </div>
      <?php endif; ?>
      <div class="stores-actions">
        <?php if ($storePhoneLink !== ''): ?>
          <a class="btn btn-primary" href="tel:<?= htmlspecialchars($storePhoneLink) ?>"><i class="fa-solid fa-phone"></i> Gọi hotline</a>
        <?php endif; ?>
        <a class="btn btn-outline" href="https://www.google.com/maps/search/?api=1&amp;query=<?= rawurlencode($storeAddress) ?>" target="_blank" rel="noopener noreferrer"><i class="fa-solid fa-diamond-turn-right"></i> Chỉ đường</a>
      </div>
    </section>

    <section class="stores-map-card card-box" aria-label="Bản đồ showroom DaNang PC">
      <iframe src="<?= htmlspecialchars($mapUrl, ENT_QUOTES, 'UTF-8') ?>" title="Bản đồ đến showroom DaNang PC tại <?= htmlspecialchars($storeAddress) ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
    </section>
  </div>
</div>
