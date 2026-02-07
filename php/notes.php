<?php
session_start();
require("functions/fun_authentication.php");
include("vues/header.html");
echo "<title>notes</title></head>";
verif_authentication();

require_once("functions/lesfonctions.php");
echo "<h2>Notes</h2>";
echo "<main>";
tableau("ressources/notes.csv");
echo"</main>";

include("vues/footer.html");
