<?php
// media7fun.php - Funciones del juego de las 7 y media

// 1) BARAJA: 40 cartas = 4 palos x 10 valores (baraja francesa sin 8 ni 9).
//    Cada carta es un array: ['palo' => 'picas', 'valor' => '5']
function crearBaraja() {
    $palos = ['corazones', 'diamantes', 'treboles', 'picas'];
    $valores = ['A', '2', '3', '4', '5', '6', '7', 'J', 'Q', 'K'];
    $baraja = [];
    foreach ($palos as $palo) {
        foreach ($valores as $valor) {
            $baraja[] = ['palo' => $palo, 'valor' => $valor];
        }
    }
    return $baraja;
}

// 2) VALIDACIÓN: si algo está mal lanza una Exception; si todo va bien
//    devuelve los datos ya limpios y convertidos al tipo correcto.
function validarDatos($post) {
    // Nombres de los 4 jugadores
    $jugadores = [];
    for ($i = 1; $i <= 4; $i++) {
        $nombre = trim($post["jugador$i"] ?? '');
        if ($nombre === '') {
            throw new Exception("El jugador $i no tiene nombre");
        }
        $jugadores[] = $nombre;
    }

    // Cartas por jugador: entero entre 1 y 10
    $cartas = $post['cartas'] ?? '';
    if (!is_numeric($cartas) || (int)$cartas != $cartas) {
        throw new Exception("Las cartas deben ser un número entero");
    }
    $cartas = (int)$cartas;
    if ($cartas < 1 || $cartas > 10) {
        throw new Exception("Las cartas deben estar entre 1 y 10");
    }

    // Apuesta: número mayor que 0
    $apuesta = $post['apuesta'] ?? '';
    if (!is_numeric($apuesta)) {
        throw new Exception("La apuesta debe ser un número");
    }
    $apuesta = (float)$apuesta;
    if ($apuesta <= 0) {
        throw new Exception("La apuesta debe ser mayor que 0");
    }

    return ['jugadores' => $jugadores, 'cartas' => $cartas, 'apuesta' => $apuesta];
}

// 3) REPARTO: baraja nueva y mezclada; cada jugador roba cartas con array_pop
//    (quita la última carta del mazo, así nunca se repite ninguna).
//    Devuelve una lista de jugadores: [['nombre' => ..., 'cartas' => [...]], ...]
//    (usamos una lista y no el nombre como clave, así dos jugadores con el
//    mismo nombre no se pisan).
function repartirCartas($nombres, $numCartas) {
    $baraja = crearBaraja();
    shuffle($baraja);
    $jugadores = [];
    foreach ($nombres as $nombre) {
        $mano = [];
        for ($i = 0; $i < $numCartas; $i++) {
            $mano[] = array_pop($baraja);
        }
        $jugadores[] = ['nombre' => $nombre, 'cartas' => $mano];
    }
    return $jugadores;
}

// 4) PUNTOS: A vale 1, J/Q/K valen 0,5 y el resto su número.
function valorCarta($valor) {
    if ($valor === 'A') {
        return 1;
    }
    if ($valor === 'J' || $valor === 'Q' || $valor === 'K') {
        return 0.5;
    }
    return (int)$valor;
}

function calcularPuntos($cartas) {
    $total = 0;
    foreach ($cartas as $carta) {
        $total += valorCarta($carta['valor']);
    }
    return $total;
}

// 5) GANADORES: los que tienen más puntos sin pasarse de 7,5 (puede haber empate).
//    Devuelve ['indices' => posiciones de los ganadores, 'puntos' => puntos ganadores].
//    Si todos se pasan: indices vacío y puntos null.
function obtenerGanadores($jugadores) {
    $maximo = null;
    foreach ($jugadores as $j) {
        if ($j['puntos'] <= 7.5 && ($maximo === null || $j['puntos'] > $maximo)) {
            $maximo = $j['puntos'];
        }
    }
    $indices = [];
    if ($maximo !== null) {
        foreach ($jugadores as $i => $j) {
            if ($j['puntos'] == $maximo) {
                $indices[] = $i;
            }
        }
    }
    return ['indices' => $indices, 'puntos' => $maximo];
}

// 6) PREMIO: 80% de la apuesta si hay un 7,5; si no, 50%. Se reparte a partes
//    iguales entre los ganadores. Sin ganadores, toda la apuesta es bote.
function calcularPremio($apuesta, $ganadores) {
    $numGanadores = count($ganadores['indices']);
    if ($numGanadores == 0) {
        return ['porcentaje' => 0, 'total' => 0, 'porGanador' => 0, 'bote' => $apuesta];
    }
    $porcentaje = ($ganadores['puntos'] == 7.5) ? 80 : 50;
    $total = round($apuesta * $porcentaje / 100, 2);
    $porGanador = round($total / $numGanadores, 2);
    return ['porcentaje' => $porcentaje, 'total' => $total, 'porGanador' => $porGanador, 'bote' => 0];
}

// 7) FICHERO: apuestas_ddmmaahhmiss.txt con una línea por jugador
//    (Iniciales#Puntos#ImporteGanado) y una última línea de totales.
function iniciales($nombre) {
    $resultado = '';
    foreach (explode(' ', $nombre) as $palabra) {
        if ($palabra !== '') {
            preg_match('/./u', $palabra, $letra);   // primera letra (vale también con tildes)
            $resultado .= $letra[0];
        }
    }
    return $resultado;
}

function guardarFichero($jugadores, $ganadores, $premio) {
    $nombreFichero = 'apuestas_' . date('dmyHis') . '.txt';
    $lineas = [];
    foreach ($jugadores as $i => $j) {
        $ganado = in_array($i, $ganadores['indices']) ? $premio['porGanador'] : 0;
        $lineas[] = iniciales($j['nombre']) . '#' . $j['puntos'] . '#' . $ganado;
    }
    $lineas[] = 'TOTAL PREMIOS#' . count($ganadores['indices']) . '#' . $premio['total'];
    $contenido = implode(PHP_EOL, $lineas);
    file_put_contents(__DIR__ . '/' . $nombreFichero, $contenido . PHP_EOL);
    return ['nombre' => $nombreFichero, 'contenido' => $contenido];
}

// 8) VISTA: dibuja una carta con las clases CSS de la plantilla (.playing, .red, .black)
function dibujarCarta($carta) {
    $simbolos = ['corazones' => '♥', 'diamantes' => '♦', 'treboles' => '♣', 'picas' => '♠'];
    $color = ($carta['palo'] == 'corazones' || $carta['palo'] == 'diamantes') ? 'red' : 'black';
    return "<div class='playing $color'>{$carta['valor']}<span>{$simbolos[$carta['palo']]}</span></div>";
}
