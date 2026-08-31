<?php
declare(strict_types=1);

require_once __DIR__ . '/lib_auth.php';
require_once __DIR__ . '/lib_orders.php';
require_once __DIR__ . '/lib_account.php';

if (!app_frontend_only()) {
    auth_require_login('account-orders.php');
}
$u = auth_user();
if (!$u) {
    if (!app_frontend_only()) {
        redirect(url_with_params('auth/login.php', ['next' => 'account-orders.php']));
    }
    $u = ['id' => 1, 'email' => 'demo@timbuktu-farming.test', 'full_name' => 'Utilisateur Démo'];
}

$info = flash_get('info');

$status = trim((string)($_GET['status'] ?? ''));
$q = trim((string)($_GET['q'] ?? ''));
$page = (int)($_GET['page'] ?? 1);
$perPage = 20;
$page = max(1, $page);
$offset = ($page - 1) * $perPage;

$filters = ['status' => $status, 'q' => $q];
$total = account_orders_count((int)$u['id'], $filters);
$orders = account_orders_search((int)$u['id'], $filters, $perPage, $offset);

if (app_frontend_only() && !$orders) {
    $orders = [];
    $total = 0;
}

$statuses = [
    '' => t('admin.status.all'),
    'processing' => t('admin.status.processing'),
    'pending_payment' => t('admin.status.pending_payment'),
    'paid' => t('admin.status.paid'),
    'shipped' => t('admin.status.shipped'),
    'delivered' => t('admin.status.delivered'),
    'cancelled' => t('admin.status.cancelled'),
];

$pageCount = $total > 0 ? (int)ceil($total / $perPage) : 1;

$pageTitle = t('site.account.orders') . ' | Timbuktu Farming';
$pageDescription = t('site.orders.lead');
require __DIR__ . '/layout_top.php';
?>

<section class="services" aria-labelledby="account-orders-title">
    <header class="services__header" data-reveal style="--reveal-delay: 0ms;">
        <p class="services__eyebrow"><?= h(t('site.auth.eyebrow')) ?></p>
        <h1 class="services__title" id="account-orders-title"><?= h(t('site.account.orders')) ?></h1>
        <p class="services__lead"><?= h(t('site.orders.lead')) ?></p>
    </header>

    <div class="actions mt-2">
        <a class="btn btn--secondary" href="account.php"><?= h(t('site.account.overview')) ?></a>
        <a class="btn btn--secondary" href="account-profile.php"><?= h(t('site.account.profile')) ?></a>
        <a class="btn btn--secondary" href="account-addresses.php"><?= h(t('site.account.addresses')) ?></a>
        <a class="btn btn--primary" href="account-orders.php"><?= h(t('site.account.orders')) ?></a>
    </div>

    <div class="services__grid services__grid--single mt-3">
        <article class="service-card">
            <div class="service-card__body">
                <?php if ($info): ?>
                    <div class="alert">
                        <div class="alert__title"><?= h(t('site.common.info')) ?></div>
                        <div><?= h($info) ?></div>
                    </div>
                <?php endif; ?>

                <h2 class="service-card__title"><?= h(t('site.orders.filter')) ?></h2>
                <form method="get" action="account-orders.php" class="actions actions--end mt-2">
                    <div class="field">
                        <label for="status"><?= h(t('site.common.status')) ?></label>
                        <select class="form-control form-control--sm" id="status" name="status">
                            <?php foreach ($statuses as $key => $label): ?>
                                <option value="<?= h((string)$key) ?>" <?= $status === (string)$key ? 'selected' : '' ?>><?= h((string)$label) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="field">
                        <label for="q"><?= h(t('site.orders.search')) ?></label>
                        <input class="form-control form-control--sm" id="q" name="q" value="<?= h($q) ?>" placeholder="<?= h(t('site.orders.search_placeholder')) ?>" />
                    </div>

                    <div class="actions mt-2">
                        <button class="btn btn--primary" type="submit"><?= h(t('site.products.apply')) ?></button>
                        <a class="btn btn--secondary" href="account-orders.php"><?= h(t('site.products.reset')) ?></a>
                    </div>
                </form>

                <h2 class="service-card__title mt-3"><?= h(t('site.orders.list')) ?></h2>
                <?php if (app_frontend_only()): ?>
                    <div class="alert alert--error" role="alert">
                        <div class="alert__title"><?= h(t('site.common.design_mode')) ?></div>
                        <div><?= h(t('site.orders.design_msg')) ?></div>
                    </div>
                <?php endif; ?>

                <?php if (!count($orders)): ?>
                    <p class="service-card__text"><?= h(t('site.account.no_orders')) ?></p>
                <?php else: ?>
                    <div class="stack stack--sm">
                        <?php foreach ($orders as $o): ?>
                            <article class="service-card">
                                <div class="service-card__body">
                                    <h3 class="service-card__title"><?= h((string)$o['order_ref']) ?></h3>
                                    <p class="service-card__text">
                                        <strong><?= h(t('site.common.status')) ?>:</strong> <?= h(order_status_label((string)$o['status'])) ?><br>
                                        <strong><?= h(t('site.common.total')) ?>:</strong> <?= h(money((float)$o['total'], (string)$o['currency'])) ?><br>
                                        <strong><?= h(t('site.common.date')) ?>:</strong> <?= h((string)$o['created_at']) ?>
                                    </p>
                                    <div class="actions">
                                        <a class="btn btn--secondary" href="<?= h(url_with_params('order.php', ['order' => (string)$o['order_ref']])) ?>"><?= h(t('site.products.details')) ?></a>
                                    </div>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>

                    <?php if ($pageCount > 1): ?>
                        <div class="actions mt-3">
                            <?php if ($page > 1): ?>
                                <a class="btn btn--secondary" href="<?= h(url_with_params('account-orders.php', ['status' => $status, 'q' => $q, 'page' => $page - 1])) ?>"><?= h(t('site.common.previous')) ?></a>
                            <?php endif; ?>
                            <div class="service-card__text"><?= h(t('site.common.page_of', ['page' => (string)$page, 'total' => (string)$pageCount])) ?></div>
                            <?php if ($page < $pageCount): ?>
                                <a class="btn btn--secondary" href="<?= h(url_with_params('account-orders.php', ['status' => $status, 'q' => $q, 'page' => $page + 1])) ?>"><?= h(t('site.common.next')) ?></a>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </article>
    </div>
</section>

<?php require __DIR__ . '/layout_bottom.php'; ?>
