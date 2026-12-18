<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de secuencias</title>
    <link rel="stylesheet" href="./css/admin.css">
</head>
<body>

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

                        <form action="index.php?c=CSecuencia&m=mostrarDialogos" method="post">
                            <input type="hidden" name="idSecuencia" value="<?= $secuencia['idSecuencia'] ?>">
                            <button type="submit">Mostrar diálogos</button>
                        </form>

                        <form action="index.php?c=CSecuencia&m=modificarSecuencia" method="post">
                            <input type="hidden" name="idSecuencia" value="<?= $secuencia['idSecuencia'] ?>">
                            <button type="submit">Modificar</button>
                        </form>

                        <form action="index.php?c=CSecuencia&m=eliminarSecuencia" method="post">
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