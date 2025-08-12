<?php
$personas = [
    [ "nombre" => "Néstor",  "ciudad" => "Mosquera", "pais" => "Colombia",  
      "lenguaje" => "PHP", "colorFavorito" => "Azul" ],
    [ "nombre" => "Felipe",  "ciudad" => "Madrid", "pais" => "España", 
      "lenguaje" => "JavaScript", "colorFavorito" => "Rojo" ],
    [ "nombre" => "Danna",  "ciudad" => "Funza", "pais" => "Colombia", 
      "lenguaje" => "Python", "colorFavorito" => "Verde" ],
    [ "nombre" => "Laura",  "ciudad" => "Bogotá", "pais" => "Colombia", 
      "lenguaje" => "Java", "colorFavorito" => "Amarillo" ],
    [ "nombre" => "Andrés",  "ciudad" => "Cali",  "pais" => "Colombia", 
      "lenguaje" => "C#",  "colorFavorito" =>  "negro"],
    [ "nombre" => "danna",  "ciudad" => "Funza", "pais" => "Colombia", ] ,
];

foreach ($personas as $persona) {
    echo "Nombre: " . $persona["nombre"] . "\n";
    echo "edad: " . $persona["edad"] . "\n"; 
    echo " ciudad: " . $persona["ciudad"] . "\n";
    echo "pais: " . $persona["pais"] . "\n";
    echo "lenguaje: " . $persona["lengiaje"] . "\n";
    echo "color favorito: " . $persona["colorFavorito"] . "\n";
    echo "------------------------\n";
 
}
?>