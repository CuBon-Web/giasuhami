@extends('layouts.main.master')
@php
    $projectName = $detail->name;
    $projectDesc = languageName($detail->description ?? '');
    $projectContent = languageName($detail->content ?? '');
    $projectCateName = optional($detail->cateProject)->name;
    $projectCateSlug = optional($detail->cateProject)->slug;
    $gallery = $gallery ?? [];
    $cover = $gallery[0] ?? firstBeforeAfterImage($detail->images ?? '');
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
    $coverUrl = $absUrl($cover);
    $crumbBanner = collect($banner ?? [])->first(function ($slide) {
        return filled(optional($slide)->image);
    });
    $crumbImage = $cover ?: (optional($crumbBanner)->image ?: asset('frontend/images/banner1.jpg'));
    $crumbImageUrl = $absUrl($crumbImage);
@endphp
@section('title')
    {{ $projectName }}
@endsection
@section('description')
    {{ $projectDesc ?: $projectName }}
@endsection
@section('image')
    {{ url($cover ?: ($setting->logo ?? '')) }}
@endsection
@section('css')
<link rel="preload" as="style" type="text/css" href="{{ asset('frontend/css/project-page.css') }}?v=3" />
<link href="{{ asset('frontend/css/project-page.css') }}?v=3" rel="stylesheet" type="text/css" />
@endsection
@section('js')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var lightbox = document.getElementById('projectLightbox');
        if (!lightbox) return;
        var imageEl = lightbox.querySelector('img');
        var images = [];
        document.querySelectorAll('[data-project-gallery]').forEach(function (btn) {
            var src = btn.getAttribute('data-src');
            if (src && images.indexOf(src) === -1) images.push(src);
        });
        var current = 0;

        function openAt(index) {
            if (!images.length) return;
            current = (index + images.length) % images.length;
            imageEl.src = images[current];
            lightbox.classList.add('is-open');
            document.body.style.overflow = 'hidden';
        }

        function closeBox() {
            lightbox.classList.remove('is-open');
            document.body.style.overflow = '';
        }

        document.querySelectorAll('[data-project-gallery]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var src = btn.getAttribute('data-src') || '';
                var index = images.indexOf(src);
                openAt(index < 0 ? 0 : index);
            });
        });

        lightbox.querySelector('.project-lightbox__close').addEventListener('click', closeBox);
        lightbox.querySelector('.project-lightbox__nav.prev').addEventListener('click', function () {
            openAt(current - 1);
        });
        lightbox.querySelector('.project-lightbox__nav.next').addEventListener('click', function () {
            openAt(current + 1);
        });
        lightbox.addEventListener('click', function (event) {
            if (event.target === lightbox) closeBox();
        });
        document.addEventListener('keydown', function (event) {
            if (!lightbox.classList.contains('is-open')) return;
            if (event.key === 'Escape') closeBox();
            if (event.key === 'ArrowLeft') openAt(current - 1);
            if (event.key === 'ArrowRight') openAt(current + 1);
        });
    });
