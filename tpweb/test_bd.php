<?php
function display($a){
    echo "<pre>";
    print_r($a);
    echo "</pre>";

}


echo "<style>
table, td{
border: 1px solid black;
border-collapse: collapse;
}
td{
padding : 10px;
}
</style>";

echo "
<form method='POST' action=''>
<label>Nom</label>
<input type='text' name='nom' placeholder='Nom'>
<label>Prénom</label>
<input type='text' name='prenom' placeholder='Prénom'>
<button type='submit' name='ok' value='ok'>Valider</button>
</form>
";

$cnx = mysqli_connect("localhost", "root", "");
$bd = mysqli_select_db($cnx, "client");
$table = "users";
$sql = "SELECT * FROM $table";
$result = mysqli_query($cnx, $sql);


if (isset($_POST['ok'], $_POST['nom'], $_POST['prenom'])) {
    // Récupérer les valeurs soumises
    $nom =$_POST['nom'];
    if (filter_var($nom, FILTER_VALIDATE_EMAIL)) {
        echo "ok";

    };
    $prenom =$_POST['prenom'];
    $insert = "INSERT INTO client.users(nom, prenom) VALUES ('$nom', '$prenom')";
    mysqli_query($cnx, $insert);
    if(mysqli_affected_rows($cnx)==1){
        echo "<p> Enregistrer</p>";

    } else {
        echo "<p>Erreur</p>";
    }
    //display($nom);
    //display($prenom);


    echo "<table border='1'>";
    while ($ligne = mysqli_fetch_row($result)) {
        echo "<str>";
        foreach ($ligne as $val) {
            echo "<td>$val</td>";
        }
        echo "</tr>";
    };
    echo "</table>";


    mysqli_close($cnx);
}

//echo mysqli_get_host_info($cnx);
//echo "<br>";
//echo mysqli_get_server_info($cnx);




