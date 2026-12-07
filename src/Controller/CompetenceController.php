<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class CompetenceController extends AbstractController
{
    private const ACS = [
        'acc11-01' => [
            'titre' => 'Titre de l’AC 11.01',
            'description' => "Ce que tu as fait, les outils utilisés, ce que tu as appris.",
        ],
        'acc11-02' => [
            'titre' => 'Titre de l’AC 11.02',
            'description' => "Ta description ici.",
        ],
        // Ajoute les autres sur le même modèle :
        // 'acc12-01', 'acc13-01', etc.
    ];

    #[Route('/competence/{slug}', name: 'ac_detail', requirements: ['slug' => 'acc\d+-\d{2}'])]
    public function detail(string $slug): Response
    {
        $ac = self::ACS[$slug] ?? [
            'titre' => 'À venir',
            'description' => 'Cette page sera complétée bientôt.',
        ];

        return $this->render('competence/detail.html.twig', [
            'code' => strtoupper(str_replace('-', '.', $slug)),
            'ac' => $ac,
        ]);
    }
}