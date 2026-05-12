<?php

// RETO A - Sistema de Acceso

$edad = 20;
$tieneEntrada = true;

if ($edad >= 18) {

    if ($tieneEntrada == true) {
        echo "¡Bienvenido! <br>";
    } else {
        echo "Acceso denegado: Se requiere entrada <br>";
    }

} else {
    echo "Acceso denegado: Menor de edad <br>";
}


// RETO B - Categorización de Jugadores

$puntaje = 2;

switch ($puntaje) {

    case 1:
        echo "Principiante";
        break;

    case 2:
        echo "Pro";
        break;

    case 3:
        echo "Maestro";
        break;

    default:
        echo "Puntaje no válido";
}

?>