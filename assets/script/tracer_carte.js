// sert à tracer la carte de choix d'une région ou d'un département PAS UN ITEM CARTE

var map = null;
var selectedLayer = null; // Stocke la région sélectionnée précédemment

function tracer_carte(geoJsonData) {
    // Vérifier si une carte existe déjà
    if (map !== null) {
        map.remove(); // Supprime l'ancienne carte proprement
    }

    map = L.map('map', {
        center: [46.603354, 1.888334],
        zoom: 6,
        zoomControl: false, // Désactive le contrôle de zoom
        dragging: false, // Empêche le déplacement de la carte
        doubleClickZoom: false, // Désactive le zoom au double-clic
        scrollWheelZoom: false, // Désactive le zoom avec la molette
        touchZoom: false, // Désactive le zoom tactile
        attributionControl: false // Supprime l'attribution Leaflet
    });

    L.geoJSON(geoJsonData, {
        style: function(feature) {
            return {
                fillColor: feature.properties.code === preselectedLayer ? 'red' : 'blue',
                weight: 2,
                opacity: 1,
                color: 'white',
                fillOpacity: 0.7
            };
        },
        onEachFeature: function(feature, layer) {
            if(feature.properties.code === preselectedLayer) {
                selectedLayer = layer;
            }

            // Ajouter un événement click pour chaque région
            layer.on('click', function(e) {
                // Stocker la zone selectionné dans le champ caché
                var regionName = feature.properties.code; // 'nom' est une propriété du GeoJSON
                
                document.getElementById('zone_spatiale').value = regionName;

                // Réinitialiser l'ancienne région sélectionnée
                if (selectedLayer) {
                    selectedLayer.setStyle({
                        fillColor: 'blue' // Couleur par défaut
                    });
                }

                //Changer la couleur de la région cliquée
                layer.setStyle({
                    fillColor: 'red' // Change la couleur à rouge
                });

                // Mettre à jour la région sélectionnée
                selectedLayer = layer;
            });

            // Ajouter un 'hover' pour mettre en évidence la région
            layer.on('mouseover', function(e) {
                layer.setStyle({
                    fillOpacity: 1, // Augmente l'opacité sur le survol
                    weight: 3
                });
            });

            // Réinitialiser le style lorsque la souris quitte la région
            layer.on('mouseout', function(e) {
                layer.setStyle({
                    fillOpacity: 0.7, // Rétablit l'opacité
                    weight: 2
                });
            });
        }
    }).addTo(map);
}

function changeCarte() {  
    var map = document.getElementById("map");
    map.style.display = "block";
    switch(document.getElementById("precision_spatiale").value) {
        case "pays":
            map.style.display = "none";
            break;
        case "region":
            tracer_carte(geoJsonDataRegion);
            break;
        case "departement":
            tracer_carte(geoJsonDataDepartement);
            break;
        case "liked_stations":
            map.style.display = "none";
            break;
    }
}