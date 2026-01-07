<script src="../assets/script/tracer_carte.js"></script>

<div class="container-item-create">
<form class="form-item-create" method="post" action="frontController.php?controller=meteotheque&action=create">
<h1 class="title-create-item">Création d'un item</h1>
    <fieldset>
        <input class="input-item" type="hidden" id="zone_spatiale" name="zone_spatiale" value="FR" required>
        <input class="input-item" type="hidden" id="valeur_min" name="valeur_min" value="0" required>
        <input class="input-item" type="hidden" id="valeur_max" name="valeur_max" value="30" required>
        <input class="input-item" type="hidden" id="type" name="type" value="<?= $type_item ?>" required>

        <!-- Titre -->
        <div>
            <label for="titre_item">Titre :</label> 
            <input class="input-item" type="text" id="titre_item" name="titre" value="Titre de l'item" required onfocus=this.select()>
        </div>
        
        
        <p>
            <label for="Choice_graphique">Type d'item :</label> 
            <select class="select-item" id="type_item" name="type_item" required>
                <?php if (isset($_GET['type']) && $_GET['type'] == 'carte'): ?>
                    <option value="carte" selected>Carte</option>
                <?php else: ?>
                    <option value="line" <?= (isset($_GET['type']) && $_GET['type'] == 'courbe') ? 'selected' : '' ?>>Courbe</option>
                    <option value="bar" <?= (isset($_GET['type']) && $_GET['type'] == 'courbe-gb') ? 'selected' : '' ?>>Histogramme</option>
                    <!-- <option value="courbe-np" <?= (isset($_GET['type']) && $_GET['type'] == 'courbe-np') ? 'selected' : '' ?>>Nuage de point</option> -->
                    <!-- <option value="courbe-dc" <?= (isset($_GET['type']) && $_GET['type'] == 'courbe-dc') ? 'selected' : '' ?>>Diagramme circulaire</option> -->
                <?php endif; ?>
            </select>
        </p>



        
        <!-- Paramètre -->
        <p>
            <label for="parametre">Paramètre :</label> 
            <select class="select-item" id="parametre" name="parametre" required>
            <option value="tc">Température (°C)</option>
            <option value="t">Température (K)</option>
            <option value="u">Humidité (%)</option>
            <option value="pmer">Pression au niveau mer (Pa)</option>
            <option value="pres">Pression station (Pa)</option>
            <option value="tend24">Variation de pression (24h, Pa)</option>
            <option value="ff">Vitesse du vent moyen (m/s)</option>
            <option value="raf10">Rafale sur 10 min (m/s)</option>
            <option value="dd">Direction du vent (degré)</option>
            <option value="vv">Visibilité horizontale (m)</option>
            <option value="td">Point de rosée (K)</option>
            <option value="rr1">Précipitations (1h, mm)</option>
            <option value="rr24">Précipitations (24h, mm)</option>
            <option value="n">Nébulosité totale (%)</option>
            </select>
        </p>

        <!-- Précision temporelle -->
        <p>
        <label for="precision_temporelle">Précision temporelle :</label>
        <select class="select-item" id="precision_temporelle" name="precision_temporelle" required>
            <option value="year" title="Moyenne annuelle">Année : Moyenne annuelle</option>
            <!-- <option value="season" title="Moyenne par saison">Saison : Moyenne par saison</option> -->
            <option value="Month" title="Moyenne mensuelle">Mois : Moyenne mensuelle</option>
            <option value="day" title="Moyenne journalière" selected>Jour : Moyenne journalière</option>
        </select>
        </p>
        <p id="explicationPrecision" style="font-style: italic; color: #555;">
        Les résultats affichés sont des moyennes. La granularité choisie (jour, mois, saison ou année) détermine le découpage des mesures.
        </p>


        <!-- Saisie des dates -->
        <!-- Année -->
        <div id="year" class="date-group">
            <label for="anneeDebut">Année de début :</label>
            <input class="input-item" type="number" id="anneeDebut" name="anneeDebut" placeholder="YYYY">
            <label for="anneeFin">Année de fin :</label>
            <input class="input-item" type="number" id="anneeFin" name="anneeFin" placeholder="YYYY">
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
            <select class="select-item" id="moisDebut" name="moisDebut">
                <option value="01">Janvier</option>
                <option value="02">Février</option>
                <option value="03">Mars</option>
                <option value="04">Avril</option>
                <option value="05">Mai</option>
                <option value="06">Juin</option>
                <option value="07">Juillet</option>
                <option value="08">Août</option>
                <option value="09">Septembre</option>
                <option value="10">Octobre</option>
                <option value="11">Novembre</option>
                <option value="12">Décembre</option>
            </select>
            <!-- les mois sont décalés car on fait la requête avec la date strictement inférieure jusqu'au mois de fin -->
            <label for="moisFin">Mois de fin :</label>
            <select class="select-item" id="moisFin" name="moisFin">
                <option value="01">Janvier</option>
                <option value="02">Février</option>
                <option value="03">Mars</option>
                <option value="04">Avril</option>
                <option value="05">Mai</option>
                <option value="06">Juin</option>
                <option value="07">Juillet</option>
                <option value="08">Août</option>
                <option value="09">Septembre</option>
                <option value="10">Octobre</option>
                <option value="11">Novembre</option>
                <option value="12">Décembre</option>
            </select>
        </div>


        <!-- Jour -->
        <div id="day" class="date-group">
            <p id="explicationPrecision" style="font-style: italic; color: #555;">
            Les nombres de jours est limité à 182
            </p>
            <label for="jourDebut">Date de début :</label>
            <input class="input-item" type="date" id="jourDebut" name="jourDebut">
            <label for="jourFin">Date de fin : </label>
            <input class="input-item" type="date" id="jourFin" name="jourFin">
        </div>

        <p>
            <label for="precision_spatiale">Précision spatiale :</label>
            <select class="select-item" id="precision_spatiale" name="precision_spatiale" onchange="changeCarte()" required>
                <?php if (!isset($_GET['type']) || $_GET['type'] !== 'carte'): ?>
                    <option value="pays" selected>Pays</option>
                    <option value="liked_stations">Mes stations</option>
                <?php endif; ?>
                <option value="departement">Département</option>
                <option value="region">Région</option>
            </select>
        </p>


        <?php
        // recupération des stations pour un utilisateur ! 
            use App\Model\StaticRepository\UtilisateurStationRepository;
            use App\Model\StaticRepository\StationRepository;
            use App\Lib\ConnexionCompte;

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
                <label for="station">Station :</label> -->
                <select class="select-item" id="zone_spatiale" name="zone_spatiale">-->
                    <?php echo $stationOptions; ?>
                </select>
            </p>
        </div>
        <script>
        //changeCarte2();
        </script>



        <?php if (!isset($_GET['type']) || $_GET['type'] !== 'carte'): ?>

            <!-- Carte de choix de la zone spatiale -->
            <div id="map" class="map"></div>
            <!-- On récupère les données geojson pour les utiliser dans tracer_carte.js -->
            <script>
                var geoJsonDataRegion = <?= file_get_contents('../assets/geojson/regions.geojson') ?>;
                var geoJsonDataDepartement = <?php echo file_get_contents('../assets/geojson/departements.geojson'); ?>;
                var preselectedLayer = "";
                // Trace la carte en fonction de la précision donnée par l'utilisateur
                changeCarte();
            </script>
        <?php endif; ?>

        <p>
            <input class="btn-modifier" type="submit" value="Envoyer" />
        </p>

    </fieldset>
</form>
</div>

<script src="..\assets\script\formulaireCreate.js"></script>