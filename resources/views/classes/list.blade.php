@extends('layouts.main.master')
@php
    $brand = 'Gia Sư Hà Mi';
    $phone = filled(optional($setting)->phone1) ? $setting->phone1 : '0986 212 714';
    $phoneTel = preg_replace('/[^\d+]/', '', (string) $phone);
    $fallbackZalo = $phoneTel !== '' ? 'https://zalo.me/' . $phoneTel : '#';
    $classes = $classes ?? collect();
    $provinces = $provinces ?? collect();
    $grades = $grades ?? collect();
    $subjects = $subjects ?? collect();
@endphp
@section('title')
    Danh sách lớp mới | {{ $brand }}
@endsection
@section('description')
    Danh sách lớp gia sư mới tại {{ $brand }} — lọc theo tỉnh, xã, môn học; xem mã lớp, học phí/buổi và yêu cầu GV/SV.
@endsection
@section('css')
    <link href="{{ asset('frontend/css/class-list.css') }}?v=4" rel="stylesheet">
@endsection
@section('content')
<div class="class-list-page" id="lop-moi">

  <section class="class-hero">
    <div class="container-xl">
      <nav class="class-crumb" aria-label="Breadcrumb">
        <a href="{{ route('home') }}">Trang chủ</a>
        <span class="sep">/</span>
        <span>Danh sách lớp mới</span>
      </nav>
      <span class="class-hero-kicker"><i class="bi bi-journal-bookmark-fill"></i> Cơ hội nhận lớp</span>
      <h1 class="class-hero-title">Danh sách lớp mới</h1>
      <p class="class-hero-desc">Cập nhật lớp cần gia sư — xem mã lớp, môn học, địa chỉ, lịch dạy, học phí/buổi và yêu cầu GV hoặc SV.</p>
    </div>
  </section>

  <section class="class-filter">
    <div class="container-xl">
      <form class="class-filter-panel" id="classFilterForm" action="#" method="get">
        <div class="class-filter-field">
          <label for="filterProvince">Tỉnh</label>
          <select id="filterProvince" name="province" class="form-select">
            <option value="">Tất cả tỉnh</option>
            @foreach ($provinces as $province)
              <option value="{{ $province->code }}">{{ $province->full_name }}</option>
            @endforeach
            <option value="online">Học online</option>
          </select>
        </div>
        <div class="class-filter-field">
          <label for="filterWard">Xã</label>
          <select id="filterWard" name="ward" class="form-select" disabled>
            <option value="">Chọn tỉnh trước</option>
          </select>
        </div>
        <div class="class-filter-field">
          <label for="filterGrade">Lớp</label>
          <select id="filterGrade" name="grade" class="form-select">
            <option value="">Tất cả lớp</option>
            @foreach ($grades as $grade)
              <option value="{{ $grade->id }}">{{ $grade->name }}</option>
            @endforeach
          </select>
        </div>
        <div class="class-filter-field">
          <label for="filterSubject">Môn học</label>
          <select id="filterSubject" name="subject" class="form-select">
            <option value="">Tất cả môn học</option>
            @foreach ($grades as $grade)
              @php $gradeSubjects = $subjects->get($grade->id, collect()); @endphp
              @if ($gradeSubjects->isNotEmpty())
                <optgroup label="{{ $grade->name }}">
                  @foreach ($gradeSubjects as $subject)
                    <option value="{{ $subject->id }}" data-grade="{{ $grade->id }}">{{ $subject->name }}</option>
                  @endforeach
                </optgroup>
              @endif
            @endforeach
          </select>
        </div>
        <div class="class-filter-field class-filter-field--checks">
          <span class="class-filter-label">Yêu cầu</span>
          <div class="class-check-group" role="group" aria-label="Yêu cầu gia sư">
            <label class="class-check">
              <input type="checkbox" name="require[]" value="GV" id="filterRequireGv" checked>
              <span>Giáo viên (GV)</span>
            </label>
            <label class="class-check">
              <input type="checkbox" name="require[]" value="SV" id="filterRequireSv" checked>
              <span>Sinh viên (SV)</span>
            </label>
          </div>
        </div>
        <div class="class-filter-actions">
          <button type="submit" class="class-filter-btn"><i class="bi bi-funnel"></i> Lọc lớp</button>
          <button type="button" class="class-filter-reset" id="classFilterReset">Xóa lọc</button>
        </div>
      </form>
    </div>
  </section>

  <section class="class-list-wrap">
    <div class="container-xl">
      <div class="class-list-meta">
        <div class="class-list-count">Hiển thị <strong id="classVisibleCount">{{ $classes->count() }}</strong> / {{ $classes->count() }} lớp</div>
        <div class="class-legend">
          <span><i class="dot dot-gv" aria-hidden="true"></i> Yêu cầu GV</span>
          <span><i class="dot dot-sv" aria-hidden="true"></i> Yêu cầu SV</span>
        </div>
      </div>

      <div class="row g-3 g-lg-4" id="classCardGrid">
        @foreach ($classes as $class)
          @php
            $zalo = trim((string) $class->zalo_url);
            if ($zalo === '') {
                $zalo = $fallbackZalo;
            }
            $subjectName = optional($class->subjectItem)->name;
            $gradeName = optional($class->gradeLevel)->name;
            $heading = ($subjectName && $gradeName) ? $subjectName.' · '.$gradeName : $class->subject;
            $isOnline = (int) $class->is_online === 1;
            $area = $isOnline ? 'Online · Toàn quốc' : trim($class->ward . ', ' . $class->province, ' ,');
          @endphp
          <div class="col-md-6 col-xl-4 class-card-col"
               data-province="{{ $isOnline ? 'online' : $class->province_code }}"
               data-ward="{{ $isOnline ? '' : $class->ward_code }}"
               data-grade="{{ $class->grade_id }}"
               data-subject="{{ $class->subject_id }}"
               data-require="{{ $class->tutor_type }}">
            <article class="class-card">
              <div class="class-card-top">
                <span class="class-code">{{ $class->code }}</span>
                <span class="class-type class-type--{{ strtolower($class->tutor_type) }}">
                  {{ $class->tutor_type === 'GV' ? 'Giáo viên' : 'Sinh viên' }}
                </span>
              </div>
              <h2 class="class-subject">{{ $heading }}</h2>
              <ul class="class-meta">
                <li>
                  <i class="bi bi-geo-alt" aria-hidden="true"></i>
                  <span><strong>Địa chỉ:</strong> {{ $class->address }}</span>
                </li>
                <li>
                  <i class="bi bi-pin-map" aria-hidden="true"></i>
                  <span><strong>Khu vực:</strong> {{ $area }}</span>
                </li>
                <li>
                  <i class="bi bi-clock" aria-hidden="true"></i>
                  <span><strong>Thời gian:</strong> {{ $class->schedule }}</span>
                </li>
                <li>
                  <i class="bi bi-person-badge" aria-hidden="true"></i>
                  <span><strong>Yêu cầu:</strong> {{ $class->tutor_type === 'GV' ? 'Giáo viên' : 'Sinh viên' }}</span>
                </li>
              </ul>
              <div class="class-foot">
                <div class="class-fee">
                  <span class="price">{{ number_format($class->fee, 0, ',', '.') }}đ<span style="font-size:.8rem;font-weight:650;color:var(--gs-muted)">/buổi</span></span>
                  <span class="commission">Phí nhận: <em>{{ $class->commission }}%</em></span>
                </div>
                <a class="class-cta" href="{{ $zalo }}" target="_blank" rel="noopener">
                  Nhận lớp <i class="bi bi-chat-dots"></i>
                </a>
              </div>
            </article>
          </div>
        @endforeach
      </div>

      <div class="class-empty{{ $classes->isEmpty() ? ' is-visible' : '' }}" id="classEmpty" role="status">
        Không có lớp phù hợp với bộ lọc. Thử đổi tỉnh, xã, lớp, môn học hoặc yêu cầu GV/SV.
      </div>
    </div>
  </section>

