@php
    $siteI18n = [
        'cart_empty' => __('site.cart.empty'),
        'cart_added' => __('site.cart.added'),
        'cart_removed' => __('site.cart.removed'),
        'unavailable' => __('site.cart.unavailable'),
        'only_x_left' => __('site.cart.only_x_left'),
        'qty' => __('site.cart.qty'),
        'qty_for' => __('site.cart.qty_for'),
        'qty_minus' => __('site.cart.qty_minus'),
        'qty_plus' => __('site.cart.qty_plus'),
        'remove' => __('site.cart.remove'),
        'default_desc' => __('site.modal.default_desc'),
        'in_stock_qty' => __('site.stock.in_stock_qty'),
        'avail_in_stock' => __('catalog.avail.in_stock'),
        'avail_out_of_stock' => __('catalog.avail.out_of_stock'),
        'avail_backorder' => __('catalog.avail.backorder'),
        'avail_preorder' => __('catalog.avail.preorder'),
        'avail_discontinued' => __('catalog.avail.discontinued'),
    ];
@endphp
<script>
window.SITE_I18N = {!! json_encode($siteI18n, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) !!};
window.CART_SYNC_URL = @json(url('/cart/sync'));
window.CART_STATE_URL = @json(url('/cart/state'));
window.CHECKOUT_URL = @json(route('checkout'));
window.CART_STATE = @json(app(\App\Services\CartService::class)->clientState());
</script>
