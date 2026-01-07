<?php
    
namespace App\Model\DataObject\ElementMeteotheque;
    
use App\Model\DataObject\AbstractDataObject;

abstract class ElementMeteotheque extends AbstractDataObject{

    private int $id;
    private string $login_compte;
    private string $titre;

    public function __construct($login_compte, $titre, $id=0) {
        $this->login_compte = $login_compte;
        $this->titre = $titre;
        $this->id = $id;
    }

    public function get_id(): int {return $this->id;}
    public function get_login_compte(): string {return $this->login_compte;}
    public function get_titre(): string {return $this->titre;}

    public function set_id(int $id): void {$this->id = $id;}
    public function set_login_compte(string $login_compte): void {$this->login_compte = $login_compte;}
    public function set_titre(string $titre): void {$this->titre = $titre;}

    public function formatTableau(): array {
        return [ 
            "titre" => $this->titre,
            "login_compte" => $this->login_compte
        ];
    }
}