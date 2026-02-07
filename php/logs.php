<?php
session_start();
require("functions/fun_authentication.php");
include("vues/header.html");
echo "<title>journal</title></head>";
verif_authentication();

$affiche=false;

echo "<main>";
$file="ressources/journal.csv";
if (file_exists($file)) {
    $fp=fopen($file,"r");
    $affiche =true;
}
else {
    echo "<p>Le fichier n'a pas encore été créé</p>";
}

if($affiche){
    echo "<table class='notes'>";
    echo "<tr>";
    echo "<th>Login</th>";
    echo "<th>Mot de passe</th>";
    echo "<th>heure</th>";
    echo "<th>adresse IP</th>";
    echo "</tr>";
    while($res=fgetcsv($fp,1024,",")){
        echo "<tr>";
        foreach($res as $key=>$value){
            echo "<td>".$value."</td>";
        }
        echo "</tr>";
    }
    echo "</table>";
}
echo "</main>";

include("vues/footer.html");