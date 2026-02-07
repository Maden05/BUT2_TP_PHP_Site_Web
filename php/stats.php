<?php
session_start();
require("functions/fun_authentication.php");
include("vues/header.html");
echo "<title>statistiques</title></head>";

verif_authentication();

require_once("functions/lesfonctions.php");

$notes=array(10,12,8,12,4,12,13);
$coefs=array(1,2,3,1,3,4,1);


echo "<h2>statistiques basiques</h2>";
echo "<main>";

echo "<div>";
echo "<table class='datastats'>";
echo "<tr><th>Notes</th>";
foreach($notes as $note){
    echo "<td>".$note."</td>";
}
echo "</tr>";
echo "<tr><th>Coefficients</th>";
foreach($coefs as $coef){
    echo "<td>".$coef."</td>";
}
echo "</tr>";
echo "</table>";
echo "</div>";

echo "<div class='formstats'>";
echo "<form action='stats.php' method='post'>
<label>Choix de la fonction statitique</label>
<select name='fonction'>
<option value='1'>Moyenne</option>
<option value='2'>Variance</option>
<option value='3'>Ecart-type</option>
</select>
<button type='submit'>Calculer</button>
</form>";


if (isset($_POST['fonction'])){
    $fonction=$_POST['fonction'];
    switch($fonction){
        case 1:{
        echo "<p> La moyenne est : ".moyenne($notes,$coefs)."</p>";
        break;
        }
        case 2:{
            echo "<p> La variance est : ".variance($notes,$coefs)."</p>";
            break;
        }
        case 3:{
            echo "<p> L'écart type est : ".ecarttype($notes,$coefs)."</p>";
            break;
        }
        default:{
            break;
        }
    }
    $_POST=array();
}
echo "</div>";
echo "</main>";
include("vues/footer.html");
