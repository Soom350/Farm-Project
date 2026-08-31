<?php
declare(strict_types=1);

require_once __DIR__ . '/lib_bootstrap.php';
require_once __DIR__ . '/lib_auth.php';
require_once __DIR__ . '/lib_orders.php';

$orderRef = trim((string)($_GET['order'] ?? ''));

auth_require_login('account.php');
$u = auth_user();
$order = ($u && $orderRef !== '') ? order_get_for_user_by_ref((int)$u['id'], $orderRef) : null;

if (!$order) {
    http_response_code(404);
    $pageTitle = t('site.order.not_found') . ' | Timbuktu Farming';
    require __DIR__ . '/layout_top.php';
    ?>
    <section class="services">
        <article class="service-card">
            <div class="service-card__body">
                <h1 class="service-card__title"><?= h(t('site.order.not_found')) ?></h1>
                <p class="service-card__text"><?= h(t('site.confirm.not_found_msg', ['ref' => $orderRef])) ?></p>
                <a class="btn btn--primary" href="products.php"><?= h(t('site.confirm.back_catalog')) ?></a>
            </div>
        </article>
    </section>
    <?php
    require __DIR__ . '/layout_bottom.php';
    exit;
}

$pageTitle = t('site.confirm.eyebrow') . ' | ' . $orderRef;
$pageDescription = t('site.confirm.summary');
require __DIR__ . '/layout_top.php';
?>

<section class="services" aria-labelledby="confirm-title">
    <header class="services__header" data-reveal style="--reveal-delay: 0ms;">
        <p class="services__eyebrow"><?= h(t('site.confirm.eyebrow')) ?></p>
        <h1 class="services__title" id="confirm-title"><?= h(t('site.confirm.title')) ?></h1>
        <p class="services__lead"><?= h(t('site.common.reference')) ?>: <strong><?= h((string)$order['order_ref']) ?></strong> — <?= h(t('site.common.status')) ?>: <strong><?= h(order_status_label((string)$order['status'])) ?></strong></p>
    </header>

    <div class="services__grid services__grid--single">
        <article class="service-card">
            <div class="service-card__body">
                <h2 class="service-card__title"><?= h(t('site.confirm.summary')) ?></h2>
                <p class="service-card__text">
                    <strong><?= h(t('site.checkout.subtotal')) ?>:</strong> <?= h(money((float)$order['subtotal'], (string)$order['currency'])) ?><br>
                    <strong><?= h(t('site.confirm.delivery')) ?>:</strong> <?= h(money((float)$order['shipping'], (string)$order['currency'])) ?><br>
                    <strong><?= h(t('site.confirm.taxes')) ?>:</strong> <?= h(money((float)$order['taxes'], (string)$order['currency'])) ?><br>
                    <strong><?= h(t('site.common.total')) ?>:</strong> <?= h(money((float)$order['total'], (string)$order['currency'])) ?>
                </p>

                <?php $items = order_items((int)$order['id']); ?>
                <div class="stack stack--sm">
                    <?php foreach ($items as $it): ?>
                        <div class="footer-muted">
                            <?= h((string)$it['name']) ?> — <?= h(t('site.products.sku')) ?> <?= h((string)$it['sku']) ?> — <?= h(t('site.confirm.qty')) ?> <?= h((string)$it['qty']) ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </article>

        <article class="service-card">
            <div class="service-card__body">
                <h2 class="service-card__title"><?= h(t('site.confirm.notifications')) ?></h2>
                <p class="service-card__text">
                    <strong><?= h(t('site.confirm.email_sent')) ?></strong><br>
                    <strong><?= h(t('site.confirm.invoice')) ?>:</strong> <?= !empty($order['legal']['want_invoice']) ? h(t('site.confirm.invoice_requested')) : h(t('site.confirm.invoice_not_requested')) ?>.<br>
                    <strong><?= h(t('site.common.support')) ?>:</strong> info@timbuktufarming.com
                </p>
            </div>
        </article>

        <article class="service-card">
            <div class="service-card__body">
                <h2 class="service-card__title"><?= h(t('site.confirm.tracking')) ?></h2>
                <p class="service-card__text">
                    <strong><?= h(t('site.confirm.delivery')) ?>:</strong> <?= h((string)($order['delivery_method'] ?? '')) ?> — <?= h(t('site.confirm.est_days', ['days' => (string)($order['delivery_estimate_days'] ?? '')])) ?>.<br>
                    <strong><?= h(t('site.confirm.tracking')) ?>:</strong> <?= h(t('site.confirm.tracking_after')) ?>.
                </p>
                <div class="actions">
                    <a class="btn btn--primary" href="<?= h(url_with_params('order.php', ['order' => (string)$order['order_ref']])) ?>"><?= h(t('site.confirm.view_details')) ?></a>
                    <a class="btn btn--secondary" href="products.php"><?= h(t('site.confirm.continue')) ?></a>
                </div>
            </div>
        </article>
    </div>
</section>

<?php require __DIR__ . '/layout_bottom.php'; ?>
