<?php

namespace App\Model\DataObject\ElementMeteotheque\Item;

use App\Model\DataObject\ElementMeteotheque\ElementMeteotheque;
use DateTime;

class Item extends ElementMeteotheque {

    private string $type_item;
    private string $parametre;
    private string $statistique;
    private string $date_debut;
    private string $date_fin;
    private string $precision_temporelle;
    private string $zone_spatiale;
    private string $precision_spatiale;
    private string $valeur_min;
    private string $valeur_max;

    public function __construct($compte, $titre, $type_item, $parametre, $date_debut, $date_fin,
                                $precision_temporelle, $zone_spatiale, $precision_spatiale, $valeur_min, 
                                $valeur_max, $id=0) 
    {
        parent::__construct($compte, $titre, $id);
        $this->type_item = $type_item;
        $this->parametre = $parametre;
        $this->date_debut = $date_debut;
        $this->date_fin = $date_fin;
        $this->precision_temporelle = $precision_temporelle;
        $this->zone_spatiale = $zone_spatiale;
        $this->precision_spatiale = $precision_spatiale;
        $this->valeur_min = $valeur_min;
        $this->valeur_max = $valeur_max;
    }

    public function getTypeItem(): string { return $this->type_item; }
    public function setTypeItem(string $type_item): void { $this->type_item = $type_item; }

    public function getParametre(): string { return $this->parametre; }
    public function setParametre(string $parametre): void { $this->parametre = $parametre; }

    public function getStatistique(): string { return $this->statistique; }
    public function setStatistique(string $statistique): void { $this->statistique = $statistique; }

    public function getDateDebut(): string { return $this->date_debut; }
    public function setDateDebut(string $date_debut): void { $this->date_debut = $date_debut; }

    public function getDateFin(): string { return $this->date_fin; }
    public function setDateFin(string $date_fin): void { $this->date_fin = $date_fin; }

    public function get_precision_temporelle() : string {return $this->precision_temporelle;}
    public function set_precision_temporelle(string $precision_temporelle): void {
        $this->precision_temporelle = $precision_temporelle;
    }

    public function getZoneSpatiale(): string { return $this->zone_spatiale; }
    public function setZoneSpatiale(string $zone_spatiale): void { $this->zone_spatiale = $zone_spatiale;}

    public function getPrecisionSpatiale(): string { return $this->precision_spatiale; }
    public function setPrecisionSpatiale(string $precision_spatiale): void { 
        $this->precision_spatiale = $precision_spatiale; 
    }

    public function getValeurMin(): string { return $this->valeur_min; }
    public function setValeurMin(string $valeur_min): void { $this->valeur_min = $valeur_min; }

    public function getValeurMax(): string { return $this->valeur_max; }
    public function setValeurMax(string $valeur_max): void { $this->valeur_max = $valeur_max; }

    public function formatTableau(): array {
        $tab = parent::formatTableau() + [
            "type_item" => $this->type_item,
            "parametre" => $this->parametre, 
            "date_debut" => $this->date_debut,
            "date_fin" => $this->date_fin,
            "precision_temporelle" => $this->precision_temporelle,
            "zone_spatiale" => $this->zone_spatiale,
            "precision_spatiale" => $this->precision_spatiale,
            "valeur_min" => $this->valeur_min,  
            "valeur_max" => $this->valeur_max
        ];
        // on met IdItem ou pas en fonction de si on ajoute ou modifie dans la BDD
        if($this->get_id() != 0) {
            $tab = ["IdItem" => $this->get_id()] + $tab;
        }
        return $tab;
    }

    public static function get_liste_types(): array {
        return ["courbe", "carte"];
    }

    public function affiche(): string {
        return $this->type_item."; ".$this->parametre."; ".$this->date_debut."; ".$this->date_fin;
    }

    public static function construireDepuisFormulaire(array $objetFormatTableau): Item
    {
        $date_debut = $objetFormatTableau["anneeDebut"];
        $date_fin = $objetFormatTableau["anneeFin"];
        switch ($objetFormatTableau["precision_temporelle"]) {
            case "year":
                $date_debut .= "-01-01";
                $date_fin .= "-01-01";
                break;
            case "season":
                $date_debut .= "-".$objetFormatTableau["saisonDebut"]."-21";
                $date = new DateTime($date_fin."-".$objetFormatTableau["saisonFin"]."-22");
                $date->modify('+1 month');
                $date_fin = $date->format('Y-m-d');
                break;                       
            case "Month":
                $date_debut .= "-".$objetFormatTableau["moisDebut"]."-01";
                $date_fin .= "-".$objetFormatTableau["moisFin"]."-01";
                break;                       
            case "day":
                $date_debut = $objetFormatTableau["jourDebut"];
                $date_fin = $objetFormatTableau["jourFin"];
                break;                       
        }
        if ($objetFormatTableau["precision_spatiale"] == "pays") {
            $objetFormatTableau["zone_spatiale"] = "FR";
        }
        return new Item(
                            $objetFormatTableau["login_compte"],
                            $objetFormatTableau["titre"],
                            $objetFormatTableau["type_item"],
                            $objetFormatTableau["parametre"], 
                            $date_debut, 
                            $date_fin, 
                            $objetFormatTableau["precision_temporelle"],
                            $objetFormatTableau["zone_spatiale"],
                            $objetFormatTableau["precision_spatiale"],
                            $objetFormatTableau["valeur_min"],
                            $objetFormatTableau["valeur_max"]
                        );    
    }

    public function update(array $ligneFormatTableau) {
        $item = static::construireDepuisFormulaire($ligneFormatTableau);
        $this->set_titre($item->get_titre());
        $this->type_item = $item->getTypeItem();
        $this->parametre = $item->getParametre();
        $this->date_debut = $item->getDateDebut();
        $this->date_fin = $item->getDateFin();
        $this->precision_temporelle = $item->get_precision_temporelle();
        $this->zone_spatiale = $item->getZoneSpatiale();
        $this->precision_spatiale = $item->getPrecisionSpatiale();
        $this->valeur_min = $item->getValeurMin();
        $this->valeur_max = $item->getValeurMax();
    }
}