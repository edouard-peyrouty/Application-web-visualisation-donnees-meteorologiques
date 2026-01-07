<?php

namespace App\Model\StaticRepository;

use App\Model\DataObject\UtilisateurStation;

class UtilisateurStationRepository extends AbstractRepository {

    protected function getNomTable() : string {
        return "UtilisateurStation";
    }

    protected function getNomClePrimaire(): string {
        return "id";
    }

    protected function getNomsColonnes(): array {
        return ["IdStation", "login_utilisateur"];
    }

    public function construire(array $objetFormatTableau): UtilisateurStation {
        return new UtilisateurStation(
            $objetFormatTableau["id"],
            $objetFormatTableau["IdStation"],
            $objetFormatTableau["login_utilisateur"]
        );
    }

    public function selectbylogin(string $login_utilisateur): array {
        $liste_stations_utilisateurs = static::selectbyinfo("login_utilisateur", $login_utilisateur);
        if(!$liste_stations_utilisateurs) {
            return [];
        }

        $liste_stations = [];
        foreach($liste_stations_utilisateurs as $station) {
            $liste_stations[] = (new StationRepository())->select($station->getIdStation());
        }
        return $liste_stations;
    }
}
