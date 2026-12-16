@extends('layouts.main.master')
@php
    $absUrl = function ($path) {
        $value = trim((string) $path);
        if ($value === '') {
            return '';
        }
        if (preg_match('#^https?://#i', $value)) {
            return $value;
        }
        return url($value);
    };
    $pageTitle = $title_page ?? 'Tin tức';
    $cateName = $cate_name ?? '';
    $typeName = $type_name ?? '';
    $currentCateSlug = $currentCateSlug ?? '';
    $currentTypeSlug = $currentTypeSlug ?? '';
    $newsCates = $blogCate ?? collect();
    $recentBlogs = $blognew ?? collect();
    $popularTags = $popularBlogTags ?? [];
    $lazyPng = asset('frontend/images/lazy.png');
    $crumbBanner = collect($banner ?? [])->first(function ($slide) {
        return filled(optional($slide)->image);
    });
    $firstPostImage = optional(optional($blog)->first())->image;
    $crumbImage = $firstPostImage ?: (optional($crumbBanner)->image ?: asset('frontend/images/banner1.jpg'));
    $crumbImageUrl = $absUrl($crumbImage);
    $ogImage = $firstPostImage ?: (optional($crumbBanner)->image ?: ($setting->logo ?? ''));
@endphp
@section('title')
{{ $pageTitle }}
@endsection
@section('description')
Bài viết {{ $pageTitle }} của Gia Sư Hà Mi: kinh nghiệm học tập, luyện thi và chọn gia sư 1-1.
@endsection
@section('image')
{{ $absUrl($ogImage) }}
@endsection
@section('schema')
@php
    $cleanText = function ($value) {
        $text = (string) $value;
        // Remove zero-width chars that usually appear from copy/paste.
        return preg_replace('/[\x{200B}-\x{200D}\x{FEFF}]/u', '', $text);
    };
    $jsonFlags = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES;
    $currentUrl = url()->current();
    $homeUrl = route('home');
    $siteUrl = url('/');
    $categoryUrl = $currentCateSlug
        ? route('listCateBlog', ['slug' => $currentCateSlug])
        : route('allListBlog');
    $pageTitleSchema = $cleanText($pageTitle);
    $siteName = 'Gia Sư Hà Mi';
    $publisherName = 'Gia Sư Hà Mi';
    $publisherLogo = !empty($setting->logo)
        ? url($setting->logo)
        : (!empty($banner[0]->image) ? url($banner[0]->image) : null);

    $itemListElements = [];
    foreach ($blog as $index => $item) {
        $postUrl = route('detailBlog', ['slug' => $item->slug]);
        $postImage = !empty($item->image) ? $absUrl($item->image) : null;
        $itemListElements[] = [
            '@type' => 'ListItem',
            'position' => $index + 1,
            'url' => $postUrl,
            'item' => array_filter([
                '@type' => 'BlogPosting',
                'headline' => $cleanText(languageName($item->title)),
                'description' => $cleanText(strip_tags(languageName($item->description))),
                'datePublished' => optional($item->created_at)->toIso8601String(),
                'image' => $postImage,
                'mainEntityOfPage' => $postUrl,
            ], function ($value) {
                return !is_null($value) && $value !== '';
            }),
        ];
    }

    $schemaGraph = [
        [
            '@type' => 'WebSite',
            '@id' => $siteUrl . '#website',
            'url' => $siteUrl,
            'name' => $siteName,
            'inLanguage' => 'vi-VN',
        ],
        array_filter([
            '@type' => 'Organization',
            '@id' => $siteUrl . '#organization',
            'name' => $publisherName,
            'url' => $siteUrl,
            'logo' => $publisherLogo ? [
                '@type' => 'ImageObject',
                'url' => $publisherLogo,
            ] : null,
        ], function ($value) {
            return !is_null($value) && $value !== '';
        }),
        [
            '@type' => 'BreadcrumbList',
            '@id' => $currentUrl . '#breadcrumb',
            'itemListElement' => [
                [
                    '@type' => 'ListItem',
                    'position' => 1,
                    'name' => 'Trang chủ',
                    'item' => $homeUrl,
                ],
                [
                    '@type' => 'ListItem',
                    'position' => 2,
                    'name' => $pageTitleSchema,
                    'item' => $categoryUrl,
                ],
            ],
        ],
        [
            '@type' => 'CollectionPage',
            '@id' => $currentUrl . '#collection',
            'url' => $currentUrl,
            'name' => $pageTitleSchema,
            'description' => $pageTitleSchema,
            'inLanguage' => 'vi-VN',
            'isPartOf' => [
                '@type' => 'WebSite',
                '@id' => $siteUrl . '#website',
            ],
        ],
        [
            '@type' => 'ItemList',
            '@id' => $currentUrl . '#itemlist',
            'name' => $pageTitleSchema,
            'numberOfItems' => count($itemListElements),
            'itemListElement' => $itemListElements,
        ],
    ];
