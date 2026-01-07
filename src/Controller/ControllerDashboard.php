<?php

namespace App\Controller;

use App\Lib\ConnexionCompte;
use App\Model\DataObject\ElementMeteotheque\Dashboard;
use App\Lib\PhotoProfil;
use App\Model\DataObject\ElementMeteotheque\FavoriteDashboard;
use App\Model\StaticRepository\DashboardRepository;
use App\Model\StaticRepository\FavoriteDashboardRepository;
use App\Lib\MessageFlash;
use App\Model\StaticRepository\ElementMeteothequeRepository;

class ControllerDashboard extends GenericController {

    // CREATION

    // Création d'un dashboard -> redirige vers la page du dashboard
    public static function create(): void {
        // On vérifie qu'un compte est connecté
        if(ConnexionCompte::estConnecte()) {
            // On crée un Dashboard avec des valeurs par défaut
            $dashboard = new Dashboard(
                ConnexionCompte::getLoginCompteConnecte(),
                "Dashboard sans titre",
                PhotoProfil::generer_couleur()
            );
            $dashboardURL = rawurlencode((new DashboardRepository())->insert($dashboard));
            MessageFlash::ajouter("success", "Dashboard créé avec succès");
            static::rediriger("controller=dashboard&action=afficher&id_dashboard=$dashboardURL");
        } else {
            MessageFlash::ajouter("danger", "Accès non autorisé, vous devez vous connecter");
            static::rediriger("controller=compte&action=formulaireConnexion");
        }
    }

    // ajout d'un item
    public static function ajouter(): void {
        // On vérifie qu'un compte est connecté
        if(ConnexionCompte::estConnecte()) {
            // On vérifie que l'id du dashboard est bien précisé
            if(isset($_GET["id_dashboard"])) {
                $dashboard = (new DashboardRepository())->select($_GET["id_dashboard"]);
                if($dashboard) {
                    // On vérifie que la position est bien précisée
                    if(isset($_GET["pos"])) {
                        $item = (new ElementMeteothequeRepository())->select($_GET["id_item"]);
                        if(!$item) {
                            MessageFlash::ajouter("danger", "Item non trouvé");
                            static::rediriger("controller=meteotheque&action=readAll");
                        }
                        $dashboard->ajouterItem($_GET["pos"], $item);
                        (new DashboardRepository())->update($dashboard);
                        MessageFlash::ajouter("success", "Item ajouté avec succès");
                        $dashboardURL = rawurlencode($dashboard->get_id());
                        static::rediriger("controller=dashboard&action=afficher&id_dashboard=$dashboardURL");
                    } else {
                        $dashboardURL = rawurlencode($dashboard->get_id());
                        MessageFlash::ajouter("danger", "Position non précisée");
                        static::rediriger("controller=dashboard&action=afficher&id_dashboard=$dashboardURL");
                    }
                } else {
                    MessageFlash::ajouter("danger", "Dashboard non trouvé");
                    static::rediriger("controller=meteotheque&action=readAll");
                }
            } else {
                MessageFlash::ajouter("danger", "Dashboard non précisé");
                static::rediriger("controller=meteotheque&action=readAll");
            }
        } else {
            MessageFlash::ajouter("danger", "Accès non autorisé, vous devez vous connecter");
            static::rediriger("controller=compte&action=formulaireConnexion");
        }
    }

