<?php

function moyenne($x,$n){
    $var = 0;
    for ($i=0; $i < $n; $i++) {
        $var = $var + $x;
    }
    return $var;
}

function display($a){
    echo "<pre>";
    print_r($a);
    echo "</pre>";
}
