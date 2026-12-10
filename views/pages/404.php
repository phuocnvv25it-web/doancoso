<?php
use App\Helpers\Url;
?>
<div class="container not-found-page">
  <div class="card-box not-found-card">
    <img src="<?= Url::asset('images/logo-icon.svg') ?>" alt="" class="not-found-mark">
    <div class="not-found-code">404</div>
    <h2>Không Tìm Thấy Trang</h2>
    <p>
      Trang bạn đang tìm kiếm có thể đã bị xóa, thay đổi đường dẫn hoặc tạm thời không khả dụng.
    </p>
    <div class="not-found-actions">
      <a href="<?= Url::to('/') ?>" class="btn btn-primary">
        <i class="fa-solid fa-house"></i> Về Trang Chủ
      </a>
      <a href="<?= Url::to('products') ?>" class="btn btn-outline">
        <i class="fa-solid fa-boxes-stacked"></i> Xem Sản Phẩm
      </a>
    </div>
  </div>
</div>
