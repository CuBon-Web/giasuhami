@php
    $img = json_decode($pro->images, true) ?? [];
    $thumb = $img[0] ?? '';
    $hover = $img[1] ?? $thumb;
    $productName = languageName($pro->name);
    $productUrl = route('detailProduct', [
        'cate' => $pro->cate_slug,
        'type' => $pro->type_slug ? $pro->type_slug : 'loai',
        'id' => $pro->slug,
    ]);
    $lazySrc = asset('frontend/images/lazy.png');
    $originalPrice = (float) $pro->price;
    $salePrice = (float) $pro->discount;
    $variantMinPrice = isset($pro->variant_min_price) ? (float) $pro->variant_min_price : null;
    $variantMaxPrice = isset($pro->variant_max_price) ? (float) $pro->variant_max_price : null;
    if (!is_null($variantMinPrice) && $variantMinPrice > 0) {
        $salePrice = $variantMinPrice;
    }
    $displayPrice = $salePrice > 0 ? $salePrice : $originalPrice;
    $discountPercent = 0;
    if ($originalPrice > 0 && $salePrice > 0 && $salePrice < $originalPrice) {
        $discountPercent = 100 - ceil(($salePrice / $originalPrice) * 100);
    }
    $hasVariant = (int) $pro->status_variant === 1;
