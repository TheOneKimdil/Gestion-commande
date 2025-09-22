<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <link rel="stylesheet" href="login.css">
    <form method="POST" action="afficherlc.php">
        <fieldset>
        <legend>Login : </legend>
        <table>
            <tr>
                <td>Mail : </td>
                <td><input type="email" id="email" name="email" placeholder="Entrer l'email "></td>
            </tr>
            <tr>
                <td>Motde passe : </td>
                <td><input type="password" id="psw" name="psw" placeholder="Entrer le mot de passe "></td>
            </tr>
        </table>
        <button type="submit" >Valider</button>
        </fieldset>
    </form>
    <?php
    session_start();

    include("cnx.php");

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $Email = $_POST['email'];
        $mdp = $_POST['psw'];
        $sql = "select idc from client WHERE email = '$Email' AND mdp = '$mdp' ";
        $result=$cnx->query($sql);
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $_SESSION["idclient"] = $row["idc"];
            header("Location: afficherlc.php");
            exit;
        } else {
            echo "<p style='color:red;'>Email ou mot de passe incorrect.</p>";
        }
    }

    ?>
</body>
</html>