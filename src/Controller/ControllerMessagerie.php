<?php

namespace App\Controller;

use App\Lib\ConnexionCompte;
use App\Lib\MessageFlash;
use App\Model\StaticRepository\CompteRepository;
use App\Model\StaticRepository\MessageRepository;

class ControllerMessagerie extends GenericController {

    public static function messagerie(): void {
        if (!ConnexionCompte::estConnecte()) {
            MessageFlash::ajouter("danger", "Vous devez être connecté !");
            static::rediriger("controller=compte&action=formulaireConnexion");
        }
        $login = ConnexionCompte::getLoginCompteConnecte();
        $utilisateurs = (new CompteRepository())->selectAll();
        $utilisateurs = array_filter($utilisateurs, fn($u) => $u->get_login() !== $login);

        $destinataire = $_GET['destinataire'] ?? null;
        $conversations = (new MessageRepository())->getConversations($login);
        $messages = [];
        if ($destinataire) {
            $messages = (new MessageRepository())->getMessages($login, $destinataire);
        }

        static::afficheVue([
            "pagetitle" => "Messagerie",
            "cheminVueBody" => "messagerie/messagerie.php",
            "utilisateurs" => $utilisateurs,
            "conversations" => $conversations,
            "destinataire" => $destinataire,
            "messages" => $messages,
            "login" => $login
        ]);
    }

    public static function envoyer(): void {
        if (!ConnexionCompte::estConnecte()) {
            MessageFlash::ajouter("danger", "Vous devez être connecté !");
            static::rediriger("controller=compte&action=formulaireConnexion");
        }
        $login = ConnexionCompte::getLoginCompteConnecte();
        $destinataire = $_POST['destinataire'] ?? null;
        $contenu = trim($_POST['contenu'] ?? '');
        if ($destinataire && $contenu !== '') {
            (new MessageRepository())->envoyer($login, $destinataire, $contenu);
        }
        static::rediriger("controller=messagerie&action=messagerie&destinataire=" . urlencode($destinataire));
    }
    public static function envoyerItem(): void {
        if (!ConnexionCompte::estConnecte()) {
            MessageFlash::ajouter("danger", "Vous devez être connecté !");
            static::rediriger("controller=compte&action=formulaireConnexion");
        }
        $login = ConnexionCompte::getLoginCompteConnecte();
        $destinataire = $_POST['destinataire'] ?? null;
        $id_item = $_POST['id_item'] ?? null;
        if ($destinataire && $id_item) {
            $item = (new \App\Model\StaticRepository\ElementMeteothequeRepository())->select($id_item);
            if ($item) {
                $titre = $item->get_titre();
                // On envoie titre + id dans le message
                $contenu = "[ITEMLINK:id=$id_item;title=" . htmlspecialchars($titre) . "]";
                (new MessageRepository())->envoyer($login, $destinataire, $contenu);
            }
        }
        static::rediriger("controller=messagerie&action=messagerie&destinataire=" . urlencode($destinataire));
    }
}