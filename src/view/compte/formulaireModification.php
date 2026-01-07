<div class="monCompte">
    <h1>Modifier vos informations</h1>
    <div class="login-container">
    <form method="get" action=<?php __DIR__."/../web/frontController.php?action=updated&controller=utilisateur" ?>>

        <fieldset>
            <input type='hidden' name='controller' value='compte'>
            <input type='hidden' name='action' value='updated'>

            <div class="form-group">
                <label class="log-item" for="login_id">Identifiant :</label> 
                <input class="log-field" type="text" value=<?= htmlspecialchars($compte->get_login()) ?> name="login" id="login_id" readonly/>
            </div>

            <div class="form-group">
                <label class="pass-item" for="ancien_mdp_id">Ancien mot de passe&#42; :</label>
                <input class="pass-field" type="password" placeholder="Ancien mot de passe" value="" placeholder="" name="mdp" id="mdp" required>
            </div>

            <div class="form-group">
                <label class="pass-item" for="mdp_id">Nouveau mot de passe&#42; :</label>
                <input class="pass-field" type="password" value="" placeholder="Nouveau mot de passe" name="new_mdp" id="new_mdp" required>
            </div>

            <div class="form-group">
                <label class="pass-item" for="mdp2_id">Vérification du nouveau mot de passe&#42; :</label>
                <input class="pass-field" type="password" value="" placeholder="Vérification du nouveau mot de passe" name="new_mdp2" id="new_mdp2" required>
            </div>

            <div class="form-group">
                <input class="connexion-field" type="submit" value="Envoyer" />
            </div>
        </fieldset>
    </form>
    </div>
</div>