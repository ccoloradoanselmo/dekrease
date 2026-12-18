<?php
$idProblema = (int) $c->problema['idProblema'];
$estado = $_GET['estado'] ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Decisiones del problema <?= $idProblema ?> | Dekrease</title>
    <link rel="stylesheet" href="css/admin.css">
</head>
<body class="lista_decisiones">
    <header>
        <a href="index.php?c=CProblemas&amp;m=listar#problema-<?= $idProblema ?>">← Volver a problemas</a>
        <h1>Decisiones del problema <?= $idProblema ?></h1>
        <p><?= htmlspecialchars($c->problema['descripcion']) ?></p>
        <a class="boton btn-primario" href="index.php?c=CDecision&amp;m=formulario&amp;idProblema=<?= $idProblema ?>">Añadir decisión</a>
    </header>

    <?php if ($c->mensaje): ?>
        <p class="mensaje"><?= htmlspecialchars($c->mensaje) ?></p>
    <?php elseif (in_array($estado, ['añadida', 'modificada', 'eliminada'], true)): ?>
        <p class="mensaje">Decisión <?= $estado ?>.</p>
    <?php endif; ?>

    <?php if (!$resultado): ?>
        <p>Este problema todavía no tiene decisiones.</p>
    <?php endif; ?>

    <?php foreach ($resultado as $fila): ?>
        <?php
        $id = (int) $fila['idDecision'];
        $puntos = (int) $fila['puntos'];
        ?>
        <div>
            <h2>
                <?= htmlspecialchars($fila['nombre']) ?>
                <span class="<?= $puntos < 0 ? 'negativo' : 'positivo' ?>">
                    <?= $puntos > 0 ? '+' : '' ?><?= $puntos ?> pts
                </span>
            </h2>
            <p><?= htmlspecialchars($fila['descripcion']) ?></p>
            <a class="boton" href="index.php?c=CDecision&amp;m=formulario&amp;idProblema=<?= $idProblema ?>&amp;id=<?= $id ?>">Modificar</a>
            <a class="boton btn-eliminar" href="index.php?c=CDecision&amp;m=confirmarBorrado&amp;idProblema=<?= $idProblema ?>&amp;id=<?= $id ?>">Eliminar</a>
        </div>
    <?php endforeach; ?>
</body>
</html>
