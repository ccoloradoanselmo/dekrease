<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
    <a href="Vistas/formularioAñadir.php">Añadir problema</a>
    <?php

        if($resultado->num_rows>0)
        {
            while($fila=$resultado->fetch_array())
                {
                    echo '<div>';

                        echo '<div>';
                            
                        echo '<h1>Id del Problema:'.$fila["idProblema"].'</h1>';
                        echo '<p>Descripcion:'.$fila["descripcion"].'</p>';
                        

                        echo '<a href="/DKREASE/index.php?c=CProblemas&m=formularioM&id='.$fila["idProblema"].'">Modificar</a>';
                        echo '<a href="/DKREASE/index.php?c=CProblemas&m=formularioB&id='.$fila["idProblema"].'">Eliminar</a>';

                        echo '</div>';

                    echo '</div>';
                }
        }
        else
        {
            echo '<h1>No hay problemas</h1>';
        }
    ?>
</body>
</html>