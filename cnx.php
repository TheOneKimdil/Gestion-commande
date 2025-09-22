<?php
    $SERVER="localhost";
    $USER="root";
    $PASSWORD="";
    $BD="gestion-commandes";
    $cnx= new mysqli( $SERVER , $USER , $PASSWORD , $BD );
    if($cnx->connect_error) {
        die("Probleme de connexion");
    }

?>