    // suppression d'un item
    public static function enlever(): void {
        // On vérifie qu'un compte est connecté
        if(ConnexionCompte::estConnecte()) {
            // On vérifie que l'id du dashboard est bien précisé
            if(isset($_GET["id_dashboard"])) {
                $dashboard = (new DashboardRepository())->select($_GET["id_dashboard"]);
                if($dashboard) {
                    // On vérifie que l'id de l'item est bien précisé
                    if(isset($_GET["id_item"])) {
                        $item = (new ElementMeteothequeRepository())->select($_GET["id_item"]);
                        if(!$item) {
                            MessageFlash::ajouter("danger", "Item non trouvé");
                            static::rediriger("controller=meteotheque&action=readAll");
                        }
                        $dashboard->enleverItem($_GET["pos"]);
                        (new DashboardRepository())->update($dashboard);
                        MessageFlash::ajouter("success", "Item enlevé avec succès");
                        $dashboardURL = rawurlencode($dashboard->get_id());
                        static::rediriger("controller=dashboard&action=afficher&id_dashboard=$dashboardURL");
                    } else {
                        $dashboardURL = rawurlencode($dashboard->get_id());
                        MessageFlash::ajouter("danger", "Item non précisé");
                        static::rediriger("controller=dashboard&action=afficher&id_dashboard=$dashboardURL");
                    }
                } else {
                    MessageFlash::ajouter("danger", "Dashboard non trouvé");
                    static::rediriger("controller=meteotheque&action=readAll");
                }
            } else {
                MessageFlash::ajouter("danger", "Dashboard non précisé");
                static::rediriger("controller=meteotheque&action=readAll");
            }
        } else {
            MessageFlash::ajouter("danger", "Accès non autorisé, vous devez vous connecter");
            static::rediriger("controller=compte&action=formulaireConnexion");
        }
    }

    // Suppression d'un dashboard
    public static function supprimer(): void {
        // Vérifier si un compte est connecté
        if (ConnexionCompte::estConnecte()) {
            // Vérifier si l'ID du dashboard est bien précisé
            if (isset($_GET["id_dashboard"])) {
                $dashboardRepository = new DashboardRepository();
                $dashboard = $dashboardRepository->select($_GET["id_dashboard"]);

                if ($dashboard) {
                    // Vérifier si l'utilisateur est bien le propriétaire du dashboard
                    if (ConnexionCompte::getLoginCompteConnecte() === $dashboard->get_login_compte()) {
                        // Supprimer le dashboard
                        $dashboardRepository->delete($_GET["id_dashboard"]);
                        MessageFlash::ajouter("success", "Dashboard supprimé avec succès");
                    } else {
                        MessageFlash::ajouter("danger", "Vous n'êtes pas autorisé à supprimer ce dashboard");
                    }
                } else {
                    MessageFlash::ajouter("danger", "Dashboard non trouvé");
                }
            } else {
                MessageFlash::ajouter("danger", "ID du dashboard non précisé");
            }
        } else {
            MessageFlash::ajouter("danger", "Accès non autorisé, vous devez vous connecter");
            static::rediriger("controller=compte&action=formulaireConnexion");
        }
        
        // Rediriger vers la liste des dashboards
        static::rediriger(parse_url($_SERVER['HTTP_REFERER'], PHP_URL_QUERY));
    }

    // Suppression d'un dashboard
    public static function MakePubOrPrivDash(): void {
        // Vérifier si un compte est connecté
        if (ConnexionCompte::estConnecte()) {
            // Vérifier si l'ID du dashboard est bien précisé
            if (isset($_GET["id_dashboard"])) {
                $dashboardRepository = new DashboardRepository();
                $dashboard = $dashboardRepository->select($_GET["id_dashboard"]);

                if ($dashboard) {
                    // Vérifier si l'utilisateur est bien le propriétaire du dashboard
                    if (ConnexionCompte::getLoginCompteConnecte() === $dashboard->get_login_compte()) {
                        // Supprimer le dashboard
                        $dashboardURL = rawurlencode($dashboard->get_id());
                        if($dashboard->get_isPublic() == 0){
                            $dashboard->set_isPublic(true);
                            (new DashboardRepository())->update($dashboard);
                            MessageFlash::ajouter("success", "Dashboard rendu public avec succès");
                            static::rediriger(parse_url($_SERVER['HTTP_REFERER'], PHP_URL_QUERY));
                           // static::rediriger("controller=dashboard&action=afficher&id_dashboard=$dashboardURL");
                        }else{
                            $dashboard->set_isPublic(false);
                            (new DashboardRepository())->update($dashboard);
                            MessageFlash::ajouter("success", "Dashboard rendu privé avec succès");
                            static::rediriger(parse_url($_SERVER['HTTP_REFERER'], PHP_URL_QUERY));
                            //static::rediriger("controller=dashboard&action=afficher&id_dashboard=$dashboardURL");
                        }
                    } else {
                        MessageFlash::ajouter("danger", "Vous n'êtes pas autorisé à supprimer ce dashboard");
                    }
                } else {
                    MessageFlash::ajouter("danger", "Dashboard non trouvé");
                }
            } else {
                MessageFlash::ajouter("danger", "ID du dashboard non précisé");
            }
        } else {
            MessageFlash::ajouter("danger", "Accès non autorisé, vous devez vous connecter");
            static::rediriger("controller=compte&action=formulaireConnexion");
        }
    }


