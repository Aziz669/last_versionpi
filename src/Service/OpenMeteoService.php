<?php

namespace App\Service;

use Symfony\Contracts\HttpClient\HttpClientInterface;

/**
 * Service d'intégration de l'API Open-Meteo (météo gratuite, sans clé API)
 * @see https://open-meteo.com/en/docs
 */
class OpenMeteoService
{
    private const BASE_URL = 'https://api.open-meteo.com/v1/forecast';

    public function __construct(
        private readonly HttpClientInterface $httpClient,
        private readonly float $latitude = 48.8566,
        private readonly float $longitude = 2.3522,
    ) {
    }

    /**
     * Récupère la météo actuelle pour les coordonnées configurées
     * @return array{temp: float, code: int, description: string, vent: float, humidite?: int}|null
     */
    public function getCurrentWeather(): ?array
    {
        try {
            $response = $this->httpClient->request('GET', self::BASE_URL, [
                'query' => [
                    'latitude' => $this->latitude,
                    'longitude' => $this->longitude,
                    'current_weather' => true,
                    'timezone' => 'Europe/Paris',
                ],
                'timeout' => 5,
            ]);

            $data = $response->toArray();
            $current = $data['current_weather'] ?? null;

            if (!$current) {
                return null;
            }

            $code = (int) ($current['weathercode'] ?? 0);
            return [
                'temp' => (float) ($current['temperature'] ?? 0),
                'code' => $code,
                'description' => $this->getWeatherDescription($code),
                'vent' => (float) ($current['windspeed'] ?? 0),
            ];
        } catch (\Throwable $e) {
            return null;
        }
    }

    /**
     * Descriptions WMO (codes météo Open-Meteo)
     */
    private function getWeatherDescription(int $code): string
    {
        return match ($code) {
            0 => 'Ciel dégagé',
            1, 2, 3 => 'Partiellement nuageux',
            45, 48 => 'Brouillard',
            51, 53, 55 => 'Bruine',
            61, 63, 65 => 'Pluie',
            71, 73, 75 => 'Neige',
            77 => 'Neige en grains',
            80, 81, 82 => 'Averses',
            85, 86 => 'Averses de neige',
            95 => 'Orage',
            96, 99 => 'Orage avec grêle',
            default => 'Variable',
        };
    }
}
