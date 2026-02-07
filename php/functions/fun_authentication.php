<?php

function verif_authentication(){
    if (isset($_SESSION['login']) && $_SESSION['login']){
        include("vues/barnav2.html");
    } else {
        include("vues/barnav.html");
    }
}

function record($file,$a,$b,$c,$d){
    file_exists($file)?$fp=fopen($file, "a"):$fp = fopen($file, "w");
    $data=array($a,md5($b),$c,$d);
    fputcsv($fp, $data);
    fclose($fp);
}

function alea($rnd){
    $num=range(0,9);
    shuffle($num);
    $i=0;
    echo "<table class='alea' role='presentation'>";
    echo "<tr>";
    foreach($num as $v){
        if ($i==5){
            echo "</tr><tr>";
        }
        if ($v!=$rnd ) {
            echo "<td style='border-radius: 8px; border: 1px solid firebrick; height: 30px'>".$v."</td>";
        }
        else {
            echo "<td style='border-radius: 8px; border: 1px solid firebrick; background-color:firebrick; color: white; height: 30px'>".$v."</td>";
        }
        $i=$i+1;
    }
    echo "</tr></table>";

}


