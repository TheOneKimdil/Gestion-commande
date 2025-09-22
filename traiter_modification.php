<?php
session_start();
include("cnx.php");

// Vérifier si le bouton "Modifier la quantité" a été cliqué
if (isset($_POST['modifier_quantite']) && isset($_POST['quantite']) && is_array($_POST['quantite'])) {
    foreach ($_POST['quantite'] as $refCommande => $quantite) {
        // Valider et sécuriser les données
        $refCommande = intval($refCommande);
        $quantite = intval($quantite);

        // Mettre à jour la quantité dans la base de données
        $sql = "UPDATE detailcommande SET quantite = ? WHERE refCommande = ?";
        $stmt = $cnx->prepare($sql);
        $stmt->bind_param("ii", $quantite, $refCommande);
        $stmt->execute();
        $stmt->close();
    }
    echo "Les quantités ont été mises à jour avec succès.";
}

// Vérifier si le bouton "Supprimer les commandes sélectionnées" a été cliqué
if (isset($_POST['supprimer_commandes']) && isset($_POST['supprimer']) && is_array($_POST['supprimer']) && count($_POST['supprimer']) > 0) {
    $refCommandes = $_POST['supprimer'];
    $ids = implode(',', array_map('intval', $refCommandes)); // Sécuriser les IDs

    // Supprimer les commandes sélectionnées
    $sql = "DELETE FROM detailcommande WHERE refCommande IN ($ids)";
    if ($cnx->query($sql) === TRUE) {
        echo "Les commandes sélectionnées ont été supprimées avec succès.";
    } else {
        echo "Erreur lors de la suppression des commandes : " . $cnx->error;
    }
}

// Rediriger vers la page précédente ou une autre page
header("Location: afficherlc.php");
exit;
?>