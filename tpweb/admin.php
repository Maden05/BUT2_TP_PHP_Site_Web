<?php
session_start();
if (isset($_SESSION["login"]) && $_SESSION["login"] == "admin"){
    echo "bonjour admin";
    echo "<style>
table,td,th{
border: 1px solid lightpink;    
border-collapse: collapse;   
}
td, th{
padding: 8px;
}
</style>";

    $file='data.csv';
    $fp=fopen($file,'r');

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


    echo "<form action='logout.php' method='post'>
    <button name 'logout' value= 'logout'>logout</button>
</form>";}

    else{
        header("location:formulaire.php?error=1");

}


