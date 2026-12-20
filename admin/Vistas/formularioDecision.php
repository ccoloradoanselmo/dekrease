<?php
$idProblema = (int) $c->problema['idProblema'];
$id = (int) ($resultado['idDecision'] ?? 0);
$titulo = $id ? 'Modificar decisión' : 'Añadir decisión';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $titulo ?> | Dekrease</title>
    <link rel="stylesheet" href="css/admin.css">
</head>
<body>
    <h1><?= $titulo ?></h1>
    <h2>Problema <?= $idProblema ?></h2>
    <p><?= htmlspecialchars($c->problema['descripcion']) ?></p>
    <?php if ($c->mensaje): ?>
        <p class="mensaje"><?= htmlspecialchars($c->mensaje) ?></p>
    <?php endif; ?>

    <form class="formulario_decision" method="post" action="index.php?c=CDecision&amp;m=guardar">
        <input type="hidden" name="idProblema" value="<?= $idProblema ?>">
        <input type="hidden" name="id" value="<?= $id ?>">

        <label for="nombre">Nombre</label>
        <input type="text" id="nombre" name="nombre" maxlength="100" value="<?= htmlspecialchars($resultado['nombre'] ?? '') ?>" required>

        <label for="puntos">Puntos</label>
        <input type="number" id="puntos" name="puntos" min="-32768" max="32767" value="<?= (int) ($resultado['puntos'] ?? 0) ?>" required>

        <label for="descripcion">Descripción</label>
        <textarea id="descripcion" name="descripcion" required><?= htmlspecialchars($resultado['descripcion'] ?? '') ?></textarea>

        <button class="btn-primario" type="submit">Guardar</button>
        <a href="index.php?c=CDecision&amp;m=listar&amp;idProblema=<?= $idProblema ?>">Cancelar</a>
    </form>
</body>
</html>
