<?php
// media7.php - Programa principal: recoge el formulario, juega la ronda y calcula todo.
require_once 'media7fun.php';

$error = '';
try {
    $datos = validarDatos($_POST);                                   // 1. validar (o Exception)
    $jugadores = repartirCartas($datos['jugadores'], $datos['cartas']); // 2. repartir
    foreach ($jugadores as $i => $j) {                               // 3. puntos de cada uno
        $jugadores[$i]['puntos'] = calcularPuntos($j['cartas']);
    }
    $ganadores = obtenerGanadores($jugadores);                       // 4. ganadores
    $premio = calcularPremio($datos['apuesta'], $ganadores);         // 5. premio
    $fichero = guardarFichero($jugadores, $ganadores, $premio);      // 6. fichero .txt

    $nombresGanadores = [];
    foreach ($ganadores['indices'] as $i) {
        $nombresGanadores[] = $jugadores[$i]['nombre'];
    }
} catch (Exception $e) {
    $error = $e->getMessage();
}
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Resultado de la partida — Siete y Media</title>
<style>
*{box-sizing:border-box}body{margin:0;background:#f2f6f8;color:#172c42;font-family:Arial,Helvetica,sans-serif}
.shell{max-width:1100px;margin:28px auto;padding:0 20px}.banner{background:linear-gradient(115deg,#075c48,#0c8c6b);color:#fff;padding:25px 30px;border-radius:15px 15px 0 0}.banner h1{margin:0 0 6px;font-size:30px}.banner p{margin:0;opacity:.9}
.panel{background:white;border:1px solid #dbe5eb;border-radius:13px;box-shadow:0 8px 24px #142c3a10;padding:24px;margin:20px 0}.panel h2{margin:0 0 19px;font-size:21px;color:#075c48}.notice{padding:17px 20px;border:1px solid #a8dec1;background:#eaf9f0;color:#08633b;border-radius:10px;font-size:19px;font-weight:bold;margin-bottom:16px}.notice.bad{background:#fff6e9;border-color:#eed4a4;color:#8d4b12}
.score{width:100%;border-collapse:collapse;font-size:15px}.score th{background:#e9f2f5;color:#143d50;text-align:left;padding:12px}.score td{border-bottom:1px solid #e3ebf0;padding:12px;vertical-align:middle}.score tr.win{background:#edfaf2}.cards{display:flex;gap:5px;flex-wrap:wrap}.playing{width:43px;height:62px;border:1px solid #cbd5dc;border-radius:6px;background:white;display:flex;flex-direction:column;align-items:center;justify-content:center;box-shadow:0 2px 4px #0001;font-weight:bold;font-size:17px}.red{color:#d12c3b}.black{color:#1e2c38}.playing span{font-size:22px}.total{font-weight:bold;color:#086b45}.file{margin-top:15px;background:#f5f8fa;border:1px solid #dce5ea;border-radius:9px;padding:15px}.file strong{display:block;margin-bottom:10px}.file pre{font-size:13px;line-height:1.55;margin:0;white-space:pre-wrap;font-family:Consolas,monospace}.back{display:inline-block;text-decoration:none;border-radius:7px;background:#07845e;color:white;padding:12px 20px;font-weight:bold}.tablewrap{overflow-x:auto}
</style>
</head>

<body>
<main class="shell">
<header class="banner"><h1>🂡 Juego de las Siete y Media</h1><p>Reto 2.2 · Resultado de la partida</p></header>
<section class="panel">

<?php if ($error !== '') { ?>

    <div class="notice bad">Error: <?= htmlspecialchars($error) ?></div>

<?php } else { ?>

    <h2>Cartas y puntuaciones</h2>
    <div class="tablewrap">
    <table class="score">
        <tr><th>Jugador</th><th>Cartas</th><th>Puntos</th></tr>
        <?php foreach ($jugadores as $i => $j) { ?>
        <tr class="<?= in_array($i, $ganadores['indices']) ? 'win' : '' ?>">
            <td><?= htmlspecialchars($j['nombre']) ?></td>
            <td><div class="cards">
                <?php foreach ($j['cartas'] as $carta) { echo dibujarCarta($carta); } ?>
            </div></td>
            <td class="total"><?= $j['puntos'] ?><?= $j['puntos'] > 7.5 ? ' (se pasa)' : '' ?></td>
        </tr>
        <?php } ?>
    </table>
    </div>

    <h2 style="margin-top:25px">Ganadores y premio</h2>
    <?php if (count($ganadores['indices']) == 0) { ?>
        <div class="notice bad">Nadie gana: todos se pasan de 7,5. La apuesta (<?= $premio['bote'] ?> €) pasa a ser bote.</div>
    <?php } else { ?>
        <div class="notice">
            Ganador/es: <?= htmlspecialchars(implode(', ', $nombresGanadores)) ?> con <?= $ganadores['puntos'] ?> puntos<br>
            Premio: <?= $premio['porcentaje'] ?>% de la apuesta = <?= $premio['total'] ?> € · Cada ganador cobra <?= $premio['porGanador'] ?> €
        </div>
    <?php } ?>

    <h2 style="margin-top:25px">Fichero generado</h2>
    <div class="file">
        <strong><?= htmlspecialchars($fichero['nombre']) ?></strong>
        <pre><?= htmlspecialchars($fichero['contenido']) ?></pre>
    </div>

<?php } ?>

<p style="margin-top:22px"><a class="back" href="media7.html">← Volver al formulario</a></p>
</section>
</main>
</body>
</html>
