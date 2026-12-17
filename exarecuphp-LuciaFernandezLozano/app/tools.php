<?php
declare(strict_types=1);

// Devuelve una cadena con tantas estrellas ⭐ como indique $num
function mostrarCategoria(int $num): string {
    $num = max(0, min(5, $num));
    return str_repeat("⭐", $num);
}

// Muestra Últimas habitaciones si el número de habitaciones en menos que 5
// dispoble en caso contrario
function estadoDisponibilidad(int $hab): string {
    return  ($hab < 5) ? 'Ultimas habitaciones' : 'Disponible';
}