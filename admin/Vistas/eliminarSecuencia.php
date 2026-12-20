<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Confirmar eliminación</title>
    <link rel="stylesheet" href="./css/admin.css">
</head>
<body>

    <h1>Eliminar secuencia</h1>

    <p>¿Estás seguro de que quieres borrar la secuencia con ID <?= htmlspecialchars($resultado['idSecuencia']) ?>?</p>

    <form action="index.php?c=CSecuencias&m=borrar" method="post">
        <input type="hidden" name="idSecuencia" value="<?= $resultado['idSecuencia'] ?>">

        <button type="submit">Sí</button>
    </form>

    <a href="index.php?c=CSecuencias&m=listar">
        <button type="button">No</button>
    </a>

</body>
</html>