# Architecture du site Symfony

Ce document reflète les routes déclarées dans les contrôleurs et les templates réellement appelés par `render()` ou `renderView()`. Les routes du profiler Symfony et de la barre de debug apparaissent aussi avec `debug:router` en environnement de développement ; elles ne font pas partie des pages du portfolio et n’ont pas de template du site.

## Pages et routes de l’application

| Page | Route (nom — chemin — méthode) | Contrôleur::méthode | Template | Langue constatée |
|---|---|---|---|---|
| Accueil | `app_home` — `/` — ANY | `HomeController::index` | `home/index.html.twig` | EN (`language` force `en`) |
| Loisirs / « About me » | `app_hobbies` — `/loisirs` — ANY | `PortfolioController::hobbies` | `pages/hobbies.html.twig` | Contenu EN, mais `lang` HTML reste `fr` (hérité de `base.html.twig`) |
| CV | `app_cv` — `/cv` — ANY | `PortfolioController::cv` | `pages/cv.html.twig` | FR |
| E-Portfolio | `app_eportfolio` — `/eportfolio` — ANY | `PortfolioController::eportfolio` | `pages/eportfolio.html.twig` | FR |
| Inscription / accès au CV | `app_registration` — `/inscription` — GET, POST | `PortfolioController::registration` | `pages/registration.html.twig` | FR |
| Téléchargement CV | `app_cv_download` — `/cv/telecharger/{format}` — ANY (`pdf` ou `docx`) | `PortfolioController::downloadCv` | PDF : `pages/cv-export.html.twig`; DOCX : construit directement avec PHPWord, sans template | FR |
| Mentions légales | `app_legal` — `/mentions-legales` — ANY | `PortfolioController::legal` | `pages/legal.html.twig` | FR |
| Détail d’une réalisation | `portfolio_show` — `/realisations/{slug}` — ANY (`app-notes-devoirs`, `stark-varg`, `connecter`) | `PortfolioController::portfolioProject` | `projects/portfolio-detail.html.twig` | FR |
| Détail d’un apprentissage critique | `ac_detail` — `/competence/{slug}` — ANY (slugs AC11, AC12 et AC13 définis par le contrôleur) | `CompetenceController::detail` | `competence/detail.html.twig` | FR |
| Voiture autonome Arduino | `project_vehicle` — `/projets/voiture-autonome-arduino` — ANY | `ProjectController::vehicle` | `projects/vehicle.html.twig` | FR |
| TP câblage cuivre | `tp_cablage_cuivre` — `/tp/cablage-cuivre` — ANY | `ProjectController::copperWiring` | `projects/tp-cablage-cuivre.html.twig` | FR |
| TP Arduino, clavier et écran | `tp_arduino_clavier_ecran` — `/tp/arduino-clavier-ecran` — ANY | `ProjectController::arduinoKeypadDisplay` | `projects/tp-arduino-clavier-ecran.html.twig` | FR |

`ANY` est la méthode affichée par `debug:router` pour les routes sans contrainte de méthode explicite. La route d’inscription seule déclare explicitement `GET|POST`. Les routes `/_error/...`, `/_wdt/...` et `/_profiler/...` sont des routes d’outils Symfony en environnement de développement, pas des pages portfolio.

Pour que l’inventaire corresponde à toute la sortie de `debug:router`, voici aussi les routes de développement. Elles sont fournies par Symfony/Web Profiler et ne correspondent à aucun template du portfolio.

| Nom | Chemin | Méthode | Contrôleur | Template du site |
|---|---|---|---|---|
| `_preview_error` | `/_error/{code}.{_format}` | ANY | `error_controller::preview` | Aucun (aperçu d’erreur Symfony) |
| `_wdt_stylesheet` | `/_wdt/styles` | ANY | `web_profiler.controller.profiler::toolbarStylesheetAction` | Aucun (Web Profiler) |
| `_wdt` | `/_wdt/{token}` | ANY | `web_profiler.controller.profiler::toolbarAction` | Aucun (Web Profiler) |
| `_profiler_home` | `/_profiler/` | ANY | `web_profiler.controller.profiler::homeAction` | Aucun (Web Profiler) |
| `_profiler_search` | `/_profiler/search` | ANY | `web_profiler.controller.profiler::searchAction` | Aucun (Web Profiler) |
| `_profiler_search_bar` | `/_profiler/search_bar` | ANY | `web_profiler.controller.profiler::searchBarAction` | Aucun (Web Profiler) |
| `_profiler_phpinfo` | `/_profiler/phpinfo` | ANY | `web_profiler.controller.profiler::phpinfoAction` | Aucun (Web Profiler) |
| `_profiler_xdebug` | `/_profiler/xdebug` | ANY | `web_profiler.controller.profiler::xdebugAction` | Aucun (Web Profiler) |
| `_profiler_font` | `/_profiler/font/{fontName}.woff2` | ANY | `web_profiler.controller.profiler::fontAction` | Aucun (Web Profiler) |
| `_profiler_search_results` | `/_profiler/{token}/search/results` | ANY | `web_profiler.controller.profiler::searchResultsAction` | Aucun (Web Profiler) |
| `_profiler_open_file` | `/_profiler/open` | ANY | `web_profiler.controller.profiler::openAction` | Aucun (Web Profiler) |
| `_profiler` | `/_profiler/{token}` | ANY | `web_profiler.controller.profiler::panelAction` | Aucun (Web Profiler) |
| `_profiler_router` | `/_profiler/{token}/router` | ANY | `web_profiler.controller.router::panelAction` | Aucun (Web Profiler) |
| `_profiler_exception` | `/_profiler/{token}/exception` | ANY | `web_profiler.controller.exception_panel::body` | Aucun (Web Profiler) |
| `_profiler_exception_css` | `/_profiler/{token}/exception.css` | ANY | `web_profiler.controller.exception_panel::stylesheet` | Aucun (Web Profiler) |

