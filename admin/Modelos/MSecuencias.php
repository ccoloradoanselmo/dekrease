<?php

require_once __DIR__."/./conexion.php";

class MSecuencias extends conexion{

    function guardarSecuencia($descripcion, $inicioRango, $finRango, $jornada){
        try {
            $stmt = $this->conx->prepare(
                'INSERT INTO secuencias (descripcion, inicioRango, finRango, jornada)
                 VALUES (?, ?, ?, ?)'
            );

            $stmt->bind_param('siii', $descripcion, $inicioRango, $finRango, $jornada);

            $resultado = $stmt->execute();

            $stmt->close();

            return $resultado;

        } catch (Exception $e) {
            error_log('Error al guardar secuencia: ' . $e->getMessage());
            return false;
        }
    }

    function listarSecuencias(){
        $sql="SELECT *
              FROM secuencias";
        return $this->conx->query($sql);
    }

}

?>