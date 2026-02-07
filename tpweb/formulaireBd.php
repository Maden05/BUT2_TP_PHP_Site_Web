<?php

require_once ("fonctions.php");

echo "<fieldset>
<form method='POST' action=' '>
<label>Login :</label>
<input type='text' name='login' placeholder='Login'>
<label>Password :</label>
<input type='password' name='password' placeholder='Password'>
<button type='submit' name='ok' value='ok'>Afficher</button>
</fieldset>
</form>";

echo "<style>
table,td{
border: 1px solid red;
border-collapse: collapse;
}
td{
padding: 10px;
}
</style>";

$cnx=mysqli_connect("localhost","root","");
$bd=mysqli_select_db($cnx,"auth");
$table="users";

if (isset($_POST['login'],$_POST['password'])) {
    $login = $_POST['login'];
    $password = $_POST['password'];
//    $sql = "SELECT * FROM $table WHERE login? AND password?";

//    $stmt = mysqli_stmt_init($cnx, $sql);

    if($login=='admin' && $password=='admin'){

        $sql="SELECT * FROM $table";
        $result=mysqli_query($cnx,$sql);

        echo"<table>";
        while($ligne=mysqli_fetch_row($result)){
            echo"<tr>";
            foreach ($ligne as $val){
                echo"<td>$val</td>";
            }
            echo"</tr>";
        }
        echo "</table>";

    }
    else {
        $sqlInser="INSERT INTO $table (login, password) VALUES ('$login', '$password')";
        mysqli_query($cnx,$sqlInser);
    }
}


mysqli_close($cnx);