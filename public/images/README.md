# Images du site

Tous les visuels sont servis localement depuis `public/images/` avec `asset('images/<nom>')`. Ils ne sont pas téléchargés depuis une banque d'images ou une API.

| Fichier | Origine et usage |
| --- | --- |
| `CV_DCC.pdf` | Copie du CV fourni dans le dossier parent du projet. Le lien de téléchargement de la section CV pointe vers ce PDF. |
| `cv-portrait.png` | Recadrage du portrait intégré dans `CV_DCC.pdf`, utilisé dans le CV HTML de `templates/home/index.html.twig`. |
| `IMG_1970.PNG` à `IMG_1974.PNG` | Captures locales fournies avec le projet, utilisées pour illustrer l'application de la voiture Arduino. Leurs titres et textes sont dans `src/Controller/ProjectController.php`. |
| `IMG_1975.PNG`, `IMG_1977.PNG` | Fichiers locaux conservés dans le dossier, mais non référencés actuellement par les templates ou contrôleurs. |
| `cablagecuivre.jpg` | Version web locale de la photo HEIC `cablagecuivre.HEIC` présente dans le dossier parent ; affichée dans la page du TP cuivre. |
| `testcuivre.jpg` | Version web locale de la photo HEIC `testcuivre.HEIC` présente dans le dossier parent ; affichée dans la page du TP cuivre. |
| `clavierarduino.jpg` | Version web locale de la photo HEIC `clavierarduino.HEIC` présente dans le dossier parent ; affichée dans la page Arduino. |

Les noms de fichiers, les titres et les légendes des captures sont reliés dans `src/Controller/ProjectController.php`. Les gabarits de `templates/projects/` affichent les fichiers passés par ce contrôleur.
