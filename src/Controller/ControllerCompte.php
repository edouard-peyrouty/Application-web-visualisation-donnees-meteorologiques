<?php

namespace App\Controller;

use App\Lib\ConnexionCompte;
use App\Lib\MessageFlash;
use App\Lib\MotDePasse;
use App\Model\DataObject\Compte\Compte;
use App\Model\StaticRepository\CompteRepository;

class ControllerCompte extends GenericController {

    // CREATION
    
    // formulaire de demande de compte
    public static function formulaireDemande() : void {
        $login = isset($_GET["login"]) ? rawurldecode($_GET["login"]) : "";
        static::afficheVue([
                "pagetitle" => "Création d'un compte",
                "cheminVueBody" => "compte/formulaireDemande.php",
                "login" => $login
            ]); 
    }

    // création d'un compte au statut "en attente" -> redirige vers la page d'acceuil
    public static function asked(): void {
        $loginURL = "";
        // on vérifie que tous les champs sont bien remplis
        if(isset($_POST["login"])  && isset($_POST["mdp"]) && isset($_POST["mdp2"])) {
            $loginURL = rawurlencode($_POST["login"]);
            // On vérifie que le login n'existe pas déjà
            if(!(new CompteRepository)->select($_POST["login"])) {
                // on vérifie que les deux nouveaux mots de passe coïncident
                if($_POST["mdp"] == $_POST["mdp2"]) {
                    $compte = Compte::construireDepuisFormulaire($_POST);
                    (new CompteRepository)->insert($compte);
                    MessageFlash::ajouter("success", "La demande de compte a bien été effectuée!");
                    static::rediriger();
                } else {
                    MessageFlash::ajouter("warning", "Mots de passe distincts");
                }
            } else {
                MessageFlash::ajouter("warning", "Identifiant déjà attribué");
            }
        } else {
            MessageFlash::ajouter("danger", "Formulaire incomplet");
        }
        static::rediriger("controller=compte&action=formulaireDemande&login=$loginURL");
    }

    // Affiche la liste des demandes de compte
    public static function listeDemandes(): void {
        // on autorise l'accès uniquement aux administrateurs
        if(ConnexionCompte::estAdministrateur()) {
            static::afficheVue([
                "pagetitle" => "Demandes de compte en attente",
                // "cheminVueBody" => "compte/listeDemandes.php",
                "cheminVueBody" => "compte/administration_comptes.php",
                "liste_demandes" => (new CompteRepository)->get_liste_demandes()
            ]);
        } else {
            MessageFlash::ajouter("danger", "Accès interdit");
            static::rediriger();
        }
    }

    public static function administrationComptes(): void {
        // on autorise l'accès uniquement aux administrateurs
        if(ConnexionCompte::estAdministrateur()) {
            static::afficheVue([
                "pagetitle" => "Administration des comptes",
                "cheminVueBody" => "compte/administration_comptes.php",
                "liste_Comptes" => (new CompteRepository())->selectAll(),
                "liste_demandes" => (new CompteRepository)->get_liste_demandes()
            ]);
        } else {
            MessageFlash::ajouter("danger", "Accès interdit");
            static::rediriger();
        }
    }

    // passage d'un compte "en attente" à un vrai compte -> redirige vers la page d'acceuil
    public static function accepted() : void {
        // on autorise l'accès uniquement aux administrateurs
        if(ConnexionCompte::estAdministrateur()) {
            // On vérifie que l'URL est complète
            if(isset($_GET["login"])) {
                // on modifie le compte pour qu'il ne soit plus en attente
                $compte = (new CompteRepository)->select($_GET["login"]);
                // On vérifie que le compte existe
                if($compte) {
                    $compte->set_en_attente(false);
                    (new CompteRepository)->update($compte);
                    MessageFlash::ajouter("success", "Le compte a bien été créé");
                } else {
                    MessageFlash::ajouter("danger", "Identifiant inconnu");
                } 
            } else {
                MessageFlash::ajouter("danger", "Identifiant non précisé");
            }   
        }  else {
            MessageFlash::ajouter("danger", "Accès interdit");
        }
        static::rediriger();
    }