    // changement de titre
    public static function changer_titre(): void {
        // On vérifie qu'un compte est connecté
        if(ConnexionCompte::estConnecte()) {
            // On vérifie que l'id du dashboard est bien précisé
            if(isset($_GET["id_dashboard"])) {
                $dashboard = (new DashboardRepository())->select($_GET["id_dashboard"]);
                if($dashboard) {
                    // On vérifie que le titre est bien précisé
                    if(isset($_GET["titre"])) {
                        $dashboard->set_titre($_GET["titre"]);
                        (new DashboardRepository())->update($dashboard);
                        MessageFlash::ajouter("success", "Titre changé avec succès");
                        $dashboardURL = rawurlencode($dashboard->get_id());
                        static::rediriger(parse_url($_SERVER['HTTP_REFERER'], PHP_URL_QUERY));
                    } else {
                        $dashboardURL = rawurlencode($dashboard->get_id());
                        MessageFlash::ajouter("danger", "Titre non précisé");
                        static::rediriger("controller=dashboard&action=afficher&id_dashboard=$dashboardURL");
                    }
                } else {
                    MessageFlash::ajouter("danger", "Dashboard non trouvé");
                    static::rediriger("controller=meteotheque&action=readAll");
                }
            } else {
                MessageFlash::ajouter("danger", "Dashboard non précisé");
                static::rediriger("controller=meteotheque&action=readAll");
            }
        } else {
            MessageFlash::ajouter("danger", "Accès non autorisé, vous devez vous connecter");
            static::rediriger("controller=compte&action=formulaireConnexion");
        }
    }

    // LECTURE

    public static function afficher(): void {
        // On vérifie que l'url est complète
        if(isset($_GET["id_dashboard"])) {
            $dashboard = (new DashboardRepository())->select($_GET["id_dashboard"]);
            if($dashboard) {
                static::afficheVue([
                    "pagetitle" => "Dashboard",
                    "cheminVueBody" => "dashboard/dashboard.php",
                    "dashboard" => $dashboard,
                    "liste_items" => (new ElementMeteothequeRepository)->selectAll()
                ]);
                exit();
            } else {
                MessageFlash::ajouter("danger", "id incorrect");
            }
        } else {
            MessageFlash::ajouter("danger", "Dashboard non précisé");
            static::rediriger("controller=meteotheque&action=readAll");
        }
    }

    public static function showPublicMenu(){
        
        if(isset($_GET["onlyFavorites"]) && $_GET["onlyFavorites"] == "true") {
            if(ConnexionCompte::getLoginCompteConnecte()) {
                $dashboards = (new FavoriteDashboardRepository())->getDashboardsByLogin(ConnexionCompte::getLoginCompteConnecte());
            } else {
                $dashboards = [];
            }
        } else {
            $dashboards = (new DashboardRepository())->getAllPublicDashBoard();
        }

        static::afficheVue([
            "pagetitle" => "Dashboard",
            "cheminVueBody" => "dashboard/publicMenuDashboard.php",
            "dashboards" => $dashboards,
            "searchMode" => "titre"
        ]);
        exit();
    }

