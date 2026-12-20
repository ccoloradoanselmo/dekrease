
<?php
$secuencia = $resultado[0];
$dialogos = $resultado[1];
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de diálogos</title>
    <link rel="stylesheet" href="./css/admin.css">
</head>

<body>

    <main class="contenedor-dialogos">

        <a href="index.php?c=CSecuencias&amp;m=listar#secuencia-<?= (int) $secuencia['idSecuencia'] ?>">← Volver a las secuencias</a>
        <h1>Diálogos de la secuencia</h1>

        <section class="informacion-secuencia">

            <h2><?= htmlspecialchars($secuencia['descripcion']) ?></h2>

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

        </section>

        <section class="cabecera-dialogos">

            <h2>Listado de diálogos</h2>

            <form action="index.php?c=CDialogos&m=cargarFormulario"
                  method="post">

                <input type="hidden" name="idSecuencia"
                       value="<?= $secuencia['idSecuencia'] ?>">

                <button type="submit">+ Añadir diálogo</button>

            </form>

        </section>

        <section class="lista-dialogos">

            <?php if ($dialogos && $dialogos->num_rows > 0): ?>

                <?php while ($dialogo = $dialogos->fetch_assoc()): ?>

                    <article class="tarjeta-dialogo">

                        <?php if (!empty($dialogo['imagen'])): ?>

                            <img
                                class="imagen-dialogo"
                                src="../src/js/resources/img/<?= htmlspecialchars($dialogo['imagen']) ?>"
                                alt="Imagen del diálogo"
                            >

                        <?php else: ?>

                            <p>Este diálogo no tiene imagen.</p>

                        <?php endif; ?>

                        <div class="contenido-dialogo">

                            <h3>
                                Diálogo <?= htmlspecialchars($dialogo['orden']) ?>
                            </h3>

                            <p>
                                <?= htmlspecialchars($dialogo['textoDialogo']) ?>
                            </p>

                            <div class="acciones-dialogo">

                                <form action="index.php?c=CDialogos&m=cargarModificar"
                                      method="post">

                                    <input type="hidden" name="idDialogo"
                                           value="<?= $dialogo['idDialogo'] ?>">

                                    <input type="hidden" name="idSecuencia"
                                           value="<?= $secuencia['idSecuencia'] ?>">

                                    <button type="submit">Modificar</button>

                                </form>

                                <form action="index.php?c=CDialogos&m=cargarEliminar"
                                      method="post">

                                    <input type="hidden" name="idDialogo"
                                           value="<?= $dialogo['idDialogo'] ?>">

                                    <input type="hidden" name="idSecuencia"
                                           value="<?= $secuencia['idSecuencia'] ?>">

                                    <button type="submit">Eliminar</button>

                                </form>

                            </div>

                        </div>

                    </article>

                <?php endwhile; ?>

            <?php else: ?>

                <p>Esta secuencia todavía no tiene diálogos.</p>

            <?php endif; ?>

        </section>

        <a href="index.php?c=CSecuencias&amp;m=listar#secuencia-<?= (int) $secuencia['idSecuencia'] ?>">
            Volver a las secuencias
        </a>

    </main>

</body>
</html>
