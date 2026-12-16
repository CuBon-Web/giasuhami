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
    $postTitle = languageName($blog_detail->title);
    $postDesc = languageName($blog_detail->description ?? '');
    $postContent = languageName($blog_detail->content ?? '');
    $postImage = $absUrl($blog_detail->image ?? '');
    $postDate = optional($blog_detail->created_at)->format('d/m/Y');
    $postAuthor = languageName($blog_detail->author ?: 'Admin');
    $cateModel = optional($blog_detail->cate);
    $cateSlug = $cateModel->slug ?: $blog_detail->category;
    $cateName = languageName($cateModel->name ?: $blog_detail->category);
    $newsCates = $blogCate ?? collect();
    $recentBlogs = $blognew ?? collect();
    $postTags = $blogTags ?? [];
    $relatedPosts = collect($bloglq ?? [])->where('id', '!=', $blog_detail->id)->take(3);
    $lazyPng = asset('frontend/images/lazy.png');
    $crumbBanner = collect($banner ?? [])->first(function ($slide) {
        return filled(optional($slide)->image);
    });
    $crumbImage = $blog_detail->image ?: (optional($crumbBanner)->image ?: asset('frontend/images/banner1.jpg'));
    $crumbImageUrl = $absUrl($crumbImage);
@endphp
@section('title')
    {{ $blog_detail->seo_title ? $blog_detail->seo_title : $postTitle }}
@endsection
@section('description')
    {{ $blog_detail->meta_description ? $blog_detail->meta_description : $postDesc }}
@endsection
@section('image')
    {{ $postImage }}
@endsection
@section('schema')
    @php
        $cleanText = function ($value) {
            $text = (string) $value;
            // Remove zero-width chars that usually appear from copy/paste.
            return preg_replace('/[\x{200B}-\x{200D}\x{FEFF}]/u', '', $text);
        };
        $jsonFlags = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES;
        $schemaTitle = $cleanText($postTitle);
        $postDescription = $cleanText(
            $blog_detail->meta_description ?: strip_tags($postDesc)
        );
        $postContentText = trim($cleanText(strip_tags($postContent)));
        preg_match_all('/[\p{L}\p{N}]+/u', $postContentText, $wordMatches);
        $postWordCount = count($wordMatches[0]);
        $postUrl = url()->current();
        $homeUrl = route('home');
        $categoryUrl = $cateSlug ? route('listCateBlog', ['slug' => $cateSlug]) : route('allListBlog');
        $schemaCateName = $cleanText($cateName);
        $siteName = $setting->webname ?? ($setting->company ?? 'Website');
        $publisherName = $setting->company ?? $siteName;
        $publisherLogo = !empty($setting->logo) ? url($setting->logo) : $postImage;
    @endphp
    <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "WebSite",
      "@id": {!! json_encode(url('/') . '#website', $jsonFlags) !!},
      "url": {!! json_encode(url('/'), $jsonFlags) !!},
      "name": {!! json_encode($siteName, $jsonFlags) !!}
    },
    {
      "@type": "Organization",
      "@id": {!! json_encode(url('/') . '#organization', $jsonFlags) !!},
      "name": {!! json_encode($publisherName, $jsonFlags) !!},
      "url": {!! json_encode(url('/'), $jsonFlags) !!},
      "logo": {
        "@type": "ImageObject",
        "url": {!! json_encode($publisherLogo, $jsonFlags) !!}
      }
    },
    {
      "@type": "BreadcrumbList",
      "@id": {!! json_encode($postUrl . '#breadcrumb', $jsonFlags) !!},
      "itemListElement": [
        {
          "@type": "ListItem",
          "position": 1,
          "name": "Trang chủ",
          "item": {!! json_encode($homeUrl, $jsonFlags) !!}
        },
        {
          "@type": "ListItem",
          "position": 2,
          "name": {!! json_encode($schemaCateName, $jsonFlags) !!},
          "item": {!! json_encode($categoryUrl, $jsonFlags) !!}
        },
        {
          "@type": "ListItem",
          "position": 3,
          "name": {!! json_encode($schemaTitle, $jsonFlags) !!},
          "item": {!! json_encode($postUrl, $jsonFlags) !!}
        }
      ]
    },
    {
      "@type": "BlogPosting",
      "@id": {!! json_encode($postUrl . '#article', $jsonFlags) !!},
      "mainEntityOfPage": {
        "@type": "WebPage",
        "@id": {!! json_encode($postUrl, $jsonFlags) !!}
      },
      "headline": {!! json_encode($schemaTitle, $jsonFlags) !!},
      "description": {!! json_encode($postDescription, $jsonFlags) !!},
      "articleSection": {!! json_encode($schemaCateName, $jsonFlags) !!},
      "keywords": {!! json_encode(implode(', ', $postTags), $jsonFlags) !!},
      "inLanguage": "vi-VN",
      "wordCount": {{ $postWordCount }},
      "datePublished": {!! json_encode(optional($blog_detail->created_at)->toIso8601String(), $jsonFlags) !!},
      "dateModified": {!! json_encode(optional($blog_detail->updated_at)->toIso8601String(), $jsonFlags) !!},
      "image": [
        {
          "@type": "ImageObject",
          "url": {!! json_encode($postImage, $jsonFlags) !!}
        }
      ],
      "author": {
        "@type": "Person",
        "name": {!! json_encode($cleanText($postAuthor), $jsonFlags) !!}
      },
      "publisher": {
        "@type": "Organization",
        "name": "Gia Sư Hà Mi",
        "@id": {!! json_encode(url('/') . '#organization', $jsonFlags) !!}
      }
    }
  ]
}
</script>
@endsection
@section('css')
<link rel="preload" as="style" type="text/css" href="{{ asset('frontend/css/blog-detail.css') }}?v=1" />
<link href="{{ asset('frontend/css/blog-detail.css') }}?v=1" rel="stylesheet" type="text/css" />
@endsection
@section('js')

