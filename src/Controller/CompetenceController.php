<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class CompetenceController extends AbstractController
{
    // Dictionnaire slug => intitulé ; le slug est la partie finale de l'URL de détail.
    // Contenu saisi dans le projet : pas de base de données ni de source distante pour ces compétences.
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

    // Associations entre apprentissages critiques et pages projet locales.
    // Modifier ces listes pour faire apparaître/retirer un projet sur la page d'un AC.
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

    // Vérifie le code demandé, prépare les textes puis rend le template de détail.
    #[Route('/competence/{slug}', name: 'ac_detail', requirements: ['slug' => 'ac\d+-\d{2}'])]
    public function detail(string $slug): Response
    {
        // Cherche le libellé à afficher ; un identifiant inconnu renvoie une page 404.
        $titre = self::TITRES[$slug] ?? null;

        if ($titre === null) {
            throw $this->createNotFoundException('Cette compétence n’existe pas.');
        }

        // Descriptions spécifiques pour les AC illustrés.
        $description = match ($slug) {
            'ac11-03' => 'Dans Packet Tracer, j’ai configuré des adresses IPv4 statiques pour plusieurs postes du même réseau local (10.4.4.0/24), avec le masque 255.255.255.0 et l’adresse du serveur DNS. J’ai également activé le service DNS et associé des noms de domaine à des adresses IP afin d’illustrer la résolution de noms.',
            'ac11-05' => 'Pour localiser l’origine d’un trafic de ping broadcast, j’ai observé les trames avec Wireshark, puis utilisé ARP pour retrouver l’adresse MAC associée à l’adresse IP 192.168.20.251. J’ai ensuite suivi cette adresse dans les tables MAC des commutateurs SWT et SW8 afin d’identifier les ports concernés et de remonter jusqu’au port Ethernet 3.',
            default => 'Cette page pourra présenter les projets, les outils utilisés et les résultats liés à cet apprentissage critique.',
        };

        // Illustrations intégrées directement aux AC concernés, sans créer de projets séparés.
        $illustrations = match ($slug) {
            'ac11-03' => [
            [
                'fichier' => 'IPCONFIG.png',
                'alt' => 'Configuration IPv4 statique de quatre postes dans Packet Tracer : adresses 10.4.4.10 à 10.4.4.13, masque 255.255.255.0 et DNS 10.4.4.14.',
                'legende' => 'Adressage IPv4 des postes : chaque machine reçoit une adresse distincte dans le réseau 10.4.4.0/24, ainsi que le masque et l’adresse du serveur DNS.',
            ],
            [
                'fichier' => 'DNSCONFIG.png',
                'alt' => 'Configuration DNS dans Packet Tracer avec des enregistrements A reliant des noms de domaine à leurs adresses IP.',
                'legende' => 'Configuration du DNS : des enregistrements A associent des noms de domaine à des adresses IP pour permettre leur résolution.',
            ],
            ],
            'ac11-05' => [
                [
                    'fichier' => 'ac1105-wireshark.png',
                    'alt' => 'Extrait de capture Wireshark montrant plusieurs requêtes ICMP Echo (ping).',
                    'legende' => 'Observation des requêtes ICMP dans Wireshark pour repérer le trafic ping à l’origine du diagnostic.',
                ],
                [
                    'fichier' => 'ac1105-ip-source.png',
                    'alt' => 'Capture Wireshark montrant l’adresse source 192.168.20.251.',
                    'legende' => 'Repérage de la machine à l’origine du trafic : l’adresse IP source identifiée est 192.168.20.251.',
                ],
                [
                    'fichier' => 'ac1105-arp-mac.png',
                    'alt' => 'Résultat ARP associant 192.168.20.251 à l’adresse MAC 00-0a-f7-8a-00-d6.',
                    'legende' => 'Correspondance IP/MAC obtenue avec ARP. Cette adresse physique sert ensuite à rechercher le chemin de la machine dans le réseau.',
                ],
                [
                    'fichier' => 'ac1105-schema-reseau.png',
                    'alt' => 'Schéma du réseau montrant le commutateur principal SWT relié au commutateur SW8.',
                    'legende' => 'Schéma de topologie utilisé pour suivre le trafic depuis le commutateur principal SWT vers SW8.',
                ],
                [
                    'fichier' => 'ac1105-table-mac-swt.png',
                    'alt' => 'Commande de consultation de la table MAC sur le commutateur SWT pour rechercher l’adresse 000a.f78a.00d6.',
                    'legende' => 'Recherche de l’adresse MAC dans la table du SWT afin d’identifier le port d’arrivée et le commutateur suivant.',
                ],
                [
                    'fichier' => 'ac1105-port-swt.png',
                    'alt' => 'Photo du commutateur SWT avec le câble du lien vers SW8 repéré.',
                    'legende' => 'Repérage visuel du lien entre les commutateurs sur le panneau de brassage, après le premier résultat obtenu sur le SWT.',
                ],
                [
                    'fichier' => 'ac1105-table-mac-sw8.png',
                    'alt' => 'Commande de recherche de l’adresse MAC 000a.f78a.00d6 dans la table MAC du commutateur SW8.',
                    'legende' => 'La même recherche est effectuée sur SW8 pour poursuivre le traçage jusqu’au port d’accès.',
                ],
                [
                    'fichier' => 'ac1105-resultat-fa011.png',
                    'alt' => 'Résultat indiquant le port Fa0/11 sur le commutateur SW8.',
                    'legende' => 'Le suivi de l’adresse MAC sur SW8 conduit au port Fa0/11.',
                ],
                [
                    'fichier' => 'ac1105-port-fa011.png',
                    'alt' => 'Photo rapprochée du panneau de connexions montrant les ports Ethernet repérés autour du port identifié.',
                    'legende' => 'Repérage physique des ports sur le panneau de connexions pour vérifier le chemin trouvé dans la table MAC.',
                ],
                [
                    'fichier' => 'ac1105-port-ethernet3.png',
                    'alt' => 'Photo du panneau de connexions montrant le port Ethernet 3 repéré comme origine du signal.',
                    'legende' => 'Dernière étape du diagnostic : le chemin remonte jusqu’au port Ethernet 3, où se trouve la source du trafic observé.',
                ],
            ],
            default => [],
        };

        // Construit la liste qui sera parcourue dans templates/competence/detail.html.twig.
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

        // Prépare le code lisible et transmet toutes les données nécessaires au template.
        return $this->render('competence/detail.html.twig', [
            'code' => strtoupper(str_replace('-', '.', $slug)),
            'ac' => [
                'titre' => $titre,
                'description' => $description,
            ],
            'projets_associes' => $projetsAssocies,
            'illustrations' => $illustrations,
        ]);
    }
}
