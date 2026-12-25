<?php /** @var array $services (config/services.php) */ ?>
<section class="sect sect--padding-top sect--padding-bottom" aria-labelledby="svc-title">
  <div class="container">
    <div class="row row--center">
      <h1 class="row__title" id="svc-title"><?= e(localized($services['title'])) ?></h1>
      <h2 class="row__sub"><?= e(localized($services['lede'])) ?></h2>
    </div>
    <ul class="factors">
<?php foreach ($services['items'] as $id => $s): ?>
      <li id="<?= e($id) ?>"><strong><?= e(localized($s['name'])) ?></strong> – <?= e(localized($s['text'])) ?></li>
<?php endforeach ?>
    </ul>
    <p class="page-intro"><?= e(localized($services['price'])) ?></p>
    <p class="consult__cta"><a class="btn btn--revert btn--auto" href="<?= e(url('order')) ?>"><?= e(localized($services['more'])) ?></a></p>
  </div>
</section>
