# Portfolio — SAE 1.04

Portfolio personnel réalisé avec Symfony 7.4, PHP 8.2 ou supérieur (versions 8.2 et suivantes de PHP 8.x), Twig, Bootstrap et le thème Bootswatch Superhero. L’application ne possède pas de base de données : les contenus sont dans les contrôleurs/services, et le formulaire de contact ne conserve que l’autorisation temporaire de télécharger le CV dans la session.

## Architecture du site

Le schéma est dérivé des routes et templates Symfony présents dans le projet.

![Architecture du site Symfony](docs/architecture_site.svg)

- [Schéma modifiable draw.io](docs/architecture_site.drawio)
- [Image PNG du schéma](docs/architecture_site.png)
- [Description des routes, templates et flux](docs/ARCHITECTURE.md)

## Installation sur un nouvel ordinateur

Prérequis : PHP 8.2 ou supérieur, Composer et Symfony CLI. Le fichier `.php-version` demande à Symfony CLI d’utiliser n’importe quelle version PHP 8.x disponible ; Composer vérifie ensuite qu’elle est au minimum en 8.2.

```sh
git clone https://github.com/Litrox2/Portfolio_SAE.git
cd Portfolio_SAE
composer install
symfony server:start
```

Ouvrir l’adresse indiquée par Symfony CLI. Il n’y a ni commande de migration, ni serveur de base de données à lancer. Composer installe Dompdf et PHPWord pour produire les exports PDF et DOCX.

Pour vider le cache manuellement :

```sh
php bin/console cache:clear
```

Pour une mise en ligne, créer un fichier `.env.local` ignoré par Git et y définir un secret `APP_SECRET` propre à l’installation. Ne jamais déposer de secret de production dans un fichier versionné.

## Pages principales

| Adresse | Contenu |
| --- | --- |
| `/` | Accueil rédigé en anglais, projets, présentation et accès aux autres pages |
| `/loisirs` | Galerie en anglais avec photos personnelles et crédits |
| `/cv` | CV français, impression navigateur et lien vers le formulaire |
| `/eportfolio` | Compétences BUT R&T, autoévaluation provisoire, preuves et analyse réflexive |
| `/inscription` | Formulaire Symfony protégé par CSRF et validé côté serveur |
| `/mentions-legales` | Informations sur l’éditeur, les photos et le formulaire |
| `/competence/ac11-03` et `/competence/ac11-05` | Pages détaillées d’apprentissages critiques avec captures et explications |
| `/realisations/stark-varg` | Présentation du sujet Stark Varg et aperçu de son PDF |
| `/realisations/connecter` | Présentation de la compétence Connecter et aperçu du livrable PPP |

Après validation du formulaire, les routes `/cv/telecharger/pdf` et `/cv/telecharger/docx` rendent le CV à la volée depuis les mêmes données que `/cv`. Les réponses du formulaire ne sont pas envoyées par e-mail et ne sont pas enregistrées durablement.

## Projets et documents PDF

Les détails des projets App Notes & Devoirs, Stark Varg et « Connecter » sont affichés par la route `/realisations/{slug}`. Les deux présentations PDF associées se trouvent dans `public/images/` :

- `stark-future-revolution-connectee.pdf` — support du sujet Stark Varg.
- `PPP LIVRABLE.pdf` — présentation du PPP autour de la compétence « Connecter ».

Les fiches Stark Varg et Connecter affichent un lien d’ouverture/téléchargement et un aperçu intégré. Celui-ci utilise presque toute la largeur de la fenêtre pour faciliter la lecture. Pour remplacer un document, conserve son nom de fichier ou mets à jour la clé `pdf` de la réalisation correspondante dans `src/Controller/PortfolioController.php`.

La galerie `/loisirs` contient des photos personnelles de travaux pratiques et un emplacement pour une image de jeux vidéo. Ajoute une image sous licence libre ou autorisant la réutilisation, puis renseigne son crédit avant publication.

## Organisation du code

- `src/Controller/` contient les routes et les actions Symfony.
- `src/Form/RegistrationType.php` décrit le formulaire et active explicitement sa protection CSRF.
- `src/Dto/RegistrationData.php` porte les champs et contraintes de validation.
- `src/Service/CvContentProvider.php` est la source commune des informations du CV HTML, PDF et DOCX.
- `templates/base.html.twig` partage le document HTML, les métadonnées SEO, Bootstrap/Bootswatch, la navigation et le pied de page.
- `templates/partials/` contient les composants Twig réutilisés.
- `public/css/style.css` personnalise le thème et les mises en page responsive.
- `public/js/site.js` gère le menu accessible, le thème mémorisé et l’impression du CV.
- `public/images/` contient les photos de projets et les documents servis au navigateur.

## Personnalisation avant l’oral ou la publication

Compléter le groupe TP dans `src/Service/CvContentProvider.php` et les textes fictifs/à confirmer du CV. Vérifier chaque expérience et chaque niveau d’autoévaluation de `src/Controller/PortfolioController.php`. Ajouter une photo personnelle libre d’utilisation si une illustration supplémentaire est souhaitée ; indiquer son crédit dans la page concernée et le pied de page. Compléter le nom de l’hébergeur dans `templates/pages/legal.html.twig` avant publication.

Les photos et captures de travaux personnels et de TP sont créditées à Dorian Coupat Capdeville. L’emplacement de jeux vidéo est un placeholder et doit recevoir une image réutilisable avec son crédit avant publication.
