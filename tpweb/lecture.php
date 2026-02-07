<?php
require_once("function.php");
echo "<style>
table,td,th{
border: 1px solid lightpink;    
border-collapse: collapse;   
}
td, th{
padding: 8px;
}
</style>";

$file="data.csv";

$fp = fopen($file, 'r');

echo'<table>';
$resultat=fgetcsv($fp, 1024, ','); // Lecture de la premiere ligne
echo"<tr>";
foreach($resultat as $value){
    echo"<th>$value</th>";
}
echo "</tr>";


while($resultat = fgetcsv($fp,1024,",")) { // Lecture de table
    echo"<tr>";
    foreach($resultat as $value){
        echo"<td>$value</td>";
    }
    echo "</tr>";
};
echo "</table>";

fclose($fp);


$data=array("roro","roro", 789, "A");
$fp=fopen($file, 'a');
fputcsv($fp, $data);
fclose($fp);


// Consigne : Stocker dans un fichier csv le login, le mdp, date, adresse ip










//display($resultat);
//while($resulat = fgets($fp, 1024)){
//  display($resulat);
//  echo"-----";

fclose($fp);

//display($resultat);