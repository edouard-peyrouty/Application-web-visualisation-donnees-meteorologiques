<?php

namespace App\Controller;

use App\Lib\ConnexionCompte;
use App\Lib\MessageFlash;
use App\Model\DataObject\ElementMeteotheque\Item\Item;
use App\Model\DynamicRequests\Request;
use App\Model\StaticRepository\DashboardRepository;
use App\Model\StaticRepository\ElementMeteothequeRepository;
use App\Model\StaticRepository\UtilisateurStationRepository;

class ControllerMeteotheque extends GenericController {

    // CREATION

    // Formulaire de création d'un item
    public static function formulaireCreate(): void {
        // On vérifie qu'un compte est connecté
        if(ConnexionCompte::estConnecte()) {
            // On vérifie que l'url est complète
            if(isset($_GET["type"])) {
                $type = $_GET["type"];
                // On vérifie que le type d'item est valide
                if(in_array($type, Item::get_liste_types())) {
                    static::afficheVue([
                        "pagetitle" => "Création d'une $type",
                        "cheminVueBody" => "meteotheque/formulaireCreate.php",
                        "type_item" => $type
                    ]);
                    exit();
                } else {
                    MessageFlash::ajouter("danger", "Type d'item incorrect");
                } 
            } else {
                MessageFlash::ajouter("danger", "Type d'item non précisé");
            }
            static::rediriger("controller=meteotheque&action=readAll");
        } else {
            MessageFlash::ajouter("danger", "Accès non autorisé, vous devez vous connecter");
            static::rediriger("controller=compte&action=formulaireConnexion");
        } 
    }

    // Cration d'un item (action appelée par le formulaire de création)
    public static function create(): void {
        // On vérifie qu'un compte est connecté
        if(ConnexionCompte::estConnecte()) {
            // On vérifie que l'url est complète
            if(isset($_POST["type_item"]) && isset($_POST["parametre"]) && isset($_POST["precision_temporelle"])) {
                // on vérifie que la date de début est antérieure à la date de fin
                if($_POST["anneeDebut"] <= $_POST["anneeFin"]) {
                    $_POST["login_compte"] = ConnexionCompte::getLoginCompteConnecte();
                    $item = Item::construireDepuisFormulaire($_POST);
                    $_GET["id_item"] = (new ElementMeteothequeRepository)->insert($item);
                    MessageFlash::ajouter("success", "Nouvel item créé");
                    $id_itemURL = rawurlencode($_GET["id_item"]);
                    static::rediriger("controller=meteotheque&action=read&id_item=$id_itemURL");
                } else {
                    MessageFlash::ajouter("warning", "La date de début doit être antérieure à la date de fin");
                    static::rediriger("controller=meteotheque&action=formulaireCreate&type=".$_POST["type"]);
                }
            } else {
                MessageFlash::ajouter("danger", "Formulaire incomplet");
            }
        } else {
            MessageFlash::ajouter("danger", "Accès non autorisé, vous devez vous connecter");
            static::rediriger("controller=compte&action=formulaireConnexion");
        }
        static::rediriger("controller=meteotheque&action=formulaireCreate");
    }

    // LECTURE

    // Affiche la méthéotèque d'un compte
    public static function readAll(): void {
        // Accès autorisé uniquement si on est connecté
        if(ConnexionCompte::estConnecte()) {
            static::afficheVue([
                "pagetitle" => "Météothèque",
                "cheminVueBody" => "meteotheque/meteotheque.php",
                "liste_items" => (new ElementMeteothequeRepository)->selectAll(),
                "liste_dashboards" => (new DashboardRepository)->selectAll(),
                "liste_stations_utilisateur" => (new UtilisateurStationRepository)->selectbylogin(ConnexionCompte::getLoginCompteConnecte())
            ]);
        } else {
            MessageFlash::ajouter("danger", "Accès non autorisé, veuillez vous connecter.");
            static::rediriger("controller=compte&action=formulaireConnexion");
        }
    }

    // Affiche la page de présentation d'un item
    public static function read(): void {
        // on vérifie que l'URL est complète
        if(isset($_GET["id_item"])) {
            // On récupère l'item dans la bdd
            $item = (new ElementMeteothequeRepository)->select(rawurldecode($_GET["id_item"]));
            // On vérifie que l'item existe
            if($item) {
                // On récupère les données dans l'API
                switch ($item->getTypeItem()) {
                    case "courbe":
                    case "courbe-gb":
                    case "courbe-hh":
                    case "courbe-np":
                    case "courbe-dc":
                    case "line":
                    case "bar":
                        $donnees = Request::get_evolution($item);
                        break;
                    case "carte":
                        $donnees = Request::get_repartition($item);
                        break;
                    default:
                        MessageFlash::ajouter("danger", "Type d'élément inconnu.");
                        static::rediriger();
                        return;
                }

                # faire la requete API
                static::afficheVue([
                    "pagetitle" => "Météothèque",
                    "cheminVueBody" => "meteotheque/details_item.php",
                    "item" => $item,
                    "donnees" => $donnees
                ]);
                exit();
            } else {
                MessageFlash::ajouter("danger", "id_item incorrect.");
            }
        } else {
            MessageFlash::ajouter("danger", "URL incomplète : pas de id_item.");
        }
        static::rediriger();
    }

    // MODIFICATION

