<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/lib_admin.php';

admin_require_access('admin/orders.php');
if (!admin_user()) {
    redirect(url_with_params(app_url('auth/login.php'), ['next' => 'admin/orders.php']));
}

$orderRef = trim((string)($_GET['order'] ?? ''));
$order = $orderRef !== '' ? admin_order_get_by_ref($orderRef) : null;
$errors = [];
$info = flash_get('info');

if (!$order) {
    http_response_code(404);
    $pageTitle = t('admin.order.not_found') . ' | Admin';
    $adminPageTitle = t('admin.order.not_found');
    require __DIR__ . '/layout_top.php';
    ?>
    <div class="admin-panel">
        <p class="admin-empty"><?= h(t('admin.order.not_found_msg', ['ref' => $orderRef])) ?></p>
        <a class="btn btn--secondary" href="<?= h(admin_url('orders.php')) ?>"><?= h(t('admin.order.back_orders')) ?></a>
    </div>
    <?php
    require __DIR__ . '/layout_bottom.php';
    exit;
}

if (is_post() && ($_POST['action'] ?? '') === 'update_status') {
    require_csrf();
    $newStatus = trim((string)($_POST['status'] ?? ''));
    $result = admin_order_update_status((int)$order['id'], $newStatus);
    if ($result['ok'] ?? false) {
        flash_set('info', t('admin.order.status_updated'));
        redirect(admin_url('order.php?order=' . rawurlencode($orderRef)));
    }
    $errors = (array)($result['errors'] ?? [t('admin.order.update_failed')]);
}

$order = admin_order_get_by_ref($orderRef) ?? $order;
$items = order_items((int)$order['id']);
$statuses = admin_order_statuses();

$pageTitle = 'Commande ' . $orderRef . ' | Admin';
$adminPageTitle = 'Commande ' . $orderRef;
require __DIR__ . '/layout_top.php';
?>

<div class="admin-actions">
    <a class="btn btn--secondary btn--sm" href="<?= h(admin_url('orders.php')) ?>"><?= h(t('admin.order.back_orders')) ?></a>
</div>

<?php if ($info): ?>
    <div class="alert">
        <div class="alert__title"><?= h(t('admin.common.info')) ?></div>
        <div><?= h($info) ?></div>
    </div>
<?php endif; ?>

