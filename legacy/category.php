<?php
declare(strict_types=1);

require_once __DIR__ . '/lib_catalog.php';

$slug = trim((string)($_GET['slug'] ?? ''));
$category = $slug !== '' ? catalog_category_by_slug($slug) : null;

if (!$category) {
    http_response_code(404);
    $pageTitle = t('site.category.not_found') . ' | Timbuktu Farming';
    require __DIR__ . '/layout_top.php';
    ?>
    <section class="services">
        <article class="service-card">
            <div class="service-card__body">
                <h1 class="service-card__title"><?= h(t('site.category.not_found')) ?></h1>
                <p class="service-card__text"><?= h(t('site.category.not_found_msg', ['slug' => $slug])) ?></p>
                <a class="btn btn--primary" href="products.php"><?= h(t('site.product.back')) ?></a>
            </div>
        </article>
    </section>
    <?php
    require __DIR__ . '/layout_bottom.php';
    exit;
}

$pageTitle = h($category['name']) . ' | Timbuktu Farming';
$pageDescription = (string)($category['description'] ?? '');

$filters = [
    'q' => (string)($_GET['q'] ?? ''),
    'category' => $category['slug'],
    'availability' => (string)($_GET['availability'] ?? ''),
    'min_price' => (string)($_GET['min_price'] ?? ''),
    'max_price' => (string)($_GET['max_price'] ?? ''),
    'sort' => (string)($_GET['sort'] ?? 'relevance'),
    'tag' => (string)($_GET['tag'] ?? ''),
];

$products = catalog_products_search($filters);
$availOptions = [
    'in_stock' => t('catalog.avail.in_stock'),
    'out_of_stock' => t('catalog.avail.out_of_stock'),
    'backorder' => t('catalog.avail.backorder'),
    'preorder' => t('catalog.avail.preorder'),
    'discontinued' => t('catalog.avail.discontinued'),
];

require __DIR__ . '/layout_top.php';
?>

<section class="services" aria-labelledby="cat-title">
    <header class="services__header" data-reveal style="--reveal-delay: 0ms;">
        <p class="services__eyebrow"><?= h(t('site.category.eyebrow')) ?></p>
        <h1 class="services__title" id="cat-title"><?= h($category['name']) ?></h1>
        <p class="services__lead"><?= h((string)$category['description']) ?></p>
    </header>

    <div class="services__grid services__grid--single">
        <article class="service-card">
            <div class="service-card__body">
                <h2 class="service-card__title"><?= h(t('site.category.metadata')) ?></h2>
                <p class="service-card__text">
                    <strong><?= h(t('site.category.slug')) ?>:</strong> <?= h($category['slug']) ?><br>
                    <strong><?= h(t('site.category.parent')) ?>:</strong> <?= h((string)($category['parent_id'] ?? '—')) ?><br>
                    <strong><?= h(t('site.category.seo')) ?>:</strong> <?= !empty($category['seo']['index']) ? h(t('site.common.yes')) : h(t('site.common.no')) ?>
                </p>
                <div class="actions">
                    <a class="btn btn--secondary" href="products.php"><?= h(t('site.category.all_products')) ?></a>
                </div>
            </div>
        </article>

        <article class="service-card">
            <div class="service-card__body">
                <h2 class="service-card__title"><?= h(t('site.category.filter')) ?></h2>
                <form method="get" action="category.php" class="form form--narrow">
                    <input type="hidden" name="slug" value="<?= h($category['slug']) ?>">
                    <div class="grid grid--2">
                        <div class="field">
                            <label for="q"><?= h(t('site.products.search')) ?></label>
                            <input class="form-control" id="q" name="q" type="text" placeholder="<?= h(t('site.products.search_placeholder')) ?>" value="<?= h($filters['q']) ?>">
                        </div>
                        <div class="field">
                            <label for="availability"><?= h(t('site.products.availability')) ?></label>
                            <select class="form-control" id="availability" name="availability">
                                <option value=""><?= h(t('site.products.all_availabilities')) ?></option>
                                <?php foreach ($availOptions as $key => $label): ?>
                                    <option value="<?= h($key) ?>" <?= $filters['availability'] === $key ? 'selected' : '' ?>><?= h($label) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid--3">
                        <div class="field">
                            <label for="min_price"><?= h(t('site.products.min_price')) ?></label>
                            <input class="form-control" id="min_price" name="min_price" type="number" step="0.01" placeholder="0.00" value="<?= h($filters['min_price']) ?>">
                        </div>
                        <div class="field">
                            <label for="max_price"><?= h(t('site.products.max_price')) ?></label>
                            <input class="form-control" id="max_price" name="max_price" type="number" step="0.01" placeholder="0.00" value="<?= h($filters['max_price']) ?>">
                        </div>
                        <div class="field">
                            <label for="sort"><?= h(t('site.products.sort')) ?></label>
                            <select class="form-control" id="sort" name="sort">
                                <option value="relevance" <?= $filters['sort'] === 'relevance' ? 'selected' : '' ?>><?= h(t('site.products.sort_relevance')) ?></option>
                                <option value="price_asc" <?= $filters['sort'] === 'price_asc' ? 'selected' : '' ?>><?= h(t('site.products.sort_price_asc')) ?></option>
                                <option value="price_desc" <?= $filters['sort'] === 'price_desc' ? 'selected' : '' ?>><?= h(t('site.products.sort_price_desc')) ?></option>
                                <option value="availability" <?= $filters['sort'] === 'availability' ? 'selected' : '' ?>><?= h(t('site.products.sort_availability')) ?></option>
                            </select>
                        </div>
                    </div>

                    <div class="actions">
                        <button type="submit" class="btn btn--primary"><?= h(t('site.products.apply')) ?></button>
                        <a class="btn btn--secondary" href="<?= h(url_with_params('category.php', ['slug' => $category['slug']])) ?>"><?= h(t('site.products.reset')) ?></a>
                    </div>
                </form>
            </div>
        </article>

        <article class="service-card">
            <div class="service-card__body">
                <h2 class="service-card__title"><?= h(t('site.category.products_count', ['count' => (string)count($products)])) ?></h2>
                <?php if (!count($products)): ?>
                    <p class="service-card__text"><?= h(t('site.category.none')) ?></p>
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
                                        <strong><?= h(t('site.products.sku')) ?>:</strong> <?= h($p['sku']) ?><br>
                                        <strong><?= h(t('site.products.price')) ?>:</strong> <?= h(money((float)$p['price'], (string)$p['currency'])) ?><?= $p['unit'] ? ' / ' . h((string)$p['unit']) : '' ?><br>
                                        <strong><?= h(t('site.products.availability')) ?>:</strong> <?= h(availability_label((string)$p['availability'])) ?>
                                    </p>
                                    <div class="actions">
                                        <a class="btn btn--secondary" href="<?= h(url_with_params('product.php', ['sku' => $p['sku']])) ?>"><?= h(t('site.products.details')) ?></a>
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
