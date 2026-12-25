<?php
/** Shared by the TeleManager+ pages: data, the iPhone frame and the small builders. */
require_once __DIR__ . '/ui.php';
$vat = vat_mode();
$tm = require \Pixelite\Paths::root('config/bots-tm/' . \Pixelite\I18n::locale() . '.php');
$P = $tm['present'];
$calc = \Pixelite\BotCalculator::config();
$estimate = \Pixelite\BotCalculator::estimate($calc['years'][0], []);
$money = static fn(int $n): string => \Pixelite\BotCalculator::money($n);
$shots = 'bots-tm';   // /assets/bots-tm/<name>.webp (built by hand from the product's demo screens)
$img = static fn(string $n): string => asset($shots . '/' . $n . '.webp');
$br = static fn(string $s): string => implode('<br>', array_map('e', explode('|', $s)));
$tag = static fn(string $k): string => '<span class="tm-tag tm-tag--' . e($k) . '">' . e($tm['tags'][$k]) . '</span>';
// A screenshot that follows the site theme: <name>.webp plus, when it exists, <name>-dark.webp (bots.css shows one; hidden lazy images are never downloaded).
$paired = static fn(string $n): bool => is_file(\Pixelite\Paths::publicDir() . '/assets/' . $shots . '/' . $n . '-dark.webp');
$pic = static function (string $n, string $alt, int $w, int $h) use ($img, $paired): string {
    $tag = static fn(string $src, string $class): string => '<img' . $class . ' src="' . e($src) . '" alt="' . e($alt) . '" width="' . $w . '" height="' . $h . '" loading="lazy" decoding="async">';
    return $paired($n) ? $tag($img($n), ' class="shot--l"') . $tag($img($n . '-dark'), ' class="shot--d"') : $tag($img($n), '');
};
// iPhone frame drawn in CSS/SVG (own artwork): status bar and home indicator sit over the shot's empty top/bottom strips.
$device = static function (string $n, string $alt) use ($pic, $paired): string {
    return '<div class="ip' . ($paired($n) ? ' ip--pair' : '') . '"><div class="ip__body"><div class="ip__screen">'
        . $pic($n, $alt, 780, 1688)
        . '<span class="ip__status" aria-hidden="true"><span class="ip__time">9:41</span><span class="ip__island"></span><svg class="ip__icons" viewBox="0 0 68 12"><use href="#ip-status"/></svg></span>'
        . '<span class="ip__home" aria-hidden="true"></span></div></div></div>';
};
$phone = static function (string $n, string $cap) use ($device): string {
    return '<figure class="tm-ph">' . $device($n, $cap) . '<figcaption>' . e($cap) . '</figcaption></figure>';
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
$desk = static function () use ($tm, $pic): void {
    $d = $tm['desk'];
    echo '<section id="desktop" class="section tm-sec section--soft"><div class="wrap">';
    echo '<div class="tm-head tm-rv"><span class="tm-num">', e($d['eyebrow']), '</span><h2 class="h-lg">', implode('<br>', array_map('e', explode('|', $d['title']))), '</h2><p class="lede">', e($d['lead']), '</p></div>';
    echo '<div class="tm-show tm-rv" data-tm-tabs><div class="tm-tabs" role="tablist" aria-label="', e($d['label']), '">';
    foreach ($d['items'] as $i => $it) {
        echo '<button type="button" role="tab" id="tm-tab-', $i, '" aria-controls="tm-pane-', $i, '" aria-selected="', $i === 0 ? 'true' : 'false', '" tabindex="', $i === 0 ? '0' : '-1', '">', e($it['label']), '</button>';
    }
    echo '</div><div class="tm-win"><div class="tm-win__bar" aria-hidden="true"><i></i><i></i><i></i><span>Telegram · TeleManager+</span></div>';
    foreach ($d['items'] as $i => $it) {
        echo '<div class="tm-pane" id="tm-pane-', $i, '" role="tabpanel" aria-labelledby="tm-tab-', $i, '"', $i === 0 ? '' : ' hidden', '><div class="tm-win__scroll">', $pic($it['img'], $it['label'], 1440, 900), '</div><p class="tm-cap">', e($it['cap']), '</p></div>';
    }
    echo '</div></div></div></section>', "\n";
};
?>
<svg class="ip-defs" aria-hidden="true" focusable="false"><symbol id="ip-status" viewBox="0 0 68 12"><g fill="currentColor"><rect y="8" width="3" height="4" rx="1"/><rect x="4.6" y="5.5" width="3" height="6.5" rx="1"/><rect x="9.2" y="3" width="3" height="9" rx="1"/><rect x="13.8" width="3" height="12" rx="1"/><path d="M30 1.2c3 0 5.700 1.100 7.800 3l-1.600 1.700C34.500 4.400 32.400 3.500 30 3.500s-4.500.900-6.200 2.400l-1.600-1.700c2.100-1.900 4.800-3 7.800-3Zm0 4.3c1.800 0 3.400.7 4.6 1.8L30 12l-4.600-4.700c1.200-1.100 2.800-1.800 4.6-1.8Z"/><rect x="44" y="1" width="18" height="9" rx="2"/><rect x="65" y="3.800" width="1.800" height="3.400" rx=".9" opacity=".5"/></g><rect x="42.500" y=".25" width="21" height="10.500" rx="3" fill="none" stroke="currentColor" stroke-opacity=".4"/></symbol></svg>
