<?php

namespace App\Model\DataObject\Compte;

use App\Lib\MotDePasse;
use App\Lib\PhotoProfil;
use App\Model\DataObject\AbstractDataObject;

class Compte extends AbstractDataObject {

    // attributs
    private string $login;
    private string $password;
    private string $couleur;
    private bool $est_admin;
    private bool $en_attente;

    // constructeur
    public function __construct(string $login, string $password, string $couleur="", bool $est_admin=false, bool $en_attente=true) {
        $this->login = $login;
        $this->password = $password;
        $this->couleur = $couleur;
        $this->est_admin = $est_admin;
        $this->en_attente = $en_attente;
    }

    // getters
    public function get_login(): string { return $this->login; }
    public function get_password(): string { return $this->password; }
    public function get_couleur(): string {return $this->couleur;}
    public function get_est_admin(): bool { return $this->est_admin; }
    public function get_en_attente(): bool { return $this->en_attente; }
    
    // setters
    public function set_login(string $login): void { $this->login = $login; }
    public function set_password(string $password): void { $this->password = MotDePasse::hacher($password); }
    public function set_couleur(string $couleur): void {$this->couleur = $couleur;}
    public function set_est_admin(bool $est_admin): void { $this->est_admin = $est_admin; }
    public function set_en_attente(bool $en_attente): void { $this->en_attente = $en_attente; }

    public function formatTableau(): array {
        return [ 
            "login" => $this->login,
            "password" => $this->password,
            "couleur" => $this->couleur,
            "est_admin" => $this->est_admin ? 1 : 0,
            "en_attente" => $this->en_attente ? 1 : 0
        ];
    }

    public static function construireDepuisFormulaire (array $ligneFormatTableau) : Compte {
        return new Compte(
            $ligneFormatTableau["login"], 
            MotDePasse::hacher($ligneFormatTableau["mdp"]),
            PhotoProfil::generer_couleur()
        );
    }
}