@php
   $headerPhone = filled(optional($setting)->phone1) ? $setting->phone1 : '0986 212 714';
   $headerPhoneTel = preg_replace('/[^\d+]/', '', (string) $headerPhone);
   $headerLogo = filled(optional($setting)->logo) ? $setting->logo : '/frontend/images/logo.jpg';
   $headerBrand = 'Gia Sư Hà Mi';
   $isHome = request()->routeIs('home');
@endphp

  <!-- ===== TOP BAR ===== -->
  <div class="topbar">
    <div class="container-xl d-flex align-items-center gap-3">
      <a class="phone" href="tel:{{ $headerPhoneTel }}"><i class="bi bi-telephone"></i>{{ $headerPhone }}</a>
      <span class="divider"></span>
      <a class="apply" href="{{ route('classList') }}">Ứng tuyển làm gia sư</a>
    </div>
  </div>

  <!-- ===== HEADER ===== -->
  <header class="site-header sticky-top">
    <nav class="navbar navbar-expand-lg py-2">
      <div class="container-xl">
        <a class="brand" href="{{ route('home') }}" title="{{ $headerBrand }}">
          <img class="brand-logo" src="{{ $headerLogo }}" alt="Logo {{ $headerBrand }}">
          <span>
            <span class="brand-name d-block">{{ $headerBrand }}</span>
            <span class="brand-slogan d-block">Tận tâm từng buổi học</span>
          </span>
        </a>

        <button class="navbar-toggler border-0 shadow-none" type="button"
                data-bs-toggle="collapse" data-bs-target="#mainNav"
                aria-controls="mainNav" aria-expanded="false" aria-label="Mở menu">
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-end" id="mainNav">
          <ul class="navbar-nav align-items-lg-center">
            <li class="nav-item">
              <a class="nav-link{{ $isHome ? ' active' : '' }}" href="{{ route('home') }}">Trang chủ</a>
            </li>
            <li class="nav-item">
              <a class="nav-link{{ request()->routeIs('aboutUs') ? ' active' : '' }}" href="{{ route('aboutUs') }}">Giới thiệu</a>
            </li>
            <li class="nav-item">
              <a class="nav-link{{ request()->routeIs('classList') ? ' active' : '' }}" href="{{ route('classList') }}">Danh sách lớp mới</a>
            </li>
            <li class="nav-item">
              <a class="nav-link{{ request()->routeIs('allListBlog', 'listCateBlog', 'listTypeBlog', 'detailBlog', 'listBlogTag') ? ' active' : '' }}" href="{{ route('allListBlog') }}">Blog</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="{{ $isHome ? '#dang-ky' : route('home') . '#dang-ky' }}">Đăng ký học gia sư</a>
            </li>
            <li class="nav-item">
              <a class="nav-link{{ request()->routeIs('lienHe') ? ' active' : '' }}" href="{{ route('lienHe') }}">Liên hệ</a>
            </li>
          </ul>
        </div>
      </div>
    </nav>
  </header>
