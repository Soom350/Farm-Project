<?php
declare(strict_types=1);

require_once __DIR__ . '/lib_bootstrap.php';
require_once __DIR__ . '/lib_auth.php';
require_once __DIR__ . '/lib_orders.php';

$orderRef = trim((string)($_GET['order'] ?? ''));

auth_require_login('account.php');
$u = auth_user();
$order = ($u && $orderRef !== '') ? order_get_for_user_by_ref((int)$u['id'], $orderRef) : null;

$pageTitle = t('site.status.title') . ' | Timbuktu Farming';
$pageDescription = t('site.status.lead');
require __DIR__ . '/layout_top.php';
?>

<section class="services" aria-labelledby="status-title">
    <header class="services__header" data-reveal style="--reveal-delay: 0ms;">
        <p class="services__eyebrow"><?= h(t('site.status.eyebrow')) ?></p>
        <h1 class="services__title" id="status-title"><?= h(t('site.status.title')) ?></h1>
        <p class="services__lead"><?= h(t('site.status.lead')) ?></p>
    </header>

    <div class="services__grid services__grid--single">
        <article class="service-card">
            <div class="service-card__body">
                <h2 class="service-card__title"><?= h(t('site.status.search')) ?></h2>
                <form method="get" action="order-status.php" class="actions actions--end">
                    <div class="field">
                        <label for="order"><?= h(t('site.common.reference')) ?></label>
                        <input class="form-control form-control--sm" id="order" name="order" type="text" value="<?= h($orderRef) ?>" placeholder="TF-...." required>
                    </div>
                    <button class="btn btn--primary" type="submit"><?= h(t('site.status.show')) ?></button>
                </form>
            </div>
        </article>

        <?php if (!$order && $orderRef !== ''): ?>
            <article class="service-card">
                <div class="service-card__body">
                    <h2 class="service-card__title"><?= h(t('site.order.not_found')) ?></h2>
                    <p class="service-card__text"><?= h(t('site.order.not_found_msg', ['ref' => $orderRef])) ?></p>
                </div>
            </article>
        <?php endif; ?>

        <?php if ($order): ?>
            <article class="service-card">
                <div class="service-card__body">
                    <h2 class="service-card__title"><?= h(t('site.common.status')) ?></h2>
                    <p class="service-card__text">
                        <strong><?= h(t('site.common.reference')) ?>:</strong> <?= h((string)$order['order_ref']) ?><br>
                        <strong><?= h(t('site.common.status')) ?>:</strong> <?= h(order_status_label((string)$order['status'])) ?><br>
                        <strong><?= h(t('site.status.created_at')) ?>:</strong> <?= h((string)$order['created_at']) ?>
                    </p>
                    <p class="service-card__text">
                        <strong><?= h(t('site.status.tracking')) ?>:</strong>
                        <?= h(t('site.status.tracking_unavailable')) ?>
                    </p>
                    <div class="actions">
                        <a class="btn btn--secondary" href="<?= h(url_with_params('order.php', ['order' => (string)$order['order_ref']])) ?>"><?= h(t('site.products.details')) ?></a>
                    </div>
                </div>
            </article>

            <article class="service-card">
                <div class="service-card__body">
                    <h2 class="service-card__title"><?= h(t('site.status.events')) ?></h2>
                    <p class="service-card__text"><?= h(t('site.status.events_text')) ?></p>
                </div>
            </article>

            <article class="service-card">
                <div class="service-card__body">
                    <h2 class="service-card__title"><?= h(t('site.common.support')) ?></h2>
                    <p class="service-card__text"><?= h(t('site.status.support_text')) ?></p>
                </div>
            </article>
        <?php endif; ?>
    </div>
</section>

<?php require __DIR__ . '/layout_bottom.php'; ?>
