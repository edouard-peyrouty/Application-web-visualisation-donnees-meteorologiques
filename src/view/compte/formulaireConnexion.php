<body class="PageConnexion">
<h1 class="connexion-title">Connexion</h1>
<div class="login-container">
    <form method="POST" action="frontController.php?controller=compte&action=connecter">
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
                <input class="connexion-field" type="submit" value="Se Connecter" />
            </div>
        </fieldset>
        <p class="inscription"> Vous n'avez pas encore de compte ?
            <a href='frontController.php?controller=compte&action=formulaireDemande'>S'inscrire</a>
    </p>
    </form>
</div>

<script src="..\assets\script\formulaireConnexion.js"></script>
</body>