$(function () {
  var $header = $('.site-header');
  var $links  = $('.site-header .nav-link');

  // Đổ bóng header khi cuộn trang
  $(window).on('scroll', function () {
    $header.toggleClass('is-scrolled', $(this).scrollTop() > 10);
  }).trigger('scroll');

  // Cuộn mượt tới section khi bấm menu / nút có href="#..."
  $('a[href^="#"]').on('click', function (e) {
    var id = $(this).attr('href');
    var $target = $(id);
    if (id.length > 1 && $target.length) {
      e.preventDefault();
      var offset = $header.outerHeight() || 0;
      $('html, body').animate({ scrollTop: $target.offset().top - offset }, 500);
    }
  });

  // Đổi trạng thái active của menu + đóng menu mobile sau khi chọn
  $links.on('click', function () {
    $links.removeClass('active');
    $(this).addClass('active');
    var $nav = $('#mainNav');
    if ($nav.hasClass('show')) {
      bootstrap.Collapse.getOrCreateInstance($nav[0]).hide();
    }
  });

  // ----- Form đăng ký: kiểm tra + gửi backend -----
  $('.lead-form').on('submit', function (e) {
    var $form = $(this);
    e.preventDefault();
    var ok = true;
    $form.find('.form-error').addClass('d-none').text('');
    $form.find('.form-success').addClass('d-none');
    $form.find('[required]').each(function () {
      var $f = $(this), v = $.trim($f.val() || ''), valid = v !== '';
      if ($f.attr('name') === 'phone') {
        valid = /^(0|\+84)\d{8,11}$/.test(v.replace(/[\s.\-]/g, ''));
      }
      $f.toggleClass('is-invalid', !valid);
      if (!valid) ok = false;
    });
    if (!ok) return;

    var action = $form.attr('action');
    if (!action) return;

    var $btn = $form.find('[type="submit"]');
    $btn.prop('disabled', true);

    $.ajax({
      url: action,
      method: 'POST',
      data: $form.serialize(),
      headers: {
        'X-Requested-With': 'XMLHttpRequest',
        'Accept': 'application/json'
      }
    }).done(function (res) {
      $form[0].reset();
      $form.find('.is-invalid').removeClass('is-invalid');
      var msg = (res && res.message) ? res.message : 'Gửi yêu cầu thành công.';
      $form.find('.form-success').removeClass('d-none').text(msg);
    }).fail(function (xhr) {
      var msg = 'Gửi yêu cầu thất bại. Vui lòng thử lại.';
      if (xhr.responseJSON) {
        if (xhr.responseJSON.message) msg = xhr.responseJSON.message;
        if (xhr.responseJSON.errors) {
          $.each(xhr.responseJSON.errors, function (field, messages) {
            var $field = $form.find('[name="' + field + '"]');
            if ($field.length) $field.addClass('is-invalid');
            if (messages && messages[0]) msg = messages[0];
          });
        }
      }
      $form.find('.form-error').removeClass('d-none').text(msg);
    }).always(function () {
      $btn.prop('disabled', false);
    });
  });
  $('.lead-form').on('input change', '.is-invalid', function () {
    $(this).removeClass('is-invalid');
  });
  $('.lead-form').on('input change', 'input, select', function () {
    var $form = $(this).closest('form');
    $form.find('.form-success').addClass('d-none');
    $form.find('.form-error').addClass('d-none').text('');
  });

  // ----- Video: bấm mở popup YouTube -----
  function closeHomeVideo() {
    var $modal = $('#videoModal');
    if (!$modal.length || $modal.is('[hidden]')) return;
    $modal.attr('hidden', true);
    $('#videoModalFrame').attr('src', '');
    $('body').removeClass('video-modal-open');
  }
  $('#videoBox').on('click keydown', function (e) {
    if (e.type === 'keydown' && e.key !== 'Enter' && e.key !== ' ') return;
    e.preventDefault();
    var src = $(this).attr('data-embed');
    if (!src) return;
    $('#videoModalFrame').attr('src', src);
    $('#videoModal').removeAttr('hidden');
    $('body').addClass('video-modal-open');
  });
  $(document).on('click', '[data-close-video]', closeHomeVideo);
  $(document).on('keydown', function (e) {
    if (e.key === 'Escape') closeHomeVideo();
  });

  $('.brand-logo').on('error', function () {
    $(this).replaceWith('<span class="brand-logo d-inline-flex align-items-center justify-content-center fw-bold" style="color:#0b3d24;font-size:.7rem">HM</span>');
  });

  // ----- Hero slider -----
  (function initHeroSlider() {
    var $root = $('[data-hero-slider]');
    if (!$root.length) return;

    var $slides = $root.find('.hero-slide');
    var total = $slides.length;
    if (total < 2) return;

    var $dotsWrap = $root.find('.hero-dots');
    var $bar = $root.find('.hero-progress-bar');
    var interval = parseInt($root.data('interval'), 10) || 6500;
    var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var index = 0;
    var timer = null;
    var locked = false;

    $root.css('--hero-interval', interval + 'ms');

    for (var i = 0; i < total; i++) {
      $('<button>', {
        type: 'button',
        class: 'hero-dot' + (i === 0 ? ' is-active' : ''),
        role: 'tab',
        'aria-label': 'Slide ' + (i + 1),
        'aria-selected': i === 0 ? 'true' : 'false',
        'data-index': i
      }).appendTo($dotsWrap);
    }
    var $dots = $dotsWrap.find('.hero-dot');

    function restartProgress() {
      $root.removeClass('is-playing');
      // Force reflow so animation restarts
      void $bar[0].offsetWidth;
      if (!reduceMotion) $root.addClass('is-playing');
    }

    function goTo(next, dir) {
      if (locked || next === index) return;
      locked = true;

      var $current = $slides.eq(index);
      var $incoming = $slides.eq(next);

      $current
        .removeClass('is-active')
        .addClass('is-leaving')
        .attr('aria-hidden', 'true');

      $incoming
        .addClass('is-active')
        .attr('aria-hidden', 'false');

      $dots.removeClass('is-active').attr('aria-selected', 'false');
      $dots.eq(next).addClass('is-active').attr('aria-selected', 'true');

      index = next;
      restartProgress();

      window.setTimeout(function () {
        $current.removeClass('is-leaving');
        locked = false;
      }, reduceMotion ? 0 : 860);
    }

    function next() { goTo((index + 1) % total, 1); }
    function prev() { goTo((index - 1 + total) % total, -1); }

    function play() {
      stop();
      if (reduceMotion) return;
      $root.addClass('is-playing').removeClass('is-paused');
      timer = window.setInterval(next, interval);
    }

    function stop() {
      if (timer) {
        window.clearInterval(timer);
        timer = null;
      }
    }

    function pause() {
      stop();
      $root.addClass('is-paused');
    }

    function resume() {
      $root.removeClass('is-paused');
      play();
      restartProgress();
    }

    $root.on('click', '[data-hero-next]', function (e) {
      e.preventDefault();
      next();
      play();
    });
    $root.on('click', '[data-hero-prev]', function (e) {
      e.preventDefault();
      prev();
      play();
    });
    $dotsWrap.on('click', '.hero-dot', function () {
      goTo(parseInt($(this).data('index'), 10));
      play();
    });

    $root.on('mouseenter focusin', pause);
    $root.on('mouseleave focusout', function (e) {
      if (!$root[0].contains(e.relatedTarget)) resume();
    });

    $(document).on('keydown', function (e) {
      var active = document.activeElement;
      var inSlider = active && active.closest && active.closest('[data-hero-slider]');
      if (!$root[0].matches(':hover') && !inSlider) return;
      if (e.key === 'ArrowRight') { e.preventDefault(); next(); play(); }
      if (e.key === 'ArrowLeft') { e.preventDefault(); prev(); play(); }
    });

    // Pause when tab is hidden
    document.addEventListener('visibilitychange', function () {
      if (document.hidden) pause();
      else resume();
    });

    restartProgress();
    play();
  })();

  // ----- Testimonials Swiper -----
  if (typeof Swiper !== 'undefined' && document.querySelector('.testimonials-swiper')) {
    var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    new Swiper('.testimonials-swiper', {
      slidesPerView: 1,
      spaceBetween: 16,
      loop: true,
      speed: 650,
      autoplay: reduceMotion ? false : {
        delay: 4500,
        disableOnInteraction: false,
        pauseOnMouseEnter: true
      },
      pagination: {
        el: '.testimonials-swiper .swiper-pagination',
        clickable: true
      },
      navigation: {
        nextEl: '.testimonials-swiper .swiper-button-next',
        prevEl: '.testimonials-swiper .swiper-button-prev'
      },
      breakpoints: {
        576: { slidesPerView: 1.2, spaceBetween: 16 },
        768: { slidesPerView: 2, spaceBetween: 18 },
        992: { slidesPerView: 3, spaceBetween: 20 }
      }
    });
  }

  // ----- WOW.js (scroll reveal nhẹ) -----
  (function initWow() {
    var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var $wow = $('.wow');
    if (!$wow.length) return;

    if (reduceMotion || typeof WOW === 'undefined') {
      $wow.css('visibility', 'visible').removeClass('wow');
      return;
    }

    new WOW({
      boxClass: 'wow',
      animateClass: 'animate__animated',
      offset: 70,
      mobile: true,
      live: false
    }).init();
  })();

  // ----- Floating contact (Zalo / Hotline / Facebook) -----
  (function initCallFloat() {
    var $root = $('[data-call-float]');
    if (!$root.length) return;

    var $toggle = $root.find('.call-float-toggle');
    var $menu = $root.find('.call-float-menu');

    function setOpen(open) {
      $root.toggleClass('is-open', open);
      $toggle.attr('aria-expanded', open ? 'true' : 'false');
      $toggle.attr('aria-label', open ? 'Đóng liên hệ nhanh' : 'Mở liên hệ nhanh');
      if (open) $menu.prop('hidden', false);
      else $menu.prop('hidden', true);
    }

    $toggle.on('click', function (e) {
      e.stopPropagation();
      setOpen(!$root.hasClass('is-open'));
    });

    $(document).on('click', function (e) {
      if (!$root.hasClass('is-open')) return;
      if (!$(e.target).closest('[data-call-float]').length) setOpen(false);
    });

    $(document).on('keydown', function (e) {
      if (e.key === 'Escape') setOpen(false);
    });
  })();
});
