<?php require_once __DIR__ . '/../partials/ui.php';
/** @var array $services (config/services.php) */
$link = fn(string $h): string => $h === '#websites' ? url('') . '#services' : (str_contains($h, '?') ? url(strstr($h, '?', true)) . strstr($h, '?') : url($h)); ?>
<?php $ph = ['label' => localized($services['title']), 'title' => localized($services['title']), 'sub' => localized($services['lede'])];
require __DIR__ . '/../partials/page-hero.php' ?>
<section class="section" aria-label="<?= e(localized($services['title'])) ?>">
  <div class="wrap">
    <ul class="svc-grid">
<?php foreach ($services['items'] as $id => $s): $icon = $s['icon']; ?>
      <li id="<?= e($id) ?>">
        <a class="svc-card" href="<?= e($link($s['href'])) ?>">
          <span class="svc-card__top"><span class="svc-card__ico"><?php require __DIR__ . '/../partials/service-icon.php' ?></span><span class="svc-card__go" aria-hidden="true">→</span></span>
          <h2 class="svc-card__name"><?= e(localized($s['name'])) ?></h2>
          <p><?= e(localized($s['text'])) ?></p>
        </a>
      </li>
<?php endforeach ?>
    </ul>
    <p class="svc-note"><?= e(localized($services['price'])) ?></p>
  </div>
</section>

<section class="section section--soft" aria-labelledby="svc-how">
  <div class="wrap">
    <div class="sec-head"><h2 class="h-lg" id="svc-how"><?= e(localized($services['how'])) ?></h2></div>
    <ol class="svc-how">
<?php foreach ($services['how_steps'] as $step): ?>
      <li><h3><?= e(localized($step['name'])) ?></h3><p><?= e(localized($step['text'])) ?></p></li>
<?php endforeach ?>
    </ol>
  </div>
</section>

<section class="section" aria-labelledby="svc-cta">
  <div class="wrap">
    <div class="band">
      <div>
        <h2 class="band__title" id="svc-cta"><?= e(localized($services['cta_title'])) ?></h2>
        <p class="band__sub"><?= e(localized($services['cta_text'])) ?></p>
      </div>
      <div class="band__actions"><?= ui_link(url('order'), localized($services['more']), 'light') ?></div>
    </div>
  </div>
</section>
