<?php
/** @var array $meta @var string $locale */
$cur = $meta['page'] === 'template' ? 'templates' : ($meta['page'] === 'bots-features' ? 'bots' : $meta['page']);
$builderOn = \Pixelite\Editor\Builder\Anon\AnonWorkspaces::offered();
$tpls = array_values(\Pixelite\TemplateCatalog::all());
$poster = static fn(int $i): string => isset($tpls[$i]) ? \Pixelite\TemplateCatalog::mediaUrl($tpls[$i], $tpls[$i]['media']['poster']['640']) : '';
$botDemo = t('bots.demo');
/** Menu model shared by the desktop morphing dropdown and the mobile sheet. Rows: [href, title lang key, description lang key, preview kind, page id]. */
$menu = [
    'services' => ['label' => 'nav.services', 'pages' => ['services', 'bots', 'templates', 'builder'], 'rows' => [
        [url('') . '#services', 'menu.websites', 'menu.d_websites', 'img0', 'websites'],
        [url('telegram-bots'), 'footer.bots', 'menu.d_bots', 'bot', 'bots'],
        ...($builderOn ? [[url('builder'), 'nav.builder', 'menu.d_builder', 'brand', 'builder']] : []),
        [url('templates'), 'nav.templates', 'menu.d_designs', 'img1', 'templates'],
        [url('services'), 'menu.all_services', 'menu.d_all_services', 'brand', 'services'],
    ]],
    'pricing' => ['label' => 'nav.pricing', 'pages' => ['pricing', 'process'], 'rows' => [
        [url('pricing'), 'nav.pricing', 'menu.d_pricing', 'g1', 'pricing'],
        [url('process'), 'nav.process', 'menu.d_process', 'g2', 'process'],
    ]],
    'company' => ['label' => 'menu.company', 'pages' => ['team', 'careers', 'privacy', 'terms'], 'rows' => [
        [url('team'), 'footer.team', '', '', 'team'],
        [url('careers'), 'footer.careers', '', '', 'careers'],
        [url('privacy'), 'footer.privacy', '', '', 'privacy'],
        [url('terms'), 'footer.terms', '', '', 'terms'],
    ]],
];
$features = $cur === 'bots' ? (require \Pixelite\Paths::root('config/bots-tm/' . $locale . '.php'))['present'] : null;   // TeleManager+ only
$who = []; $trIcons = []; $whoLabel = '';
if ($features) {
    $trIcons = require __DIR__ . '/trade-icons.php';
    foreach (json_decode((string) file_get_contents(\Pixelite\Paths::root('config/bots-trades.json')), true) as $id => $t) { $who[$id] = (string) ($t['name'][$locale] ?? $t['name']['en']); }
    $whoLabel = (string) (require \Pixelite\Paths::root('config/bots-home.php'))[$locale]['choose'];
}
$chev = '<svg class="chev" width="8" height="5" viewBox="0 0 8 5" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"><path d="M1 1l3 3 3-3"/></svg>';
$href = fn(string $h): string => str_starts_with($h, '#') ? url('') . $h : url($h);
$brand = '<span class="pill__brand">pixelite<i>.cz</i></span>';
$flagFile = ['en' => asset('flags/en.svg'), 'cs' => asset('flags/cs.svg'), 'ru' => asset('flags/ru.svg'), 'uk' => asset('flags/uk.svg')];
$flag = static fn(string $loc): string => '<img class="lang__flag" src="' . e($flagFile[$loc]) . '" alt="" width="20" height="20">';
$langLink = function (string $loc, bool $named) use ($meta, $locale, $flag): void { ?>
<a class="lang__link<?= $loc === $locale ? ' is-active' : '' ?>" href="<?= e(url($meta['path'], $loc) . current_query()) ?>" hreflang="<?= $loc ?>" lang="<?= $loc ?>" data-lang="<?= $loc ?>"<?= $loc === $locale ? ' aria-current="true"' : '' ?>><?= $flag($loc) ?><span><?= $named ? e(\Pixelite\I18n::NAMES[$loc]) : strtoupper($loc) ?></span></a>
<?php };
/** $dropdown: compact picker (desktop pill); otherwise an inline row (mobile menu). */
$langs = function (bool $dropdown) use ($locale, $flag, $langLink): void {
    if ($dropdown): ?>
<details class="lang-dd" data-lang-dd>
  <summary class="lang-dd__btn" aria-label="<?= e(t('a11y.language')) ?>: <?= e(\Pixelite\I18n::NAMES[$locale]) ?>"><?= $flag($locale) ?></summary>
  <div class="lang-dd__menu" role="group" aria-label="<?= e(t('a11y.language')) ?>">
<?php foreach (\Pixelite\I18n::LOCALES as $loc) { $langLink($loc, true); } ?>
  </div>
</details>
<?php else: ?>
<div class="lang" role="group" aria-label="<?= e(t('a11y.language')) ?>">
<?php foreach (\Pixelite\I18n::LOCALES as $loc) { $langLink($loc, false); } ?>
</div>
<?php endif;
};
?>
<header class="site-header">
  <div class="wrap">
    <nav class="pill" aria-label="<?= e(t('a11y.nav_main')) ?>">
      <div class="pill__left">
        <a class="pill__logo" href="<?= e(url('')) ?>" aria-label="<?= e(t('a11y.home')) ?>"><?= brand_mark(30) ?><?= $brand ?></a>
        <ul class="pill__links">
