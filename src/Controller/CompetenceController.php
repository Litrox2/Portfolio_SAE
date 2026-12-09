<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class CompetenceController extends AbstractController
{
    private const TITRES = [
        'ac11-01' => 'Maîtriser les lois fondamentales de l’électricité afin d’intervenir sur des équipements de réseaux et télécommunications',
        'ac11-02' => 'Comprendre l’architecture et les fondements des systèmes numériques, les principes du codage de l’information, des communications et de l’Internet',
        'ac11-03' => 'Configurer les fonctions de base du réseau local',
        'ac11-04' => 'Maîtriser les rôles et les principes fondamentaux des systèmes d’exploitation afin d’interagir avec ceux-ci pour la configuration et l’administration des réseaux et services fournis',
        'ac11-05' => 'Savoir identifier les dysfonctionnements du réseau local',
        'ac11-06' => 'Installer un poste client, expliquer la procédure mise en place',
        'ac12-01' => 'Mesurer et analyser les signaux',
        'ac12-02' => 'Caractériser des systèmes de transmissions élémentaires et découvrir la modélisation mathématique de leur fonctionnement',
        'ac12-03' => 'Déployer des supports de transmission',
        'ac12-04' => 'Connecter les systèmes de ToIP',
        'ac12-05' => 'Communiquer avec un tiers (client, collaborateur...) et adapter son discours et sa langue à son interlocuteur',
        'ac13-01' => 'Utiliser un système informatique et ses outils',
        'ac13-02' => 'Lire, exécuter, corriger et modifier un programme',
        'ac13-03' => 'Traduire un algorithme, dans un langage et pour un environnement donné',
        'ac13-04' => 'Connaître l’architecture et les technologies d’un site Web',
        'ac13-05' => 'Choisir les mécanismes de gestion de données adaptés au développement de l’outil et argumenter ses choix',
        'ac13-06' => 'S’intégrer dans un environnement propice au développement et au travail collaboratif',
    ];

    private const ACS_VOITURE_AUTONOME = [
        'ac13-03',
        'ac13-04',
        'ac13-02',
        'ac12-01',
        'ac12-02',
        'ac11-01',
    ];

    private const ACS_CABLAGE_CUIVRE = [
        'ac12-03',
        'ac12-01',
        'ac11-05',
    ];

    private const ACS_TP_ARDUINO = [
        'ac13-03',
        'ac13-02',
        'ac11-01',
    ];

    #[Route('/competence/{slug}', name: 'ac_detail', requirements: ['slug' => 'ac\d+-\d{2}'])]
    public function detail(string $slug): Response
    {
        $titre = self::TITRES[$slug] ?? null;

        if ($titre === null) {
            throw $this->createNotFoundException('Cette compétence n’existe pas.');
        }

        $description = $slug === 'ac11-03'
            ? 'Mise en pratique avec Packet Tracer : adressage IP, configuration du réseau local et mise en place d’un serveur web.'
            : 'Cette page pourra présenter les projets, les outils utilisés et les résultats liés à cet apprentissage critique.';

        $projetsAssocies = [];

        if (in_array($slug, self::ACS_VOITURE_AUTONOME, true)) {
            $projetsAssocies[] = [
                'titre' => 'Voiture autonome Arduino',
                'route' => 'project_vehicle',
            ];
        }

        if (in_array($slug, self::ACS_CABLAGE_CUIVRE, true)) {
            $projetsAssocies[] = [
                'titre' => 'TP — Câblage et test cuivre',
                'route' => 'tp_cablage_cuivre',
            ];
        }

        if (in_array($slug, self::ACS_TP_ARDUINO, true)) {
            $projetsAssocies[] = [
                'titre' => 'TP — Arduino, clavier et écran',
                'route' => 'tp_arduino_clavier_ecran',
            ];
        }

        return $this->render('competence/detail.html.twig', [
            'code' => strtoupper(str_replace('-', '.', $slug)),
            'ac' => [
                'titre' => $titre,
                'description' => $description,
            ],
            'projets_associes' => $projetsAssocies,
        ]);
    }
}
