<?php
 // Etapas del torneo
echo "¿Ganó en cuartos de final? (1 = sí, 0 = no): ";
$cuartos = trim(fgets(STDIN));

if ($cuartos == 1) {
    echo "Clasificaste a a semifinales ✅\n";

    echo "¿Ganó en semifinales? (1 = sí, 0 = no): ";
    $semifinal = trim(fgets(STDIN));

    if ($semifinal == 1) {
        echo "Clasificaste a la final 🏆\n";

        echo "¿Ganó la final? (1 = sí, 0 = no): ";
        $final = trim(fgets(STDIN));

        if ($final == 1) {
            echo "¡Eres el campeon, FELICIDADES 🎉\n";
        } else {
            echo "QUEDAS SUB CAMPEON \n";
        }

    } else {
        echo "FUISTE ELIMINADO DE LAS SEMIFIAN\n";
    }

} else {
    echo "Fue eliminado en cuartos de final ❌\n";
}
?>
