<?php

namespace App\Model\StaticRepository;

use App\Lib\ConnexionCompte;
use App\Model\DataObject\AbstractDataObject;
use App\Model\DataObject\ElementMeteotheque\Item\Item;

class ElementMeteothequeRepository extends AbstractRepository {

    protected function getNomTable() : string {
        return "Item";
    }

    protected function getNomClePrimaire(): string {
        return "IdItem";   
    }

    protected function getNomsColonnes(): array {
        return [
            "type_item", "titre", "parametre", "date_debut", "date_fin", "precision_temporelle", "zone_spatiale",
            "precision_spatiale", "login_compte", "valeur_min", "valeur_max"
        ];
    }

    public function construire(array $objetFormatTableau): AbstractDataObject {
        return new Item(
                        $objetFormatTableau["login_compte"],
                        $objetFormatTableau["titre"],
                        $objetFormatTableau["type_item"],
                        $objetFormatTableau["parametre"], 
                        $objetFormatTableau["date_debut"], 
                        $objetFormatTableau["date_fin"], 
                        $objetFormatTableau["precision_temporelle"],
                        $objetFormatTableau["zone_spatiale"],
                        $objetFormatTableau["precision_spatiale"],
                        $objetFormatTableau["valeur_min"],
                        $objetFormatTableau["valeur_max"],
                        $objetFormatTableau["IdItem"]
        );
    } 

    public function selectAll(): array
    {
        $nom_table = $this->getNomTable();
        $sql = "SELECT * from $nom_table WHERE login_compte = :login_compte;";
        $pdoStatement = DatabaseConnection::getPdo()->prepare($sql);
        $values = array("login_compte" => ConnexionCompte::getLoginCompteConnecte());
        $pdoStatement->execute($values);
        $liste_objets = [];
        foreach($pdoStatement->fetchAll() as $objetFormatTableau) {
            $liste_objets[] = $this->construire($objetFormatTableau);
        }
        return $liste_objets;
    }
}