<?php
require_once __DIR__.'/conexion.php';

class MSecuencias extends conexion
{
    // Ordenamos las frases con sus ilustraciones para contar la historia en el orden previsto
    public function cogerSecuencia($idSecuencia)
    {
        $stmt = $this->conx->prepare('SELECT d.textoDialogo, d.personaje, d.orden, i.imagen
            FROM dialogos d JOIN dialogos_imagenes i ON i.idDialogo = d.idDialogo
            WHERE d.idSecuencia = ? ORDER BY d.orden, d.idDialogo');
        $stmt->bind_param('i', $idSecuencia);
        $stmt->execute();
        return $stmt->get_result();
    }

    // Damos prioridad a las escenas ligadas a las decisiones del jugador y sorteamos los empates
    public function cogerIdSecuencia($jornada, $puntos, $idPartida)
    {
        // Sin requisitos o con al menos una decisión coincidente de esta partida.
        $stmt = $this->conx->prepare('SELECT s.idSecuencia FROM secuencias s
            WHERE s.jornada = ? AND ? BETWEEN s.inicioRango AND s.finRango
            AND (NOT EXISTS (SELECT 1 FROM secuencias_decisiones sd WHERE sd.idSecuencia = s.idSecuencia)
                OR EXISTS (SELECT 1 FROM secuencias_decisiones sd
                    JOIN decisiones_partida dp ON dp.idDecision = sd.idDecision
                    WHERE sd.idSecuencia = s.idSecuencia AND dp.idPartida = ?))
            ORDER BY EXISTS (SELECT 1 FROM secuencias_decisiones esp
                WHERE esp.idSecuencia = s.idSecuencia) DESC, RAND() LIMIT 1');
        $stmt->bind_param('iii', $jornada, $puntos, $idPartida);
        $stmt->execute();
        return $stmt->get_result()->fetch_column() ?: null;
    }
}
