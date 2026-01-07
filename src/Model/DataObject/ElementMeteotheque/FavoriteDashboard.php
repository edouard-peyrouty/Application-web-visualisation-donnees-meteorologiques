<?php

namespace App\Model\DataObject\ElementMeteotheque;

use App\Model\DataObject\ElementMeteotheque\Dashboard;
use App\Model\DataObject\AbstractDataObject;

class FavoriteDashboard extends AbstractDataObject{

    private ?Dashboard $dashboard;
    private string $login_compte;
    private int $IdFavoriteDashboard;

    public function __construct(?Dashboard $dashboard, string $login_compte, int $IdFavoriteDashboard = 0) 
    {
        $this->dashboard = $dashboard;
        $this->login_compte = $login_compte;
        $this->IdFavoriteDashboard = $IdFavoriteDashboard;
    }

    public function get_dashboard(): ?Dashboard { return $this->dashboard; }
    public function get_login_compte(): string { return $this->login_compte; }
    public function get_id(): int { return $this->IdFavoriteDashboard; }

    public function set_dashboard(?Dashboard $dashboard): void { $this->dashboard = $dashboard; }    
    public function set_login_compte(string $login_compte): void { $this->login_compte = $login_compte; }  
    public function set_id(int $id): void { $this->IdFavoriteDashboard = $id; }  

    public function formatTableau(): array {
        return [
            "dashboard" => $this->dashboard?->get_id(), 
            "login_compte" => $this->login_compte,
        ];
    }
}