@endsection
@section('content')
<div class="bodywrap blog-detail-page">
  <section class="bread-crumb">
    <div class="shop-crumb-banner" style="background-image: url('{{ $crumbImageUrl }}');">
      <div class="container">
        <div class="shop-crumb-content">
          <h1>{{ $postTitle }}</h1>
          <ul class="breadcrumb">
            <li class="home">
              <a href="{{ route('home') }}"><span>Trang chủ</span></a>
              <span class="mr_lr">&gt;</span>
            </li>
            <li>
              <a href="{{ route('allListBlog') }}"><span>Tin tức</span></a>
              <span class="mr_lr">&gt;</span>
            </li>
            @if ($cateSlug)
            <li>
              <a href="{{ route('listCateBlog', ['slug' => $cateSlug]) }}"><span>{{ $cateName }}</span></a>
              <span class="mr_lr">&gt;</span>
            </li>
            @endif
            <li><strong><span>{{ \Illuminate\Support\Str::limit($postTitle, 48) }}</span></strong></li>
          </ul>
        </div>
      </div>
    </div>
  </section>

  <div class="blog_wrapper layout-blog" itemscope itemtype="https://schema.org/Blog">
    <meta itemprop="name" content="{{ $postTitle }}">
    <meta itemprop="description" content="{{ $postDesc }}">
    <div class="container">
      <h1 class="title-page d-none">
        <span>{{ $postTitle }}</span>
      </h1>
      <div class="row article-main">
        <div class="right-content col-lg-9 col-12">
          <article class="article-details clearfix">
            @if ($postImage)
            <div class="article-cover">
              <img src="{{ $postImage }}" alt="{{ $postTitle }}">
            </div>
            @endif
            <div class="article-body">
              @if ($cateSlug)
              <a class="article-cate" href="{{ route('listCateBlog', ['slug' => $cateSlug]) }}">{{ $cateName }}</a>
              @endif
              <h1 class="article-title">{{ $postTitle }}</h1>
              <div class="posts">
                @if ($postDate)
                <div class="time-post f">
                  <svg aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path fill="currentColor" d="M256 8C119 8 8 119 8 256s111 248 248 248 248-111 248-248S393 8 256 8zm216 248c0 118.7-96.1 216-216 216-118.7 0-216-96.1-216-216 0-118.7 96.1-216 216-216 118.7 0 216 96.1 216 216zm-148.9 88.3l-81.2-59c-3.1-2.3-4.9-5.9-4.9-9.7V116c0-6.6 5.4-12 12-12h14c6.6 0 12 5.4 12 12v146.3l70.5 51.3c5.4 3.9 6.5 11.4 2.6 16.8l-8.2 11.3c-3.9 5.3-11.4 6.5-16.8 2.6z"></path></svg>
                  {{ $postDate }}
                </div>
                @endif
                <div class="time-post">
                  <svg aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path fill="currentColor" d="M224 256c70.7 0 128-57.3 128-128S294.7 0 224 0 96 57.3 96 128s57.3 128 128 128zm89.6 32h-16.7c-22.2 10.2-46.9 16-72.9 16s-50.6-5.8-72.9-16h-16.7C60.2 288 0 348.2 0 422.4V464c0 26.5 21.5 48 48 48h352c26.5 0 48-21.5 48-48v-41.6c0-74.2-60.2-134.4-134.4-134.4z"></path></svg>
                  <span>{{ $postAuthor }}</span>
                </div>
              </div>

              <div class="article-content rte">
                {!! $postContent !!}
              </div>

              @if (!empty($postTags))
              <div class="article-tags">
                @foreach ($postTags as $tag)
                <a href="{{ route('listBlogTag', ['tag' => urlencode($tag)]) }}">#{{ $tag }}</a>
                @endforeach
              </div>
              @endif

              <div class="share-group d-flex align-items-center mt-3">
                <strong class="share-group__heading mr-3">Chia sẻ</strong>
                <div class="share-group__list">
                  <a class="share-group__item facebook" title="Chia sẻ lên Facebook" target="_blank" href="http://www.facebook.com/sharer.php?u={{ url()->current() }}">
                    <img width="100" height="100" src="{{ url('frontend/images/icon_face.png') }}" alt="Facebook">
                  </a>
                  <a class="share-group__item pinterest" title="Chia sẻ lên Pinterest" target="_blank" href="http://pinterest.com/pin/create/button/?url={{ url()->current() }}">
                    <img width="100" height="100" src="{{ url('frontend/images/icon_print.png') }}" alt="Pinterest">
                  </a>
                  <a class="share-group__item twitter" target="_blank" title="Chia sẻ lên Twitter" href="http://twitter.com/share?text={{ url()->current() }}">
                    <img width="100" height="100" src="{{ url('frontend/images/icon_tw.png') }}" alt="Twitter">
                  </a>
                </div>
              </div>
            </div>
          </article>

          @if ($relatedPosts->count())
          <div class="blog-related">
            <h2>Bài viết liên quan</h2>
            <div class="blog-related-grid">
              @foreach ($relatedPosts as $item)
              @php
                $relatedTitle = languageName($item->title);
                $relatedUrl = route('detailBlog', ['slug' => $item->slug]);
              @endphp
              <a class="blog-related-card" href="{{ $relatedUrl }}" title="{{ $relatedTitle }}">
                <img src="{{ $lazyPng }}" data-src="{{ $absUrl($item->image) }}" class="lazyload" alt="{{ $relatedTitle }}">
                <span>{{ $relatedTitle }}</span>
              </a>
              @endforeach
            </div>
          </div>
          @endif
        </div>

        <div class="blog_left_base col-lg-3 col-12">
          <div class="aside-blog-right">
            @if ($newsCates->count())
            <div class="blog_noibat">
              <h2 class="h2_sidebar_blog">Danh mục tin tức</h2>
              <ul class="blog-cate-list">
                <li>
                  <a href="{{ route('allListBlog') }}">Tất cả tin tức</a>
                </li>
                @foreach ($newsCates as $cate)
                <li class="{{ $cateSlug === $cate->slug ? 'active' : '' }}">
                  <a href="{{ route('listCateBlog', ['slug' => $cate->slug]) }}">{{ languageName($cate->name) }}</a>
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

            @if (!empty($postTags))
            <div class="blog_noibat">
              <h2 class="h2_sidebar_blog">Tags</h2>
              <div class="blog-tag-list">
                @foreach ($postTags as $tag)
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
