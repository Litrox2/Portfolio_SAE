/*
 * Données héritées de la version statique ; les templates Symfony actuels ne chargent pas ce fichier.
 *
 * Pour ajouter un projet : copie un bloc { ... } ci-dessous et modifie-le.
 * Les fichiers (images) se trouvent dans le dossier public/ de Symfony :
 *   public/<dossier>/<couverture>   → image de la carte
 *   public/<dossier>/<images[i]>    → images affichées dans la fenêtre de détail
 *
 * Exemple : dossier "projets/app-taches" + couverture "Documents/image2vsc.png"
 *   → public/projets/app-taches/Documents/image2vsc.png
 *
 * Si une image est introuvable, le site affiche « Aperçu à venir » sans planter.
 */
window.PROJETS = [
    // Chaque objet décrit une carte et sa fenêtre : chemins relatifs à public/.
    {
        titre: "App Notes & Devoirs", // titre affiché
        categorie: "App iPhone · SwiftUI", // type de projet
        annee: "2026",
        dossier: "projets/app-taches", // dossier dans public/
        couverture: "Documents/image2vsc.png", // image de la carte
        images: ["Documents/image2vsc.png"], // images de la fenêtre de détail
        description:
            "Une app iPhone pour gérer mes notes et mes devoirs : page d'accueil claire, tri par date, niveau d'importance et widget sur l'écran verrouillé.",
        lien: "", // lien externe (laisser vide pour le masquer)
    },
    {
        // Présentation de la moto électrique réalisée dans le cadre d'un travail de groupe.
        titre: "Stark Varg",
        categorie: "Présentation · BUT R&T",
        annee: "2026",
        dossier: "projets/stark-varg",
        couverture: "cover.svg",
        images: ["1.svg"],
        description:
            "Présentation de groupe sur la moto électrique Stark Varg : son évolution technologique et la place de l'informatique dedans.",
        lien: "",
    },
    {
        // Projet de soutenance sur la compétence « Connecter ».
        titre: "Compétence « Connecter »",
        categorie: "Soutenance · BUT R&T",
        annee: "2026",
        dossier: "projets/connecter",
        couverture: "cover.svg",
        images: ["1.svg"],
        description:
            "Soutenance de groupe de 10 minutes sur la compétence « Connecter », présentée à des étudiants de première année.",
        lien: "",
    },
];
