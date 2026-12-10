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

            if(count($nombres)>0) //Esto cuenta los nombres del array, en el caso de no haber se va directamente al commit 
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

            $this->vista="resultado.php"; /*Si ha obtneido un flase durante la funcion se setea esta vista para ver los fallos */
        }
    }

    private function guardarImagenes($imagenes,$carpeta,&$nombres)
    {
        foreach($imagenes["name"] as $posicion=>$nombre)/*Recorremoes el array imagens, como es bidimensional cogemso el campo name
                                                           y por cada nombre de la lista guardamos la posicion en $posicion y el valor en $nombre, como hice en validar */
        {
            if($imagenes["error"][$posicion]===UPLOAD_ERR_OK) //Si esta imagen llega bien, la guardo
            {
                $nombre=basename($nombre); //Aqui me quedo solo con el nombre del archivo por ejemplo justicia.png
                $origen=$imagenes["tmp_name"][$posicion]; //Ahora con la posicion en la que estamos bsuco donde ha dejado php la imagen de manera temporal
                $destino=$carpeta.$nombre; //ahora uno la carptea con el nombre para saber donde esta el archivo (la carpeta se la pasamos por parametro)

                
                $archivo=@fopen($destino,"x"); //esto es como ficheros de c, con el modo x creo un archivo vacio y reservo ese nombre si el archivo no existe o 
                                                //o deja crearlo fopen devuelve false


                if($archivo===false)
                {
                    return false;
                }

                fclose($archivo); //cerramos el archivo
                $nombres[]=$nombre; //pongo el nombre en el array para que el controlador sepa que archivos he creado

                //Finalmente con el move upload muevo la imagen temporal al destino que he reservado y si falla devuelve false
                if(!move_uploaded_file($origen,$destino))
                {
                    return false;
                }
            }
        }

        return true;
    }

    public function formularioM()
    {
        $id=$_GET["id"];

        $problema=new problemas();

        $resultado=$problema->cogerId($id);
        $resultado["imagenes"]=$problema->obtenerImagenes($id); //Para modificar necesitamos tanto la descripcion como las imagenes
                                                                //por eso llamamos a la funcion de obtener imagens

        $this->vista="FModificar.php";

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
        $id=$_POST["id"]; //cogemos el id del problema de la fila que hemos seleccionado en listar
        $problema=new problemas();

        //Aqui utilizo la funcion de obtnerimagenes para guardar el nombre antes de que el borrado en cascada borre la fila
        $nombres=$problema->obtenerImagenes($id);

        //Borro el problema en la base de datos
        $resultado=$problema->eliminar($id);

        //si se ha borrado en la bd, se borran en la carpeta. Esto nos permite controlar que si el borrado en la base de datos
        //sale mal no se borre el archivo 
        if($resultado===true)
        {
            $carpeta=__DIR__."/../imagenes/";

            foreach($nombres as $nombre)
            {
                $ruta=$carpeta.basename($nombre);//cogemos el nombre de la imagen

                if(file_exists($ruta)) //comprobamos que existe ese archivo en la carpeta
                {
                    if(!unlink($ruta)) //esto borra el archivo de la carpeta por eso necesitamos $ruta para dar la ruta completa
                    {
                        $resultado="El problema se ha borrado, pero ha quedado alguna imagen en la carpeta.";
                    }
                }
            }
        }

        $this->vista="resultado.php";
        return $resultado;
    }

    public function modificar()
    {
        $carpeta=__DIR__."/../imagenes/";
        $nuevas=[]; //array que guarda los archivos que subo nuevos en la modificacion
        $quitar=[]; //guarda los archivos que voy a quitar en la modificacion
        $guardado=false; //empieza en false pq la bd no ha confirmado el cambio

        try
        {
            if(!isset($_POST["id"]) && !isset($_POST["descp"]))
            {
                return false; //comprobamos que han llegado tanto el id como la desc
                                //si alguno de los dos no llego se retorna false
            }

            $id=$_POST["id"];
            $descripcion=$_POST["descp"];

           /*Ahora vamos a ver las iamgenes que queremos quitar ya que en el checbox de la vista 
                se lama quitar[] que contiene el nombre de la imagne que seleccionaste
                Si no seleccione ninguna, se salta el if y quitar se queda vacio */
            if(isset($_POST["quitar"]))
            {
                $quitar=$_POST["quitar"];

                if(!is_array($quitar)) //comprobamos que hemos recibido una lista (array)
                {
                    return false;
                }

                foreach($quitar as $nombre) //recorremos el array de quitar 
                {
                    if(!is_string($nombre) || basename($nombre)!==$nombre)
                    {
                        return false; //Aqui se comprueba que lo que este en el array sea un string
                                        // y que si al quedarme con el nombre cambia el valor de este
                                        // he recibido una ruta
                    }
                }
            }

            
            if(isset($_FILES["imagenes"])) //si se han enviado imagnes, entra
            {
                $imagenes=$_FILES["imagenes"]; //las guardamos

                if(!$this->validarImagenes($imagenes)) //llamamos a validar para lo de la extension y el tamanio
                {
                    return false;
                }

                if(!$this->guardarImagenes($imagenes,$carpeta,$nuevas)) //llamamos a guardar imagenes y le pasamos las nuevas
                {
                    return false;
                }

                //estas dos funciones retornararn false si algo ha pasado en las que hemos llamado
            }

            $problema=new problemas();
            $guardado=$problema->modificar($id,$descripcion,$quitar,$nuevas);

            //la variable guardado es para saber si la bd confirmo la transaccion
            if(!$guardado)
            {
                return false; //si ha pasado algo se retorna false
            }

    
            $resultado=true;

            // esto es para borrar las imagenes de la carpeta correspondiente
            foreach($quitar as $nombre)
            {
                $ruta=$carpeta.$nombre;

                if(file_exists($ruta) && !unlink($ruta)) //esto es si el archivo existe y falla el intento de borrarlo
                                                            //devolvemos u nmensaje
                {
                    $resultado="El problema se ha modificado, pero ha quedado una imagen en la carpeta.";
                }
            }

            return $resultado;
        }
        finally
        {
            //si la bd de datos no confirmo, se retiran los archivos nuevos de este intento para conservar los de antes
            if(!$guardado)
            {
                foreach($nuevas as $nombre)
                {
                    unlink($carpeta.$nombre);
                }
            }

            $this->vista="resultado.php";
        }
    }
}
?>