// Gestion de l'affichage dynamique
const dateGroups = document.querySelectorAll('.date-group');

function updateDateInputs() {
    // On commence par afficher que l'année
    dateGroups.forEach(group => group.style.display = 'none');
    document.getElementById("year").style.display = "block";
    // Afficher le groupe correspondant à la précision sélectionnée
    switch (document.getElementById('precision_temporelle').value) {
        case "season":
            document.getElementById("season").style.display = "block"; 
            break;
        case "Month":
            document.getElementById("Month").style.display = "block";
            break;
        case "day":
            document.getElementById("year").style.display = "none";
            document.getElementById("day").style.display = "block";
            break;
    }
}


function updateEtat() {
    const switchInput = document.getElementById('monSwitch');
    const switchStatus = document.getElementById('etat_type_affichage');
    const typeItem = document.getElementById('type_item');
    if(switchInput.checked) {
        switchStatus.innerHTML = "histogramme";
        typeItem.value = "bar";
    } else {
        switchStatus.innerHTML = "courbe";
        typeItem.value = "line";
    }
}

// Initialisation
document.getElementById('precision_temporelle').addEventListener('change', updateDateInputs);
updateDateInputs(); // Appeler une première fois pour l'état initial