<?php

echo "<table>";
for($i = 1; $i <= 10; $i++) {
    echo "<tr>";
    for ($j = 1; $j <= 5; $j++) {
        if ($i % 2 ==0){
            echo "<td style='background-color: lightskyblue; width : 20px'>&nbsp;</td>
<td style='background-color:mediumpurple; width : 20px'>&nbsp;</td>";
        }
        else{
            echo "<td style='background-color: mediumpurple; width : 20px'>&nbsp;</td>
<td style='background-color:lightskyblue; width : 20px'>&nbsp;</td>";
        }
    }
    echo "</tr>";

}
echo "</table>";
