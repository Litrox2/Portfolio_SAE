<?php

namespace App\Service;

/** Fournit une source unique pour la page CV et ses exports PDF/DOCX. */
final class CvContentProvider
{
    /** Les trois rubriques exigées sont conservées dans cette structure commune. */
    public function getContent(): array
    {
        return [
            'nom' => 'Dorian Coupat Capdeville',
            'poste' => 'Technicien réseaux & cybersécurité en alternance',
            'groupe' => 'Groupe TP à compléter',
            'email' => 'dorianccoupat@gmail.com',
            'intro' => 'Étudiant en première année de BUT Réseaux et Télécommunications à l’IUT de Roanne, je souhaite poursuivre ma formation en alternance. Je m’intéresse à l’administration des réseaux, au diagnostic et aux systèmes connectés.',
            'sections' => [
                'Formations' => [
                    'BUT Réseaux et Télécommunications — IUT de Roanne, Université Jean Monnet (2026–2027, en cours)',
                    'BAFA — formation et qualification (dates et organisme à confirmer)',
                ],
                'Expériences Professionnelles' => [
                    'Président du Bureau des Étudiants — coordination d’une équipe et organisation d’activités étudiantes (2026, à confirmer).',
                    'Animateur et formateur BAFA — encadrement de jeunes et accompagnement de stagiaires (dates et organisme à confirmer).',
                    'Interventions terrain sur du matériel informatique — installation et configuration de postes et équipements (expérience à préciser).',
                ],
                'Compétences' => [
                    'Réseaux : adressage IPv4, configuration de base, lecture de tables MAC et diagnostic local.',
                    'Télécommunications : câblage cuivre, raccordement et vérification de liaisons.',
                    'Programmation : bases d’algorithmique, Arduino, SwiftUI et développement web.',
                    'Méthodes : travail en équipe, communication et documentation des étapes.',
                ],
            ],
        ];
    }
}