</script>
@endsection
@section('content')
<div class="bodywrap project-page project-page--detail">
    <section class="bread-crumb">
        <div class="shop-crumb-banner" style="background-image: url('{{ $crumbImageUrl }}');">
            <div class="container">
                <div class="shop-crumb-content">
                    <h1>{{ $projectName }}</h1>
                    <ul class="breadcrumb">
                        <li class="home">
                            <a href="{{ route('home') }}"><span>Trang chủ</span></a>
                            <span class="mr_lr">&gt;</span>
                        </li>
                        <li>
                            <a href="{{ route('duanTieuBieu') }}"><span>Dự án</span></a>
                            <span class="mr_lr">&gt;</span>
                        </li>
                        @if ($projectCateSlug)
                        <li>
                            <a href="{{ route('projectCategory', ['slug' => $projectCateSlug]) }}"><span>{{ $projectCateName }}</span></a>
                            <span class="mr_lr">&gt;</span>
                        </li>
                        @endif
                        <li><strong><span>{{ $projectName }}</span></strong></li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section class="project-section">
        <div class="container">
            <div class="project-detail-hero">
                <div class="project-detail-media">
                    <div class="project-detail-mainimg">
                        @if ($coverUrl)
                        <button type="button" data-project-gallery data-src="{{ $coverUrl }}" aria-label="Xem ảnh lớn">
                            <img src="{{ $coverUrl }}" alt="{{ $projectName }}">
                            <span class="project-detail-zoom">Phóng to</span>
                        </button>
                        @endif
                    </div>
                    @if (count($gallery) > 1)
                    <div class="project-detail-thumbs">
                        @foreach ($gallery as $imgUrl)
                        @php $thumbUrl = $absUrl($imgUrl); @endphp
                        @if ($thumbUrl)
                        <button type="button" data-project-gallery data-src="{{ $thumbUrl }}" aria-label="Xem ảnh phóng to">
                            <img src="{{ $thumbUrl }}" alt="{{ $projectName }}">
                        </button>
                        @endif
                        @endforeach
                    </div>
                    @endif
                </div>
                <div class="project-detail-info">
                    @if ($projectCateName)
                    <a class="project-detail-cate" href="{{ route('projectCategory', ['slug' => $projectCateSlug]) }}">{{ $projectCateName }}</a>
                    @endif
                    <h1 class="project-detail-info__title">{{ $projectName }}</h1>
                    @if ($projectDesc)
                    <div class="project-detail-desc">{{ $projectDesc }}</div>
                    @endif
                    <ul class="project-detail-meta">
                        @if ($projectCateName)
                        <li><span>Danh mục</span><b>{{ $projectCateName }}</b></li>
                        @endif
                        @if (!empty($detail->location))
                        <li><span>Địa điểm</span><b>{{ $detail->location }}</b></li>
                        @endif
                        @if (!empty($detail->operate))
                        <li><span>Thời gian thực hiện</span><b>{{ $detail->operate }}</b></li>
                        @endif
                        @if (!empty($detail->scale))
                        <li><span>Quy mô</span><b>{{ $detail->scale }}</b></li>
                        @endif
                    </ul>
                    <div class="project-detail-actions">
                        <a href="{{ route('lienHe') }}" class="project-detail-cta">Liên hệ tư vấn</a>
                        <a href="{{ $projectCateSlug ? route('projectCategory', ['slug' => $projectCateSlug]) : route('duanTieuBieu') }}" class="project-detail-cta project-detail-cta--ghost">Tất cả dự án</a>
                    </div>
                </div>
            </div>

            @if ($projectContent)
            <div class="project-detail-content">
                <h2>Thông tin dự án</h2>
                <div class="rte">{!! $projectContent !!}</div>
            </div>
            @endif

            @if (count($gallery) > 1)
            <div class="project-gallery">
                <h2>Hình ảnh dự án</h2>
                <div class="project-gallery-grid">
                    @foreach ($gallery as $imgUrl)
                    @php $galleryUrl = $absUrl($imgUrl); @endphp
                    @if ($galleryUrl)
                    <button type="button" data-project-gallery data-src="{{ $galleryUrl }}" aria-label="Xem ảnh phóng to">
                        <img src="{{ $galleryUrl }}" alt="{{ $projectName }}">
                    </button>
                    @endif
                    @endforeach
                </div>
            </div>
            @endif

            <div class="project-nav">
                @if ($projectPrev)
                <a href="{{ route('duanTieuBieuDetail', ['slug' => $projectPrev->slug]) }}" title="{{ $projectPrev->name }}">
                    <span class="label">Dự án trước</span>
                    <strong>{{ $projectPrev->name }}</strong>
                </a>
                @elseif ($projectCateSlug)
                <a href="{{ route('projectCategory', ['slug' => $projectCateSlug]) }}">
                    <span class="label">Quay lại</span>
                    <strong>{{ $projectCateName }}</strong>
                </a>
                @else
                <a href="{{ route('duanTieuBieu') }}">
                    <span class="label">Quay lại</span>
                    <strong>Tất cả dự án</strong>
                </a>
                @endif

                @if ($projectNext)
                <a class="next" href="{{ route('duanTieuBieuDetail', ['slug' => $projectNext->slug]) }}" title="{{ $projectNext->name }}">
                    <span class="label">Dự án tiếp</span>
                    <strong>{{ $projectNext->name }}</strong>
                </a>
                @endif
            </div>

            @if (!empty($duanlq) && $duanlq->count())
            <div class="project-related">
                <h2>Dự án khác</h2>
                <div class="project-grid">
                    @foreach ($duanlq as $item)
                        @include('layouts.project.item', ['item' => $item])
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </section>
</div>

<div class="project-lightbox" id="projectLightbox" role="dialog" aria-modal="true" aria-label="Thư viện ảnh dự án">
    <button type="button" class="project-lightbox__close" aria-label="Đóng">×</button>
    <button type="button" class="project-lightbox__nav prev" aria-label="Ảnh trước">‹</button>
    <img src="" alt="{{ $projectName }}">
    <button type="button" class="project-lightbox__nav next" aria-label="Ảnh tiếp">›</button>
</div>
@endsection
