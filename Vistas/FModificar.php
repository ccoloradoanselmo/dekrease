<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Modificar problema</title>
</head>
<body>

    <h1>Modificar problema</h1>

    <form method="post" action="index.php?c=CProblemas&m=modificar">

        <?php

            echo '<input type="hidden" name="id" value="'.$resultado["idProblema"].'">';

            echo '<label>Descripción:</label>';

            echo '<textarea name="descp" required>'.$resultado["descripcion"].'</textarea>';

        ?>

        <br>

        <input type="submit" value="Modificar">

    </form>

    <a href="/DKREASE/index.php?c=CProblemas&m=listar">Volver al listado</a>

</body>
</html>