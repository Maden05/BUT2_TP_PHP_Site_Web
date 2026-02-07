<?php
session_start();
require("functions/fun_authentication.php");
include("vues/header.html");
echo "<title>accueil</title></head>";

verif_authentication();

echo "<main>";
echo "<div class='titre'>";
echo "<h2>Bienvenue sur le site des Travaux Pratiques PHP</h2>";
if (isset($_GET['auth'])){
    echo "<p>Vous êtes déjà authentifié</p>";
}
echo "</div>";
echo"</main>";

include("vues/footer.html");
