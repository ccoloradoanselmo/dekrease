<?php $idProblema = (int) $c->problema['idProblema']; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eliminar decisión | Dekrease</title>
    <link rel="stylesheet" href="css/admin.css">
</head>
<body>
    <h1>Eliminar decisión</h1>
    <h2>Problema <?= $idProblema ?></h2>
    <p><?= htmlspecialchars($c->problema['descripcion']) ?></p>
    <form method="post" action="index.php?c=CDecision&amp;m=eliminar">
        <input type="hidden" name="idProblema" value="<?= $idProblema ?>">
        <input type="hidden" name="id" value="<?= (int) $resultado['idDecision'] ?>">
        <p>¿Quieres eliminar la decisión «<?= htmlspecialchars($resultado['nombre']) ?>»?</p>
        <button type="submit">Sí, eliminar</button>
        <a href="index.php?c=CDecision&amp;m=listar&amp;idProblema=<?= $idProblema ?>">Cancelar</a>
    </form>
</body>
</html>
