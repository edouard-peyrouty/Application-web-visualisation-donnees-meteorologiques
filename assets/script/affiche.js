var pop_up = document.getElementById("pop_up");
var fond_pop_up = document.getElementById("fond_pop_up");

// affiche la pop_up pour ajouter un item
function ajouter_item(index) {
    // Afficher la pop_up
    pop_up.style.visibility = "visible";
    fond_pop_up.style.visibility = "visible";
    // Mettre à jour l'attribut 'pos' des liens d'ajout
    document.querySelectorAll(".lien_ajout").forEach(lien => {
        // let url = new URL(lien.href); // Convertir en objet URL
        // url.searchParams.set("pos", index); // Modifier la valeur du paramètre 'pos'
        // lien.href = url.toString(); // Mettre à jour le href

        
        let currentOnclick = lien.getAttribute('onclick');
        let updated = currentOnclick.replace(/pos=\d+/, 'pos=' + index);
        lien.setAttribute('onclick', updated);
        console.log(lien.getAttribute('onclick'));
    });
    // désafficher les items
    document.querySelectorAll(".item").forEach(item => {
        item.style.visibility = "none";
        item.style.display = "none";
    });
    

}

// fermes la pop_up
function fermer() {
    // Cacher la pop_up
    pop_up.style.visibility = "hidden";
    fond_pop_up.style.visibility = "hidden";
    // afficher les items
    document.querySelectorAll(".item").forEach(item => {
        item.style.visibility = "visible";
        item.style.display = "block";
    });
}

function changer_titre_dashboard(event, id_dashboard) {
    if (event.key === "Enter") { // Vérifie si la touche appuyée est "Entrée"
        console.log("titre"+id_dashboard);
        var valeur = document.getElementById("titre" + id_dashboard).value; // Récupère la valeur de l'input
        if (valeur) { // Vérifie que l'input n'est pas vide
            window.location.href = "frontController.php?controller=dashboard&action=changer_titre&id_dashboard=" + id_dashboard + "&titre=" + encodeURIComponent(valeur);
            document.getElementById("test").innerHTML = valeur;
        }
    } 
}

// un clic en dehors de la pop-up (fond pop up) ferme la pop up
$pop_up = document.getElementById("pop_up");
if($pop_up) {
    document.getElementById("fond_pop_up").addEventListener("click", function(event) {
        if (event.target === this) { // Vérifie que l'utilisateur clique sur le fond, pas sur la pop-up
            fermer();
        }
    });
}   