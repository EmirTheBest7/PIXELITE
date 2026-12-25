<?php
declare(strict_types=1);

namespace Pixelite\Controllers;

use Pixelite\Design;
use Pixelite\I18n;
use Pixelite\Paths;
use Pixelite\Request;
use Pixelite\Response;
use Pixelite\TemplateCatalog;

final class PageController extends BaseController
{
    public function home(): Response
    {
        return $this->page('home', '');
    }

    public function pricing(): Response
    {
        return $this->page('pricing', 'pricing');
    }

    public function services(): Response
    {
        return $this->page('services', 'services', ['services' => require Paths::root('config/services.php')]);
    }

    /** $slug: null = overview, 'features' = the full list, otherwise a salon type from config/bots-trades.json. */
    public function bots(Request $r, ?string $slug = null): Response
    {
        $trades = json_decode((string) file_get_contents(Paths::root('config/bots-trades.json')), true);
        if ($slug !== null && $slug !== 'features' && !isset($trades[$slug])) {
            return \Pixelite\notFound($r);
        }
        if ($slug === null) {
            return $this->page('bots', 'telegram-bots', ['trades' => $trades, 'trade' => null]);
        }
        if (Design::isLegacy()) {       // the legacy design has one short bots page
            return Response::redirect(url('telegram-bots'), 302);
        }
        $copy = require Paths::root('config/bots-home.php');
        $c = $copy[I18n::locale()];
        if ($slug === 'features') {
            return $this->page('bots-features', 'telegram-bots/features', [], 200, ['title' => 'TeleManager+ – ' . $c['features_title'] . ' | Pixelite.cz', 'description' => $c['features_lead']]);
        }
        $t = $trades[$slug];
        $say = static fn(array $v): string => (string) ($v[I18n::locale()] ?? $v['en']);
        return $this->page('bots', 'telegram-bots/' . $slug, ['trades' => $trades, 'trade' => $slug], 200, ['title' => $say($t['h1']) . ' | Pixelite.cz', 'description' => $say($t['lead'])]);
    }

    public function process(): Response
    {
        return $this->page('process', 'process');
    }

    /** ?template=<slug> (from a design page) is validated against the catalog; the view only ever sees trusted catalog data, never the raw request value. */
    public function contact(Request $r): Response
    {
        $entry = TemplateCatalog::find($r->query('template'));
        return $this->page('contact', 'contact', ['design' => $entry !== null ? TemplateCatalog::localized($entry) : null]);
    }

    public function careers(): Response
    {
        return $this->page('careers', 'careers', ['vacancies' => \Pixelite\Careers::all(true)]);
    }

    public function team(): Response
    {
        return $this->page('team', 'team', ['members' => require Paths::root('config/team.php')]);
    }

    public function cookies(Request $r): Response
    {
        return $this->page('cookies', 'cookies', ['sessionCookie' => \Pixelite\Session::cookieName($r), 'builderCookie' => \Pixelite\Editor\Builder\Anon\AnonWorkspaces::cookieName($r)]);
    }

    public function terms(): Response
    {
        return $this->page('terms', 'terms');
    }

    public function privacy(): Response
    {
        return $this->page('privacy', 'privacy');
    }

    /** Reachable by URL but deliberately unlinked, noindex and absent from the sitemap until real projects exist. */
    public function portfolio(): Response
    {
        $projects = require Paths::root('config/portfolio.php');
        return $this->page('portfolio', 'portfolio', ['projects' => $projects], 200, ['robots' => 'noindex,nofollow']);
    }
}
