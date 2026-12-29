<?php
defined('PHPWG_ROOT_PATH') or die('Hacking attempt!');
// +-----------------------------------------------------------------------+
// | Plugin face_tag - Fichier de langue français                          |
// +-----------------------------------------------------------------------+


// boutons
$lang['Afficher les visages tagués'] = 'Afficher les visages tagués';
$lang['Voir les métadonnées XMP'] = 'Voir les métadonnées XMP';
// entete paramètres
$lang['Configuration générale'] = 'Configuration générale';
$lang['Aide'] = 'Aide';
$lang['Configuration enregistrée avec succès'] = 'Configuration enregistrée avec succès';

$lang['Face Tag - Configuration générale'] = 'Face Tag - Configuration générale';
$lang['facetag_save'] = 'Enregistrer la configuration';
$lang['Init'] = 'Valeurs par défaut';
$lang['Bouton d\'interface'] = 'Bouton d\'interface';
$lang['Afficher le bouton "Afficher les visages"'] = 'Afficher le bouton "Afficher les visages"';
$lang['Mode d\'affichage des visages :'] = 'Mode d\'affichage des visages :';
$lang['Afficher/masquer à chaque clic (bouton temporaire)'] = 'Afficher/masquer à chaque clic (bouton temporaire)';
$lang['Activer/désactiver globalement (interrupteur persistant)'] = 'Activer/désactiver globalement (interrupteur persistant)';
$lang['Voir en survolant'] = 'Voir en survolant'; 
$lang['En mode interrupteur, les visages restent affichés...'] = 'En mode interrupteur, les visages restent affichés sur toutes les photos jusqu\'au prochain clic';
$lang['Apparence du rectangle'] = 'Apparence du rectangle';
$lang['Couleur du cadre :'] = 'Couleur du cadre :';
$lang['Épaisseur du cadre (px) :'] = 'Épaisseur du cadre (px) :';
$lang['Opacité du cadre :'] = 'Opacité du cadre :';
$lang['0 = transparent, 1 = opaque'] = '0 = transparent, 1 = opaque';
$lang['Apparence du libellé'] = 'Apparence du libellé';
$lang['Couleur du texte :'] = 'Couleur du texte :';
$lang['Taille de la police (px) :'] = 'Taille de la police (px) :';
$lang['Couleur de fond :'] = 'Couleur de fond :';
$lang['Opacité du fond :'] = 'Opacité du fond :';
$lang['Bouton XMP'] = 'Bouton XMP';
$lang['Afficher le bouton XMP'] = 'Afficher le bouton "Voir les XMP" - pour débugage';
$lang['Couleur de l\'icône active :'] = 'Couleur de l\'icône active :';
$lang['Couleur de l\'icône inactif & tag existant :'] = 'Couleur de l\'icône inactif & tag existant :';

