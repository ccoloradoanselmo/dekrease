<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Añadir problema</title>
</head>
<body>

    <h1>Añadir problema</h1>

    <form method="post" action="../index.php?c=CProblemas&m=insertar" enctype="multipart/form-data">

    <label>Descripción del problema:</label>
    <textarea name="descp" required></textarea>
    <br>
    <br>
    <br>

    <label>Imágenes del problema:</label>
    <input type="file" name="imagenes[]" multiple accept="image/*">
    <br>
    <br>
    <br>

    <input type="submit" value="Añadir problema">

    </form>

    <!-- el multiple permite seleccionar varios a la vez y las enivas en un array-->
     <br>

    <a href="../index.php?c=CProblemas&m=listar">Volver al listado</a>

</body>
</html>