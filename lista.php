<?php
$lista = [ 
    "Manzana", "Banano", "Pera", "Uva", "Fresa",
    "Sandía", "Melón", "Piña", "Naranja", "Limón",
    "Papaya", "Mango", "Kiwi", "Mandarina", "Durazno",
    "Cereza", "Ciruela", "Guayaba", "Tamarindo", "Coco"
];

// Mostrar los elementos
foreach ($lista as $indice => $fruta) {
    echo ($indice + 1) . ". " . $fruta . "\n";
}
?>
