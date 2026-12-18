<?php

require_once __DIR__.'/conexion.php';

class MSecuencias extends conexion{

    function cogerSecuencia($idSecuencia){
        $sql="SELECT * 
              FROM secuencias LEFT JOIN dialogos ON secuencias.idSecuencia = dialogos.idSecuencia LEFT JOIN dialogos_imagenes ON dialogos.idDialogo = dialogos_imagenes.idDialogo
              WHERE secuencias.idSecuencia=".$idSecuencia;

        return $this->conx->query($sql);
    }

    function cogerIdSecuencia($nJornada,$puntos){
        $sql="SELECT idSecuencia 
              FROM secuencias
              WHERE secuencias.jornada=".$nJornada." AND ".$puntos." BETWEEN secuencias.inicioRango AND secuencias.finRango
              ORDER BY RAND()
              LIMIT 1";

        return $this->conx->query($sql);
    }

    function secuencias_decisiones($idSecuencia){
        $sql="SELECT *
              FROM decisiones_partida
              WHERE idDecision IN (
                  SELECT secuencias_decisiones.idDecision
                  FROM secuencias 
                  INNER JOIN secuencias_decisiones
                      ON secuencias.idSecuencia=secuencias_decisiones.idSecuencia
                  WHERE secuencias.idSecuencia=".$idSecuencia.")";

        $resultado = $this->conx->query($sql);

        return $resultado->num_rows>0;
    }
}

?>