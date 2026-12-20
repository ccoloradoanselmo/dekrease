<?php

require_once __DIR__.'/conexion.php';

class MPartida extends conexion
{
    // Se ejecuta dentro de la transacción de la jornada, con la partida bloqueada.
    protected function firmarDecision($partida, $idDecision, $problema, $previa)
    {
        $modelo = new MDecision($this->conx);
        $decision = $modelo->obtenerDecision($idDecision);
        // La medida elegida debe pertenecer al expediente de la mesa
        if (!$decision || $decision['idProblema'] != $problema) {
            throw new DomainException('Decisión ajena al expediente activo.');
        }
        // Una firma repetida no puede cambiar la medida ni sumar puntos otra vez
        if ($previa) {
            if ($previa != $idDecision) throw new DomainException('Ya existe una firma.');
            return;
        }
        $id = $partida['idPartida'];
        $modelo->registrarDecision($id, $idDecision);
        $this->actualizarPuntos($id, $decision['puntos'], $partida['idUsuario']);
    }

    // Crear una partida
    public function crearPartida($idUsuario)
    {
        $idUsuario = (int) $idUsuario;

        $sql = "INSERT INTO partidas (idUsuario)
                VALUES ($idUsuario)";

        $this->conx->query($sql);

        return $this->conx->insert_id;
    }

    // Mostramos hasta diez jugadores con su mejor partida terminada
    public function obtenerRanking()
    {
        // En caso de empate va primero la cuenta con el identificador menor
        $sql = "SELECT u.nombre, MAX(p.puntos) AS puntos
                FROM partidas p
                JOIN usuarios u ON p.idUsuario = u.idUsuario
                WHERE p.jornadaActual = 6
                GROUP BY u.idUsuario, u.nombre
                ORDER BY puntos DESC, u.idUsuario ASC
                LIMIT 10";

        return $this->conx->query($sql)->fetch_all(MYSQLI_ASSOC);
    }

    // Listar las partidas del usuario
    public function listarPartidas($idUsuario)
    {
        $idUsuario = (int) $idUsuario;

        $sql = "SELECT * FROM partidas
                WHERE idUsuario = $idUsuario
                ORDER BY idPartida DESC";

        $resultado = $this->conx->query($sql);

        return $resultado->fetch_all(MYSQLI_ASSOC);
    }

    // Cargar la partida en curso
    public function cargarPartida($idUsuario)
    {
        $idUsuario = (int) $idUsuario;

        // Las cinco primeras jornadas corresponden a partidas en curso
        $sql = "SELECT * FROM partidas
                WHERE idUsuario = $idUsuario
                AND jornadaActual <= 5
                ORDER BY idPartida DESC
                LIMIT 1";

        $resultado = $this->conx->query($sql);

        return $resultado->fetch_assoc();
    }

    // Incrementar la jornada actual
    public function actualizarJornadaActual($idPartida, $idUsuario) {
        $idUsuario = (int) $idUsuario;
        $idPartida = (int) $idPartida;

        // Al pasar de la quinta jornada a la sexta la partida queda cerrada
        $sql = "UPDATE partidas
                SET jornadaActual = jornadaActual + 1
                WHERE idPartida = $idPartida AND idUsuario = $idUsuario
                AND jornadaActual <= 5";

        return $this->conx->query($sql);
    }

    // Actualizar los puntos
    public function actualizarPuntos($idPartida, $puntos, $idUsuario) {
        $idUsuario = (int) $idUsuario;
        $idPartida = (int) $idPartida;
        $puntos = (int) $puntos;

        $sql = "UPDATE partidas
                SET puntos = puntos + $puntos
                WHERE idPartida = $idPartida AND idUsuario = $idUsuario
                AND jornadaActual < 6";

        return $this->conx->query($sql);
    }

    // Obtener una partida concreta
    public function obtenerPartida($idPartida, $idUsuario)
    {
        $idPartida = (int) $idPartida;
        $idUsuario = (int) $idUsuario;

        $sql = "SELECT * FROM partidas
                WHERE idPartida = $idPartida
                AND idUsuario = $idUsuario";

        $resultado = $this->conx->query($sql);

        return $resultado->fetch_assoc();
    }
}
