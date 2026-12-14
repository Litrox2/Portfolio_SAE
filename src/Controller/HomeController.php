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
                    'screenshots' => [
                        ['file' => 'APP1.png', 'title' => 'Overview', 'description' => 'The dashboard brings together homework, schedule, shopping, budget and quick notes, with a summary of what needs attention.'],
                        ['file' => 'APP2.png', 'title' => 'Homework', 'description' => 'Add an assignment with its subject, instructions and due date, then keep the task list up to date.'],
                        ['file' => 'APP3.png', 'title' => 'Schedule', 'description' => 'See upcoming homework in one place and sort the agenda to plan the week.'],
                        ['file' => 'APP4.png', 'title' => 'Shopping list', 'description' => 'Write down items to buy and manage the list from the app.'],
                        ['file' => 'APP5.png', 'title' => 'Budget', 'description' => 'Record income and expenses, add a note, and calculate the current balance.'],
                        ['file' => 'APP6.png', 'title' => 'Quick notes', 'description' => 'Capture short reminders with a title and a note, then clear them when they are no longer needed.'],
                    ],
                ],
                ['title' => 'Stark Varg', 'category' => 'Group presentation · BUT R&T', 'description' => 'A group presentation about the electric motorcycle, its technology and the role of computing in its systems.', 'slug' => 'stark-varg', 'symbol' => '02'],
                ['title' => 'Compétence « Connecter »', 'category' => 'Group oral presentation · BUT R&T', 'description' => 'A ten-minute group presentation on the Connect skill, shared with first-year students.', 'slug' => 'connecter', 'symbol' => '03'],
            ],
        ]);
    }
}
