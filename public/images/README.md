# Images du site

Tous les visuels sont servis localement depuis `public/images/` avec `asset('images/<nom>')`. Ils ne sont pas téléchargés depuis une banque d'images ou une API.

| Fichier | Origine et usage |
| --- | --- |
| `CV_DCC.pdf` | Ancienne copie du CV conservée dans le dossier ; elle n’est référencée par aucune route ou template. Vérifier son contenu personnel avant toute publication ou suppression. |
| `cv-portrait.png` | Portrait local conservé dans le dossier ; il n’est pas actuellement affiché dans les templates. |
| `IMG_1970.PNG` à `IMG_1974.PNG` | Captures locales fournies avec le projet, utilisées pour illustrer l'application de la voiture Arduino. Leurs titres et textes sont dans `src/Controller/ProjectController.php`. |
| `IMG_1975.PNG`, `IMG_1977.PNG` | Fichiers locaux conservés dans le dossier, mais non référencés actuellement par les templates ou contrôleurs. |
| `cablagecuivre.jpg` | Version web locale de la photo HEIC `cablagecuivre.HEIC` présente dans le dossier parent ; affichée dans la page du TP cuivre. |
| `testcuivre.jpg` | Version web locale de la photo HEIC `testcuivre.HEIC` présente dans le dossier parent ; affichée dans la page du TP cuivre. |
| `clavierarduino.jpg` | Version web locale de la photo HEIC `clavierarduino.HEIC` présente dans le dossier parent ; affichée dans la page Arduino. |

Les noms de fichiers, les titres et les légendes des captures sont reliés dans `src/Controller/ProjectController.php`. Les gabarits de `templates/projects/` affichent les fichiers passés par ce contrôleur.
