<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    // Affiche la page d'accueil ; son contenu est défini dans templates/home/index.html.twig.
    #[Route('/', name: 'app_home')]
    public function index(): Response
    {
        // Les trois réalisations d’origine restent accessibles depuis la page d’accueil.
        return $this->render('home/index.html.twig', [
            'projects' => [
                [
                    'title' => 'App Notes & Devoirs',
                    'category' => 'iPhone app · SwiftUI',
                    'description' => 'A personal app for organising notes and homework, with date sorting, priorities and a lock-screen widget.',
                    'slug' => 'app-notes-devoirs',
                    'symbol' => '01',
                ],
                ['title' => 'Stark Varg', 'category' => 'Group presentation · BUT R&T', 'description' => 'A group presentation about the electric motorcycle, its technology and the role of computing in its systems.', 'slug' => 'stark-varg', 'symbol' => '02'],
                ['title' => 'Compétence « Connecter »', 'category' => 'Group oral presentation · BUT R&T', 'description' => 'A ten-minute group presentation on the Connect skill, shared with first-year students.', 'slug' => 'connecter', 'symbol' => '03'],
            ],
        ]);
    }
}
