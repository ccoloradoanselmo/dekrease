<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secuencias | Dekrease</title>
    <link rel="stylesheet" href="css/admin.css">
</head>
<body class="lista_tarjetas lista_secuencias">
    <header>
        <a href="index.php">← Inicio</a>
        <a class="boton btn-primario" href="Vistas/anadirSecuencia.php">Añadir secuencia</a>
    </header>

    <?php if ($resultado->num_rows == 0): ?>
        <h1>No hay secuencias registradas.</h1>
    <?php endif; ?>

    <?php foreach ($resultado as $secuencia): ?>
        <?php
        $id = (int) $secuencia['idSecuencia'];
        $inicio = (int) $secuencia['inicioRango'];
        $fin = (int) $secuencia['finRango'];
        $total = (int) $secuencia['totalDialogos'];
        $color = $total == 0 ? 'btn-eliminar' : 'btn-primario';
        ?>
        <div id="secuencia-<?= $id ?>">
            <h2>
                Secuencia <?= $id ?>
                <span>Jornada <?= (int) $secuencia['jornada'] ?></span>
            </h2>
            <p><?= htmlspecialchars($secuencia['descripcion']) ?></p>
            <p><?= $inicio == $fin ? $inicio : "De $inicio a $fin" ?> puntos</p>

            <p class="acciones_tarjeta">
                <a class="boton <?= $color ?>" href="index.php?c=CDialogos&amp;m=listarDialogos&amp;idSecuencia=<?= $id ?>">Diálogos (<?= $total ?>)</a>
                <a class="boton" href="index.php?c=CSecuencias&amp;m=cargarModificar&amp;idSecuencia=<?= $id ?>">Modificar</a>
                <a class="boton btn-eliminar" href="index.php?c=CSecuencias&amp;m=cargarEliminar&amp;idSecuencia=<?= $id ?>">Eliminar</a>
            </p>
        </div>
    <?php endforeach; ?>
</body>
</html>
