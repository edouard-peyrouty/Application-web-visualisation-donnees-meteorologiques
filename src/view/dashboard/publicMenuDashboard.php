<?php
use App\Lib\ConnexionCompte;
use App\Model\StaticRepository\FavoriteDashboardRepository;
?>
<div class="dashboard-container2">

    <!-- Formulaire de recherche + bouton favoris -->
    <?php
    // Détermine le mode de recherche (titre par défaut)
    $searchMode = $_GET['searchMode'] ?? $searchMode ?? 'titre';
    $toggleMode = $searchMode === 'auteur' ? 'titre' : 'auteur';
    $toggleAction = $toggleMode === 'auteur' ? 'showPublicMenuWithrechercheAuthor' : 'showPublicMenuWithrecherche';
    $toggleLabel = ucfirst($toggleMode);
    $currentLabel = ucfirst($searchMode);
    ?>
    <form method="GET" action="frontController.php" class="dashboard-search-form">
       
        <a href="frontController.php?controller=dashboard&action=sortTitre">
            <img src="../assets/img/trier.png" alt="Trier par titre" title="Trier par titre">
            <span>Titre</span>
        </a>

        <a href="frontController.php?controller=dashboard&action=sortAuteur">
            <img src="../assets/img/trier.png" alt="Trier par auteur" title="Trier par auteur">
            <span>Auteur</span>
        </a>

        <a class="search-dash" href="frontController.php?controller=dashboard&action=<?= $toggleAction ?>&searchMode=<?= $toggleMode ?><?= !empty($_GET['recherche']) ? '&recherche=' . urlencode($_GET['recherche']) : '' ?>">
            <img src="../assets/img/filtre.png" alt="Filtrer" title="Filtrer">
            <span><?= $currentLabel ?></span>
        </a>

        <input type="hidden" name="controller" value="dashboard">
        <input type="hidden" name="action" value="<?= $searchMode === 'auteur' ? 'showPublicMenuWithrechercheAuthor' : 'showPublicMenuWithrecherche' ?>">
        <input type="hidden" name="searchMode" value="<?= $searchMode ?>">
        <input type="text" name="recherche" placeholder="Rechercher un dashboard..." value="<?= htmlspecialchars($_GET['recherche'] ?? '') ?>" class="dashboard-search-input">
        <button type="submit" class="dashboard-search-btn">Rechercher</button>
        <?php if (ConnexionCompte::estConnecte()) {
            if($_GET["onlyFavorites"] ?? false) {
                $action = 'showPublicMenu';
                $image_etoile = "../assets/img/etoileFull.png";
            } else {
                $action = 'showPublicMenu&onlyFavorites=true';
                $image_etoile = "../assets/img/etoile.png";
            }
        ?>
            <a class="etoile-fav" href="frontController.php?controller=dashboard&action=<?= $action ?>">
                <img src="<?= $image_etoile ?>" alt="Voir mes favoris" title="Voir mes favoris">
            </a>
        <?php } ?>
    </form>

    <!-- <form method="GET" action="frontController.php" class="dashboard-search-form">
        <a href="frontController.php?controller=dashboard&action=sortTitre" class="dashboard-sort-btn">
            <img src="../assets/img/trier.png" alt="Trier par titre" title="Trier par titre">
            <span>Titre</span>
        </a>

        <a href="frontController.php?controller=dashboard&action=sortAuteur" class="dashboard-sort-btn">
            <img src="../assets/img/trier.png" alt="Trier par auteur" title="Trier par auteur">
            <span>Auteur</span>
        </a>

        <a href="frontController.php?controller=dashboard&action=<?= $toggleAction ?>&searchMode=<?= $toggleMode ?><?= !empty($_GET['recherche']) ? '&recherche=' . urlencode($_GET['recherche']) : '' ?>"
        class="dashboard-filter-btn">
            <img src="../assets/img/filtre.png" alt="Filtrer" title="Filtrer">
            <span><?= $currentLabel ?></span>
        </a>

        <input type="hidden" name="controller" value="dashboard">
        <input type="hidden" name="action" value="<?= $searchMode === 'auteur' ? 'showPublicMenuWithrechercheAuthor' : 'showPublicMenuWithrecherche' ?>">
        <input type="hidden" name="searchMode" value="<?= $searchMode ?>">

        <input type="text" name="recherche" placeholder="Rechercher un dashboard..." value="<?= htmlspecialchars($_GET['recherche'] ?? '') ?>" class="dashboard-search-input">

        <button type="submit" class="dashboard-search-btn">Rechercher</button>

        <?php if (ConnexionCompte::estConnecte()) {
            if($_GET["onlyFavorites"] ?? false) {
                $action = 'showPublicMenu';
                $image_etoile = "../assets/img/etoileFull.png";
            } else {
                $action = 'showPublicMenu&onlyFavorites=true';
                $image_etoile = "../assets/img/etoile.png";
            }
        ?>
            <a href="frontController.php?controller=dashboard&action=<?= $action ?>" class="dashboard-favorite-btn">
                <img src="<?= $image_etoile ?>" alt="Voir mes favoris" title="Voir mes favoris">
            </a>
        <?php } ?>
    </form> -->


    <?php if (!empty($dashboards)) : ?>
    <section class="dashboard-container container">
        <?php foreach($dashboards as $dashboard) : ?>
            <?php if($dashboard->get_isPublic()): ?>
                <?php $mode_ecriture = ConnexionCompte::estConnecte() && $dashboard->get_login_compte() == ConnexionCompte::getLoginCompteConnecte(); ?>
                <div onclick="window.location.href='frontController.php?controller=dashboard&action=afficher&id_dashboard=<?= $dashboard->get_id()?>'" class="item-container">
                    <input id="titre<?=$dashboard->get_id()?>" type="text" value="<?=$dashboard->get_titre()?>" <?= $mode_ecriture ? "onkeydown='changer_titre_dashboard(event, ".$dashboard->get_id().")' onfocus='this.select()' onclick='event.stopPropagation()'" : "readonly" ?>/>
                    <br/>
                    <span>Auteur : <?=$dashboard->get_login_compte()?></span>
                    <div>
                        <a href="frontController.php?controller=dashboard&action=LikeDashBoardsTest&id_dashboard=<?= $dashboard->get_id()?>" class="btn-supprimer btn-post" onclick="event.stopPropagation()">
                            <img src="../assets/img/<?= ((new FavoriteDashboardRepository())->getFavoriteDashboardsByDashboardId($dashboard->get_id())) ? "etoileFull.png" : "etoile.png" ?>" alt="Favori" class="dashboard-icon">
                        </a>
                        <?php if($mode_ecriture) : ?>
                            <a href="frontController.php?controller=dashboard&action=MakePubOrPrivDash&id_dashboard=<?= $dashboard->get_id() ?>" class="btn-supprimer btn-post" onclick="event.stopPropagation()">
                                <img src="../assets/img/<?= $dashboard->get_isPublic() ? "voir.png" : "oeil_barre.png" ?>" alt="Voir" class="dashboard-icon">
                            </a>
                            <a href="frontController.php?controller=dashboard&action=supprimer&id_dashboard=<?=$dashboard->get_id()?>" class="btn-supprimer" onclick="event.stopPropagation()">
                                Supprimer
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>
        <?php endforeach; ?>
    </section>
    <?php endif; ?>

</div>
<script src="../assets/script/affiche.js"></script>