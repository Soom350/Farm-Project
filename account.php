<?php
declare(strict_types=1);

require_once __DIR__ . '/lib_auth.php';
require_once __DIR__ . '/lib_orders.php';
require_once __DIR__ . '/lib_account.php';

auth_require_login_strict('account.php');
$u = auth_user();
if (!$u) {
    redirect(url_with_params('auth/login.php', ['next' => 'account.php']));
}

if (is_post() && ($_POST['action'] ?? '') === 'resend_verification') {
    require_csrf();
    if (app_frontend_only()) {
        flash_set('info', t('site.account.design_resend'));
    } else {
        require_once __DIR__ . '/lib_mail.php';
        auth_send_verification_email((int)$u['id']);
        $mode = (string)($_SESSION['_last_mail_mode'] ?? 'log');
        if ($mode === 'smtp' && !empty($_SESSION['_last_mail_ok'])) {
            flash_set('info', t('site.account.mail_sent'));
        } elseif ($mode === 'smtp') {
            flash_set('info', t('site.account.mail_smtp_failed', ['error' => (string)($_SESSION['_last_mail_error'] ?? t('site.common.unknown_error'))]));
        } else {
            flash_set('info', t('site.account.mail_log_mode'));
        }
    }
    redirect('account.php');
}

$info = flash_get('info');
$stats = account_dashboard_stats((int)$u['id']);
$orders = orders_list_for_user((int)$u['id'], 5);

$pageTitle = t('site.account.title') . ' | Timbuktu Farming';
$pageDescription = t('site.account.lead');
require __DIR__ . '/layout_top.php';
?>

<section class="services" aria-labelledby="account-title">
    <header class="services__header" data-reveal style="--reveal-delay: 0ms;">
        <p class="services__eyebrow"><?= h(t('site.auth.eyebrow')) ?></p>
        <h1 class="services__title" id="account-title"><?= h(t('site.account.title')) ?></h1>
        <p class="services__lead"><?= h(t('site.account.lead')) ?></p>
    </header>

    <div class="actions mt-2">
        <a class="btn btn--primary" href="account.php"><?= h(t('site.account.overview')) ?></a>
        <a class="btn btn--secondary" href="account-profile.php"><?= h(t('site.account.profile')) ?></a>
        <a class="btn btn--secondary" href="account-addresses.php"><?= h(t('site.account.addresses')) ?></a>
        <a class="btn btn--secondary" href="account-orders.php"><?= h(t('site.account.orders')) ?></a>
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

                <h2 class="service-card__title"><?= h(t('site.account.summary')) ?></h2>
                <?php if (app_frontend_only()): ?>
                    <div class="alert alert--error" role="alert">
                        <div class="alert__title"><?= h(t('site.common.design_mode')) ?></div>
                        <div><?= h(t('site.account.design_msg')) ?></div>
                    </div>
                <?php endif; ?>

                <p class="service-card__text">
                    <strong><?= h(t('site.account.orders')) ?>:</strong> <?= h((string)($stats['orders_count'] ?? 0)) ?><br>
                    <strong><?= h(t('site.account.total_spent')) ?>:</strong> <?= h(money((float)($stats['total_spent'] ?? 0.0))) ?>
                </p>

                <?php if (is_array($stats['last_order'] ?? null)): ?>
                    <?php $lo = $stats['last_order']; ?>
                    <div class="alert">
                        <div class="alert__title"><?= h(t('site.account.last_order')) ?></div>
                        <div>
                            <?= h((string)$lo['order_ref']) ?> — <strong><?= h(order_status_label((string)$lo['status'])) ?></strong>
                            — <?= h(money((float)$lo['total'], (string)$lo['currency'])) ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </article>

        <article class="service-card">
            <div class="service-card__body">
                <h2 class="service-card__title"><?= h(t('site.account.profile')) ?></h2>
                <p class="service-card__text">
                    <strong><?= h(t('site.auth.email')) ?>:</strong> <?= h((string)$u['email']) ?><br>
                    <strong><?= h(t('site.account.name')) ?>:</strong> <?= h((string)$u['full_name']) ?><br>
                    <strong><?= h(t('site.auth.signup.phone')) ?>:</strong> <?= h((string)($u['phone'] ?? '')) ?><br>
                    <strong><?= h(t('site.account.company')) ?>:</strong> <?= h((string)($u['company_name'] ?? '')) ?>
                </p>
                <div class="actions">
                    <a class="btn btn--secondary" href="account-profile.php"><?= h(t('site.account.edit_profile')) ?></a>
                    <a class="btn btn--secondary" href="account-addresses.php"><?= h(t('site.account.manage_addresses')) ?></a>
                </div>

                <h3 class="service-card__title mt-3"><?= h(t('site.account.email_verification')) ?></h3>
                <?php if (auth_is_email_verified($u)): ?>
                    <div class="alert">
                        <div class="alert__title"><?= h(t('site.common.success')) ?></div>
                        <div><?= h(t('site.auth.verify.success')) ?></div>
                    </div>
                <?php else: ?>
                    <div class="alert alert--error" role="alert">
                        <div class="alert__title"><?= h(t('site.account.action_required')) ?></div>
                        <div><?= h(t('site.account.not_verified')) ?></div>
                    </div>
                    <form method="post" action="account.php" class="actions mt-2">
                        <input type="hidden" name="_csrf" value="<?= h(csrf_token()) ?>">
                        <input type="hidden" name="action" value="resend_verification">
                        <button class="btn btn--primary" type="submit"><?= h(t('site.auth.verify_required.resend')) ?></button>
                        <a class="btn btn--secondary" href="auth/verify-required.php?next=checkout.php"><?= h(t('site.account.go_checkout')) ?></a>
                    </form>
                <?php endif; ?>
            </div>
        </article>

        <article class="service-card">
            <div class="service-card__body">
                <h2 class="service-card__title"><?= h(t('site.account.recent_orders')) ?></h2>
                <?php if (!count($orders)): ?>
                    <p class="service-card__text"><?= h(t('site.account.no_orders')) ?></p>
                <?php else: ?>
                    <div class="stack stack--sm">
                        <?php foreach ($orders as $o): ?>
                            <div class="alert">
                                <div class="alert__title"><?= h((string)$o['order_ref']) ?></div>
                                <div>
                                    <strong><?= h(order_status_label((string)$o['status'])) ?></strong>
                                    — <?= h(money((float)$o['total'], (string)$o['currency'])) ?>
                                    — <?= h((string)$o['created_at']) ?>
                                </div>
                                <div class="actions mt-2">
                                    <a class="btn btn--secondary" href="<?= h(url_with_params('order.php', ['order' => (string)$o['order_ref']])) ?>"><?= h(t('site.products.details')) ?></a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <div class="actions mt-2">
                    <a class="btn btn--secondary" href="account-orders.php"><?= h(t('site.account.view_all_orders')) ?></a>
                </div>

                <h3 class="service-card__title mt-3"><?= h(t('site.common.support')) ?></h3>
                <p class="service-card__text"><?= h(t('site.account.support_text')) ?></p>
            </div>
        </article>
    </div>
</section>

<?php require __DIR__ . '/layout_bottom.php'; ?>
