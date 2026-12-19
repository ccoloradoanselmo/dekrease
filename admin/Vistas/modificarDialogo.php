
<?php
$dialogo = $resultado['dialogo'];
$secuencia = $resultado['secuencia'];
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modificar diálogo</title>
    <link rel="stylesheet" href="./css/admin.css">
</head>

<body>

    <main class="contenedor-dialogos">

        <h1>Modificar diálogo</h1>

        <p>
            <strong>Secuencia:</strong>
            <?= htmlspecialchars($secuencia['descripcion']) ?>
        </p>

        <?php if (isset($_GET['error'])): ?>
            <p><?= htmlspecialchars($_GET['error']) ?></p>
        <?php endif; ?>

        <form action="index.php?c=CDialogos&m=modificarDialogo"
              method="post"
              enctype="multipart/form-data">

            <input type="hidden" name="idDialogo"
                   value="<?= htmlspecialchars($dialogo['idDialogo']) ?>">

            <input type="hidden" name="idSecuencia"
                   value="<?= htmlspecialchars($secuencia['idSecuencia']) ?>">

            <label for="textoDialogo">Texto del diálogo:</label>

            <textarea name="textoDialogo"
                      id="textoDialogo"
                      required><?= htmlspecialchars($dialogo['textoDialogo']) ?></textarea>

            <br>

            <label>Imagen actual:</label>

            <?php if (!empty($dialogo['imagen'])): ?>

                <img
                    src="../src/js/resources/img/<?= htmlspecialchars($dialogo['imagen']) ?>"
                    alt="Imagen actual del diálogo"
                    width="250"
                >

            <?php else: ?>

                <p>Este diálogo no tiene imagen.</p>

            <?php endif; ?>

            <br>

            <label for="imagen">Seleccionar nueva imagen:</label>

            <input
                type="file"
                name="imagen"
                id="imagen"
                accept="image/jpeg,image/png,image/webp"
            >

            <p>Si no seleccionas ninguna imagen, se conservará la actual.</p>

            <button type="submit">Guardar cambios</button>

        </form>

        <a href="index.php?c=CDialogos&m=listarDialogos&idSecuencia=<?= $secuencia['idSecuencia'] ?>">
            Cancelar
        </a>

    </main>

</body>
</html>
