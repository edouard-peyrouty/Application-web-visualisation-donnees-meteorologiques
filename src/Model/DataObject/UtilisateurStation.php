<?php

namespace App\Model\DataObject;

class UtilisateurStation extends AbstractDataObject {

    private int $id;
    private int $IdStation;
    private string $login_utilisateur;

    public function __construct(int $id, int $IdStation, string $login_utilisateur) {
        $this->id = $id;
        $this->IdStation = $IdStation;
        $this->login_utilisateur = $login_utilisateur;
    }

    public function formatTableau(): array {
        return [
            "IdStation" => $this->IdStation,
            "login_utilisateur" => $this->login_utilisateur,
        ];
    }

    // Getter pour id
    public function getId(): int {
        return $this->id;
    }

    // Setter pour id
    public function setId(int $id): void {
        $this->id = $id;
    }

    // Getter pour IdStation
    public function getIdStation(): int {
        return $this->IdStation;
    }

    // Setter pour IdStation
    public function setIdStation(int $IdStation): void {
        $this->IdStation = $IdStation;
    }

    // Getter pour login_utilisateur
    public function getLoginUtilisateur(): string {
        return $this->login_utilisateur;
    }

    // Setter pour login_utilisateur
    public function setLoginUtilisateur(string $login_utilisateur): void {
        $this->login_utilisateur = $login_utilisateur;
    }
}

/*
==============================================================
SQL Schema pour la table UtilisateurStation :

-- Suppression de la table si elle existe déjà
DROP TABLE IF EXISTS `UtilisateurStation`;

-- Création de la table UtilisateurStation
CREATE TABLE `UtilisateurStation` (
  `id` int NOT NULL AUTO_INCREMENT,
  `IdStation` int NOT NULL,
  `login_utilisateur` varchar(20) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `IdStation` (`IdStation`),
  KEY `login_utilisateur` (`login_utilisateur`),
  CONSTRAINT `UtilisateurStation_ibfk_1` FOREIGN KEY (`IdStation`) REFERENCES `Station` (`numer_sta`),
  CONSTRAINT `UtilisateurStation_ibfk_2` FOREIGN KEY (`login_utilisateur`) REFERENCES `Compte` (`login`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
==============================================================
*/
