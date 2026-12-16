@extends('layouts.main.master')
@php
    $homePhone = filled(optional($setting)->phone1) ? $setting->phone1 : '0986 212 714';
    $homePhoneTel = preg_replace('/[^\d+]/', '', (string) $homePhone);
    $homeZaloSetting = trim((string) data_get($setting, 'zalo', ''));
    if ($homeZaloSetting !== '') {
        $homeZalo = preg_match('#^https?://#i', $homeZaloSetting)
            ? $homeZaloSetting
            : 'https://zalo.me/' . preg_replace('/\D/', '', $homeZaloSetting);
    } else {
        $homeZaloDigits = preg_replace('/\D/', '', (string) $homePhone);
        $homeZalo = $homeZaloDigits !== '' ? 'https://zalo.me/' . $homeZaloDigits : 'https://zalo.me/0986212714';
    }
    $homeBrand = 'Gia Sư Hà Mi';
    $homeBanners = collect($banner ?? [])->filter(function ($slide) {
        return filled(optional($slide)->image);
    })->values();
    $homePrograms = collect($service ?? [])->values();
    $homeHighlights = collect($aboutHighlights ?? [])->values();
    $homeStats = collect($aboutStats ?? [])->values();
    $homeWhy = collect($whyChoose ?? [])->values();
    $homeReviews = collect($ReviewCus ?? [])->values();
    $homeAbout = $gioithieu ?? null;
    $homeAboutTitle = $homeAbout && filled($homeAbout->title) ? $homeAbout->title : null;
    $homeAboutDesc = $homeAbout && filled($homeAbout->description)
        ? trim(preg_replace('/\s+/u', ' ', strip_tags($homeAbout->description)))
        : null;
    $homeVideoUrl = trim((string) data_get($setting, 'fax', ''));
    $homeVideoThumb = trim((string) data_get($setting, 'video_poster', ''));
    $homeVideoId = '';
    if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $homeVideoUrl, $homeVideoMatch)) {
        $homeVideoId = $homeVideoMatch[1];
    } elseif (preg_match('/^[a-zA-Z0-9_-]{11}$/', $homeVideoUrl)) {
        $homeVideoId = $homeVideoUrl;
    }
    $homeVideoEmbed = $homeVideoId !== ''
        ? 'https://www.youtube.com/embed/' . $homeVideoId . '?autoplay=1&rel=0'
        : '';
    $homeVideoName = 'Video giới thiệu ' . $homeBrand;
    $programIcons = ['bi-pencil-square', 'bi-calculator', 'bi-translate', 'bi-book', 'bi-mortarboard', 'bi-laptop'];
    $aboutIcons = ['bi-mortarboard', 'bi-people', 'bi-shield-check', 'bi-calendar-check', 'bi-award'];
@endphp
@section('title')
    Gia Sư Hà Mi | Gia sư 1-1 tại nhà và online
@endsection
@section('description')
    Gia Sư Hà Mi kết nối gia sư 1-1 từ lớp 1 đến luyện thi đại học. Giáo viên và sinh viên ĐH Sư phạm, Bách Khoa, Ngoại ngữ. Dạy tại Hà Nội và online.
