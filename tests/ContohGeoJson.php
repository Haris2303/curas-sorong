<?php

// pembuat GeoJSON kecil untuk tes impor
trait ContohGeoJson
{
    private static function cincin(float $geser = 0.0): array
    {
        $x = 131.25 + $geser;

        return [[$x, -0.875], [$x + 0.005, -0.875], [$x + 0.005, -0.87], [$x, -0.875]];
    }

    private static function fitur(string $nama, ?array $geometri = null, ?string $distrik = null): array
    {
        return [
            'type' => 'Feature',
            'properties' => ['nama' => $nama] + ($distrik ? ['distrik' => $distrik] : []),
            'geometry' => $geometri ?? ['type' => 'Polygon', 'coordinates' => [self::cincin()]],
        ];
    }

    private static function koleksi(array ...$fitur): string
    {
        return json_encode(['type' => 'FeatureCollection', 'features' => $fitur]);
    }
}
