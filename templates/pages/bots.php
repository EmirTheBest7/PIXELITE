<?php
/** /telegram-bots — TeleManager+. Copy comes from config/bots-tm/<locale>.php (same shape in all four languages); price, steps, FAQ and CTA reuse the existing bots.* keys. */
require_once __DIR__ . '/../partials/ui.php';
$vat = vat_mode();
$tm = require \Pixelite\Paths::root('config/bots-tm/' . \Pixelite\I18n::locale() . '.php');
$shots = 'bots-tm';   // /assets/bots-tm/<name>.webp (built by hand from the product's demo screens)
$img = static fn(string $n): string => asset($shots . '/' . $n . '.webp');
$br = static fn(string $s): string => implode('<br>', array_map('e', explode('|', $s)));
$tag = static fn(string $k): string => '<span class="tm-tag tm-tag--' . e($k) . '">' . e($tm['tags'][$k]) . '</span>';
$phone = static function (string $n, string $cap) use ($img): string {
    return '<figure class="tm-ph"><div class="tm-frame"><img src="' . e($img($n)) . '" alt="' . e($cap) . '" width="780" height="1688" loading="lazy" decoding="async"></div><figcaption>' . e($cap) . '</figcaption></figure>';
};
$rail = static function (array $shots) use ($phone): void {
    echo '<div class="tm-rail tm-rv" data-n="' . count($shots) . '">';
    foreach ($shots as $s) { echo $phone($s['img'], $s['cap']); }
    echo '</div>', "\n";
};
$chat = static function (?array $rows): void {
    if (!$rows) { return; }
    echo '<div class="tm-chat tm-rv" aria-hidden="true">';
    foreach ($rows as $r) {
        if ($r['k'] === 'chips') { echo '<div class="tm-chips">'; foreach ($r['v'] as $c) { echo '<span>', e($c), '</span>'; } echo '</div>'; }
        else { echo '<div class="tm-b', $r['k'] === 'me' ? ' tm-b--me' : '', '">', e($r['v']), '</div>'; }
    }
    echo '</div>', "\n";
};
$head = static function (string $num, string $label, string $title, string $lead) use ($br): void {
    echo '<div class="tm-head tm-rv"><span class="tm-num">', e($num), ' · ', e($label), '</span><h2 class="h-lg">', $br($title), '</h2><p class="lede">', e($lead), '</p></div>', "\n";
};
$desk = static function () use ($tm, $img): void {
    $d = $tm['desk'];
    echo '<section id="desktop" class="section tm-sec"><div class="wrap">';
    echo '<div class="tm-head tm-rv"><span class="tm-num">', e($d['eyebrow']), '</span><h2 class="h-lg">', implode('<br>', array_map('e', explode('|', $d['title']))), '</h2><p class="lede">', e($d['lead']), '</p></div>';
    echo '<div class="tm-show tm-rv" data-tm-tabs><div class="tm-tabs" role="tablist" aria-label="', e($d['label']), '">';
    foreach ($d['items'] as $i => $it) {
        echo '<button type="button" role="tab" id="tm-tab-', $i, '" aria-controls="tm-pane-', $i, '" aria-selected="', $i === 0 ? 'true' : 'false', '" tabindex="', $i === 0 ? '0' : '-1', '">', e($it['label']), '</button>';
    }
    echo '</div><div class="tm-win"><div class="tm-win__bar" aria-hidden="true"><i></i><i></i><i></i><span>Telegram · TeleManager+</span></div>';
    foreach ($d['items'] as $i => $it) {
        echo '<div class="tm-pane" id="tm-pane-', $i, '" role="tabpanel" aria-labelledby="tm-tab-', $i, '"', $i === 0 ? '' : ' hidden', '><div class="tm-win__scroll"><img src="', e($img($it['img'])), '" alt="', e($it['label']), '" width="1440" height="900"', $i === 0 ? '' : ' loading="lazy"', ' decoding="async"></div><p class="tm-cap">', e($it['cap']), '</p></div>';
    }
    echo '</div></div></div></section>', "\n";
};
?>
<header class="tm-hero">
  <div class="wrap tm-hero__in">
    <div class="tm-hero__text">
      <div class="eyebrow"><span class="eyebrow__label"><?= e($tm['hero']['eyebrow']) ?></span></div>
      <h1 class="tm-h1">TeleManager<span>+</span></h1>
      <p class="tm-sub"><?= e($tm['hero']['sub']) ?></p>
      <p class="lede"><?= e($tm['hero']['lead']) ?></p>
      <div class="bhero__actions">
        <?= ui_link(url('order') . '?type=bot', (string) t('bots.cta_button'), 'accent') ?>
        <?= ui_link('#features', $tm['hero']['more'], 'ghost') ?>
      </div>
      <p class="tm-hint"><?= e($tm['hero']['note']) ?></p>
    </div>
    <div class="tm-stage" aria-hidden="false">
      <?= $phone('c-home', $tm['hero']['alt_home']) ?>
      <?= $phone('c-slots', $tm['hero']['alt_slots']) ?>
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

