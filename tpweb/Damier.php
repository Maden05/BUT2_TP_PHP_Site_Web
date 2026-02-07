<?php

echo "<fieldset>
<form method='POST' action=''>
<label>Ligne</label>
<input type='number' name='ligne' placeholder='Ligne'>
<label>Colonne</label>
<input type='number' name='colonne' placeholder='Colonne'>
<label>Couleur_Ligne</label>
<input type='color' name='color' placeholder='Couleur'>
<label>Couleur_Colonne</label>
<input type='color' name='color' placeholder='Couleur'>



<button type='submit' name='ok' value='ok'>Envoyer</button>
</fieldset>
</form>";




echo "<table>";
for($i = 1; $i <= 10; $i++) {
    echo "<tr>";
    for ($j = 1; $j <= 10; $j++) {
        if (($i+$j) % 2 ==0){
            echo "<td style='background-color: lightskyblue; width : 20px'>&nbsp;</td>";
        }
        else{
            echo "<td style='background-color: mediumpurple; width : 20px'>&nbsp;</td>
";
        }
    }
    echo "</tr>";
}
echo "</table>";
