<?php

namespace App\Controller;

use App\Lib\ConnexionCompte;
use App\Lib\MessageFlash;
use App\Model\DataObject\ElementMeteotheque\Item\Item;
use App\Model\DynamicRequests\Request;
use App\Model\StaticRepository\DashboardRepository;
use App\Model\StaticRepository\ElementMeteothequeRepository;
use App\Model\DataObject\Station;
use App\Model\StaticRepository\StationRepository;
use App\Model\StaticRepository\UtilisateurStationRepository;
use App\Model\DataObject\UtilisateurStation;
use DateTime;
use Error;
use DateInterval;



class ControllerStation extends GenericController {
    public static function infoStation() : void{
        if(ConnexionCompte::estConnecte()) {
            try {
                $temp = $_GET["date"];
                if($temp == 'NULL'){
                    $date = null;
                }else{
                    $date = $_GET["date"];
                }
            } catch (Error $e){
                $date = null;
            }
            
            static::afficheVue([
                "pagetitle" => "Station",
                "cheminVueBody" => "station/station.php",
                "info" => (new StationRepository)->select($_GET["id"]),
                "meteoData" => ControllerStation::getMeteoDataDay((new StationRepository)->select($_GET["id"]), $date)
            ]);
        } else {
            MessageFlash::ajouter("danger", "Accès non autorisé, veuillez vous connecter.");
            static::rediriger("controller=compte&action=formulaireConnexion");
        }
    }

    public static function ajouterStationUtilisateur(): void{
        // recuperer : ID Utilisateur avec
        $loginCompte = ConnexionCompte::getLoginCompteConnecte();
        
        $idStation = $_GET["id"];

        $stationUtilisateur = new UtilisateurStation(0, $idStation, $loginCompte);

        $stationUtilisateurURL = rawurlencode((new UtilisateurStationRepository())->insert($stationUtilisateur));

        MessageFlash::ajouter("success", "Station ajoutée à l'utilisateur !");
        static::rediriger(parse_url($_SERVER['HTTP_REFERER'], PHP_URL_QUERY));

    }

    public static function enleverStationUtilisateur(): void{
        // on récupère la station à enlever
        $station = (new UtilisateurStationRepository())->selectbyinfo("IdStation", $_GET["id"])[0] ?? null;
        if($station) {
            // on la supprime
            (new UtilisateurStationRepository())->delete($station->getId());
            MessageFlash::ajouter("success", "Station enlevée de l'utilisateur !");
            static::rediriger(parse_url($_SERVER['HTTP_REFERER'], PHP_URL_QUERY));
        } else {
            MessageFlash::ajouter("danger", "Erreur : la station n'existe pas dans la liste de l'utilisateur.");
            static::rediriger();
            return;
        }
    }


    public static function getMeteoDataDay($station, $day = null) {
        // Si aucune date n'est fournie, utilise la date du jour
        if ($day == null) {
            $day = date('Y-m-d');
            $debut = $day;
            $debut_date = new DateTime($debut);
            $debut_date->sub(new DateInterval('P5D')); // P5D signifie "period of 5 days" en arrière
            $debut_bon_format = $debut_date->format('Y-m-d');            
        } else {
            $debut_date = new DateTime($day);
            $debut_bon_format = $debut_date->format('Y-m-d');
        }
        
        // Utilisation correcte de $debut_date pour obtenir la date de fin
        $date = clone $debut_date; // Clone pour ne pas modifier $debut_date
        $date->add(new DateInterval('P1D')); // P1D signifie "period of 1 day"
        $fin = $date->format('Y-m-d');

        
        //var_dump($debut_bon_format, $fin);
        $station_nom = addslashes($station->getNom()); // Échappement pour éviter les problèmes de syntaxe SQL

        $whereClause = "(nom='$station_nom')AND(date>=date'$debut_bon_format')AND(date<date'$fin')";
        $queryParams = [
            'limit' => 100,
            'where' => $whereClause
        ];

        $url = "https://public.opendatasoft.com/api/explore/v2.1/catalog/datasets/donnees-synop-essentielles-omm/records?" . 
        http_build_query($queryParams);




        
        $response = file_get_contents($url);
        $data = json_decode($response, true);
        $results = $data['results'] ?? [];

        // Débogage pour voir la structure des données
        //echo '<pre>'; print_r($results); echo '</pre>';

        // Initialisation des valeurs pour la moyenne
        $totalPmer = $totalT = $totalU = $totalVv = $totalFf = 0;
        $countPmer = $countT = $countU = $countVv = $countFf = 0;
        $count = 1;

        foreach ($results as $record) {
            if (!empty($record['pmer'])) {
                $totalPmer += $record['pmer'];
                $countPmer++;
            }
            if (!empty($record['tc'])) {
                $totalT += $record['tc'];
                $countT++;
            }
            if (!empty($record['u'])) {
                $totalU += $record['u'];
                $countU++;
            }
            if (!empty($record['vv'])) {
                $totalVv += $record['vv'];
                $countVv++;
            }
            if (!empty($record['ff'])) {
                $totalFf += $record['ff'];
                $countFf++;
            }
            if($count == 1){
                $count += 1;
                $precipitation24 = $record['rr24'] ?? null;
                $TempMini24 = $record['tn24'] ?? 'aucune information';
                $TempMaxi24 = $record['tx24'] ?? 'aucune information';
            }
        }

        if ($countPmer === 0 || $countT === 0 || $countU === 0 || $countVv === 0) return null;

        return [
            'pmer' => round($totalPmer / $countPmer, 4),
            'tc' => round($totalT / $countT, 4),
            'u' => round($totalU / $countU, 4),
            'vv' => round($totalVv / $countVv, 4),
            'ff' => round($totalFf / $countFf, 4),
            'tn24' => $TempMini24,
            'tx24' => $TempMaxi24,
            'rr24' => $precipitation24,
            'day' => $debut_bon_format,
        ];
    }
}