// trace une carte dans un div d'id map_id
function tracer_carte(map_id, geoJsonData, data, apercu, valeur_min, valeur_max) {
    
    // gradient de couleur pour la carte
    var colorScale = chroma.scale([
        '#0000FF', // Bleu
        '#00FFFF', // Cyan 
        '#00FF00', // Vert clair
        '#FFFF00', // Jaune
        '#FFA500', // Orange
        '#FF0000'  // Rouge
    ]).domain([valeur_min, valeur_max]).mode('lab'); 

    map = L.map(map_id, {
        center: [46.603354, 1.888334],
        zoom: apercu ? 4.3 : 5.7,
        zoomSnap: 0.1, // ← Autorise les zooms non-entiers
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
                fillColor: colorScale(data[feature.properties.code]).hex(),
                weight: 2,
                opacity: 1,
                color: 'white',
                fillOpacity: 1
            };
        },
        onEachFeature: function(feature, layer) {

            if (!apercu) {
                var code = feature.properties.code;
                // arrondir a 2 chiffres après la virgule
                var label = Math.round(data[code] * 100) / 100;

                if (!Number.isNaN(label)) {
                    layer.bindTooltip(label + "", {
                        permanent: true,
                        direction: "center",
                        className: "temperature-label"
                    }).openTooltip();
                } 
            
                // Ajouter un 'hover' pour mettre en évidence la région
                layer.on('mouseover', function(e) {
                    layer.setStyle({
                        fillOpacity: 0.7, // Augmente l'opacité sur le survol
                        weight: 3
                    });

                    // nom de la région qui apparait au survol
                    var popup = L.tooltip({
                        permanent: false,
                    })
                    .setContent(layer.feature.properties.nom)
                    .setLatLng(e.latlng)
                    .addTo(map);
                
                    // Stocke ce tooltip dans la couche pour pouvoir l'enlever après
                    layer._hoverTooltip = popup;
                });

                // Réinitialiser le style lorsque la souris quitte la région
                layer.on('mouseout', function(e) {
                    layer.setStyle({
                        fillOpacity: 1, // Rétablit l'opacité
                        weight: 2
                    });

                    if (layer._hoverTooltip) {
                        map.removeLayer(layer._hoverTooltip);
                        layer._hoverTooltip = null;
                    }
                });
            }
        }
    }).addTo(map);
}

// trace un graphique dans un canvas d'id graphique_index
function tracer_graphique(type_item, graphique_index, labels, data) {
    const canvas = document.getElementById(graphique_index);
    if (!canvas) {
        console.error("Canvas non trouvé:", graphique_index);
        return;
    }
    
    const formattedLabels = labels.map(label => {
        const match = label.match(/\[(\d{4}-\d{2}-\d{2})T/); // Extrait la date au format YYYY-MM-DD
        return match ? match[1].split('-').reverse().join('/') : label; // Convertit en JJ/MM/AAAA
    });

    const ctx = canvas.getContext('2d');
    new Chart(ctx, {
        type: type_item,
        data: {
            labels: formattedLabels,
            datasets: [{
                data: data,
                borderColor: 'rgba(75, 192, 192, 1)',
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            aspectRatio: 2,
            plugins: {
                legend: {
                    display: false // Masquer la légende
                }
            }
        }
    });

    // switch (type_item) {
    //     case 'courbe':
    //         TracerCourbe(graphique_index, formattedLabels, data);
    //         break;
    //     // case 'courbe-gb':
    //     //     TracerBarres(graphique_index, formattedLabels, data);
    //     //     break;
    //     // case 'courbe-hh':
    //     //     TracerHistogramme(graphique_index, formattedLabels, data);
    //     //     break;
    //     // case 'courbe-np':
    //     //     TracerNuagePoints(graphique_index, formattedLabels, data);
    //     //     break;
    //     // case 'courbe-dc':
    //     //     TracerDiagrammeCirculaire(graphique_index, formattedLabels, data);
    //     //     break;
    //     default:
    //         console.error("Type de graphique inconnu:", type_item);
    // }
}

// Gérer la disparition des messages flash après 4 secondes
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.alert').forEach(alert => {
      // Attendre 4 secondes
      setTimeout(() => {
        alert.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
        alert.style.opacity = '0';
        alert.style.transform = 'translateY(-10px)';

        // Supprimer du DOM après l'animation
        setTimeout(() => {
          alert.remove();
        }, 500);
      }, 2000);
    });
  });

// Gérer la restauration de la position de défilement lors du rechargement de la page
if ('scrollRestoration' in history) {
    history.scrollRestoration = 'manual';

    const currentUrl = window.location.href;

    // Avant de quitter la page, on sauvegarde l'URL et la position
    window.addEventListener('beforeunload', () => {
    sessionStorage.setItem('savedScrollTop', window.scrollY);
    sessionStorage.setItem('savedUrl', currentUrl);
    });

    // Au chargement, on vérifie si on est toujours sur la même URL
    window.addEventListener('load', () => {
    const savedUrl = sessionStorage.getItem('savedUrl');
    const savedScrollTop = sessionStorage.getItem('savedScrollTop');

    if (savedUrl === currentUrl && savedScrollTop !== null) {
        window.scrollTo(0, parseInt(savedScrollTop));
        sessionStorage.removeItem('savedScrollTop');
        sessionStorage.removeItem('savedUrl');
    }
    });
}