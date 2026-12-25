<?php /** Compact icon tiles, one per service, linking to its card on /services. Expects $services (config/services.php). */ ?>
<ul class="svc-tiles">
<?php foreach ($services['items'] as $id => $s): $icon = $s['icon']; ?>
  <li><a class="svc-tile" href="<?= e(url('services')) ?>#<?= e($id) ?>"><?php require __DIR__ . '/service-icon.php' ?><span><?= e(localized($s['name'])) ?></span></a></li>
<?php endforeach ?>
</ul>
