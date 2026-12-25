<?php
/** /telegram-bots[/<salon type>] — what a client buys, in pictures. Long feature lists live on /telegram-bots/features. */
require __DIR__ . '/../partials/bots-kit.php';
$loc = \Pixelite\I18n::locale();
$H = (require \Pixelite\Paths::root('config/bots-home.php'))[$loc];
$slug = $trade ?? 'lashes';
$T = $trades[$slug];
$say = static fn(array $v): string => (string) ($v[$loc] ?? $v['en']);
$sl = $loc === 'cs' ? 'cs' : 'en';   // demo screens exist in English and Czech
$sh = static fn(string $n): string => 't/' . $slug . '/' . $sl . '/' . $n;
$title = ($trade ?? null) === null ? $H['title'] : $say($T['h1']);
$lead = ($trade ?? null) === null ? $H['lead'] : $say($T['lead']);
$trIcons = require __DIR__ . '/../partials/trade-icons.php';
// tab order = $H['tabs']: client screens are phones, staff screens are computer windows
$views = [['phone', 'c-slots', 'c-slots'], ['phone', 'c-card', 'c-card'], ['desk', 'd-calendar', 'a-calendar'], ['desk', 'd-today', 'a-today'], ['desk', 'd-orders', 'a-payments']];
$carousel = static function (array $slides, array $labels) use ($device): void {
    $n = count($slides);
    echo '<ul class="tm-car__track">';
    foreach ($slides as $i => $name) {
        echo '<li class="tm-car__slide" data-pos="', (($i + intdiv($n, 2)) % $n) - intdiv($n, 2), '">', $device($name, $labels[$i]), '</li>';
    }
    echo '</ul>';
};
?>
<nav class="tm-who" aria-label="<?= e($H['choose']) ?>">
  <span class="tm-who__label"><?= e($H['choose']) ?></span>
  <ul>
<?php foreach ($trades as $id => $x): ?>
    <li><a href="<?= e(url('telegram-bots/' . $id)) ?>"<?= $id === ($trade ?? null) ? ' aria-current="page"' : '' ?>><?= $trIcons[$id] ?><span><?= e($say($x['name'])) ?></span></a></li>
<?php endforeach ?>
  </ul>
</nav>

<header class="tm-hero">
  <div class="wrap tm-hero__in">
    <div class="tm-hero__text">
      <div class="eyebrow"><span class="eyebrow__label">TeleManager+</span></div>
      <h1 class="tm-h1 tm-h1--page"><?= e($title) ?></h1>
      <p class="lede"><?= e($lead) ?></p>
      <p class="tm-price"><?= e($H['price']) ?></p>
      <div class="bhero__actions">
        <?= ui_link(url('order') . '?type=bot', (string) t('bots.cta_button'), 'accent') ?>
        <?= ui_link('#price', $P['calc']['title'], 'ghost') ?>
      </div>
    </div>
    <figure class="tm-win tm-herowin">
      <div class="tm-win__bar" aria-hidden="true"><i></i><i></i><i></i><span>Telegram · <?= e($T['studio']) ?></span></div>
      <?= $pic($sh('d-calendar'), $P['window'], 1440, 900) ?>
    </figure>
    <p class="tm-hint"><?= e($H['sample']) ?></p>
  </div>
  <div class="tm-car" data-tm-car role="group" aria-label="<?= e($H['all']) ?>">
<?php $slides = array_map($sh, ['c-home', 'c-slots', 'c-summary', 'a-calendar', 'c-card']); $carousel($slides, array_fill(0, 5, $T['studio'])); ?>
    <div class="tm-car__dots">
<?php foreach ($slides as $i => $name): ?>
      <button type="button" data-go aria-label="<?= $i + 1 ?> / <?= count($slides) ?>" aria-current="<?= $i === 0 ? 'true' : 'false' ?>"></button>
<?php endforeach ?>
    </div>
  </div>
</header>

<section class="section tm-how" aria-labelledby="how-title">
  <div class="wrap">
    <div class="sec-head sec-head--mid"><h2 class="h-lg" id="how-title"><?= e($H['how_title']) ?></h2></div>
    <ol class="tm-how__list">
<?php foreach ($H['how'] as $i => $step): ?>
      <li class="tm-how__step">
        <div class="tm-how__art">
<?php if ($i < 2): ?>
          <?= $device($sh($i === 0 ? 'c-slots' : 'a-calendar'), $step['t']) ?>
<?php else: ?>
          <div class="tm-chat" aria-hidden="true"><div class="tm-b"><?= e($H['reminder'][0]) ?></div><div class="tm-chips"><span><?= e($H['reminder'][1]) ?></span><span><?= e($H['reminder'][2]) ?></span></div></div>
<?php endif ?>
        </div>
        <h3><span class="tm-how__n" aria-hidden="true"><?= $i + 1 ?></span><?= e($step['t']) ?></h3>
        <p><?= e($step['x']) ?></p>
      </li>
<?php endforeach ?>
    </ol>
  </div>
</section>