    // refus d'une demande de compte (= supprimé de la BDD) -> redirige vers la page d'acceuil
    public static function rejected() : void {
        // on autorise l'accès uniquement aux administrateurs
        if(ConnexionCompte::estAdministrateur()) {
            if(isset($_GET["login"])) {
                // on supprime la demande de compte 
                (new CompteRepository)->delete($_GET["login"]);
                MessageFlash::ajouter("success", "Demande refusée");
            } else {
                MessageFlash::ajouter("danger", "Identifiant non précisé");
            } 
        }  else {
            MessageFlash::ajouter("danger", "Accès interdit");
        }
        static::rediriger();
    }

    // CONNEXION
    
    // Formulaire de connexion
    public static function formulaireConnexion() : void {
        $login = isset($_GET["login"]) ? rawurldecode($_GET["login"]) : "";
        static::afficheVue([
            "pagetitle" => "Connexion",
            "cheminVueBody" => "compte/formulaireConnexion.php",
            "login" => $login
        ]);
    }

    // Connexion -> redirige vers la page d'acceuil 
    public static function connecter() : void {
        $loginURL = "";
        // On vérifie que le formulaire est complet
        if(isset($_POST["login"]) && isset($_POST["mdp"])) {
            $loginURL = rawurlencode($_POST["login"]);
            $compte = (new CompteRepository)->select($_POST["login"]);
            // On vérifie que le compte existe
            if($compte) {
                // On vérifie que le mot de passe est correct
                if(MotDePasse::verifier($_POST["mdp"], $compte->get_password())) {
                    // On vérifie que le compte n'est pas une demande en attente
                    if(!$compte->get_en_attente()) {
                        ConnexionCompte::connecter($compte->get_login());
                        MessageFlash::ajouter("success", "Connexion réussie");
                        static::rediriger();
                    } else {
                        MessageFlash::ajouter("warning", "Votre demande n'a pas encore été acceptée");
                    }
                } else {
                    MessageFlash::ajouter("warning", "Mot de passe incorrect.");
                }
            } else {
                MessageFlash::ajouter("warning", "Identifiant incorrect");
            }
        } else {
            MessageFlash::ajouter("danger", "Formulaire incomplet"); 
        }
        static::rediriger("controller=compte&action=formulaireConnexion&login=$loginURL"); 
    }

    // Déconnexion -> redirige vers la page de connexion 
    public static function deconnecter() : void {
        ConnexionCompte::deconnecter();
        MessageFlash::ajouter("success", "Déconnexion réussie");
        static::rediriger("controller=compte&action=formulaireConnexion");
    }

    // LECTURE

    public static function monCompte() : void {
        if(ConnexionCompte::estConnecte()) {
            $login = ConnexionCompte::getLoginCompteConnecte();
            $compte = (new CompteRepository())->select($login);
            if($compte) {
                static::afficheVue([
                    "compte" => $compte,
                    "pagetitle" => "Mon compte",
                    "cheminVueBody" => "compte/monCompte.php"
                ]);
                exit();
            } else {
                MessageFlash::ajouter("warning", "Compte inconnu");
            }
        } else {
            MessageFlash::ajouter("danger", "Vous n'êtes pas connecté!");
        }
        static::rediriger();
    }

    public static function createUser() : void{
        if(ConnexionCompte::estAdministrateur()) {
            static::afficheVue([
                "pagetitle" => "Création d'un compte",
                "cheminVueBody" => "compte/createUser.php",
            ]); 
        }
    }

    // // Déclaration de type de retour void : la fonction ne retourne pas de valeur
    public static function listeUser() : void {
        static::afficheVue([
            "liste_Comptes" => (new CompteRepository())->selectAll(),
            "pagetitle" => "Liste des Comptes",
            "cheminVueBody" => "compte/list.php"
        ]);
    }

    public static function update() : void { 
        $login = $_GET['login'];
        if(ConnexionCompte::estCompteConnecte($login) || ConnexionCompte::estAdministrateur()) {
            $compte = (new CompteRepository)->select($login);
            if($compte) {
                static::afficheVue([
                    "compte" => $compte,
                    "pagetitle" => "Modification d'un compte",
                    "cheminVueBody" => "compte/formulaireModification.php"
                ]);
                exit();
            } else {
                MessageFlash::ajouter("warning", "L'identifiant que vous cherchez n'existe pas."); 
            }
        } else {
            MessageFlash::ajouter("danger", "Accès interdit");
        }
        static::rediriger();
    }


