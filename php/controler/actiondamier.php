<?php
if (isset($_POST['ok']) & $_POST['ok']=='Envoyer'){
    if(isset($_POST['ligne'],$_POST['colonne'])){
        $ligne = $_POST['ligne'];
        $colonne = $_POST['colonne'];
        $couleur = substr($_POST['couleur'],1,6);

        if ($ligne>0 & $colonne>0){
           header("Location: ../damier2.php?ligne=".$ligne."&colonne=".$colonne."&couleur=".$couleur);
        } else {
            header('Location: ../damier2.php');
    }
}
} else {
    header('Location: ../accueil.php');
}
