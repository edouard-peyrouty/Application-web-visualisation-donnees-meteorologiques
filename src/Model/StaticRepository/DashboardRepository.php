<?php

namespace App\Model\StaticRepository;

use App\Model\DataObject\AbstractDataObject;
use App\Model\DataObject\ElementMeteotheque\Dashboard;

class DashboardRepository extends ElementMeteothequeRepository {

    protected function getNomTable() : string {
        return "Dashboard";
    }

    protected function getNomClePrimaire(): string {
        return "IdDashboard";   
    }

    protected function getNomsColonnes(): array {
        return ["titre", "couleur_fond", "item1", "item2", "item3", "item4", "login_compte", "isPublic"];
    }

    public function construire(array $objetFormatTableau): AbstractDataObject {
        return new Dashboard(
                        $objetFormatTableau["login_compte"],
                        $objetFormatTableau["titre"],
                        $objetFormatTableau["couleur_fond"],
                        $objetFormatTableau["IdDashboard"],
                        (new ElementMeteothequeRepository)->select($objetFormatTableau["item1"]),
                        (new ElementMeteothequeRepository)->select($objetFormatTableau["item2"]), 
                        (new ElementMeteothequeRepository)->select($objetFormatTableau["item3"]),
                        (new ElementMeteothequeRepository)->select($objetFormatTableau["item4"]),
                        $objetFormatTableau["isPublic"]
        );
    } 

    public function getAllPublicDashBoard():array{
        $liste_objets = [];
        $query = "SELECT * FROM Dashboard WHERE isPublic = 1";
        $pdoStatement = DatabaseConnection::getPdo()->query($query);
        $pdoStatement->setFetchMode(\PDO::FETCH_ASSOC);
        foreach($pdoStatement as $objetFormatTableau){
            $liste_objets[] = $this->construire($objetFormatTableau);
        }
        return $liste_objets;
    }
}