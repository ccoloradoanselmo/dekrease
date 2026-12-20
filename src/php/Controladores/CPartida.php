<?php
require_once __DIR__ . '/../Modelos/MJornada.php';

class CPartida
{
    private function ejecutar($accion, $post = false)
    {
        if ($post && $_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            return ['error' => 'Se requiere POST.'];
        }
        try {
            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
            return (new MJornada())->procesar($_SESSION['id'], $accion, $post ? $_POST : $_GET);
        } catch (DomainException $e) {
            http_response_code(409);
            return ['error' => $e->getMessage()];
        } catch (Throwable $e) {
            error_log($e->getMessage());
            http_response_code(500);
            return ['error' => 'No se pudo actualizar la partida. Vuelve a intentarlo.'];
        }
    }

    public function cargarJornada()
    {
        return $this->ejecutar('iniciar', true);
    }
    public function estadoActual()
    {
        return $this->ejecutar('estado');
    }
    public function consultarDecision()
    {
        return $this->ejecutar('consultar');
    }
    public function firmarDecision()
    {
        return $this->ejecutar('firmar', true);
    }
    public function entregarProblema()
    {
        return $this->ejecutar('entregar', true);
    }
    public function cogerSecuencia()
    {
        return $this->ejecutar('secuencia');
    }
    public function terminarSecuencia()
    {
        return $this->ejecutar('terminar', true);
    }
    public function obtenerResultadoFinal()
    {
        return $this->ejecutar('resultado');
    }
}