</div>
@endsection
@section('js')
<script>
(function () {
  var form = document.getElementById('classFilterForm');
  var resetBtn = document.getElementById('classFilterReset');
  var provinceEl = document.getElementById('filterProvince');
  var wardEl = document.getElementById('filterWard');
  var gradeEl = document.getElementById('filterGrade');
  var subjectEl = document.getElementById('filterSubject');
  var requireGv = document.getElementById('filterRequireGv');
  var requireSv = document.getElementById('filterRequireSv');
  var cards = Array.prototype.slice.call(document.querySelectorAll('.class-card-col'));
  var countEl = document.getElementById('classVisibleCount');
  var emptyEl = document.getElementById('classEmpty');
  var subjectOptions = subjectEl ? Array.prototype.slice.call(subjectEl.querySelectorAll('option[data-grade]')) : [];
  var wardToken = 0;
  var wardsUrl = @json(url('dia-gioi/xa'));

  function selectedRequires() {
    var list = [];
    if (requireGv && requireGv.checked) list.push('GV');
    if (requireSv && requireSv.checked) list.push('SV');
    return list;
  }

  function ensureWards(province) {
    if (!wardEl) return;
    var loaded = wardEl.getAttribute('data-loaded') || '';
    if (loaded === province) return;
    var token = ++wardToken;
    wardEl.disabled = true;
    wardEl.innerHTML = '';
    var waiting = document.createElement('option');
    waiting.value = '';
    waiting.textContent = province ? 'Đang tải xã...' : 'Chọn tỉnh trước';
    wardEl.appendChild(waiting);
    if (!province) {
      wardEl.setAttribute('data-loaded', '');
      return;
    }
    if (province === 'online') {
      wardEl.innerHTML = '';
      var onlineOpt = document.createElement('option');
      onlineOpt.value = '';
      onlineOpt.textContent = 'Toàn quốc';
      wardEl.appendChild(onlineOpt);
      wardEl.disabled = true;
      wardEl.setAttribute('data-loaded', 'online');
      return;
    }
    fetch(wardsUrl + '/' + encodeURIComponent(province), { headers: { 'Accept': 'application/json' } })
      .then(function (res) { return res.json(); })
      .then(function (payload) {
        if (token !== wardToken) return;
        var rows = payload.wards || [];
        wardEl.innerHTML = '';
        var all = document.createElement('option');
        all.value = '';
        all.textContent = 'Tất cả xã';
        wardEl.appendChild(all);
        rows.forEach(function (row) {
          var opt = document.createElement('option');
          opt.value = row.code;
          opt.textContent = row.name;
          wardEl.appendChild(opt);
        });
        wardEl.disabled = false;
        wardEl.setAttribute('data-loaded', province);
      })
      .catch(function () {
        if (token !== wardToken) return;
        waiting.textContent = 'Không tải được danh sách xã';
      });
  }

  function syncSubjects() {
    var grade = gradeEl ? (gradeEl.value || '') : '';
    var current = subjectEl ? subjectEl.value : '';
    var stillValid = current === '';
    subjectOptions.forEach(function (opt) {
      var show = !grade || opt.getAttribute('data-grade') === grade;
      opt.hidden = !show;
      opt.disabled = !show;
      if (show && opt.value === current) stillValid = true;
    });
    if (subjectEl) {
      Array.prototype.forEach.call(subjectEl.querySelectorAll('optgroup'), function (group) {
        var visible = Array.prototype.some.call(group.querySelectorAll('option'), function (opt) {
          return !opt.disabled;
        });
        group.hidden = !visible;
      });
    }
    if (subjectEl && !stillValid) subjectEl.value = '';
  }

  function applyFilter() {
    ensureWards(provinceEl ? (provinceEl.value || '') : '');
    syncSubjects();
    var province = provinceEl ? (provinceEl.value || '').trim() : '';
    var ward = wardEl ? (wardEl.value || '').trim() : '';
    var grade = gradeEl ? (gradeEl.value || '').trim() : '';
    var sub = subjectEl ? (subjectEl.value || '').trim() : '';
    var requires = selectedRequires();
    var visible = 0;

    cards.forEach(function (card) {
      var okProvince = !province || card.getAttribute('data-province') === province;
      var okWard = !ward || card.getAttribute('data-ward') === ward;
      var okGrade = !grade || card.getAttribute('data-grade') === grade;
      var okSub = !sub || card.getAttribute('data-subject') === sub;
      var req = card.getAttribute('data-require') || '';
      var okReq = requires.length === 0 ? false : requires.indexOf(req) !== -1;
      var show = okProvince && okWard && okGrade && okSub && okReq;
      card.classList.toggle('is-hidden', !show);
      if (show) visible += 1;
    });

    if (countEl) countEl.textContent = String(visible);
    if (emptyEl) emptyEl.classList.toggle('is-visible', visible === 0);
  }

  if (form) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      applyFilter();
    });
  }
  if (resetBtn) {
    resetBtn.addEventListener('click', function () {
      if (provinceEl) provinceEl.value = '';
      if (wardEl) {
        wardEl.value = '';
        wardEl.setAttribute('data-loaded', '__reset__');
      }
      if (gradeEl) gradeEl.value = '';
      if (subjectEl) subjectEl.value = '';
      if (requireGv) requireGv.checked = true;
      if (requireSv) requireSv.checked = true;
      applyFilter();
    });
  }
  if (provinceEl) provinceEl.addEventListener('change', function () {
    if (wardEl) {
      wardEl.value = '';
      wardEl.setAttribute('data-loaded', '__reset__');
    }
    applyFilter();
  });
  if (wardEl) wardEl.addEventListener('change', applyFilter);
  if (gradeEl) gradeEl.addEventListener('change', applyFilter);
  if (subjectEl) subjectEl.addEventListener('change', applyFilter);
  if (requireGv) requireGv.addEventListener('change', applyFilter);
  if (requireSv) requireSv.addEventListener('change', applyFilter);
})();
</script>
@endsection