    public static function updated() : void {
        // on vérifie que tous les champs sont bien remplie
        if(isset($_GET["login"]) && isset($_GET["mdp"]) && isset($_GET["new_mdp"]) && isset($_GET["new_mdp2"])) 
        {
            // on vérifie que l'Compte existe
            $Compte = (new CompteRepository)->select($_GET["login"]);
            if($Compte) {
                // on vérifie que les deux nouveaux mots de passe coïncident
                if($_GET["new_mdp"] == $_GET["new_mdp2"]) {

                    // On vérifie que l'ancien mot de passe est correct
                    if(MotDePasse::verifier($_GET["mdp"], $Compte->get_password())) {
                        // On vérifie que l'Compte mis à jour correspond à l'Compte connecté
                        if(ConnexionCompte::estCompteConnecte($Compte->get_login()) || ConnexionCompte::estAdministrateur()) {
                            $Compte->set_password($_GET["new_mdp"]);
                            (new CompteRepository)->update($Compte);
                            $login = $Compte->get_login();
                            $message = "Le compte ayant l'identifiant $login a bien été mis à jour.";
                            MessageFlash::ajouter("success", $message);
                            static::rediriger();
                            exit();
                        } else {
                            MessageFlash::ajouter("danger", "Impossible de modifier un compte non connecté");
                        }
                    } else {
                        MessageFlash::ajouter("warning", "Ancien mot de passe erroné"); 
                    }
                } else {
                    MessageFlash::ajouter("warning", "Mots de passe distincts");   
                }
            } else {
                MessageFlash::ajouter("warning", "L'identifiant que vous cherchez n'existe pas.");
            }
        } else {
            MessageFlash::ajouter("danger", "Formulaire incomplet");
        }
        static::update();
    }

    public static function delete() : void {
        if(isset($_GET["login"])) {
            $login = $_GET['login'];
            // On vérifie que l'Compte à supprimer correspond à l'Compte connecté
            if(ConnexionCompte::estCompteConnecte($login) || ConnexionCompte::estAdministrateur()) {
                (new CompteRepository())->delete($login);
                $message = "Le compte ayant l'identifiant $login a bien été supprimé.";
                if($_GET["login"] == ConnexionCompte::getLoginCompteConnecte()){
                    MessageFlash::ajouter("success", $message);
                    static::deconnecter();
                }
                MessageFlash::ajouter("success", $message);
                static::rediriger();
                exit();
            } else {
                MessageFlash::ajouter("danger", "Impossible de supprimer un compte non connecté");
            }
        } else {
            MessageFlash::ajouter("danger", "Identifiant non précisé");
        }
        static::rediriger();
    }


    public static function createdUser(): void {
        $loginURL = "";
        // on vérifie que tous les champs sont bien remplis
        if(isset($_POST["login"])  && isset($_POST["mdp"]) && isset($_POST["mdp2"])) {
            $loginURL = rawurlencode($_POST["login"]);
            // On vérifie que le login n'existe pas déjà
            if(!(new CompteRepository)->select($_POST["login"])) {
                // on vérifie que les deux nouveaux mots de passe coïncident
                if($_POST["mdp"] == $_POST["mdp2"]) {
                    $compte = Compte::construireDepuisFormulaire($_POST);
                    $compte->set_en_attente(0);
                    try {
                        if($_POST["estAdmin"] == 'oui'){
                            $compte->set_est_admin(1);
                        }else{
                            $compte->set_est_admin(0);
                        }
                    } catch (\Throwable $th) {
                        $compte->set_est_admin(0);
                    }

                    (new CompteRepository)->insert($compte);
                    MessageFlash::ajouter("success", "L'utilisateur à bien été ajouté");
                    static::rediriger();
                } else {
                    MessageFlash::ajouter("warning", "Mots de passe distincts");
                }
            } else {
                MessageFlash::ajouter("warning", "Identifiant déjà attribué");
            }
        } else {
            MessageFlash::ajouter("danger", "Formulaire incomplet");
        }
        static::rediriger();
    }

}
