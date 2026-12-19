
<?php
$secuencia = $resultado;
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Añadir diálogo</title>
    <link rel="stylesheet" href="./css/admin.css">
</head>

<body>

    <main class="contenedor-dialogos">

        <h1>Añadir diálogo</h1>

        <p>
            **Secuencia:**
            <?= htmlspecialchars($secuencia['descripcion']) ?>
        </p>

        <?php if (isset($_GET['error'])): ?>
            <p>
                <?= htmlspecialchars($_GET['error']) ?>
            </p>
        <?php endif; ?>

        <form action="index.php?c=CDialogos&m=anadirDialogo"
              method="post"
              enctype="multipart/form-data">

            <input
                type="hidden"
                name="idSecuencia"
                value="<?= htmlspecialchars($secuencia['idSecuencia']) ?>"
            >

            <label for="textoDialogo">Texto del diálogo:</label>

            <textarea
                name="textoDialogo"
                id="textoDialogo"
                required
            ></textarea>

            <br>

            <label for="imagen">Imagen del diálogo:</label>

            <input
                type="file"
                name="imagen"
                id="imagen"
                accept="image/jpeg,image/png,image/webp"
                required
            >

            <br>

            <button type="submit">Guardar diálogo</button>

        </form>

        <a href="index.php?c=CDialogos&m=listarDialogos&idSecuencia=<?= $secuencia['idSecuencia'] ?>">
            Cancelar
        </a>

    </main>

</body>
</html>
