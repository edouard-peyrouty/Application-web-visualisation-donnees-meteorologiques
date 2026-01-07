<div class="demande-user">
<h1>Liste des utilisateurs</h1>

<ul class="utilisateurs-list">
    <?php

    use App\Lib\ConnexionCompte;

    // Vérifiez si des utilisateurs ont été passés à cette vue
    if (isset($liste_Comptes) && !empty($liste_Comptes) && ConnexionCompte::estAdministrateur()) {
        // Affichage de chaque utilisateur
        foreach ($liste_Comptes as $utilisateur) {   

            $login = $utilisateur->get_login();

            //  (rajouter delete on cascade pour les items sinon erreur)

            echo "
                <div class='profile'>
                <h2>Utilisateur de login " . htmlspecialchars($login) . "</h2>

                <ul class='utilisateur-buttons'>
                    <li>
                        <div class='button-container'>
                        <a class='delete-user' href='frontController.php?controller=compte&action=delete&login=" . rawurlencode($login) . "' >                            Supprimer Utilisateur
                        </a>

                    </li>

                    <li>                    
                        <div class='button-container'>
                        <a class='update-user' href='frontController.php?controller=compte&action=update&login=" . rawurlencode($login) . "'>
                            Modifier l'utilisateur
                        </a>
                        </div>
                    </li>
                    
                </ul>
            </div>
            ";
            
        }
    } else {
        // Si aucun utilisateur n'est trouvé
        echo '<p>Aucun utilisateur trouvé.</p>';
    }
    ?>
</ul>
</div>