<section class="container">
    <?php 
        use App\Lib\PhotoProfil;

        if($liste_demandes === null || count($liste_demandes) === 0) {
            echo "<h1>Aucune demande de compte en attente</h1>";
        } else {
            echo "<h1>Demandes de compte en attente</h1>";
            foreach($liste_demandes as $demande) {
                $login = $demande->get_login();
                $loginHTML = htmlspecialchars($login);
                $loginURL = rawurlencode($login);
                $photo = PhotoProfil::generer($login, $demande->get_couleur());
                echo "
                    <div class='demande-user'>
                        <img src='$photo' alt='icone user' class='profil'/>
                        <span>$loginHTML</span>
                        <div class='button-container'>
                            <a class='btn-create' href='frontController.php?controller=compte&action=accepted&login=$loginURL'>
                                Accepter
                            </a>
                            <a class='btn-supprimer' href='frontController.php?controller=compte&action=rejected&login=$loginURL'>
                                Refuser
                            </a>
                        </div>
                    </div>
                ";
            }
        }
    ?>
</section>

<section class="container">
    <h1>Liste des utilisateurs</h1>
    <a class='btn-create' href='frontController.php?controller=compte&action=createUser'>
        Créer un utilisateur
    </a>
    <div style="margin-top: 30px";>
    <?php
        foreach ($liste_Comptes as $utilisateur) {
            $login = $utilisateur->get_login();
            $loginHTML = htmlspecialchars($login);
            $loginURL = rawurlencode($login);
            $photo = PhotoProfil::generer($login, $utilisateur->get_couleur());
            echo "
                <div class='demande-user'>
                    <img src='$photo' alt='icone user' class='profil'/>
                    <span>$loginHTML</span>
                    <div class='button-container'>
                        <a href='frontController.php?controller=compte&action=update&login=".$loginURL."' class='btn-modifier'>
                            Modifier
                        </a>
                        <a href='frontController.php?controller=compte&action=delete&login=".$loginURL."' class='btn-supprimer'>
                            Supprimer
                        </a>
                    </div>
                </div>
            ";
        }
    ?>
    </div>
</section>