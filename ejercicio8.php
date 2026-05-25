<?php
$contador_pares = 0;
for ($i = 1; $i <= 100; $i++) {
    if ($i % 2 == 0) {
        $contador_pares++;
    }
}

echo "Entre 1 y 100 existen " . $contador_pares . " números pares.";
?>

