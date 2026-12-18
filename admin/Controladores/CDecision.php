<?php
require_once __DIR__.'/../Modelos/MDecision.php';

class CDecision
{
    public $vista;
    public $mensaje = "";
    public $problema;
    private $modelo;
    private $idProblema;

    public function __construct()
    {
        $this->modelo = new MDecision();
        // Los enlaces envían el problema por GET y los formularios por POST.
        $this->idProblema = filter_var($_POST['idProblema'] ?? $_GET['idProblema'] ?? 0, FILTER_VALIDATE_INT);
        $this->problema = $this->modelo->obtenerProblema($this->idProblema);

        if (!$this->problema) {
            header('Location: index.php?c=CProblemas&m=listar');
            exit;
        }
    }

    public function listar()
    {
        $this->vista = 'listarDecisiones.php';
        return $this->modelo->listarDecisiones($this->idProblema);
    }

    public function formulario()
    {
        $this->vista = 'formularioDecision.php';
        if (!isset($_GET['id'])) {
            return null;
        }

        $id = filter_var($_GET['id'], FILTER_VALIDATE_INT);
        $decision = $this->modelo->obtenerDecision($id, $this->idProblema);
        if (!$decision) {
            $this->mensaje = 'La decisión no existe en este problema.';
            return $this->listar();
        }
        return $decision;
    }

    public function guardar()
    {
        $id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);
        $nombre = trim($_POST['nombre'] ?? '');
        $puntos = filter_var($_POST['puntos'] ?? '', FILTER_VALIDATE_INT);
        $descripcion = trim($_POST['descripcion'] ?? '');

        if ($id === false || $id < 0 || ($id > 0 && !$this->modelo->obtenerDecision($id, $this->idProblema))) {
            $this->mensaje = 'La decisión no existe en este problema.';
            return $this->listar();
        }

        // Si hay un error, conservamos lo escrito en el formulario.
        $this->vista = 'formularioDecision.php';
        $datos = ['idDecision' => $id, 'nombre' => $nombre, 'puntos' => $puntos, 'descripcion' => $descripcion];
        if ($nombre === '' || $descripcion === '' || $puntos === false || $puntos < -32768 || $puntos > 32767) {
            $this->mensaje = 'Revisa el nombre, los puntos y la descripción.';
            return $datos;
        }

        try {
            $guardada = $this->modelo->guardar($id, $this->idProblema, $nombre, $puntos, $descripcion);
        } catch (mysqli_sql_exception $e) {
            $guardada = false;
        }
        if ($guardada) {
            $this->volverAlListado($id ? 'modificada' : 'añadida');
        }
        $this->mensaje = 'No se pudo guardar la decisión.';
        return $datos;
    }

    public function confirmarBorrado()
    {
        $id = filter_var($_GET['id'] ?? 0, FILTER_VALIDATE_INT);
        $decision = $this->modelo->obtenerDecision($id, $this->idProblema);
        if (!$decision) {
            $this->mensaje = 'La decisión no existe en este problema.';
            return $this->listar();
        }
        $this->vista = 'eliminarDecision.php';
        return $decision;
    }

    public function eliminar()
    {
        $id = filter_var($_POST['id'] ?? 0, FILTER_VALIDATE_INT);
        try {
            if ($this->modelo->eliminar($id, $this->idProblema)) {
                $this->volverAlListado('eliminada');
            }
            $this->mensaje = 'La decisión no existe en este problema.';
        } catch (mysqli_sql_exception $e) {
            $this->mensaje = 'No se pudo eliminar la decisión.';
            if ($e->getCode() == 1451) {
                $this->mensaje = 'No se puede eliminar la decisión porque tiene registros asociados.';
            }
        }
        return $this->listar();
    }

    // Al recargar el listado no se vuelve a enviar el formulario.
    private function volverAlListado($estado)
    {
        header('Location: index.php?c=CDecision&m=listar&idProblema='.$this->idProblema.'&estado='.urlencode($estado));
        exit;
    }
}
