<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Añadir problema</title>
</head>
<body>

    <h1>Añadir problema</h1>

    <form method="post" action="index.php?c=CProblemas&m=insertar">

        <label for="descp">Descripción del problema:</label>

        <textarea name="descp" id="descp" required></textarea>

        <input type="submit" value="Añadir problema">

    </form>

    <a href="index.php">Volver al listado</a>

</body>
</html>