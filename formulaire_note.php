<?php

require_once("function.php");

$x =array(12,10,8,10,2,4,10);
$n =array(1,2,1,3,1,2,4);

echo '<table border="1">';
echo '<tr>';
echo '<th>x</th>';
foreach ($x as $value) {
    echo '<td>'.$value.'</td>';
}
echo '</tr>';

echo '<tr>';
echo '<th>n</th>';
foreach ($n as $value) {
    echo '<td>'.$value.'</td>';
}
echo '</tr>';
echo '</table>';


$message="";
if(isset($_GET["error"])){
    $message="erreur d'identifiant ou de MDP";
}

echo "
<form method='POST' action='function.php' xmlns=\"http://www.w3.org/1999/html\">
<label>Moyenne ou Variance</label>
<select name='slection' >
<option selected='selected'>Moyenne</option>
<option selected='selected'>Variance</option>
</select>
<button type='submit'name='ok' value='ok'>Ok</button>


</form>
<p class='message'>$message</p>


";
