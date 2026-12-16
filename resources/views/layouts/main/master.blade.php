<!DOCTYPE html>
<html lang="vi">
   <head>
      @php
      $seoCanonical = trim($__env->yieldContent('canonical')) ?: seo_canonical_url();
      $seoRobots = trim($__env->yieldContent('robots')) ?: seo_robots_directive();
      $seoSiteName = 'Gia Sư Hà Mi';
      $seoTitle = trim($__env->yieldContent('title'));
      if ($seoTitle === '') {
          $seoTitle = $seoSiteName . ' | Gia sư 1-1 tại nhà và online';
      } elseif (mb_stripos($seoTitle, 'Hà Mi') === false) {
          $seoTitle .= ' | ' . $seoSiteName;
      }
      $seoDescription = trim(preg_replace('/\s+/u', ' ', $__env->yieldContent('description')));
      if ($seoDescription === '') {
          $seoDescription = 'Gia Sư Hà Mi kết nối gia sư 1-1 từ lớp 1 đến luyện thi đại học, dạy kèm tại Hà Nội và online toàn quốc.';
      }
      $seoImage = trim($__env->yieldContent('image'));
      if ($seoImage === '' && filled(optional($setting)->logo)) {
          $seoImage = preg_match('#^https?://#i', $setting->logo) ? $setting->logo : url($setting->logo);
      }
      @endphp
      <meta charset="UTF-8" />
      <meta name="theme-color" content="#0b3d24">
      <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests" />
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>{{ $seoTitle }}</title>
      <meta http-equiv="Content-Language" content="vi" />
      <link rel="alternate" href="{{ $seoCanonical }}" hreflang="vi" />
      <link rel="alternate" href="{{ $seoCanonical }}" hreflang="x-default" />
      <meta name="description" content="{{ $seoDescription }}">
      <meta name="robots" content="{{ $seoRobots }}" />
      <meta name="googlebot" content="{{ $seoRobots }}">
      <meta name="revisit-after" content="3 days" />
      <meta name="rating" content="General">
      <meta name="application-name" content="{{ $seoSiteName }}" />
      <meta name="msapplication-TileColor" content="#0b3d24" />
      <meta name="apple-mobile-web-app-capable" content="yes" />
      <meta name="apple-mobile-web-app-title" content="{{ $seoSiteName }}" />
      @if ($seoImage)
      <link rel="apple-touch-icon-precomposed" href="{{ $seoImage }}" sizes="700x700">
      @endif
      <meta property="og:url" content="{{ $seoCanonical }}">
      <meta property="og:title" content="{{ $seoTitle }}">
      <meta property="og:description" content="{{ $seoDescription }}">
      @if ($seoImage !== '')
      <meta property="og:image" content="{{ $seoImage }}">
      <meta property="og:image:alt" content="{{ $seoTitle }}">
      @endif
      <meta property="og:site_name" content="{{ $seoSiteName }}">
      <meta property="og:type" content="website" />
      <meta property="og:locale" content="vi_VN" />
      <meta name="twitter:card" content="{{ $seoImage !== '' ? 'summary_large_image' : 'summary' }}" />
      <meta name="twitter:title" content="{{ $seoTitle }}" />
      <meta name="twitter:description" content="{{ $seoDescription }}" />
      @if ($seoImage !== '')
      <meta name="twitter:image" content="{{ $seoImage }}" />
      @endif
      <meta name="twitter:url" content="{{ $seoCanonical }}" />
      <meta itemprop="name" content="{{ $seoTitle }}">
      <meta itemprop="description" content="{{ $seoDescription }}">
      @if ($seoImage !== '')
      <meta itemprop="image" content="{{ $seoImage }}">
      @endif
      <meta itemprop="url" content="{{ $seoCanonical }}">
      <link rel="canonical" href="{{ $seoCanonical }}">
      @if ($seoImage)
      <link rel="image_src" href="{{ $seoImage }}" />
      @endif
      <link rel="shortcut icon" href="{{ url('' . $setting->favicon) }}" type="image/x-icon">
      <link rel="icon" href="{{ url('' . $setting->favicon) }}" type="image/x-icon">
      <meta name="csrf-token" content="{{ csrf_token() }}" />
      @hasSection('schema')
      @yield('schema')
      @else
      @include('partials.seo-organization')
      @endif
      <!-- Styles Include -->
	  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
	  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
	  <link href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" rel="stylesheet">
	  <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">
	  <link href="/frontend/css/fonts.css" rel="stylesheet">
	  <link href="/frontend/css/style.css" rel="stylesheet">
      @yield('css')
   </head>
   <body>
     @include('layouts.header.index')
	@yield('content')
	@include('layouts.footer.index')
	<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/wow/1.1.2/wow.min.js"></script>
  
	<script src="/frontend/js/main.js?v=2"></script>
      @yield('js')
   </body>
</html>