$lang['Paramètres'] = 'Paramètres';
$lang['Modes de fonctionnement'] = 'Modes de fonctionnement';
$lang['Affichage temporaire ou Affichage permanent'] = 'Affichage temporaire ou Affichage permanent';
$lang['On peut utiliser le plugin de trois façons :'] = 'On peut utiliser le plugin de trois façons :';
$lang['Affichage temporaire :'] = 'Affichage temporaire :';
$lang['Dans ce mode cliquez sur le bouton pour afficher les visages, un deuxième clic enlève l\'affichage'] = 'Dans ce mode cliquez sur le bouton pour afficher les visages, un deuxième clic enlève l\'affichage';
$lang['Quand on change de photo, il faut recliquer sur le bouton pour afficher les visages'] = 'Quand on change de photo, il faut recliquer sur le bouton pour afficher les visages';
$lang['Affichage persistant :'] = 'Affichage persistant :';
$lang['Dans ce mode le bouton fonctionne comme un interrupteur, si des visages sont tagués sur la photo ils s\'affichent, quelle que soit la photo'] = 'Dans ce mode le bouton fonctionne comme un interrupteur, si des visages sont tagués sur la photo ils s\'affichent, quelle que soit la photo';
$lang['Un deuxième clic stoppe l\'affichage des visages'] = 'Un deuxième clic stoppe l\'affichage des visages';
$lang['Dans ce mode, les visages sont étiquetés lors du survol des zones qui les délimitent'] = 'Dans ce mode, les visages sont étiquetés lors du survol des zones qui les délimitent';
$lang['Vous pouvez toujours activer ou désactiver le marquage en cliquant sur le bouton'] = 'Vous pouvez toujours activer ou désactiver le marquage en cliquant sur le bouton';
$lang['bouton voir les XMP'] = 'bouton voir les XMP';
$lang['Quand il est affiché ce bouton est le plus à gauche sur la barre de navigation, il affiche un popup avec toutes les métadonnées XMP de la photo. Utile pour le débugage'] = 'Quand il est affiché ce bouton est le plus à gauche sur la barre de navigation, il affiche un popup avec toutes les métadonnées XMP de la photo. Utile pour le débugage';
$lang['Apparences du rectangle et du libellé'] = 'Apparences du rectangle et du libellé';
$lang['Définir les caractéristiques du cadre et du libellé.'] = 'Définir les caractéristiques du cadre et du libellé.';
$lang['Important'] = 'Important';
$lang['N\'oubliez pas d\'enregistrer les modifications !!!'] = 'N\'oubliez pas d\'enregistrer les modifications !!!';

$lang['Généralités'] = 'Généralités';
$lang['Face Tag - Reconnaissance faciale'] = 'Face Tag - Reconnaissance faciale';
$lang['Le plugin Face Tag permet d\'afficher les visages tagués dans votre galerie Piwigo.'] = 'Le plugin Face Tag permet d\'afficher les visages tagués dans votre galerie Piwigo.';
$lang['Il existe deux méthodes pour enregistrer les visages dans les métadonnées XMP des jpg :'] = 'Il existe deux méthodes pour enregistrer les visages dans les métadonnées XMP des jpg :';
$lang['MPReg (Microsoft Photo Region)'] = 'MPReg (Microsoft Photo Region)';
$lang['MWG-RS (Metadata Working Group - Region Schema).'] = 'MWG-RS (Metadata Working Group - Region Schema).';
$lang['Ces méthodes sont utilisées par digiKam, Light Room, Apple Photos, ACDSee Photo Studio et feu-Picasa'] = 'Ces méthodes sont utilisées par digiKam, Light Room, Apple Photos, ACDSee Photo Studio et feu-Picasa';
$lang['Ces programmes permettent d\'enregistrer les informations dans les métadonnées des photos'] = 'Ces programmes permettent d\'enregistrer les informations dans les métadonnées des photos';
$lang['Face Tag détecte automatiquement la méthode utilisée.'] = 'Face Tag détecte automatiquement la méthode utilisée.';
$lang['digiKam'] = 'digiKam';
$lang['digiKam est un programme open source de catalogage et d\'édition de photos.'] = 'digiKam est un programme open source de catalogage et d\'édition de photos.';
$lang['Il permet de détecter de manière semi automatique les visages, et d\'enregistrer les données dans le jpg'] = 'Il permet de détecter de manière semi automatique les visages, et d\'enregistrer les données dans le jpg';
$lang['Ces données sont lisibles dans piwigo avec le plugin Face Tag , quelle que soit la manière dont vous importez les photos dans piwigo :'] = 'Ces données sont lisibles dans piwigo avec le plugin Face Tag , quelle que soit la manière dont vous importez les photos dans piwigo :';
$lang['Upload des photos'] = 'Upload des photos';
$lang['Synchronisation'] = 'Synchronisation';

// onglet admin
$lang['Affichage des tags'] = 'Affichage des tags';

