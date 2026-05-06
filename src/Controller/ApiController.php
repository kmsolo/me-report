<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ApiController extends AbstractController
{
    #[Route('/api/', name: 'app_api_index')]
    public function index(): Response
    {
        $routes = [
            [
                'path' => '/api/quote',
                'name' => 'Dagens citat',
                'description' => 'Slumpmässigt citat med datum och tidsstämpel',
            ],
        ];

        return $this->render('api/index.html.twig', [
            'routes' => $routes,
        ]);
    }

    #[Route('/api/quote', name: 'app_api_quote')]
    public function quote(): JsonResponse
    {
        $quotes = [
            'Små steg räcker långt.',
            'Kod blir bättre när man vågar förenkla.',
            'Det bästa sättet att lära sig är att bygga något som går att visa.',
        ];

        $now = new \DateTimeImmutable();

        return $this->json([
            'quote' => $quotes[array_rand($quotes)],
            'date' => $now->format('Y-m-d'),
            'timestamp' => $now->format(DATE_ATOM),
        ]);
    }
}