    public static function showPublicMenuWithrecherche() {
        $recherche = $_POST["recherche"] ?? $_GET["recherche"] ?? null;

        $dashboards = (new DashboardRepository())->getAllPublicDashBoard();
        $dashBoardsLikes = [];
        if (ConnexionCompte::getLoginCompteConnecte()) {
            $dashBoardsLikes = (new FavoriteDashboardRepository())->getDashboardsByLogin(ConnexionCompte::getLoginCompteConnecte());
        }

        // Filtrage des dashboards normaux
        if ($recherche !== null && $recherche !== "") {
            $rechercheLower = mb_strtolower($recherche);
            $dashboards = array_filter($dashboards, function($dashboard) use ($rechercheLower) {
                return mb_strpos(mb_strtolower($dashboard->get_titre()), $rechercheLower) !== false;
            });

            // Filtrage des dashboards likés
            $dashBoardsLikes = array_filter($dashBoardsLikes, function($dashboard) use ($rechercheLower) {
                return mb_strpos(mb_strtolower($dashboard->get_titre()), $rechercheLower) !== false;
            });
        }

        static::afficheVue([
            "pagetitle" => "Dashboard",
            "cheminVueBody" => "dashboard/publicMenuDashboard.php",
            "dashboards" => $dashboards,
            "dashboardsLike" => $dashBoardsLikes,
            "searchMode" => "titre"
        ]);
        exit();
    }

       public static function LikeDashBoardsTest(): void {
            // Vérifier si un compte est connecté
            if (ConnexionCompte::estConnecte()) {
                // Vérifier si l'ID du dashboard est bien précisé
                if (isset($_GET["id_dashboard"])) {

                    $dashboardRepository = new DashboardRepository();
                    $idDashboard = $_POST["id_dashboard"] ?? $_GET["id_dashboard"] ?? null;
                    if ($idDashboard !== null) {
                        var_dump($idDashboard);
                        $dashboard = $dashboardRepository->select($idDashboard);
                    }


                    $favoriteRepo = new FavoriteDashboardRepository();
                    // Récupère tous les favoris de l'utilisateur
                    $favorites = $favoriteRepo->getFavoriteDashboardsByLogin(login_compte: ConnexionCompte::getLoginCompteConnecte());

                        $favoriteToDelete = null;
                        foreach ($favorites as $favorite) {
                            if ($favorite->get_dashboard() && $favorite->get_dashboard()->get_id() == $dashboard->get_id()) {
                                $favoriteToDelete = $favorite;
                                break;
                            }
                        }

                        if ($favoriteToDelete) {
                            // Si déjà liké, on supprime le favori
                            $favoriteRepo->delete($favoriteToDelete->get_id());
                            MessageFlash::ajouter("success", "Dashboard retiré des favoris !");
                        } else {
                            // Sinon, on ajoute le favori
                            $newFavoriteDashboard = new FavoriteDashboard($dashboard, ConnexionCompte::getLoginCompteConnecte());
                            $favoriteRepo->insert($newFavoriteDashboard);
                            MessageFlash::ajouter("success", "Dashboard ajouté aux favoris !");
                        }

                    } else {
                        MessageFlash::ajouter("danger", "Dashboard non trouvé");
                    }

            } else {
                MessageFlash::ajouter("danger", "Accès non autorisé, vous devez vous connecter");
                static::rediriger("controller=compte&action=formulaireConnexion");
            }
            // Redirection sur la page précédente
            static::rediriger(parse_url($_SERVER['HTTP_REFERER'], PHP_URL_QUERY));
        }

