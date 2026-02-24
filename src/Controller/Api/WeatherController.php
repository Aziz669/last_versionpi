<?php

namespace App\Controller\Api;

use App\Service\OpenMeteoService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api')]
class WeatherController extends AbstractController
{
    /**
     * API JSON : météo actuelle (Open-Meteo)
     * GET /api/meteo
     */
    #[Route('/meteo', name: 'app_api_meteo', methods: ['GET'])]
    public function meteo(OpenMeteoService $openMeteo): JsonResponse
    {
        $weather = $openMeteo->getCurrentWeather();

        if (!$weather) {
            return new JsonResponse(['error' => 'Météo indisponible'], 503);
        }

        return new JsonResponse($weather);
    }
}
