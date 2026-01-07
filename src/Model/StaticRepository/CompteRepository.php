<?php

namespace App\Model\StaticRepository; 

use App\Model\DataObject\Compte\Compte;

class CompteRepository extends AbstractRepository {

    protected function getNomTable() : string {
        return "Compte";
    }

    protected function getNomClePrimaire(): string {
        return "login";
    }
    
    protected function getNomsColonnes(): array {
        return ["login", "password", "couleur", "est_admin", "en_attente"];
    }

    public function construire(array $objetFormatTableau): Compte {
        return new Compte(
                        $objetFormatTableau["login"],
                        $objetFormatTableau["password"],
                        $objetFormatTableau["couleur"],
                        $objetFormatTableau["est_admin"],
                        $objetFormatTableau["en_attente"]
                    );
    }
    
    public function get_liste_demandes(): array {
        $liste_demandes = [];
        $liste_comptes = parent::selectAll();
        foreach($liste_comptes as $compte) {
            if($compte->get_en_attente()) {
                array_push($liste_demandes, $compte);
            }
        }
        return $liste_demandes;
    }
}