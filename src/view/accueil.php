<?php

use App\Model\StaticRepository\UtilisateurStationRepository;
use App\Lib\ConnexionCompte;

?>


    <section class="page-accueil">
        <div class="content-page">
            <h1>STATION</h1>
        </div>
    </section>

    <!-- <div class="main-container"> -->

        <section class="map-container">
            <!-- A voir si on garde ou non JAMIE -->
            <div class="search">
                <label>Rechercher une station :</label>
                <input type="search" id="site-search" name="search" placeholder="Recherche station"/>
                <button class="search-button" type="button"><img src="../assets/img/search.png" alt="Rechercher"></button>
            </div>

            <!-- Nouveau menu déroulant -->
            <div class="search1">
                <label for="station-dropdown">Ou choisir une station :</label>
                <select id="station-dropdown">
                    <option value="">Sélectionner une station</option>

                    <?php
                        // Trier la liste des stations par ordre alphabétique


                        usort($liste_stations, function($a, $b) {
                            return strcmp($a->getNom(), $b->getNom());
                        });

                        foreach ($liste_stations as $station) {
                            $station_id = $station->getIdStation();
                            $titre_station = $station->getNom();
                            $departement = $station->getDepartement();
                            if($departement > 100 || $departement == 0){
                                echo "<option value='$station_id'>$titre_station | STATION D'OUTRE MER</option>";
                            }else{
                                echo "<option value='$station_id'>$titre_station</option>";
                            }
                        }
                    ?>
                </select>
            </div>

            <div id="map" class="map">
                <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
                <script>
                    // Initialiser la carte
                    const map = L.map('map').setView([46.6031, 1.8883], 6);

                    // Ajouter une couche de tuiles OpenStreetMap
                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
                    }).addTo(map);

                    // Récupérer les données JSON des stations depuis PHP
                    const stations = [
                        <?php
                            foreach($liste_stations as $station) {
                                $station_id = $station->getIdStation();
                                $titre_station = $station->getNom();
                                $longitude = $station->getLongitute();
                                $latitude = $station->getLatitude();
                                echo "{";
                                echo "id: $station_id, ";
                                echo "name: \"$titre_station\", ";
                                echo "lat: $latitude, ";
                                echo "lon: $longitude";
                                if(ConnexionCompte::estConnecte()) {
                                    $liste_stations = (new UtilisateurStationRepository())->selectbyinfo("IdStation", $station_id);
                                    $selected = false;
                                    foreach($liste_stations as $selectedStation) {
                                        if($selectedStation->getLoginUtilisateur() == ConnexionCompte::getLoginCompteConnecte()) {
                                            $selected = true;
                                            break;
                                        }
                                    }
                                    echo ", selected: " . ($selected ? 'true' : 'false');
                                }
                                echo "},";
                            }
                        ?>
                    ];

                    // Ajouter des marqueurs pour chaque station
                    let markers = {};
                    stations.forEach(station => {
                        let marker = L.marker([station.lat, station.lon]).addTo(map);

                        let popupContent = `
                            <strong>${station.name}</strong>
                            <br/>
                            <a href='frontController.php?controller=station&action=infoStation&id=${station.id}&date=NULL' >Voir la page de la station</a>
                            <br/>
                        `;

                        if(<?= ConnexionCompte::estConnecte() ? 'true' : "false" ?>) {
                            if(!station.selected) {
                                popupContent += `<a href='frontController.php?controller=station&action=ajouterStationUtilisateur&id=${station.id}' >Ajouter la station</a>`;
                            } else {
                                popupContent += `<a href='frontController.php?controller=station&action=enleverStationUtilisateur&id=${station.id}' >Enlever la station</a>`;
                            }
                        }

                        marker.bindPopup(popupContent);
                        
                        // Afficher la popup au survol
                        marker.on('mouseover', function () {
                            this.openPopup();
                        });

                        marker.on("mouseout", function (e) {
                            const popupEl = document.querySelector('.leaflet-popup');
                            if (!popupEl) return;

                            // Fermer seulement si la souris n'est pas entrée dans la popup
                            popupEl.addEventListener('mouseleave', () => {
                                marker.closePopup();
                            });
                        });
                        
                        // Stocker les marqueurs pour référence
                        markers[station.id] = marker;
                    });

                    // Événement pour la recherche
                    document.querySelector('.search-button').addEventListener('click', function () {
                        let searchValue = document.querySelector('#site-search').value.trim().toLowerCase();
                        let foundStation = stations.find(station => station.name.toLowerCase().includes(searchValue));

                        if (foundStation) {
                            window.location.href = `frontController.php?controller=station&action=infoStation&id=${foundStation.id}&date=NULL`;
                        } else {
                            alert("Aucune station trouvée avec ce nom.");
                        }
                    });

                    // Événement pour le menu déroulant
                    document.querySelector('#station-dropdown').addEventListener('change', function () {
                        let selectedId = this.value;
                        let selectedStation = stations.find(station => station.id == selectedId);

                        if (selectedStation) {
                            map.setView([selectedStation.lat, selectedStation.lon], 10);
                            markers[selectedId].openPopup();
                        }
                    });

                </script>
            </div>

        </section>
        
<!-- <section class="content-container">
    <?php 

    if (ConnexionCompte::estConnecte()) {
        echo "
            <div class='content-page2'>
                <h2>Bienvenue, " . htmlspecialchars($login) . " !</h2>
                <p>Retrouvez ici vos stations préférées et vos prévisions personnalisées.</p>
                <div class='button-container'>
                    <a href='frontController.php?controller=compte&action=monCompte' class='profile-button'>Accéder à mon compte</a>
                    <a href='frontController.php?controller=meteotheque&action=readAll' class='dash-button'>Météothèque</a>
                </div>
            </div>";
    } else {
        echo "
        <div class='content-page2'>
            <h2>Première fois sur notre site ?</h2>
            <p>Explorez les stations météorologiques et découvrez les données météorologiques en temps réel dès maintenant en vous inscrivant ou en vous connectant !</p>
            <div class='button-container'>
                <a href='frontController.php?controller=compte&action=formulaireDemande' class='inscription-button'>S'inscrire</a>
                <a href='frontController.php?controller=compte&action=formulaireConnexion' class='connexion-button'>Se connecter</a>
            </div>
        </div>";
    }

    echo "
    <div class='content-page2'>
        <h2>Les stations météorologiques</h2>
        <p>Explorez les stations météorologiques et découvrez les données météorologiques en temps réel.</p>
    </div>";
    ?>
</section> -->

<!-- </div> -->