<?php
session_start();
require("functions/fun_authentication.php");
require("functions/lesfonctions.php");
include("vues/header.html");
echo "<title>damier2</title></head>";
verif_authentication();


echo "<main>";
echo "<div class='formulaire'>";
echo "<form class='formdamier' action='controler/actiondamier.php' method='post'>
<label for='li'>nombre de ligne : </label><input type='number' name='ligne' placeholder='nbre de ligne' id='li'>
<label for='col'>nombre de colonne : </label><input type='number' name='colonne' placeholder='nbre de colonne' id='col'> 
<label for='couleur'>couleur : </label><input type='color' name='couleur' placeholder='couleur' id='couleur'> 
<button type='submit' name='ok' value='Envoyer'>Envoyer</button>
</form>";
echo "</div>";

echo "<div class='affichage'>";
echo "<h2>Dessin du damier</h2>";
if(isset($_GET['couleur']) & !empty($_GET['couleur'])){
   $li=$_GET['ligne'];
   $col=$_GET['colonne'];
   $color="#".$_GET['couleur'];
    damier2($li,$col,$color);
} else{
    echo "rien";
}
echo "</div>";

echo"</main>";

include("vues/footer.html");
