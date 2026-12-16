@extends('layouts.main.master')
@php
    $brand = 'Gia Sư Hà Mi';
    $phone = filled(optional($setting)->phone1) ? $setting->phone1 : '0986 212 714';
    $phoneTel = preg_replace('/[^\d+]/', '', (string) $phone);

    $aboutTitle = optional($gioithieu)->title ? languageName($gioithieu->title) : 'Giới thiệu';
    $aboutContent = optional($gioithieu)->content;
    $aboutLead = $aboutContent
        ? \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/u', ' ', strip_tags($aboutContent))), 180)
        : 'Nơi gửi gắm niềm tin – đồng hành cùng tri thức. Kết nối gia sư uy tín, dạy kèm 1-1 tại nhà Hà Nội và Online toàn quốc.';

    $aboutImages = json_decode(optional($gioithieu)->image ?? '[]', true);
    $aboutImage = is_array($aboutImages) ? ($aboutImages[0] ?? '') : (optional($gioithieu)->image ?? '');
    if (!$aboutImage) {
        $aboutImage = '/frontend/images/banner.png';
    }

    $highlights = collect($aboutHighlights ?? [])->values();
    $stats = collect($aboutStats ?? [])->values();
    $whyItems = collect($whyChoose ?? [])->values();
    $steps = collect($processSteps ?? [])->values();
    $reviews = collect($ReviewCus ?? [])->values();
    $team = collect($founders ?? [])->values();

    $hlIcons = ['bi-shield-check', 'bi-calendar-check', 'bi-arrow-left-right', 'bi-mortarboard', 'bi-people', 'bi-lightning-charge'];

    $teamFallback = [
        ['name' => 'Nguyễn Hà Mi', 'position' => 'Giám đốc trung tâm', 'image' => '/frontend/images/banner.png'],
        ['name' => 'Trần Minh Anh', 'position' => 'Trưởng phòng tư vấn phụ huynh', 'image' => '/frontend/images/nenform.png'],
        ['name' => 'Lê Quốc Bảo', 'position' => 'Điều phối gia sư khối Tự nhiên', 'image' => '/frontend/images/banner.png'],
        ['name' => 'Phạm Thu Trang', 'position' => 'Điều phối gia sư Tiếng Anh', 'image' => '/frontend/images/nenform.png'],
    ];
@endphp
@section('title')
    {{ $aboutTitle }} | {{ $brand }}
@endsection
@section('description')
    {{ $aboutLead }}
@endsection
@section('css')
    <link href="{{ asset('frontend/css/about.css') }}?v=3" rel="stylesheet">