// onglet Affichage des tags
$lang['Face Tag - Affichage des tags'] = 'Face Tag - Affichage des tags';
$lang['Nuage de tags'] = 'Nuage de tags';
$lang['Ne pas afficher les tags visage dans le nuage de tags'] = 'Ne pas afficher les tags visage dans le nuage de tags';
$lang['Ces tags restent visibles dans Administration > Tags'] = 'Ces tags restent visibles dans Administration > Tags';

$lang['Synchronisation de la table des tags visage'] = 'Synchronisation de la table des tags visage';
$lang['Restreindre la synchronisation à un album (facultatif) :'] = 'Restreindre la synchronisation à un album (facultatif) :';
$lang['-- Toute la photothèque --'] = '-- Toute la photothèque --';
$lang['Cliquer sur un album pour restreindre le scan, cliquer à nouveau pour désélectionner (= toute la photothèque)'] = 'Cliquer sur un album pour restreindre le scan, cliquer à nouveau pour désélectionner (= toute la photothèque)';
$lang['Aucune sélection = scan de toutes les photos taguées, ce qui peut être long sur une grosse photothèque'] = 'Aucune sélection = scan de toutes les photos taguées, ce qui peut être long sur une grosse photothèque';
$lang['Le triangle '] = 'Le triangle ';
$lang[' en vert indique un album virtuel (sans dossier lié) — il peut contenir des photos au même titre qu\'un album réel'] = ' en vert indique un album virtuel (sans dossier lié) — il peut contenir des photos au même titre qu\'un album réel';
$lang['Album virtuel (sans dossier lié)'] = 'Album virtuel (sans dossier lié)';
$lang['Inclure les sous-albums'] = 'Inclure les sous-albums';
$lang['Synchroniser la table des tags visage'] = 'Synchroniser la table des tags visage';
$lang['Arrêter'] = 'Arrêter';
$lang['À relancer après un import externe (digiKam, XnView...) ou une resynchronisation des métadonnées'] = 'À relancer après un import externe (digiKam, XnView...) ou une resynchronisation des métadonnées';
$lang['La synchronisation se fait par petits lots (comme le plugin AlbumPilot) : aucun risque de timeout (504), même sur une très grosse photothèque.'] = 'La synchronisation se fait par petits lots (comme le plugin AlbumPilot) : aucun risque de timeout (504), même sur une très grosse photothèque.';
$lang['Actualiser la page pour voir les résultats'] = 'Actualiser la page pour voir les résultats';
$lang['Arrêt demandé — ce qui a déjà été traité reste enregistré.'] = 'Arrêt demandé — ce qui a déjà été traité reste enregistré.';
$lang['Erreur'] = 'Erreur';
$lang['photos analysées'] = 'photos analysées';
$lang['Synchronisation terminée'] = 'Synchronisation terminée';
$lang['tags visage identifiés'] = 'tags visage identifiés';
$lang['visages sans tag correspondant'] = 'visages sans tag correspondant';
$lang['photo(s) en erreur (voir le journal du serveur)'] = 'photo(s) en erreur (voir le journal du serveur)';
$lang['Erreur réseau — nouvel essai automatique, le travail déjà fait reste enregistré.'] = 'Erreur réseau — nouvel essai automatique, le travail déjà fait reste enregistré.';
$lang['Synchronisation en cours...'] = 'Synchronisation en cours...';
$lang['Démarrage — comptage des photos en cours, ça peut prendre quelques secondes sur un gros album, merci de patienter...'] = 'Démarrage — comptage des photos en cours, ça peut prendre quelques secondes sur un gros album, merci de patienter...';
$lang['Aucune photo à traiter dans ce périmètre.'] = 'Aucune photo à traiter dans ce périmètre.';
$lang['Erreur au démarrage de la synchronisation.'] = 'Erreur au démarrage de la synchronisation.';

