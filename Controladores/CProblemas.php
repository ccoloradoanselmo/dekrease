<?php

require_once __DIR__.'/../Modelos/MProblemas.php';

class CProblemas extends conexion
{
    public $vista;


    public function listar()
    {   
        $problemas= new problemas();

        $resultado=$problemas->listar();

        $this->vista="listarProblemas.php";

        return $resultado;

    }

    public function insertar()
    {
        $descripcion=$_POST["descp"];

        $problemas= new problemas();

        $resultado=$problemas->insertar($descripcion);

        $this->vista="resultado.php";

        return $resultado;
    }

    public function formularioM()
    {
        $id=$_GET["id"];

        $problema= new problemas();

        $resultado=$problema->cogerId($id);

        $this->vista="FModificar.php";

        return $resultado;
    }

    public function modificar()
    {
        $id=$_POST["id"];
        $descripcion=$_POST["descp"];

        $problema=new problemas();

        $resultado=$problema->modificar($id,$descripcion);

        $this->vista="resultado.php";

        return $resultado;
    }


    public function formularioB()
    {
        $id=$_GET["id"];

        $problema=new problemas();
        $resultado=$problema->cogerId($id);

        $this->vista="VistaB.php";

        return $resultado;
    }

    public function eliminar()
    {
        $id=$_POST["id"];

        $problema=new problemas();
        $resultado=$problema->eliminar($id);

        $this->vista="resultado.php";

        return $resultado;
    }


}
?>