La page 404 est rendue par Symfony depuis `templates/bundles/TwigBundle/Exception/error404.html.twig`; ce n’est pas une route déclarée dans `debug:router`.

## Arborescence et responsabilités

```text
src/
├── Controller/  Routes HTTP, préparation des données et rendu Twig
├── Dto/         Données temporaires du formulaire et contraintes de validation
├── Form/        Définition des champs Symfony et activation du CSRF
└── Service/     Contenu commun du CV (CvContentProvider)
templates/
├── base.html.twig                 Gabarit HTML partagé
├── partials/                      Navigation et pied de page inclus
├── home/                          Accueil
├── pages/                         Loisirs, CV, inscription, mentions, export CV
├── competence/                    Détail d’un apprentissage critique
├── projects/                      Réalisations et pages de travaux pratiques
└── bundles/TwigBundle/Exception/  Page d’erreur 404 personnalisée
public/
├── css/      Feuilles de style du site et de l’export PDF
├── js/       Interactions navigateur (site.js gère thème, menu et impression)
└── images/   Illustrations, captures de travaux pratiques et PDF des projets
```

## Héritage Twig et navigation

Les pages ordinaires héritent de `templates/base.html.twig` avec `{% extends 'base.html.twig' %}` et remplissent ses blocs (`title`, `description`, `body`; la page d’accueil remplace aussi `language`). Le gabarit commun inclut `partials/navbar.html.twig` et `partials/footer.html.twig`. Le gabarit `pages/cv-export.html.twig` est autonome : il est rendu par Dompdf et n’hérite pas du gabarit du site.

La navigation principale relie l’accueil à l’E-Portfolio, aux loisirs, au CV et au formulaire. Sur l’accueil, les cartes mènent aux trois réalisations et des liens ouvrent aussi les pages voiture Arduino, câblage cuivre et TP clavier/écran. La carte « For more about me » mène à `/loisirs`. Les preuves de l’E-Portfolio mènent aux détails AC, à des pages de TP et à la réalisation Connecter. Le footer mène aux mentions légales.

Les pages qui ne figurent pas dans le menu principal sont les mentions légales, le détail des AC, les pages de réalisations et les pages de TP. Elles restent accessibles depuis le footer, les liens de preuves ou les cartes de l’accueil.

## Formulaire et génération du CV

1. `PortfolioController::registration` crée `RegistrationData` et le formulaire `RegistrationType`.
2. `RegistrationType` active la protection CSRF. Les contraintes `NotBlank` et `Email` du DTO valident les champs côté serveur.
3. Après soumission valide, le contrôleur place `cv_download_allowed=true` dans la session puis redirige vers l’inscription avec le statut de réussite. Aucune base de données n’est utilisée.
4. Les liens PDF et DOCX appellent `/cv/telecharger/{format}`. Le contrôleur vérifie la session avant de générer le document.
5. `CvContentProvider::getContent()` est la source commune au CV en ligne et aux exports. Dompdf rend `pages/cv-export.html.twig` pour le PDF ; PHPWord construit le DOCX.

Le bouton de thème clair/sombre et la mémorisation locale sont gérés par `public/js/site.js`. Ce script gère aussi le menu mobile/clavier et le bouton d’impression du CV.

## Vérification des correspondances

Les noms de routes, chemins, contrôleurs et templates du tableau ont été confrontés à `php bin/console debug:router`, aux attributs `#[Route]` dans `src/Controller/` et aux appels `render()`/`renderView()`. Le contenu anglais de la page loisirs n’active toutefois pas `lang="en"` : le gabarit commun garde `lang="fr"` sur cette page. Cette incohérence est signalée ici sans modifier le code de l’application.
