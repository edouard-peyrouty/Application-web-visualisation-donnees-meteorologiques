<?php

namespace App\Model\StaticRepository;

use App\Model\DataObject\Message;

class MessageRepository extends AbstractRepository {
    protected function getNomTable(): string { return "Message"; }
    protected function getNomClePrimaire(): string { return "id"; }
    protected function getNomsColonnes(): array {
        return ["expediteur", "destinataire", "contenu", "date_envoi"];
    }

    public function construire(array $data): Message {
        return new Message(
            $data["id"],
            $data["expediteur"],
            $data["destinataire"],
            $data["contenu"],
            $data["date_envoi"]
        );
    }

    public function getConversations($login) {
        $pdo = DatabaseConnection::getPdo();
        $sql = "SELECT DISTINCT 
                    CASE WHEN expediteur = :login THEN destinataire ELSE expediteur END as user
                FROM Message
                WHERE expediteur = :login OR destinataire = :login
                  AND destinataire != 'global'
                  AND expediteur != destinataire";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['login' => $login]);
        return $stmt->fetchAll(\PDO::FETCH_COLUMN);
    }

    public function getMessages($login, $destinataire) {
        $pdo = DatabaseConnection::getPdo();
        $sql = "SELECT * FROM Message 
                WHERE (expediteur = :login AND destinataire = :dest) 
                   OR (expediteur = :dest AND destinataire = :login)
                ORDER BY date_envoi ASC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['login' => $login, 'dest' => $destinataire]);
        $res = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        return array_map([$this, 'construire'], $res);
    }

    public function envoyer($expediteur, $destinataire, $contenu) {
        $pdo = DatabaseConnection::getPdo();
        $sql = "INSERT INTO Message (expediteur, destinataire, contenu, date_envoi) VALUES (:exp, :dest, :contenu, NOW())";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'exp' => $expediteur,
            'dest' => $destinataire,
            'contenu' => $contenu
        ]);
    }
}