<?php if ($features): // the product pages get their own menu: who it is for, what it does, what it costs ?>
          <li><button type="button" class="pill__link pill__link--menu" data-menu="who" aria-expanded="false" aria-haspopup="true" aria-controls="dd"><?= e($whoLabel) ?><?= $chev ?></button></li>
          <li><button type="button" class="pill__link pill__link--menu" data-menu="features" aria-expanded="false" aria-haspopup="true" aria-controls="dd"><?= e($features['menu_label']) ?><?= $chev ?></button></li>
          <li><a class="pill__link header__link" href="<?= e(url('telegram-bots')) ?>#price"><?= e(t('nav.pricing')) ?></a></li>
          <li><button type="button" class="pill__link pill__link--menu" data-menu="services" aria-expanded="false" aria-haspopup="true" aria-controls="dd"><?= e(t('nav.services')) ?><?= $chev ?></button></li>
<?php else: foreach ($menu as $id => $g): ?>
          <li><button type="button" class="pill__link pill__link--menu<?= in_array($cur, $g['pages'], true) ? ' is-current' : '' ?>" data-menu="<?= $id ?>" aria-expanded="false" aria-haspopup="true" aria-controls="dd"><?= e(t($g['label'])) ?><?= $chev ?></button></li>
<?php endforeach; endif ?>
          <li><a class="pill__link header__link" id="contact-link" href="<?= e(url('contact')) ?>"<?= $cur === 'contact' ? ' aria-current="page"' : '' ?>><?= e(t('nav.contact')) ?></a></li>
        </ul>
      </div>
      <div class="pill__right">
        <?php $langs(true) ?>
        <?php require __DIR__ . '/theme-cycle.php' ?>
        <?= ui_link(url('login'), (string) t('nav.login'), 'sm ghost plain .pill__login', ['rel' => 'nofollow']) ?>
        <?= ui_link(url('order'), (string) t('nav.start'), 'sm accent .pill__cta') ?>
        <button type="button" class="pill__menu navbar-toggle collapsed" data-nav-toggle aria-expanded="false" aria-controls="navbar">
          <svg width="16" height="16" viewBox="0 0 16 16" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M2 4.5h12M2 8h12M2 11.5h12"/></svg>
          <span class="sr-only"><?= e(t('a11y.toggle')) ?></span><span aria-hidden="true"><?= e(t('nav.menu')) ?></span>
        </button>
      </div>
      <div class="dd" id="dd" aria-label="<?= e(t('a11y.nav_main')) ?>">