$lang['Visages sans tag correspondant'] = 'Visages sans tag correspondant';
$lang['La synchro tente automatiquement de corriger ces cas (relecture des métadonnées, puis création directe du tag si besoin) — ce qui reste ici a échoué même après ces tentatives (erreur technique lors de la création du tag). Voir le journal du serveur pour le détail de l\'erreur.'] = 'La synchro tente automatiquement de corriger ces cas (relecture des métadonnées, puis création directe du tag si besoin) — ce qui reste ici a échoué même après ces tentatives (erreur technique lors de la création du tag). Voir le journal du serveur pour le détail de l\'erreur.';
$lang['Photo'] = 'Photo';
$lang['Visage(s) non résolu(s)'] = 'Visage(s) non résolu(s)';
$lang['Tags actuellement sur la photo'] = 'Tags actuellement sur la photo';
$lang['aucun'] = 'aucun';
$lang['Tenter une resynchronisation des métadonnées sur ces photos uniquement'] = 'Tenter une resynchronisation des métadonnées sur ces photos uniquement';
$lang['Retente les mêmes corrections automatiques que la synchro (vérification, relecture des métadonnées Piwigo, puis création directe du tag) juste pour les photos ci-dessus, sans toucher au reste de la photothèque. Utile après une correction manuelle externe (ex: digiKam), sans tout rescanner.'] = 'Retente les mêmes corrections automatiques que la synchro (vérification, relecture des métadonnées Piwigo, puis création directe du tag) juste pour les photos ci-dessus, sans toucher au reste de la photothèque. Utile après une correction manuelle externe (ex: digiKam), sans tout rescanner.';
$lang['Resynchronisation en cours...'] = 'Resynchronisation en cours...';
$lang['Démarrage...'] = 'Démarrage...';
$lang['Rien à traiter.'] = 'Rien à traiter.';
$lang['Erreur au démarrage.'] = 'Erreur au démarrage.';
$lang['photos traitées'] = 'photos traitées';
$lang['Resynchronisation terminée'] = 'Resynchronisation terminée';
$lang['discordance(s) résolue(s)'] = 'discordance(s) résolue(s)';

$lang['Vérification automatique à l\'affichage (avancé)'] = 'Vérification automatique à l\'affichage (avancé)';
$lang['En complément de la synchronisation manuelle ci-dessus, il est possible d\'activer une vérification automatique : à chaque affichage d\'une photo, si un visage détecté dans le XMP n\'a pas de tag Piwigo correspondant, le tag est créé et attaché immédiatement. Utile notamment pour les photos ajoutées par upload web, qui ne sont pas toujours synchronisées correctement.'] = 'En complément de la synchronisation manuelle ci-dessus, il est possible d\'activer une vérification automatique : à chaque affichage d\'une photo, si un visage détecté dans le XMP n\'a pas de tag Piwigo correspondant, le tag est créé et attaché immédiatement. Utile notamment pour les photos ajoutées par upload web, qui ne sont pas toujours synchronisées correctement.';
$lang['Ce n\'est pas un réglage de cet écran : ça s\'active en ajoutant cette ligne dans local/config/config.inc.php de Piwigo :'] = 'Ce n\'est pas un réglage de cet écran : ça s\'active en ajoutant cette ligne dans local/config/config.inc.php de Piwigo :';
$lang['Désactivé par défaut, car cette vérification ajoute une lecture du fichier à chaque affichage de photo — à réserver aux installations qui rencontrent réellement des photos mal synchronisées après upload.'] = 'Désactivé par défaut, car cette vérification ajoute une lecture du fichier à chaque affichage de photo — à réserver aux installations qui rencontrent réellement des photos mal synchronisées après upload.';

