<?php
    use App\Lib\ConnexionCompte;
use App\Model\DataObject\UtilisateurStation;
use App\Model\StaticRepository\UtilisateurStationRepository;

?>

<div class="container-station">
<div class="station-info">
    <h2>Informations de la Station</h2>
    <p><strong>ID de la Station :</strong> <?php echo $info->getIdStation(); ?></p>
    <p><strong>Nom :</strong> <?php echo $info->getNom(); ?></p>
    <p><strong>Région :</strong> <?php echo $info->getRegion(); ?></p>
    <p><strong>Département :</strong> <?php echo $info->getDepartement(); ?></p>
    <p><strong>Longitude :</strong> <?php echo $info->getLongitute(); ?></p>
    <p><strong>Latitude :</strong> <?php echo $info->getLatitude(); ?></p>

    <!-- Petite carte pour visualiser la station -->
    <div id="small-map" class="map" style="height: 200px; width: 20%; margin-top: 20px;"></div>
        <br>
        <!-- checkbox ajouter/enlever des stations sélectionnées -->
        <?php
            if(ConnexionCompte::estConnecte()) {
                $id = $info->getIdStation();
                $est_selectionne = (new UtilisateurStationRepository())->selectbyinfo("IdStation", $id);
                if($est_selectionne) {
                    echo '
                        <a class="add-station" href="frontController.php?controller=station&action=enleverStationUtilisateur&id='.$id.'">
                            Enlever la station
                        </a>
                    ';
                } else {
                    echo '
                        <a class="add-station" href="frontController.php?controller=station&action=ajouterStationUtilisateur&id='.$id.'">
                            Ajouter la station
                        </a>
                    ';
                }
            }

        ?>
    </div>

<!-- Inclure Leaflet CSS et JS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script>
    // Initialiser la petite carte
    const smallMap = L.map('small-map').setView([<?php echo $info->getLatitude(); ?>, <?php echo $info->getLongitute(); ?>], 13);

    // Ajouter une couche de tuiles OpenStreetMap
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(smallMap);

    // Ajouter un marqueur pour la station
    L.marker([<?php echo $info->getLatitude(); ?>, <?php echo $info->getLongitute(); ?>])
        .addTo(smallMap)
        .bindPopup('<?php echo $info->getNom(); ?>');
</script>

<div class="station-data">

    <div class="data-title">
        <h2>Informations des données météorologiques moyennées sur une journée. <br> Pour la station <?php echo $info->getNom(); ?></h2>
    </div>

    <form class="form-station" method="GET" action="frontController.php">
        <input type="hidden" name="controller" value="station">
        <input type="hidden" name="action" value="infoStation">
        <input type="hidden" name="id" value="<?php echo $info->getIdStation(); ?>">
        <label>Date :</label>
        <input type="date" name="date" value="<?= $meteoData["day"]?>">
        <button type="submit">Rechercher</button>
    </form>


    <?php

    if (isset($meteoData)) {

        if ($meteoData) {
            echo "<table border='1'>
                    <tr>
                        <th>Pression (variation)</th>
                        <th>Température</th>
                        <th>Humidité</th>
                        <th>Visibilité</th>
                        <th>Vitesse du vent</th>
                        <th>Précipitation 24h</th>
                        <th>Température minimale</th>
                        <th>Température maximale</th>
                        <th>Date</th>
                    </tr>
                    <tr>
                        <td>{$meteoData['pmer']} hPa</td>
                        <td>{$meteoData['tc']} C</td>
                        <td>{$meteoData['u']} %</td>
                        <td>{$meteoData['vv']} m</td>
                        <td>{$meteoData['ff']} m/s</td>
                        <td>{$meteoData['rr24']} mm</td>
                        <td>{$meteoData['tn24']}</td>
                        <td>{$meteoData['tx24']}</td>
                        <td>{$meteoData['day']}</td>
                    </tr>
                  </table>";
        } else {
            echo "<p>Aucune donnée trouvée pour cette date et cette station.</p>";
        }
    }else{
        echo "<p>Aucune donnée trouvée pour cette date</p>";
    }
    ?>

    </div>
</div>