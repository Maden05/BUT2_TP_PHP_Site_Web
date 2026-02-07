<?php
session_start();
if (isset($_SESSION["login"])) {
    if ($_SESSION["role"] === "admin") {



        echo "<h1>Bonjour. " . $_SESSION["role"] . "</h1>";
    } else {
        header("location: accueil.php");
        exit(0);
    }
} else {
    header("location: accueil.php");
    exit(0);
}
