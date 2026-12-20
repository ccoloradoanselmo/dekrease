<?php

require __DIR__.'/../Modelos/MSecuencias.php';

class CSecuencias{

    public $vista;

    function cargarFormulario(){
        $this->vista='anadirSecuencia.php';
        return;
    }

    function anadirSecuencia(){

        if(empty($_POST['descripcion']) || empty($_POST['inicioRango']) || empty($_POST['finRango']) || empty($_POST['jornada'])){
            header('Location:./Vistas/anadirSecuencia.php?error='.urlencode('No se puede dejar ninguna casilla vacía'));
            exit;
        }

        if($_POST['inicioRango'] > $_POST['finRango']){
            header('Location:./Vistas/anadirSecuencia.php?error='.urlencode('El rango inicial no puede ser mayor que el rango final'));
            exit;
        }

        if($_POST['jornada'] < 1 || $_POST['jornada'] > 5){
            header('Location:./Vistas/anadirSecuencia.php?error='.urlencode('La jornada debe estar entre 1 y 5'));
            exit;
        }

        $modelo = new MSecuencias();

        $resultado = $modelo->guardarSecuencia($_POST['descripcion'],$_POST['inicioRango'],$_POST['finRango'],$_POST['jornada']);

        header('Location:./index.php?c=CSecuencias&m=listar');
        exit;

    }

    function listar(){
        $this->vista="listarSecuencias.php";
        $modelo = new MSecuencias();
        return $modelo->listarSecuencias();
    }

    // CARGAR FORMULARIO DE MODIFICACIÓN
    function cargarModificar(){

        $modelo = new MSecuencias();

        echo $_GET['idSecuencia'];
        $secuencia = $modelo->obtenerSecuenciaPorId($_GET['idSecuencia']);


        $this->vista = 'anadirSecuencia.php';
        return $secuencia;
    }

    // MODIFICAR SECUENCIA
    function modificar(){

        if(empty($_POST['descripcion']) || empty($_POST['inicioRango']) || empty($_POST['finRango']) || empty($_POST['jornada'])){
            header('Location:./index.php?c=CSecuencias&m=cargarModificar&idSecuencia='.$_POST['idSecuencia'].'&error='.urlencode('No se puede dejar ninguna casilla vacía'));
            exit;
        }

        if($_POST['inicioRango'] > $_POST['finRango']){
            header('Location:./index.php?c=CSecuencias&m=cargarModificar&idSecuencia='.$_POST['idSecuencia'].'&error='.urlencode('El rango inicial no puede ser mayor que el rango final'));
            exit;
        }

        if($_POST['jornada'] < 1 || $_POST['jornada'] > 5){
            header('Location:./index.php?c=CSecuencias&m=cargarModificar&idSecuencia='.$_POST['idSecuencia'].'&error='.urlencode('La jornada debe estar entre 1 y 5'));
            exit;
        }

        $modelo = new MSecuencias();

        $modelo->modificarSecuencia(
            $_POST['idSecuencia'],
            $_POST['descripcion'],
            $_POST['inicioRango'],
            $_POST['finRango'],
            $_POST['jornada']
        );

        header('Location:./index.php?c=CSecuencias&m=listar');
        exit;
    }

    // BORRAR SECUENCIA
    function borrar(){

        $modelo = new MSecuencias();

        $modelo->borrarSecuencia($_POST['idSecuencia']);

        header('Location:./index.php?c=CSecuencias&m=listar');
        exit;
    }

    function cargarEliminar(){

        $modelo = new MSecuencias();

        $respuesta = $modelo->obtenerSecuenciaPorId($_GET['idSecuencia']);

        $this->vista = 'eliminarSecuencia.php';

        return $respuesta;
    }

}

?>