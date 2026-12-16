@php
  $footerBrand = 'Gia Sư Hà Mi';
  $footerProfileUrl = function ($url) {
    $url = trim((string) $url);
    if ($url === '') {
      return '';
    }
    if (!preg_match('#^https?://#i', $url)) {
      $url = 'https://' . ltrim($url, '/');
    }
    $path = trim((string) parse_url($url, PHP_URL_PATH), '/');
    return $path === '' ? '' : $url;
  };
  $footerLogo = filled(optional($setting)->logo_footer)
    ? $setting->logo_footer
    : (filled(optional($setting)->logo) ? $setting->logo : '/frontend/images/logo.jpg');
  $footerAbout = filled(optional($setting)->webname)
    ? $setting->webname
    : 'Nơi Gửi Gắm Niềm Tin - Đồng Hành Cùng Tri Thức. Kết nối học sinh & giáo viên tận tâm từ Lớp 1 – 12 và Luyện thi đại học.';
  $footerPhone = filled(optional($setting)->phone1) ? $setting->phone1 : '0986 212 714';
  $footerPhoneTel = preg_replace('/\D/', '', (string) $footerPhone);
  $footerPhone2 = trim((string) data_get($setting, 'phone2', ''));
  $footerPhone2Tel = preg_replace('/\D/', '', $footerPhone2);
  $footerEmail = trim((string) data_get($setting, 'email', ''));
  if ($footerEmail === '') {
    $footerEmail = 'giasuhami@gmail.com';
  }
  $footerAddress = trim((string) data_get($setting, 'address2', ''));
  if ($footerAddress === '') {
    $footerAddress = trim((string) data_get($setting, 'address1', ''));
  }
  if ($footerAddress === '') {
    $footerAddress = 'Tòa HH02B - KĐT Thanh Hà - Bình Minh - Hà Nội';
  }
  $footerSite = rtrim((string) config('app.url'), '/');
  if ($footerSite === '') {
    $footerSite = url('/');
  }
  $footerFacebook = $footerProfileUrl(data_get($setting, 'facebook', ''));
  if ($footerFacebook !== '' && stripos($footerFacebook, 'facebook.com') === false) {
    $footerFacebook = '';
  }
  $footerTiktok = $footerProfileUrl(data_get($setting, 'google', ''));
  if ($footerTiktok !== '' && stripos($footerTiktok, 'tiktok.com') === false) {
    $footerTiktok = '';
  }
  $footerInstagram = $footerProfileUrl(data_get($setting, 'fbPixel', ''));
  if ($footerInstagram !== '' && stripos($footerInstagram, 'instagram.com') === false) {
    $footerInstagram = '';
  }
  $footerZaloSetting = trim((string) data_get($setting, 'zalo', ''));
  if ($footerZaloSetting !== '') {
    $footerZalo = preg_match('#^https?://#i', $footerZaloSetting)
      ? $footerZaloSetting
      : 'https://zalo.me/' . preg_replace('/\D/', '', $footerZaloSetting);
  } else {
    $footerZalo = $footerPhoneTel !== '' ? 'https://zalo.me/' . $footerPhoneTel : 'https://zalo.me/0986212714';
  }
  $footerHome = route('home');
