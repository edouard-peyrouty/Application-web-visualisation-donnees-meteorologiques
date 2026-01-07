<body class="PageConnexion">
<h1 class="inscription-title">Demande de compte</h1>
<div class="login-container">
<form method="post" action="frontController.php?controller=compte&action=asked">
    <fieldset>
        <div class="form-group">
            <label class="log-item" for="login_id">Identifiant&#42; :</label> 
            <input class="log-field" type="text" placeholder="Identifiant" name="login" id="login_id" value="<?= $login ?>" required/>
        </div>
    
        <div class="form-group">
            <label class="pass-item" for="mdp_id">Mot de passe&#42; :</label>
                <input class="pass-field" type="password" value="" placeholder="Mot de passe" name="mdp" id="mdp_id" required>
                <button class='affiche_mdp' type="button" id="bouton_afficher_mdp" onclick="afficher_mdp('mdp_id')" tabindex="-1">Afficher</button>
        </div>

        <div class="form-group">
            <label class="pass-item" for="mdp2_id">Confirmation du mot de passe&#42; :</label>
            <input class="pass-field" type="password" value="" placeholder="Confirmer le mot de passe" name="mdp2" id="mdp2_id" required>
            <button class='affiche_mdp' type="button" id="bouton_afficher_mdp" onclick="afficher_mdp('mdp2_id')" tabindex="-1">Afficher</button>
        </div>
        
        <div class="form-group">
            <input class="inscription-field" type="submit" value="Envoyer" />
        </div>

    </fieldset>
    <p class="connexion-fait"> Vous avez déjà un compte? 
        <a href="frontController.php?controller=compte&action=formulaireConnexion">Se connecter</a>
    </p>
</form>

<script src="..\assets\script\formulaireConnexion.js"></script>
</body>