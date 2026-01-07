<?php

namespace App\Lib;

use App\Model\HTTP\Session;
use App\Model\StaticRepository\CompteRepository;

class ConnexionCompte {
    
    // L'utilisateur connecté sera enregistré en session associé à la clé suivante
    private static string $cleConnexion = "_compteConnecte";
    
    public static function connecter(string $login): void
    {
        Session::getInstance()->enregistrer(static::$cleConnexion, $login);
    }
    
    public static function estConnecte(): bool
    {
        return Session::getInstance()->contient(static::$cleConnexion);    
    }
    
    public static function deconnecter(): void
    {
        Session::getInstance()->supprimer(static::$cleConnexion);
    }
    
    public static function getLoginCompteConnecte(): ?string
    {
        if(static::estConnecte()) {
            return Session::getInstance()->lire(static::$cleConnexion);
        } else {
            return null;
        }
    }

    public static function estCompteConnecte($login): bool {
        return static::estConnecte() && ($login == static::getLoginCompteConnecte());
    }

    public static function estAdministrateur() : bool {
        $login = static::getLoginCompteConnecte();
        if($login != null) {
            $compte = (new CompteRepository)->select($login);
            return $compte->get_est_admin();
        }
        return false;
    }
}