@endphp

  <!-- ===== FOOTER ===== -->
  <footer class="site-footer" id="lien-he">
    <div class="footer-wave" aria-hidden="true">
      <svg viewBox="0 0 1440 40" preserveAspectRatio="none">
        <path d="M0 30 Q 120 4 240 30 T 480 30 T 720 30 T 960 30 T 1200 30 T 1440 30 L1440 40 L0 40 Z" fill="#2f7d52"/>
        <path d="M0 28 Q 180 -8 360 28 T 720 28 T 1080 28 T 1440 28 L1440 40 L0 40 Z" fill="#0b3d24"/>
      </svg>
    </div>

    <div class="container-xl">
      <div class="row g-4 g-md-4">
        <div class="col-12 col-lg-5 wow animate__fadeInUp" data-wow-delay="0.05s">
          <div class="footer-brand">
            <img class="footer-logo" src="{{ $footerLogo }}" alt="Logo {{ $footerBrand }}">
            <span>{{ $footerBrand }}</span>
          </div>
          <p class="footer-about">{{ $footerAbout }}</p>
        </div>

        <div class="col-12 col-sm-6 col-lg-4 wow animate__fadeInUp" data-wow-delay="0.12s">
          <h3 class="footer-heading">Thông tin liên hệ</h3>
          <ul class="footer-list">
            <li>Hotline: <a href="tel:{{ $footerPhoneTel }}">{{ $footerPhone }}</a></li>
            @if ($footerPhone2 !== '' && $footerPhone2Tel !== $footerPhoneTel)
              <li>Hotline: <a href="tel:{{ $footerPhone2Tel }}">{{ $footerPhone2 }}</a></li>
            @endif
            <li>Email: <a class="footer-mono" href="mailto:{{ $footerEmail }}">{{ $footerEmail }}</a></li>
            <li>Website: <a href="{{ $footerSite }}">{{ preg_replace('#^https?://#', '', $footerSite) }}</a></li>
            <li>Địa chỉ: {{ $footerAddress }}</li>
          </ul>
          <div class="footer-social">
            @if ($footerFacebook !== '')
              <a href="{{ $footerFacebook }}" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
            @endif
            @if ($footerTiktok !== '')
              <a href="{{ $footerTiktok }}" target="_blank" rel="noopener noreferrer" aria-label="TikTok"><i class="bi bi-tiktok"></i></a>
            @endif
            @if ($footerInstagram !== '')
              <a href="{{ $footerInstagram }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
            @endif
            <a href="mailto:{{ $footerEmail }}" aria-label="Email"><i class="bi bi-envelope-fill"></i></a>
          </div>
        </div>

        <div class="col-12 col-sm-6 col-lg-3 wow animate__fadeInUp" data-wow-delay="0.18s">
          <h3 class="footer-heading">Liên kết nhanh</h3>
          <ul class="footer-list">
            <li><a href="{{ $footerHome }}">Trang chủ</a></li>
            <li><a href="{{ route('aboutUs') }}">Giới thiệu</a></li>
            <li><a href="{{ route('classList') }}">Danh sách lớp mới</a></li>
            <li><a href="{{ route('classList') }}">Đăng ký làm gia sư</a></li>
          </ul>
        </div>
      </div>
    </div>
  </footer>

  <!-- ===== FLOATING CONTACT ===== -->
  <div class="call-float" data-call-float>
    <div class="call-float-menu" id="callFloatMenu" hidden>
      <a class="call-float-item call-float-item--zalo" href="{{ $footerZalo }}" target="_blank" rel="noopener noreferrer" aria-label="Chat Zalo">
        <span class="call-float-icon" aria-hidden="true">
          <svg viewBox="0 0 48 48" width="22" height="22"><path fill="currentColor" d="M24.2 6C13.7 6 5.2 13.7 5.2 23.2c0 5.2 2.4 9.9 6.3 13.1V42l6.1-3.3c2 .6 4.2.9 6.5.9 10.5 0 19-7.7 19-17.2S34.7 6 24.2 6zm8.8 19.6H29l-4.1-5.3-4.1 5.3h-4V14.8h3.4v7.1l3.8-4.9h1.8l3.8 4.9v-7.1H29v10.8z"/></svg>
        </span>
        <span class="call-float-label">Zalo</span>
      </a>
      <a class="call-float-item call-float-item--phone" href="tel:{{ $footerPhoneTel }}" aria-label="Gọi hotline {{ $footerPhone }}">
        <span class="call-float-icon" aria-hidden="true"><i class="bi bi-telephone-fill"></i></span>
        <span class="call-float-label">Hotline</span>
      </a>
      @if ($footerFacebook !== '')
        <a class="call-float-item call-float-item--fb" href="{{ $footerFacebook }}" target="_blank" rel="noopener noreferrer" aria-label="Facebook {{ $footerBrand }}">
          <span class="call-float-icon" aria-hidden="true"><i class="bi bi-facebook"></i></span>
          <span class="call-float-label">Facebook</span>
        </a>
      @endif
    </div>

    <button type="button" class="call-float-toggle" aria-expanded="false" aria-controls="callFloatMenu" aria-label="Mở liên hệ nhanh">
      <i class="bi bi-headset call-float-toggle-open" aria-hidden="true"></i>
      <i class="bi bi-x-lg call-float-toggle-close" aria-hidden="true"></i>
      <span class="call-float-pulse" aria-hidden="true"></span>
    </button>
  </div>
