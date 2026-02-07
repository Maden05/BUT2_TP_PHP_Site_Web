<?php

echo "<fieldset>
<form method='POST' action=''>
    <label>Ligne</label>
    <input type='number' name='ligne' placeholder='Ligne' min='1' required>
    <label>Colonne</label>
    <input type='number' name='colonne' placeholder='Colonne' min='1' required>
    <label>Couleur des lignes</label>
    <input type='color' name='color_ligne' required>
    <label>Couleur des colonnes</label>
    <input type='color' name='color_colonne' required>
    <button type='submit' name='ok' value='ok'>Envoyer</button>
</form>
</fieldset>";

// Vérifier si tout les paramètre ont été remplis
if (isset($_POST['ok'])) {
    // Récupérer les valeurs soumises
    $nbLignes = (int)$_POST['ligne'];
    $nbColonnes = (int)$_POST['colonne'];
    $couleurLignes = $_POST['color_ligne'];
    $couleurColonnes = $_POST['color_colonne'];

    echo "<table>";

    // Générer le tableau en fonction des paramètres
    for ($i = 1; $i <= $nbLignes; $i++) {
        echo "<tr>";
        for ($j = 1; $j <= $nbColonnes; $j++) {
            // Appliquer la couleur en fonction des conditions (alternance)
            if (($i + $j) % 2 == 0) {
                echo "<td style='background-color: $couleurLignes; width: 20px'>&nbsp;</td>";
            } else {
                echo "<td style='background-color: $couleurColonnes; width: 20px'>&nbsp;</td>";
            }
        }
        echo "</tr>";
    }
    echo "</table>";
}