<?php if ($features): ?>
        <div class="dd__panel dd__panel--who" id="p-who" data-panel="who">
<?php foreach ($who as $id => $name): ?>
          <a class="dd__link" href="<?= e(url('telegram-bots/' . $id)) ?>"><?= $trIcons[$id] ?><span><?= e($name) ?></span></a>
<?php endforeach ?>
        </div>
        <div class="dd__panel dd__panel--features" id="p-features" data-panel="features">
<?php foreach ($features['menu'] as $g): ?>
          <div class="dd__col">
            <p class="dd__col-t"><?= e($g['title']) ?></p>
<?php foreach ($g['links'] as $l): ?>
            <a class="dd__link" href="<?= e(url($l['id'] === 'price' ? 'telegram-bots' : 'telegram-bots/features')) ?>#<?= e($l['id']) ?>"><?= e($l['label']) ?></a>
<?php endforeach ?>
          </div>
<?php endforeach ?>
        </div>
<?php endif ?>
        <div class="dd__panel dd__panel--services" id="p-services" data-panel="services">
          <ul class="dd__list">
<?php foreach ($menu['services']['rows'] as $i => $r): ?>
            <li class="dd__row"><a class="dd__item<?= $i === 0 ? ' is-active' : '' ?>" data-img="<?= $i ?>" href="<?= e($r[0]) ?>"><strong><?= e(t($r[1])) ?></strong><span><?= e(t($r[2])) ?></span></a></li>
<?php endforeach ?>
          </ul>
          <div class="dd__media" aria-hidden="true">
<?php foreach ($menu['services']['rows'] as $i => $r): $k = $r[3]; ?>
<?php if ($k === 'img0' || $k === 'img1'): $src = $poster($k === 'img0' ? 0 : 1); ?>
            <div class="dd__art<?= $i === 0 ? ' is-active' : '' ?>"><img alt="" decoding="async" data-src="<?= e($src) ?>"></div>
<?php elseif ($k === 'bot'): $chat = array_slice($botDemo['chat'], 0, 3); $chatBare = true; ?>
            <div class="dd__art dd__art--grad dd__art--bot<?= $i === 0 ? ' is-active' : '' ?>"><?php require __DIR__ . '/bot-chat.php'; $chatBare = false ?></div>
<?php elseif ($r[0] === url('builder')): ?>
            <div class="dd__art dd__art--grad dd__art--sketch<?= $i === 0 ? ' is-active' : '' ?>"><span class="sk sk--bar"></span><span class="sk sk--hero"></span><span class="sk sk--a"></span><span class="sk sk--b"></span><span class="sk sk--c"></span><span class="sk sk--btn"></span></div>
<?php else: ?>
            <div class="dd__art dd__art--grad dd__art--all<?= $i === 0 ? ' is-active' : '' ?>"><ul>
<?php foreach (array_slice((require \Pixelite\Paths::root('config/services.php'))['items'], 0, 6, true) as $key => $item): $icon = (string) ($item['icon'] ?? $key); ?>
              <li><?php require __DIR__ . '/service-icon.php' ?><span><?= e(localized($item['name'])) ?></span></li>
<?php endforeach ?>
            </ul></div>
<?php endif ?>
<?php endforeach ?>
          </div>
        </div>
        <div class="dd__panel dd__panel--pricing" id="p-pricing" data-panel="pricing">
<?php foreach ($menu['pricing']['rows'] as $i => $r): ?>
          <a class="dd__card" href="<?= e($r[0]) ?>"><svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><?= $i === 0 ? '<path d="M3 12V4h8l10 10-8 8z"/><circle cx="7.5" cy="8.5" r="1.3"/>' : '<circle cx="5" cy="6" r="2"/><circle cx="12" cy="12" r="2"/><circle cx="19" cy="18" r="2"/><path d="M7 6h5v4M14 12h5v4"/>' ?></svg><strong><?= e(t($r[1])) ?></strong><span><?= e(t($r[2])) ?></span></a>
