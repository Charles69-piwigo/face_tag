<?php
defined('PHPWG_ROOT_PATH') or die('Hacking attempt!');

// Inclure les fonctions communes avec chemin relatif
include_once(dirname(__FILE__) . '/admin/functions.inc.php'); // fonction d'affichage des onglets

// Point d'entrée AJAX de la synchro chunkée : intercepté avant le routage
// par onglet, aucune sortie HTML n'a encore été produite à ce stade (voir
// admin.php racine de Piwigo, l'inclusion du plugin précède le rendu de la
// page). Le fichier envoie sa propre réponse JSON et fait exit lui-même.
if (isset($_GET['facetag_sync_start']) || isset($_GET['facetag_sync_chunk'])
 || isset($_GET['facetag_resync_start']) || isset($_GET['facetag_resync_chunk']))
{
  include(FACETAG_PATH . 'admin/tags_display_ajax.php');
  exit;
}

// Récupérer la page demandée
$page_name = isset($_GET['tab']) ? $_GET['tab'] : 'config'; /// définit l'onglet pré selectionné

// Onglets existants seulement : le nom reçu dans l'adresse ne doit pas choisir un fichier à inclure
if (!in_array($page_name, array('config', 'tags_display', 'help'), true))
{
  $page_name = 'config';
}

include(FACETAG_PATH . 'admin/' . $page_name . '.php');
?>