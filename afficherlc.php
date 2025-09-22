<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Afficher liste Commande</title>
    <link rel="stylesheet" href="afficherlc.css">
</head>
<body>
    <form method="POST" action="modifier.php"> <!-- Modifier l'action pour pointer vers modifier.php -->
        <?php
        include("cnx.php");
        session_start();

        if (isset($_POST["idclient"])) {
            $idclient = $_POST["idclient"];
        } elseif (isset($_SESSION["idclient"])) {
            $idclient = $_SESSION["idclient"];
        } else {
            echo "Identifiant client non trouvé.";
            exit;
        }

        // Récupérer les informations du client
        $sql = "SELECT nom, prenom FROM client WHERE idc = '$idclient'";
        $result = $cnx->query($sql);

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $_SESSION["nom"] = $row["nom"];
            $_SESSION["prenom"] = $row["prenom"];
            echo "<p>Bonjour : " . htmlspecialchars($row["nom"]) . " " . htmlspecialchars($row["prenom"]) . "</p>";
        } else {
            echo "<p>Client non trouvé.</p>";
            exit;
        }

        $result->close();
        ?>

        <table border="1">
            <thead>
                <th>REFERENCES</th>
                <th>CODE ARTICLE</th>
                <th>LIBELLE</th>
                <th>PRIX UNITAIRE</th>
                <th>QUANTITE</th>
                <th>PRIX TOTALE</th>
                <th>MODIFIER</th>
            </thead>
            <tbody>
                <?php
                $req = "SELECT c.refCommande, a.codeArticle, a.libelle, a.prixU, d.quantite, (a.prixU * d.quantite) as prixt 
                        FROM detailcommande d 
                        JOIN commande c ON d.refCommande = c.refCommande 
                        JOIN article a ON d.codeArticle = a.codeArticle 
                        WHERE c.idc = '$idclient'";
                $res = $cnx->query($req);

                if ($res->num_rows > 0) {
                    while ($row = $res->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($row["refCommande"]) . "</td>";
                        echo "<td>" . htmlspecialchars($row["codeArticle"]) . "</td>";
                        echo "<td>" . htmlspecialchars($row["libelle"]) . "</td>";
                        echo "<td>" . htmlspecialchars($row["prixU"]) . "</td>";
                        echo "<td>" . htmlspecialchars($row["quantite"]) . "</td>";
                        echo "<td>" . htmlspecialchars($row["prixt"]) . "</td>";
                        echo "<td class='checkbox-column'><input type='checkbox' name='modif[]' value='" . htmlspecialchars($row['refCommande']) . "'></td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='7'>Aucune commande</td></tr>";
                }
                ?>
            </tbody>
        </table>
        <button type="submit" name="modifier">MODIFIER</button>
    </form>
</body>
</html>