<?php
/** /telegram-bots/features — the full feature list of the reference build. */
require __DIR__ . '/../partials/bots-kit.php';
$H = (require \Pixelite\Paths::root('config/bots-home.php'))[\Pixelite\I18n::locale()];
?>
<header class="tm-hero tm-hero--plain">
  <div class="wrap tm-hero__in">
    <div class="tm-hero__text">
      <div class="eyebrow"><span class="eyebrow__label">TeleManager+</span></div>
      <h1 class="tm-h1 tm-h1--page"><?= e($H['features_title']) ?></h1>
      <p class="lede"><?= e($H['features_lead']) ?></p>
      <div class="bhero__actions">
        <?= ui_link(url('order') . '?type=bot', (string) t('bots.cta_button'), 'accent') ?>
        <?= ui_link(url('telegram-bots'), $H['back'], 'ghost') ?>
      </div>
    </div>
  </div>
</header>

<section class="section tm-facts">
  <div class="wrap">
    <div class="bfacts">
<?php foreach (t('bots.facts') as $f): ?>
      <div class="bfact"><p class="bfact__n"><?= e($f['n']) ?></p><p class="bfact__t"><?= e($f['t']) ?></p></div>
<?php endforeach ?>
    </div>
  </div>
</section>

<section id="features" class="section tm-sec tm-intro">
  <div class="wrap">
    <div class="tm-head tm-rv">
      <span class="tm-num"><?= e($tm['intro']['eyebrow']) ?></span>
      <h2 class="h-lg"><?= e($tm['intro']['title']) ?></h2>
      <p class="lede"><?= e($tm['intro']['lead']) ?></p>
      <ul class="tm-legend">
<?php foreach ($tm['legend'] as $l): ?>
        <li><?= $tag($l['tag']) ?> <span><?= e($l['text']) ?></span></li>
<?php endforeach ?>
      </ul>
      <p class="tm-hint"><?= e($tm['note']) ?></p>
    </div>
  </div>
</section>

<?php $desk(); ?>

<?php foreach ($tm['sections'] as $i => $s): $args = array_merge($s['args'], $tm['fresh'][$s['id']] ?? []); ?>
<section id="<?= e($s['id']) ?>" class="section tm-sec<?= $i % 2 === 0 ? ' section--soft' : '' ?>">
  <div class="wrap">
<?php $head($s['num'], $s['label'], $s['title'], $s['lead']); $chat($s['chat']); if ($s['shots']) { $rail($s['shots']); } ?>
    <details class="tm-more" data-tm-more>
      <summary><?= e(str_replace('{n}', (string) count($args), $P['more'])) ?></summary>
      <div class="tm-args">
<?php foreach ($args as $a): ?>
        <article class="tm-arg tm-arg--in"><h3><?= e($a['h']) ?></h3><p><?= e($a['p']) ?></p><div class="tm-tags"><?php foreach ($a['tags'] as $k) { echo $tag($k); } ?></div></article>
<?php endforeach ?>
      </div>
    </details>
  </div>
</section>
<?php endforeach ?>

<?php $o = $tm['ops']; ?>
<section id="ops" class="section tm-sec section--soft">
  <div class="wrap">
<?php $head($o['num'], $o['label'], $o['title'], $o['lead']); $rail($o['shots']); ?>
    <div class="tm-mods">
<?php foreach ($o['mods'] as $m): ?>
      <div class="tm-mod tm-rv"><b><?= e($m['n']) ?></b><span><?= e($m['d']) ?></span></div>
<?php endforeach ?>
    </div>
    <p class="tm-fine tm-rv"><?= e($o['fine']) ?></p>
  </div>
</section>

<?php $L = $tm['limits']; ?>
<section id="limits" class="section tm-sec">
  <div class="wrap">
    <div class="tm-head tm-rv"><span class="tm-num"><?= e($L['eyebrow']) ?></span><h2 class="h-lg"><?= e($L['title']) ?></h2><p class="lede"><?= e($L['lead']) ?></p></div>
    <div class="tm-limits">
<?php foreach ($L['items'] as $it): ?>
      <div class="tm-limit tm-rv"><b><?= e($it['b']) ?></b><?= e($it['t']) ?></div>
<?php endforeach ?>
    </div>
  </div>
</section>

<section class="section" aria-labelledby="cta-title">
  <div class="wrap">
    <div class="tm-cta">
      <div>
        <h2 class="h-lg" id="cta-title"><?= e(t('bots.cta_title')) ?></h2>
        <p class="lede"><?= e(t('bots.cta_text')) ?></p>
      </div>
      <div class="bhero__actions">
        <?= ui_link(url('order') . '?type=bot', (string) t('bots.cta_button'), 'accent') ?>
        <?= ui_link(url('pricing'), (string) t('bots.cta_secondary'), 'ghost') ?>
      </div>
    </div>
  </div>
</section>
