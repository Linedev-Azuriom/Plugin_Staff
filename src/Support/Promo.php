<?php

namespace Azuriom\Plugin\Staff\Support;

use Illuminate\Http\Client\Pool;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Throwable;

/**
 * Contenu de la carte de visite Linedev affichée en haut de l'administration.
 */
class Promo
{
    protected const MARKET = 'https://market.azuriom.com';

    public static function sites(): array
    {
        return [
            ['key' => 'linedev', 'name' => 'LineDev', 'url' => 'https://lank.li/linedev', 'logo' => 'linedev.webp'],
            ['key' => 'serveurliste', 'name' => 'ServeurListe', 'url' => 'https://lank.li/serveurliste-1', 'logo' => 'serveurliste.webp'],
            ['key' => 'lank', 'name' => 'Lank', 'url' => 'https://lank.li/lank-li', 'logo' => 'lank.webp'],
        ];
    }

    public static function resources(): array
    {
        $resources = [
            ['id' => 73, 'key' => 'staff', 'name' => 'Plugin Staff', 'icon' => 'bi-people-fill'],
            ['id' => 30, 'key' => 'modernpro', 'name' => 'Modern Pro', 'icon' => 'bi-layout-text-window'],
            ['id' => 71, 'key' => 'rainbow', 'name' => 'Rainbow', 'icon' => 'bi-stars'],
            ['id' => 171, 'key' => 'zodpress', 'name' => 'ZodPress', 'logo' => 'zodpress.svg'],
        ];
        $likes = self::likes(array_column($resources, 'id'));

        return array_map(fn (array $resource) => $resource + [
            'likes' => $likes[$resource['id']] ?? null,
            'url' => self::MARKET.'/resources/'.$resource['id'],
        ], $resources);
    }

    /**
     * Vrai si le site a déjà un lien de vote ServeurListe : lu dans la base du site
     * (plugin Vote), rien n'est envoyé ni demandé à l'extérieur.
     */
    public static function onServeurliste(): bool
    {
        try {
            return Schema::hasTable('vote_sites')
                && DB::table('vote_sites')->where('url', 'like', '%serveurliste.com%')->exists();
        } catch (Throwable) {
            return false;
        }
    }

    /**
     * Les compteurs sont lus en parallèle puis gardés en cache : la page ne doit
     * jamais attendre le market à chaque affichage. Un échec est retenté plus tôt.
     *
     * @return array<int, int>
     */
    protected static function likes(array $ids): array
    {
        $cached = Cache::get('staff.promo.likes');

        if (is_array($cached)) {
            return $cached;
        }

        $likes = [];

        try {
            $responses = Http::pool(fn (Pool $pool) => array_map(
                fn (int $id) => $pool->as((string) $id)->timeout(2)->get(self::MARKET.'/api/resources/'.$id), $ids
            ));

            foreach ($responses as $id => $response) {
                if ($response instanceof Response && $response->successful() && is_numeric($response->json('likes'))) {
                    $likes[(int) $id] = (int) $response->json('likes');
                }
            }
        } catch (Throwable) {
            // Market injoignable : la carte s'affiche sans les compteurs.
        }

        Cache::put('staff.promo.likes', $likes, count($likes) === count($ids) ? now()->addHours(6) : now()->addMinutes(10));

        return $likes;
    }
}
