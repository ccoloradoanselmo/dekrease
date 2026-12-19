<?php

require __DIR__."/../Modelos/MDialogos.php";
require __DIR__."/../Modelos/MSecuencias.php";

class CDialogos{

    public $vista;

    function listarDialogos(){
        $modeloSecuencias = new MSecuencias();
        $modeloDialogos = new MDialogos();

        $secuencia=$modeloSecuencias->obtenerSecuenciaPorId($_GET['idSecuencia']);
        $dialogos=$modeloDialogos->listarDialogos();
        $this->vista="listarDialogos.php";
        return [$secuencia,$dialogos];
    }

    function cargarFormulario() {

        $idSecuencia = $_POST['idSecuencia'] ?? $_GET['idSecuencia'] ?? null;

        if (!$idSecuencia) {
            header('Location: index.php?c=CSecuencias&m=listar');
            exit;
        }

        $modeloSecuencias = new MSecuencias();

        $secuencia = $modeloSecuencias->obtenerSecuenciaPorId($idSecuencia);

        if (!$secuencia) {
            header('Location: index.php?c=CSecuencias&m=listar');
            exit;
        }

        $this->vista = 'anadirDialogo.php';

        return $secuencia;
    }


    function anadirDialogo() {

        $idSecuencia = $_POST['idSecuencia'] ?? null;
        $texto = trim($_POST['textoDialogo'] ?? '');

        if (!$idSecuencia || $texto === '') {
            header('Location: index.php?c=CDialogos&m=cargarFormulario&idSecuencia=' . urlencode($idSecuencia));
            exit;
        }

        // Comprobar que se ha seleccionado una imagen
        if (!isset($_FILES['imagen']) || $_FILES['imagen']['error'] !== UPLOAD_ERR_OK) {
            header('Location: index.php?c=CDialogos&m=cargarFormulario&idSecuencia=' . urlencode($idSecuencia) . '&error=' . urlencode('Debes seleccionar una imagen'));
            exit;
        }

        // Comprobar que es una imagen válida
        $informacionImagen = getimagesize($_FILES['imagen']['tmp_name']);

        if ($informacionImagen === false) {
            header('Location: index.php?c=CDialogos&m=cargarFormulario&idSecuencia=' . urlencode($idSecuencia) . '&error=' . urlencode('El archivo seleccionado no es una imagen válida'));
            exit;
        }

        // Comprobar el tipo de imagen
        $tiposPermitidos = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp'
        ];

        $tipo = $informacionImagen['mime'];

        if (!isset($tiposPermitidos[$tipo])) {
            header('Location: index.php?c=CDialogos&m=cargarFormulario&idSecuencia=' . urlencode($idSecuencia) . '&error=' . urlencode('Formato de imagen no permitido'));
            exit;
        }

        // Límite de 5 MB
        if ($_FILES['imagen']['size'] > 5 * 1024 * 1024) {
            header('Location: index.php?c=CDialogos&m=cargarFormulario&idSecuencia=' . urlencode($idSecuencia) . '&error=' . urlencode('La imagen no puede superar los 5 MB'));
            exit;
        }

        // Carpeta donde se guardarán las imágenes
        $carpeta = __DIR__ . '/../../src/js/resources/img/';

        if (!is_dir($carpeta)) {
            mkdir($carpeta, 0775, true);
        }

        // Crear un nombre único para la imagen
        $nombreImagen = basename($_FILES['imagen']['name']);

        $rutaImagen = $carpeta . $nombreImagen;

        if (!move_uploaded_file($_FILES['imagen']['tmp_name'], $rutaImagen)) {
            header('Location: index.php?c=CDialogos&m=cargarFormulario&idSecuencia=' . urlencode($idSecuencia) . '&error=' . urlencode('No se pudo subir la imagen'));
            exit;
        }

        // Guardar el diálogo y su imagen
        $modelo = new MDialogos();

        $orden = $modelo->siguienteOrden($idSecuencia);

