<div class="monCompte">
    <h1>Mon compte</h1>
    <div class="info-profile">
    <p>Login : <?= htmlspecialchars($login)?></p>
        <div class='button-container'>
            <a class="modify-profile" href="frontController.php?controller=compte&action=update&login=<?= rawurlencode($login)?>">
                Modifier compte
            </a>
            
            <!-- rajouter le delete on cascade pour supp item aussi sinon erreur -->
            <?php
            use App\Lib\ConnexionCompte;

            // Vérifie si l'utilisateur n'est PAS un administrateur avant d'afficher le bouton de suppression
            if (!ConnexionCompte::estAdministrateur()) {
                echo "<a class='delete-profile' href='frontController.php?controller=compte&action=delete&login=" . rawurlencode($login) . "'>
                        Supprimer le compte
                      </a>";
            }
            
            ?>
        </div>    
    </div>
</div>