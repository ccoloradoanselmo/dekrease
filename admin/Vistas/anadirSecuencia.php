<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Añadir secuencia</title>
</head>
<body>
    <h1>Añadir secuencia</h1>

    <form action="" method="post">
        <label for="descripcion">Descripción</label><br>
        <input type="text" name="descripcion" id="descripcion"><br><br>

        <label>Rango</label>
        <label for="inicio">Inicio</label>
        <input type="text" name="inicioRango" id="inicio">

        <label for="fin">Fin</label>
        <input type="text" name="finRango" id="fin"><br><br>

        <label for="jornada">Jornada</label>
        <input type="text" name="jornada" id="jornada"><br><br>

        <?php if (isset($_GET['error'])): ?>
            <p style="color: red;"><?=$_GET['error']?></p>
        <?php endif; ?>

        <?php if (isset($_GET['correcto'])): ?>
            <p style="color: green;">Secuencia añadida correctamente.</p>
        <?php endif; ?>

        <input type="submit" value="Añadir">
    </form>
</body>
</html>