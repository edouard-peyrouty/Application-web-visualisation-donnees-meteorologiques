function afficher_mdp(mdp_id) {
    // on récupère le champs mot de passe et le bouton afficher
    const passwordInput = document.getElementById(mdp_id);
    const toggleButton = document.getElementById('bouton_afficher_mdp');

    // on change leur état
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        toggleButton.textContent = 'Masquer';
    } else {
        passwordInput.type = 'password';
        toggleButton.textContent = 'Afficher';
    }
}

function flipCard(card) {
    card.classList.toggle("flipped");
}