<?php endforeach ?>
        </div>
        <div class="dd__panel dd__panel--company" id="p-company" data-panel="company">
<?php foreach ($menu['company']['rows'] as $r): ?>
          <a class="dd__link" href="<?= e($r[0]) ?>"><?= e(t($r[1])) ?></a>
<?php endforeach ?>
        </div>
      </div>
    </nav>
  </div>
</header>
<div id="navbar" class="sheet" aria-hidden="true" role="dialog" aria-modal="true" aria-label="<?= e(t('a11y.nav_main')) ?>">
  <div class="sheet__backdrop" data-nav-close></div>
  <div class="sheet__panel">
    <div class="sheet__head">
      <a class="pill__logo" href="<?= e(url('')) ?>"><?= brand_mark(28) ?><?= $brand ?></a>
      <button type="button" class="sheet__close" data-nav-close aria-label="<?= e(t('consent.close')) ?>"><svg width="18" height="18" viewBox="0 0 18 18" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M3 3l12 12M15 3L3 15"/></svg></button>
    </div>
    <div class="sheet__groups">
<?php if ($features): ?>
      <section class="sheet__group">
        <h3 class="sheet__h"><?= e($whoLabel) ?></h3>
        <ul class="sheet__rows">
<?php foreach ($who as $id => $name): ?>
          <li><a class="sheet__row header__link" href="<?= e(url('telegram-bots/' . $id)) ?>"><strong><?= e($name) ?></strong></a></li>
<?php endforeach ?>
        </ul>
      </section>
<?php endif ?>
<?php foreach ($features['menu'] ?? [] as $g): ?>
      <section class="sheet__group">
        <h3 class="sheet__h"><?= e($g['title']) ?></h3>
        <ul class="sheet__rows">
<?php foreach ($g['links'] as $l): ?>
          <li><a class="sheet__row header__link" href="<?= e(url($l['id'] === 'price' ? 'telegram-bots' : 'telegram-bots/features')) ?>#<?= e($l['id']) ?>"><strong><?= e($l['label']) ?></strong></a></li>
<?php endforeach ?>
        </ul>
      </section>
<?php endforeach ?>
<?php foreach ($menu as $g): ?>
      <section class="sheet__group">
        <h3 class="sheet__h"><?= e(t($g['label'])) ?></h3>
        <ul class="sheet__rows">
<?php foreach ($g['rows'] as $r): ?>
          <li><a class="sheet__row header__link" href="<?= e($r[0]) ?>"<?= $r[4] === $cur ? ' aria-current="page"' : '' ?>><strong><?= e(t($r[1])) ?></strong><?php if ($r[2] !== ''): ?><span><?= e(t($r[2])) ?></span><?php endif ?></a></li>
<?php endforeach ?>
        </ul>
      </section>
<?php endforeach ?>
      <ul class="sheet__rows sheet__rows--solo"><li><a class="sheet__row header__link" href="<?= e(url('contact')) ?>"<?= $cur === 'contact' ? ' aria-current="page"' : '' ?>><strong><?= e(t('nav.contact')) ?></strong></a></li></ul>
    </div>
    <ul class="sheet__nav sheet__nav--account">
      <li><a class="sheet__link" href="<?= e(url('login')) ?>" rel="nofollow"><?= e(t('nav.login')) ?></a></li>
      <li><a class="sheet__link" href="<?= e(url('register')) ?>" rel="nofollow"><?= e(t('auth.register_title')) ?></a></li>
    </ul>
    <div class="sheet__foot">
      <?= ui_link(url('order'), (string) t('nav.start'), 'accent block') ?>
      <div class="sheet__tools">
        <?php $langs(false) ?>
        <?php require __DIR__ . '/theme-switch.php' ?>
      </div>
    </div>
  </div>
</div>
