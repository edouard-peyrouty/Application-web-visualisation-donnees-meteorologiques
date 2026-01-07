<div class="messagerie-container">
    <aside class="messagerie-sidebar">
        <h3>Utilisateurs</h3>
        <ul>
            <?php foreach ($utilisateurs as $user): ?>
                <li>
                    <a href="frontController.php?controller=messagerie&action=messagerie&destinataire=<?= htmlspecialchars($user->get_login()) ?>"
                       class="<?= $destinataire === $user->get_login() ? 'active' : '' ?>">
                        <?= htmlspecialchars($user->get_login()) ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
        <h3>Conversations</h3>
        <ul>
            <?php foreach ($conversations as $conv): ?>
                <li>
                    <a href="frontController.php?controller=messagerie&action=messagerie&destinataire=<?= htmlspecialchars($conv) ?>"
                       class="<?= $destinataire === $conv ? 'active' : '' ?>">
                        <?= htmlspecialchars($conv) ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </aside>
    <section class="messagerie-chat">
        <?php if ($destinataire): ?>
            <h2>Conversation avec <?= htmlspecialchars($destinataire) ?></h2>
            <div class="messages">
                <?php foreach ($messages as $msg): ?>
                    <?php
                    $contenu = $msg->getContenu();
                    // Détection du lien d'item
                    if (preg_match('/^\[ITEMLINK:id=(\d+);title=(.+)\]$/', $contenu, $matches)) {
                        $id_item = $matches[1];
                        $titre = htmlspecialchars($matches[2]);
                        // Si je suis le receveur
                        if ($msg->getDestinataire() === $login) {
                            echo '<div class="message received">';
                            echo '<span class="author">'.htmlspecialchars($msg->getExpediteur()).'</span>';
                            echo '<span class="date">'.htmlspecialchars($msg->getDateEnvoi()).'</span>';
                            echo '<a href="frontController.php?controller=meteotheque&action=copyAndShow&id_item='.$id_item.'" class="item-link-surbrillance">Ajouter à mes items : '.$titre.' (id '.$id_item.')</a>';
                            echo '</div>';
                        } else {
                            // Si je suis l'expéditeur, simple affichage
                            echo '<div class="message sent">';
                            echo '<span class="author">'.htmlspecialchars($msg->getExpediteur()).'</span>';
                            echo '<span class="date">'.htmlspecialchars($msg->getDateEnvoi()).'</span>';
                            echo '<span class="item-link-surbrillance">Item envoyé : '.$titre.' (id '.$id_item.')</span>';
                            echo '</div>';
                        }
                    } else {
                        // Message texte classique
                        ?>
                        <div class="message <?= $msg->getExpediteur() === $login ? 'sent' : 'received' ?>">
                            <span class="author"><?= htmlspecialchars($msg->getExpediteur()) ?></span>
                            <span class="date"><?= htmlspecialchars($msg->getDateEnvoi()) ?></span>
                            <p><?= nl2br(htmlspecialchars($msg->getContenu())) ?></p>
                        </div>
                    <?php } ?>
                <?php endforeach; ?>
            </div>
            <form method="post" action="frontController.php?controller=messagerie&action=envoyer">
                <button type="button" class="btn-item-popup" title="Envoyer un item" onclick="openPopupBonjour()">...</button>
                <input type="hidden" name="destinataire" value="<?= htmlspecialchars($destinataire) ?>">
                <textarea name="contenu" required placeholder="Votre message..."></textarea>
                <button type="submit">Envoyer</button>
            </form>
        <?php else: ?>
            <p>Sélectionnez un utilisateur pour commencer une conversation.</p>
        <?php endif; ?>
    </section>
</div>

<!-- Popup Bonjour -->
<div id="popupBonjour" class="popup-bonjour-bg" style="display:none;">
    <div class="popup-bonjour-content" style="width:80vw; height:60vh; overflow-y:auto; position:relative;">
        <span class="close-popup" onclick="closePopupBonjour()" style="position:absolute;top:10px;right:18px;cursor:pointer;font-size:2rem;">&times;</span>
        <h2 style="text-align:center; color:#1C5880;">Mes items</h2>
        <div class="popup-items-list" style="display:flex; flex-wrap:wrap; gap:2rem; justify-content:center;">
            <?php
            use App\Model\StaticRepository\ElementMeteothequeRepository;
            $mes_items = (new ElementMeteothequeRepository())->selectAll();
            $i = 0;
            foreach ($mes_items as $item) {
                $id_item = $item->get_id();
                $titre = htmlspecialchars($item->get_titre());
                $type_item = $item->getTypeItem();
                $graphiqueIndex = "popup_item_$i";
                $id_itemURL = urlencode($id_item);

                // Formulaire caché pour envoyer l'item
                echo '<form id="sendItemForm_'.$i.'" method="post" action="frontController.php?controller=messagerie&action=envoyerItem" style="display:none;">
                    <input type="hidden" name="id_item" value="'.$id_item.'">
                    <input type="hidden" name="destinataire" value="'.htmlspecialchars($destinataire).'">
                </form>';

                // Bloc item cliquable
                echo '<div class="item-container item" style="width:320px;cursor:pointer;" onclick="document.getElementById(\'sendItemForm_'.$i.'\').submit();">';
                echo '<div style="font-weight:bold; color:#1C5880; margin-bottom:0.5rem;">' . $titre . '</div>';

                if ($type_item === "carte") {
                    echo '<div id="' . $graphiqueIndex . '" class="apercu item" style="width:280px; height:180px;"></div>';
                    $donnees = \App\Model\DynamicRequests\Request::get_repartition($item);
                    echo "<script>
                        var graphique_index = '$graphiqueIndex';
                        var precision_spatiale = '" . $item->getPrecisionSpatiale() . "';
                        var geoJsonData = " . file_get_contents("../assets/geojson/" . $item->getPrecisionSpatiale() . "s.geojson") . ";
                        var data = " . json_encode($donnees) . ";
                        var valeur_min = " . $item->getValeurMin() . ";
                        var valeur_max = " . $item->getValeurMax() . ";
                        tracer_carte(graphique_index, geoJsonData, data, false, valeur_min, valeur_max);
                    </script>";
                } else {
                    echo '<canvas id="' . $graphiqueIndex . '" class="apercu item" style="width:280px; height:180px;"></canvas>';
                    $donnees = \App\Model\DynamicRequests\Request::get_evolution($item);
                    echo "<script>
                        var type_item = '" . $type_item . "';
                        var graphique_index = '$graphiqueIndex';
                        var labels = " . json_encode($donnees["labels"]) . ";
                        var data = " . json_encode($donnees["data"]) . ";
                        tracer_graphique(type_item, graphique_index, labels, data);
                    </script>";
                }
                echo '</div>';
                $i++;
            }
            ?>
        </div>
    </div>
</div>

<script>
function openPopupBonjour() {
    document.getElementById('popupBonjour').style.display = 'flex';
}
function closePopupBonjour() {
    document.getElementById('popupBonjour').style.display = 'none';
}
</script>