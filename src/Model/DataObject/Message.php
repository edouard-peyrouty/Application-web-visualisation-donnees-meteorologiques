<?php

namespace App\Model\DataObject;

class Message extends AbstractDataObject {
    private int $id;
    private string $expediteur;
    private string $destinataire;
    private string $contenu;
    private string $date_envoi;

    public function __construct(int $id, string $expediteur, string $destinataire, string $contenu, string $date_envoi) {
        $this->id = $id;
        $this->expediteur = $expediteur;
        $this->destinataire = $destinataire;
        $this->contenu = $contenu;
        $this->date_envoi = $date_envoi;
    }

    public function getId() { return $this->id; }
    public function getExpediteur() { return $this->expediteur; }
    public function getDestinataire() { return $this->destinataire; }
    public function getContenu() { return $this->contenu; }
    public function getDateEnvoi() { return $this->date_envoi; }

    public function formatTableau(): array {
        return [
            "id" => $this->id,
            "expediteur" => $this->expediteur,
            "destinataire" => $this->destinataire,
            "contenu" => $this->contenu,
            "date_envoi" => $this->date_envoi
        ];
    }
}