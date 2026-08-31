<?php
declare(strict_types=1);

require_once __DIR__ . '/../lib_auth.php';

$token = trim((string)($_GET['token'] ?? ''));
$res = auth_verify_email_with_token($token);

$pageTitle = t('site.auth.verify.title') . ' | Timbuktu Farming';
$pageDescription = t('site.auth.verify.lead');
require __DIR__ . '/../layout_top.php';
?>

<section class="services" aria-labelledby="verify-title">
    <header class="services__header" data-reveal style="--reveal-delay: 0ms;">
        <p class="services__eyebrow"><?= h(t('site.auth.eyebrow')) ?></p>
        <h1 class="services__title" id="verify-title"><?= h(t('site.auth.verify.title')) ?></h1>
        <p class="services__lead"><?= h(t('site.auth.verify.lead')) ?></p>
    </header>

    <div class="services__grid services__grid--single">
        <article class="service-card">
            <div class="service-card__body">
                <?php if ($res['ok'] ?? false): ?>
                    <div class="alert">
                        <div class="alert__title"><?= h(t('site.common.success')) ?></div>
                        <div><?= h(t('site.auth.verify.success')) ?></div>
                    </div>
                    <div class="actions mt-2">
                        <a class="btn btn--primary" href="../checkout.php"><?= h(t('site.auth.verify.continue')) ?></a>
                        <a class="btn btn--secondary" href="../account.php"><?= h(t('site.auth.verify.account')) ?></a>
                    </div>
                <?php else: ?>
                    <div class="alert alert--error" role="alert">
                        <div class="alert__title"><?= h(t('site.common.error')) ?></div>
                        <ul class="alert__list">
                            <?php foreach ((array)($res['errors'] ?? []) as $e): ?>
                                <li><?= h((string)$e) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <div class="actions mt-2">
                        <a class="btn btn--secondary" href="verify-required.php"><?= h(t('site.auth.verify.resend')) ?></a>
                    </div>
                <?php endif; ?>
            </div>
        </article>
    </div>
</section>

<?php require __DIR__ . '/../layout_bottom.php'; ?>

