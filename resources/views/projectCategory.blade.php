@extends('layouts.main.master')
@php
    $pageTitle = $title ?? 'Dự án';
    $pageDescription = languageName($description ?? '') ?: 'Danh sách dự án tiêu biểu';
    $ogImage = firstBeforeAfterImage($image ?? '') ?: ($setting->logo ?? '');
    $currentCateSlug = optional($Cate ?? null)->slug;
    $projectCates = $projectCate ?? collect();
    $crumbImage = firstBeforeAfterImage($image ?? '');
    if ($crumbImage === '' && isset($list) && $list->count()) {
        $crumbImage = firstBeforeAfterImage(optional($list->first())->images ?? '');
    }
    if ($crumbImage === '') {
        $crumbBanner = collect($banner ?? [])->first(function ($slide) {
            return filled(optional($slide)->image);
        });
        $crumbImage = optional($crumbBanner)->image ?: asset('frontend/images/banner1.jpg');
    }
    $crumbImageUrl = preg_match('#^https?://#i', (string) $crumbImage) ? $crumbImage : url($crumbImage);
@endphp
@section('title')
    {{ $pageTitle }}
@endsection
@section('description')
    {{ $pageDescription }}
@endsection
@section('image')
    {{ url($ogImage) }}
@endsection
@section('css')
<link rel="preload" as="style" type="text/css" href="{{ asset('frontend/css/project-page.css') }}?v=1" />
<link href="{{ asset('frontend/css/project-page.css') }}?v=1" rel="stylesheet" type="text/css" />
@endsection
@section('content')
<div class="bodywrap project-page">
    <section class="bread-crumb">
        <div class="shop-crumb-banner" style="background-image: url('{{ $crumbImageUrl }}');">
            <div class="container">
                <div class="shop-crumb-content">
                    <h1>{{ $pageTitle }}</h1>
                    @if ($pageDescription && $pageDescription !== $pageTitle)
                    <p>{{ $pageDescription }}</p>
                    @endif
                    <ul class="breadcrumb">
                        <li class="home">
                            <a href="{{ route('home') }}"><span>Trang chủ</span></a>
                            <span class="mr_lr">&gt;</span>
                        </li>
                        @if ($currentCateSlug)
                        <li>
                            <a href="{{ route('duanTieuBieu') }}"><span>Dự án</span></a>
                            <span class="mr_lr">&gt;</span>
                        </li>
                        @endif
                        <li><strong><span>{{ $pageTitle }}</span></strong></li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section class="project-section">
        <div class="container">
            <div class="row">
                @if ($projectCates->count())
                <div class="col-lg-3 col-md-12">
                    <aside class="project-sidebar">
                        <h2>Danh mục dự án</h2>
                        <ul class="project-cate-list">
                            <li class="{{ empty($currentCateSlug) ? 'active' : '' }}">
                                <a href="{{ route('duanTieuBieu') }}">Tất cả dự án</a>
                            </li>
                            @foreach ($projectCates as $pc)
                            <li class="{{ $currentCateSlug === $pc->slug ? 'active' : '' }}">
                                <a href="{{ route('projectCategory', ['slug' => $pc->slug]) }}">{{ $pc->name }}</a>
                            </li>
                            @endforeach
                        </ul>
                    </aside>
                </div>
                <div class="col-lg-9 col-md-12">
                @else
                <div class="col-12">
                @endif
                    @if ($list->count())
                    <div class="project-grid">
                        @foreach ($list as $item)
                            @include('layouts.project.item', ['item' => $item])
                        @endforeach
                    </div>
                    <div class="project-pagination nav_pagi">
                        {{ $list->links() }}
                    </div>
                    @else
                    <div class="project-empty">
                        <p>Chưa có dự án nào trong mục này.</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