<?php if (($trade ?? null) !== null): // situations are trade-specific, so the overview skips them ?>
<section class="section section--soft" aria-labelledby="for-title">
  <div class="wrap">
    <div class="sec-head sec-head--mid"><h2 class="h-lg" id="for-title"><?= e(str_replace('{name}', mb_strtolower($say($T['name'])), $H['moments_title'])) ?></h2></div>
    <ul class="tm-moments">
<?php foreach ($T['moments'][$loc] as $i => [$mt, $mx]): ?>
      <li><?= $trIcons[$slug] ?><h3><?= e($mt) ?></h3><p><?= e($mx) ?></p><?= in_array($i, $T['untested'] ?? [], true) ? $tag('new') : '' ?></li>
<?php endforeach ?>
    </ul>
  </div>
</section>
<?php endif ?>

<section class="section tm-showcase">
  <div class="wrap tm-cards">
<?php $cardImg = ['owner' => $sh('d-calendar'), 'money' => $sh('d-orders'), 'crm' => $sh('d-clients')];   /* stock is left to the features page: its demo screen is lash-specific */ foreach ($P['cards'] as $c): if (!isset($cardImg[$c['id']])) { continue; } ?>
    <a class="tm-card tm-card--wide" href="<?= e(url('telegram-bots/features') . '#' . $c['id']) ?>">
      <span class="tm-card__art"><?= $pic($cardImg[$c['id']], '', 1440, 900) ?></span>
      <span class="tm-card__t"><?= e($c['title']) ?></span>
      <span class="tm-card__x"><?= e($c['text']) ?></span>
    </a>
<?php endforeach ?>
  </div>
</section>

<section class="section section--soft tm-tour" aria-labelledby="show-title">
  <div class="wrap">
    <div class="sec-head sec-head--mid"><h2 class="h-lg" id="show-title"><?= e($H['show_title']) ?></h2></div>
    <div class="tm-feat" data-tm-tabs>
      <div class="tm-tabs" role="tablist" aria-label="<?= e($H['show_title']) ?>">
<?php foreach ($H['tabs'] as $i => $tb): ?>
        <button type="button" role="tab" id="tm-tab-<?= $i ?>" aria-controls="tm-pane-<?= $i ?>" aria-selected="<?= $i === 0 ? 'true' : 'false' ?>" tabindex="<?= $i === 0 ? '0' : '-1' ?>"><?= e($tb['label']) ?></button>
<?php endforeach ?>
      </div>
<?php foreach ($H['tabs'] as $i => $tb): [$kind, $shot] = $views[$i]; ?>
      <div class="tm-feat__pane" id="tm-pane-<?= $i ?>" role="tabpanel" aria-labelledby="tm-tab-<?= $i ?>"<?= $i === 0 ? '' : ' hidden' ?>>
        <div class="tm-feat__text">
          <h3><?= e($tb['title']) ?></h3>
          <p><?= e($tb['text']) ?></p>
          <ul><?php foreach ($tb['ticks'] as $k => $tick): ?><li><?= e($tick) ?><?= in_array($k, $tb['untested'] ?? [], true) ? ' ' . $tag('new') : '' ?></li><?php endforeach ?></ul>
        </div>
        <div class="tm-feat__art tm-feat__art--<?= $kind ?>">
<?php if ($kind === 'phone'): ?>
          <?= $device($sh($shot), $tb['title']) ?>
<?php else: ?>
          <div class="tm-win"><div class="tm-win__bar" aria-hidden="true"><i></i><i></i><i></i><span>Telegram · <?= e($T['studio']) ?></span></div><?= $pic($sh($shot), $tb['title'], 1440, 900) ?></div>
<?php endif ?>
        </div>
      </div>
<?php endforeach ?>
    </div>
  </div>
  <div class="tm-car tm-car--tabs" data-tm-car>
    <div class="tm-car__tabs" role="group" aria-label="<?= e($H['show_title']) ?>">
<?php foreach ($H['tabs'] as $i => $tb): ?>
      <button type="button" data-go aria-current="<?= $i === 0 ? 'true' : 'false' ?>"><?= e($tb['label']) ?></button>
<?php endforeach ?>
    </div>
<?php $carousel(array_map(static fn(array $v): string => $sh($v[2]), $views), array_column($H['tabs'], 'title')); ?>
    <div class="tm-car__foot">
<?php foreach ($H['tabs'] as $i => $tb): ?>
      <p class="tm-car__cap"<?= $i === 0 ? '' : ' hidden' ?>><strong><?= e($tb['title']) ?></strong> <?= e($tb['text']) ?></p>
<?php endforeach ?>
      <button type="button" class="tm-car__pause" data-pause data-pause-label="<?= e($P['tour']['pause']) ?>" data-play-label="<?= e($P['tour']['play']) ?>" aria-label="<?= e($P['tour']['pause']) ?>" hidden></button>
    </div>
  </div>
  <p class="tm-more-link"><?= ui_link(url('telegram-bots/features'), $H['features_link'], 'ghost') ?></p>
</section>

