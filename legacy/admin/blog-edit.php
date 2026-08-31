<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/lib_admin.php';
require_once dirname(__DIR__) . '/admin/partials/media-field.php';

admin_require_access('admin/blog-edit.php');
if (!admin_user()) {
    redirect(url_with_params(app_url('auth/login.php'), ['next' => 'admin/blog-edit.php']));
}

$postId = trim((string)($_GET['id'] ?? ''));
$post = $postId !== '' ? blog_post_by_id($postId) : null;
$isNew = !$post;

$values = [
    'post_id' => $postId,
    'title' => (string)($post['title'] ?? ''),
    'slug' => (string)($post['slug'] ?? ''),
    'excerpt' => (string)($post['excerpt'] ?? ''),
    'content' => (string)($post['content'] ?? ''),
    'category' => (string)($post['category'] ?? 'news'),
    'author' => (string)($post['author'] ?? 'Admin'),
    'published_at' => (string)($post['published_at'] ?? gmdate('Y-m-d')),
    'read_minutes' => (string)($post['read_minutes'] ?? '1'),
    'image' => (string)($post['image'] ?? ''),
    'image_alt' => (string)($post['image_alt'] ?? ''),
    'video_url' => (string)($post['video_url'] ?? ''),
    'status' => (string)($post['status'] ?? 'draft'),
];

$errors = [];
$categories = blog_categories();

if (is_post()) {
    require_csrf();

    foreach ($values as $key => $default) {
        $values[$key] = trim((string)($_POST[$key] ?? ''));
    }
    $values['post_id'] = $postId;

    if (($_POST['action'] ?? '') === 'preview') {
        require_csrf();
        admin_preview_store('blog', $_POST);
        redirect(admin_url('preview-blog.php'));
    }

    $result = blog_post_save($values);
    if ($result['ok'] ?? false) {
        flash_set('info', $isNew ? t('admin.blog_edit.created') : t('admin.blog_edit.updated'));
        redirect(admin_url('blog.php'));
    }

    $errors = (array)($result['errors'] ?? [t('admin.common.save_failed')]);
}

$pageTitle = ($isNew ? t('admin.blog_edit.new') : t('admin.blog_edit.edit')) . ' | Admin';
$adminPageTitle = $isNew ? t('admin.blog_edit.new') : t('admin.blog_edit.edit');
require __DIR__ . '/layout_top.php';
?>

<div class="admin-actions">
    <a class="btn btn--secondary btn--sm" href="<?= h(admin_url('blog.php')) ?>"><?= h(t('admin.common.back_list')) ?></a>
</div>

<?php if ($errors): ?>
    <div class="alert alert--error" role="alert">
        <div class="alert__title"><?= h(t('admin.product.fix_fields')) ?></div>
        <ul class="alert__list">
            <?php foreach ($errors as $msg): ?>
                <li><?= h((string)$msg) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<div class="admin-panel">
    <form method="post" action="<?= h(admin_url('blog-edit.php' . ($postId !== '' ? '?id=' . rawurlencode($postId) : ''))) ?>" class="admin-form">
        <input type="hidden" name="_csrf" value="<?= h(csrf_token()) ?>">

        <div class="grid grid--2">
            <div class="field field--full">
                <label for="title"><?= h(t('admin.common.title')) ?></label>
                <input class="form-control" id="title" name="title" type="text" value="<?= h($values['title']) ?>" required>
            </div>
            <div class="field">
                <label for="slug"><?= h(t('admin.blog_edit.slug')) ?></label>
                <input class="form-control" id="slug" name="slug" type="text" value="<?= h($values['slug']) ?>" placeholder="<?= h(t('admin.blog_edit.slug_placeholder')) ?>">
            </div>
            <div class="field">
                <label for="status"><?= h(t('admin.common.status')) ?></label>
                <select class="form-control" id="status" name="status">
                    <?php foreach (blog_status_options() as $key => $label): ?>
                        <option value="<?= h($key) ?>" <?= $values['status'] === $key ? 'selected' : '' ?>><?= h($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="field">
                <label for="category"><?= h(t('admin.blog.category')) ?></label>
                <select class="form-control" id="category" name="category">
                    <?php foreach ($categories as $key => $label): ?>
                        <?php if ($key === '') continue; ?>
                        <option value="<?= h((string)$key) ?>" <?= $values['category'] === (string)$key ? 'selected' : '' ?>><?= h((string)$label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="field">
                <label for="author"><?= h(t('admin.blog.author')) ?></label>
                <input class="form-control" id="author" name="author" type="text" value="<?= h($values['author']) ?>">
            </div>
            <div class="field">
                <label for="published_at"><?= h(t('admin.blog_edit.published_at')) ?></label>
                <input class="form-control" id="published_at" name="published_at" type="date" value="<?= h($values['published_at']) ?>">
            </div>
            <div class="field">
                <label for="read_minutes"><?= h(t('admin.blog_edit.read_minutes')) ?></label>
                <input class="form-control" id="read_minutes" name="read_minutes" type="number" min="1" value="<?= h($values['read_minutes']) ?>">
            </div>
            <?php admin_render_media_field('image', t('admin.blog_edit.cover_image'), $values['image']); ?>
            <div class="field field--full">
                <label for="video_url"><?= h(t('admin.blog_edit.video_url')) ?></label>
                <input class="form-control" id="video_url" name="video_url" type="url" value="<?= h($values['video_url']) ?>" placeholder="https://www.youtube.com/watch?v=...">
                <p class="form-help"><?= h(t('admin.blog_edit.video_help')) ?></p>
            </div>
            <div class="field field--full">
                <label for="image_alt"><?= h(t('admin.blog_edit.image_alt')) ?></label>
                <input class="form-control" id="image_alt" name="image_alt" type="text" value="<?= h($values['image_alt']) ?>">
            </div>
            <div class="field field--full">
                <label for="excerpt"><?= h(t('admin.blog_edit.excerpt')) ?></label>
                <textarea class="form-control" id="excerpt" name="excerpt" rows="3"><?= h($values['excerpt']) ?></textarea>
            </div>
            <div class="field field--full">
                <label for="content"><?= h(t('admin.blog_edit.content')) ?></label>
                <textarea class="form-control" id="content" name="content" rows="8"><?= h($values['content']) ?></textarea>
            </div>
        </div>

        <div class="admin-actions mt-3">
            <button class="btn btn--primary" type="submit" name="action" value="save"><?= $isNew ? h(t('admin.blog_edit.create_btn')) : h(t('admin.common.save')) ?></button>
            <button class="btn btn--secondary" type="submit" name="action" value="preview" formtarget="_blank"><?= h(t('admin.product.preview')) ?></button>
        </div>
    </form>
</div>

<?php require __DIR__ . '/layout_bottom.php'; ?>
