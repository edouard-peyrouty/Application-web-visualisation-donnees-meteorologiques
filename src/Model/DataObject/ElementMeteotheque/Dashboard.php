<?php

namespace App\Model\DataObject\ElementMeteotheque;

use App\Model\DataObject\ElementMeteotheque\ElementMeteotheque;
use App\Model\DataObject\ElementMeteotheque\Item\Item;

class Dashboard extends ElementMeteotheque {

    private string $titre;
    private string $couleur_fond;
    private ?Item $item1;
    private ?Item $item2;
    private ?Item $item3;
    private ?Item $item4;
    private bool $isPublic;

    public function __construct($compte, $titre, $couleur_fond, 
                                $id=0, $item1=null, $item2=null, $item3=null, $item4=null, $isPublic=false) 
    {
        parent::__construct($compte, $titre, $id);
        $this->couleur_fond = $couleur_fond;
        $this->item1 = $item1;
        $this->item2 = $item2;
        $this->item3 = $item3;
        $this->item4 = $item4;
        $this->isPublic = $isPublic;
    }

    public function get_couleur_fond(): string {return $this->couleur_fond;}   
    public function get_item1(): Item {return $this->item1;}
    public function get_item2(): Item {return $this->item2;}
    public function get_item3(): Item {return $this->item3;}
    public function get_item4(): Item {return $this->item4;}
    public function get_isPublic(): bool {return $this->isPublic;}   

    public function set_couleur_fond(string $couleur_fond): void {$this->couleur_fond = $couleur_fond;}
    public function set_item1(Item $item1): void {$this->item1 = $item1;}    
    public function set_item2(Item $item2): void {$this->item2 = $item2;}
    public function set_item3(Item $item3): void {$this->item3 = $item3;}
    public function set_item4(Item $item4): void {$this->item4 = $item4;}
    public function set_isPublic(bool $changeState): void {$this->isPublic = $changeState;}  

    public function formatTableau(): array {
        $tab = parent::formatTableau() + [
            "couleur_fond" => $this->couleur_fond,
            "item1" => $this->item1 ? $this->item1->get_id() : null,
            "item2" => $this->item2 ? $this->item2->get_id() : null,
            "item3" => $this->item3 ? $this->item3->get_id() : null,
            "item4" => $this->item4 ? $this->item4->get_id() : null,
            "isPublic" => $this->isPublic ? 1 : 0,
        ];
        // on met IdItem ou pas en fonction de si on ajoute ou modifie dans la BDD
        if($this->get_id() != 0) {
            $tab = ["IdDashboard" => $this->get_id()] + $tab;
        }
        return $tab;    
    }

    public function get_item(int $pos): ?Item {
        switch($pos) {
            case 0:
                return $this->item1;
            case 1:
                return $this->item2;
            case 2:
                return $this->item3;
            case 3:
                return $this->item4;
            default:
                return null;
        }
    }

    public function ajouterItem(int $pos, Item $item): void {
        switch($pos) {
            case 0:
                $this->item1 = $item;
                break;
            case 1:
                $this->item2 = $item;
                break;
            case 2:
                $this->item3 = $item;
                break;
            case 3:
                $this->item4 = $item;
                break;
        }
    }

    public function enleverItem(int $pos): void {
        switch($pos) {
            case 0:
                $this->item1 = null;
                break;
            case 1:
                $this->item2 = null;
                break;
            case 2:
                $this->item3 = null;
                break;
            case 3:
                $this->item4 = null;
                break;
        }
    }
}