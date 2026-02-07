<?php
session_start();
require_once("functions/lesfonctions.php");
require("functions/fun_authentication.php");
include("vues/header.html");
echo "<title>damier</title></head>";
verif_authentication();


echo "<h2>Damier classique de 10 sur 10</h2>";
echo "<main>";
damier(10, 10);
echo "</main>";

include("vues/footer.html");
