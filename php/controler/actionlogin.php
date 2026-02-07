<?php
require_once("../functions/fun_authentication.php");
if (isset($_POST['ok'])) {
    foreach ($_POST as $key => $value) {
        $$key = htmlspecialchars($value);
    }
    $file="../ressources/journal.csv";
    $ip=$_SERVER['REMOTE_ADDR'];
    record($file,$login,$password,date("H:i"),$ip);
    $cnx=mysqli_connect("localhost","root","");
        $bd=mysqli_select_db($cnx,"auth");
        $table="users";
        $mdp=md5($password);
        $sql="SELECT * from $table where login='".$login."' and mdp='".$mdp."'";
        $result=mysqli_query($cnx,$sql);
    if(mysqli_num_rows($result)==1){
            if (isset($_COOKIE['alea']) and $_COOKIE['alea']==md5($_POST['alea'])){
                session_start();
                $_SESSION["login"] = true;
                $_SESSION["id"] = $login;
                $_SESSION["password"] = md5($password);
                $_SESSION["role"] = $login;
                $_SESSION["ppp"] = $ip;
                $_SESSION["date"]=date("H:i:s");
                header("Location: ../accueil.php");}
            else{
                header("Location: ../login.php?error");
                exit(0);
            }
        } else {
            header("Location: ../login.php?error");
            exit(0);
        }
    } else {
        header("Location: ../login.php?error");
        exit(0);
    }