<?php if ($errors): ?>
    <div class="alert alert--error" role="alert">
        <div class="alert__title"><?= h(t('admin.common.error')) ?></div>
        <ul class="alert__list">
            <?php foreach ($errors as $msg): ?>
                <li><?= h((string)$msg) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<div class="admin-grid">
    <article class="admin-panel">
        <div class="admin-panel__header">
            <h2 class="admin-panel__title"><?= h(t('admin.order.client')) ?></h2>
            <span class="admin-badge"><?= h((string)(admin_order_statuses()[$order['status']] ?? $order['status'])) ?></span>
        </div>
        <dl class="admin-dl">
            <div><dt><?= h(t('admin.dashboard.reference')) ?></dt><dd><?= h((string)$order['order_ref']) ?></dd></div>
            <div><dt><?= h(t('admin.order.user')) ?></dt><dd>#<?= h((string)($order['customer_user_id'] ?? '')) ?> — <?= h((string)($order['customer_name'] ?? '')) ?></dd></div>
            <div><dt><?= h(t('admin.order.email')) ?></dt><dd><?= h((string)($order['customer_email'] ?? '')) ?></dd></div>
            <div><dt><?= h(t('admin.order.phone')) ?></dt><dd><?= h((string)($order['customer_phone'] ?? '')) ?></dd></div>
            <?php if (!empty($order['customer_company'])): ?>
                <div><dt><?= h(t('admin.order.company')) ?></dt><dd><?= h((string)$order['customer_company']) ?></dd></div>
            <?php endif; ?>
            <div><dt><?= h(t('admin.order.created')) ?></dt><dd><?= h((string)$order['created_at']) ?></dd></div>
        </dl>
    </article>

    <article class="admin-panel">
        <div class="admin-panel__header">
            <h2 class="admin-panel__title"><?= h(t('admin.order.shipping')) ?></h2>
        </div>
        <dl class="admin-dl">
            <div><dt><?= h(t('admin.order.country')) ?></dt><dd><?= h(admin_country_label((string)($order['shipping_country'] ?? ''))) ?> (<?= h((string)($order['shipping_country'] ?? '')) ?>)</dd></div>
            <div><dt><?= h(t('admin.order.address')) ?></dt><dd><?= h((string)$order['shipping_line1']) ?></dd></div>
            <?php if (!empty($order['shipping_line2'])): ?>
                <div><dt><?= h(t('admin.order.address_extra')) ?></dt><dd><?= h((string)$order['shipping_line2']) ?></dd></div>
            <?php endif; ?>
            <div><dt><?= h(t('admin.order.city')) ?></dt><dd><?= h((string)$order['shipping_city']) ?><?= !empty($order['shipping_region']) ? ', ' . h((string)$order['shipping_region']) : '' ?></dd></div>
            <div><dt><?= h(t('admin.order.postal_code')) ?></dt><dd><?= h((string)$order['shipping_postal_code']) ?></dd></div>
            <div><dt><?= h(t('admin.order.delivery_mode')) ?></dt><dd><?= h((string)$order['delivery_method']) ?> (<?= h(t('admin.order.delivery_days', ['days' => (string)$order['delivery_estimate_days']])) ?>)</dd></div>
        </dl>
    </article>

    <article class="admin-panel">
        <div class="admin-panel__header">
            <h2 class="admin-panel__title"><?= h(t('admin.order.payment')) ?></h2>
        </div>
        <dl class="admin-dl">
            <div><dt><?= h(t('admin.order.subtotal')) ?></dt><dd><?= h(money((float)$order['subtotal'], (string)$order['currency'])) ?></dd></div>
            <div><dt><?= h(t('admin.order.shipping_cost')) ?></dt><dd><?= h(money((float)$order['shipping'], (string)$order['currency'])) ?></dd></div>
            <div><dt><?= h(t('admin.order.taxes')) ?></dt><dd><?= h(money((float)$order['taxes'], (string)$order['currency'])) ?> (<?= h((string)round((float)$order['tax_rate'] * 100, 1)) ?>%)</dd></div>
            <div><dt><?= h(t('admin.dashboard.total')) ?></dt><dd><strong><?= h(money((float)$order['total'], (string)$order['currency'])) ?></strong></dd></div>
            <div><dt><?= h(t('admin.order.method')) ?></dt><dd><?= h((string)$order['payment_method']) ?><?= !empty($order['payment_card_last4']) ? ' •••• ' . h((string)$order['payment_card_last4']) : '' ?></dd></div>
        </dl>
    </article>

    <article class="admin-panel">
        <div class="admin-panel__header">
            <h2 class="admin-panel__title"><?= h(t('admin.order.update_status')) ?></h2>
        </div>
        <form method="post" action="<?= h(admin_url('order.php?order=' . rawurlencode($orderRef))) ?>" class="admin-filters">
            <input type="hidden" name="_csrf" value="<?= h(csrf_token()) ?>">
            <input type="hidden" name="action" value="update_status">
            <div class="field">
                <label for="status"><?= h(t('admin.dashboard.status')) ?></label>
                <select class="form-control form-control--sm" id="status" name="status" required>
                    <?php foreach ($statuses as $key => $label): ?>
                        <?php if ($key === '') continue; ?>
                        <option value="<?= h((string)$key) ?>" <?= (string)$order['status'] === (string)$key ? 'selected' : '' ?>><?= h((string)$label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button class="btn btn--primary btn--sm" type="submit"><?= h(t('admin.common.save')) ?></button>
        </form>
    </article>
</div>

<div class="admin-panel">
    <div class="admin-panel__header">
        <h2 class="admin-panel__title"><?= h(t('admin.order.products')) ?></h2>
    </div>

    <?php if (!count($items)): ?>
        <p class="admin-empty"><?= h(t('admin.order.no_items')) ?></p>
    <?php else: ?>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th scope="col"><?= h(t('admin.products.sku')) ?></th>
                        <th scope="col"><?= h(t('admin.products.product')) ?></th>
                        <th scope="col"><?= h(t('admin.order.unit_price')) ?></th>
                        <th scope="col"><?= h(t('admin.order.quantity')) ?></th>
                        <th scope="col"><?= h(t('admin.order.line_total')) ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $item): ?>
                        <tr>
                            <td><?= h((string)$item['sku']) ?></td>
                            <td><?= h((string)$item['name']) ?></td>
                            <td><?= h(money((float)$item['unit_price'], (string)$order['currency'])) ?></td>
                            <td><?= h((string)$item['qty']) ?></td>
                            <td><?= h(money((float)$item['line_total'], (string)$order['currency'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/partials/order-documents-panel.php'; ?>

<?php require __DIR__ . '/layout_bottom.php'; ?>