    public static function update() {
        // On vérifie qu'un compte est connecté
        if(ConnexionCompte::estConnecte()) {
            // On vérifie que l'id_item est précisé
            if(isset($_POST["id_item"])) {
                $item = (new ElementMeteothequeRepository)->select(rawurldecode($_POST["id_item"]));
                // On vérifie que l'item existe
                if($item) {
                    // On vérifie que l'url est complète
                    if(isset($_POST["type_item"]) && isset($_POST["parametre"]) && isset($_POST["precision_temporelle"])) {
                        $_POST["login_compte"] = ConnexionCompte::getLoginCompteConnecte();
                        $item->update($_POST);
                        (new ElementMeteothequeRepository)->update($item);
                        MessageFlash::ajouter("success", "L'item a bien été modifier");
                    } else {
                        MessageFlash::ajouter("danger", "Formulaire incomplet");
                    }
                    $id_itemURL = $_POST['id_item'];
                    static::rediriger("controller=meteotheque&action=read&id_item=$id_itemURL");
                } else {
                    MessageFlash::ajouter("danger", "id_item incorrect");
                }
            } else {
                MessageFlash::ajouter("danger", "Formulaire incomplet : id_item non précisé");
            }
            static::rediriger("controller=meteotheque&action=readAll");
        } else {
            MessageFlash::ajouter("danger", "Accès non autorisé, vous devez vous connecter");
            static::rediriger("controller=compte&action=formulaireConnexion");
        }   
    }

    public static function changer_titre() {
        if (ConnexionCompte::estConnecte()) {
            // On vérifie que l'id_item est précisé
            if(isset($_GET["id_item"]) && isset($_GET["titre"])) {
                $item = (new ElementMeteothequeRepository)->select(rawurldecode($_GET["id_item"]));
                // On vérifie que l'item existe
                if($item) {
                    // On vérifie que l'utilisateur connecté est le propriétaire de l'item
                    if(ConnexionCompte::getLoginCompteConnecte() == $item->get_login_compte()) {
                        $item->set_titre($_GET["titre"]);
                        (new ElementMeteothequeRepository)->update($item);
                        MessageFlash::ajouter("success", "Titre modifié");
                    } else {
                        MessageFlash::ajouter("danger", "Accès non autorisé, vous devez vous connecter");
                    }
                } else {
                    MessageFlash::ajouter("danger", "id_item incorrect");
                }
            } else {
                MessageFlash::ajouter("danger", "Formulaire incomplet : id_item ou titre non précisé");
            }
        } else {
            MessageFlash::ajouter("danger", "Accès non autorisé, vous devez vous connecter");
        }
        static::rediriger(parse_url($_SERVER['HTTP_REFERER'], PHP_URL_QUERY));
    }

    // Suppression d'un item
    public static function delete(): void {
        // On vérifie que l'id_item est précisé
        if(isset($_GET["id_item"])) {
            $item = (new ElementMeteothequeRepository)->select(rawurldecode($_GET["id_item"]));
            // On vérifie que l'item existe
            if($item) {
                // On vérifie que l'utilisateur connecté est le propriétaire de l'item
                if(ConnexionCompte::estConnecte() && ConnexionCompte::getLoginCompteConnecte() == $item->get_login_compte()) {
                    // On supprime l'item de la bdd
                    (new ElementMeteothequeRepository)->delete($item->get_id());
                    MessageFlash::ajouter("success", "L'item a bien été supprimé");
                } else {
                    MessageFlash::ajouter("danger", "Accès non autorisé, vous devez vous connecter");
                    static::rediriger("controller=compte&action=formulaireConnexion");
                }
            } else {
                MessageFlash::ajouter("danger", "id_item incorrect");
            }
        } else {
            MessageFlash::ajouter("danger", "Formulaire incomplet : id_item non précisé");
        }
        static::rediriger("controller=meteotheque&action=readAll"); 
    }
    public static function copyAndShow(): void {
        if (!ConnexionCompte::estConnecte()) {
            MessageFlash::ajouter("danger", "Vous devez être connecté !");
            static::rediriger("controller=compte&action=formulaireConnexion");
        }
        if (isset($_GET["id_item"])) {
            $item = (new \App\Model\StaticRepository\ElementMeteothequeRepository())->select($_GET["id_item"]);
            if ($item) {
                // Création d'un nouvel item avec les bons paramètres (utilise bien les bons getters)
                $newItem = new \App\Model\DataObject\ElementMeteotheque\Item\Item(
                    ConnexionCompte::getLoginCompteConnecte(), // login_compte
                    $item->get_titre(),
                    $item->getTypeItem(),
                    $item->getParametre(),
                    $item->getDateDebut(),
                    $item->getDateFin(),
                    $item->get_precision_temporelle(), // <-- correction ici
                    $item->getZoneSpatiale(),
                    $item->getPrecisionSpatiale(),
                    $item->getValeurMin(),
                    $item->getValeurMax()
                );
                $newId = (new \App\Model\StaticRepository\ElementMeteothequeRepository())->insert($newItem);
                MessageFlash::ajouter("success", "Item ajouté à vos items !");
                $newIdURL = rawurlencode($newId);
                static::rediriger("controller=meteotheque&action=read&id_item=$newIdURL");
            } else {
                MessageFlash::ajouter("danger", "Item introuvable.");
                static::rediriger("controller=messagerie&action=messagerie");
            }
        } else {
            MessageFlash::ajouter("danger", "Aucun item sélectionné.");
            static::rediriger("controller=messagerie&action=messagerie");
        }
    }
}