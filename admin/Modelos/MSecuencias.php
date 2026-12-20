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
        $sql="SELECT s.*,
                     (SELECT COUNT(*) FROM dialogos d WHERE d.idSecuencia = s.idSecuencia) AS totalDialogos
              FROM secuencias s
              ORDER BY s.jornada, s.idSecuencia";
        return $this->conx->query($sql);
    }

    function modificarSecuencia($idSecuencia, $descripcion, $inicioRango, $finRango, $jornada){
        try {
            $stmt = $this->conx->prepare(
                'UPDATE secuencias
                 SET descripcion = ?, inicioRango = ?, finRango = ?, jornada = ?
                 WHERE idSecuencia = ?'
            );

            $stmt->bind_param('siiii', $descripcion, $inicioRango, $finRango, $jornada, $idSecuencia);

            $resultado = $stmt->execute();

            $stmt->close();

            return $resultado;

        } catch (Exception $e) {
            error_log('Error al modificar secuencia: ' . $e->getMessage());
            return false;
        }
    }

    // BORRAR SECUENCIA
    function borrarSecuencia($idSecuencia){
        try {
            $stmt = $this->conx->prepare(
                'DELETE FROM secuencias
                 WHERE idSecuencia = ?'
            );

            $stmt->bind_param('i', $idSecuencia);

            $resultado = $stmt->execute();

            $stmt->close();

            return $resultado;

        } catch (Exception $e) {
            error_log('Error al borrar secuencia: ' . $e->getMessage());
            return false;
        }
    }

    function obtenerSecuenciaPorId($idSecuencia){
        try {
            $stmt = $this->conx->prepare(
                'SELECT * FROM secuencias WHERE idSecuencia = ?'
            );

            $stmt->bind_param('i', $idSecuencia);

            $stmt->execute();

            $resultado = $stmt->get_result();

            $stmt->close();

            return $resultado->fetch_assoc();

        } catch (Exception $e) {
            error_log('Error al obtener secuencia: ' . $e->getMessage());
            return false;
        }
    }

}

?>
