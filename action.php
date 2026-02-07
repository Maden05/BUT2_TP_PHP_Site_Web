<?php

if (isset($_POST['ok'],$_POST['login'],$_POST['password'])) {
    $login = $_POST['login'];
    $password = $_POST['password'];
    if ($login == "admin" && $password == "admin") {
        header('Location: admin.php');
    } else {
        header('Location: formulaire.php?error=1');
    }
}
    else{
        header('Location: formulaire.php?error=2');
    }