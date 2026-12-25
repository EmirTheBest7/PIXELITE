<?php $c = company(); $brand = '<span>pixelite<i>.cz</i></span>';
$svc = t('services.items')[0]; $bot = t('bots.price_cards')[0];
$author = (require \Pixelite\Paths::root('config/team.php'))[0]['name'] ?? '';
$initials = ''; foreach (array_slice(preg_split('/\s+/u', trim($author)) ?: [], 0, 2) as $w) { $initials .= mb_strtoupper(mb_substr($w, 0, 1)); }
$builderOn = \Pixelite\Editor\Builder\Anon\AnonWorkspaces::offered(); ?>
<footer class="footer">
  <div class="footer__stage" aria-hidden="true"></div>
  <p class="footer__wordmark" aria-hidden="true">pixelite</p>
  <div class="footer__fog" aria-hidden="true"></div>
  <div class="wrap footer__content">
    <div class="fbrand">
      <a class="footer__brand" href="<?= e(url('')) ?>" aria-label="<?= e(t('a11y.home')) ?>"><?= brand_mark(30) ?><?= $brand ?></a>
      <h2 class="fbrand__title"><?= e(t('footer.title')) ?></h2>
      <p class="fbrand__text"><?= e(t('footer.text')) ?></p>
      <?= ui_link(url('order'), (string) t('nav.start'), 'accent sm') ?>
      <address class="footer__company">
        <span class="footer__co-label"><?= e(t('company.ico')) ?></span> <?= company_field('ico') ?>
<?php if ($c['dic'] !== ''): ?>
        <span aria-hidden="true">·</span> <span class="footer__co-label"><?= e(t('company.dic')) ?></span> <?= e($c['dic']) ?>
<?php endif ?><br>
<?php if ($c['register'] !== ''): ?>
        <?= e($c['register']) ?><br>
<?php endif ?>
        <span class="footer__co-label"><?= e(t('company.email')) ?></span> <?php if ($c['email'] !== ''): ?><a href="mailto:<?= e($c['email']) ?>"><?= e($c['email']) ?></a><?php else: ?><?= company_field('email') ?><?php endif ?>
<?php if ($c['phone'] !== ''): ?><br>
        <span class="footer__co-label"><?= e(t('company.phone')) ?></span> <a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $c['phone'])) ?>"><?= e($c['phone']) ?></a>
<?php endif ?>
      </address>
      <p class="fbrand__copy"><?= e(t('footer.rights', ['year' => date('Y')])) ?></p>
<?php if ($author !== ''): ?>
      <p class="fbrand__by"><?= e(t('footer.built')) ?> <span class="fbrand__heart" role="img" aria-label="<?= e(t('footer.love')) ?>">💙</span> <?= e(t('footer.by')) ?> <span class="fbrand__author"><span class="fbrand__avatar" aria-hidden="true"><?= e($initials) ?></span><?= e($author) ?></span></p>
<?php endif ?>
      <ul class="fchips">
        <li class="fchip"><span class="fchip__dot" aria-hidden="true"></span><?= e($svc['name']) ?> · <?= e($svc['from']) ?> <?= e($svc['amount']) ?> <?= e($svc['currency']) ?></li>
        <li class="fchip"><span class="fchip__dot" aria-hidden="true"></span><?= e(t('footer.bots')) ?> · <?= e($bot['from']) ?> <?= e($bot['amount']) ?> <?= e($bot['currency']) ?></li>
        <li class="fchip"><?= e(implode(' · ', array_map('strtoupper', \Pixelite\I18n::LOCALES))) ?></li>
      </ul>
      <?php require __DIR__ . '/theme-switch.php' ?>
    </div>
    <nav class="fcol" aria-label="<?= e(t('nav.services')) ?>">
      <h3 class="fcol__title"><?= e(t('nav.services')) ?></h3>
      <ul class="fcol__list">
        <li><a class="footer__link" href="<?= e(url('')) ?>#services"><?= e(t('menu.websites')) ?></a></li>
        <li><a class="footer__link" href="<?= e(url('services')) ?>"><?= e(t('menu.all_services')) ?></a></li>
        <li><a class="footer__link" href="<?= e(url('telegram-bots')) ?>"><?= e(t('footer.bots')) ?></a></li>
        <li><a class="footer__link" href="<?= e(url('templates')) ?>"><?= e(t('nav.templates')) ?></a></li>
<?php if ($builderOn): ?>
        <li><a class="footer__link" href="<?= e(url('builder')) ?>"><?= e(t('nav.builder')) ?></a></li>
<?php endif ?>
        <li><a class="footer__link" href="<?= e(url('order')) ?>"><?= e(t('footer.order')) ?></a></li>
      </ul>
    </nav>
    <nav class="fcol" aria-label="<?= e(t('menu.company')) ?>">
      <h3 class="fcol__title"><?= e(t('menu.company')) ?></h3>
      <ul class="fcol__list">
        <li><a class="footer__link" href="<?= e(url('pricing')) ?>"><?= e(t('footer.pricing')) ?></a></li>
        <li><a class="footer__link" href="<?= e(url('process')) ?>"><?= e(t('footer.process')) ?></a></li>
        <li><a class="footer__link" href="<?= e(url('team')) ?>"><?= e(t('footer.team')) ?></a></li>
        <li><a class="footer__link" href="<?= e(url('careers')) ?>"><?= e(t('footer.careers')) ?></a></li>
        <li><a class="footer__link" href="<?= e(url('contact')) ?>"><?= e(t('footer.contact')) ?></a></li>
        <li><a class="footer__link" href="<?= e(url('login')) ?>"><?= e(t('footer.login')) ?></a></li>
      </ul>
    </nav>
    <nav class="fcol" aria-label="<?= e(t('footer.legal')) ?>">
      <h3 class="fcol__title"><?= e(t('footer.legal')) ?></h3>
      <ul class="fcol__list">
        <li><a class="footer__link" href="<?= e(url('privacy')) ?>"><?= e(t('footer.privacy')) ?></a></li>
        <li><a class="footer__link" href="<?= e(url('cookies')) ?>"><?= e(t('footer.cookies')) ?></a></li>
        <li><a class="footer__link" href="<?= e(url('terms')) ?>"><?= e(t('footer.terms')) ?></a></li>
        <li><a class="footer__link" href="<?= e(url('cookies')) ?>#settings" data-cookie-settings><?= e(t('footer.cookie_settings')) ?></a></li>
        <li><a class="footer__link footer__link--version" href="<?= e(url_other_design($meta['path'])) ?>" rel="nofollow" data-design-switch><?= e(t('nav.legacy')) ?></a></li>
      </ul>
    </nav>
  </div>
</footer>
