function changer_titre(event, id_item) {
    if (event.key === "Enter") { // Vérifie si la touche appuyée est "Entrée"
        var valeur = document.getElementById("titre" + id_item).value; // Récupère la valeur de l'input
        if (valeur) { // Vérifie que l'input n'est pas vide
            window.location.href = "frontController.php?controller=meteotheque&action=changer_titre&id_item=" + id_item + "&titre=" + encodeURIComponent(valeur);
        }
    } 
}