<?php foreach ($tm['sections'] as $i => $s): ?>
<section id="<?= e($s['id']) ?>" class="section tm-sec<?= $i % 2 === 0 ? ' section--soft' : '' ?>">
  <div class="wrap">
<?php $head($s['num'], $s['label'], $s['title'], $s['lead']); $chat($s['chat']); if ($s['shots']) { $rail($s['shots']); } ?>
    <div class="tm-args">
<?php foreach ($s['args'] as $a): ?>
      <article class="tm-arg tm-rv"><h3><?= e($a['h']) ?></h3><p><?= e($a['p']) ?></p><div class="tm-tags"><?php foreach ($a['tags'] as $k) { echo $tag($k); } ?></div></article>
<?php endforeach ?>
    </div>
  </div>
</section>
<?php if ($s['id'] === 'owner') { $desk(); } ?>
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

<section id="price" class="section section--soft" aria-labelledby="price-title">
  <div class="wrap">
    <div class="sec-head">
      <h2 class="h-lg" id="price-title"><?= e(t('bots.price_title')) ?></h2>
      <p class="lede"><?= e(t('bots.price_intro')) ?> <?php if ($vat !== ''): ?><?= e(legal_text('{vat}')) ?><?php else: ?><span class="placeholder"><?= e(t('vat.unset')) ?></span><?php endif ?></p>
    </div>
    <div class="scope">
<?php foreach (t('bots.price_cards') as $c): ?>
      <div class="scope__card<?= $c['id'] === 'dev' ? ' is-main' : '' ?>" data-bot-price="<?= e($c['id']) ?>">
        <h3 class="scope__name"><?= e($c['name']) ?></h3>
<?php if (isset($c['amount'])): ?>
        <p class="pkg__price"><?php if (isset($c['from'])): ?><span class="pkg__from"><?= e($c['from']) ?></span> <?php endif ?><span class="pkg__amount"><?= e($c['amount']) ?></span> <span class="pkg__cur"><?= e($c['currency']) ?></span> <span class="pkg__from"><?= e($c['per']) ?></span></p>
<?php endif ?>
<?php if (isset($c['billing'])): ?>
        <p class="bill"><?= e($c['billing']) ?></p>
<?php endif ?>
        <p class="pkg__note"><?= e($c['text']) ?></p>
<?php if (!empty($c['list'])): ?>
        <ul class="scope__list scope__list--yes">
<?php foreach ($c['list'] as $f): ?>
          <li><?= e($f) ?></li>
<?php endforeach ?>
        </ul>
<?php endif ?>
      </div>
<?php endforeach ?>
    </div>
  </div>
</section>

<section class="section" aria-labelledby="steps-title">
  <div class="wrap">
    <div class="sec-head"><h2 class="h-lg" id="steps-title"><?= e(t('bots.steps_title')) ?></h2></div>
    <div class="bsteps">
<?php foreach (t('bots.steps') as $i => $s): ?>
      <div class="bstep">
        <span class="bstep__n" aria-hidden="true"><?= $i + 1 ?></span>
        <h3 class="bstep__t"><?= e($s['title']) ?></h3>
        <p class="bstep__x"><?= e($s['text']) ?></p>
      </div>
<?php endforeach ?>
    </div>
  </div>
</section>

<section class="section section--soft" aria-labelledby="fit-title">
  <div class="wrap">
    <div class="scope__card tm-fit">
      <h2 class="scope__name" id="fit-title"><?= e(t('bots.fit_title')) ?></h2>
      <p class="pkg__note"><?= e(t('bots.fit_text')) ?></p>
    </div>
  </div>
</section>

<section id="faq" class="section" aria-labelledby="faq-title">
  <div class="wrap">
    <div class="sec-head"><h2 class="h-lg" id="faq-title"><?= e(t('bots.faq_title')) ?></h2></div>
    <div class="faq">
<?php foreach (t('bots.faq') as $item): ?>
      <details class="faq__item">
        <summary class="faq__q"><?= e($item['q']) ?></summary>
        <p class="faq__a"><?= e($item['a']) ?></p>
      </details>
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
