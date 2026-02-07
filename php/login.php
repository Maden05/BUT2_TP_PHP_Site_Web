<?php
session_start();
$j = random_int(0, 9);
setcookie("alea",md5($j),time()+86400);
header("samesite: None");
require_once("functions/fun_authentication.php");
if (isset($_SESSION["login"]) && $_SESSION["login"]) {
    header("location: accueil.php?auth");
    exit(0);
}
require_once("functions/fun_authentication.php");
include("vues/header.html");
echo "<title>login</title></head>";
include("vues/barnav.html");


echo "<main>";

echo "<fieldset class='fieldset'><legend class='legend'>authentification</legend>
<form class='formlogin' action='controler/actionlogin.php' method='post'>

<label for='login'>identifiant</label>
<input type='text' name='login' placeholder='identifiant' id='login'>

<label for='password'>mot de passe :</label>
<input type='password' name='password' placeholder='mot de passe' id='password'>";
alea($j);
echo "
<label for='alea'>captcha</label>
<input type='number' name='alea'  id='alea'>
<button type='submit' name='ok' value='Valider'>Valider</button>
";

if (isset($_GET['error'])) {
    echo "<p class='perror'>vous avez une erreur sur la saisie de vos identifiants</p>";
}

echo "</form>";
echo "</fieldset>";




echo "</main>";


include("vues/footer.html");