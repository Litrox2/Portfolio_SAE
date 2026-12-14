<?php

namespace App\Controller;

use App\Dto\RegistrationData;
use App\Form\RegistrationType;
use App\Service\CvContentProvider;
use Dompdf\Dompdf;
use Dompdf\Options;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\PhpWord;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\ResponseHeaderBag;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\Routing\Attribute\Route;

/** Regroupe les pages éditoriales, le CV et l’inscription temporaire sans base de données. */
final class PortfolioController extends AbstractController
{
    #[Route('/loisirs', name: 'app_hobbies')]
    public function hobbies(): Response
    {
        // Ces photos personnelles illustrent les réseaux, l’Arduino et les projets embarqués.
        return $this->render('pages/hobbies.html.twig', [
            'gallery' => [
                ['file' => 'cablagecuivre.jpg', 'alt' => 'Raccordement des conducteurs d’un câble réseau cuivre.', 'title' => 'Building network links', 'text' => 'Hands-on cabling work: preparing a copper link and checking that each pair is connected correctly.'],
                ['file' => 'testcuivre.jpg', 'alt' => 'Testeur de câble réseau affichant les mesures des paires.', 'title' => 'Testing the cable', 'text' => 'A practical way to find wiring faults and understand how a physical link affects a network.'],
                ['file' => 'clavierarduino.jpg', 'alt' => 'Montage Arduino avec clavier matriciel et petit écran.', 'title' => 'Connected devices', 'text' => 'A small Arduino exercise combining a keypad, a display and a program that reacts to user input.'],
                ['file' => 'IMG_1970.PNG', 'alt' => 'Écran de télémétrie d’un véhicule piloté par Arduino.', 'title' => 'Embedded projects', 'text' => 'I enjoy connecting software and hardware, then making the system status easy to understand.'],
                ['file' => 'rocket-league.webp', 'alt' => 'Visuel du jeu vidéo Rocket League.', 'title' => 'Video games', 'text' => 'I enjoy video games, especially Rocket League and its competitive matches.'],
            ],
        ]);
    }

    #[Route('/cv', name: 'app_cv')]
    public function cv(): Response
    {
        // La même source de données sert aux deux téléchargements proposés après inscription.
        return $this->render('pages/cv.html.twig');
    }

