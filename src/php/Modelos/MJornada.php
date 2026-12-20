<?php
require_once __DIR__.'/MPartida.php';
require_once __DIR__.'/MDecision.php';
require_once __DIR__.'/MProblemas.php';
require_once __DIR__.'/MSecuencias.php';

class MJornada extends MPartida
{
    // Serializar también el alta inicial cuando hay dos pestañas abiertas.
    public function procesar(int $usuario, string $accion, array $datos = [])
    {
        $anterior = $_SESSION['sorteo'] ?? null;
        $this->conx->begin_transaction();
        try {
            if (!$this->fila("SELECT idUsuario FROM usuarios WHERE idUsuario=$usuario FOR UPDATE")) {
                throw new DomainException('Usuario inexistente.');
            }
            $resultado = $this->resolver($usuario, $accion, $datos);
            $this->conx->commit();
            return $resultado;
        } catch (Throwable $e) {
            $_SESSION['sorteo'] = $anterior;
            $this->conx->rollback();
            throw $e;
        }
    }

    private function fila($sql)
    {
        return $this->conx->query($sql)->fetch_assoc();
    }

    private function resolver($usuario, $accion, $datos)
    {
        if ($accion === 'resultado') return $this->resultado($usuario);
        $p = $this->fila("SELECT * FROM partidas WHERE idUsuario=$usuario
            AND jornadaActual <= 5 ORDER BY idPartida DESC LIMIT 1 FOR UPDATE");
        if (!$p) {
            if (in_array($accion, ['estado','secuencia'], true)) return ['estado'=>'menu'];
            if ($accion !== 'iniciar') throw new DomainException('No hay partida activa.');
            $id = $this->crearPartida($usuario);
            $_SESSION['sorteo'] = ['id'=>$id, 'jornada'=>0, 'estado'=>'secuencia', 'idSecuencia'=>1];
            $p = $this->obtenerPartida($id, $usuario);
        }
        $id = (int)$p['idPartida'];
        $n = (int)$p['jornadaActual'];
        $firmas = (new MDecision($this->conx))->obtenerDecisionesPartida($id);
        $faltan = 4 * $n - count($firmas);
        if ($faltan < 0 || $faltan > 4) throw new DomainException('Número de firmas incorrecto.');
        $fase = $_SESSION['sorteo'] ?? [];
        // Si se pierde la sesión, descontar las firmas ya guardadas en la partida.
        if (($fase['id'] ?? null) !== $id || ($fase['jornada'] !== $n && !($fase['jornada'] === 0 && $n === 1))
            || ($fase['faltan'] ?? 4) !== $faltan) {
            $fase = $faltan ? $this->preparar($id, $n, $faltan) : $this->secuencia($p);
            $_SESSION['sorteo'] = $fase;
        }
        $j = (int)$fase['jornada'];
        $estado = ['idPartida'=>$id, 'jornada'=>$j, 'estado'=>$fase['estado']];
        if (in_array($accion, ['firmar','entregar','terminar'], true)
            && ((int)($datos['idPartida'] ?? 0) !== $id || (int)($datos['jornada'] ?? -1) !== $j)) {
            throw new DomainException('La jornada ha cambiado. Recarga la partida.');
        }

        if ($fase['estado'] === 'secuencia') {
            if ($accion === 'terminar') {
                unset($_SESSION['sorteo']);
                if ($j > 0) $this->actualizarJornadaActual($id, $usuario);
                if ($j === 5) return ['estado'=>'finalizada'];
                $_SESSION['sorteo'] = $this->preparar($id, $j+1, 4);
                return ['estado'=>'despacho','jornada'=>$j+1];
            }
            if ($accion === 'secuencia') {
                $estado['dialogos'] = (new MSecuencias($this->conx))
                    ->cogerSecuencia($fase['idSecuencia'])->fetch_all(MYSQLI_ASSOC);
            } elseif (!in_array($accion, ['iniciar','estado'], true)) {
                throw new DomainException('Secuencia pendiente. Recarga la partida.');
            }
            return $estado;
        }

        if ($accion === 'secuencia') return $estado;
        $pendientes = $fase['problemas'];
        $activo = (int)($pendientes[0]['idProblema'] ?? 0);
        if (!$activo) throw new DomainException('No hay expedientes pendientes.');
        $firma = array_column($firmas, 'idDecision', 'idProblema')[$activo] ?? '';
        if ($accion === 'firmar') {
            $this->firmarDecision($p, (int)($datos['idDecision'] ?? 0), $activo, $firma);
            if (!$firma) $_SESSION['sorteo']['faltan'] = $faltan - 1;
            return ['guardada'=>true];
        }
        if ($accion === 'consultar' || $accion === 'entregar') {
            if ((int)($datos['idProblema'] ?? 0) !== $activo) throw new DomainException('Expediente desactualizado.');
            if ($accion === 'consultar') return ['idDecision'=>(string)$firma];
            if (!$firma) throw new DomainException('Falta la firma.');
            array_shift($_SESSION['sorteo']['problemas']);
            if (!$faltan) {
                $_SESSION['sorteo'] = $this->secuencia($p);
                $estado['estado'] = 'secuencia';
            }
            return $estado;
        }
        if ($accion === 'terminar') throw new DomainException('No hay secuencia pendiente.');
        $problemas = new problemas($this->conx);
        $decisiones = new MDecision($this->conx);
        foreach ($pendientes as &$problema) {
            $problema['imagenes'] = $problemas->obtenerImagenes($problema['idProblema']);
            $problema['decisiones'] = $decisiones->obtenerDecisionesProblema($problema['idProblema']);
        }
        return $estado + ['problemas'=>$pendientes];
    }

    private function preparar($id, $j, $faltan)
    {
        $lista = (new problemas($this->conx))->obtenerProblemasDisponibles($id);
        if (count($lista) < $faltan) throw new DomainException('Faltan problemas disponibles.');
        return ['id'=>$id, 'jornada'=>$j, 'estado'=>'despacho', 'faltan'=>$faltan,
            'problemas'=>array_slice($lista, 0, $faltan)];
    }

    private function secuencia($p)
    {
        $id = (int)$p['idPartida'];
        $j = (int)$p['jornadaActual'];
        $escena = (new MSecuencias($this->conx))->cogerIdSecuencia($j,$p['puntos'],$id);
        if (!$escena) throw new DomainException('No hay secuencia compatible.');
        return ['id'=>$id, 'jornada'=>$j, 'estado'=>'secuencia', 'faltan'=>0, 'idSecuencia'=>$escena];
    }

    private function resultado($usuario)
    {
        $fin = $this->fila("SELECT p.puntos,u.nombre,s.descripcion,s.idSecuencia FROM partidas p
            JOIN usuarios u ON p.idUsuario = u.idUsuario
            JOIN secuencias s ON s.jornada=5 AND p.puntos BETWEEN s.inicioRango AND s.finRango
            WHERE p.idUsuario=$usuario AND p.jornadaActual=6 ORDER BY p.idPartida DESC LIMIT 1");
        if (!$fin) return ['estado'=>'menu'];
        $filas = (new MSecuencias($this->conx))->cogerSecuencia($fin['idSecuencia'])->fetch_all(MYSQLI_ASSOC);
        return $fin + [
            'ultimo' => end($filas),
            'ranking' => $this->obtenerRanking()
        ];
    }
}
