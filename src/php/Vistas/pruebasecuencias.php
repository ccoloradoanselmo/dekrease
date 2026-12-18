<?php
/**
 * test_secuencias.php
 * Script de prueba para MSecuencias::cogerSecuencia()
 */

require_once __DIR__.'/../Modelos/MSecuencias.php'; // ajusta la ruta a tu clase

// ------------------------------------------------------------
// Parámetros de prueba (cámbialos según necesites)
// ------------------------------------------------------------
$nJornada = 1;
$puntos   = 5;

// ------------------------------------------------------------
// Ejecutar la consulta
// ------------------------------------------------------------
$modelo = new MSecuencias();
$resultado = $modelo->cogerSecuencia($nJornada, $puntos);

// ------------------------------------------------------------
// Validar resultado
// ------------------------------------------------------------
if (!$resultado) {
    die("❌ Error en la consulta: " . $modelo->conx->error);
}

if ($resultado->num_rows === 0) {
    echo "⚠️ No se encontraron secuencias para jornada=$nJornada y puntos=$puntos.<br>";
    exit;
}

// ------------------------------------------------------------
// Recoger todas las filas
// ------------------------------------------------------------
$filas = [];
while ($fila = $resultado->fetch_assoc()) {
    $filas[] = $fila;
}

// ------------------------------------------------------------
// Mostrar resultados
// ------------------------------------------------------------
echo "<h1>Resultado de cogerSecuencia(jornada=$nJornada, puntos=$puntos)</h1>";
echo "<p><strong>Total de filas:</strong> " . count($filas) . "</p>";

// Columnas esperadas (según el JOIN)
$columnas = [
    'idSecuencia',
    'descripcion',
    'inicioRango',
    'finRango',
    'jornada',
    'idDialogo',
    'textoDialogo',
    'orden',
    'imagen'
];

echo "<table border='1' cellpadding='6' cellspacing='0' style='border-collapse:collapse;font-family:monospace;font-size:12px;'>";
echo "<thead style='background:#333;color:#fff;'>";
echo "<tr>";
foreach ($columnas as $col) {
    echo "<th>$col</th>";
}
echo "</tr>";
echo "</thead><tbody>";

foreach ($filas as $i => $fila) {
    $bg = ($i % 2 === 0) ? '#f9f9f9' : '#ffffff';
    echo "<tr style='background:$bg;'>";
    foreach ($columnas as $col) {
        $valor = isset($fila[$col]) ? htmlspecialchars((string)$fila[$col]) : '<em>—</em>';
        echo "<td>$valor</td>";
    }
    echo "</tr>";
}

echo "</tbody></table>";

// ------------------------------------------------------------
// Resumen por secuencia (agrupado)
// ------------------------------------------------------------
echo "<h2>Resumen agrupado por secuencia</h2>";

$agrupado = [];
foreach ($filas as $fila) {
    $idSec = $fila['idSecuencia'];
    if (!isset($agrupado[$idSec])) {
        $agrupado[$idSec] = [
            'descripcion' => $fila['descripcion'],
            'rango'       => $fila['inicioRango'] . ' – ' . $fila['finRango'],
            'jornada'     => $fila['jornada'],
            'dialogos'    => []
        ];
    }
    $agrupado[$idSec]['dialogos'][] = [
        'idDialogo'   => $fila['idDialogo'],
        'orden'       => $fila['orden'],
        'texto'       => $fila['textoDialogo'],
        'imagen'      => $fila['imagen']
    ];
}

foreach ($agrupado as $idSec => $datos) {
    echo "<h3>Secuencia #$idSec — " . htmlspecialchars($datos['descripcion']) . "</h3>";
    echo "<p><strong>Jornada:</strong> {$datos['jornada']} | <strong>Rango:</strong> {$datos['rango']}</p>";

    // Agrupar imágenes por diálogo
    $porDialogo = [];
    foreach ($datos['dialogos'] as $d) {
        $porDialogo[$d['idDialogo']]['orden'] = $d['orden'];
        $porDialogo[$d['idDialogo']]['texto'] = $d['texto'];
        $porDialogo[$d['idDialogo']]['imagenes'][] = $d['imagen'];
    }

    echo "<ul>";
    foreach ($porDialogo as $idDlg => $info) {
        echo "<li>";
        echo "<strong>Diálogo #$idDlg (orden {$info['orden']}):</strong> ";
        echo htmlspecialchars($info['texto']);
        echo "<br><em>Imágenes:</em> ";
        echo htmlspecialchars(implode(', ', $info['imagenes']));
        echo "</li>";
    }
    echo "</ul>";
}

// ------------------------------------------------------------
// Debug: SQL ejecutada y estructura del primer registro
// ------------------------------------------------------------
echo "<h2>Debug</h2>";
echo "<p><strong>Campos devueltos:</strong> " . implode(', ', array_keys($filas[0])) . "</p>";
echo "<pre>";
print_r($filas[0]);
echo "</pre>";