        $guardado = $modelo->guardarDialogo(
            $texto,
            $idSecuencia,
            $orden,
            $nombreImagen
        );

        if (!$guardado) {

            // Eliminar la imagen si falla el guardado en la base de datos
            unlink($rutaImagen);

            header('Location: index.php?c=CDialogos&m=cargarFormulario&idSecuencia=' . urlencode($idSecuencia) . '&error=' . urlencode('No se pudo guardar el diálogo'));
            exit;
        }

        header('Location: index.php?c=CDialogos&m=listarDialogos&idSecuencia=' . urlencode($idSecuencia));
        exit;
    }

    function cargarModificar(){

        $idDialogo = $_POST['idDialogo'];

        $modeloDialogos = new MDialogos();
        $modeloSecuencias = new MSecuencias();

        $dialogo = $modeloDialogos->obtenerDialogoPorId($idDialogo);

        if (!$dialogo) {
            header('Location: index.php?c=CSecuencias&m=listar');
            exit;
        }

        $secuencia = $modeloSecuencias->obtenerSecuenciaPorId(
            $dialogo['idSecuencia']
        );

        $this->vista = 'modificarDialogo.php';

        return [
            'dialogo' => $dialogo,
            'secuencia' => $secuencia
        ];
    }

    function volverModificar($idDialogo, $error) {

        header(
            'Location: index.php?c=CDialogos&m=cargarModificar&idDialogo='
            . urlencode($idDialogo)
            . '&error=' . urlencode($error)
        );

        exit;
    }

    function modificarDialogo(){

        $idDialogo = $_POST['idDialogo'];
        $idSecuencia = $_POST['idSecuencia'];
        $texto = trim($_POST['textoDialogo']);

        $modelo = new MDialogos();

        // Obtener el diálogo actual
        $dialogo = $modelo->obtenerDialogoPorId($idDialogo);

        if (!$dialogo || (int)$dialogo['idSecuencia'] !== (int)$idSecuencia) {
            exit('El diálogo no pertenece a esta secuencia.');
        }

        $nombreImagen = null;
        $rutaImagen = null;

        // Comprobar si se ha seleccionado una nueva imagen
        if ($_FILES['imagen']['error'] !== UPLOAD_ERR_NO_FILE) {

            if ($_FILES['imagen']['error'] !== UPLOAD_ERR_OK) {
                header('Location: index.php?c=CDialogos&m=cargarModificar&idDialogo='.urlencode($idDialogo).'&error=' . urlencode('Error al subir la imagen'));
                exit;
            }

            // Comprobar que sea una imagen válida
            $informacionImagen = getimagesize($_FILES['imagen']['tmp_name']);

            if ($informacionImagen === false) {
                header('Location: index.php?c=CDialogos&m=cargarModificar&idDialogo='.urlencode($idDialogo).'&error=' . urlencode('El archivo seleccionado no es una imagen válida.'));
                exit;
            }

            $tiposPermitidos = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp'
            ];

            $tipo = $informacionImagen['mime'];

            if (!isset($tiposPermitidos[$tipo])) {
                header('Location: index.php?c=CDialogos&m=cargarModificar&idDialogo='.urlencode($idDialogo).'&error=' . urlencode('Formato de imagen no permitido.'));
                exit;
            }

            if ($_FILES['imagen']['size'] > 5 * 1024 * 1024) {
                header('Location: index.php?c=CDialogos&m=cargarModificar&idDialogo='.urlencode($idDialogo).'&error=' . urlencode('La imagen no puede superar los 5 MB.'));
                exit;
            }

            // Conservar el nombre original
            $nombreImagen = basename($_FILES['imagen']['name']);

            // Comprobar que el nombre no contenga caracteres peligrosos
            if (!preg_match('/^[a-zA-Z0-9._-]+$/', $nombreImagen)) {
                header('Location: index.php?c=CDialogos&m=cargarModificar&idDialogo='.urlencode($idDialogo).'&error=' . urlencode('El nombre del archivo no es válido.'));
                exit;
            }

            // Comprobar que la extensión corresponda al tipo real
            $extension = strtolower(pathinfo($nombreImagen, PATHINFO_EXTENSION));

            if ($extension !== $tiposPermitidos[$tipo]) {
                header('Location: index.php?c=CDialogos&m=cargarModificar&idDialogo='.urlencode($idDialogo).'&error=' . urlencode('La extensión de la imagen no coincide con su formato.'));
                exit;
            }

            $carpeta = __DIR__ . '/../../src/js/resources/img/';

            if (!is_dir($carpeta)) {
                mkdir($carpeta, 0775, true);
            }

            $rutaImagen = $carpeta . $nombreImagen;


            if (!move_uploaded_file($_FILES['imagen']['tmp_name'], $rutaImagen)) {
                header('Location: index.php?c=CDialogos&m=cargarModificar&error=' . urlencode('No se pudo guardar la imagen.'));
                exit;
            }
        }

        // Modificar en la base de datos
        $resultado = $modelo->modificarDialogo(
            $idDialogo,
            $texto,
            $nombreImagen
        );

        if (!$resultado) {
            header('Location: index.php?c=CDialogos&m=listarDialogos&idSecuencia=' . urlencode($idSecuencia));
            exit;
        }

        // Si se ha cambiado la imagen, eliminar la anterior
        if (
            $nombreImagen !== null &&
            !empty($dialogo['imagen']) &&
            $dialogo['imagen'] !== $nombreImagen
        ) {
            $rutaAnterior = __DIR__ . '/../../src/img/dialogos/' . $dialogo['imagen'];

            if (file_exists($rutaAnterior)) {
                unlink($rutaAnterior);
            }
        }

        header('Location: index.php?c=CDialogos&m=listarDialogos&idSecuencia=' . urlencode($idSecuencia));
        exit;
    }

    function cargarEliminar(){

        $idDialogo = $_POST['idDialogo'] ?? null;

        if (!$idDialogo) {
            header('Location: index.php?c=CSecuencias&m=listar');
            exit;
        }

        $modelo = new MDialogos();

        $dialogo = $modelo->obtenerDialogoPorId($idDialogo);

        if (!$dialogo) {
            header('Location: index.php?c=CSecuencias&m=listar');
            exit;
        }

        $this->vista = 'confirmarEliminarDialogo.php';

        return $dialogo;
    }

    function eliminarDialogo(){

        $idDialogo = $_POST['idDialogo'] ?? null;
        $idSecuencia = $_POST['idSecuencia'] ?? null;

        if (!$idDialogo || !$idSecuencia) {
            header('Location: index.php?c=CSecuencias&m=listar');
            exit;
        }

        $modelo = new MDialogos();

        // Obtener el diálogo y su imagen
        $dialogo = $modelo->obtenerDialogoPorId($idDialogo);

        // Comprobar que pertenece a la secuencia indicada
        if (!$dialogo || (int)$dialogo['idSecuencia'] !== (int)$idSecuencia) {
            header('Location: index.php?c=CDialogos&m=listarDialogos&idSecuencia=' . urlencode($idSecuencia));
            exit;
        }

        // Eliminar los registros de la base de datos
        $resultado = $modelo->eliminarDialogo($idDialogo);

        if (!$resultado) {
            header('Location: index.php?c=CDialogos&m=listarDialogos&idSecuencia=' . urlencode($idSecuencia) . '&error=' . urlencode('No se pudo eliminar el diálogo.'));
            exit;
        }

        // Eliminar el archivo físico de la imagen
        if (!empty($dialogo['imagen'])) {

            $rutaImagen = __DIR__ . '/../../src/js/resources/img/' . $dialogo['imagen'];

            if (file_exists($rutaImagen)) {
                unlink($rutaImagen);
            }
        }

        header('Location: index.php?c=CDialogos&m=listarDialogos&idSecuencia=' . urlencode($idSecuencia));
        exit;
    }

}

?>