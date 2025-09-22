<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier Commande</title>
    <link rel="stylesheet" href="afficherlc.css">
</head>
<body>
    <h1>Modifier les commandes sélectionnées</h1>
    <?php
    session_start();
    include("cnx.php");

    // Vérifier si des commandes ont été sélectionnées
    if (isset($_POST['modif']) && is_array($_POST['modif']) && count($_POST['modif']) > 0) {
        $refCommandes = $_POST['modif'];
        $ids = implode(',', array_map('intval', $refCommandes)); // Sécuriser les IDs

        // Récupérer les détails des commandes sélectionnées
        $req = "SELECT c.refCommande, a.codeArticle, a.libelle, a.prixU, d.quantite, (a.prixU * d.quantite) as prixt 
                FROM detailcommande d 
                JOIN commande c ON d.refCommande = c.refCommande 
                JOIN article a ON d.codeArticle = a.codeArticle 
                WHERE c.refCommande IN ($ids)";
        $res = $cnx->query($req);

        if ($res->num_rows > 0) {
            echo "<form method='POST' action='traiter_modification.php'>";
            echo "<table border='1'>";
            echo "<thead>
                    <th>REFERENCES</th>
                    <th>CODE ARTICLE</th>
                    <th>LIBELLE</th>
                    <th>PRIX UNITAIRE</th>
                    <th>QUANTITE</th>
                    <th>PRIX TOTALE</th>
                    <th>MODIFIER</th>
                  </thead>";
            echo "<tbody>";
            while ($row = $res->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row["refCommande"]) . "</td>";
                echo "<td>" . htmlspecialchars($row["codeArticle"]) . "</td>";
                echo "<td>" . htmlspecialchars($row["libelle"]) . "</td>";
                echo "<td>" . htmlspecialchars($row["prixU"]) . "</td>";
                echo "<td><input type='number' name='quantite[" . $row['refCommande'] . "]' value='" . htmlspecialchars($row['quantite']) . "' min='1'></td>"; 
                echo "<td>" . htmlspecialchars($row["prixt"]) . "</td>";
                echo "<td><input type='checkbox' name='supprimer[]' value='" . htmlspecialchars($row['refCommande']) . "'></td>";
                echo "</tr>";
            }
            echo "</tbody>";
            echo "</table>";
            echo "<button type='submit' name='modifier_quantite'>Modifier la quantité</button>"; 
            echo "<button type='submit' name='supprimer_commandes' style='margin-left: 10px;'>Supprimer les commandes sélectionnées</button>";
            echo "</form>";
        } else {
            echo "<p>Aucune commande sélectionnée.</p>";
        }
    } else {
        echo "<p>Aucune commande sélectionnée.</p>";
    }
    ?>
</body>
</html>