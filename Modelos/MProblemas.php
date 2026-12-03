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
        $mod="UPDATE problemas SET descp='$desc' WHERE id='$id'";

        return $this->conx->query($mod);
    }

    public function eliminar($id)
    {
        $eli="DELETE FROM problemas WHERE id='$id'";

        return $this->conx->query($eli);
    }

    public function cogerId($id)
    {
        $mostrar="SELECT * FROM problemas WHERE id=$id";
        $resultado=$this->conx->query($mostrar);
        return $resultado->fetch_array();
    }
}

?>