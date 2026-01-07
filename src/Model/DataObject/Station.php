<?php

namespace App\Model\DataObject;

class Station extends AbstractDataObject {

    private int $IdStation;
    public string $nom;
    private string $region;
    private string $departement;
    private float $longitute;
    private float $latitude;

    public function __construct($IdStation, $nom, $region, $departement, $longitute, $latitude) {
        $this->IdStation = $IdStation;
        $this->nom = $nom;
        $this->region = $region;
        $this->departement = $departement;
        $this->longitute = $longitute;
        $this->latitude = $latitude;
    }

    public function formatTableau(): array {
        return [
            "IdStation" => $this->IdStation,
            "nom" => $this->nom,
            "region" => $this->region,
            "departement" => $this->departement,
            "longitude" => $this->longitute,
            "latitude" => $this->latitude
        ];
    }

    // Getter pour IdStation
    public function getIdStation(): int {
        return $this->IdStation;
    }

    // Setter pour IdStation
    public function setIdStation(int $IdStation): void {
        $this->IdStation = $IdStation;
    }

    // Getter pour nom
    public function getNom(): string {
        return $this->nom;
    }

    // Setter pour nom
    public function setNom(string $nom): void {
        $this->nom = $nom;
    }

    // Getter pour region
    public function getRegion(): string {
        return $this->region;
    }

    // Setter pour region
    public function setRegion(string $region): void {
        $this->region = $region;
    }

    // Getter pour departement
    public function getDepartement(): string {
        return $this->departement;
    }

    // Setter pour departement
    public function setDepartement(string $departement): void {
        $this->departement = $departement;
    }

    // Getter pour longitute
    public function getLongitute(): float {
        return $this->longitute;
    }

    // Setter pour longitute
    public function setLongitute(float $longitute): void {
        $this->longitute = $longitute;
    }

    // Getter pour latitude
    public function getLatitude(): float {
        return $this->latitude;
    }

    // Setter pour latitude
    public function setLatitude(float $latitude): void {
        $this->latitude = $latitude;
    }
}
