<?php

declare(strict_types=1);

namespace App\Service;

use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Contracts\Cache\CacheInterface;
use Symfony\Contracts\Cache\ItemInterface;

final readonly class RoadRouting
{
    public function __construct(
        private CacheInterface $cache,
        #[Autowire('%kernel.cache_dir%')] private string $cacheDir,
        #[Autowire('%env(NOMINATIM_URL)%')] private string $nominatimUrl,
        #[Autowire('%env(OSRM_URL)%')] private string $osrmUrl,
    ) {
    }

    /** @param list<string> $cities */
    public function route(array $cities): array
    {
        if (count($cities) < 2 || count($cities) > 5) {
            throw new \DomainException('Indiquez entre deux et cinq villes.');
        }

        $coordinates = [];
        foreach ($cities as $city) {
            $url = rtrim($this->nominatimUrl, '/').'/search?'.http_build_query([
                'city' => $city, 'countrycodes' => 'ma', 'format' => 'jsonv2', 'limit' => 1,
            ]);
            $position = $this->cachedRequest('nominatim', $url)[0] ?? [];
            $coordinates[] = self::coordinate($position);
        }

        $url = rtrim($this->osrmUrl, '/').'/route/v1/driving/'.implode(';', $coordinates)
            .'?overview=simplified&geometries=geojson&steps=false&generate_hints=false';
        $route = $this->cachedRequest('osrm', $url)['routes'][0] ?? [];
        $legs = $route['legs'] ?? [];
        $geometry = $route['geometry'] ?? [];
        if (count($legs) !== count($cities) - 1 || ($geometry['type'] ?? null) !== 'LineString') {
            throw new \DomainException('Aucun itinéraire routier n’a été trouvé.');
        }

        return [
            'distance' => (float) $route['distance'],
            'prices' => array_map(static fn (array $leg): int => self::suggestedPrice((float) $leg['distance']), $legs),
            'geometry' => $geometry,
        ];
    }

    public static function suggestedPrice(float $metres): int
    {
        return (int) round($metres * 0.05);
    }

    private static function coordinate(array $result): string
    {
        $latitude = filter_var($result['lat'] ?? null, FILTER_VALIDATE_FLOAT);
        $longitude = filter_var($result['lon'] ?? null, FILTER_VALIDATE_FLOAT);
        if ($latitude === false || $longitude === false || abs($latitude) > 90 || abs($longitude) > 180) {
            throw new \DomainException('Impossible de localiser une des villes.');
        }

        return sprintf('%.6F,%.6F', $longitude, $latitude);
    }

    private function cachedRequest(string $provider, string $url): array
    {
        return $this->cache->get('routing.'.$provider.'.'.hash('sha256', $url), function (ItemInterface $item) use ($provider, $url): array {
            $item->expiresAfter(604800);
            $directory = dirname($this->cacheDir);
            $lock = fopen($directory.'/routing-'.$provider.'.lock', 'c+');
            if (!$lock) {
                throw new \DomainException('Le service cartographique est temporairement indisponible.');
            }

            try {
                if (!flock($lock, LOCK_EX | LOCK_NB)) {
                    throw new \DomainException('Le service cartographique est occupé. Réessayez dans un instant.');
                }
                $previous = (float) stream_get_contents($lock);
                $wait = 1.1 - (microtime(true) - $previous);
                if ($wait > 0) {
                    usleep((int) ceil($wait * 1000000));
                }
                ftruncate($lock, 0);
                rewind($lock);
                fwrite($lock, (string) microtime(true));
                fflush($lock);

                $context = stream_context_create(['http' => [
                    'timeout' => 3,
                    'follow_location' => 0,
                    'header' => "Accept: application/json\r\n"
                        ."User-Agent: CovoiturageRegionalPFE/1.0 (+https://github.com/chekraouidriss/regional-carpooling)\r\n"
                        ."Referer: https://github.com/chekraouidriss/regional-carpooling\r\n",
                ]]);
                $body = @file_get_contents($url, false, $context, 0, 1500000);
                $data = $body === false ? null : json_decode($body, true);
                if (!is_array($data)) {
                    throw new \DomainException('Le service cartographique est temporairement indisponible.');
                }

                return $data;
            } finally {
                fclose($lock);
            }
        });
    }
}
