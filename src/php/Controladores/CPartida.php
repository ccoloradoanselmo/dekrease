<?php
require_once __DIR__ . '/../Modelos/MJornada.php';

class CPartida
{
    // Reunimos las comprobaciones que comparten todas las acciones de la partida
    private function ejecutar($accion, $post = false)
    {
        if ($post && $_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            return ['error' => 'Se requiere POST.'];
        }
        try {
            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
            // Usamos la cuenta conectada para saber a quien pertenece la partida
            return (new MJornada())->procesar($_SESSION['id'], $accion, $post ? $_POST : $_GET);
        } catch (DomainException $e) {
            http_response_code(409);
            // Si la jugada ya no es posible explicamos el motivo al jugador
            return ['error' => $e->getMessage()];
        } catch (Throwable $e) {
            // Guardamos el detalle del fallo y mostramos un aviso sencillo
            error_log($e->getMessage());
            http_response_code(500);
            return ['error' => 'No se pudo actualizar la partida. Vuelve a intentarlo.'];
        }
    }

    // Preparamos la jornada al entrar desde el inicio
    public function cargarJornada()
    {
        return $this->ejecutar('iniciar', true);
    }
    // Consultamos el progreso sin crear otra partida
    public function estadoActual()
    {
        return $this->ejecutar('estado');
    }
    // Revisamos si ya hay una medida firmada para el expediente
    public function consultarDecision()
    {
        return $this->ejecutar('consultar');
    }
    // Guardamos la medida que el jugador acaba de firmar
    public function firmarDecision()
    {
        return $this->ejecutar('firmar', true);
    }
    // Confirmamos la entrega para dar paso al siguiente expediente o escena
    public function entregarProblema()
    {
        return $this->ejecutar('entregar', true);
    }
    // Pedimos las frases y las ilustraciones de la escena pendiente
    public function cogerSecuencia()
    {
        return $this->ejecutar('secuencia');
    }
    // Avisamos de que el jugador ha terminado de leer la escena
    public function terminarSecuencia()
    {
        return $this->ejecutar('terminar', true);
    }
    // Pedimos el desenlace y las mejores puntuaciones
    public function obtenerResultadoFinal()
    {
        return $this->ejecutar('resultado');
    }
}