@endphp
<form action="/cart/add" method="post" class="variants product-action form-nut-grid"
    data-id="product-actions-{{ $pro->id }}" enctype="multipart/form-data">
    <input type="hidden" name="id" value="{{ $pro->id }}" />
    <div class="product-thumbnail">
        <a class="image_thumb scale_hover" href="{{ $productUrl }}" title="{{ $productName }}">
            <img width="234" height="234" class="lazyload image1" src="{{ $lazySrc }}"
                data-src="{{ $thumb ? url($thumb) : $lazySrc }}" alt="{{ $productName }}">
            @if ($hover)
            <img width="234" height="234" class="lazyload image2" src="{{ $lazySrc }}"
                data-src="{{ url($hover) }}" alt="{{ $productName }}" />
            @endif
        </a>
        <a href="javascript:void(0)" class="setWishlist btn-wishlist btn-views" data-wish="{{ $pro->slug }}"
            tabindex="0" title="Thêm vào yêu thích">
            <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd" clip-rule="evenodd"
                    d="M12 6.00019C10.2006 3.90317 7.19377 3.2551 4.93923 5.17534C2.68468 7.09558 2.36727 10.3061 4.13778 12.5772C5.60984 14.4654 10.0648 18.4479 11.5249 19.7369C11.6882 19.8811 11.7699 19.9532 11.8652 19.9815C11.9483 20.0062 12.0393 20.0062 12.1225 19.9815C12.2178 19.9532 12.2994 19.8811 12.4628 19.7369C13.9229 18.4479 18.3778 14.4654 19.8499 12.5772C21.6204 10.3061 21.3417 7.07538 19.0484 5.17534C16.7551 3.2753 13.7994 3.90317 12 6.00019Z"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
        </a>
        @if ($discountPercent > 0)
        <div class="sale-off">-{{ $discountPercent }}%</div>
        @endif
        <div class="sticker"></div>
    </div>
    <div class="product-info">
        <h3 class="product-name"><a class="line-clamp line-clamp-1" href="{{ $productUrl }}"
                title="{{ $productName }}">{{ $productName }}</a></h3>
        <div class="price-box">
            @if (!is_null($variantMinPrice) && !is_null($variantMaxPrice) && $variantMinPrice > 0 && $variantMaxPrice > 0 && $variantMinPrice != $variantMaxPrice)
                <span class="price">{{ number_format($variantMinPrice) }}₫ - {{ number_format($variantMaxPrice) }}₫</span>
                @if ($originalPrice > 0)
                <span class="compare-price">{{ number_format($originalPrice) }}₫</span>
                @endif
            @elseif ($displayPrice > 0)
                <span class="price">{{ number_format($displayPrice) }}₫</span>
                @if ($originalPrice > 0 && $displayPrice < $originalPrice)
                <span class="compare-price">{{ number_format($originalPrice) }}₫</span>
                @endif
            @else
                <span class="price">Liên hệ</span>
            @endif
        </div>
        <div class="group-button">
            @if ($hasVariant)
            <button class="btn-cart btn-views" title="Xem chi tiết" type="button"
                onclick="window.location.href='{{ $productUrl }}'">
                <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path fill="none"
                        d="M3.86376 16.4552C3.00581 13.0234 2.57684 11.3075 3.47767 10.1538C4.3785 9 6.14721 9 9.68462 9H14.3153C17.8527 9 19.6214 9 20.5222 10.1538C21.4231 11.3075 20.9941 13.0234 20.1362 16.4552C19.5905 18.6379 19.3176 19.7292 18.5039 20.3646C17.6901 21 16.5652 21 14.3153 21H9.68462C7.43476 21 6.30983 21 5.49605 20.3646C4.68227 19.7292 4.40943 18.6379 3.86376 16.4552Z"
                        stroke-width="1.5"></path>
                    <path fill="none"
                        d="M19.5 9.5L18.7896 6.89465C18.5157 5.89005 18.3787 5.38775 18.0978 5.00946C17.818 4.63273 17.4378 4.34234 17.0008 4.17152C16.5619 4 16.0413 4 15 4M4.5 9.5L5.2104 6.89465C5.48432 5.89005 5.62128 5.38775 5.90221 5.00946C6.18199 4.63273 6.56216 4.34234 6.99922 4.17152C7.43808 4 7.95872 4 9 4"
                        stroke-width="1.5"></path>
                    <path
                        d="M9 4C9 3.44772 9.44772 3 10 3H14C14.5523 3 15 3.44772 15 4C15 4.55228 14.5523 5 14 5H10C9.44772 5 9 4.55228 9 4Z"
                        stroke-width="1.5"></path>
                    <path d="M8 13V17" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    <path d="M16 13V17" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    <path d="M12 13V17" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
            </button>
            @else
            <button class="btn-cart btn-views add_to_cart" title="Thêm vào giỏ" type="button"
                data-product-id="{{ $pro->id }}" data-price="{{ $displayPrice }}">
                <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path fill="none"
                        d="M3.86376 16.4552C3.00581 13.0234 2.57684 11.3075 3.47767 10.1538C4.3785 9 6.14721 9 9.68462 9H14.3153C17.8527 9 19.6214 9 20.5222 10.1538C21.4231 11.3075 20.9941 13.0234 20.1362 16.4552C19.5905 18.6379 19.3176 19.7292 18.5039 20.3646C17.6901 21 16.5652 21 14.3153 21H9.68462C7.43476 21 6.30983 21 5.49605 20.3646C4.68227 19.7292 4.40943 18.6379 3.86376 16.4552Z"
                        stroke-width="1.5"></path>
                    <path fill="none"
                        d="M19.5 9.5L18.7896 6.89465C18.5157 5.89005 18.3787 5.38775 18.0978 5.00946C17.818 4.63273 17.4378 4.34234 17.0008 4.17152C16.5619 4 16.0413 4 15 4M4.5 9.5L5.2104 6.89465C5.48432 5.89005 5.62128 5.38775 5.90221 5.00946C6.18199 4.63273 6.56216 4.34234 6.99922 4.17152C7.43808 4 7.95872 4 9 4"
                        stroke-width="1.5"></path>
                    <path
                        d="M9 4C9 3.44772 9.44772 3 10 3H14C14.5523 3 15 3.44772 15 4C15 4.55228 14.5523 5 14 5H10C9.44772 5 9 4.55228 9 4Z"
                        stroke-width="1.5"></path>
                    <path d="M8 13V17" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    <path d="M16 13V17" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    <path d="M12 13V17" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
            </button>
            @endif
            <a title="Xem nhanh" href="javascript:void(0)" data-handle="{{ $pro->slug }}"
                data-product-id="{{ $pro->id }}" data-quickview-url="{{ route('quickview', ['id' => $pro->id]) }}"
                class="btn-views quick-view">Xem nhanh</a>
        </div>
    </div>
</form>
