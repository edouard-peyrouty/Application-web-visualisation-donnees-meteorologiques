<?php 

namespace App\Controller;

use App\Lib\MessageFlash;
use App\Lib\ConnexionCompte;
use App\Model\StaticRepository\CompteRepository;
use App\Model\StaticRepository\StationRepository;

class GenericController {

    protected static function afficheVue(array $parametres = []) : void {
        extract($parametres); // Crée des variables à partir du tableau $parametres
        $messagesFlash = MessageFlash::lireTousMessages();
        require __DIR__."/../view/view.php"; // Charge la vue
    }

    public static function rediriger($url="") : void {
        header("Location: frontController.php?$url"); 
        exit();
    }

    public static function accueil() : void {
        static::afficheVue([
            "pagetitle" => "Accueil",
            "cheminVueBody" => "accueil.php",
            "liste_stations" => (new StationRepository)->selectAll()
        ]);
    }
}