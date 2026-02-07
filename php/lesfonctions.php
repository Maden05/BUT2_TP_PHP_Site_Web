<?php
function damier($ligne,$colonne){
    echo "<table class='damier'>";
    for ($i = 1; $i <= $ligne; $i++) {
        echo "<tr>";
        for ($j = 1; $j <= $colonne; $j++) {
            if (($i+$j) % 2 ==0){
                echo "<td class='noir'>&nbsp;</td>";
            } else {
                echo "<td class='blanc'>&nbsp;</td>";
            }
        }
        echo "</tr>";
    }
    echo "</table>";
}

function damier2($ligne,$colonne,$col1){
    echo "<style>
    .couleur {
     background-color: $col1;
     width: 20px;
     height: 20px;
    }
</style>";
    echo "<table class='damier'>";
    for ($i = 1; $i <= $ligne; $i++) {
        echo "<tr>";
        for ($j = 1; $j <= $colonne; $j++) {
            if (($i+$j) % 2 ==0){
                echo "<td class='couleur'>&nbsp;</td>";
            } else {
                echo "<td class='blanc'>&nbsp;</td>";
            }
        }
        echo "</tr>";
    }
    echo "</table>";
}

function tableau($file){
    if (file_exists($file)){
        $fp=fopen($file,"r");
        echo "<table class='notes'>";
        $res=fgetcsv($fp,1024,",");
        echo "<tr>";
        foreach($res as $valeur){
            echo "<th>".$valeur."</th>";
        }
        echo "</tr>";
        while ($res=fgetcsv($fp,1024,",")){
            echo "<tr>";
            foreach($res as $valeur){
                echo "<td>".$valeur."</td>";
            }
            echo "</tr>";
        }
        echo "</table>";
    } else {
        header("Location: notes.php?error");
    }

}

function moyenne($x,$n){
    (count($x)!=count($n)?exit:0);
    $s1=array_sum($n);
    $s2=0;
    for($i=0;$i<count($x);$i++) {
    $s2+=$x[$i]*$n[$i];
    }
    return($s2/$s1);
}

function carre($a){
    return ($a*$a);
}
function variance($x,$n){
    return(moyenne(array_map('carre',$x),$n)-pow(moyenne($x,$n),2));
}

function ecarttype($x,$n){
    return(sqrt(variance($x,$n)));
}