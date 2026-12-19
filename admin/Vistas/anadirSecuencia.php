<?php
$modificando = isset($resultado) && !empty($resultado);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?= $modificando ? 'Modificar secuencia' : 'Añadir secuencia' ?></title>
    <link rel="stylesheet" href="<?= $modificando ? '.' : '..' ?>/css/admin.css">
</head>
<body>
    <h1><?= $modificando ? 'Modificar secuencia' : 'Añadir secuencia' ?></h1>
    <header>
        <a href="<?= $modificando ? '.' : '..' ?>/index.php?c=CSecuencias&m=listar">← Inicio</a>
    </header>

    <form action="<?= $modificando ? '.' : '..' ?>/index.php?c=CSecuencias&m=<?= $modificando ? 'modificar' : 'anadirSecuencia' ?>" method="post">

        <?php if ($modificando): ?>
            <input type="hidden" name="idSecuencia" value="<?= $resultado ['idSecuencia'] ?>">
        <?php endif; ?>

        <label for="descripcion">Descripción</label><br>
        <input type="text" name="descripcion" id="descripcion"
               value="<?= $modificando ? htmlspecialchars($resultado['descripcion']) : '' ?>"><br><br>

        <label>Rango</label>

        <label for="inicio">Inicio</label>
        <input type="text" name="inicioRango" id="inicio"
               value="<?= $modificando ? htmlspecialchars($resultado['inicioRango']) : '' ?>">

        <label for="fin">Fin</label>
        <input type="text" name="finRango" id="fin"
               value="<?= $modificando ? htmlspecialchars($resultado['finRango']) : '' ?>"><br><br>

        <label for="jornada">Jornada</label>
        <input type="text" name="jornada" id="jornada"
               value="<?= $modificando ? htmlspecialchars($resultado['jornada']) : '' ?>"><br><br>

        <?php if (isset($_GET['error'])): ?>
            <p style="color: red;"><?= htmlspecialchars($_GET['error']) ?></p>
        <?php endif; ?>

        <?php if (isset($_GET['correcto'])): ?>
            <p style="color: green;">
                <?= $modificando ? 'Secuencia modificada correctamente.' : 'Secuencia añadida correctamente.' ?>
            </p>
        <?php endif; ?>

        <input type="submit" value="<?= $modificando ? 'Modificar' : 'Añadir' ?>">

    </form>
</body>
</html>