<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title><?php echo $pagetitle; ?></title>
        <link rel="stylesheet" href="../assets/css/style.css">
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <!-- Pour leaflet -->
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" />
        <script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/chroma-js@2.4.2/chroma.min.js"></script>
        <script src="../assets/script/tracerItem.js"></script>
    </head>
    
    <body>
        <header>
            <nav>
                <div class="menu">
                    <ul>
                        <?php
                            use App\Lib\ConnexionCompte;
                            use App\Lib\PhotoProfil;
                            use App\Model\StaticRepository\CompteRepository;

                            $controller = $_GET['controller'] ?? '';
                            $action = $_GET['action'] ?? '';

                            function isActive($ctrl, $act = null) {
                                global $controller, $action;
                                return ($controller === $ctrl && ($act === null || $action === $act)) ? 'active' : '';
                            }

                            if (ConnexionCompte::estConnecte()) {
                                $login = ConnexionCompte::getLoginCompteConnecte();
                                $couleur = (new CompteRepository)->select($login)->get_couleur();
                                $photo = PhotoProfil::generer($login, $couleur);

                                echo "
                                    <li>
                                        <a class='" . ($controller === '' ? 'active' : '') . "' href='frontController.php'>
                                            <img src='../assets/img/map.png' alt='Station'/>
                                            <span>Stations</span>
                                        </a>
                                    </li>

                                    <li>
                                        <a class='" . isActive('dashboard', 'showPublicMenu') . "' href='frontController.php?controller=dashboard&action=showPublicMenu'>
                                            <img src='../assets/img/listMenu.png' alt='dashboards'/>
                                            <span>Dashboards</span>
                                        </a>
                                    </li>



                                    <li>
                                        <a class='" . isActive('meteotheque', 'readAll') . "' href='frontController.php?controller=meteotheque&action=readAll'>
                                            <img src='../assets/img/dashboard.png' alt='Meteotheque'/>
                                            <span>Météotheque</span>
                                        </a>
                                    </li>

                                    <li>
                                        <a class='" . isActive('messagerie', 'messagerie') . "' href='frontController.php?controller=messagerie&action=messagerie'>
                                            <img src='../assets/img/messagerie.png' alt='Messagerie'/>
                                            <span>Messagerie</span>
                                        </a>
                                    </li>
                                ";

                                if (ConnexionCompte::estAdministrateur()) {
                                    echo "
                                        <li>
                                            <a class='" . isActive('compte', 'administrationComptes') . "' href='frontController.php?controller=compte&action=administrationComptes'>
                                                "; if((new CompteRepository)->get_liste_demandes()) { echo "
                                                <span class='notif'></span>
                                                "; } echo "
                                                <img src='../assets/img/userWait.png' alt='Attente'/>
                                                <span>Comptes</span>
                                            </a>
                                        </li>
                                    ";
                                }

                                echo "
                                    <li>
                                        <a class='" . isActive('compte', 'monCompte') . "' href='frontController.php?controller=compte&action=monCompte'>
                                            <img class='user' src='$photo' alt='User'/>
                                            <span>$login</span>
                                        </a>
                                    </li>

                                    <li class='deco'>
                                        <a href='frontController.php?controller=compte&action=deconnecter'>
                                            <img class='decoimg' src='../assets/img/deconnexion.png' alt='icone déconnexion'/>
                                            <span>Déconnexion</span>
                                        </a>
                                    </li>
                                ";
                            } else {
                                echo "
                                    <li>
                                        <a class='" . ($controller === '' ? 'active' : '') . "' href='frontController.php'>
                                            <img src='../assets/img/map.png' alt='Station'/>
                                            <span>Stations</span>
                                        </a>
                                    </li>

                                    <li>
                                        <a class='" . isActive('dashboard', 'showPublicMenu') . "' href='frontController.php?controller=dashboard&action=showPublicMenu'>
                                            <img src='../assets/img/listMenu.png' alt='dashboards'/>
                                            <span>Dashboards</span>
                                        </a>
                                    </li>

                                    <li>
                                        <a class='" . isActive('compte', 'formulaireConnexion') . "' href='frontController.php?controller=compte&action=formulaireConnexion'>
                                            <img src='../assets/img/user.png' alt='icone user'/>
                                            <span>Connexion</span>
                                        </a>
                                    </li>
                                ";
                            }
                        ?>
                    </ul>
                </div>
            </nav>
            <?php
                if($messagesFlash) {
                    echo '<div class="flash-container">';
                    foreach($messagesFlash as $type => $liste_messages) {
                        foreach($liste_messages as $message) {
                            echo "
                                <div class='alert alert-$type'>
                                        $message
                                </div>
                            ";
                        }
                    }
                    echo '</div>';
                }
            ?>
        </header>
        
        <main>
            <?php
                require __DIR__ . "/{$cheminVueBody}";
            ?>
        </main>
        
        <footer>
            <p>
                Copyright © 2024-2025
            </p>
        </footer>
    </body>
</html>