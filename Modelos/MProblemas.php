<?php

require_once __DIR__.'/conexion.php';

class problemas extends conexion
{
    public function listar()
    {
        $mostrar="SELECT p.idProblema, p.descripcion, pi.imagen FROM problemas p LEFT JOIN problemas_imagenes pi ON p.idProblema=pi.idProblema
                ORDER BY p.idProblema, pi.imagen";
                //p es la tabla problemas y pi la de problemas iamgenes
                //esta funcion es para que en listar traenos tambien las imagenes

        return $this->conx->query($mostrar);
    }

    public function insertar($descripcion,$nombres)
    {
        $this->conx->begin_transaction(); //empezamos la transacion

        try
        {
            //Insertamos la descripcion del problema (lo hacemos con una consulta preparada) ya  que la tabla problemas solo tiene descripcion
            $consulta=$this->conx->prepare("INSERT INTO problemas (descripcion) VALUES (?)");
            $consulta->bind_param("s",$descripcion); //como la consulta preparada espera un string ponemos s y la variable que vamos a insertar 
            $consulta->execute();

            //Una vez insertada como necesitamos el id para la tabla imagenes para asociar el problema con las imagens de el mismo utilizamos la funcion de insert id
            $idProblema=$this->conx->insert_id;

            if(count($nombres)>0) //Esto cuenta los nombres de larray, en el caso de no haber se va directamente al commit 
            {
                //Simplemente preparamos una vez la consulta de la imagen
                $consultaImagen=$this->conx->prepare("INSERT INTO problemas_imagenes (idProblema,imagen) VALUES (?,?)");

                //Y aqui en cada vuelta se se coge el id per ocon el nombre de la iamgen correspondiente a la vuelta
                foreach($nombres as $nombre)
                {
                    $consultaImagen->bind_param("is",$idProblema,$nombre); //Aqui ponemos is porque espera un int y un string
                    $consultaImagen->execute();
                }
            }

            //Si todo salio correctamente, se ejecuta (y se devuelve ture para utilizarlo en la vista)
            $this->conx->commit();
            return true;
        }
        catch(mysqli_sql_exception $e)
        {
            // Si falla alguna consulta, deshago todas las inserciones de este alta.
            $this->conx->rollback();
            return false;
        }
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

        }

        return true;
    }

    public function cogerId($id)
    {
        $mostrar="SELECT * FROM problemas WHERE idProblema=$id";
        $resultado=$this->conx->query($mostrar);
        return $resultado->fetch_array();
    }

    /*Funcion par acoger las imagenes de un prpblema (si tiene dos filas en la tabla probelams_imagenes se cogen ahi) */
    public function obtenerImagenes($id)
    {
        $consulta=$this->conx->prepare("SELECT imagen FROM problemas_imagenes WHERE idProblema=?"); 
        $consulta->bind_param("i",$id);
        $consulta->execute();

        $resultado=$consulta->get_result();//Con get result delvuelvo las filas que ha dado el select (pq esa consulta puede devolver varias)
        $nombres=[];

        while($fila=$resultado->fetch_assoc()) //leemos uan fila en cada vuelta
        {
            $nombres[]=$fila["imagen"]; //y aqui cogemos el valor de la columna imagne y lo metemos en el array
        }

        return $nombres;
    }
}

?>