<?php
namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

final class MvcController extends AbstractController
{
    #[Route('/', name: 'me_index')]
    public function index(): Response {
        return $this->render('mvc/index.html.twig');
    }

    #[Route('/about', name: 'app_about')]
    public function about(): Response {
        return $this->render('mvc/about.html.twig');
    }

    #[Route('/report', name: 'app_report')]
    public function report(): Response {
        return $this->render('mvc/report.html.twig');
    }
    #[Route('/lucky', name: 'app_lucky')]
public function lucky(): Response
{
    $number = random_int(1, 100);
    $quotes = [
        "Du har tur som en tok!",
        "Dagens nummer är magiskt.",
        "Slumpen är din bästa vän idag.",
        "Inte din dag? Vänta till nästa refresh!"
    ];

    return $this->render('mvc/lucky.html.twig', [
        'number' => $number,
        'quote' => $quotes[array_rand($quotes)],
    ]);
}


}

