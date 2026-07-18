<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/lib_admin.php';

admin_require_access('admin/index.php');
$admin = admin_user();
if (!$admin) {
    redirect(url_with_params(app_url('auth/login.php'), ['next' => 'admin/index.php']));
}

$stats = admin_dashboard_stats();
$recentOrders = admin_orders_search([], 5, 0);

$pageTitle = t('admin.dashboard.title') . ' | Admin';
$adminPageTitle = t('admin.dashboard.title');
require __DIR__ . '/layout_top.php';
?>

<?php if (app_frontend_only()): ?>
    <div class="alert alert--error" role="alert">
        <div class="alert__title"><?= h(t('admin.design.title')) ?></div>
        <div><?= h(t('admin.design.admin_disabled')) ?></div>
    </div>
<?php endif; ?>

<div class="admin-stats">
    <article class="admin-stat-card">
        <p class="admin-stat-card__label"><?= h(t('admin.dashboard.orders')) ?></p>
        <p class="admin-stat-card__value"><?= h((string)$stats['orders_count']) ?></p>
    </article>
    <article class="admin-stat-card">
        <p class="admin-stat-card__label"><?= h(t('admin.dashboard.pending')) ?></p>
        <p class="admin-stat-card__value"><?= h((string)$stats['orders_pending']) ?></p>
    </article>
    <article class="admin-stat-card">
        <p class="admin-stat-card__label"><?= h(t('admin.dashboard.revenue')) ?></p>
        <p class="admin-stat-card__value"><?= h(money((float)$stats['revenue_total'])) ?></p>
    </article>
    <article class="admin-stat-card">
        <p class="admin-stat-card__label"><?= h(t('admin.dashboard.products')) ?></p>
        <p class="admin-stat-card__value"><?= h((string)$stats['products_count']) ?></p>
    </article>
    <article class="admin-stat-card">
        <p class="admin-stat-card__label"><?= h(t('admin.dashboard.blog_posts')) ?></p>
        <p class="admin-stat-card__value"><?= h((string)$stats['blog_posts_count']) ?></p>
    </article>
</div>

<div class="admin-panel">
    <div class="admin-panel__header">
        <h2 class="admin-panel__title"><?= h(t('admin.dashboard.quick_access')) ?></h2>
    </div>
    <div class="admin-actions">
        <a class="btn btn--primary" href="<?= h(admin_url('products.php')) ?>"><?= h(t('admin.dashboard.manage_products')) ?></a>
        <a class="btn btn--secondary" href="<?= h(admin_url('blog.php')) ?>"><?= h(t('admin.dashboard.manage_blog')) ?></a>
        <a class="btn btn--secondary" href="<?= h(admin_url('orders.php')) ?>"><?= h(t('admin.dashboard.manage_orders')) ?></a>
    </div>
</div>

<div class="admin-panel">
    <div class="admin-panel__header">
        <h2 class="admin-panel__title"><?= h(t('admin.dashboard.recent_orders')) ?></h2>
        <a class="btn btn--secondary btn--sm" href="<?= h(admin_url('orders.php')) ?>"><?= h(t('admin.dashboard.view_all')) ?></a>
    </div>

    <?php if (!count($recentOrders)): ?>
        <p class="admin-empty"><?= h(t('admin.dashboard.no_orders')) ?></p>
    <?php else: ?>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th scope="col"><?= h(t('admin.dashboard.reference')) ?></th>
                        <th scope="col"><?= h(t('admin.dashboard.client')) ?></th>
                        <th scope="col"><?= h(t('admin.dashboard.status')) ?></th>
                        <th scope="col"><?= h(t('admin.dashboard.total')) ?></th>
                        <th scope="col"><?= h(t('admin.dashboard.date')) ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentOrders as $order): ?>
                        <tr>
                            <td><a href="<?= h(admin_url('order.php?order=' . rawurlencode((string)$order['order_ref']))) ?>"><?= h((string)$order['order_ref']) ?></a></td>
                            <td><?= h((string)($order['customer_name'] ?? '')) ?></td>
                            <td><span class="admin-badge"><?= h((string)(admin_order_statuses()[$order['status']] ?? $order['status'])) ?></span></td>
                            <td><?= h(money((float)$order['total'], (string)$order['currency'])) ?></td>
                            <td><?= h((string)$order['created_at']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/layout_bottom.php'; ?>
