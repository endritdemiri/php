<?php

$emrat = array(array("Endrit","Demiri",17),
               array("Arlind","Demiri",17),
               array("Alban","Demiri",17)
                     );

    echo $emrat[1][0];

    for ($row = 0; $row < 3; $row++) {
    echo "<p>Emri: " . $emrat[$row][0] . " <br> Mbiemri: " . $emrat[$row][1] . " <br> Mosha: " . $emrat[$row][2] . "</p>";

    echo "<ul>";
    for ($col = 0; $col < 3; $col++) {
        echo "<li>" . $emrat[$row][$col] . "</li>";
    }
    echo "</ul>";
}



?>