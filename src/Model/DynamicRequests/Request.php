<?php 

namespace App\Model\DynamicRequests;

use App\Lib\ConnexionCompte;
use App\Lib\MessageFlash;
use App\Model\StaticRepository\UtilisateurStationRepository;
use DateTime;

class Request {

    public static function request($requete, $limit = 182) : array {
        $url = "https://public.opendatasoft.com/api/explore/v2.1/catalog/datasets/donnees-synop-essentielles-omm/records?limit=$limit&" . $requete;
        // echo($url);
        $response = @file_get_contents($url);
        // Si l'appel échoue, ou si la réponse contient une erreur ou n'a pas la clé "results", on simule une réponse vide.
        if ($response === false) {
            $response = '{"results": []}';
        } else {
            $decoded = json_decode($response, true);
            if (isset($decoded['error_code']) || !isset($decoded['results'])) {
                MessageFlash::ajouter("warning", "Erreur lors de la récupération des données");
                $response = '{"results": []}';
            }
        }
        
        return json_decode($response, true)["results"];
    }
    

    public static function prepare_param($item): array {
        switch($item->get_precision_temporelle()) {
            case "year":
                $debut = substr($item->getDateDebut(), 0, 4);
                $fin = (int)substr($item->getDateFin(), 0, 4) + 1;
                break;
            case "season":
                $debut = $item->getDateDebut();
                $fin = $item->getDateFin();
                $item->set_precision_temporelle("Month");
                break;
            case "Month":
                $debut = substr($item->getDateDebut(), 0, 7);
                $date = new DateTime($item->getDateFin());
                $date->modify('+1 month');
                $fin = $date->format('Y-m');
                break;
            case "day":
                $debut = $item->getDateDebut();
                $date = new DateTime($item->getDateFin());
                $date->modify('+1 day');
                $fin = $date->format('Y-m-d');
                break;
            default:
                exit();
        }
        switch($item->getPrecisionSpatiale()) {
            case "pays":
                $precision_spatiale = "";
                break;
            case "region":
                $precision_spatiale = "code_reg";
                break;
            case "departement":
                $precision_spatiale = "code_dep";
                break;
        }
        return [
            "param" => rawurlencode($item->getParametre()),
            "debut" => rawurlencode($debut),
            "fin" => rawurlencode($fin),
            "precision_temp" => rawurlencode($item->get_precision_temporelle()),
            "precision_spatiale" => rawurlencode($precision_spatiale)
        ];
    }

    public static function get_evolution($item) : array {
        switch($item->get_precision_temporelle()) {
            case "year":

                $debut = substr($item->getDateDebut(), 0, 4);
                $fin = (int)substr($item->getDateFin(), 0, 4) + 1;
                break;
            case "season":
                $debut = $item->getDateDebut();
                $fin = $item->getDateFin();
                $item->set_precision_temporelle("Month");
                break;
            case "Month":
                $debut = substr($item->getDateDebut(), 0, 7);
                $date = new DateTime($item->getDateFin());
                $date->modify('+1 month');
                $fin = $date->format('Y-m');
                break;
            case "day":
                $debut = $item->getDateDebut();
                $date = new DateTime($item->getDateFin());
                $date->modify('+1 day');
                $fin = $date->format('Y-m-d');
                break;
            default:
                exit();
        }
        switch($item->getPrecisionSpatiale()) {
            case "pays":
                $precision_spatiale = "";
                $precision_spatiale_where = "";
                break;
            case "region":
                $precision_spatiale = "code_reg:".$item->getZoneSpatiale();
                $precision_spatiale_where = "code_reg='".$item->getZoneSpatiale()."'";
                break;
            case "departement":
                $precision_spatiale = "code_dep:".$item->getZoneSpatiale();
                $precision_spatiale_where = "code_dep='".$item->getZoneSpatiale()."'";
                break;
            case "station":
                $precision_spatiale = "nom:".$item->getZoneSpatiale();
                $precision_spatiale_where = "nom='".$item->getZoneSpatiale()."'";
                break;
            case "liked_stations":
                $precision_spatiale = "nom";
                $liste_stations_utilisateur = (new UtilisateurStationRepository)->selectbylogin($item->get_login_compte());
                foreach($liste_stations_utilisateur as $key => $station) {
                    $liste_noms_stations[] = $station->getNom();
                }
                $precision_spatiale_where = "nom IN ('".implode("','", $liste_noms_stations)."')";
                break;
        }
        $paramURL = rawurlencode($item->getParametre());
        $debutURL = rawurlencode($debut);
        $finURL = rawurlencode($fin);
        $precision_tempURL = rawurlencode($item->get_precision_temporelle());
        $precision_spatiale = rawurlencode($precision_spatiale);
        $precision_spatiale_where_encode = rawurlencode($precision_spatiale_where);

        if ($precision_spatiale_where != "") {
            $whereClause = "(date>=date'" . htmlentities($debutURL) . "')AND(date&lt;date'" . htmlentities($finURL) . "')AND(" . htmlentities($precision_spatiale_where_encode) . ")";
            $whereClause2 = rawurlencode("(date>=date'" . $debut . "')AND(date<date'" . $fin . "')");
            $encodedWhere = $whereClause2 . "AND(" . $precision_spatiale_where_encode . ")";
        } else {
            $encodedWhere = rawurlencode("(date>=date'" . $debut . "')AND(date<date'" . $fin . "')");
        }
        
        $requete = "select=avg(" . htmlentities($paramURL) . ")&where=" . $encodedWhere . "&group_by=RANGE(date,1" . htmlentities($precision_tempURL) . ")";
        


        //var_dump($whereClause);

        $resultat = static::request($requete);
        //print_r($resultat);
        $resultat_formater = ["labels" => [], "data" => []];
        foreach($resultat as $couple) {
            $resultat_formater["labels"][] = $couple[array_keys($couple)[0]]; 
            $resultat_formater["data"][] = $couple[array_keys($couple)[1]];
        }
        return $resultat_formater;
    }

    public static function get_repartition($item) : array {
        $parametres = static::prepare_param($item);
        $paramURL = $parametres["param"];
        $debutURL = $parametres["debut"];
        $finURL = $parametres["fin"];
        $precision_spatialeURL = $parametres["precision_spatiale"];
        $requete = "select=avg($paramURL)".
                    "&where=(date>=date'$debutURL')AND(date<date'$finURL')".
                    "&group_by=$precision_spatialeURL";

        $resultat = static::request($requete);
        $resultat_formater = [];
        foreach($resultat as $couple) {
            $resultat_formater[$couple[array_keys($couple)[0]]] = $couple[array_keys($couple)[1]];
        }
        return $resultat_formater;
    }


}
