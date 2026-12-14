<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ProjectController extends AbstractController
{
    // Chaque méthode associe une URL à un template et lui transmet les légendes des images.
    // Les légendes sont écrites ici ; les images correspondantes se trouvent dans public/images/.
    #[Route('/projets/voiture-autonome-arduino', name: 'project_vehicle')]
    public function vehicle(): Response
    {
        // Tableau de données : ajouter une entrée pour ajouter une capture à la galerie Twig.
        return $this->render('projects/vehicle.html.twig', [
            'captures' => [
                [
                    'fichier' => 'IMG_1970.PNG',
                    'titre' => 'Le tableau de bord',
                    'commentaire' => 'L’écran d’accueil rassemble les informations principales : état de connexion, mode de conduite, distances mesurées et données de la session.',
                ],
                [
                    'fichier' => 'IMG_1971.PNG',
                    'titre' => 'Le pilotage manuel',
                    'commentaire' => 'Cette vue présente les commandes permettant de piloter les deux moteurs, ainsi que l’état du véhicule et les distances relevées.',
                ],
                [
                    'fichier' => 'IMG_1972.PNG',
                    'titre' => 'La lecture des capteurs',
                    'commentaire' => 'Les capteurs ultrason mesurent les distances à gauche et à droite. L’interface explique aussi le calcul et le filtrage des mesures avant leur transmission Bluetooth.',
                ],
                [
                    'fichier' => 'IMG_1973.PNG',
                    'titre' => 'La télémétrie',
                    'commentaire' => 'Cette vue suit la puissance des moteurs, les commandes actives et la qualité de la liaison Bluetooth.',
                ],
                [
                    'fichier' => 'IMG_1974.PNG',
                    'titre' => 'L’accès à l’interface Arduino',
                    'commentaire' => 'Depuis l’application, un raccourci permet d’ouvrir l’interface web hébergée par la carte Arduino.',
                ],
            ],
        ]);
    }

    #[Route('/tp/cablage-cuivre', name: 'tp_cablage_cuivre')]
    public function copperWiring(): Response
    {
        // Les noms de fichiers doivent correspondre aux images présentes dans public/images/.
        return $this->render('projects/tp-cablage-cuivre.html.twig', [
            'captures' => [
                [
                    'fichier' => 'cablagecuivre.jpg',
                    'titre' => 'Préparer le câblage cuivre',
                    'commentaire' => 'La photo montre le raccordement des conducteurs d’un câble cuivre. Cette étape demande de respecter l’ordre des paires et d’assurer un contact correct dans le connecteur.',
                ],
                [
                    'fichier' => 'testcuivre.jpg',
                    'titre' => 'Tester le câble réalisé',
                    'commentaire' => 'Le testeur affiche la longueur mesurée pour chaque paire. La comparaison des résultats permet de vérifier le lien et de repérer une anomalie de câblage à corriger.',
                ],
            ],
        ]);
    }

    #[Route('/tp/arduino-clavier-ecran', name: 'tp_arduino_clavier_ecran')]
    public function arduinoKeypadDisplay(): Response
    {
        // Le même format de données est utilisé par le template des autres projets.
        return $this->render('projects/tp-arduino-clavier-ecran.html.twig', [
            'captures' => [
                [
                    'fichier' => 'clavierarduino.jpg',
                    'titre' => 'Montage Arduino avec clavier et écran',
                    'commentaire' => 'Le clavier matriciel est relié à la carte Arduino et à un écran OLED. Le programme détecte la touche pressée puis met à jour l’affichage.',
                ],
            ],
        ]);
    }
}
