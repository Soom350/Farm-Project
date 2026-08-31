@php
    $p = $product;
    $id = $p->product_id;
    $name = $p->name;
    $price = (float) $p->price;
    $unit = (string) $p->unit;
    $stock = (int) $p->stock_qty;
    $avail = $p->availability;
    $image = asset_or_placeholder($p->image);
@endphp
<div class="product" data-product-id="{{ $id }}" data-sku="{{ $p->sku }}" data-name="{{ $name }}" data-price="{{ $price }}" data-unit="{{ $unit }}" data-stock="{{ $stock }}" data-availability="{{ $avail }}" data-image="{{ $image }}">
    <button class="quick-view" type="button" data-quick-view aria-label="{{ __('site.products.quick_view') }} {{ $name }}">
        <i class="fas fa-eye" aria-hidden="true"></i><span>{{ __('site.products.quick_view') }}</span>
    </button>
    <a href="{{ route('product', $p->sku) }}">
        <img src="{{ $image }}" alt="{{ $name }}" loading="lazy" width="1200" height="800">
    </a>
    <h3 class="product-name">{{ $name }}</h3>
    <p class="product-meta"><span class="product-price">{{ money($price, $p->currency) }}</span>@if($unit)<span class="product-unit">/{{ $unit }}</span>@endif</p>
    <p class="product-stock"><span class="available-quantity">{{ $avail === 'in_stock' ? $stock : '—' }}</span> {{ $unit }} <span class="available-status">{{ availability_label($avail) }}</span></p>
    <div class="product-actions">
        <div class="qty" role="group" aria-label="{{ __('site.cart.qty') }}">
            <button type="button" class="qty-btn" data-qty-minus aria-label="{{ __('site.cart.qty_minus') }}">-</button>
            <input class="qty-input" type="number" min="1" value="1" inputmode="numeric" aria-label="{{ __('site.cart.qty') }}">
            <button type="button" class="qty-btn" data-qty-plus aria-label="{{ __('site.cart.qty_plus') }}">+</button>
        </div>
        <button type="button" class="btn btn--primary product-add" data-add-to-cart>{{ __('site.products.add_to_cart') }}</button>
    </div>
</div>
