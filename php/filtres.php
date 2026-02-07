<?php
session_start();
require_once("functions/lesfonctions.php");
require("functions/fun_authentication.php");
include("vues/header.html");
echo "<title>filtres</title></head>";
verif_authentication();



$qqsfiltres=array("FILTER_VALIDATE_INT" => FILTER_VALIDATE_INT,
    "FILTER_VALIDATE_FLOAT" =>FILTER_VALIDATE_FLOAT,
    "FILTER_VALIDATE_EMAIL"=> FILTER_VALIDATE_EMAIL,
    "FILTER_SANITIZE_SPECIAL_CHARS"=> FILTER_SANITIZE_SPECIAL_CHARS,);

echo "<h2>Quelques filtres</h2>";
echo "<main>";
echo "<div class='intro'>";
echo "<p>Cette extension permet de filtrer et valider des données
, notamment celles provenant de la saisie des utilisateurs.
Chaque filtre est défini par : </p>
<ul>
<li>un numéro (identifiant)</li>
 <li>un nom </li>
 <li>et éventuellement des options et des indicateurs qui précisent le comportement du filtre.</li>
</ul>
 <p>Chaque option est définie par un nom qui est utilisé comme <strong>clé</strong> dans <strong>un tableau associatif</strong></p>
 <p>Chaque indicateur est défini par une constante ; pour spécifier plusieurs indicateurs, il suffit de sommer les constantes correspondantes.
</p>";
echo "</div>";

echo "<div class='resultat'>";
echo "<form class='formfiltre' action='' method='post'>
<label for='input'>Zone de saisie</label>
<input id='input' name='saisie' type='text'>
<label for='filtre'>Choix du filtre</label>
<select name='filtre' id='filtre'>";
 foreach($qqsfiltres as $key => $filtre){
     echo "<option value='".$key."'>".$key."</option>";
 }
 echo "   
</select>
<button type='submit'>Filtrer</button>
</form>";

 if (isset($_POST["saisie"])){
     $saisie=$_POST["saisie"];
     $key=$_POST["filtre"];
     echo "<h2>Résultats</h2>";
     if (filter_var($saisie,$qqsfiltres[$key])) {
         echo "<p>" . filter_var($saisie, $qqsfiltres[$key]) . "</p>";
     } else {
         echo "<p>FAUX</p>";
     }
 }
echo "</div>";
echo "</main>";
include("vues/footer.html");
