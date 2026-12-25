<?php
declare(strict_types=1);

namespace Pixelite;

/** TeleManager+ price estimate. Every value is decided on the server: the request only picks whitelisted option ids and a number of years. */
final class BotCalculator
{
    /** @return array{years:int[],options:array<string,array{once:?int,yearly:?int,label:array<string,string>}>} */
    public static function config(): array
    {
        return require Paths::root('config/bot-pricing.php');
    }

    /** Base prices in whole CZK, taken from the published price cards (digits only). @return array{once:int,yearly:int} */
    public static function base(): array
    {
        $amount = [];
        foreach ((array) t('bots.price_cards') as $card) {
            $amount[$card['id']] = (int) preg_replace('/\D+/', '', (string) ($card['amount'] ?? ''));
        }
        return ['once' => $amount['dev'] ?? 0, 'yearly' => $amount['hosting'] ?? 0];
    }

    /**
     * @param string[] $selected
     * @return array{years:int,ids:string[],once:int,yearly:int,total:int,unpriced:string[]}
     */
    public static function estimate(int $years, array $selected, ?array $config = null): array
    {
        $config ??= self::config();
        $years = in_array($years, $config['years'], true) ? $years : $config['years'][0];
        ['once' => $once, 'yearly' => $yearly] = self::base();
        $ids = $unpriced = [];
        foreach ($config['options'] as $id => $o) {
            if (!in_array($id, $selected, true)) {
                continue;
            }
            $ids[] = $id;
            if ($o['once'] === null && $o['yearly'] === null) {
                $unpriced[] = $id;
                continue;
            }
            $once += (int) $o['once'];
            $yearly += (int) $o['yearly'];
        }
        return ['years' => $years, 'ids' => $ids, 'once' => $once, 'yearly' => $yearly, 'total' => $once + $years * $yearly, 'unpriced' => $unpriced];
    }

    /** "10 000" with non-breaking spaces (the format of the price cards). */
    public static function money(int $czk): string
    {
        return number_format($czk, 0, '', "\u{00A0}");
    }
}
