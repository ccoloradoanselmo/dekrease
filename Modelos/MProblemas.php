<?php

require_once __DIR__.'/conexion.php';

class problemas extends conexion
{
    public function listar()
    {
        $mostrar="SELECT * FROM problemas";

        return $this->conx->query($mostrar);
    }

    public function insertar($desc)
    {
        $insertar="INSERT INTO problemas(descripcion) VALUES ('$desc')";

        return $this->conx->query($desc);
    }

    public function modificar($id,$desc)
    {
        $mod="UPDATE problemas SET descp='$desc' WHERE idProblema='$id'";

        return $this->conx->query($mod);
    }

    public function eliminar($id)
    {
        $borrar="DELETE FROM problemas WHERE idProblema=$id";

        $resultado=$this->conx->query($borrar);

        if($resultado==false)
        {
            if($this->conx->errno==1451)
            {
                return "No se puede eliminar el problema porque está asociado a una partida";
            }

            return "Error al eliminar el problema";
        

        return true;

        }
    }

    public function cogerId($id)
    {
        $mostrar="SELECT * FROM problemas WHERE idProblema=$id";
        $resultado=$this->conx->query($mostrar);
        return $resultado->fetch_array();
    }
}

?>