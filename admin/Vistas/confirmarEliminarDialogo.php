
<?php
$dialogo = $resultado;
?>

<link rel="stylesheet" href="./css/admin.css">

<div class="contenedor-confirmacion">

    <h2>Eliminar diálogo</h2>

    <p>¿Estás seguro de que quieres eliminar este diálogo?</p>

    <div class="informacion-dialogo">

        <p>
            <strong>Texto:</strong>
            <?= htmlspecialchars($dialogo['textoDialogo']) ?>
        </p>

        <?php if (!empty($dialogo['imagen'])): ?>
            <div class="imagen-dialogo">
                <img
                    src="../src/js/resources/img/<?= rawurlencode($dialogo['imagen']) ?>"
                    alt="Imagen del diálogo"
                >
            </div>
        <?php else: ?>
            <p>Este diálogo no tiene ninguna imagen asociada.</p>
        <?php endif; ?>

    </div>

    <p class="mensaje-advertencia">
        Esta acción eliminará permanentemente el diálogo y su imagen.
    </p>

    <form action="index.php?c=CDialogos&m=eliminarDialogo" method="POST">

        <input
            type="hidden"
            name="idDialogo"
            value="<?= htmlspecialchars($dialogo['idDialogo']) ?>"
        >

        <input
            type="hidden"
            name="idSecuencia"
            value="<?= htmlspecialchars($dialogo['idSecuencia']) ?>"
        >

        <button type="submit" class="btn-eliminar">
            Eliminar definitivamente
        </button>

        <a
            href="index.php?c=CDialogos&m=listarDialogos&idSecuencia=<?= urlencode($dialogo['idSecuencia']) ?>"
            class="btn-cancelar"
        >
            Cancelar
        </a>

    </form>

</div>