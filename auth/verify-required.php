<?php
declare(strict_types=1);

require_once __DIR__ . '/../lib_auth.php';
require_once __DIR__ . '/../lib_mail.php';

$next = safe_next_url('checkout.php');
$u = auth_user();
if (!$u) {
    if (!app_frontend_only()) {
        redirect(url_with_params('login.php', ['next' => $next]));
    }
    // Mode design: utilisateur "démo" pour rendre la page sans back.
    $u = [
        'id' => 1,
        'email' => 'demo@timbuktu-farming.test',
        'full_name' => 'Utilisateur Démo',
    ];
}

if (is_post()) {
    require_csrf();
    if (app_frontend_only()) {
        flash_set('info', 'Mode design: renvoi d’email désactivé pour le moment.');
    } else {
        auth_send_verification_email((int)$u['id']);
        $mode = (string)($_SESSION['_last_mail_mode'] ?? 'log');
        if ($mode === 'smtp' && !empty($_SESSION['_last_mail_ok'])) {
            flash_set('info', 'Email de vérification envoyé. Vérifiez votre boîte de réception (et les spams).');
        } elseif ($mode === 'smtp') {
            flash_set('info', 'Envoi SMTP échoué: ' . (string)($_SESSION['_last_mail_error'] ?? 'erreur inconnue'));
        } else {
            flash_set('info', 'SMTP non configuré: utilisez le lien de vérification ci-dessous (mode local).');
        }
    }
    redirect(url_with_params('verify-required.php', ['next' => $next]));
}

$info = flash_get('info');
$verifyLink = (string)($_SESSION['_last_verify_link'] ?? '');
$mailMode = (string)($_SESSION['_last_mail_mode'] ?? '');
$showDevLink = $verifyLink !== '' && ($mailMode === 'log' || !mail_is_smtp_configured());

$pageTitle = t('site.auth.verify_required.title') . ' | Timbuktu Farming';
$pageDescription = t('site.auth.verify_required.lead');
require __DIR__ . '/../layout_top.php';
?>

<section class="services" aria-labelledby="verify-required-title">
    <header class="services__header" data-reveal style="--reveal-delay: 0ms;">
        <p class="services__eyebrow"><?= h(t('site.auth.eyebrow')) ?></p>
        <h1 class="services__title" id="verify-required-title"><?= h(t('site.auth.verify_required.title')) ?></h1>
        <p class="services__lead"><?= h(t('site.auth.verify_required.lead')) ?></p>
    </header>

    <div class="services__grid services__grid--single">
        <article class="service-card">
            <div class="service-card__body">
                <?php if ($info): ?>
                    <div class="alert">
                        <div class="alert__title"><?= h(t('site.common.info')) ?></div>
                        <div><?= h($info) ?></div>
                    </div>
                <?php endif; ?>

                <p class="service-card__text">
                    <?= h(t('site.auth.verify_required.logged_as')) ?> <strong><?= h((string)$u['email']) ?></strong>.
                </p>

                <?php if ($showDevLink): ?>
                    <div class="alert">
                        <div class="alert__title"><?= h(t('site.auth.verify_required.link_title')) ?></div>
                        <div>
                            <p><?= h(t('site.auth.verify_required.no_smtp')) ?></p>
                            <p><a href="<?= h($verifyLink) ?>"><?= h($verifyLink) ?></a></p>
                        </div>
                    </div>
                <?php endif; ?>

                <form method="post" action="<?= h(url_with_params('verify-required.php', ['next' => $next])) ?>" class="actions">
                    <input type="hidden" name="_csrf" value="<?= h(csrf_token()) ?>">
                    <input type="hidden" name="next" value="<?= h($next) ?>">
                    <button class="btn btn--primary" type="submit"><?= h(t('site.auth.verify_required.resend')) ?></button>
                    <a class="btn btn--secondary" href="../account.php"><?= h(t('site.auth.verify_required.account')) ?></a>
                </form>

                <p class="service-card__text mt-2">
                    <?= h(t('site.auth.verify_required.redirect')) ?> <strong><?= h($next) ?></strong>
                </p>
            </div>
        </article>
    </div>
</section>

<?php require __DIR__ . '/../layout_bottom.php'; ?>
