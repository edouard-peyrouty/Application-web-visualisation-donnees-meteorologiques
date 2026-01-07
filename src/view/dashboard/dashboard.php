<?php
    use App\Lib\ConnexionCompte;
    use App\Model\DynamicRequests\Request;
    // permet d'afficher les boutons de modifs (ajouter, supprimer, changer titre) uniquement si le dashboard appartient à l'utilisateur connecté
    $mode_ecriture = ConnexionCompte::estConnecte() && ConnexionCompte::getLoginCompteConnecte() == $dashboard->get_login_compte();
?>

<!-- le dashboard -->
<section class="container">
    <!-- titre -->
    <input id="titre<?=$dashboard->get_id()?>" type="text" value="<?= $dashboard->get_titre() ?>" <?= $mode_ecriture ? "onkeydown='changer_titre_dashboard(event, ".$dashboard->get_id().")' onfocus='this.select()'" : "disabled" ?>/>
    <!-- les 4 items du dashboards -->
    <div id="grid_dashboard">
        <?php
            for($i = 0; $i < 4; $i++) {
                echo "<div>"; // id='item_{$item->get_id()}'>";
                $item = $dashboard->get_item($i);
                // si l'item existe, on affiche le graphique ou la carte
                if($item) {
                    $type_item = $item->getTypeItem();
                    $graphiqueIndex = "item_$i"; 
                    // si c'est une carte
                    if($type_item == "carte") {
                        // Récupération des données de répartition pour la carte
                        $donnees = Request::get_repartition($item);
                        echo '
                            <div onclick="window.location.href=\'frontController.php?controller=meteotheque&action=read&id_item=' . $item->get_id() . '\'" class="item-container item">
                                <input id="titre'.$item->get_id().'" type="text" value="'.$item->get_titre().'"'. ( $mode_ecriture ? 'onkeydown="changer_titre(event, '.$item->get_id().')" onfocus="this.select()" onclick="event.stopPropagation()"' : "readonly") .'/>
                                <div id="' . $graphiqueIndex . '" class="apercu item"></div>
                                '; if ($mode_ecriture) echo '
                                <a href="frontController.php?controller=dashboard&action=enlever&id_dashboard=' . $dashboard->get_id() . '&id_item=' . $item->get_id() . '&pos=' . $i . '" class="btn-supprimer">
                                    Enlever
                                </a>
                                '; echo '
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
                        ';
                    // si c'est un graphique
                    } else {
                        // Récupération des données d'évolution
                        $donnees = Request::get_evolution($item);
                        echo '
                            <div onclick="window.location.href=\'frontController.php?controller=meteotheque&action=read&id_item=' . $item->get_id() . '\'" class="item-container item">
                                <input id="titre'.$item->get_id().'" type="text" value="'.$item->get_titre().'"'. ( $mode_ecriture ? 'onkeydown="changer_titre(event, '.$item->get_id().')" onfocus="this.select()" onclick="event.stopPropagation()"' : "readonly") .'/>
                                <canvas id="' . $graphiqueIndex . '" class="apercu item"></canvas>
                                '; if ($mode_ecriture) echo '
                                <a href="frontController.php?controller=dashboard&action=enlever&id_dashboard=' . $dashboard->get_id() . '&id_item=' . $item->get_id() . '&pos=' . $i . '" class="btn-supprimer">
                                    Enlever
                                </a>
                                '; echo '
                            </div>
                            <script>
                                var type_item = "' . $type_item . '";
                                var graphique_index = "' . $graphiqueIndex . '";
                                var labels = ' . json_encode($donnees["labels"]) . ';
                                var data = ' . json_encode($donnees["data"]) . ';
                                tracer_graphique(type_item, graphique_index, labels, data);
                            </script>
                        ';
                    }
                // si pas d'item, on affiche le bouton d'ajout d'item
                } else if ($mode_ecriture) {
                    echo "
                        <div class='item-container item ajout-container'>
                                <a class='btn-create' onclick='ajouter_item($i)'>
                                    Ajouter
                                </a>
                        </div>
                    ";
                } 
                echo "</div>";
            }
        ?>
    </div>
    <!-- boutton suppression du dash board (uniquement si c'est le propriétaire du dashboard qui est connecté) -->
    <?php
        if($mode_ecriture) {
            echo "
                <a href='frontController.php?controller=dashboard&action=supprimer&id_dashboard=" . rawurlencode($dashboard->get_id()) . "' class='btn-supprimer'>
                    Supprimer
                </a>
            ";
        }
    ?>
</section>

<!-- Pop up avec le choix de l'item à ajouter -->
<div id="fond_pop_up">
    <div id="pop_up">
        <!-- bouton fermer -->
        <div class="croix-container">
            <button class="croix-fermer" onclick="fermer()">X</button>
        </div>

        <div class="conteneur-items">
            <div class="colonne">
                <h2>Mes courbes</h2>
                <ul>
                    <?php
                        $id_dashboard = rawurldecode($dashboard->get_id());
                        $i = 0;
                        foreach ($liste_items as $item) {
                            $type_item = $item->getTypeItem();
                            if ($type_item !== "carte") {
                                $graphiqueIndex = "item_pop_up_$i"; 
                                $donnees = Request::get_evolution($item);
                                echo '
                                    <li>
                                        <div onclick="window.location.href=\'frontController.php?controller=dashboard&action=ajouter&id_dashboard=' . $id_dashboard . '&id_item=' . $item->get_id() . '&pos=0\'" class="item-container lien_ajout">
                                            <input id="titre'.$item->get_id().'" type="text" value="'.$item->get_titre().'" readonly/>
                                            <canvas id="' . $graphiqueIndex . '" class="apercu"></canvas>
                                        </div>
                                        <script>
                                            var type_item = "' . $type_item . '";
                                            var graphique_index = "' . $graphiqueIndex . '";
                                            var labels = ' . json_encode($donnees["labels"]) . ';
                                            var data = ' . json_encode($donnees["data"]) . ';
                                            tracer_graphique(type_item, graphique_index, labels, data);
                                        </script>
                                    </li>
                                ';
                                $i++;
                            } 
                        }
                    ?>
                </ul>
            </div>

            <div class="colonne">
                <h2>Mes cartes</h2>
                <ul>
                    <?php
                        foreach ($liste_items as $item) {
                            if ($item->getTypeItem() === "carte") {
                                $graphiqueIndex = "item_pop_up_$i"; 
                                $donnees = Request::get_repartition($item);
                                echo '
                                    <li>
                                        <div onclick="window.location.href=\'frontController.php?controller=dashboard&action=ajouter&id_dashboard=' . $id_dashboard . '&id_item=' . $item->get_id() . '&pos=0\'" class="item-container lien_ajout">
                                            <input id="titre'.$item->get_id().'" type="text" value="'.$item->get_titre().'" readonly/>
                                            <div id="' . $graphiqueIndex . '" class="apercu"></div>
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
                </ul>
            </div>
        </div>
    </div>
</div>


<!-- scripts externes -->
<script src="../assets/script/affiche.js"></script>
<script src="../assets/script/meteotheque.js"></script>