@endsection
@section('content')
  <!-- ===== HERO SLIDER ===== -->
  <section class="hero" id="trang-chu" aria-roledescription="carousel" aria-label="Banner giới thiệu">
    <div class="hero-slider" data-hero-slider data-interval="6500">

      <div class="hero-track">
        @if ($homeBanners->isNotEmpty())
          @foreach ($homeBanners as $idx => $slide)
            @php
              $slideTitle = filled($slide->title) ? strip_tags($slide->title) : $homeBrand;
              $slideDesc = filled($slide->description)
                ? trim(preg_replace('/\s+/u', ' ', strip_tags($slide->description)))
                : '';
              $slideLink = filled($slide->link) && $slide->link !== 'a' ? $slide->link : '#dang-ky';
            @endphp
            <article class="hero-slide{{ $idx === 0 ? ' is-active' : '' }}" data-slide="{{ $idx }}" aria-hidden="{{ $idx === 0 ? 'false' : 'true' }}">
              <div class="container-xl">
                <div class="row align-items-lg-end align-items-start g-3 g-lg-4">
                  <div class="col-lg-6 pb-lg-5 pb-2">
                    <div class="hero-copy">
                      <span class="hero-badge hero-anim" style="--d:.05s">
                        <i class="bi bi-award"></i>
                        Nơi Gửi Gắm Niềm Tin – Đồng Hành Cùng Tri Thức
                      </span>
                      @if ($idx === 0)
                        <h1 class="hero-title hero-anim" style="--d:.15s">{{ $slideTitle }}</h1>
                      @else
                        <h2 class="hero-title hero-anim" style="--d:.15s">{{ $slideTitle }}</h2>
                      @endif
                      @if ($slideDesc !== '')
                        <p class="hero-desc hero-anim" style="--d:.28s">{!! $slideDesc !!}</p>
                      @endif
                      <div class="hero-cta d-flex flex-wrap gap-3 mb-4 hero-anim" style="--d:.4s">
                        <a href="{{ $slideLink }}" class="btn btn-gs-primary d-inline-flex align-items-center justify-content-center">
                          Đăng ký tìm gia sư ngay <i class="bi bi-arrow-right"></i>
                        </a>
                        <a href="tel:{{ $homePhoneTel }}" class="btn btn-gs-outline d-inline-flex align-items-center justify-content-center">
                          <i class="bi bi-telephone"></i>Gọi {{ $homePhone }}
                        </a>
                      </div>
                      <div class="row g-3 hero-anim" style="--d:.52s">
                        <div class="col-12 col-md-4">
                          <div class="hero-feature">
                            <i class="bi bi-calendar2-check"></i>
                            <div>
                              <div class="title">Học thử 0đ</div>
                              <div class="sub">Đánh giá buổi đầu</div>
                            </div>
                          </div>
                        </div>
                        <div class="col-12 col-md-4">
                          <div class="hero-feature">
                            <i class="bi bi-lightning-charge-fill"></i>
                            <div>
                              <div class="title">Nhanh trong 30p</div>
                              <div class="sub">Tư vấn xếp lớp 1-1</div>
                            </div>
                          </div>
                        </div>
                        <div class="col-12 col-md-4">
                          <div class="hero-feature">
                            <i class="bi bi-patch-check"></i>
                            <div>
                              <div class="title">98% hài lòng</div>
                              <div class="sub">1.200+ HS tiến bộ</div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="col-lg-6">
                    <div class="hero-visual hero-anim-visual">
                      <div class="score-badge">
                        <i class="bi bi-trophy-fill"></i>
                        <span>Điểm thi<br>đứng nhất</span>
                      </div>
                      <img class="hero-img" src="{{ $slide->image }}" alt="{{ $slideTitle }}" width="500" height="480">
                    </div>
                  </div>
                </div>
              </div>
            </article>
          @endforeach
        @else
        <!-- Slide 1 -->
        <article class="hero-slide is-active" data-slide="0" aria-hidden="false">
          <div class="container-xl">
            <div class="row align-items-lg-end align-items-start g-3 g-lg-4">
              <div class="col-lg-6 pb-lg-5 pb-2">
                <div class="hero-copy">
                  <span class="hero-badge hero-anim" style="--d:.05s">
                    <i class="bi bi-award"></i>
                    Nơi Gửi Gắm Niềm Tin – Đồng Hành Cùng Tri Thức
                  </span>
                  <h1 class="hero-title hero-anim" style="--d:.15s">Tìm đúng gia sư, bứt phá điểm số từng buổi học</h1>
                  <p class="hero-desc hero-anim" style="--d:.28s">
                    Kết nối 1-1 với đội ngũ giáo viên và sinh viên tinh hoa từ ĐH Sư phạm, Bách Khoa,
                    Ngoại ngữ. Dạy kèm tại nhà Hà Nội và Online toàn quốc từ Lớp 1 đến Luyện thi Đại học.
                  </p>
                  <div class="hero-cta d-flex flex-wrap gap-3 mb-4 hero-anim" style="--d:.4s">
                    <a href="#dang-ky" class="btn btn-gs-primary d-inline-flex align-items-center justify-content-center">
                      Đăng ký tìm gia sư ngay <i class="bi bi-arrow-right"></i>
                    </a>
                    <a href="tel:{{ $homePhoneTel }}" class="btn btn-gs-outline d-inline-flex align-items-center justify-content-center">
                      <i class="bi bi-telephone"></i>Gọi {{ $homePhone }}
                    </a>
                  </div>
                  <div class="row g-3 hero-anim" style="--d:.52s">
                    <div class="col-12 col-md-4">
                      <div class="hero-feature">
                        <i class="bi bi-calendar2-check"></i>
                        <div>
                          <div class="title">Học thử 0đ</div>
                          <div class="sub">Đánh giá buổi đầu</div>
                        </div>
                      </div>
                    </div>
                    <div class="col-12 col-md-4">
                      <div class="hero-feature">
                        <i class="bi bi-lightning-charge-fill"></i>
                        <div>
                          <div class="title">Nhanh trong 30p</div>
                          <div class="sub">Tư vấn xếp lớp 1-1</div>
                        </div>
                      </div>
                    </div>
                    <div class="col-12 col-md-4">
                      <div class="hero-feature">
                        <i class="bi bi-patch-check"></i>
                        <div>
                          <div class="title">98% hài lòng</div>
                          <div class="sub">1.200+ HS tiến bộ</div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="hero-visual hero-anim-visual">
                  <div class="score-badge">
                    <i class="bi bi-trophy-fill"></i>
                    <span>Điểm thi<br>đứng nhất</span>
                  </div>
                  <img class="hero-img" src="/frontend/images/banner.png" alt="Hai học sinh học cùng gia sư" width="500" height="480">
                </div>
              </div>
            </div>
          </div>
        </article>

        <!-- Slide 2 -->
        <article class="hero-slide" data-slide="1" aria-hidden="true">
          <div class="container-xl">
            <div class="row align-items-lg-end align-items-start g-3 g-lg-4">
              <div class="col-lg-6 pb-lg-5 pb-2">
                <div class="hero-copy">
                  <span class="hero-badge hero-anim" style="--d:.05s">
                    <i class="bi bi-laptop"></i>
                    Online 1-1 toàn quốc — linh hoạt mọi khung giờ
                  </span>
                  <h2 class="hero-title hero-anim" style="--d:.15s">Học Online tương tác, tiến bộ rõ rệt ngay tại nhà</h2>
                  <p class="hero-desc hero-anim" style="--d:.28s">
                    Bảng điện tử, giáo án số và lộ trình cá nhân hóa. Kết nối gia sư phù hợp trong 30 phút,
                    tiết kiệm thời gian di chuyển mà vẫn giữ chất lượng buổi dạy 1 kèm 1.
                  </p>
                  <div class="hero-cta d-flex flex-wrap gap-3 mb-4 hero-anim" style="--d:.4s">
                    <a href="#dang-ky" class="btn btn-gs-primary d-inline-flex align-items-center justify-content-center">
                      Đăng ký học Online <i class="bi bi-arrow-right"></i>
                    </a>
                    <a href="#chuong-trinh" class="btn btn-gs-outline d-inline-flex align-items-center justify-content-center">
                      <i class="bi bi-grid"></i>Xem chương trình
                    </a>
                  </div>
                  <div class="row g-3 hero-anim" style="--d:.52s">
                    <div class="col-12 col-md-4">
                      <div class="hero-feature">
                        <i class="bi bi-clock-history"></i>
                        <div>
                          <div class="title">Lịch linh hoạt</div>
                          <div class="sub">Sáng – tối – cuối tuần</div>
                        </div>
                      </div>
                    </div>
                    <div class="col-12 col-md-4">
                      <div class="hero-feature">
                        <i class="bi bi-percent"></i>
                        <div>
                          <div class="title">Tiết kiệm 30%</div>
                          <div class="sub">Học phí Online</div>
                        </div>
                      </div>
                    </div>
                    <div class="col-12 col-md-4">
                      <div class="hero-feature">
                        <i class="bi bi-headset"></i>
                        <div>
                          <div class="title">Hỗ trợ KT</div>
                          <div class="sub">Trọn khóa học</div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="hero-visual hero-anim-visual">
                  <div class="score-badge">
                    <i class="bi bi-wifi"></i>
                    <span>Online<br>toàn quốc</span>
                  </div>
                  <img class="hero-img" src="/frontend/images/banner.png" alt="Học Online 1 kèm 1 với gia sư" width="500" height="480">
                </div>
              </div>
            </div>
          </div>
        </article>

        <!-- Slide 3 -->
        <article class="hero-slide" data-slide="2" aria-hidden="true">
          <div class="container-xl">
            <div class="row align-items-lg-end align-items-start g-3 g-lg-4">
              <div class="col-lg-6 pb-lg-5 pb-2">
                <div class="hero-copy">
                  <span class="hero-badge hero-anim" style="--d:.05s">
                    <i class="bi bi-mortarboard"></i>
                    Luyện thi vào 10 &amp; Đại học — lộ trình sát đề
                  </span>
                  <h2 class="hero-title hero-anim" style="--d:.15s">Luyện thi có lộ trình, kiểm soát điểm số từng tuần</h2>
                  <p class="hero-desc hero-anim" style="--d:.28s">
                    Giáo viên và thủ khoa Đại học đồng hành theo cấu trúc đề mới nhất.
                    Buổi học thử miễn phí giúp phụ huynh đánh giá sự phù hợp trước khi chốt lịch chính thức.
                  </p>
                  <div class="hero-cta d-flex flex-wrap gap-3 mb-4 hero-anim" style="--d:.4s">
                    <a href="#dang-ky" class="btn btn-gs-primary d-inline-flex align-items-center justify-content-center">
                      Nhận tư vấn lộ trình <i class="bi bi-arrow-right"></i>
                    </a>
                    <a href="tel:{{ $homePhoneTel }}" class="btn btn-gs-outline d-inline-flex align-items-center justify-content-center">
                      <i class="bi bi-telephone"></i>Gọi {{ $homePhone }}
                    </a>
                  </div>
                  <div class="row g-3 hero-anim" style="--d:.52s">
                    <div class="col-12 col-md-4">
                      <div class="hero-feature">
                        <i class="bi bi-journal-check"></i>
                        <div>
                          <div class="title">Đề sát cấu trúc</div>
                          <div class="sub">Cập nhật hàng năm</div>
                        </div>
                      </div>
                    </div>
                    <div class="col-12 col-md-4">
                      <div class="hero-feature">
                        <i class="bi bi-graph-up-arrow"></i>
                        <div>
                          <div class="title">Báo cáo tuần</div>
                          <div class="sub">Theo dõi tiến bộ</div>
                        </div>
                      </div>
                    </div>
                    <div class="col-12 col-md-4">
                      <div class="hero-feature">
                        <i class="bi bi-arrow-left-right"></i>
                        <div>
                          <div class="title">Đổi gia sư</div>
                          <div class="sub">Miễn phí trọn khóa</div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="hero-visual hero-anim-visual">
                  <div class="score-badge">
                    <i class="bi bi-stars"></i>
                    <span>Luyện thi<br>chuyên sâu</span>
                  </div>
                  <img class="hero-img" src="/frontend/images/banner.png" alt="Học sinh luyện thi cùng gia sư" width="500" height="480">
                </div>
              </div>
            </div>
          </div>
        </article>
        @endif

      </div>

      <div class="hero-nav" aria-label="Điều khiển banner">
        <button type="button" class="hero-nav-btn" data-hero-prev aria-label="Slide trước">
          <i class="bi bi-chevron-left" aria-hidden="true"></i>
        </button>
        <div class="hero-dots" role="tablist" aria-label="Chọn slide"></div>
        <button type="button" class="hero-nav-btn" data-hero-next aria-label="Slide tiếp">
          <i class="bi bi-chevron-right" aria-hidden="true"></i>
        </button>
      </div>

      <div class="hero-progress" aria-hidden="true"><span class="hero-progress-bar"></span></div>
    </div>
  </section>

  <!-- ===== CHƯƠNG TRÌNH DẠY KÈM ===== -->
  <section class="programs" id="chuong-trinh">
    <div class="container-xl">
      <div class="programs-head wow animate__fadeInUp">
        <span class="programs-eyebrow">Chương trình đào tạo</span>
        <h2 class="section-title">Chương trình dạy kèm tại Gia Sư Hà Mi</h2>
        <p class="section-desc">
          Đáp ứng mọi nhu cầu học tập từ tiền tiểu học, lấy lại kiến thức gốc đến luyện thi chuyên và đại học.
        </p>
      </div>

      <div class="row g-3 g-lg-4">
        @if ($homePrograms->isNotEmpty())
          @foreach ($homePrograms as $pIdx => $program)
            @php
              $programName = languageName($program->name);
              $programDesc = trim(preg_replace('/\s+/u', ' ', strip_tags(languageName($program->description))));
              $programTag = filled($program->home_tag ?? null) ? $program->home_tag : $homeBrand;
              $programImage = filled($program->image ?? null) ? $program->image : '';
              $programIcon = filled($program->home_icon ?? null)
                ? preg_replace('/^bi\s+/', '', $program->home_icon)
                : $programIcons[$pIdx % count($programIcons)];
              $programAccent = (int) ($program->home_accent ?? 0) === 1;
              $programCta = filled($program->home_cta ?? null) ? $program->home_cta : 'Đăng ký';
              $programZalo = $homeZalo;
              $programCustomLink = trim((string) ($program->home_link ?? ''));
              if ($programCustomLink !== '' && (strpos($programCustomLink, 'zalo.me') !== false || strpos($programCustomLink, 'zalo://') === 0)) {
                  $programZalo = $programCustomLink;
              }
            @endphp
            <div class="col-12 col-md-6 col-lg-4 wow animate__fadeInUp" data-wow-delay="{{ number_format(0.05 + ($pIdx % 3) * 0.07, 2) }}s">
              <a class="program-card{{ $programAccent ? ' program-card--accent' : '' }}" href="{{ $programZalo }}" target="_blank" rel="noopener noreferrer">
                <span class="program-icon{{ $programImage !== '' ? ' program-icon--photo' : '' }}" aria-hidden="true">
                  @if ($programImage !== '')
                    <img src="{{ $programImage }}" alt="">
                  @else
                    <i class="bi {{ $programIcon }}"></i>
                  @endif
                </span>
                <div class="program-body">
                  <h3 class="name">{{ $programName }}</h3>
                  @if ($programDesc !== '')
                    <p class="text">{{ \Illuminate\Support\Str::limit($programDesc, 160) }}</p>
                  @endif
                </div>
                <div class="program-foot">
                  <span class="tag">{{ $programTag }}</span>
                  <span class="program-cta">{{ $programCta }} <i class="bi bi-arrow-right"></i></span>
                </div>
              </a>
            </div>
          @endforeach
        @else
        <div class="col-12 col-md-6 col-lg-4 wow animate__fadeInUp" data-wow-delay="0.05s">
          <a class="program-card" href="{{ $homeZalo }}" target="_blank" rel="noopener noreferrer">
            <span class="program-icon" aria-hidden="true"><i class="bi bi-pencil-square"></i></span>
            <div class="program-body">
              <h3 class="name">Tiểu học &amp; Tiền tiểu học</h3>
              <p class="text">Chuẩn bị hành trang vào lớp 1, luyện chữ đẹp, toán tư duy và bảo bài hàng ngày cho học sinh Lớp 1–5.</p>
            </div>
            <div class="program-foot">
              <span class="tag">Gia sư chuyên Tiểu học</span>
              <span class="program-cta">Đăng ký <i class="bi bi-arrow-right"></i></span>
            </div>
          </a>
        </div>

        <div class="col-12 col-md-6 col-lg-4 wow animate__fadeInUp" data-wow-delay="0.12s">
          <a class="program-card" href="{{ $homeZalo }}" target="_blank" rel="noopener noreferrer">
            <span class="program-icon" aria-hidden="true"><i class="bi bi-calculator"></i></span>
            <div class="program-body">
              <h3 class="name">Toán, Vật lý &amp; Hóa học</h3>
              <p class="text">Lấy lại kiến thức gốc cho học sinh mất căn bản hoặc bồi dưỡng nâng cao khối THCS &amp; THPT.</p>
            </div>
            <div class="program-foot">
              <span class="tag">Gia sư khối Tự nhiên</span>
              <span class="program-cta">Đăng ký <i class="bi bi-arrow-right"></i></span>
            </div>
          </a>
        </div>

        <div class="col-12 col-md-6 col-lg-4 wow animate__fadeInUp" data-wow-delay="0.19s">
          <a class="program-card" href="{{ $homeZalo }}" target="_blank" rel="noopener noreferrer">
            <span class="program-icon" aria-hidden="true"><i class="bi bi-translate"></i></span>
            <div class="program-body">
              <h3 class="name">Tiếng Anh &amp; Luyện thi IELTS</h3>
              <p class="text">Rèn phát âm, ngữ pháp phổ thông và luyện chứng chỉ IELTS từ 5.5 đến 7.5+.</p>
            </div>
            <div class="program-foot">
              <span class="tag">95 gia sư Tiếng Anh</span>
              <span class="program-cta">Đăng ký <i class="bi bi-arrow-right"></i></span>
            </div>
          </a>
        </div>

        <div class="col-12 col-md-6 col-lg-4 wow animate__fadeInUp" data-wow-delay="0.08s">
          <a class="program-card" href="{{ $homeZalo }}" target="_blank" rel="noopener noreferrer">
            <span class="program-icon" aria-hidden="true"><i class="bi bi-book"></i></span>
            <div class="program-body">
              <h3 class="name">Ngữ văn &amp; Khoa học Xã hội</h3>
              <p class="text">Hướng dẫn tư duy lập dàn ý, kỹ năng đọc hiểu và viết bài nghị luận đạt điểm cao.</p>
            </div>
            <div class="program-foot">
              <span class="tag">Gia sư Ngữ văn</span>
              <span class="program-cta">Đăng ký <i class="bi bi-arrow-right"></i></span>
            </div>
          </a>
        </div>

        <div class="col-12 col-md-6 col-lg-4 wow animate__fadeInUp" data-wow-delay="0.15s">
          <a class="program-card" href="{{ $homeZalo }}" target="_blank" rel="noopener noreferrer">
            <span class="program-icon" aria-hidden="true"><i class="bi bi-mortarboard"></i></span>
            <div class="program-body">
              <h3 class="name">Luyện thi vào 10 &amp; Đại học</h3>
              <p class="text">Lộ trình sát cấu trúc đề thi mới nhất, kiểm tra đánh giá định kỳ hàng tuần.</p>
            </div>
            <div class="program-foot">
              <span class="tag">Giáo viên &amp; Thủ khoa ĐH</span>
              <span class="program-cta">Đăng ký <i class="bi bi-arrow-right"></i></span>
            </div>
          </a>
        </div>

        <div class="col-12 col-md-6 col-lg-4 wow animate__fadeInUp" data-wow-delay="0.22s">
          <a class="program-card program-card--accent" href="{{ $homeZalo }}" target="_blank" rel="noopener noreferrer">
            <span class="program-icon" aria-hidden="true"><i class="bi bi-laptop"></i></span>
            <div class="program-body">
              <h3 class="name">Gia sư Online 1-1 Toàn quốc</h3>
              <p class="text">Học tương tác qua bảng điện tử và giáo án số, linh hoạt khung giờ và tiết kiệm 30% học phí.</p>
            </div>
            <div class="program-foot">
              <span class="tag">Hỗ trợ kỹ thuật trọn khóa</span>
              <span class="program-cta">Đăng ký <i class="bi bi-arrow-right"></i></span>
            </div>
          </a>
        </div>
        @endif
      </div>
    </div>
  </section>

  <!-- ===== FORM ĐĂNG KÝ + VỀ GIA SƯ HÀ MI ===== -->
  <section class="signup" id="dang-ky">
    <div class="container-xl">
      <div class="row align-items-center g-4 g-lg-5">

        <div class="col-lg-5">
          <div class="signup-card wow animate__fadeInLeft" data-wow-delay="0.05s">
            <div class="signup-card-head">
              <span class="signup-pill"><i class="bi bi-chat-dots"></i> Tư vấn miễn phí</span>
              <h2>Đăng ký học gia sư</h2>
              <p class="signup-note">Để lại thông tin — Hà Mi liên hệ trong 30 phút.</p>
            </div>
            <form id="signupForm" class="lead-form" action="{{ route('postcontact') }}" method="POST" novalidate>
              @csrf
              <input type="hidden" name="form_source" value="Trang chủ - Đăng ký học gia sư">
              <div class="mb-2">
                <label class="signup-label" for="signupParent">Tên phụ huynh</label>
                <div class="signup-field">
                  <i class="bi bi-person" aria-hidden="true"></i>
                  <input id="signupParent" type="text" class="form-control" name="parent" placeholder="Nguyễn Văn A" required autocomplete="name">
                </div>
                <div class="invalid-feedback">Vui lòng nhập tên phụ huynh.</div>
              </div>
              <div class="mb-2">
                <label class="signup-label" for="signupPhone">Số điện thoại</label>
                <div class="signup-field">
                  <i class="bi bi-telephone" aria-hidden="true"></i>
                  <input id="signupPhone" type="tel" class="form-control" name="phone" placeholder="{{ $homePhone }}" required autocomplete="tel">
                </div>
                <div class="invalid-feedback">Số điện thoại chưa đúng, vui lòng kiểm tra lại.</div>
              </div>
              <div class="mb-2">
                <label class="signup-label" for="signupAddress">Địa chỉ</label>
                <div class="signup-field">
                  <i class="bi bi-geo-alt" aria-hidden="true"></i>
                  <input id="signupAddress" type="text" class="form-control" name="address" placeholder="Quận / Huyện, Hà Nội" required autocomplete="street-address">
                </div>
                <div class="invalid-feedback">Vui lòng nhập địa chỉ.</div>
              </div>
              <div class="mb-3">
                <label class="signup-label" for="signupGrade">Con học lớp</label>
                <div class="signup-field">
                  <i class="bi bi-mortarboard" aria-hidden="true"></i>
                  <select id="signupGrade" class="form-select" name="grade" required>
                    <option value="" selected disabled>Chọn lớp học</option>
                    <option value="Lớp 1">Lớp 1</option><option value="Lớp 2">Lớp 2</option><option value="Lớp 3">Lớp 3</option>
                    <option value="Lớp 4">Lớp 4</option><option value="Lớp 5">Lớp 5</option><option value="Lớp 6">Lớp 6</option>
                    <option value="Lớp 7">Lớp 7</option><option value="Lớp 8">Lớp 8</option><option value="Lớp 9">Lớp 9</option>
                    <option value="Lớp 10">Lớp 10</option><option value="Lớp 11">Lớp 11</option><option value="Lớp 12">Lớp 12</option>
                    <option value="Luyện thi Đại học">Luyện thi Đại học</option>
                  </select>
                </div>
                <div class="invalid-feedback">Vui lòng chọn lớp của con.</div>
              </div>
              <button type="submit" class="btn btn-gs-primary w-100 d-inline-flex align-items-center justify-content-center">
                Gửi yêu cầu tư vấn miễn phí <i class="bi bi-arrow-right"></i>
              </button>
              <p class="signup-trust"><i class="bi bi-shield-lock"></i> Thông tin được bảo mật — không spam.</p>
              <div class="form-success alert alert-success d-none py-2 small mt-3 mb-0" role="status">
                Đã gửi yêu cầu. {{ $homeBrand }} sẽ liên hệ với bạn sớm nhất.
              </div>
              <div class="form-error alert alert-danger d-none py-2 small mt-3 mb-0" role="alert"></div>
            </form>
          </div>
        </div>

        <div class="col-lg-7" id="gioi-thieu">
          <div class="about-panel ps-lg-2 wow animate__fadeInRight" data-wow-delay="0.1s">
            <div class="about-label">Về {{ $homeBrand }}</div>
            <h2 class="about-title">
              @if ($homeAboutTitle)
                {{ $homeAboutTitle }}
              @else
                Cầu nối gia sư uy tín — Tuyển chọn kỹ, kết nối chuẩn
              @endif
            </h2>
            <p class="about-lead">
              @if ($homeAboutDesc)
                {!! \Illuminate\Support\Str::limit($homeAboutDesc, 220) !!}
              @else
                Quy trình minh bạch giúp phụ huynh an tâm gửi gắm và học sinh tiến bộ rõ rệt từng buổi.
              @endif
            </p>

            <div class="about-list">
              @if ($homeHighlights->isNotEmpty())
                @foreach ($homeHighlights as $hIdx => $highlight)
                  <div class="about-item wow animate__fadeInUp" data-wow-delay="{{ number_format(0.15 + $hIdx * 0.07, 2) }}s">
                    <span class="about-icon"><i class="bi {{ $aboutIcons[$hIdx % count($aboutIcons)] }}"></i></span>
                    <div>
                      <div class="title">{{ $highlight->title }}</div>
                      <p class="text">{!! $highlight->description !!}</p>
                    </div>
                  </div>
                @endforeach
              @else
              <div class="about-item wow animate__fadeInUp" data-wow-delay="0.15s">
                <span class="about-icon"><i class="bi bi-shield-check"></i></span>
                <div>
                  <div class="title">Xác minh thông tin 3 bước</div>
                  <p class="text">100% gia sư xuất trình CCCD, thẻ sinh viên hoặc bằng tốt nghiệp sư phạm trong buổi dạy đầu tiên.</p>
                </div>
              </div>

              <div class="about-item wow animate__fadeInUp" data-wow-delay="0.22s">
                <span class="about-icon"><i class="bi bi-calendar-check"></i></span>
                <div>
                  <div class="title">Học thử miễn phí buổi đầu</div>
                  <p class="text">Phụ huynh đánh giá trực tiếp sự phù hợp và phương pháp truyền đạt trước khi chốt lịch chính thức.</p>
                </div>
              </div>

              <div class="about-item wow animate__fadeInUp" data-wow-delay="0.29s">
                <span class="about-icon"><i class="bi bi-arrow-left-right"></i></span>
                <div>
                  <div class="title">Đổi gia sư không mất phí</div>
                  <p class="text">Hỗ trợ kết nối người dạy mới ngay lập tức trong suốt khóa học nếu gia đình chưa hài lòng.</p>
                </div>
              </div>
              @endif
            </div>

            <div class="about-stats wow animate__fadeInUp" data-wow-delay="0.35s">
              @if ($homeStats->isNotEmpty())
                @foreach ($homeStats->take(3) as $stat)
                  <div class="about-stat">
                    <strong>{{ $stat->value }}{{ $stat->suffix }}</strong>
                    <span>{{ $stat->label }}</span>
                  </div>
                @endforeach
              @else
              <div class="about-stat">
                <strong>1.200+</strong>
                <span>Học sinh tiến bộ</span>
              </div>
              <div class="about-stat">
                <strong>30p</strong>
                <span>Kết nối nhanh</span>
              </div>
              <div class="about-stat">
                <strong>98%</strong>
                <span>Hài lòng</span>
              </div>
              @endif
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- ===== CTA ===== -->
  <section class="cta-band">
    <div class="container-xl">
      <h2 class="cta-title wow animate__fadeInUp">Tiến bộ thần tốc ngay hôm nay</h2>
      <div class="cta-action wow animate__zoomIn" data-wow-delay="0.12s">
        <svg class="cta-arrow" viewBox="0 0 100 60" fill="none" stroke="#14231b" stroke-width="1.6"
             stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <path d="M6 4 C 6 40, 34 54, 90 44"/>
          <path d="M80 36 L91 44 L79 51"/>
        </svg>
        <a href="#dang-ky" class="btn btn-gs-yellow d-inline-flex align-items-center justify-content-center">
          <span class="btn-gs-yellow-shine" aria-hidden="true"></span>
          <span class="btn-gs-yellow-label">Đăng ký tư vấn ngay <i class="bi bi-arrow-right"></i></span>
        </a>
      </div>
    </div>
  </section>

  <!-- ===== VÌ SAO CHỌN GIA SƯ HÀ MI ===== -->
  <section class="why" id="vi-sao-chon">
    <div class="container-xl">
      <div class="row align-items-center g-4 g-lg-5">

        <div class="col-lg-6">
          <!-- Thay VIDEO_ID bằng ID video YouTube thật -->
          <div class="video-frame wow animate__fadeInLeft" data-wow-delay="0.05s">
            <div class="video-box" id="videoBox" role="button" tabindex="0"
                 aria-label="Phát video giới thiệu {{ $homeBrand }}"
                 @if ($homeVideoThumb !== '') style="background-image:linear-gradient(180deg, rgba(11,61,36,.35) 0%, rgba(11,61,36,.78) 100%), url('{{ $homeVideoThumb }}');background-size:cover;background-position:center;" @endif
                 data-embed="{{ $homeVideoEmbed }}">
              <span class="play-btn" aria-hidden="true"><i class="bi bi-play-fill"></i></span>
              <div class="video-meta">
                <div class="video-title">{{ $homeVideoName }}</div>
                <div class="video-note">Video giới thiệu trung tâm</div>
              </div>
            </div>
          </div>
          <div class="video-modal" id="videoModal" hidden>
            <div class="video-modal-backdrop" data-close-video></div>
            <div class="video-modal-dialog" role="dialog" aria-modal="true" aria-label="Video giới thiệu {{ $homeBrand }}">
              <button type="button" class="video-modal-close" data-close-video aria-label="Đóng video">&times;</button>
              <div class="video-modal-frame">
                <iframe id="videoModalFrame" title="Video giới thiệu {{ $homeBrand }}" allow="autoplay; encrypted-media; picture-in-picture" allowfullscreen></iframe>
              </div>
            </div>
          </div>
        </div>

        <div class="col-lg-6">
          <div class="why-content ps-lg-2 wow animate__fadeInRight" data-wow-delay="0.1s">
            <span class="why-eyebrow">Lý do chọn Hà Mi</span>
            <h2 class="why-title">Vì sao hàng nghìn phụ huynh
              tin chọn Gia Sư Hà Mi?</h2>
            <p class="why-desc">
              Khám phá quy trình kết nối minh bạch của {{ $homeBrand }}: từ tiếp nhận mục tiêu học tập,
              sàng lọc người dạy chuẩn chuyên môn đến đồng hành suốt khóa học.
            </p>
            <ul class="why-list">
              @if ($homeWhy->isNotEmpty())
                @foreach ($homeWhy->take(3) as $wIdx => $why)
                  <li class="wow animate__fadeInUp" data-wow-delay="{{ number_format(0.15 + $wIdx * 0.07, 2) }}s">
                    <span class="why-check" aria-hidden="true"><i class="bi bi-check-lg"></i></span>
                    <span>{{ $why->title }}@if(filled($why->description)) — {{ $why->description }}@endif</span>
                  </li>
                @endforeach
              @else
              <li class="wow animate__fadeInUp" data-wow-delay="0.15s">
                <span class="why-check" aria-hidden="true"><i class="bi bi-check-lg"></i></span>
                <span>Mạng lưới giáo viên &amp; sinh viên ĐH Sư phạm, Bách Khoa, Ngoại ngữ</span>
              </li>
              <li class="wow animate__fadeInUp" data-wow-delay="0.22s">
                <span class="why-check" aria-hidden="true"><i class="bi bi-check-lg"></i></span>
                <span>Xác minh bằng cấp, thẻ sinh viên &amp; CCCD trước khi nhận lớp</span>
              </li>
              <li class="wow animate__fadeInUp" data-wow-delay="0.29s">
                <span class="why-check" aria-hidden="true"><i class="bi bi-check-lg"></i></span>
                <span>Kết nối nhanh trong 30 phút — đổi gia sư miễn phí trọn khóa</span>
              </li>
              @endif
            </ul>
            <a href="#dang-ky" class="btn btn-gs-primary d-inline-flex align-items-center wow animate__fadeInUp" data-wow-delay="0.35s">
              Đăng ký kết nối gia sư <i class="bi bi-arrow-right"></i>
            </a>
          </div>
        </div>

      </div>
    </div>

    <div class="why-wave" aria-hidden="true">
      <svg viewBox="0 0 1440 56" preserveAspectRatio="none">
        <path d="M0 22 C 240 -4, 480 48, 720 26 C 960 4, 1200 40, 1440 14 L1440 56 L0 56 Z" fill="#b9cfbc"/>
        <path d="M0 40 C 260 22, 520 54, 760 40 C 1000 26, 1220 52, 1440 34 L1440 56 L0 56 Z" fill="#faf7f0"/>
      </svg>
    </div>
  </section>

  <!-- ===== CẢM NHẬN CỦA HỌC SINH ===== -->
  <section class="testimonials" id="cam-nhan">
    <div class="container-xl">
      <div class="testimonials-head wow animate__fadeInUp">
        <span class="testimonials-eyebrow">Phản hồi thật từ học viên</span>
        <h2 class="section-title">Cảm nhận của học sinh</h2>
        <p class="testimonials-desc">Những tiến bộ rõ rệt sau khi đồng hành cùng gia sư Hà Mi — học 1 kèm 1, theo dõi sát từng buổi.</p>
      </div>

      <div class="swiper testimonials-swiper wow animate__fadeInUp" data-wow-delay="0.12s">
        <div class="swiper-wrapper">
          @if ($homeReviews->isNotEmpty())
            @foreach ($homeReviews as $review)
              @php
                $reviewName = languageName($review->name);
                $reviewPos = languageName($review->position);
                $reviewContent = languageName($review->content);
                $reviewAvatar = filled($review->avatar) ? $review->avatar : '/frontend/images/hs-1.jpg';
              @endphp
              <div class="swiper-slide">
                <article class="review">
                  <div class="review-top">
                    <span class="review-badge">{{ $reviewPos !== '' ? $reviewPos : 'Học viên' }}</span>
                    <div class="review-stars" aria-label="5 sao">
                      <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                    </div>
                  </div>
                  <p class="review-text">“{{ $reviewContent }}”</p>
                  <div class="review-author">
                    <div class="review-avatar" style="background-image:url('{{ $reviewAvatar }}')"></div>
                    <div>
                      <div class="review-name">{{ $reviewName }}</div>
                      <div class="review-meta">{{ $reviewPos }}</div>
                    </div>
                  </div>
                </article>
              </div>
            @endforeach
          @else
          <div class="swiper-slide">
            <article class="review">
              <div class="review-top">
                <span class="review-badge">Toán · Lớp 11</span>
                <div class="review-stars" aria-label="5 sao">
                  <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                </div>
              </div>
              <p class="review-text">“Trước em mất gốc hình học không gian, lên lớp toán bị dưới. Từ khi có anh gia sư Bách Khoa do Hà Mi giới thiệu kèm 1-1, em hiểu bản chất bài tập hơn và thi giữa kỳ đạt 8.8 điểm.”</p>
              <div class="review-result"><i class="bi bi-graph-up-arrow"></i> Tiến bộ: đạt <strong>8.8</strong> giữa kỳ</div>
              <div class="review-author">
                <div class="review-avatar" style="background-image:url('/frontend/images/hs-1.jpg')"></div>
                <div>
                  <div class="review-name">Nguyễn Minh Khang</div>
                  <div class="review-meta">Học sinh lớp 11 • Cầu Giấy</div>
                </div>
              </div>
            </article>
          </div>

          <div class="swiper-slide">
            <article class="review">
              <div class="review-top">
                <span class="review-badge">Tiếng Anh · Lớp 9</span>
                <div class="review-stars" aria-label="5 sao">
                  <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                </div>
              </div>
              <p class="review-text">“Cô dạy rất dễ hiểu và kiên nhẫn, chỗ nào em chưa nhớ cô giảng lại ngay chứ không áp lực như học thêm đông người. Tiếng Anh của em lên 9.0 và tự tin hẳn cho kỳ thi vào 10.”</p>
              <div class="review-result"><i class="bi bi-graph-up-arrow"></i> Tiến bộ: điểm Anh <strong>9.0</strong></div>
              <div class="review-author">
                <div class="review-avatar" style="background-image:url('/frontend/images/hs-2.jpg')"></div>
                <div>
                  <div class="review-name">Trần Khánh Chi</div>
                  <div class="review-meta">Học sinh lớp 9 • Đống Đa</div>
                </div>
              </div>
            </article>
          </div>

          <div class="swiper-slide">
            <article class="review">
              <div class="review-top">
                <span class="review-badge">Vật lý Online · Lớp 12</span>
                <div class="review-stars" aria-label="5 sao">
                  <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                </div>
              </div>
              <p class="review-text">“Em học Online 1-1 môn Vật lý với thầy, lịch học linh hoạt nên không bị mệt vì di chuyển. Thầy cho luyện đề sát cấu trúc mới nên điểm thi thử tăng đều lên 8.75 mỗi tuần.”</p>
              <div class="review-result"><i class="bi bi-graph-up-arrow"></i> Tiến bộ: thi thử <strong>8.75</strong></div>
              <div class="review-author">
                <div class="review-avatar" style="background-image:url('/frontend/images/hs-3.jpg')"></div>
                <div>
                  <div class="review-name">Lê Gia Bảo</div>
                  <div class="review-meta">Học sinh lớp 12 • Đống Đa</div>
                </div>
              </div>
            </article>
          </div>

          <div class="swiper-slide">
            <article class="review">
              <div class="review-top">
                <span class="review-badge">Toán · Lớp 7</span>
                <div class="review-stars" aria-label="5 sao">
                  <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                </div>
              </div>
              <p class="review-text">“Chị gia sư rất tâm lý, hướng dẫn em cách tự tóm tắt công thức và làm bài cẩn thận hơn. Bố mẹ em khen dạo này em tự giác ngồi vào bàn học hơn hẳn trước đây.”</p>
              <div class="review-result"><i class="bi bi-lightning-charge-fill"></i> Thay đổi: học tập chủ động hơn</div>
              <div class="review-author">
                <div class="review-avatar" style="background-image:url('/frontend/images/hs-4.jpg')"></div>
                <div>
                  <div class="review-name">Phạm Thảo Vy</div>
                  <div class="review-meta">Học sinh lớp 7 • Hà Đông</div>
                </div>
              </div>
            </article>
          </div>
          @endif
        </div>

        <div class="testimonials-nav">
          <button type="button" class="testimonials-btn swiper-button-prev" aria-label="Cảm nhận trước"></button>
          <div class="swiper-pagination"></div>
          <button type="button" class="testimonials-btn swiper-button-next" aria-label="Cảm nhận tiếp"></button>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== FORM NHẬN TƯ VẤN ===== -->
  <section class="lead-cta" id="nhan-tu-van">
    <div class="lead-cta-glow" aria-hidden="true"></div>
    <div class="container-xl">
      <div class="lead-shell">
        <div class="row align-items-lg-center g-4 g-lg-5">

          <div class="col-lg-7">
            <div class="lead-copy wow animate__fadeInLeft" data-wow-delay="0.05s">
              <div class="lead-pills">
                <span class="lead-eyebrow">Nhận tư vấn miễn phí</span>
                <span class="lead-hot"><i class="bi bi-lightning-charge-fill"></i> Phản hồi trong 30 phút</span>
              </div>
              <div class="lead-head">
                <span class="lead-alert" aria-hidden="true">
                  <svg viewBox="0 0 64 58">
                    <path d="M32 5 L59 53 H5 Z" fill="#e53935" stroke="#e53935" stroke-width="6" stroke-linejoin="round"/>
                    <path d="M32 18 L49 48 H15 Z" fill="#fff" stroke="#fff" stroke-width="4" stroke-linejoin="round"/>
                    <rect x="29.6" y="26" width="4.8" height="11" rx="2.4" fill="#e53935"/>
                    <circle cx="32" cy="42" r="2.7" fill="#e53935"/>
                  </svg>
                </span>
                <h2 class="lead-title">Tạm biệt nỗi sợ mất gốc chỉ sau một khóa học 1 kèm 1</h2>
              </div>
              <p class="lead-sub">Để lại thông tin — {{ $homeBrand }} tư vấn lộ trình phù hợp, kết nối gia sư đúng nhu cầu của con.</p>
              <ul class="lead-points">
                <li><i class="bi bi-check-circle-fill"></i>Học thử buổi đầu miễn phí</li>
                <li><i class="bi bi-check-circle-fill"></i>Đổi gia sư không mất phí</li>
                <li><i class="bi bi-check-circle-fill"></i>Gia sư xác minh CCCD &amp; bằng cấp</li>
              </ul>
            </div>

            <div class="lead-panel wow animate__fadeInUp" data-wow-delay="0.15s">
              <div class="lead-panel-head">
                <strong>Đăng ký nhận tư vấn</strong>
                <span>Chỉ mất 30 giây</span>
              </div>
              <form id="consultForm" class="lead-form" action="{{ route('postcontact') }}" method="POST" novalidate>
                @csrf
                <input type="hidden" name="form_source" value="Trang chủ - Nhận tư vấn">
                <div class="row g-2">
                  <div class="col-md-6">
                    <label class="lead-label" for="consultParent">Tên phụ huynh</label>
                    <div class="lead-field">
                      <i class="bi bi-person" aria-hidden="true"></i>
                      <input id="consultParent" type="text" class="form-control" name="parent" placeholder="Nguyễn Văn A" required autocomplete="name">
                    </div>
                    <div class="invalid-feedback">Vui lòng nhập tên phụ huynh.</div>
                  </div>
                  <div class="col-md-6">
                    <label class="lead-label" for="consultPhone">Số điện thoại</label>
                    <div class="lead-field">
                      <i class="bi bi-telephone" aria-hidden="true"></i>
                      <input id="consultPhone" type="tel" class="form-control" name="phone" placeholder="{{ $homePhone }}" required autocomplete="tel">
                    </div>
                    <div class="invalid-feedback">Số điện thoại chưa đúng, vui lòng kiểm tra lại.</div>
                  </div>
                  <div class="col-md-6">
                    <label class="lead-label" for="consultAddress">Địa chỉ</label>
                    <div class="lead-field">
                      <i class="bi bi-geo-alt" aria-hidden="true"></i>
                      <input id="consultAddress" type="text" class="form-control" name="address" placeholder="Quận / Huyện, Hà Nội" required autocomplete="street-address">
                    </div>
                    <div class="invalid-feedback">Vui lòng nhập địa chỉ.</div>
                  </div>
                  <div class="col-md-6">
                    <label class="lead-label" for="consultGrade">Con học lớp</label>
                    <div class="lead-field">
                      <i class="bi bi-mortarboard" aria-hidden="true"></i>
                      <select id="consultGrade" class="form-select" name="grade" required>
                        <option value="" selected disabled>Chọn lớp học</option>
                        <option value="Lớp 1">Lớp 1</option><option value="Lớp 2">Lớp 2</option><option value="Lớp 3">Lớp 3</option>
                        <option value="Lớp 4">Lớp 4</option><option value="Lớp 5">Lớp 5</option><option value="Lớp 6">Lớp 6</option>
                        <option value="Lớp 7">Lớp 7</option><option value="Lớp 8">Lớp 8</option><option value="Lớp 9">Lớp 9</option>
                        <option value="Lớp 10">Lớp 10</option><option value="Lớp 11">Lớp 11</option><option value="Lớp 12">Lớp 12</option>
                        <option value="Luyện thi Đại học">Luyện thi Đại học</option>
                      </select>
                    </div>
                    <div class="invalid-feedback">Vui lòng chọn lớp của con.</div>
                  </div>
                </div>
                <button type="submit" class="btn btn-lead-cta w-100 d-inline-flex align-items-center justify-content-center mt-3">
                  Nhận tư vấn miễn phí <i class="bi bi-arrow-right"></i>
                </button>
                <p class="lead-trust"><i class="bi bi-shield-check"></i> Cam kết bảo mật thông tin — không spam cuộc gọi.</p>
                <div class="form-success alert alert-success d-none py-2 small mt-3 mb-0" role="status">
                  Đã gửi yêu cầu. {{ $homeBrand }} sẽ liên hệ với bạn sớm nhất.
                </div>
                <div class="form-error alert alert-danger d-none py-2 small mt-3 mb-0" role="alert"></div>
              </form>
            </div>
          </div>

          <div class="col-lg-5">
            <div class="lead-visual wow animate__fadeInRight" data-wow-delay="0.18s">
              <div class="lead-float lead-float--score" aria-hidden="true">
                <i class="bi bi-trophy-fill"></i>
                <span><strong>+2–3 điểm</strong><small>sau 1–2 tháng</small></span>
              </div>
              <div class="lead-float lead-float--trust" aria-hidden="true">
                <i class="bi bi-people-fill"></i>
                <span><strong>1.200+</strong><small>học sinh tin chọn</small></span>
              </div>
              <img class="lead-photo" src="/frontend/images/nenform.png" alt="Hai bạn học sinh vui vẻ" loading="lazy">
            </div>
          </div>

        </div>
      </div>
    </div>
  </section>

@endsection
