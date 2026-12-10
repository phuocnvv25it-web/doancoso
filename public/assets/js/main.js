/**
 * DaNang PC - Main Client JavaScript
 */

document.addEventListener('DOMContentLoaded', function () {
  // Lightweight homepage carousel with keyboard, touch and reduced-motion support.
  const carousel = document.querySelector('[data-hero-slider]');
  if (carousel) {
    const slides = Array.from(carousel.querySelectorAll('[data-hero-slide]'));
    const dots = Array.from(carousel.querySelectorAll('[data-slider-dot]'));
    let activeIndex = Math.max(0, slides.findIndex(slide => slide.classList.contains('is-active')));
    let timer = null;
    let pointerStart = null;
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const showSlide = index => {
      activeIndex = (index + slides.length) % slides.length;
      slides.forEach((slide, itemIndex) => {
        const active = itemIndex === activeIndex;
        slide.classList.toggle('is-active', active);
        slide.setAttribute('aria-hidden', active ? 'false' : 'true');
      });
      dots.forEach((dot, itemIndex) => {
        const active = itemIndex === activeIndex;
        dot.classList.toggle('is-active', active);
        dot.setAttribute('aria-current', active ? 'true' : 'false');
      });
    };
    const stopAutoplay = () => { if (timer) window.clearInterval(timer); timer = null; };
    const startAutoplay = () => {
      stopAutoplay();
      if (prefersReducedMotion || slides.length < 2 || document.hidden) return;
      timer = window.setInterval(() => showSlide(activeIndex + 1), 6500);
    };
    carousel.querySelector('[data-slider-prev]')?.addEventListener('click', () => { showSlide(activeIndex - 1); startAutoplay(); });
    carousel.querySelector('[data-slider-next]')?.addEventListener('click', () => { showSlide(activeIndex + 1); startAutoplay(); });
    dots.forEach(dot => dot.addEventListener('click', () => { showSlide(Number(dot.dataset.sliderDot)); startAutoplay(); }));
    carousel.addEventListener('mouseenter', stopAutoplay);
    carousel.addEventListener('mouseleave', startAutoplay);
    carousel.addEventListener('focusin', stopAutoplay);
    carousel.addEventListener('focusout', event => { if (!carousel.contains(event.relatedTarget)) startAutoplay(); });
    carousel.addEventListener('pointerdown', event => { pointerStart = event.clientX; }, { passive: true });
    carousel.addEventListener('pointerup', event => {
      if (pointerStart === null) return;
      const distance = event.clientX - pointerStart;
      pointerStart = null;
      if (Math.abs(distance) > 48) { showSlide(activeIndex + (distance < 0 ? 1 : -1)); startAutoplay(); }
    }, { passive: true });
    document.addEventListener('visibilitychange', startAutoplay);
    startAutoplay();
  }

  // Search suggestions across product name, SKU, and brand.
  const searchBox = document.querySelector('[data-search-autocomplete]');
  if (searchBox) {
    const input = searchBox.querySelector('.search-input');
    const panel = searchBox.querySelector('.search-suggestions');
    let timer = null;
    let request = null;
    const hide = () => { panel.hidden = true; panel.replaceChildren(); };
    const showLoading = () => {
      panel.replaceChildren();
      const row = document.createElement('div');
      row.className = 'search-suggestion-loading';
      row.innerHTML = '<i class="fa-solid fa-spinner fa-spin" aria-hidden="true"></i><span>Đang tìm sản phẩm...</span>';
      panel.appendChild(row);
      panel.hidden = false;
    };
    const showMessage = message => {
      panel.replaceChildren();
      const row = document.createElement('div');
      row.className = 'search-suggestion-empty';
      row.textContent = message;
      panel.appendChild(row);
      panel.hidden = false;
    };
    input.addEventListener('input', () => {
      clearTimeout(timer);
      if (request) request.abort();
      const term = input.value.trim();
      if (term.length < 2) { hide(); return; }
      timer = setTimeout(async () => {
        request = new AbortController();
        showLoading();
        try {
          const url = new URL(searchBox.dataset.suggestionsUrl, window.location.href);
          url.searchParams.set('q', term);
          const response = await fetch(url, { headers: { Accept: 'application/json' }, signal: request.signal });
          const data = await response.json();
          panel.replaceChildren();
          if (!data.items || data.items.length === 0) {
            showMessage('Chưa có sản phẩm phù hợp. Nhấn Enter để xem kết quả tìm kiếm.');
            return;
          }
          data.items.forEach(item => {
            const link = document.createElement('a');
            link.className = 'search-suggestion-item';
            link.href = item.url;
            link.setAttribute('role', 'option');
            const image = document.createElement('img');
            image.src = item.thumbnail;
            image.alt = '';
            const copy = document.createElement('span');
            copy.className = 'search-suggestion-copy';
            const name = document.createElement('strong');
            name.textContent = item.name;
            const meta = document.createElement('small');
            meta.textContent = [item.sku, item.brand].filter(Boolean).join(' · ');
            copy.append(name, meta);
            link.append(image, copy);
            panel.appendChild(link);
          });
          panel.hidden = false;
        } catch (error) {
          if (error.name !== 'AbortError') hide();
        }
      }, 180);
    });
    input.addEventListener('focus', () => { if (panel.childElementCount) panel.hidden = false; });
    document.addEventListener('click', event => { if (!searchBox.contains(event.target)) hide(); });
    input.addEventListener('keydown', event => { if (event.key === 'Escape') hide(); });
  }

  // Product detail gallery thumbnail selection.
  const mainProductImage = document.getElementById('detail-main-img');
  document.querySelectorAll('[data-product-gallery-thumb]').forEach(button => {
    button.addEventListener('click', () => {
      if (mainProductImage) mainProductImage.src = button.dataset.gallerySrc;
      document.querySelectorAll('[data-product-gallery-thumb]').forEach(item => item.classList.toggle('active', item === button));
    });
  });

  document.querySelectorAll('[data-gallery-files]').forEach(input => {
    const preview = input.closest('.admin-card-body')?.querySelector('[data-gallery-preview]');
    if (!preview) return;
    input.addEventListener('change', () => {
      preview.replaceChildren();
      const files = Array.from(input.files || []);
      const allowed = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
      if (files.length > 10 || files.some(file => !allowed.includes(file.type) || file.size > 5 * 1024 * 1024)) {
        input.value = '';
        preview.textContent = 'Chọn tối đa 10 ảnh JPG, PNG, WEBP hoặc GIF; mỗi ảnh không quá 5MB.';
        return;
      }
      files.forEach((file, index) => {
        const item = document.createElement('label');
        item.className = 'admin-gallery-item';
        const image = document.createElement('img');
        image.src = URL.createObjectURL(file);
        image.alt = file.name;
        const cover = document.createElement('span');
        const radio = document.createElement('input');
        radio.type = 'radio'; radio.name = 'cover_new_index'; radio.value = String(index); radio.checked = index === 0;
        radio.addEventListener('change', () => document.querySelectorAll('input[name="cover_choice"]').forEach(existing => { existing.checked = false; }));
        cover.append(radio, document.createTextNode(' Ảnh bìa mới'));
        item.append(image, cover);
        preview.appendChild(item);
      });
    });
  });
  document.querySelectorAll('input[name="cover_choice"]').forEach(radio => radio.addEventListener('change', () => {
    document.querySelectorAll('input[name="cover_new_index"]').forEach(input => { input.checked = false; });
  }));

  // 1. Toast Notification Helper
  function showToast(message, type = 'success') {
    let container = document.getElementById('toast-container');
    if (!container) {
      container = document.createElement('div');
      container.id = 'toast-container';
      container.style.cssText = `
        position: fixed;
        bottom: 24px;
        right: 24px;
        z-index: 9999;
        display: flex;
        flex-direction: column;
        gap: 10px;
        max-width: 380px;
      `;
      document.body.appendChild(container);
    }

    const toast = document.createElement('div');
    const bgColor = type === 'success' ? '#0f172a' : '#b91c1c';
    toast.style.cssText = `
      background-color: ${bgColor};
      color: #ffffff;
      padding: 14px 18px;
      border-radius: 8px;
      font-size: 0.9rem;
      font-weight: 500;
      box-shadow: 0 10px 25px rgba(0,0,0,0.2);
      display: flex;
      align-items: center;
      gap: 12px;
      animation: toastIn 0.3s ease;
      border-left: 4px solid ${type === 'success' ? '#22c55e' : '#f87171'};
    `;

    const icon = type === 'success' ? 'fa-circle-check' : 'fa-circle-exclamation';
    toast.innerHTML = `<i class="fa-solid ${icon}"></i> <span>${message}</span>`;
    container.appendChild(toast);

    setTimeout(() => {
      toast.style.opacity = '0';
      toast.style.transform = 'translateY(10px)';
      toast.style.transition = 'all 0.3s ease';
      setTimeout(() => toast.remove(), 300);
    }, 3500);
  }

  // 2. AJAX Add To Cart
  document.querySelectorAll('.btn-add-cart-ajax').forEach(function (button) {
    button.addEventListener('click', function (e) {
      e.preventDefault();
      const form = this.closest('form');
      if (!form) return;

      const formData = new FormData(form);
      const originalText = this.innerHTML;

      this.disabled = true;
      this.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Đang thêm...';

      fetch(form.action, {
        method: 'POST',
        body: formData,
        headers: {
          'X-Requested-With': 'XMLHttpRequest',
          'Accept': 'application/json'
        }
      })
      .then(res => res.json())
      .then(data => {
        this.disabled = false;
        this.innerHTML = originalText;

        if (data.success) {
          showToast(data.message, 'success');
          // Update cart badge counter in header
          const badge = document.querySelector('.cart-badge');
          if (badge) {
            badge.textContent = data.cart_count;
            badge.style.display = data.cart_count > 0 ? 'flex' : 'none';
          }
        } else {
          showToast(data.message || 'Có lỗi xảy ra khi thêm vào giỏ hàng.', 'error');
        }
      })
      .catch(err => {
        this.disabled = false;
        this.innerHTML = originalText;
        showToast('Lỗi kết nối máy chủ. Vui lòng thử lại.', 'error');
      });
    });
  });

  // 3. Quantity Increment / Decrement Buttons
  document.querySelectorAll('.qty-btn').forEach(btn => {
    btn.addEventListener('click', function () {
      const input = this.parentElement.querySelector('.qty-input');
      if (!input) return;

      let val = parseInt(input.value) || 1;
      const max = parseInt(input.getAttribute('max')) || 999;
      const min = parseInt(input.getAttribute('min')) || 1;

      if (this.dataset.action === 'plus') {
        if (val < max) val++;
      } else if (this.dataset.action === 'minus') {
        if (val > min) val--;
      }

      input.value = val;

      // If inside a cart table auto-submit form
      const cartForm = this.closest('.cart-update-form');
      if (cartForm) {
        cartForm.submit();
      }
    });
  });

  // 4. Payment Method Switcher in Checkout Page
  const shippingSummary = document.getElementById('checkout-shipping-summary');
  const shippingAddress = document.getElementById(shippingSummary?.dataset.addressField || 'shipping_address');
  if (shippingSummary && shippingAddress) {
    const feeOutput = document.getElementById('checkout-shipping-fee');
    const totalOutput = document.getElementById('checkout-order-total');
    const messageOutput = document.getElementById('checkout-shipping-message');
    const subtotal = Number(shippingSummary.dataset.subtotal || 0);
    const localThreshold = Number(shippingSummary.dataset.localThreshold || 0);
    const localFee = Number(shippingSummary.dataset.localFee || 0);
    const otherFee = Number(shippingSummary.dataset.otherFee || 0);
    const currency = value => new Intl.NumberFormat('vi-VN').format(Math.round(value)) + '₫';

    const updateShippingQuote = () => {
      const address = shippingAddress.value.trim();
      if (!address) {
        if (feeOutput) feeOutput.textContent = 'Nhập địa chỉ để tính';
        if (totalOutput) totalOutput.textContent = currency(subtotal);
        if (messageOutput) messageOutput.textContent = 'Nhập địa chỉ nhận hàng để tính phí giao hàng.';
        return;
      }

      const normalized = address.toLocaleLowerCase().normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '')
        .replace(/đ/g, 'd');
      const isDaNang = /\bda\s*nang\b/.test(normalized);
      let fee = otherFee;
      let message = 'Áp dụng phí giao hàng tỉnh/thành khác.';
      if (isDaNang && subtotal >= localThreshold) {
        fee = 0;
        message = 'Đơn hàng đạt ngưỡng miễn phí giao hàng nội thành Đà Nẵng.';
      } else if (isDaNang) {
        fee = localFee;
        const remaining = Math.max(0, localThreshold - subtotal);
        message = remaining > 0
          ? 'Nội thành Đà Nẵng. Mua thêm ' + currency(remaining) + ' để được miễn phí giao hàng.'
          : 'Áp dụng phí giao hàng nội thành Đà Nẵng.';
      }

      if (feeOutput) feeOutput.textContent = currency(fee);
      if (totalOutput) totalOutput.textContent = currency(subtotal + fee);
      if (messageOutput) messageOutput.textContent = message;
    };

    shippingAddress.addEventListener('input', updateShippingQuote);
    updateShippingQuote();
  }

  const paymentRadios = document.querySelectorAll('input[name="payment_method"]');
  const bankInfoBox = document.getElementById('bank-transfer-info');

  if (bankInfoBox && paymentRadios.length > 0) {
    function toggleBankInfo() {
      const checked = document.querySelector('input[name="payment_method"]:checked');
      if (checked && checked.value === 'bank_transfer') {
        bankInfoBox.style.display = 'block';
      } else {
        bankInfoBox.style.display = 'none';
      }
    }
    paymentRadios.forEach(r => r.addEventListener('change', toggleBankInfo));
    toggleBankInfo();
  }

  // Product review stars, upload previews and image lightbox
  document.querySelectorAll('[data-review-form]').forEach(form => {
    const buttons = Array.from(form.querySelectorAll('.review-star-button'));
    const ratingInput = form.querySelector('[data-rating-input]');
    const imageInput = form.querySelector('[data-review-images]');
    const videoInput = form.querySelector('[data-review-video]');
    const imagePreview = form.querySelector('[data-image-preview]');
    const videoPreview = form.querySelector('[data-video-preview]');
    const errorBox = form.querySelector('[data-upload-error]');

    const showUploadError = message => {
      if (errorBox) errorBox.textContent = message;
    };
    const highlightStars = value => buttons.forEach(button => {
      button.classList.toggle('selected', Number(button.dataset.rating) <= value);
    });

    buttons.forEach(button => {
      button.addEventListener('mouseenter', () => highlightStars(Number(button.dataset.rating)));
      button.addEventListener('focus', () => highlightStars(Number(button.dataset.rating)));
      button.addEventListener('click', () => {
        ratingInput.value = button.dataset.rating;
        highlightStars(Number(button.dataset.rating));
      });
    });
    const starPicker = form.querySelector('.review-star-picker');
    if (starPicker) starPicker.addEventListener('mouseleave', () => highlightStars(Number(ratingInput.value || 0)));

    if (imageInput) imageInput.addEventListener('change', () => {
      if (imagePreview) imagePreview.replaceChildren();
      showUploadError('');
      const files = Array.from(imageInput.files || []);
      if (files.length > 5) {
        imageInput.value = '';
        showUploadError('Bạn chỉ có thể tải tối đa 5 ảnh cho mỗi đánh giá.');
        return;
      }
      const allowed = ['image/jpeg', 'image/png', 'image/webp'];
      if (files.some(file => !allowed.includes(file.type) || file.size > 5 * 1024 * 1024)) {
        imageInput.value = '';
        showUploadError('Ảnh phải có định dạng JPG, PNG hoặc WEBP và dung lượng không quá 5MB mỗi tệp.');
        return;
      }
      files.forEach(file => {
        const image = document.createElement('img');
        image.alt = 'Ảnh xem trước';
        image.src = URL.createObjectURL(file);
        imagePreview.appendChild(image);
      });
    });

    if (videoInput) videoInput.addEventListener('change', () => {
      if (videoPreview) videoPreview.replaceChildren();
      showUploadError('');
      const file = (videoInput.files || [])[0];
      if (!file) return;
      if (!['video/mp4', 'video/webm'].includes(file.type) || file.size > 30 * 1024 * 1024) {
        videoInput.value = '';
        showUploadError('Video phải có định dạng MP4 hoặc WEBM và dung lượng không quá 30MB.');
        return;
      }
      const video = document.createElement('video');
      video.controls = true;
      video.preload = 'metadata';
      video.src = URL.createObjectURL(file);
      videoPreview.appendChild(video);
    });

    form.addEventListener('submit', event => {
      if (!Number(ratingInput.value) || Number(ratingInput.value) < 1 || Number(ratingInput.value) > 5) {
        event.preventDefault();
        showUploadError('Vui lòng chọn mức đánh giá từ 1 đến 5 sao.');
      }
    });
  });

  const lightbox = document.querySelector('[data-review-lightbox]');
  if (lightbox) {
    const lightboxImage = lightbox.querySelector('img');
    const closeLightbox = () => {
      lightbox.classList.remove('open');
      lightbox.setAttribute('aria-hidden', 'true');
      lightboxImage.src = '';
    };
    document.querySelectorAll('[data-lightbox-src]').forEach(button => button.addEventListener('click', () => {
      lightboxImage.src = button.dataset.lightboxSrc;
      lightbox.classList.add('open');
      lightbox.setAttribute('aria-hidden', 'false');
    }));
    lightbox.querySelector('[data-lightbox-close]').addEventListener('click', closeLightbox);
    lightbox.addEventListener('click', event => { if (event.target === lightbox) closeLightbox(); });
    document.addEventListener('keydown', event => { if (event.key === 'Escape') closeLightbox(); });
  }

  // 5. Confirmation helper
  document.querySelectorAll('[data-confirm]').forEach(el => {
    el.addEventListener('click', function (e) {
      const msg = this.dataset.confirm || 'Bạn có chắc chắn muốn thực hiện hành động này?';
      if (!confirm(msg)) {
        e.preventDefault();
      }
    });
  });
});