    #[Route('/eportfolio', name: 'app_eportfolio')]
    public function eportfolio(): Response
    {
        // Chaque preuve mène à un apprentissage critique, une page de TP ou un fichier local.
        return $this->render('pages/eportfolio.html.twig', [
            'competences' => [
                [
                    'title' => 'Administrer les réseaux et Internet', 'code' => 'RT1', 'level' => 'En progression · autoévaluation à confirmer',
                    'acs' => [
                        ['code' => 'AC11.01', 'slug' => 'ac11-01', 'title' => 'Maîtriser les lois fondamentales de l’électricité afin d’intervenir sur des équipements de réseaux et télécommunications'],
                        ['code' => 'AC11.02', 'slug' => 'ac11-02', 'title' => 'Comprendre l’architecture et les fondements des systèmes numériques, les principes du codage de l’information, des communications et de l’Internet'],
                        ['code' => 'AC11.03', 'slug' => 'ac11-03', 'title' => 'Configurer les fonctions de base du réseau local'],
                        ['code' => 'AC11.04', 'slug' => 'ac11-04', 'title' => 'Maîtriser les rôles et les principes fondamentaux des systèmes d’exploitation afin d’interagir avec ceux-ci pour la configuration et l’administration des réseaux et services fournis'],
                        ['code' => 'AC11.05', 'slug' => 'ac11-05', 'title' => 'Savoir identifier les dysfonctionnements du réseau local'],
                        ['code' => 'AC11.06', 'slug' => 'ac11-06', 'title' => 'Installer un poste client, expliquer la procédure mise en place'],
                    ],
                    'reflection' => 'Je sais configurer les paramètres de base d’un réseau local et commencer un diagnostic en reliant les indices observés aux adresses IP, MAC et aux ports des commutateurs. Je dois encore gagner en autonomie sur des topologies plus étendues.',
                    'proofs' => [
                        ['label' => 'AC11.03 — Configurer les fonctions de base du réseau local', 'route' => 'ac_detail', 'params' => ['slug' => 'ac11-03']],
                        ['label' => 'AC11.05 — Identifier un dysfonctionnement du réseau local', 'route' => 'ac_detail', 'params' => ['slug' => 'ac11-05']],
                        ['label' => 'Capture : adressage IPv4', 'asset' => 'IPCONFIG.png'],
                    ],
                ],
                [
                    'title' => 'Connecter les entreprises et les usagers', 'code' => 'RT2', 'level' => 'En progression · autoévaluation à confirmer',
                    'acs' => [
                        ['code' => 'AC12.01', 'slug' => 'ac12-01', 'title' => 'Mesurer et analyser les signaux'],
                        ['code' => 'AC12.02', 'slug' => 'ac12-02', 'title' => 'Caractériser des systèmes de transmissions élémentaires et découvrir la modélisation mathématique de leur fonctionnement'],
                        ['code' => 'AC12.03', 'slug' => 'ac12-03', 'title' => 'Déployer des supports de transmission'],
                        ['code' => 'AC12.04', 'slug' => 'ac12-04', 'title' => 'Connecter les systèmes de ToIP'],
                        ['code' => 'AC12.05', 'slug' => 'ac12-05', 'title' => 'Communiquer avec un tiers (client, collaborateur...) et adapter son discours et sa langue à son interlocuteur'],
                    ],
                    'reflection' => 'Les TP de câblage m’ont appris à suivre une méthode de raccordement et à contrôler le résultat avec un testeur. Je veux approfondir les mesures et la justification des choix de support.',
                    'proofs' => [
                        ['label' => 'TP — Câblage et test cuivre', 'route' => 'tp_cablage_cuivre'],
                        ['label' => 'Photo du câblage cuivre', 'asset' => 'cablagecuivre.jpg'],
                    ],
                ],
                [
                    'title' => 'Créer des outils et des applications informatiques pour les R&T', 'code' => 'RT3', 'level' => 'En progression · autoévaluation à confirmer',
                    'acs' => [
                        ['code' => 'AC13.01', 'slug' => 'ac13-01', 'title' => 'Utiliser un système informatique et ses outils'],
                        ['code' => 'AC13.02', 'slug' => 'ac13-02', 'title' => 'Lire, exécuter, corriger et modifier un programme'],
                        ['code' => 'AC13.03', 'slug' => 'ac13-03', 'title' => 'Traduire un algorithme, dans un langage et pour un environnement donné'],
                        ['code' => 'AC13.04', 'slug' => 'ac13-04', 'title' => 'Connaître l’architecture et les technologies d’un site Web'],
                        ['code' => 'AC13.05', 'slug' => 'ac13-05', 'title' => 'Choisir les mécanismes de gestion de données adaptés au développement de l’outil et argumenter ses choix'],
                        ['code' => 'AC13.06', 'slug' => 'ac13-06', 'title' => 'S’intégrer dans un environnement propice au développement et au travail collaboratif'],
                    ],
                    'reflection' => 'Les exercices Arduino et les projets logiciels m’entraînent à décomposer un besoin, tester une solution et expliquer son fonctionnement. Je dois continuer à documenter le code et à mieux structurer les versions.',
                    'proofs' => [
                        ['label' => 'TP — Arduino, clavier et écran', 'route' => 'tp_arduino_clavier_ecran'],
                        ['label' => 'Projet — Voiture autonome Arduino', 'route' => 'project_vehicle'],
                        ['label' => 'Écran de télémétrie', 'asset' => 'IMG_1970.PNG'],
                    ],
                ],
            ],
        ]);
    }

    #[Route('/inscription', name: 'app_registration', methods: ['GET', 'POST'])]
    public function registration(Request $request): Response
    {
        // Le formulaire ne stocke rien durablement ; la session indique seulement que la validation a réussi.
        $data = new RegistrationData();
        $form = $this->createForm(RegistrationType::class, $data);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $request->getSession()->set('cv_download_allowed', true);

            return $this->redirectToRoute('app_registration', ['success' => 1]);
        }

