<?php

require_once __DIR__."/./conexion.php";

class MDialogos extends conexion{

    
    function listarDialogos(){

        $idSecuencia = $_GET['idSecuencia'];

        $stmt = $this->conx->prepare(
            "SELECT d.idDialogo, d.textoDialogo, d.idSecuencia,
                    d.orden, di.imagen
            FROM dialogos d
            LEFT JOIN dialogos_imagenes di
            ON d.idDialogo = di.idDialogo
            WHERE d.idSecuencia = ?
            ORDER BY d.orden ASC"
        );

        $stmt->bind_param("i", $idSecuencia);
        $stmt->execute();

        return $stmt->get_result();
    }

    function siguienteOrden($idSecuencia) {

        $stmt = $this->conx->prepare(
            "SELECT COALESCE(MAX(orden), 0) + 1 AS siguiente
             FROM dialogos
             WHERE idSecuencia = ?"
        );

        $stmt->bind_param("i", $idSecuencia);
        $stmt->execute();

        $resultado = $stmt->get_result();
        $datos = $resultado->fetch_assoc();

        $stmt->close();

        return $datos['siguiente'];
    }


    function guardarDialogo($texto, $idSecuencia, $orden, $imagen) {

        try {

            $this->conx->begin_transaction();

            // Insertar el diálogo
            $stmt = $this->conx->prepare(
                "INSERT INTO dialogos (textoDialogo, idSecuencia, orden)
                 VALUES (?, ?, ?)"
            );

            $stmt->bind_param("sii", $texto, $idSecuencia, $orden);
            $stmt->execute();

            $idDialogo = $this->conx->insert_id;

            $stmt->close();


            // Insertar la imagen asociada al diálogo
            $stmt = $this->conx->prepare(
                "INSERT INTO dialogos_imagenes (idDialogo, imagen)
                 VALUES (?, ?)"
            );

            $stmt->bind_param("is", $idDialogo, $imagen);
            $stmt->execute();

            $stmt->close();


            $this->conx->commit();

            return true;

        } catch (Throwable $e) {

            $this->conx->rollback();

            error_log("Error al guardar diálogo: " . $e->getMessage());

            return false;
        }
    }

    function obtenerDialogoPorId($idDialogo){

        $stmt = $this->conx->prepare(
            "SELECT d.*, di.imagen
            FROM dialogos d
            LEFT JOIN dialogos_imagenes di
            ON d.idDialogo = di.idDialogo
            WHERE d.idDialogo = ?"
        );

        $stmt->bind_param("i", $idDialogo);
        $stmt->execute();

        $resultado = $stmt->get_result();
        $dialogo = $resultado->fetch_assoc();

        $stmt->close();

        return $dialogo;
    }

    function modificarDialogo($idDialogo, $texto, $imagen = null){

        try {

            $this->conx->begin_transaction();

            // Modificar el texto
            $stmt = $this->conx->prepare(
                "UPDATE dialogos
                SET textoDialogo = ?
                WHERE idDialogo = ?"
            );

            $stmt->bind_param("si", $texto, $idDialogo);
            $stmt->execute();
            $stmt->close();


            // Modificar la imagen solamente si se ha seleccionado otra
            if ($imagen !== null) {

                $stmt = $this->conx->prepare(
                    "SELECT idDialogo
                    FROM dialogos_imagenes
                    WHERE idDialogo = ?"
                );

                $stmt->bind_param("i", $idDialogo);
                $stmt->execute();

                $existe = $stmt->get_result()->num_rows > 0;
                $stmt->close();

                if ($existe) {

                    $stmt = $this->conx->prepare(
                        "UPDATE dialogos_imagenes
                        SET imagen = ?
                        WHERE idDialogo = ?"
                    );

                } else {

                    $stmt = $this->conx->prepare(
                        "INSERT INTO dialogos_imagenes (imagen, idDialogo)
                        VALUES (?, ?)"
                    );

                }

                $stmt->bind_param("si", $imagen, $idDialogo);
                $stmt->execute();
                $stmt->close();
            }

            $this->conx->commit();

            return true;

        } catch (Throwable $e) {

            $this->conx->rollback();

            error_log("Error al modificar diálogo: " . $e->getMessage());

            return false;
        }
    }

    function eliminarDialogo($idDialogo){

    try {

        $this->conx->begin_transaction();

        // Eliminar primero la imagen asociada en la BD
        $stmt = $this->conx->prepare(
            "DELETE FROM dialogos_imagenes WHERE idDialogo = ?"
        );

        $stmt->bind_param("i", $idDialogo);
        $stmt->execute();
        $stmt->close();

        // Eliminar el diálogo
        $stmt = $this->conx->prepare(
            "DELETE FROM dialogos WHERE idDialogo = ?"
        );

        $stmt->bind_param("i", $idDialogo);
        $resultado = $stmt->execute();
        $stmt->close();

        $this->conx->commit();

        return $resultado;

    } catch (Throwable $e) {

        $this->conx->rollback();

        error_log("Error al eliminar diálogo: " . $e->getMessage());

        return false;
    }
}

}

?>