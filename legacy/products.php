<?php
declare(strict_types=1);

require_once __DIR__ . '/lib_catalog.php';
require_once __DIR__ . '/lib_cart.php';

$pageTitle = t('site.products.title') . ' | Timbuktu Farming';
$pageDescription = t('site.products.lead');

$filters = [
    'q' => (string)($_GET['q'] ?? ''),
    'category' => (string)($_GET['category'] ?? ''),
    'availability' => (string)($_GET['availability'] ?? ''),
    'min_price' => (string)($_GET['min_price'] ?? ''),
    'max_price' => (string)($_GET['max_price'] ?? ''),
    'sort' => (string)($_GET['sort'] ?? 'relevance'),
    'tag' => (string)($_GET['tag'] ?? ''),
];

$products = catalog_products_search($filters);
$categories = catalog_categories();

require __DIR__ . '/layout_top.php';
?>

<section class="services" aria-labelledby="products-title">
    <header class="services__header" data-reveal style="--reveal-delay: 0ms;">
        <p class="services__eyebrow"><?= h(t('site.products.eyebrow')) ?></p>
        <h1 class="services__title" id="products-title"><?= h(t('site.products.title')) ?></h1>
        <p class="services__lead"><?= h(t('site.products.lead')) ?></p>
    </header>

    <div class="services__grid services__grid--single">
        <article class="service-card">
            <div class="service-card__body">
                <h2 class="service-card__title"><?= h(t('site.products.search_filters')) ?></h2>

                <form method="get" action="products.php" class="form form--narrow">
                    <div class="grid grid--2">
                        <div class="field">
                            <label for="q"><?= h(t('site.products.search')) ?></label>
                            <input class="form-control" id="q" name="q" type="text" placeholder="<?= h(t('site.products.search_placeholder')) ?>" value="<?= h($filters['q']) ?>">
                        </div>
                        <div class="field">
                            <label for="category"><?= h(t('site.products.category')) ?></label>
                            <select class="form-control" id="category" name="category">
                                <option value=""><?= h(t('site.products.all_categories')) ?></option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= h($cat['slug']) ?>" <?= $filters['category'] === $cat['slug'] ? 'selected' : '' ?>>
                                        <?= h($cat['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid--3">
                        <div class="field">
                            <label for="availability"><?= h(t('site.products.availability')) ?></label>
                            <select class="form-control" id="availability" name="availability">
                                <option value=""><?= h(t('site.products.all_availabilities')) ?></option>
                                <?php
                                $avail = [
                                    'in_stock' => t('catalog.avail.in_stock'),
                                    'out_of_stock' => t('catalog.avail.out_of_stock'),
                                    'backorder' => t('catalog.avail.backorder'),
                                    'preorder' => t('catalog.avail.preorder'),
                                    'discontinued' => t('catalog.avail.discontinued'),
                                ];
                                ?>
                                <?php foreach ($avail as $k => $label): ?>
                                    <option value="<?= h($k) ?>" <?= $filters['availability'] === $k ? 'selected' : '' ?>><?= h($label) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="field">
                            <label for="min_price"><?= h(t('site.products.min_price')) ?></label>
                            <input class="form-control" id="min_price" name="min_price" type="number" step="0.01" placeholder="0.00" value="<?= h($filters['min_price']) ?>">
                        </div>
                        <div class="field">
                            <label for="max_price"><?= h(t('site.products.max_price')) ?></label>
                            <input class="form-control" id="max_price" name="max_price" type="number" step="0.01" placeholder="0.00" value="<?= h($filters['max_price']) ?>">
                        </div>
                    </div>

                    <div class="grid grid--2">
                        <div class="field">
                            <label for="sort"><?= h(t('site.products.sort')) ?></label>
                            <select class="form-control" id="sort" name="sort">
                                <option value="relevance" <?= $filters['sort'] === 'relevance' ? 'selected' : '' ?>><?= h(t('site.products.sort_relevance')) ?></option>
                                <option value="price_asc" <?= $filters['sort'] === 'price_asc' ? 'selected' : '' ?>><?= h(t('site.products.sort_price_asc')) ?></option>
                                <option value="price_desc" <?= $filters['sort'] === 'price_desc' ? 'selected' : '' ?>><?= h(t('site.products.sort_price_desc')) ?></option>
                                <option value="availability" <?= $filters['sort'] === 'availability' ? 'selected' : '' ?>><?= h(t('site.products.sort_availability')) ?></option>
                                <option value="new" <?= $filters['sort'] === 'new' ? 'selected' : '' ?>><?= h(t('site.products.sort_new')) ?></option>
                            </select>
                        </div>
                        <div class="actions">
                                <button type="submit" class="btn btn--primary"><?= h(t('site.products.apply')) ?></button>
                            <a class="btn btn--secondary" href="products.php"><?= h(t('site.products.reset')) ?></a>
                        </div>
                    </div>
                </form>
            </div>
        </article>

        <article class="service-card">
            <div class="service-card__body">
                <h2 class="service-card__title"><?= h(t('site.products.categories')) ?></h2>
                <div class="service-card__text wrap">
                    <?php foreach ($categories as $cat): ?>
                        <a class="btn btn--secondary" href="<?= h(url_with_params('category.php', ['slug' => $cat['slug']])) ?>">
                            <?= h($cat['name']) ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </article>

        <article class="service-card">
            <div class="service-card__body">
                <h2 class="service-card__title"><?= h(t('site.products.results', ['count' => count($products)])) ?></h2>
                <?php if (!count($products)): ?>
                    <p class="service-card__text"><?= h(t('site.products.none')) ?></p>
                <?php else: ?>
                    <div class="services__grid services__grid--catalog" aria-label="<?= h(t('site.products.list_label')) ?>">
                        <?php foreach ($products as $p): ?>
                            <article
                                class="service-card"
                                data-product-id="<?= h((string)$p['id']) ?>"
                                data-sku="<?= h((string)$p['sku']) ?>"
                                data-name="<?= h((string)$p['name']) ?>"
                                data-price="<?= h((string)$p['price']) ?>"
                                data-unit="<?= h((string)($p['unit'] ?? '')) ?>"
                                data-stock="<?= h((string)($p['stock_qty'] ?? 0)) ?>"
                                data-availability="<?= h((string)$p['availability']) ?>"
                                data-image="<?= h(app_url((string)($p['image'] ?? 'assets/logo/logo-icon.svg'))) ?>"
                                data-description="<?= h((string)$p['short_description']) ?>"
                            >
                                <div class="service-card__body">
                                    <button
                                        class="quick-view quick-view--catalog"
                                        type="button"
                                        data-quick-view
                                        aria-label="<?= h(t('site.products.quick_view_for', ['name' => (string)$p['name']])) ?>"
                                    >
                                        <i class="fas fa-eye" aria-hidden="true"></i> <?= h(t('site.products.quick_view')) ?>
                                    </button>
                                    <?php if (!empty($p['image'])): ?>
                                    <img
                                        class="catalog-product__img"
                                        src="<?= h(app_url((string)$p['image'])) ?>"
                                        alt="<?= h((string)$p['name']) ?>"
                                        width="400"
                                        height="280"
                                        loading="lazy"
                                    >
                                    <?php endif; ?>
                                    <h3 class="service-card__title"><?= h($p['name']) ?></h3>
                                    <p class="service-card__subtitle"><?= h($p['short_description']) ?></p>
                                    <p class="service-card__text">
                                        <strong><?= h(t('site.products.sku')) ?> :</strong> <?= h($p['sku']) ?><br>
                                        <strong><?= h(t('site.products.price')) ?> :</strong> <?= h(money((float)$p['price'], (string)$p['currency'])) ?><?= $p['unit'] ? ' / ' . h((string)$p['unit']) : '' ?><br>
                                        <?php
                                        $availabilityLabel = $avail[(string)$p['availability']] ?? (string)$p['availability'];
                                        ?>
                                        <strong><?= h(t('site.products.availability')) ?> :</strong> <?= h($availabilityLabel) ?><?= $p['availability'] === 'in_stock' ? ' (' . h((string)$p['stock_qty']) . ')' : '' ?><br>
                                        <strong><?= h(t('site.products.shipping')) ?> :</strong> <?= h($p['shipping_eligible'] ? t('site.products.shipping_eligible') : t('site.products.shipping_not_eligible')) ?>
                                    </p>
                                    <div class="actions">
                                        <a class="btn btn--secondary" href="<?= h(url_with_params('product.php', ['sku' => $p['sku']])) ?>"><?= h(t('site.products.details')) ?></a>
                                        <form method="post" action="cart.php" class="form-inline">
                                            <input type="hidden" name="_csrf" value="<?= h(csrf_token()) ?>">
                                            <input type="hidden" name="action" value="add">
                                            <input type="hidden" name="sku" value="<?= h($p['sku']) ?>">
                                            <input type="hidden" name="qty" value="1">
                                            <button class="btn btn--primary" type="submit" <?= ($p['availability'] === 'out_of_stock' || $p['availability'] === 'discontinued') ? 'disabled' : '' ?>>
                                                <?= h(t('site.products.add_to_cart')) ?>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </article>
    </div>
</section>

<?php require __DIR__ . '/layout_bottom.php'; ?>

