<?php
/**
 * Classe d'accès aux données pour l'application GSB.
 * Utilise PDO.
 */

class PdoGsb {
    private static $serveur = 'mysql:host=localhost';
    private static $bdd = 'dbname=mission1';
    private static $user = 'root';
    private static $mdp = '';
    private static $monPdo;
    private static $monPdoGsb = null;

    // Constructeur privé
    private function __construct() {
        self::$monPdo = new PDO(self::$serveur . ';' . self::$bdd, self::$user, self::$mdp);
        self::$monPdo->query("SET CHARACTER SET utf8");
    }

    public function _destruct() {
        self::$monPdo = null;
    }

    // Retourne l'unique instance de la classe
    public static function getPdoGsb() {
        if (self::$monPdoGsb == null) {
            self::$monPdoGsb = new PdoGsb();
        }
        return self::$monPdoGsb;
    }

    // Retourne les informations d'un visiteur
    public function getInfosVisiteur($login, $mdp) {
        $req = "SELECT id, nom, prenom FROM visiteur WHERE login='$login' AND mdp='$mdp'";
        $rs = self::$monPdo->query($req);
        return $rs->fetch();
    }

    // Convertit une date anglaise en date française
    public function dateAnglaisVersFrancais($maDate) {
        @list($annee, $mois, $jour) = explode('-', $maDate);
        return "$jour/$mois/$annee";
    }

    // Retourne les lignes de frais hors forfait
    public function getLesFraisHorsForfait($idVisiteur, $mois) {
        $req = "SELECT * FROM lignefraishorsforfait WHERE idvisiteur='$idVisiteur' AND mois='$mois'";
        $res = self::$monPdo->query($req);
        $lesLignes = $res->fetchAll();
        $nbLignes = count($lesLignes);

        for ($i = 0; $i < $nbLignes; $i++) {
            $date = $lesLignes[$i]['date'];
            @list($annee, $moisF, $jour) = explode('-', $date);
            $lesLignes[$i]['date'] = "$jour/$moisF/$annee";
        }
        return $lesLignes;
    }

    // Retourne les mois disponibles pour un visiteur
    public function getLesMoisDisponibles($idVisiteur) {
        $req = "SELECT mois FROM fichefrais WHERE idvisiteur='$idVisiteur' ORDER BY mois DESC";
        $res = self::$monPdo->query($req);
        $lesMois = array();
        $laLigne = $res->fetch();

        while ($laLigne != null) {
            $mois = $laLigne['mois'];
            $numAnnee = substr($mois, 0, 4);
            $numMois = substr($mois, 4, 2);
            $lesMois[$mois] = array(
                "mois" => $mois,
                "numAnnee" => $numAnnee,
                "numMois" => $numMois
            );
            $laLigne = $res->fetch();
        }
        return $lesMois;
    }

    // Retourne les informations d'une fiche de frais
    public function getLesInfosFicheFrais($idVisiteur, $mois) {
        $req = "SELECT fichefrais.idEtat AS idEtat, fichefrais.dateModif AS dateModif, 
                       fichefrais.nbJustificatifs AS nbJustificatifs, 
                       fichefrais.montantValide AS montantValide, 
                       etat.libelle AS libEtat
                FROM fichefrais 
                INNER JOIN etat ON fichefrais.idEtat = etat.id 
                WHERE fichefrais.idVisiteur='$idVisiteur' AND fichefrais.mois='$mois'";
        $res = self::$monPdo->query($req);
        return $res->fetch();
    }

    // Retourne le cumul des frais par type pour un mois
    public function getCumulFraisForfaitParMois($mois) {
        $req = "SELECT idFraisForfait, quantite 
                FROM lignefraisforfait 
                WHERE mois = :mois";

        $stmt = self::$monPdo->prepare($req);
        $stmt->execute([':mois' => $mois]);

        $result = ['REP' => 0, 'NUI' => 0, 'ETP' => 0, 'KM' => 0];

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $result[$row['idFraisForfait']] = $row['quantite'];
        }

        $total = array_sum($result);
        return ['total' => $total, 'details' => $result];
    }
}