<section id="price" class="section section--soft" aria-labelledby="price-title">
  <div class="wrap">
    <?php $C = $P['calc']; $K = $H['calc']; $cur = (string) $C['currency']; ?>
    <form class="tm-calc" method="get" action="<?= e(url('order')) ?>" data-tm-calc data-once="<?= $estimate['once'] ?>" data-yearly="<?= $estimate['yearly'] ?>">
      <input type="hidden" name="type" value="bot">
      <div class="tm-calc__head">
        <h2 class="h-lg"><?= e($K['title']) ?></h2>
        <p class="lede"><?= e($K['lead']) ?></p>
<?php if (!empty($calc['example'])): ?>
        <p class="tm-calc__example"><strong><?= e($K['example']) ?>.</strong> <?= e($K['example_note']) ?></p>
<?php endif ?>
      </div>
      <div class="tm-calc__in">
        <div class="tm-calc__base">
          <span class="tm-calc__tick" aria-hidden="true"></span>
          <span><strong><?= e($K['base']) ?></strong><small><?= e($K['base_text']) ?></small></span>
          <b><?= $money($estimate['once']) ?> <?= e($cur) ?></b>
        </div>
        <fieldset>
          <legend><?= e($K['add']) ?></legend>
          <div class="tm-calc__opts">
<?php foreach ($calc['options'] as $id => $o): ?>
            <label class="tm-opt">
              <input type="checkbox" name="o_<?= e($id) ?>" value="1" data-once="<?= $o['once'] ?>" data-yearly="<?= $o['yearly'] ?>" data-label="<?= e(localized($o['label'])) ?>">
              <span class="tm-calc__tick" aria-hidden="true"></span>
              <span class="tm-opt__t"><?= e(localized($o['label'])) ?></span>
              <span class="tm-opt__x"><?= e(localized($o['desc'])) ?><?= empty($o['untested']) ? '' : ' ' . $tag($o['untested']) ?></span>
              <span class="tm-opt__p"><?php if ($o['once']): ?><b>+<?= $money($o['once']) ?> <?= e($cur) ?></b><?php endif ?><?php if ($o['yearly']): ?> <small>+<?= $money($o['yearly']) ?> <?= e($cur) ?> <?= e($K['per_year']) ?></small><?php endif ?></span>
            </label>
<?php endforeach ?>
          </div>
        </fieldset>
        <fieldset class="tm-calc__years">
          <legend><?= e($K['period']) ?></legend>
          <div class="tm-calc__seg">
<?php foreach ($calc['years'] as $y): ?>
            <label><input type="radio" name="years" value="<?= $y ?>" data-label="<?= e($K['year'][$y]) ?>"<?= $y === $estimate['years'] ? ' checked' : '' ?>><span><?= e($K['year'][$y]) ?></span></label>
<?php endforeach ?>
          </div>
        </fieldset>
        <div class="tm-calc__bar" aria-hidden="true">
          <span><?= e($K['total']) ?><b><span data-out="total"><?= $money($estimate['total']) ?></span> <?= e($cur) ?></b></span>
          <button type="submit" tabindex="-1"><?= e($C['cta']) ?></button>
        </div>
      </div>
      <div class="tm-calc__out">
        <div class="tm-calc__sum">
          <h3><?= e($K['summary']) ?></h3>
          <h4><?= e($K['once']) ?></h4>
          <ul data-lines="once"><li><span><?= e($K['development']) ?></span><b><?= $money($estimate['once']) ?> <?= e($cur) ?></b></li></ul>
          <h4><?= e($K['yearly']) ?></h4>
          <ul data-lines="yearly"><li><span><?= e($K['hosting']) ?></span><b><?= $money($estimate['yearly']) ?> <?= e($cur) ?></b></li></ul>
          <div aria-live="polite">
            <p class="tm-calc__total"><span><?= e($K['total']) ?> · <span data-out="years"><?= e($K['year'][$estimate['years']]) ?></span></span><b><?= e($C['from']) ?> <span data-out="total"><?= $money($estimate['total']) ?></span> <?= e($cur) ?></b></p>
            <div class="tm-calc__extra" data-tm-unpriced hidden><p><?= e($C['proposal']) ?></p><ul></ul></div>
          </div>
          <p class="tm-calc__estimate"><?= e($K['estimate']) ?></p>
          <p class="tm-calc__vat"><?php if ($vat !== ''): ?><?= e(legal_text('{vat}')) ?><?php else: ?><span class="placeholder"><?= e(t('vat.unset')) ?></span><?php endif ?></p>
          <?= ui_button((string) $C['cta'], 'accent block', ['type' => 'submit']) ?>
          <p class="tm-hint"><?= e($C['note']) ?></p>
        </div>
      </div>
    </form>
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
      <details class="faq__item">
        <summary class="faq__q"><?= e($H['faq_limits']) ?></summary>
        <ul class="faq__a tm-limits">
<?php foreach ($tm['limits']['items'] as $it): ?>
          <li><strong><?= e($it['b']) ?></strong> <?= e($it['t']) ?></li>
<?php endforeach ?>
        </ul>
      </details>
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
