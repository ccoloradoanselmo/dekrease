<?php
require_once __DIR__.'/conexion.php';

class MDecision extends conexion
{
    public function obtenerProblema($idProblema)
    {
        $consulta = $this->conx->prepare("SELECT idProblema, descripcion FROM problemas WHERE idProblema = ?");
        $consulta->bind_param("i", $idProblema);
        $consulta->execute();
        return $consulta->get_result()->fetch_assoc();
    }

    public function listarDecisiones($idProblema)
    {
        $consulta = $this->conx->prepare("SELECT * FROM decisiones WHERE idProblema = ? ORDER BY idDecision");
        $consulta->bind_param("i", $idProblema);
        $consulta->execute();
        return $consulta->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function obtenerDecision($id, $idProblema)
    {
        $consulta = $this->conx->prepare("SELECT * FROM decisiones WHERE idDecision = ? AND idProblema = ?");
        $consulta->bind_param("ii", $id, $idProblema);
        $consulta->execute();
        return $consulta->get_result()->fetch_assoc();
    }

    public function guardar($id, $idProblema, $nombre, $puntos, $descripcion)
    {
        if ($id == 0) {
            $consulta = $this->conx->prepare("INSERT INTO decisiones (idProblema, nombre, puntos, descripcion)
                                             VALUES (?, ?, ?, ?)");
            $consulta->bind_param("isis", $idProblema, $nombre, $puntos, $descripcion);
        } else {
            // Al editar, la decisión sigue perteneciendo al mismo problema.
            $consulta = $this->conx->prepare("UPDATE decisiones SET nombre = ?, puntos = ?, descripcion = ?
                                             WHERE idDecision = ? AND idProblema = ?");
            $consulta->bind_param("sisii", $nombre, $puntos, $descripcion, $id, $idProblema);
        }
        return $consulta->execute();
    }

    public function eliminar($id, $idProblema)
    {
        $consulta = $this->conx->prepare("DELETE FROM decisiones WHERE idDecision = ? AND idProblema = ?");
        $consulta->bind_param("ii", $id, $idProblema);
        $consulta->execute();
        return $consulta->affected_rows === 1;
    }

    // Obtener las decisiones de un problema
    /*public function obtenerDecisionesProblema($idProblema)
    {
        $idProblema = (int) $idProblema;

        $sql = "SELECT idDecision, nombre, descripcion
                FROM decisiones
                WHERE idProblema = $idProblema";

        return $this->conx->query($sql)->fetch_all(MYSQLI_ASSOC);
    }

    // Registrar una decisión tomada
    public function registrarDecision($idPartida, $idDecision)
    {
        $idPartida = (int) $idPartida;
        $idDecision = (int) $idDecision;

        $sql = "INSERT INTO decisiones_partida
                (idPartida, idDecision)
                VALUES ($idPartida, $idDecision)";

        return $this->conx->query($sql);
    }

    // Obtener las decisiones tomadas en una partida
    public function obtenerDecisionesPartida($idPartida)
    {
        $idPartida = (int) $idPartida;

        $sql = "SELECT d.*
                FROM decisiones d
                JOIN decisiones_partida dp
                    ON d.idDecision = dp.idDecision
                WHERE dp.idPartida = $idPartida";

        return $this->conx->query($sql)->fetch_all(MYSQLI_ASSOC);
    }

    // Comprobar si un problema ya ha sido resuelto
    public function problemaResuelto($idPartida, $idProblema)
    {
        $idPartida = (int) $idPartida;
        $idProblema = (int) $idProblema;

        $sql = "SELECT d.idDecision
                FROM decisiones d
                JOIN decisiones_partida dp
                    ON d.idDecision = dp.idDecision
                WHERE dp.idPartida = $idPartida
                AND d.idProblema = $idProblema";

        return $this->conx->query($sql)->num_rows > 0;
    }*/
}
