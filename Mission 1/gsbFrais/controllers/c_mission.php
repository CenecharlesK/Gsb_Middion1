<?php
/** @var PdoGsb $pdo */
include 'views/v_sommaire.php';
$action = $_REQUEST['action'] ?? 'Pagehtml';
$idVisiteur = $_SESSION['idVisiteur'];


switch ($action) {
    case 'Pagehtml':
        include 'views/v_mission.php';
        break;

   case 'oohtml':
    $moisAnnee = $_REQUEST['moisAnnee']; // ex: 2022-02
    $mois = str_replace('-', '', $moisAnnee); // devient 202202
    $idVisiteur = $_SESSION['idVisiteur'];

    $lesFrais = $pdo->getLesFraisForfaitVisiteur($idVisiteur, $mois);

    include 'views/v_mission.php';
    break;



    case 'deconnexion':
        deconnecter();
        include 'views/v_menu.php';
        include 'views/v_mission.php';
        break;

    default:
        include 'views/v_mission.php';
        break;

    
}
