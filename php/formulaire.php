<?php

echo "<style>
form {
display:flex;
flex-direction:column;
width:400px;
margin:auto;}

input{
height:1.0cm;
margin-bottom: 1.5cm;}

fieldset {
margin:auto;
max-width:4cm;
border-radius:6px;
}
</style>";

echo "<fieldset><legend>authentification</legend><form method='post' action=''>
<label>Login</label>
<input type='text' name='login' placeholder='Login'>
<label>Password</label>
<input type='password' name='password' placeholder='password'>
<button type='submit' name='ok' value='OK'>Login</button>
</form></fieldset>";

if (isset($_POST['ok'])) {
    $login = $_POST['login'];
    $password =md5($_POST['password']);
    $sql = "SELECT * FROM users WHERE login=? AND mdp=?";
    $cnx = mysqli_connect('localhost','root','');
    $db=mysqli_select_db($cnx,'auth');

    $stmt=mysqli_prepare($cnx,$sql);
    mysqli_stmt_bind_param($stmt,"ss",$login,$password);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    print_r($result);
    if (mysqli_num_rows($result)==1) {
        echo "OK";
    }else {
        echo "KO";
    }
}

