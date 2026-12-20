<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/admin.css">
    <title>Problemas | Dekrease</title>
</head>
<body class="lista_tarjetas lista_problemas">
    <header>
        <a href="index.php">← Inicio</a>
        <a class="boton btn-primario" href="Vistas/formularioAnadir.php">Añadir problema</a>
    </header>
    <?php

        if($resultado->num_rows>0)
        {
            //id anterior es para guardar el ultimo id del ultimo problema que se ah mostrado, para asi dividirlo por cajas
            $idAnterior=0;

            while($fila=$resultado->fetch_assoc()) //mientras quede alguna fila se guarda en $fila y ejecutamos el bucle
            {
                $id=$fila["idProblema"]; //cogemos el id delproblema actual

                // Si cambia el ID, empieza la ficha de otro problema.
                if($id!==$idAnterior) //si el id actual es distinto al del anterior entras en el if
                {
                    if($idAnterior!==0) //aqui comrpuebas que el id anterior para saber si habia un div abieto, sino se cierra
                    {
                        echo '</div>';
                    }

                    echo '<div id="problema-'.$id.'">';
                    echo '<h2>Problema '.$id.'</h2>';
                    echo '<p>'.htmlspecialchars($fila["descripcion"]).'</p>';

                    //agrupo los enlaces en un p para que no me salgan al lado de las img sino encima
                    $total=$fila["totalDecisiones"];
                    $color=$total == 0 ? 'btn-eliminar' : 'btn-primario';
                    echo '<p class="acciones_tarjeta">';
                    echo '<a class="boton '.$color.'" href="index.php?c=CDecision&amp;m=listar&amp;idProblema='.$id.'">Decisiones ('.$total.')</a> ';
                    echo '<a class="boton" href="index.php?c=CProblemas&amp;m=formularioM&amp;id='.$id.'">Modificar</a> ';
                    echo '<a class="boton btn-eliminar" href="index.php?c=CProblemas&amp;m=formularioB&amp;id='.$id.'">Eliminar</a>';
                    echo '</p>';

                    $idAnterior=$id;
                }

                //caada fila puede traer una imagen del problema que estoy mostrando
                if($fila["imagen"]!==null)
                {
                    $imagen=htmlspecialchars($fila["imagen"]);

                    echo '<img src="imagenes/'.$imagen.'" alt="Imagen del problema" width="150">'; //pongo un witth pq no tengo el css stodavia
                }
            }

            //cierro la ficha del ultim problema
            echo '</div>';
        }
        else
        {
            echo '<h1>No hay problemas</h1>';
        }
    ?>
</body>
</html>
