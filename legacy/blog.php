<?php
declare(strict_types=1);

require_once __DIR__ . '/lib_blog.php';

$pageTitle = t('nav.blog') . ' | Timbuktu Farming';
$pageDescription = t('site.blog.meta_description');

$activeCategory = (string)($_GET['cat'] ?? '');
if (!array_key_exists($activeCategory, blog_categories())) {
    $activeCategory = '';
}

$posts = blog_posts($activeCategory === '' ? null : $activeCategory);

require __DIR__ . '/layout_top.php';
?>

<div class="blog-index" aria-labelledby="blog-index-title">
    <header class="blog-index__bar">
        <h1 id="blog-index-title" class="sr-only"><?= h(t('nav.blog')) ?></h1>
        <nav class="blog-index__nav" aria-label="<?= h(t('site.blog.filter_aria')) ?>">
            <?php foreach (blog_categories() as $slug => $label): ?>
                <?php
                $href = $slug === '' ? app_url('blog.php') : app_url('blog.php?cat=' . rawurlencode($slug));
                $isActive = $activeCategory === $slug;
                ?>
                <a
                    class="blog-index__tab<?= $isActive ? ' is-active' : '' ?>"
                    href="<?= h($href) ?>"
                    <?= $isActive ? 'aria-current="page"' : '' ?>
                ><?= h($label) ?></a>
            <?php endforeach; ?>
        </nav>
        <button type="button" class="blog-index__search" aria-label="<?= h(t('site.blog.search_aria')) ?>">
            <i class="fas fa-search" aria-hidden="true"></i>
        </button>
    </header>

    <div class="blog-index__main">
        <div class="blog-index__grid">
            <?php foreach ($posts as $post): ?>
                <?php blog_render_card($post); ?>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<div class="wix-side-badge wix-side-badge--join" aria-hidden="true">JOIN US</div>

<?php require __DIR__ . '/layout_bottom.php'; ?>
