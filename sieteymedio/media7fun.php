<?php
// ---------- FUNCIONES ----------
function crearBaraja() {
    $palos = ['corazones', 'diamantes', 'treboles', 'picas'];
    $valores = ['A', '2', '3', '4', '5', '6', '7', 'J', 'Q', 'K'];
    $baraja = [];
    // TODO: dos foreach anidados y añadir cada carta con $baraja[] = ['palo' => ..., 'valor' => ...];
    return $baraja;
}

// ---------- PROGRAMA PRINCIPAL ----------
$baraja = crearBaraja();
shuffle($baraja);
echo count($baraja);   // debe salir 40
print_r($baraja[0]);