@endphp
<script type="application/ld+json">{!! json_encode(['@context' => 'https://schema.org', '@graph' => $schemaGraph], $jsonFlags) !!}</script>
@endsection
@section('css')
<link rel="preload" as="style" type="text/css" href="{{ asset('frontend/css/blog-list.css') }}?v=1" />
<link href="{{ asset('frontend/css/blog-list.css') }}?v=1" rel="stylesheet" type="text/css" />
@endsection
@section('js')

@endsection
@section('content')
<div class="bodywrap blog-list-page">
  <section class="bread-crumb">
    <div class="shop-crumb-banner" style="background-image: url('{{ $crumbImageUrl }}');">
      <div class="container">
        <div class="shop-crumb-content">
          <h1>{{ $pageTitle }}</h1>
          <p>Cập nhật tin tức, kiến thức và hoạt động mới nhất</p>
          <ul class="breadcrumb">
            <li class="home">
              <a href="{{ route('home') }}"><span>Trang chủ</span></a>
              <span class="mr_lr">&gt;</span>
            </li>
            @if ($currentCateSlug || $typeName)
            <li>
              <a href="{{ route('allListBlog') }}"><span>Tin tức</span></a>
              <span class="mr_lr">&gt;</span>
            </li>
            @endif
            @if ($typeName && $currentCateSlug)
            <li>
              <a href="{{ route('listCateBlog', ['slug' => $currentCateSlug]) }}"><span>{{ $cateName }}</span></a>
              <span class="mr_lr">&gt;</span>
            </li>
            @endif
            <li><strong><span>{{ $pageTitle }}</span></strong></li>
          </ul>
        </div>
      </div>
    </div>
  </section>

  <div class="blog_wrapper layout-blog" itemscope itemtype="https://schema.org/Blog">
    <meta itemprop="name" content="{{ $pageTitle }}">
    <meta itemprop="description" content="{{ $pageTitle }}">
    <div class="container">
      <h1 class="title-page d-none">
        <span>{{ $pageTitle }}</span>
      </h1>
      <div class="row">
        <div class="right-content col-lg-9 col-12">
          <div class="list-blogs">
            @if ($blog->count())
            <div class="row row-fix">
              @foreach ($blog as $item)
              @php
                $itemTitle = languageName($item->title);
                $itemDesc = strip_tags(languageName($item->description));
                $itemUrl = route('detailBlog', ['slug' => $item->slug]);
                $itemImage = $absUrl($item->image);
                $itemDate = optional($item->created_at)->format('d/m/Y');
              @endphp
              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 col-fix">
                <div class="item-blog">
                  <div class="block-thumb">
                    <a class="thumb" href="{{ $itemUrl }}" title="{{ $itemTitle }}">
                      <img width="600" height="380" class="lazyload" src="{{ $lazyPng }}" data-src="{{ $itemImage }}" alt="{{ $itemTitle }}">
                      @if ($itemDate)
                      <div class="time-post">{{ $itemDate }}</div>
                      @endif
                    </a>
                  </div>
                  <div class="block-content">
                    <h3><a href="{{ $itemUrl }}" title="{{ $itemTitle }}">{{ $itemTitle }}</a></h3>
                    @if ($itemDesc)
                    <p class="justify">{{ $itemDesc }}</p>
                    @endif
                    <div class="button-more-style">
                      <a href="{{ $itemUrl }}" title="Đọc tiếp">Đọc tiếp
                        <span class="icon">
                          <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M7 12H17M17 12L13 8M17 12L13 16" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                          </svg>
                        </span>
                      </a>
                    </div>
                  </div>
                </div>
              </div>
              @endforeach
            </div>
            <div class="text-center">
              <nav class="clearfix relative nav_pagi w_100 blog-pagination">
                {{ $blog->links() }}
              </nav>
            </div>
            @else
            <div class="blog-empty">
              <p>Chưa có bài viết nào trong mục này.</p>
            </div>
            @endif
          </div>
        </div>
        <div class="blog_left_base col-lg-3 col-12">
          <div class="aside-blog-right">
            @if ($newsCates->count())
            <div class="blog_noibat">
              <h2 class="h2_sidebar_blog">Danh mục tin tức</h2>
              <ul class="blog-cate-list">
                <li class="{{ empty($currentCateSlug) ? 'active' : '' }}">
                  <a href="{{ route('allListBlog') }}">Tất cả tin tức</a>
                </li>
                @foreach ($newsCates as $cate)
                @php
                  $sidebarCateName = languageName($cate->name);
                  $sidebarTypes = $cate->typeCate ?? collect();
                  $isActiveCate = $currentCateSlug === $cate->slug && empty($currentTypeSlug);
                @endphp
                <li class="{{ $isActiveCate ? 'active' : '' }}">
                  <a href="{{ route('listCateBlog', ['slug' => $cate->slug]) }}">{{ $sidebarCateName }}</a>
                  @if ($sidebarTypes->count())
                  <ul>
                    @foreach ($sidebarTypes as $type)
                    <li class="{{ $currentTypeSlug === $type->slug ? 'active' : '' }}">
                      <a href="{{ route('listTypeBlog', ['slug' => $type->slug]) }}">{{ languageName($type->name) }}</a>
                    </li>
                    @endforeach
                  </ul>
                  @endif
                </li>
                @endforeach
              </ul>
            </div>
            @endif

            @if (!empty($recentBlogs) && $recentBlogs->count())
            <div class="blog_noibat">
              <h2 class="h2_sidebar_blog">
                <a href="{{ route('allListBlog') }}" title="Bài viết mới">Bài viết mới</a>
              </h2>
              <div class="blog_content">
                @foreach ($recentBlogs as $item)
                @php
                  $recentTitle = languageName($item->title);
                  $recentUrl = route('detailBlog', ['slug' => $item->slug]);
                @endphp
                <div class="item clearfix">
                  <div class="post-thumb">
                    <a class="image-blog scale_hover" href="{{ $recentUrl }}" title="{{ $recentTitle }}">
                      <img width="600" height="380" class="img_blog lazyload" src="{{ $lazyPng }}" data-src="{{ $absUrl($item->image) }}" alt="{{ $recentTitle }}">
                    </a>
                  </div>
                  <div class="contentright">
                    <h3><a title="{{ $recentTitle }}" href="{{ $recentUrl }}">{{ $recentTitle }}</a></h3>
                  </div>
                </div>
                @endforeach
              </div>
            </div>
            @endif

            @if (!empty($popularTags))
            <div class="blog_noibat">
              <h2 class="h2_sidebar_blog">Tags</h2>
              <div class="blog-tag-list">
                @foreach ($popularTags as $tag)
                <a href="{{ route('listBlogTag', ['tag' => urlencode($tag)]) }}">#{{ $tag }}</a>
                @endforeach
              </div>
            </div>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
