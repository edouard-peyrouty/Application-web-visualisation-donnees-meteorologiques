function TracerCourbe(courbe_id, labels, data, chartTitle = "Courbe") {
    const canvas = document.getElementById(courbe_id);
    if (!canvas) {
        console.error("Canvas non trouvé:", courbe_id);
        return;
    }

    const ctx = canvas.getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: chartTitle,
                data: data,
                borderColor: 'rgba(75, 192, 192, 1)',
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            aspectRatio: 2
        }
    });
}

function TracerBarres(courbe_id, labels, data, chartTitle = "Graphique en Barres") {
    const canvas = document.getElementById(courbe_id);
    if (!canvas) {
        console.error("Canvas non trouvé:", courbe_id);
        return;
    }

    const ctx = canvas.getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: chartTitle,
                data: data,
                backgroundColor: 'rgba(75, 192, 192, 0.6)',
                borderColor: 'rgba(75, 192, 192, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            aspectRatio: 2,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
}

function TracerHistogramme(courbe_id, labels, data, chartTitle = "Histogramme") {
    const canvas = document.getElementById(courbe_id);
    if (!canvas) {
        console.error("Canvas non trouvé:", courbe_id);
        return;
    }

    const ctx = canvas.getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: chartTitle,
                data: data,
                backgroundColor: 'rgba(153, 102, 255, 0.6)',
                borderColor: 'rgba(153, 102, 255, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            aspectRatio: 2,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
}

function TracerNuagePoints(graphique_index, labels, data) {
    const canvas = document.getElementById(graphique_index);
    if (!canvas) {
        console.error("Canvas non trouvé:", graphique_index);
        return;
    }

    const ctx = canvas.getContext('2d');

    // Transformation des données pour Chart.js
    const formattedData = labels.map((label, index) => ({
        x: index,  // L'axe X est basé sur l'index des labels
        y: data[index]
    }));

    new Chart(ctx, {
        type: 'scatter',
        data: {
            datasets: [{
                label: 'Nuage de points',
                data: formattedData,
                backgroundColor: 'rgba(255, 159, 64, 0.6)',
                borderColor: 'rgba(255, 159, 64, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            aspectRatio: 2,
            scales: {
                x: {
                    type: 'linear',
                    position: 'bottom',
                    title: {
                        display: true,
                        text: 'Points'
                    }
                },
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Valeurs'
                    }
                }
            }
        }
    });
}


function TracerDiagrammeCirculaire(courbe_id, labels, data, chartTitle = "Diagramme Circulaire") {
    const canvas = document.getElementById(courbe_id);
    if (!canvas) {
        console.error("Canvas non trouvé:", courbe_id);
        return;
    }

    // 🔥 Trier les données et labels ensemble en fonction des valeurs (data)
    const sortedData = labels.map((label, index) => ({ label, value: data[index] }))
                             .sort((a, b) => a.value - b.value); // Tri croissant

    const sortedLabels = sortedData.map(item => item.label);
    const sortedValues = sortedData.map(item => item.value);

    console.log("Labels triés:", sortedLabels);
    console.log("Données triées:", sortedValues);

    const ctx = canvas.getContext('2d');
    new Chart(ctx, {
        type: 'pie',
        data: {
            labels: sortedLabels,
            datasets: [{
                label: chartTitle,
                data: sortedValues,
                backgroundColor: [
                    'rgba(255, 99, 132, 0.6)',
                    'rgba(54, 162, 235, 0.6)',
                    'rgba(255, 206, 86, 0.6)',
                    'rgba(75, 192, 192, 0.6)',
                    'rgba(153, 102, 255, 0.6)',
                    'rgba(255, 159, 64, 0.6)'
                ],
                borderColor: [
                    'rgba(255, 99, 132, 1)',
                    'rgba(54, 162, 235, 1)',
                    'rgba(255, 206, 86, 1)',
                    'rgba(75, 192, 192, 1)',
                    'rgba(153, 102, 255, 1)',
                    'rgba(255, 159, 64, 1)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            aspectRatio: 2
        }
    });
}


function TracerCarte(map_id, precision_spaciale, data, apercu) {
    var mapElement = document.getElementById(map_id);
    if (!mapElement) {
        console.error("Élément de carte non trouvé:", map_id);
        return;
    }

    var map = L.map(map_id, {
        center: [46.603354, 1.888334],
        zoom: apercu ? 4 : 6,
        zoomControl: false,
        dragging: false,
        doubleClickZoom: false,
        scrollWheelZoom: false,
        touchZoom: false,
        attributionControl: false
    });

    fetch(`../assets/geojson/${precision_spaciale}s.geojson`)
        .then(response => response.json())
        .then(geoJsonData => {
            L.geoJSON(geoJsonData, {
                style: feature => ({
                    fillColor: 'blue',
                    weight: 2,
                    opacity: 1,
                    color: 'white',
                    fillOpacity: 0.7
                }),
                onEachFeature: (feature, layer) => {
                    layer.bindPopup(feature.properties.nom);
                    
                    if (!apercu) {
                        var code = feature.properties.code;
                        var label = Math.round(data[code] || 0); 

                        if (label) {
                            layer.bindTooltip(label + "", {
                                permanent: true,
                                direction: "center",
                                className: "temperature-label"
                            }).openTooltip();
                        }
                    }

                    layer.on('mouseover', function () {
                        layer.setStyle({ fillOpacity: 1, weight: 3 });
                    });

                    layer.on('mouseout', function () {
                        layer.setStyle({ fillOpacity: 0.7, weight: 2 });
                    });
                }
            }).addTo(map);
        })
        .catch(error => console.error("Erreur de chargement du fichier GeoJSON:", error));
}


function TracerGraphique() {
    var graphique = document.getElementById(graphique_index);
    if (!graphique) {
        console.error("Graphique non trouvé:", graphique_index);
        return;
    }

    graphique.style.display = 'block';

    if (type_item !== "carte") {
        const formattedLabels = labels.map(label => {
            const match = label.match(/\[(\d{4}-\d{2}-\d{2})T/); // Extrait la date au format YYYY-MM-DD
            return match ? match[1].split('-').reverse().join('/') : label; // Convertit en JJ/MM/AAAA
        });

        console.log("Type d'item:", type_item);
        console.log("Labels formatés:", formattedLabels);
        console.log("Données:", data);

        switch (type_item) {
            case 'courbe':
                TracerCourbe(graphique_index, formattedLabels, data);
                break;
            case 'courbe-gb':
                TracerBarres(graphique_index, formattedLabels, data);
                break;
            case 'courbe-hh':
                TracerHistogramme(graphique_index, formattedLabels, data);
                break;
            case 'courbe-np':
                TracerNuagePoints(graphique_index, formattedLabels, data);
                break;
            case 'courbe-dc':
                TracerDiagrammeCirculaire(graphique_index, formattedLabels, data);
                break;
            default:
                console.error("Type de graphique inconnu:", type_item);
        }
    } else {
        console.log("Affichage de la carte :", graphique_index, precision_spaciale, data);
        TracerCarte(graphique_index, precision_spaciale, data, graphique.classList.contains('apercu'));
    }
}



// Exécution du traçage du graphique
// TracerGraphique();

