<div class="meteotheque-container">

    <!-- <div class="meteotheque-courbe"> -->
        <section class="container">
            <h2>Mes courbes</h2>
                <a href="frontController.php?controller=meteotheque&action=formulaireCreate&type=courbe" class="btn-create">
                    Créer <?= $liste_items ? "une" : "ma première" ?> courbe
                </a>

                <div class="my-list">
                    <?php
                    use App\Model\DynamicRequests\Request;
                            use App\Model\StaticRepository\FavoriteDashboardRepository;

                    $i = 0; // Initialisation de $i

                    foreach ($liste_items as $item) {
                        $id_itemURL = rawurlencode($item->get_id());
                        $description_item = $item->affiche();
                    
                        // Déterminer si un aperçu du graphique doit être affiché
                        // $types_graphiques = ["courbe", "courbe-gb", "courbe-np", "courbe-dc"];
                        $type_item = $item->getTypeItem();
                        if ($type_item != "carte") {
                            $graphiqueIndex = "item_$i"; 
                            $donnees = Request::get_evolution($item);
                            echo '
                                <div onclick="window.location.href=\'frontController.php?controller=meteotheque&action=read&id_item=' . $id_itemURL . '\'" class="item-container item">
                                    <input id="titre'.$id_itemURL.'" type="text" value="'.$item->get_titre().'" onkeydown="changer_titre(event, '.$item->get_id().')" onfocus="this.select()" onclick="event.stopPropagation()" />
                                    <canvas id="' . $graphiqueIndex . '" class="apercu item"></canvas>
                                    <a href="frontController.php?controller=meteotheque&action=delete&id_item='.$id_itemURL.'" class="btn-supprimer">
                                        Supprimer
                                    </a>
                        
                                    <script>
                                        var type_item = "' . $type_item . '";
                                        var graphique_index = "' . $graphiqueIndex . '";
                                        var labels = ' . json_encode($donnees["labels"]) . ';
                                        var data = ' . json_encode($donnees["data"]) . ';
                                        tracer_graphique(type_item, graphique_index, labels, data);
                                    </script>
                                </div>
                            ';
                            $i++;
                        }            
                    }                
                    ?>
                </div>
        </section>
    <!-- </div> -->

    <!-- <div class="meteotheque-map"> -->
        <section class="container">
            <h2> Mes cartes</h2>
                <a href="frontController.php?controller=meteotheque&action=formulaireCreate&type=carte" class="btn-create">
                    Créer <?=  $liste_items ? "une" : "ma première" ?> carte
                </a>

                <div class="my-list">
                <?php
                    foreach ($liste_items as $item) {
                        if ($item->getTypeItem() == "carte") {
                            $graphiqueIndex = "item_$i"; 
                            $donnees = Request::get_repartition($item);
                            echo '
                                <li>
                                <div onclick="window.location.href=\'frontController.php?controller=meteotheque&action=read&id_item=' . $item->get_id() . '\'" class="item-container item">
                                    <input id="titre'.$item->get_id().'" type="text" value="'.$item->get_titre().'" onkeydown="changer_titre(event, '.$item->get_id().')" onfocus="this.select()" onclick="event.stopPropagation()"/>
                                    <div id="' . $graphiqueIndex . '" class="apercu item"></div>
                                    <a href="frontController.php?controller=meteotheque&action=delete&id_item='.$item->get_id().'" class="btn-supprimer">
                                        Supprimer
                                    </a>
                                </div>
                                <script>
                                    var graphique_index = "' . $graphiqueIndex . '";
                                    var precision_spatiale = "' . $item->getPrecisionSpatiale() . '";
                                    var geoJsonData = '. file_get_contents("../assets/geojson/{$item->getPrecisionSpatiale()}s.geojson") .';
                                    var data = ' . json_encode($donnees) . ';
                                    var valeur_min = ' . $item->getValeurMin() . ';
                                    var valeur_max = ' . $item->getValeurMax() . ';
                                    tracer_carte(graphique_index, geoJsonData, data, true, valeur_min, valeur_max);
                                </script>
                                </li>
                            ';
                            $i++;
                        }
                    }
                    ?>
                </div>
        </section>
    <!-- </div> -->

    <!-- <div class="meteotheque-dash"> -->
        <section class="container">
            <h2>Mes dashboards</h2>
                <a href="frontController.php?controller=dashboard&action=create" class="btn-create">
                    Créer <?= $liste_dashboards ? "un" : "mon premier" ?> dashboard
                </a>

                <div class="my-list">
                    <?php
                        foreach ($liste_dashboards as $dashboard) {
                            ?>
                                <div onclick="window.location.href='frontController.php?controller=dashboard&action=afficher&id_dashboard=<?= $dashboard->get_id()?>'" class="item-container">
                                    <input id="titre<?=$dashboard->get_id()?>" type="text" value="<?=$dashboard->get_titre()?>" onkeydown="changer_titre_dashboard(event, <?=$dashboard->get_id()?>)" onfocus="this.select()" onclick="event.stopPropagation()"/>
                                    <div>
                                        <a href="frontController.php?controller=dashboard&action=MakePubOrPrivDash&id_dashboard=<?= $dashboard->get_id() ?>" class="btn-supprimer btn-post" onclick="event.stopPropagation()">
                                            <img src="../assets/img/<?= $dashboard->get_isPublic() ? "voir.png" : "oeil_barre.png" ?>" alt="Voir" class="dashboard-icon">
                                        </a>
                                        <a href="frontController.php?controller=dashboard&action=LikeDashBoardsTest&id_dashboard=<?= $dashboard->get_id()?>" class="btn-supprimer btn-post" onclick="event.stopPropagation()">
                                            <img src="../assets/img/<?= ((new FavoriteDashboardRepository)->getFavoriteDashboardsByDashboardId($dashboard->get_id())) ? "etoileFull.png" : "etoile.png" ?>" alt="Favori" class="dashboard-icon">
                                        </a>
                                        <a href="frontController.php?controller=dashboard&action=supprimer&id_dashboard=<?=$dashboard->get_id()?>" class="btn-supprimer" onclick="event.stopPropagation()">
                                            Supprimer
                                        </a>

                                    </div>
                                </div>
                            <?php
                        }
                    ?>
                </div>
        </section>
    <!-- </div> -->

    <!-- <div> -->
        <section class="container">
                <h2>Mes Stations</h2>
                <!-- <?php
                    foreach($liste_stations_utilisateur as $station) {
                        $station_id = $station->getIdStation();
                        echo "<a href='frontController.php?controller=station&action=infoStation&id=$station_id&date=NULL'>$station_id</a><br>";
                    }
                    var_dump($liste_stations_utilisateur);
                ?> -->
                <div id="map_station" class="map">
                    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
                    <script>
                        // Initialiser la carte
                        const map_station = L.map('map_station').setView([46.6031, 1.8883], 6);

                        // Ajouter une couche de tuiles OpenStreetMap
                        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
                        }).addTo(map_station);

                        // Récupérer les données JSON des stations depuis PHP
                        const stations = [
                            <?php
                                foreach($liste_stations_utilisateur as $station) {
                                    $station_id = $station->getIdStation();
                                    $titre_station = $station->getNom();
                                    $longitude = $station->getLongitute();
                                    $latitude = $station->getLatitude();
                                    echo "{";
                                    echo "id: $station_id, ";
                                    echo "name: \"$titre_station\", ";
                                    echo "lat: $latitude, ";
                                    echo "lon: $longitude";
                                    echo "},";
                                }
                            ?>
                        ];

                        // Ajouter des marqueurs pour chaque station
                        let markers = {};
                        stations.forEach(station => {
                            let marker = L.marker([station.lat, station.lon]).addTo(map_station);

                            let popupContent = `
                                <strong>${station.name}</strong>
                                <br/>
                                <a href='frontController.php?controller=station&action=infoStation&id=${station.id}&date=NULL' >Voir la page de la station</a>
                                <br/>
                                <a href='frontController.php?controller=station&action=enleverStationUtilisateur&id=${station.id}' >Enlever la station</a>
                            `;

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

                    </script>
                </div>
        </section>    
    <!-- </div> -->
</div>

<!-- scripts externes -->
<script src="../assets/script/meteotheque.js"></script>
<script src="../assets/script/affiche.js"></script>