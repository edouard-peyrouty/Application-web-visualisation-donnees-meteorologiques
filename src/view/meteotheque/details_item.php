<!-- 
    script pour tracer la carte de choix de département :
        - ne pas importer si on affiche une carte pasque ça bug
        - importer en haut pour que la fonction soit définie avant d'être appelée
-->
<?php 
            use App\Model\StaticRepository\UtilisateurStationRepository;
            use App\Model\StaticRepository\StationRepository;
            use App\Lib\ConnexionCompte;
    if($item->getTypeItem() !== "carte") {
        echo '<script src="../assets/script/tracer_carte.js"></script>';
    }

    $mode_ecriture = ConnexionCompte::estConnecte() && $item->get_login_compte() == ConnexionCompte::getLoginCompteConnecte();
?>

<section class="container item-container">
    <!-- Script pour tracer le graphique (courbe/carte) -->
    <?php 
    // Liste des types de graphiques pris en charge
    // $types_graphiques = ["courbe", "courbe-gb", "courbe-np", "courbe-dc"];
    $type_item = $item->getTypeItem();
    if ($type_item !== "carte") {
        echo '
            <input id="titre'.$item->get_id().'" type="text" value="'.$item->get_titre().'" onkeydown="changer_titre(event, '.$item->get_id().')" onfocus="this.select()"/>
            <canvas id="graphique" style="margin: 0 150px;"></canvas>
            <script>
                var type_item = "' . $type_item . '";
                var graphique_index = "graphique";
                var labels = ' . json_encode($donnees["labels"]) . ';
                var data = ' . json_encode($donnees["data"]) . ';
                tracer_graphique(type_item, graphique_index, labels, data);
            </script>
        ';
    } elseif ($item->getTypeItem() === "carte") {
        echo '
                <input id="titre'.$item->get_id().'" type="text" value="'.$item->get_titre().'"'. ( $mode_ecriture ? 'onkeydown="changer_titre(event, '.$item->get_id().')" onfocus="this.select()"' : "disabled") .'/>
                <div id="map1" class="map"></div>
            <script>
                var graphique_index = "map1";
                var precision_spatiale = "' . $item->getPrecisionSpatiale() . '";
                var geoJsonData = '. file_get_contents("../assets/geojson/{$item->getPrecisionSpatiale()}s.geojson") .';
                var data = ' . json_encode($donnees) . ';
                var valeur_min = ' . $item->getValeurMin() . ';
                var valeur_max = ' . $item->getValeurMax() . ';
                tracer_carte(graphique_index, geoJsonData, data, false, valeur_min, valeur_max);
            </script>
        ';
    }
    if($mode_ecriture){
        echo '
            <a href="frontController.php?controller=meteotheque&action=delete&id_item='.$item->get_id().'" class="btn-supprimer">
                Supprimer
            </a>
        ';
    }
    ?>

</section>


