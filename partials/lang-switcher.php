<?php
declare(strict_types=1);

$currentLang = app_lang();
?>
<div class="lang-switch" role="group" aria-label="<?= h(t('lang.switch_label')) ?>">
    <a class="lang-switch__btn<?= $currentLang === 'fr' ? ' is-active' : '' ?>" href="<?= h(lang_switch_url('fr')) ?>" hreflang="fr" lang="fr"<?= $currentLang === 'fr' ? ' aria-current="true"' : '' ?>>FR</a>
    <a class="lang-switch__btn<?= $currentLang === 'en' ? ' is-active' : '' ?>" href="<?= h(lang_switch_url('en')) ?>" hreflang="en" lang="en"<?= $currentLang === 'en' ? ' aria-current="true"' : '' ?>>EN</a>
</div>
