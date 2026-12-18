<?php

require __DIR__.'/../Modelos/MSecuencias.php';

class CSecuencias{

    public $vista;

    function cargarFormulario(){
        $this->vista='anadirSecuencia.php';
        return;
    }

    function anadirSecuencia(){

        if(isset($_POST['descripion']) || isset($_POST['inicioRango']) || isset($_POST['finRango']) || isset($_POST['jornada'])){
           header('./index.php?error='.urlencode('No se puede dejar ninguna casilla vacía').'&c=CSecuencias&m=cargarFormulario');
        }

        $modelo = new MSecuencias();

        $resultado = $modelo->guardarSecuencia($_POST['descripcion'],$_POST['inicioRango'],$_POST['finRango'],$_POST['jornada']);

        header('./index.php?c=CSecuencias&m=listarSecuencias');

    }

    function listar(){
        $this->vista="listarSecuencias.php";
        $modelo = new MSecuencias();
        return $modelo->listarSecuencias();
    }


}

?>