<?php if(ConnexionCompte::getLoginCompteConnecte() == $item->get_login_compte()): ?>
<!-- formulaire de modification -->
<form  method="post" action="frontController.php?controller=meteotheque&action=update">
    <fieldset>
        <input class="input-item" type="hidden" name="id_item" value="<?=$item->get_id()?>">
        <input class="input-item" type="hidden" id="type_item" name="type_item" value="<?=$item->getTypeItem()?>">
        <input class="input-item" type="hidden" id="zone_spatiale" name="zone_spatiale" value="<?=$item->getZoneSpatiale()?>">

        <!-- Titre -->
        <div>
            <label for="titre_item">Titre :</label> 
            <input class="input-item" type="text" id="titre_item" name="titre" value="<?= $item->get_titre()?>" required onfocus=this.select()>
        </div>

        <!-- Paramètre -->
        <p class="parametre-form">
        <label for="parametre">Paramètre :</label> 
            <select class="select-item" id="parametre" name="parametre" required>
                <?php
                $parametre = $item->getParametre();
                $options = [
                    "tc" => "Température (°C)",
                    "t" => "Température (K)",
                    "u" => "Humidité (%)",
                    "pmer" => "Pression au niveau mer (Pa)",
                    "pres" => "Pression station (Pa)",
                    "tend24" => "Variation de pression (24h, Pa)",
                    "ff" => "Vitesse du vent moyen (m/s)",
                    "raf10" => "Rafale sur 10 min (m/s)",
                    "dd" => "Direction du vent (degré)",
                    "vv" => "Visibilité horizontale (m)",
                    "td" => "Point de rosée (K)",
                    "rr1" => "Précipitations (1h, mm)",
                    "rr24" => "Précipitations (24h, mm)",
                    "n" => "Nébulosité totale (%)"
                ];
                
                foreach ($options as $value => $label) {
                    $selected = ($value === $parametre) ? "selected" : "";
                    echo "<option value=\"$value\" $selected>$label</option>";
                }
                ?>
            </select>
        </p>

        <!-- Précision temporelle -->
        <p>
            <label for="precision_temporelle">Précision temporelle :</label>
            <select class="select-item" id="precision_temporelle" name="precision_temporelle" required>
                <option value="year" <?php if($item->get_precision_temporelle() == "year") echo "selected"?>>Année</option>
                <!-- <option value="season" <?php if($item->get_precision_temporelle() == "season") echo "selected"?>>Saison</option> -->
                <option value="Month" <?php if($item->get_precision_temporelle() == "Month") echo "selected"?>>Mois</option>
                <option value="day" <?php if($item->get_precision_temporelle() == "day") echo "selected"?>>Jour</option>
            </select>
        </p>

        <?php
            $date_debut = $item->getDateDebut();
            $date_fin = $item->getDateFin();

            $annee_debut = substr($date_debut, 0, 4);
            $annee_fin = substr($date_fin, 0, 4);

            $mois_debut = substr($date_debut, 5, 2);
            $mois_fin = substr($date_fin, 5, 2);

            $precision_spatiale = $item->getPrecisionSpatiale();
        ?>

        <!-- Saisie des dates -->
        <!-- Année -->
        <div id="year" class="date-group">
            <label for="anneeDebut">Année de début :</label>
            <input class="input-item" type="number" id="anneeDebut" name="anneeDebut" placeholder="YYYY" value="<?=$annee_debut?>">
            <br>
            <label for="anneeFin">Année de fin :</label>
            <input class="input-item" type="number" id="anneeFin" name="anneeFin" placeholder="YYYY" value="<?=$annee_fin?>">
        </div>

        <!-- Saison -->
        <div id="season" class="date-group">
            <label for="saisonDebut">Saison de début :</label>
            <select class="select-item" id="saisonDebut" name="saisonDebut">
                <option value="12">Hiver</option>
                <option value="03">Printemps</option>
                <option value="06">Été</option>
                <option value="09">Automne</option>
            </select>
            <label for="saisonFin">Saison de fin :</label>
            <select class="select-item" id="saisonFin" name="saisonFin">
                <option value="12">Hiver</option>
                <option value="03">Printemps</option>
                <option value="06">Été</option>
                <option value="09">Automne</option>
            </select>
        </div>

        <!-- Mois -->
        <div id="Month" class="date-group">
            <label for="moisDebut">Mois de début :</label>
            <select class="select-item" id="moisDebut" name="moisDebut" >
                <option value="01" <?= $mois_debut == "01" ? "selected" : ""?>>Janvier</option>
                <option value="02" <?= $mois_debut == "02" ? "selected" : ""?>>Février</option>
                <option value="03" <?= $mois_debut == "03" ? "selected" : ""?>>Mars</option>
                <option value="04" <?= $mois_debut == "04" ? "selected" : ""?>>Avril</option>
                <option value="05" <?= $mois_debut == "05" ? "selected" : ""?>>Mai</option>
                <option value="06" <?= $mois_debut == "06" ? "selected" : ""?>>Juin</option>
                <option value="07" <?= $mois_debut == "07" ? "selected" : ""?>>Juillet</option>
                <option value="08" <?= $mois_debut == "08" ? "selected" : ""?>>Août</option>
                <option value="09" <?= $mois_debut == "09" ? "selected" : ""?>>Septembre</option>
                <option value="10" <?= $mois_debut == "10" ? "selected" : ""?>>Octobre</option>
                <option value="11" <?= $mois_debut == "11" ? "selected" : ""?>>Novembre</option>
                <option value="12" <?= $mois_debut == "12" ? "selected" : ""?>>Décembre</option>
            </select>
            <br>
            <label for="moisFin">Mois de fin :</label>
            <select class="select-item" id="moisFin" name="moisFin">
                <option value="01" <?= $mois_fin == "01" ? "selected" : ""?>>Janvier</option>
                <option value="02" <?= $mois_fin == "02" ? "selected" : ""?>>Février</option>
                <option value="03" <?= $mois_fin == "03" ? "selected" : ""?>>Mars</option>
                <option value="04" <?= $mois_fin == "04" ? "selected" : ""?>>Avril</option>
                <option value="05" <?= $mois_fin == "05" ? "selected" : ""?>>Mai</option>
                <option value="06" <?= $mois_fin == "06" ? "selected" : ""?>>Juin</option>
                <option value="07" <?= $mois_fin == "07" ? "selected" : ""?>>Juillet</option>
                <option value="08" <?= $mois_fin == "08" ? "selected" : ""?>>Août</option>
                <option value="09" <?= $mois_fin == "09" ? "selected" : ""?>>Septembre</option>
                <option value="10" <?= $mois_fin == "10" ? "selected" : ""?>>Octobre</option>
                <option value="11" <?= $mois_fin == "11" ? "selected" : ""?>>Novembre</option>
                <option value="12" <?= $mois_fin == "12" ? "selected" : ""?>>Décembre</option>
            </select>
        </div>

        <!-- Jour -->
        <div id="day" class="date-group">
            <p id="explicationPrecision" style="font-style: italic; color: #555;">
            Les nombres de jours est limité à 182 (s'il y en a plus, ils ne seront pas pris en compte)
            </p>
            <label for="jourDebut">Date de début :</label>
            <input class="input-item" type="date" id="jourDebut" name="jourDebut" value="<?=$date_debut?>">
            <label for="jourFin">Date de fin :</label>
            <input class="input-item" type="date" id="jourFin" name="jourFin" value="<?=$date_fin?>">
        </div>

        <!-- switch courbe/histo (seulement si courbe ou histo) -->
        <?php 
            if($item->getTypeItem() === "line" || $item->getTypeItem() === "bar") {
                echo "
                    <label for='type_affichage'>Type d'affichage :</label>
                    <label class='switch' id='type_affichage'>
                        <input type='checkbox' id='monSwitch' name='monSwitch' onchange='updateEtat()' ". ($item->getTypeItem() == "line" ? "" : "checked") .">
                        <span class='slider'></span>
                    </label>
                    <label id='etat_type_affichage'>". ($item->getTypeItem() == "line" ? "courbe" : "histogramme") ."</label>
                ";
            }
        ?>

        <!-- Précision spatiale -->
        <p>
            <label for="precision_spatiale">Précision spatiale :</label>
            <select class="select-item" id="precision_spatiale" name="precision_spatiale" onchange="changeCarte()" required>
                <?php if($item->getTypeItem() !== 'carte'): ?>
                    <option value="pays" <?= $precision_spatiale == "pays" ? "selected" : "" ?>>Pays</option>
                    <option value="liked_stations" <?= $precision_spatiale == "liked_stations" ? "selected" : "" ?>>Mes stations</option>
                <?php endif; ?>
                <option value="departement" <?= $precision_spatiale == "departement" ? "selected" : "" ?>>Département</option>
                <option value="region" <?= $precision_spatiale == "region" ? "selected" : "" ?>>Région</option>
            </select>
        </p>

        <?php

            $login = ConnexionCompte::getLoginCompteConnecte();

            // Récupération des stations associées à l'utilisateur
            $stations = (new UtilisateurStationRepository())->selectbylogin($login);

            $stationOptions = '';

            // Pour chaque station de l'utilisateur
            foreach ($stations as $stationUser) {
                // Récupère l'ID de la station
                $stationId = $stationUser->getIdStation();
                
                // Récupère les informations de la station via le repository
                $stationData = (new StationRepository())->select($stationId);
                
                // On suppose que select retourne un objet avec une méthode getNom()
                $stationName = $stationData->getNom();
                // Génère l'option du select
                $stationOptions .= '<option value="' . htmlspecialchars($stationName) . '">' . htmlspecialchars($stationName) . '</option>';
            }

        ?>

        <script>
        function changeCarte2() {
            // Récupère la valeur sélectionnée
            const select = document.getElementById('precision_spatiale');
            const valeur = select.value;
            console.log('Valeur sélectionnée :', valeur);
            
            // Par exemple, afficher ou masquer un élément dont l'id est "element_a_afficher"
            const element = document.getElementById('element_a_afficher');
            if (element) {
                element.style.display = (valeur === 'station') ? 'block' : 'none';
            }
        }
        </script>


        <!-- Exemple d'élément à afficher/masquer -->
        <div id="element_a_afficher" style="display:none;">
            <!-- station choix -->
            <p>
                <!--<label for="station">Station :</label> -->
                <!--<select class="select-item" id="zone_spatiale" name="zone_spatiale">-->
                <!--    <?php //echo $stationOptions; ?>-->
                <!--</select>-->
            </p>
        </div>
        <script>
        //changeCarte2();
        </script>


        <?php if($item->getTypeItem() !== 'carte'): ?>


            <!-- Carte de choix de la zone spatiale -->
            <div id="map" class="map-item"></div>
            <!-- On récupère les données geojson pour les utiliser dans tracer_carte.js -->
            <script>
                var geoJsonDataRegion = <?= file_get_contents('../assets/geojson/regions.geojson') ?>;
                var geoJsonDataDepartement = <?= file_get_contents('../assets/geojson/departements.geojson') ?>;
                var preselectedLayer = <?= json_encode($item->getZoneSpatiale()) ?>;
                // Trace la carte en fonction de la précision donnée par l'utilisateur
                changeCarte();
            </script>
        <?php endif; ?>

        <!-- Config des couleurs de la carte (seulement si carte) -->
        <?php 
            if($item->getTypeItem() === "carte") {
                echo '
                    <div>
                        <label for="valeur_min">Valeur de couleur minimale :</label>
                        <input class="input-item" type="number" id="valeur_min" name="valeur_min" value="'.$item->getValeurMin().'">
                        <br>
                        <label for="valeur_max">Valeur de couleur maximale :</label>
                        <input class="input-item" type="number" id="valeur_max" name="valeur_max" value="'.$item->getValeurMax().'">
                    </div>
                ';
            } else {
                echo '<input class="input-item" type="hidden" id="valeur_min" name="valeur_min" value="<?=$item->getValeurMin()?>">';
                echo '<input class="input-item" type="hidden" id="valeur_max" name="valeur_max" value="<?=$item->getValeurMax()?>">';
            }
        ?>          

        <p>
            <input class="btn-modifier" type="submit" value="Modifier"/>
        </p>


    </fieldset>
</form>
<?php endif; ?>

<!-- Script pour le formulaire -->
<script src="..\assets\script\formulaireCreate.js"></script>
<script src="../assets/script/meteotheque.js"></script>