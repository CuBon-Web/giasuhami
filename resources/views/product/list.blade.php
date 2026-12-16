@extends('layouts.main.master')
@section('title')
{{ $title }}
@endsection
@section('description')
Danh sách {{ $title }}
@endsection
@section('image')
@php
    $listOgImage = isset($banner[0]) && !empty($banner[0]->image)
        ? url($banner[0]->image)
        : url($setting->logo ?? '');
@endphp
{{ $listOgImage }}
@endsection
@section('css')
<link rel="preload" as="style" type="text/css" href="{{ asset('frontend/css/quickviews_popup_cart.scss.css') }}" />
<link href="{{ asset('frontend/css/quickviews_popup_cart.scss.css') }}" rel="stylesheet" type="text/css" />
<link rel="preload" as="style" type="text/css" href="{{ asset('frontend/css/quickview-popup.css') }}?v=1" />
<link href="{{ asset('frontend/css/quickview-popup.css') }}?v=1" rel="stylesheet" type="text/css" />
<link rel="preload" as="style" type="text/css" href="{{ asset('frontend/css/shop-list.css') }}?v=3" />
<link href="{{ asset('frontend/css/shop-list.css') }}?v=3" rel="stylesheet" type="text/css" />
@endsection
@section('js')
<script>
    (function () {
        const filterUrl = @json(route('filterProduct'));
        const addCartUrl = @json(route('add.to.cart'));
        const csrfToken = document.querySelector('meta[name="csrf-token"]');
        const csrfValue = csrfToken ? csrfToken.getAttribute('content') : '';

        function csrfHeaders(json) {
            const headers = {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': csrfValue
            };
            if (json) headers['Content-Type'] = 'application/json';
            return headers;
        }

        function assetUrl(path) {
            if (!path) return '';
            if (/^https?:\/\//i.test(path) || path.indexOf('data:') === 0) return path;
            return path.charAt(0) === '/' ? path : '/' + path;
        }

        function initProductFilters() {
            const tagCheckboxes = Array.from(document.querySelectorAll('.js-tag-filter'));
            const keywordInput = document.getElementById('js-dom-filter-keyword');
            const clearBtn = document.getElementById('js-dom-filter-clear');
            const resultCount = document.getElementById('js-dom-filter-count');
            const sortSelect = document.getElementById('js-dom-sort-select');
            const minPriceInput = document.getElementById('js-dom-filter-price-min');
            const maxPriceInput = document.getElementById('js-dom-filter-price-max');
            const applyPriceBtn = document.getElementById('js-dom-filter-price-apply');
            const productsWrap = document.querySelector('.all-products');
            const productRow = document.querySelector('.all-products .product-list-row');
            const paginationWrap = document.querySelector('.shop-pagination');
            const gridViewItems = document.querySelectorAll('.grid-view li');
            const gridClassMap = {
                2: ['col-lg-6', 'col-md-6', 'col-sm-6', 'col-6'],
                3: ['col-xl-4', 'col-lg-4', 'col-md-4', 'col-sm-6', 'col-6'],
                4: ['col-xl-3', 'col-lg-3', 'col-md-4', 'col-sm-6', 'col-6']
            };
            const gridRemoveClasses = [
                'col-xl-3', 'col-xl-4', 'col-lg-3', 'col-lg-4', 'col-lg-6',
                'col-md-4', 'col-md-6', 'col-sm-6', 'col-6'
            ];
            let currentCols = 4;
            let debounceTimer = null;
            let abortController = null;

            function getFilterState() {
                const selectedTags = tagCheckboxes.filter((checkbox) => checkbox.checked).map((checkbox) => checkbox.value);
                const keyword = (keywordInput ? keywordInput.value : '').trim();
                const minRaw = minPriceInput ? minPriceInput.value.trim() : '';
                const maxRaw = maxPriceInput ? maxPriceInput.value.trim() : '';
                const minPrice = minRaw === '' ? null : Number(minRaw);
                const maxPrice = maxRaw === '' ? null : Number(maxRaw);
                const sortValue = sortSelect ? sortSelect.value : 'newest';
                return {
                    selectedTags,
                    keyword,
                    minPrice: Number.isFinite(minPrice) ? minPrice : null,
                    maxPrice: Number.isFinite(maxPrice) ? maxPrice : null,
                    sortValue
                };
            }

            function updateVisibleCount(count) {
                const total = Number(count || 0);
                if (resultCount) resultCount.textContent = total;
                const toolbarCount = document.getElementById('js-dom-filter-count-toolbar');
                if (toolbarCount) toolbarCount.textContent = total;
            }

            function applyGridColumns(cols) {
                if (!productRow) return;
                currentCols = cols || currentCols || 4;
                const classes = gridClassMap[currentCols] || gridClassMap[4];
                productRow.querySelectorAll('.product-list-col.item').forEach((item) => {
                    item.classList.remove(...gridRemoveClasses);
                    classes.forEach((className) => item.classList.add(className));
                });
            }

            function applyLocalDomFilter(state) {
                if (!productRow) return;
                const productItems = Array.from(productRow.querySelectorAll('.product-list-col.item'));
                const selectedTags = state.selectedTags || [];
                const keyword = (state.keyword || '').toLowerCase();
                const minPrice = state.minPrice;
                const maxPrice = state.maxPrice;
                const sortValue = state.sortValue || 'newest';

                productItems.forEach((item) => {
                    const itemTags = (item.dataset.tags || '').split(',').map((value) => value.trim()).filter(Boolean);
                    const itemName = (item.dataset.name || '').toLowerCase();
                    const itemPrice = item.dataset.price ? Number(item.dataset.price) : 0;
                    const matchedTag = selectedTags.length === 0 || selectedTags.some((tag) => itemTags.includes(tag));
                    const matchedKeyword = keyword === '' || itemName.includes(keyword);
                    const matchedMinPrice = minPrice === null || itemPrice >= minPrice;
                    const matchedMaxPrice = maxPrice === null || itemPrice <= maxPrice;
                    item.style.display = matchedTag && matchedKeyword && matchedMinPrice && matchedMaxPrice ? '' : 'none';
                });

                const sortedItems = [...productItems].sort((a, b) => {
                    const aPrice = Number(a.dataset.price || 0);
                    const bPrice = Number(b.dataset.price || 0);
                    const aId = Number(a.dataset.productId || 0);
                    const bId = Number(b.dataset.productId || 0);
                    if (sortValue === 'oldest') return aId - bId;
                    if (sortValue === 'price_asc') return aPrice - bPrice;
                    if (sortValue === 'price_desc') return bPrice - aPrice;
                    return bId - aId;
                });
                sortedItems.forEach((item) => productRow.appendChild(item));
                updateVisibleCount(productItems.filter((item) => item.style.display !== 'none').length);
            }

            function applyDomFilter(page, localFallback) {
                if (!productRow) return;
                const state = getFilterState();
                const sortMap = {
                    newest: 'created-desc',
                    oldest: 'created-oldest',
                    price_asc: 'price-asc',
                    price_desc: 'price-desc'
                };
                const payload = {
                    fillter: state.selectedTags,
                    sortby: sortMap[state.sortValue] || 'created-desc',
                    pricemin: state.minPrice,
                    pricemax: state.maxPrice,
                    keyword: state.keyword,
                    cate: productRow.dataset.cate || '',
                    type: productRow.dataset.type || '',
                    typetwo: productRow.dataset.typetwo || '',
                    page: page || 1
                };

                if (abortController) abortController.abort();
                abortController = typeof AbortController !== 'undefined' ? new AbortController() : null;
                if (productsWrap) productsWrap.classList.add('is-loading');

                fetch(filterUrl, {
                    method: 'POST',
                    headers: csrfHeaders(true),
                    body: JSON.stringify(payload),
                    signal: abortController ? abortController.signal : undefined
                })
                .then(function (response) {
                    if (!response.ok) throw new Error('filter failed');
                    return response.json();
                })
                .then(function (response) {
                    productRow.innerHTML = response.items_html || '';
                    if (paginationWrap) paginationWrap.innerHTML = response.pagination_html || '';
                    applyGridColumns(currentCols);
                    updateVisibleCount(response.total || response.count || 0);
                    if (typeof window.awe_lazyloadImage === 'function') window.awe_lazyloadImage();
                })
                .catch(function (error) {
                    if (error && error.name === 'AbortError') return;
                    if (localFallback !== false) applyLocalDomFilter(state);
                })
                .finally(function () {
                    if (productsWrap) productsWrap.classList.remove('is-loading');
                });
            }

            function scheduleFilter() {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(function () {
                    applyDomFilter(1);
                }, 350);
            }

            tagCheckboxes.forEach(function (checkbox) {
                checkbox.addEventListener('change', function () { applyDomFilter(1); });
            });
            if (keywordInput) {
                keywordInput.addEventListener('input', scheduleFilter);
                keywordInput.addEventListener('change', function () { applyDomFilter(1); });
            }
            if (sortSelect) {
                sortSelect.addEventListener('change', function () { applyDomFilter(1); });
            }
            if (applyPriceBtn) {
                applyPriceBtn.addEventListener('click', function (event) {
                    event.preventDefault();
                    applyDomFilter(1);
                });
            }
            [minPriceInput, maxPriceInput].forEach(function (input) {
                if (!input) return;
                input.addEventListener('keyup', function (event) {
                    if (event.key === 'Enter') applyDomFilter(1);
                });
            });
            if (clearBtn) {
                clearBtn.addEventListener('click', function (event) {
                    event.preventDefault();
                    tagCheckboxes.forEach(function (checkbox) { checkbox.checked = false; });
                    if (keywordInput) keywordInput.value = '';
                    if (minPriceInput) minPriceInput.value = '';
                    if (maxPriceInput) maxPriceInput.value = '';
                    if (sortSelect) sortSelect.value = 'newest';
                    applyDomFilter(1);
                });
            }
            if (paginationWrap) {
                paginationWrap.addEventListener('click', function (event) {
                    const link = event.target.closest('a');
                    if (!link || !paginationWrap.contains(link)) return;
                    const href = link.getAttribute('href');
                    if (!href || href === '#' || href.indexOf('javascript:') === 0) return;
                    event.preventDefault();
                    let page = 1;
                    try {
                        const url = new URL(href, window.location.origin);
                        page = parseInt(url.searchParams.get('page') || '1', 10) || 1;
                    } catch (e) {
                        const match = href.match(/[?&]page=(\d+)/);
                        page = match ? parseInt(match[1], 10) : 1;
                    }
                    applyDomFilter(page, false);
                    const listTop = document.querySelector('.shop-list-main');
                    if (listTop && listTop.scrollIntoView) {
                        listTop.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }
                });
            }
            gridViewItems.forEach(function (item) {
                item.addEventListener('click', function () {
                    gridViewItems.forEach(function (el) { el.classList.remove('active'); });
                    item.classList.add('active');
                    applyGridColumns(Number(item.dataset.cols || 4));
                });
            });
        }

        function initShopListUi() {
            const filterToggle = document.querySelector('.js-shop-filter-toggle');
            const sidebarClose = document.getElementById('js-shop-sidebar-close');
            const sidebarOverlay = document.getElementById('js-shop-sidebar-overlay');

            function closeSidebar() {
                document.body.classList.remove('shop-filter-open');
                if (filterToggle) filterToggle.setAttribute('aria-expanded', 'false');
            }
            function openSidebar() {
                document.body.classList.add('shop-filter-open');
                if (filterToggle) filterToggle.setAttribute('aria-expanded', 'true');
            }
            if (filterToggle) {
                filterToggle.addEventListener('click', function () {
                    if (document.body.classList.contains('shop-filter-open')) closeSidebar();
                    else openSidebar();
                });
            }
            if (sidebarClose) sidebarClose.addEventListener('click', closeSidebar);
            if (sidebarOverlay) sidebarOverlay.addEventListener('click', closeSidebar);
        }

        function showCartNotify(message, isError) {
            let box = document.getElementById('qv-cart-notify');
            if (!box) {
                box = document.createElement('div');
                box.id = 'qv-cart-notify';
                box.className = 'qv-cart-notify';
                document.body.appendChild(box);
            }
            box.textContent = message;
            box.style.background = isError ? '#c0392b' : '#28a745';
            box.classList.add('show');
            setTimeout(function () { box.classList.remove('show'); }, 2200);
        }

        function addToCart(productId, quantity, price, variant) {
            return fetch(addCartUrl, {
                method: 'POST',
                headers: csrfHeaders(true),
                body: JSON.stringify({
                    product_id: productId,
                    quantity: quantity || 1,
                    price: price || 0,
                    variant: variant || ''
                })
            }).then(function (response) {
                return response.json().then(function (data) {
                    if (!response.ok || !data.success) throw new Error(data.message || 'Không thêm được giỏ hàng');
                    return data;
                });
            });
        }

        function initQuickviewAndCart() {
            const popup = document.getElementById('quick-view-product');
            const modal = popup ? popup.querySelector('#quickview-modal') : null;

            function closeQuickview() {
                if (!popup) return;
                popup.style.display = 'none';
                if (modal) modal.style.display = 'none';
                document.body.classList.remove('qv-open');
            }

            function openQuickview() {
                if (!popup) return;
                popup.style.display = 'block';
                if (modal) modal.style.display = 'block';
                document.body.classList.add('qv-open');
            }

            document.addEventListener('click', function (event) {
                const quickBtn = event.target.closest('.quick-view');
                if (quickBtn) {
                    event.preventDefault();
                    const url = quickBtn.getAttribute('data-quickview-url');
                    if (!url || !popup) return;
                    fetch(url, { headers: csrfHeaders(false) })
                        .then(function (response) {
                            if (!response.ok) throw new Error('quickview failed');
                            return response.json();
                        })
                        .then(function (data) {
                            const nameEl = popup.querySelector('.qwp-name');
                            const skuEl = popup.querySelector('.sku_');
                            const priceEl = popup.querySelector('.product-price');
                            const oldPriceEl = popup.querySelector('.old-price');
                            const descEl = popup.querySelector('.product-description .rte');
                            const imageEl = popup.querySelector('#product-featured-image-quickview');
                            const qtyEl = popup.querySelector('.qv-quantity');
                            const variantWrap = popup.querySelector('#qv-variant-wrap');
                            if (nameEl) nameEl.textContent = data.name || '';
                            if (skuEl) skuEl.textContent = data.sku || data.id || '';
                            if (priceEl) priceEl.innerHTML = data.price_html || '';
                            if (oldPriceEl) oldPriceEl.textContent = '';
                            if (descEl) descEl.textContent = data.description || '';
                            if (qtyEl) qtyEl.value = 1;
                            const firstImage = (data.images && data.images[0]) ? assetUrl(data.images[0]) : '';
                            if (imageEl && firstImage) {
                                imageEl.src = firstImage;
                                imageEl.alt = data.name || '';
                            }
                            if (variantWrap) {
                                variantWrap.innerHTML = '';
                                (data.variant_options || []).forEach(function (option, index) {
                                    const wrap = document.createElement('div');
                                    wrap.className = 'qv-attr';
                                    wrap.innerHTML = '<p>' + (option.name || 'Phân loại') + '</p>';
                                    const select = document.createElement('select');
                                    select.className = 'qv-variant-select form-control';
                                    (option.values || []).forEach(function (value) {
                                        const opt = document.createElement('option');
                                        opt.value = value;
                                        opt.textContent = value;
                                        select.appendChild(opt);
                                    });
                                    wrap.appendChild(select);
                                    variantWrap.appendChild(wrap);
                                });
                            }
                            popup.dataset.productId = data.id || '';
                            popup.dataset.price = data.sale_price || data.original_price || 0;
                            popup.dataset.detailUrl = data.detail_url || '';
                            popup.dataset.canBuy = data.can_buy ? '1' : '0';
                            openQuickview();
                        })
                        .catch(function () {
                            showCartNotify('Không tải được xem nhanh', true);
                        });
                    return;
                }

                if (event.target.closest('.quickview-close') || event.target.closest('.quickview-overlay')) {
                    closeQuickview();
                    return;
                }

                const qtyMinus = event.target.closest('.qv-qty-minus');
                const qtyPlus = event.target.closest('.qv-qty-plus');
                if (qtyMinus || qtyPlus) {
                    const input = popup && popup.querySelector('.qv-quantity');
                    if (!input) return;
                    const next = Math.max(1, (parseInt(input.value, 10) || 1) + (qtyPlus ? 1 : -1));
                    input.value = next;
                    return;
                }

                const addCartBtn = event.target.closest('.qv-add-cart, .qv-buy-now, .shop-list-page .add_to_cart');
                if (!addCartBtn) return;
                event.preventDefault();
                const isBuyNow = addCartBtn.classList.contains('qv-buy-now');
                const productId = addCartBtn.getAttribute('data-product-id') || (popup && popup.dataset.productId);
                const quantityInput = popup && popup.querySelector('.qv-quantity');
                const quantity = quantityInput ? (parseInt(quantityInput.value, 10) || 1) : 1;
                const variantSelects = popup ? Array.from(popup.querySelectorAll('.qv-variant-select')) : [];
                const variant = variantSelects.map(function (select) { return select.value; }).filter(Boolean).join(' / ');
                const price = addCartBtn.getAttribute('data-price') || (popup && popup.dataset.price) || 0;
                if (!productId) return;
                addCartBtn.classList.add('is-loading');
                addToCart(productId, quantity, price, variant)
                    .then(function (data) {
                        showCartNotify(data.message || 'Đã thêm vào giỏ hàng');
                        if (isBuyNow && data.redirect_checkout) {
                            window.location.href = data.redirect_checkout;
                        }
                    })
                    .catch(function (error) {
                        showCartNotify(error.message || 'Không thêm được giỏ hàng', true);
                    })
                    .finally(function () {
                        addCartBtn.classList.remove('is-loading');
                    });
            });

            document.addEventListener('keyup', function (event) {
                if (event.key === 'Escape') closeQuickview();
            });
        }

        function boot() {
            initProductFilters();
            initShopListUi();
            initQuickviewAndCart();
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', boot);
        } else {
            boot();
        }
    })();
</script>
@endsection
@section('content')
@php
    $hasSeoContent = !empty($content) && $content !== 'none';
    $crumbImage = firstBeforeAfterImage($image ?? optional($cateno ?? null)->imagehome ?? '');
    if ($crumbImage === '' && !empty(optional($cateno ?? null)->avatar)) {
        $crumbImage = $cateno->avatar;
    }
    if ($crumbImage === '') {
        $crumbBanner = collect($banner ?? [])->first(function ($slide) {
            return filled(optional($slide)->image);
        });
        $crumbImage = optional($crumbBanner)->image ?: asset('frontend/images/banner1.jpg');
    }
    $showCateCrumb = !empty($cate_name ?? '') && ($cate_name !== $title);
@endphp
<div class="bodywrap shop-list-page">
   <section class="bread-crumb">
      <div class="shop-crumb-banner" style="background-image: url('{{ $crumbImage }}');">
         <div class="container">
            <div class="shop-crumb-content">
               <h1>{{ $title }}</h1>
               <ul class="breadcrumb">
                  <li class="home">
                     <a href="{{ route('home') }}"><span>Trang chủ</span></a>
                     <span class="mr_lr">&gt;</span>
                  </li>
                  @if ($showCateCrumb)
                  <li>
                     <a href="{{ route('allListProCate', ['danhmuc' => $cate_slug ?? '']) }}"><span>{{ $cate_name }}</span></a>
                     <span class="mr_lr">&gt;</span>
                  </li>
                  @endif
                  <li><strong><span>{{ $title }}</span></strong></li>
               </ul>
            </div>
         </div>
      </div>
   </section>

   <section class="page shop-list-section">
      <div class="container">
         <div class="wrap_background_aside padding-top-15 margin-bottom-40 pg_page">
            <div class="row shop-list-layout">
               <div class="col-lg-3 col-md-12 shop-sidebar-col">
                  <aside class="shop-sidebar" id="shop-filter-sidebar">
                     <div class="shop-sidebar-widget">
                        <h2 class="widget-title">Danh mục</h2>
                        <ul class="shop-cate-list">
                           <li class="{{ empty($cate_slug ?? '') ? 'active' : '' }}">
                              <a href="{{ route('allProduct') }}">Tất cả sản phẩm</a>
                           </li>
                           @foreach ($categoryhome as $cateItem)
                           <li class="{{ ($cate_slug ?? '') === $cateItem->slug ? 'active' : '' }}">
                              <a href="{{ route('allListProCate', ['danhmuc' => $cateItem->slug]) }}">{{ languageName($cateItem->name) }}</a>
                              @if (($cate_slug ?? '') === $cateItem->slug && $cateItem->typeCate && $cateItem->typeCate->count())
                              <ul>
                                 @foreach ($cateItem->typeCate as $typeItem)
                                 <li class="{{ ($type_slug ?? '') === $typeItem->slug ? 'active' : '' }}">
                                    <a href="{{ route('allListType', ['danhmuc' => $cateItem->slug, 'loaidanhmuc' => $typeItem->slug]) }}">{{ languageName($typeItem->name) }}</a>
                                 </li>
                                 @endforeach
                              </ul>
                              @endif
                           </li>
                           @endforeach
                        </ul>
                     </div>

                     <div class="shop-sidebar-widget">
                        <h2 class="widget-title">Tìm kiếm</h2>
                        <input id="js-dom-filter-keyword" type="search" class="shop-search-input" placeholder="Nhập tên sản phẩm..." autocomplete="off">
                     </div>

                     <div class="shop-sidebar-widget">
                        <h2 class="widget-title">Khoảng giá</h2>
                        <div class="price-filter-row">
                           <input id="js-dom-filter-price-min" type="number" min="0" class="form-control" placeholder="Giá từ">
                           <input id="js-dom-filter-price-max" type="number" min="0" class="form-control" placeholder="Giá đến">
                        </div>
                        <button type="button" id="js-dom-filter-price-apply" class="shop-filter-btn">Áp dụng giá</button>
                     </div>

                     <div class="shop-sidebar-widget">
                        <h2 class="widget-title">Lọc theo tag</h2>
                        <div class="dom-filter-head">
                           <span>Đang hiển thị: <b id="js-dom-filter-count">{{ $list->total() }}</b></span>
                           <a href="#" id="js-dom-filter-clear">Xóa lọc</a>
                        </div>
                        @if (!empty($filter) && count($filter) > 0)
                           @foreach ($filter as $tagCate)
                              @if (!empty($tagCate->tags) && count($tagCate->tags) > 0)
                              <div class="mb-3">
                                 <p class="tag-filter-group-title">{{ $tagCate->name }}</p>
                                 <div class="tag-filter-list">
                                    @foreach ($tagCate->tags as $tag)
                                    @php $tagValue = $tag->slug . '-' . $tagCate->slug; @endphp
                                    <div class="tag-filter-item">
                                       <label for="tag-filter-{{ $tagCate->id }}-{{ $tag->id }}">
                                          <input
                                             type="checkbox"
                                             class="js-tag-filter"
                                             id="tag-filter-{{ $tagCate->id }}-{{ $tag->id }}"
                                             value="{{ $tagValue }}"
                                          >
                                          {{ $tag->name }}
                                       </label>
                                    </div>
                                    @endforeach
                                 </div>
                              </div>
                              @endif
                           @endforeach
                        @else
                           <p class="shop-filter-empty">Chưa có dữ liệu tag để lọc.</p>
                        @endif
                     </div>
                  </aside>
                  <button type="button" class="shop-sidebar-close" id="js-shop-sidebar-close" aria-label="Đóng bộ lọc">&times;</button>
               </div>

               <div class="col-lg-9 col-md-12 shop-list-main">
                  <div class="shop-toolbar">
                     <p class="shop-toolbar-count">Hiển thị <b id="js-dom-filter-count-toolbar">{{ $list->total() }}</b> sản phẩm</p>
                     <div class="shop-toolbar-actions">
                        <button type="button" class="shop-filter-toggle js-shop-filter-toggle" aria-expanded="false" aria-controls="shop-filter-sidebar">
                           <svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path d="M2 4h12v1.5H2V4zm0 3.25h12v1.5H2v-1.5zm0 3.25h12V12H2v-1.5z"/></svg>
                           <span>Bộ lọc</span>
                        </button>
                        <select id="js-dom-sort-select" class="shop-sort-select" aria-label="Sắp xếp sản phẩm">
                           <option value="newest">Mới nhất</option>
                           <option value="oldest">Cũ nhất</option>
                           <option value="price_asc">Giá thấp đến cao</option>
                           <option value="price_desc">Giá cao đến thấp</option>
                        </select>
                        <ul class="grid-view" aria-label="Chế độ hiển thị lưới">
                           <li data-cols="2" title="2 cột">
                              <svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><rect x="1" y="1" width="6" height="14" rx="1"/><rect x="9" y="1" width="6" height="14" rx="1"/></svg>
                           </li>
                           <li data-cols="3" title="3 cột">
                              <svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><rect x="1" y="1" width="4" height="14" rx="1"/><rect x="6" y="1" width="4" height="14" rx="1"/><rect x="11" y="1" width="4" height="14" rx="1"/></svg>
                           </li>
                           <li class="active" data-cols="4" title="4 cột">
                              <svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><rect x="1" y="1" width="3" height="6" rx="1"/><rect x="5.5" y="1" width="3" height="6" rx="1"/><rect x="10" y="1" width="3" height="6" rx="1"/><rect x="1" y="9" width="3" height="6" rx="1"/><rect x="5.5" y="9" width="3" height="6" rx="1"/><rect x="10" y="9" width="3" height="6" rx="1"/></svg>
                           </li>
                        </ul>
                     </div>
                  </div>

                  <div class="all-products">
                     <div
                        class="row row-fix product-list-row"
                        data-cate="{{ $cate_slug ?? '' }}"
                        data-type="{{ $type_slug ?? '' }}"
                        data-typetwo="{{ $type_two_slug ?? '' }}"
                     >
                        @include('layouts.product.filter_grid_items', ['product' => $list])
                     </div>
                  </div>

                  <nav class="shop-pagination" aria-label="Phân trang sản phẩm">
                     {{ $list->links() }}
                  </nav>
               </div>
            </div>

            @if ($hasSeoContent)
            <div class="row">
               <div class="col-12">
                  <div class="shop-list-seo">{!! $content !!}</div>
               </div>
            </div>
            @endif
         </div>
      </div>
   </section>

   <div class="shop-sidebar-overlay" id="js-shop-sidebar-overlay"></div>
   @include('layouts.product.quickview-popup')
</div>
@endsection
