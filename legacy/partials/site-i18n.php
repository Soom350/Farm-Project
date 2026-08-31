<?php
declare(strict_types=1);

// Traductions exposées au JavaScript (script.js) pour les textes générés côté client.
?>
<script>
window.SITE_I18N = <?= json_encode([
    'cart_empty' => t('site.cart.empty'),
    'cart_added' => t('site.cart.added'),
    'cart_removed' => t('site.cart.removed'),
    'unavailable' => t('site.cart.unavailable'),
    'only_x_left' => t('site.cart.only_x_left'),
    'qty' => t('site.cart.qty'),
    'qty_for' => t('site.cart.qty_for'),
    'qty_minus' => t('site.cart.qty_minus'),
    'qty_plus' => t('site.cart.qty_plus'),
    'remove' => t('site.cart.remove'),
    'default_desc' => t('site.modal.default_desc'),
    'in_stock_qty' => t('site.stock.in_stock_qty'),
    'avail_in_stock' => t('catalog.avail.in_stock'),
    'avail_out_of_stock' => t('catalog.avail.out_of_stock'),
    'avail_backorder' => t('catalog.avail.backorder'),
    'avail_preorder' => t('catalog.avail.preorder'),
    'avail_discontinued' => t('catalog.avail.discontinued'),
], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS) ?>;
</script>
