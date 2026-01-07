<?php
    
    require_once __DIR__.'/../../Lib/Psr4AutoloaderClass.php';

    // instantiate the loader
    $loader = new App\Lib\Psr4AutoloaderClass();
    // register the base directories for the namespace prefix
    $loader->addNamespace('App', __DIR__ . '/../../../src');
    // register the autoloader
    $loader->register();

    use App\Model\DynamicRequests\Request;
    use App\Model\StaticRepository\StationRepository;

    // PS : requete en deux étapes car sinon impossible de récupérer la liste des stations sans doublons

    // on fait une première requête pour récupérer la liste des identifiants de stations
    $liste_ids_stations = Request::request("select=numer_sta&group_by=numer_sta");

    // pour chaque station on récupère ses infos
    $liste_stations = [];
    foreach($liste_ids_stations as $id_station) {
        $oui = $id_station["numer_sta"];
        $liste_stations[] = Request::request("select=nom,numer_sta,code_reg,code_dep,latitude,longitude&refine=numer_sta:$oui&order_by=code_reg%20DESC", 1)[0];
    }

    // on ajoute les stations dans la base de données
    foreach($liste_stations as $stationFormatTableau) {
        $station = (new StationRepository)->construire($stationFormatTableau);
        (new StationRepository)->insert($station);
    }

    echo "Table Station mise à jour!";