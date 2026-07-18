<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/lib_documents.php';

/** @var array<string, mixed> $order */
/** @var string $orderRef */

$orderId = (int)($order['id'] ?? 0);
$existingDocs = $orderId > 0 ? documents_list_for_order($orderId) : [];
$docsByType = [];
foreach ($existingDocs as $doc) {
    $docsByType[(string)$doc['document_type']] = $doc;
}
$docTypes = documents_types();
$docsApiUrl = app_url('api/generate_docs.php');
$docsDisabled = app_frontend_only();
?>

<section class="admin-panel order-documents-panel" id="order-documents" aria-labelledby="order-documents-title">
    <div class="admin-panel__header">
        <h2 class="admin-panel__title" id="order-documents-title"><?= h(t('admin.docs.title')) ?></h2>
        <button class="btn btn--primary btn--sm" type="button" data-docs-generate-all <?= $docsDisabled ? 'disabled' : '' ?>>
            <?= h(t('admin.docs.generate_all')) ?>
        </button>
    </div>

    <?php if ($docsDisabled): ?>
        <p class="admin-note"><?= h(t('admin.docs.design_mode')) ?></p>
    <?php endif; ?>

    <div class="order-documents-panel__alert" data-docs-alert hidden role="status"></div>

    <div class="order-documents-grid">
        <?php foreach ($docTypes as $type => $label): ?>
            <?php
            $existing = $docsByType[$type] ?? null;
            $downloadUrl = $existing ? documents_download_url($orderRef, $type) : '';
            $printUrl = $existing ? documents_download_url($orderRef, $type, true) : '';
            ?>
            <article class="order-documents-card" data-doc-type="<?= h($type) ?>">
                <h3 class="order-documents-card__title"><?= h($label) ?></h3>
                <p class="order-documents-card__meta" data-doc-meta>
                    <?php if ($existing): ?>
                        <?= h(t('admin.docs.generated_at', ['date' => (string)$existing['generated_at']])) ?>
                    <?php else: ?>
                        <?= h(t('admin.docs.not_generated')) ?>
                    <?php endif; ?>
                </p>
                <div class="admin-actions order-documents-card__actions">
                    <button class="btn btn--secondary btn--sm" type="button" data-docs-generate="<?= h($type) ?>" <?= $docsDisabled ? 'disabled' : '' ?>>
                        <?= h(t('admin.docs.generate')) ?>
                    </button>
                    <?php if ($type === 'receipt'): ?>
                        <button class="btn btn--secondary btn--sm" type="button" data-docs-generate-notify="<?= h($type) ?>" <?= $docsDisabled ? 'disabled' : '' ?>>
                            <?= h(t('admin.docs.generate_notify')) ?>
                        </button>
                    <?php endif; ?>
                    <a class="btn btn--secondary btn--sm" href="<?= h($downloadUrl) ?>" data-doc-download <?= $existing ? '' : 'hidden' ?>><?= h(t('admin.docs.download')) ?></a>
                    <a class="btn btn--secondary btn--sm" href="<?= h($printUrl) ?>" target="_blank" rel="noopener" data-doc-print <?= $existing ? '' : 'hidden' ?>><?= h(t('admin.docs.print')) ?></a>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<style>
.order-documents-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 14px;
}
.order-documents-card {
    border: 1px solid rgba(15, 23, 42, 0.08);
    border-radius: 12px;
    padding: 14px;
    background: rgba(15, 23, 42, 0.02);
}
.order-documents-card__title {
    margin: 0 0 6px;
    font-size: 1rem;
}
.order-documents-card__meta {
    margin: 0 0 12px;
    font-size: 0.8125rem;
    opacity: 0.75;
}
.order-documents-panel__alert {
    margin: 0 0 12px;
    padding: 10px 12px;
    border-radius: 10px;
    background: #ecfdf3;
    color: #166534;
    border: 1px solid #bbf7d0;
}
.order-documents-panel__alert.is-error {
    background: #fef2f2;
    color: #991b1b;
    border-color: #fecaca;
}
.order-documents-panel.is-busy {
    opacity: 0.7;
    pointer-events: none;
}
</style>

<script>
window.ORDER_DOCUMENTS_CONFIG = <?= json_encode([
    'orderRef' => $orderRef,
    'apiUrl' => $docsApiUrl,
    'csrf' => csrf_token(),
    'labels' => $docTypes,
    'i18n' => [
        'generatedAt' => t('admin.docs.generated_at', ['date' => ':date']),
        'generated' => t('admin.docs.js.generated', ['label' => ':label']),
        'allGenerated' => t('admin.docs.js.all_generated'),
        'notifyOk' => t('admin.docs.js.notify_ok'),
        'notifyFail' => t('admin.docs.js.notify_fail', ['error' => ':error']),
        'unknownError' => t('admin.docs.js.unknown_error'),
        'genError' => t('admin.docs.js.gen_error'),
        'genImpossible' => t('admin.docs.js.gen_impossible'),
    ],
], JSON_UNESCAPED_UNICODE) ?>;
</script>
<script src="<?= h(app_url('admin/order-documents.js')) ?>" defer></script>
