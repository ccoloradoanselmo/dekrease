<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de secuencias</title>
    <link rel="stylesheet" href="./css/admin.css">
</head>
<body>
    <header>
        <a href="index.php">← Inicio</a>
        <a class="boton btn-primario" href="Vistas/anadirSecuencia.php">Añadir Secuencia</a>
    </header>
    <h1>Lista de secuencias</h1>

    <?php if (!empty($resultado)): ?>

        <div class="lista-secuencias">

            <?php foreach ($resultado as $secuencia): ?>

                <div class="tarjeta-secuencia">

                    <h2>
                        <?= htmlspecialchars($secuencia['descripcion']) ?>
                    </h2>

                    <p>
                        <strong>ID:</strong>
                        <?= htmlspecialchars($secuencia['idSecuencia']) ?>
                    </p>

                    <p>
                        <strong>Rango:</strong>
                        <?= htmlspecialchars($secuencia['inicioRango']) ?>
                        -
                        <?= htmlspecialchars($secuencia['finRango']) ?>
                    </p>

                    <p>
                        <strong>Jornada:</strong>
                        <?= htmlspecialchars($secuencia['jornada']) ?>
                    </p>

                    <div class="acciones-secuencia">

                        <form action="index.php?c=CSecuencias&m=mostrarDialogos" method="get">
                            <input type="hidden" name="c" value="CSecuencias">
                            <input type="hidden" name="m" value="mostrarDialogos">
                            <input type="hidden" name="idSecuencia" value="<?= $secuencia['idSecuencia'] ?>">
                            <button type="submit">Mostrar diálogos</button>
                        </form>

                        <form action="index.php?c=CSecuencias&m=cargarModificar" method="get">
                            <input type="hidden" name="c" value="CSecuencias">
                            <input type="hidden" name="m" value="cargarModificar">
                            <input type="hidden" name="idSecuencia" value="<?= $secuencia['idSecuencia'] ?>">
                            <button type="submit">Modificar</button>
                        </form>

                        <form action="index.php" method="get">
                            <input type="hidden" name="c" value="CSecuencias">
                            <input type="hidden" name="m" value="cargarEliminar">
                            <input type="hidden" name="idSecuencia" value="<?= $secuencia['idSecuencia'] ?>">

                            <button type="submit">Eliminar</button>
                        </form>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    <?php else: ?>

        <p>No hay secuencias registradas.</p>

    <?php endif; ?>

</body>
</html>