        return $this->render('pages/registration.html.twig', [
            'form' => $form,
            'success' => $request->query->getBoolean('success') && $request->getSession()->get('cv_download_allowed', false),
        ]);
    }

    #[Route('/cv/telecharger/{format}', name: 'app_cv_download', requirements: ['format' => 'pdf|docx'])]
    public function downloadCv(string $format, CvContentProvider $provider, RequestStack $requestStack): Response
    {
        // Les exports sont réservés à une session ayant validé le formulaire.
        if (!$requestStack->getSession()->get('cv_download_allowed', false)) {
            throw $this->createAccessDeniedException('Validez le formulaire avant de télécharger le CV.');
        }

        $cv = $provider->getContent();
        if ($format === 'pdf') {
            $options = new Options();
            $options->set('isRemoteEnabled', false);
            $dompdf = new Dompdf($options);
            $dompdf->setBasePath($this->getParameter('kernel.project_dir') . '/public');
            $dompdf->loadHtml($this->renderView('pages/cv-export.html.twig', ['cv' => $cv]), 'UTF-8');
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();
            $content = $dompdf->output();
            $contentType = 'application/pdf';
            $filename = 'Dorian-Coupat-Capdeville-CV.pdf';
        } else {
            $document = new PhpWord();
            $document->setDefaultFontName('Arial');
            $document->setDefaultFontSize(10);
            $document->addTitleStyle(1, ['size' => 22, 'bold' => true, 'color' => '12233D']);
            $document->addTitleStyle(2, ['size' => 15, 'bold' => true, 'color' => '9A4F00']);
            $section = $document->addSection();
            $section->addTitle($cv['nom'], 1);
            $section->addText($cv['poste']);
            $section->addText($cv['email'] . ' · ' . $cv['groupe']);
            $section->addTextBreak();
            $section->addText($cv['intro']);
            foreach ($cv['sections'] as $heading => $items) {
                $section->addTitle($heading, 2);
                foreach ($items as $item) {
                    $section->addListItem($item);
                }
            }
            $temporaryPath = tempnam(sys_get_temp_dir(), 'cv-export-');
            if ($temporaryPath === false) {
                throw new \RuntimeException('Impossible de préparer le fichier DOCX temporaire.');
            }
            try {
                IOFactory::createWriter($document, 'Word2007')->save($temporaryPath);
                $content = file_get_contents($temporaryPath);
                if ($content === false) {
                    throw new \RuntimeException('Impossible de lire le fichier DOCX généré.');
                }
            } finally {
                if (is_file($temporaryPath)) {
                    unlink($temporaryPath);
                }
            }
            $contentType = 'application/vnd.openxmlformats-officedocument.wordprocessingml.document';
            $filename = 'Dorian-Coupat-Capdeville-CV.docx';
        }

        $response = new Response($content);
        $response->headers->set('Content-Type', $contentType);
        $response->headers->set('Content-Disposition', $response->headers->makeDisposition(ResponseHeaderBag::DISPOSITION_ATTACHMENT, $filename));

        return $response;
    }

    #[Route('/mentions-legales', name: 'app_legal')]
    public function legal(): Response
    {
        return $this->render('pages/legal.html.twig');
    }

    #[Route('/realisations/{slug}', name: 'portfolio_show', requirements: ['slug' => 'app-notes-devoirs|stark-varg|connecter'])]
    public function portfolioProject(string $slug): Response
    {
        // Les trois réalisations héritées de l’ancien portfolio restent présentées sur le site Symfony.
        $projects = [
            'app-notes-devoirs' => [
                'title' => 'App Notes & Devoirs',
                'category' => 'Application iPhone · SwiftUI',
                'description' => 'Une application iPhone pour organiser les notes et les devoirs, avec tri par date, niveau d’importance et widget sur l’écran verrouillé.',
                'reflection' => 'Ce projet personnel me fait travailler la conception d’interface, la structuration des données et la hiérarchisation des informations.',
                'screenshots' => [
                    ['file' => 'APP1.png', 'title' => 'Vue d’ensemble', 'description' => 'Le tableau de bord rassemble les devoirs, l’agenda, la liste de courses, le budget et les notes rapides.'],
                    ['file' => 'APP2.png', 'title' => 'Devoirs', 'description' => 'Ajout et suivi des devoirs avec la matière, le travail à faire et la date limite.'],
                    ['file' => 'APP3.png', 'title' => 'Agenda', 'description' => 'Les devoirs à venir sont réunis dans un agenda qui peut être trié pour planifier la semaine.'],
                    ['file' => 'APP4.png', 'title' => 'Liste de courses', 'description' => 'Une liste simple pour noter les articles à acheter et la tenir à jour.'],
                    ['file' => 'APP5.png', 'title' => 'Budget', 'description' => 'Saisie des entrées et dépenses, ajout d’une note et calcul du solde actuel.'],
                    ['file' => 'APP6.png', 'title' => 'Notes rapides', 'description' => 'Création de rappels avec un titre et un contenu, puis suppression lorsqu’ils ne sont plus utiles.'],
                ],
            ],
            'stark-varg' => ['title' => 'Stark Varg', 'category' => 'Présentation · BUT R&T', 'description' => 'Présentation de groupe sur la moto électrique Stark Varg, son évolution technologique et la place de l’informatique dans son fonctionnement.', 'reflection' => 'La recherche et la présentation m’ont appris à relier un objet concret aux systèmes numériques et à expliquer des choix techniques à l’oral.', 'pdf' => 'stark-future-revolution-connectee.pdf', 'document_title' => 'Stark Future — Révolution connectée'],
            'connecter' => ['title' => 'Compétence « Connecter »', 'category' => 'PPP · BUT R&T', 'description' => 'Présentation du PPP autour de la compétence « Connecter », réalisée en groupe dans le cadre du BUT Réseaux & Télécommunications.', 'reflection' => 'Cette présentation m’a entraîné à organiser un propos technique, à répartir les prises de parole et à adapter le niveau d’explication au public.', 'pdf' => 'PPP LIVRABLE.pdf', 'document_title' => 'Présentation du PPP — Compétence Connecter'],
        ];

        return $this->render('projects/portfolio-detail.html.twig', ['project' => $projects[$slug]]);
    }
}