        public static function sortAuteur() {
            $dashboards = (new DashboardRepository())->getAllPublicDashBoard();
            $dashBoardsLikes = [];
            if (ConnexionCompte::getLoginCompteConnecte()) {
                $dashBoardsLikes = (new FavoriteDashboardRepository())->getDashboardsByLogin(ConnexionCompte::getLoginCompteConnecte());
            }

            // Tri des dashboards normaux par auteur (ordre alphabétique)
            usort($dashboards, function($a, $b) {
                return strcmp(mb_strtolower($a->get_login_compte()), mb_strtolower($b->get_login_compte()));
            });

            // Tri des dashboards likés par auteur (ordre alphabétique)
            usort($dashBoardsLikes, function($a, $b) {
                // Si ce sont des objets FavoriteDashboard, il faut accéder au dashboard associé
                $da = method_exists($a, 'get_dashboard') ? $a->get_dashboard() : $a;
                $db = method_exists($b, 'get_dashboard') ? $b->get_dashboard() : $b;
                return strcmp(mb_strtolower($da->get_login_compte()), mb_strtolower($db->get_login_compte()));
            });

            static::afficheVue([
                "pagetitle" => "Dashboard",
                "cheminVueBody" => "dashboard/publicMenuDashboard.php",
                "dashboards" => $dashboards,
                "dashboardsLike" => $dashBoardsLikes,
                "searchMode" => "titre"
            ]);
            exit();
        }

        public static function showPublicMenuWithrechercheAuthor() {
            $recherche = $_POST["recherche"] ?? $_GET["recherche"] ?? null;

            $dashboards = (new DashboardRepository())->getAllPublicDashBoard();
            $dashBoardsLikes = [];
            if (ConnexionCompte::getLoginCompteConnecte()) {
                $dashBoardsLikes = (new FavoriteDashboardRepository())->getDashboardsByLogin(ConnexionCompte::getLoginCompteConnecte());
            }

            // Filtrage des dashboards normaux par auteur
            if ($recherche !== null && $recherche !== "") {
                $rechercheLower = mb_strtolower($recherche);
                $dashboards = array_filter($dashboards, function($dashboard) use ($rechercheLower) {
                    return mb_strpos(mb_strtolower($dashboard->get_login_compte()), $rechercheLower) !== false;
                });

                // Filtrage des dashboards likés par auteur
                $dashBoardsLikes = array_filter($dashBoardsLikes, function($dashboard) use ($rechercheLower) {
                    return mb_strpos(mb_strtolower($dashboard->get_login_compte()), $rechercheLower) !== false;
                });
            }

            static::afficheVue([
                "pagetitle" => "Dashboard",
                "cheminVueBody" => "dashboard/publicMenuDashboard.php",
                "dashboards" => $dashboards,
                "dashboardsLike" => $dashBoardsLikes,
                "searchMode" => "auteur"
            ]);
            exit();
        }

        
        public static function sortTitre() {
            $dashboards = (new DashboardRepository())->getAllPublicDashBoard();
            $dashBoardsLikes = [];
            if (ConnexionCompte::getLoginCompteConnecte()) {
                $dashBoardsLikes = (new FavoriteDashboardRepository())->getDashboardsByLogin(ConnexionCompte::getLoginCompteConnecte());
            }

            // Tri des dashboards normaux par titre (ordre alphabétique)
            usort($dashboards, function($a, $b) {
                return strcmp(mb_strtolower($a->get_titre()), mb_strtolower($b->get_titre()));
            });

            // Tri des dashboards likés par titre (ordre alphabétique)
            usort($dashBoardsLikes, function($a, $b) {
                $da = method_exists($a, 'get_dashboard') ? $a->get_dashboard() : $a;
                $db = method_exists($b, 'get_dashboard') ? $b->get_dashboard() : $b;
                return strcmp(mb_strtolower($da->get_titre()), mb_strtolower($db->get_titre()));
            });

            static::afficheVue([
                "pagetitle" => "Dashboard",
                "cheminVueBody" => "dashboard/publicMenuDashboard.php",
                "dashboards" => $dashboards,
                "dashboardsLike" => $dashBoardsLikes,
                "searchMode" => "titre"
            ]);
            exit();
        }
}