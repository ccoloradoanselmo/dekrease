<?php

require_once __DIR__.'/conexion.php';

class MSecuencias extends conexion{

    function cogerSecuencia($nJornada,$puntos){
        $sql="SELECT * 
              FROM secuencias INNER JOIN dialogos ON secuencias.idSecuencia = dialogos.idSecuencia INNER JOIN dialogos_imagenes ON dialogos.idDialogo = dialogos_imagenes.idDialogo
              WHERE secuencias.jornada=".$nJornada." AND ".$puntos." BETWEEN secuencias.inicioRango AND secuencias.finRango";

        return $this->conx->query($sql);
    }

}

?>