@endsection
@section('content')
<div class="about-page-gs">

  <!-- ===== HERO ===== -->
  <section class="about-hero">
    <div class="container-xl">
      <nav class="about-crumb" aria-label="Breadcrumb">
        <a href="{{ route('home') }}">Trang chủ</a>
        <span class="sep">/</span>
        <span>Giới thiệu</span>
      </nav>

      <div class="row align-items-center g-4 g-lg-5">
        <div class="col-lg-6 wow animate__fadeInLeft">
          <span class="about-hero-kicker"><i class="bi bi-award-fill"></i> Trung tâm gia sư</span>
          <h1 class="about-hero-title">{{ $brand }}</h1>
          <p class="about-hero-desc">{{ $aboutLead }}</p>
          <div class="about-hero-cta">
            <a href="{{ route('home') }}#dang-ky" class="btn btn-gs-primary d-inline-flex align-items-center justify-content-center">
              Đăng ký tìm gia sư <i class="bi bi-arrow-right"></i>
            </a>
            <a href="tel:{{ $phoneTel }}" class="btn btn-gs-outline d-inline-flex align-items-center justify-content-center">
              <i class="bi bi-telephone"></i>Gọi {{ $phone }}
            </a>
          </div>
        </div>
        <div class="col-lg-6 wow animate__fadeInRight" data-wow-delay="0.1s">
          <div class="about-hero-visual">
            <img src="{{ $aboutImage }}" alt="{{ $brand }} — giới thiệu trung tâm gia sư" width="560" height="448" loading="eager">
            <div class="about-hero-badge" aria-hidden="true">
              <i class="bi bi-patch-check-fill"></i>
              <div>
                <strong>Tuyển chọn kỹ</strong>
                <span>Gia sư xác minh CCCD &amp; bằng cấp</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== CÂU CHUYỆN ===== -->
  <section class="about-story">
    <div class="container-xl">
      <div class="about-story-panel wow animate__fadeInUp">
        <div class="about-story-label">Về chúng tôi</div>
        <h2 class="about-story-title">
          @if ($aboutTitle && mb_strtolower($aboutTitle) !== 'giới thiệu')
            {{ $aboutTitle }}
          @else
            Cầu nối gia sư uy tín — tuyển chọn kỹ, kết nối chuẩn
          @endif
        </h2>
        <div class="about-story-body">
          {!! $gioithieu->content !!}
        </div>
      </div>
    </div>
  </section>

  <!-- ===== ĐIỂM NỔI BẬT ===== -->
  <section class="about-block about-block--tint">
    <div class="container-xl">
      <div class="about-head-center wow animate__fadeInUp">
        <span class="about-eyebrow">Cam kết đồng hành</span>
        <h2 class="section-title">Điều làm nên {{ $brand }}</h2>
        <p class="about-block-desc">Quy trình minh bạch giúp phụ huynh an tâm gửi gắm và học sinh tiến bộ rõ rệt từng buổi học.</p>
      </div>

      <div class="about-hl-grid">
        @if ($highlights->isNotEmpty())
          @foreach ($highlights as $idx => $item)
            <article class="about-hl-card wow animate__fadeInUp" data-wow-delay="{{ number_format(0.05 + ($idx % 4) * 0.06, 2) }}s">
              <span class="about-hl-icon" aria-hidden="true"><i class="bi {{ $hlIcons[$idx % count($hlIcons)] }}"></i></span>
              <h3>{{ $item->title }}</h3>
              <p>{{ $item->description }}</p>
            </article>
          @endforeach
        @else
          <article class="about-hl-card wow animate__fadeInUp" data-wow-delay="0.05s">
            <span class="about-hl-icon" aria-hidden="true"><i class="bi bi-shield-check"></i></span>
            <h3>Xác minh thông tin 3 bước</h3>
            <p>100% gia sư xuất trình CCCD, thẻ sinh viên hoặc bằng tốt nghiệp trước buổi dạy đầu.</p>
          </article>
          <article class="about-hl-card wow animate__fadeInUp" data-wow-delay="0.11s">
            <span class="about-hl-icon" aria-hidden="true"><i class="bi bi-calendar-check"></i></span>
            <h3>Học thử miễn phí buổi đầu</h3>
            <p>Phụ huynh đánh giá trực tiếp sự phù hợp và phương pháp truyền đạt trước khi chốt lịch.</p>
          </article>
          <article class="about-hl-card wow animate__fadeInUp" data-wow-delay="0.17s">
            <span class="about-hl-icon" aria-hidden="true"><i class="bi bi-arrow-left-right"></i></span>
            <h3>Đổi gia sư không mất phí</h3>
            <p>Hỗ trợ kết nối người dạy mới ngay trong suốt khóa học nếu gia đình chưa hài lòng.</p>
          </article>
          <article class="about-hl-card wow animate__fadeInUp" data-wow-delay="0.23s">
            <span class="about-hl-icon" aria-hidden="true"><i class="bi bi-lightning-charge"></i></span>
            <h3>Kết nối nhanh trong 30 phút</h3>
            <p>Tiếp nhận nhu cầu, sàng lọc hồ sơ và giới thiệu gia sư phù hợp trong thời gian ngắn.</p>
          </article>
        @endif
      </div>
    </div>
  </section>

  <!-- ===== CON SỐ ===== -->
  <section class="about-block">
    <div class="container-xl">
      <div class="about-head-center wow animate__fadeInUp">
        <span class="about-eyebrow">Dấu ấn</span>
        <h2 class="section-title">Con số đồng hành cùng học sinh</h2>
      </div>
      <div class="about-stat-row wow animate__fadeInUp" data-wow-delay="0.08s">
        @if ($stats->isNotEmpty())
          @foreach ($stats as $stat)
            <div class="about-stat-card">
              <strong>{{ $stat->value }}{{ $stat->suffix }}</strong>
              <span>{{ $stat->label }}</span>
            </div>
          @endforeach
        @else
          <div class="about-stat-card"><strong>1.200+</strong><span>Học sinh tiến bộ</span></div>
          <div class="about-stat-card"><strong>30p</strong><span>Kết nối nhanh</span></div>
          <div class="about-stat-card"><strong>98%</strong><span>Phụ huynh hài lòng</span></div>
          <div class="about-stat-card"><strong>1-1</strong><span>Dạy kèm cá nhân hóa</span></div>
        @endif
      </div>
    </div>
  </section>

  <!-- ===== ĐỘI NGŨ NHÂN SỰ ===== -->
  <section class="about-block about-block--tint" id="doi-ngu">
    <div class="container-xl">
      <div class="about-head-center wow animate__fadeInUp">
        <span class="about-eyebrow">Con người Hà Mi</span>
        <h2 class="section-title">Đội ngũ nhân sự</h2>
        <p class="about-block-desc">Những người đứng sau quy trình tuyển chọn, tư vấn và đồng hành cùng phụ huynh – học sinh mỗi ngày.</p>
      </div>

      <div class="row g-3 g-lg-4">
        @if ($team->isNotEmpty())
          @foreach ($team as $idx => $member)
            @php
              $memberName = languageName($member->name);
              $memberPos = languageName($member->position);
              $memberImg = filled($member->image) ? $member->image : '/frontend/images/banner.png';
            @endphp
            <div class="col-6 col-md-4 col-lg-3 wow animate__fadeInUp" data-wow-delay="{{ number_format(0.05 + ($idx % 4) * 0.06, 2) }}s">
              <article class="about-team-card">
                <div class="about-team-photo">
                  <img src="{{ $memberImg }}" alt="{{ $memberName }}" loading="lazy" width="320" height="400">
                </div>
                <div class="about-team-info">
                  <h3 class="about-team-name">{{ $memberName }}</h3>
                  <p class="about-team-role">{{ $memberPos }}</p>
                </div>
              </article>
            </div>
          @endforeach
        @else
          @foreach ($teamFallback as $idx => $member)
            <div class="col-6 col-md-4 col-lg-3 wow animate__fadeInUp" data-wow-delay="{{ number_format(0.05 + $idx * 0.06, 2) }}s">
              <article class="about-team-card">
                <div class="about-team-photo">
                  <img src="{{ $member['image'] }}" alt="{{ $member['name'] }}" loading="lazy" width="320" height="400">
                </div>
                <div class="about-team-info">
                  <h3 class="about-team-name">{{ $member['name'] }}</h3>
                  <p class="about-team-role">{{ $member['position'] }}</p>
                </div>
              </article>
            </div>
          @endforeach
        @endif
      </div>
    </div>
  </section>

  <!-- ===== QUY TRÌNH ===== -->
  <section class="about-block">
    <div class="container-xl">
      <div class="about-head-center wow animate__fadeInUp">
        <span class="about-eyebrow">Cách chúng tôi làm việc</span>
        <h2 class="section-title">Quy trình kết nối gia sư</h2>
        <p class="about-block-desc">Từ tiếp nhận mục tiêu học tập đến đồng hành suốt khóa — minh bạch từng bước.</p>
      </div>
      <div class="row g-3">
        @if ($steps->isNotEmpty())
          @foreach ($steps as $idx => $step)
            <div class="col-md-6 col-lg-3 wow animate__fadeInUp" data-wow-delay="{{ number_format(0.05 + $idx * 0.06, 2) }}s">
              <div class="about-step">
                <span class="about-step-num">{{ str_pad($idx + 1, 2, '0', STR_PAD_LEFT) }}</span>
                <div>
                  <h3>{{ $step->title ?? ($step->name ?? 'Bước ' . ($idx + 1)) }}</h3>
                  <p>{{ $step->description ?? ($step->content ?? '') }}</p>
                </div>
              </div>
            </div>
          @endforeach
        @else
          <div class="col-md-6 col-lg-3 wow animate__fadeInUp" data-wow-delay="0.05s">
            <div class="about-step">
              <span class="about-step-num">01</span>
              <div>
                <h3>Tiếp nhận nhu cầu</h3>
                <p>Ghi nhận môn học, lớp, khu vực và mục tiêu của phụ huynh / học sinh.</p>
              </div>
            </div>
          </div>
          <div class="col-md-6 col-lg-3 wow animate__fadeInUp" data-wow-delay="0.11s">
            <div class="about-step">
              <span class="about-step-num">02</span>
              <div>
                <h3>Sàng lọc gia sư</h3>
                <p>Chọn hồ sơ phù hợp chuyên môn, lịch dạy và phong cách truyền đạt.</p>
              </div>
            </div>
          </div>
          <div class="col-md-6 col-lg-3 wow animate__fadeInUp" data-wow-delay="0.17s">
            <div class="about-step">
              <span class="about-step-num">03</span>
              <div>
                <h3>Học thử buổi đầu</h3>
                <p>Đánh giá sự phù hợp miễn phí trước khi chính thức bắt đầu khóa học.</p>
              </div>
            </div>
          </div>
          <div class="col-md-6 col-lg-3 wow animate__fadeInUp" data-wow-delay="0.23s">
            <div class="about-step">
              <span class="about-step-num">04</span>
              <div>
                <h3>Đồng hành suốt khóa</h3>
                <p>Theo dõi tiến bộ, hỗ trợ đổi gia sư và tư vấn lộ trình khi cần.</p>
              </div>
            </div>
          </div>
        @endif
      </div>
    </div>
  </section>

  <!-- ===== VÌ SAO CHỌN ===== -->
  <section class="about-block about-block--tint">
    <div class="container-xl">
      <div class="row align-items-center g-4 g-lg-5">
        <div class="col-lg-6 wow animate__fadeInLeft">
          <span class="about-eyebrow">Lý do tin chọn</span>
          <h2 class="section-title text-start">Vì sao phụ huynh chọn {{ $brand }}?</h2>
          <p class="about-block-desc text-start ms-0 mb-3">Mạng lưới gia sư chất lượng, quy trình xác minh rõ ràng và hỗ trợ nhanh khi cần điều chỉnh.</p>
          <ul class="about-why-list">
            @if ($whyItems->isNotEmpty())
              @foreach ($whyItems->take(4) as $why)
                <li>
                  <span class="check" aria-hidden="true"><i class="bi bi-check-lg"></i></span>
                  <span>{{ $why->title }}@if(filled($why->description)) — {{ $why->description }}@endif</span>
                </li>
              @endforeach
            @else
              <li>
                <span class="check" aria-hidden="true"><i class="bi bi-check-lg"></i></span>
                <span>Mạng lưới giáo viên &amp; sinh viên ĐH Sư phạm, Bách Khoa, Ngoại ngữ</span>
              </li>
              <li>
                <span class="check" aria-hidden="true"><i class="bi bi-check-lg"></i></span>
                <span>Xác minh bằng cấp, thẻ sinh viên &amp; CCCD trước khi nhận lớp</span>
              </li>
              <li>
                <span class="check" aria-hidden="true"><i class="bi bi-check-lg"></i></span>
                <span>Kết nối nhanh trong 30 phút — đổi gia sư miễn phí trọn khóa</span>
              </li>
              <li>
                <span class="check" aria-hidden="true"><i class="bi bi-check-lg"></i></span>
                <span>Dạy kèm tại nhà Hà Nội và Online 1-1 toàn quốc</span>
              </li>
            @endif
          </ul>
          <a href="{{ route('home') }}#dang-ky" class="btn btn-gs-primary d-inline-flex align-items-center">
            Đăng ký kết nối gia sư <i class="bi bi-arrow-right"></i>
          </a>
        </div>
        <div class="col-lg-6 wow animate__fadeInRight" data-wow-delay="0.1s">
          <div class="row g-3">
            @php
              $reviewShow = $reviews->take(2);
            @endphp
            @if ($reviewShow->isNotEmpty())
              @foreach ($reviewShow as $review)
                @php
                  $rName = languageName($review->name);
                  $rPos = languageName($review->position);
                  $rContent = languageName($review->content);
                  $rAvatar = filled($review->avatar) ? $review->avatar : '/frontend/images/hs-1.jpg';
                @endphp
                <div class="col-12">
                  <article class="about-review">
                    <div class="about-review-stars" aria-label="5 sao">
                      <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                    </div>
                    <p class="about-review-text">“{{ \Illuminate\Support\Str::limit($rContent, 160) }}”</p>
                    <div class="about-review-author">
                      <div class="about-review-avatar" style="background-image:url('{{ $rAvatar }}')"></div>
                      <div>
                        <div class="about-review-name">{{ $rName }}</div>
                        <div class="about-review-meta">{{ $rPos }}</div>
                      </div>
                    </div>
                  </article>
                </div>
              @endforeach
            @else
              <div class="col-12">
                <article class="about-review">
                  <div class="about-review-stars" aria-label="5 sao">
                    <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                  </div>
                  <p class="about-review-text">“Từ khi có gia sư Hà Mi kèm 1-1, em hiểu bài hơn và điểm giữa kỳ tăng rõ. Phụ huynh cũng yên tâm vì được học thử trước.”</p>
                  <div class="about-review-author">
                    <div class="about-review-avatar" style="background-image:url('/frontend/images/hs-1.jpg')"></div>
                    <div>
                      <div class="about-review-name">Nguyễn Minh Khang</div>
                      <div class="about-review-meta">Học sinh lớp 11 • Cầu Giấy</div>
                    </div>
                  </div>
                </article>
              </div>
              <div class="col-12">
                <article class="about-review">
                  <div class="about-review-stars" aria-label="5 sao">
                    <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                  </div>
                  <p class="about-review-text">“Cô dạy dễ hiểu, lịch linh hoạt. Tiếng Anh của em lên hẳn và tự tin hơn cho kỳ thi vào 10.”</p>
                  <div class="about-review-author">
                    <div class="about-review-avatar" style="background-image:url('/frontend/images/hs-2.jpg')"></div>
                    <div>
                      <div class="about-review-name">Trần Khánh Chi</div>
                      <div class="about-review-meta">Học sinh lớp 9 • Đống Đa</div>
                    </div>
                  </div>
                </article>
              </div>
            @endif
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== CTA ===== -->
  <section class="cta-band">
    <div class="container-xl">
      <h2 class="cta-title wow animate__fadeInUp">Sẵn sàng tìm gia sư phù hợp?</h2>
      <div class="cta-action wow animate__zoomIn" data-wow-delay="0.12s">
        <svg class="cta-arrow" viewBox="0 0 100 60" fill="none" stroke="#14231b" stroke-width="1.6"
             stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <path d="M6 4 C 6 40, 34 54, 90 44"/>
          <path d="M80 36 L91 44 L79 51"/>
        </svg>
        <a href="{{ route('home') }}#dang-ky" class="btn btn-gs-yellow d-inline-flex align-items-center justify-content-center">
          <span class="btn-gs-yellow-shine" aria-hidden="true"></span>
          <span class="btn-gs-yellow-label">Đăng ký tư vấn ngay <i class="bi bi-arrow-right"></i></span>
        </a>
      </div>
    </div>
  </section>

</div>
@endsection
