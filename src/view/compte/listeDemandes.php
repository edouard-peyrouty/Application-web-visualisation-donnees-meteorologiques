<div class="demande-user">
<h1>Demandes de compte en attente</h1>
    <?php

        use App\Lib\PhotoProfil;

        foreach($liste_demandes as $demande) {
            $login = $demande->get_login();
            $loginHTML = htmlspecialchars($login);
            $loginURL = rawurlencode($login);
            $photo = PhotoProfil::generer($login, $demande->get_couleur());
            echo "
                <div class='profile'>
                    <img src='$photo' alt='icone user'/>
                    <p>Login : $loginHTML</p>
                    <div class='button-container'>
                        <a class='button-accept' href='frontController.php?controller=compte&action=accepted&login=$loginURL'>Accepter</a>
                        <a class='button-refuse' href='frontController.php?controller=compte&action=rejected&login=$loginURL'>Refuser</a>
                    </div>
                </div>
            ";
        }  
    ?>
</div>
