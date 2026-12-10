<?php

require_once __DIR__.'/../Modelos/MPartida.php';

class CPartida
{
    public function crearPartida($idUsuario)
    {
        $partida = new MPartida();

        return $partida->crearPartida($idUsuario);
    }

    public function listarPartidas($idUsuario)
    {
        $partida = new MPartida();

        return $partida->listarPartidas($idUsuario);
    }

    public function cargarPartida($idUsuario)
    {
        $partida = new MPartida();

        return $partida->cargarPartida($idUsuario);
    }

    public function actualizarJornadaActual($idPartida)
    {
        $partida = new MPartida();

        return $partida->actualizarJornadaActual($idPartida);
    }

    public function actualizarPuntos($idPartida, $puntos)
    {
        $partida = new MPartida();

        return $partida->actualizarPuntos($idPartida, $puntos);
    }

    public function obtenerPartida($idPartida, $idUsuario)
    {
        $partida = new MPartida();

        return $partida->obtenerPartida($idPartida, $idUsuario);
    }
}
