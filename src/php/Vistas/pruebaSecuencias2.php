

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Prueba secuencia</title>
</head>
<body>

    <h1>Prueba de secuencia</h1>

    <?php

    require_once __DIR__.'/../Controladores/CPartida.php';

    $controlador = new CPartida();

    $secuencia = $controlador->cogerSecuencia();

    if (!$secuencia) {
        echo "<p>No se ha encontrado ninguna secuencia.</p>";
    } else {

        while ($fila = $secuencia->fetch_assoc()) {

            echo "<h2>Secuencia: ".$fila['idSecuencia']."</h2>";

            echo "<p>Descripción: ".$fila['descripcion']."</p>";

            echo "<p>Diálogo: ".$fila['textoDialogo']."</p>";

            if (!empty($fila['imagen'])) {
                echo "<img src='".$fila['imagen']."' width='200'>";
            }

            echo "<hr>";
        }

    }

    ?>

</body>
</html>