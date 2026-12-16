@extends('layouts.main.master')
@php
    $crumbBanner = collect($banner ?? [])->first(function ($slide) {
        return filled(optional($slide)->image);
    });
    $crumbImage = optional($crumbBanner)->image ?: asset('frontend/images/banner1.jpg');
    $crumbImageUrl = preg_match('#^https?://#i', (string) $crumbImage) ? $crumbImage : url($crumbImage);
@endphp
@section('title')
Câu hỏi thường gặp | Gia Sư Hà Mi
@endsection
@section('description')
Giải đáp câu hỏi về cách kết nối gia sư, học phí, học thử và đổi gia sư tại Gia Sư Hà Mi.
@endsection
@section('image')
{{ url($setting->logo ?? 'frontend/images/12.jpg') }}
@endsection
@section('css')
<link rel="preload" as="style" type="text/css" href="{{ asset('frontend/css/faq-page.css') }}?v=1" />
<link href="{{ asset('frontend/css/faq-page.css') }}?v=1" rel="stylesheet" type="text/css" />
@endsection
@section('js')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.faq-page .faq h4').forEach(function (heading) {
            heading.addEventListener('click', function (event) {
                event.preventDefault();
                var item = heading.closest('.faq');
                if (!item) return;
                var content = item.querySelector('.content');
                var isOpen = item.classList.contains('active');
                document.querySelectorAll('.faq-page .faq.active').forEach(function (openItem) {
                    if (openItem !== item) {
                        openItem.classList.remove('active');
                        var openContent = openItem.querySelector('.content');
                        if (openContent) openContent.style.display = 'none';
                    }
                });
                item.classList.toggle('active', !isOpen);
                if (content) content.style.display = isOpen ? 'none' : 'block';
            });
        });
    });
</script>
@endsection
@section('content')
<div class="bodywrap faq-page">
   <section class="bread-crumb">
      <div class="shop-crumb-banner" style="background-image: url('{{ $crumbImageUrl }}');">
         <div class="container">
            <div class="shop-crumb-content">
               <h1>Câu hỏi thường gặp</h1>
               <p>Giải đáp thắc mắc về kết nối gia sư, học phí, học thử và đổi gia sư.</p>
               <ul class="breadcrumb">
                  <li class="home">
                     <a href="{{ route('home') }}"><span>Trang chủ</span></a>
                     <span class="mr_lr">&gt;</span>
                  </li>
                  <li><strong><span>Câu hỏi thường gặp</span></strong></li>
               </ul>
            </div>
         </div>
      </div>
   </section>
   <section class="page page-faq">
      <div class="container">
         <div class="pg_page padding-top-15">
            <div class="row">
               <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12 col-12 order-lg-2 order-md-2">
                  <div class="box_right_faq">
                     <div class="form-contact box_hoi_dap">
                        <h2 class="box_muc_luc">Liên hệ với chúng tôi</h2>
                        <span class="content-form">
                        Nếu bạn có thắc mắc gì, có thể gửi yêu cầu cho chúng tôi, và chúng tôi sẽ liên lạc lại với bạn sớm nhất có thể.
                        </span>
                        @if (session('success'))
                        <div class="alert alert-success mt-3 mb-3">{{ session('success') }}</div>
                        @endif
                        @if (session('error'))
                        <div class="alert alert-danger mt-3 mb-3">{{ session('error') }}</div>
                        @endif
                        <div id="pagelogin">
                           <form method="post" action="{{ route('postcontact') }}" id="contact" accept-charset="UTF-8">
                              @csrf
                              <input type="hidden" name="redirect_url" value="{{ route('fag') }}">
                             <div class="group_contact">
                                 <input placeholder="Họ và tên" type="text" class="form-control form-control-lg" required value="{{ old('name') }}" name="name">
                                 <input placeholder="Email" type="email" required id="email1" class="form-control form-control-lg" value="{{ old('email') }}" name="email">
                                 <input type="tel" placeholder="Điện thoại*" name="phone" class="form-control form-control-lg" required value="{{ old('phone') }}">
                                 <textarea placeholder="Nội dung" name="mess" id="comment" class="form-control content-area form-control-lg" rows="5" required>{{ old('mess') }}</textarea>
                                 <button type="submit" class="btn-lienhe">Gửi thông tin</button>
                              </div>
                           </form>
                        </div>
                     </div>
                  </div>
               </div>
               <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12 col-12 order-lg-1 order-md-1">
                  <div class="content-page rte">
                     <div class="product-fpt-with-stick-tab" style="margin-top: 0px">
                        <div class="panel-group" id="accordion1" role="tablist" aria-multiselectable="true">
                           @forelse ($homeFaqs ?? [] as $index => $faq)
                           <div class="faq{{ $index === 0 ? ' active' : '' }}">
                              <h4>{{ $loop->iteration }}. {{ $faq->question }}</h4>
                              <div class="content" style="{{ $index === 0 ? 'display:block' : 'display:none' }}">
                                 {!! $faq->answer !!}
                              </div>
                           </div>
                           @empty
                           <div class="faq-empty">
                              <p class="mb-0">Chưa có câu hỏi thường gặp.</p>
                           </div>
                           @endforelse
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </section>
   <div id="js-global-alert" class="alert alert-success" role="alert">
      <button type="button" class="close"><span aria-hidden="true"><span aria-hidden="true">&times;</span></span></button>
      <h5 class="alert-heading"></h5>
      <p class="alert-content"></p>
   </div>
</div>
@endsection