$lang['Réinitialisation des visages'] = 'Réinitialisation des visages';
$lang['Effacer toute la table des tags visage ? Cette action est irréversible.'] = 'Effacer toute la table des tags visage ? Cette action est irréversible.';
$lang['Efface entièrement la table de correspondance des tags visage. Le nuage de tags public affichera de nouveau tous les tags jusqu\'à la prochaine synchronisation, qui reconstruit la table à partir des cadres de visage des photos. Cette table sert aussi aux plugins face_tag_editor et tag_manager.'] = 'Efface entièrement la table de correspondance des tags visage. Le nuage de tags public affichera de nouveau tous les tags jusqu\'à la prochaine synchronisation, qui reconstruit la table à partir des cadres de visage des photos. Cette table sert aussi aux plugins face_tag_editor et tag_manager.';
$lang['Utile uniquement en cas de problème (ex: repartir de zéro après un changement de configuration) — la synchronisation habituelle (ci-dessus) suffit dans l\'immense majorité des cas.'] = 'Utile uniquement en cas de problème (ex: repartir de zéro après un changement de configuration) — la synchronisation habituelle (ci-dessus) suffit dans l\'immense majorité des cas.';
$lang['Effacer la table des tags visage'] = 'Effacer la table des tags visage';
$lang['Table des tags visage réinitialisée : plus aucun tag n\'est marqué comme tag visage. Relancez une synchronisation pour la repeupler.'] = 'Table des tags visage réinitialisée : plus aucun tag n\'est marqué comme tag visage. Relancez une synchronisation pour la repeupler.';

// aide - onglet Affichage des tags
$lang['En mode interrupteur et \'Voir en survolant\', la couleur de l\'icône indique l\'état du bouton : une couleur quand il est actif, une autre quand il est inactif mais que la photo affichée a des visages tagués. Ces deux couleurs se règlent dans cet onglet.'] = 'En mode interrupteur et \'Voir en survolant\', la couleur de l\'icône indique l\'état du bouton : une couleur quand il est actif, une autre quand il est inactif mais que la photo affichée a des visages tagués. Ces deux couleurs se règlent dans cet onglet.';
$lang['Permet de masquer les tags visage dans le nuage de tags public, sans les supprimer : ils restent visibles et modifiables dans Administration > Tags.'] = 'Permet de masquer les tags visage dans le nuage de tags public, sans les supprimer : ils restent visibles et modifiables dans Administration > Tags.';
$lang['Cette table fait la correspondance entre les tags Piwigo et les visages détectés dans le XMP des photos ; c\'est elle qui permet au plugin de savoir quels tags sont des tags visage. Il faut la (re)synchroniser après un import externe (digiKam, XnView...) ou une resynchronisation des métadonnées Piwigo.'] = 'Cette table fait la correspondance entre les tags Piwigo et les visages détectés dans le XMP des photos ; c\'est elle qui permet au plugin de savoir quels tags sont des tags visage. Il faut la (re)synchroniser après un import externe (digiKam, XnView...) ou une resynchronisation des métadonnées Piwigo.';
$lang['La synchronisation peut être restreinte à un album, et se déroule par petits lots, comme le plugin AlbumPilot : aucun risque de timeout, même sur une très grosse photothèque.'] = 'La synchronisation peut être restreinte à un album, et se déroule par petits lots, comme le plugin AlbumPilot : aucun risque de timeout, même sur une très grosse photothèque.';
$lang['Si un visage détecté dans le XMP ne trouve aucun tag Piwigo correspondant sur sa photo, la synchronisation tente automatiquement de corriger le problème (relecture des métadonnées, puis création directe du tag si besoin). Les cas qui échouent malgré tout apparaissent dans cette liste.'] = 'Si un visage détecté dans le XMP ne trouve aucun tag Piwigo correspondant sur sa photo, la synchronisation tente automatiquement de corriger le problème (relecture des métadonnées, puis création directe du tag si besoin). Les cas qui échouent malgré tout apparaissent dans cette liste.';
$lang['Un bouton permet de retenter la correction uniquement sur ces photos, sans relancer une synchronisation complète.'] = 'Un bouton permet de retenter la correction uniquement sur ces photos, sans relancer une synchronisation complète.';
$lang['Efface entièrement la table des tags visage. Utile uniquement en cas de problème : la synchronisation habituelle suffit dans l\'immense majorité des cas.'] = 'Efface entièrement la table des tags visage. Utile uniquement en cas de problème : la synchronisation habituelle suffit dans l\'immense majorité des cas.';
