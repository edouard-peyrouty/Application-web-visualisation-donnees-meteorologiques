<?php

namespace App\Model\StaticRepository;

use App\Model\DataObject\AbstractDataObject;
use App\Model\DataObject\ElementMeteotheque\FavoriteDashboard;
use App\Model\StaticRepository\DashboardRepository;

class FavoriteDashboardRepository extends ElementMeteothequeRepository {

    protected function getNomTable() : string {
        return "FavoriteDashBoard";
    }

    protected function getNomClePrimaire(): string {
        return "IdFavoriteDashboard";   
    }

    protected function getNomsColonnes(): array {
        return ["login_compte", "dashboard"];
    }

    public function construire(array $objetFormatTableau): AbstractDataObject {
        $dashboard = (new DashboardRepository())->select($objetFormatTableau["dashboard"]);
        return new FavoriteDashboard(
            $dashboard,
            $objetFormatTableau["login_compte"],
            $objetFormatTableau["IdFavoriteDashboard"] ?? 0
        );
    } 

    public function getDashboardsByLogin(string $login_compte): array {
        $dashboards = [];
        $sql = "SELECT dashboard FROM FavoriteDashBoard WHERE login_compte = :login_compte";
        $pdoStatement = DatabaseConnection::getPdo()->prepare($sql);
        $pdoStatement->execute(['login_compte' => $login_compte]);
        $dashboardRepo = new DashboardRepository();

        while ($row = $pdoStatement->fetch(\PDO::FETCH_ASSOC)) {
            $dashboard = $dashboardRepo->select($row['dashboard']);
            if ($dashboard !== null) {
                $dashboards[] = $dashboard;
            }
        }
        return $dashboards;
    }


    public function getFavoriteDashboardsByLogin(string $login_compte): array {
        $favorites = [];
        $sql = "SELECT * FROM FavoriteDashBoard WHERE login_compte = :login_compte";
        $pdoStatement = DatabaseConnection::getPdo()->prepare($sql);
        $pdoStatement->execute(['login_compte' => $login_compte]);

        while ($row = $pdoStatement->fetch(\PDO::FETCH_ASSOC)) {
            $favorite = $this->construire($row);
            if ($favorite !== null) {
                $favorites[] = $favorite;
            }
        }
        return $favorites;
    }

    public function getFavoriteDashboardsByDashboardId(int $dashboardId): array {
        $favorites = [];
        $sql = "SELECT * FROM FavoriteDashBoard WHERE dashboard = :dashboardId";
        $pdoStatement = DatabaseConnection::getPdo()->prepare($sql);
        $pdoStatement->execute(['dashboardId' => $dashboardId]);

        while ($row = $pdoStatement->fetch(\PDO::FETCH_ASSOC)) {
            $favorite = $this->construire($row);
            if ($favorite !== null) {
                $favorites[] = $favorite;
            }
        }
        return $favorites;
    }
}