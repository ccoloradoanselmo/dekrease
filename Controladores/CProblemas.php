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
        try /*Primero lo envuelvo en un try para si me salta un error que retorne false y me rediriga a resultado.php  */
        {
            if(!isset($_POST["descp"])) /*Aunque lo de no dejar el campo vacio se pueda controlar en el modelo, esto es para controlar 
                                            el peso total del envio php (que son 40mib pq es lo que tengo puesto en el xamp) ya que si se supera
                                            esto el post de descirpcion se queda vacio */
            {
                return false;
            }

            $descripcion=$_POST["descp"];
            $pesoMaximo=5*1024*1024; /*Este peso son 5mib */
            $extensiones=["png","jpg","jpeg"]; /*Esto es un array que guarda lso tipos de extensiones que puedes enviar (son todas las relacionadas con imagenes) */

            if(isset($_FILES["imagenes"])) /* Esto comprueba si php ha recibido el campo de archivos */
            {
                $imagenes=$_FILES["imagenes"]; /*Metes lso archivos en un array */

                foreach($imagenes["name"] as $posicion=>$nombre) /*Recorremoes el array imagens, como es bidimensional cogemso el campo name
                                                                    y por cada nombre de la lista guardamos la posicion en $posicion y el valor en $nombre */
                {
                    $error=$imagenes["error"][$posicion];/*Uso la misma posicion para comprobar como ha ido l asubida de esta imagen */

                    /*Si el selector esta vacio no hay ninguna imagen que cargar */
                    if($error!==UPLOAD_ERR_NO_FILE)
                    {
                        /*Si hubo un problema,termina la funcion */
                        if($error!==UPLOAD_ERR_OK)
                        {
                            return false;
                        }

                        /*Ahora obtnego el peso de la imagen de esta posicion */
                        $peso=$imagenes["size"][$posicion];

                        /*Si la imagen que recogemos es mayor al peso que pusimos al principio, termina la funcion */
                        if($peso>$pesoMaximo)
                        {
                            return false;
                        }

                        /*Con esto se saca la extension de lnombre por ejemplo, imagen.pngo se saca png */
                        $extension=pathinfo($nombre,PATHINFO_EXTENSION);

                        /*Al empezar con cada imagen, no sabemos si esta correcta o no */
                        $permitida=false;

                        /*Comparo la extension de esta imagen con cada extension permitida. */
                        foreach($extensiones as $extensionPermitida)
                        {
                            if($extension===$extensionPermitida)
                            {
                                $permitida=true;
                            }
                        }

                        /*Una vez probadas todas, rechazo el envio si ninguna coincidio */
                        if(!$permitida)
                        {
                            return false;
                        }
                    }
                }
            }

            /*Ya cuando se hace todo se añadiria (todavia no tengo el insertar de las imagenes pero se pasaria el array y se haria un tranasicion) */

            $problemas=new problemas();
            $resultado=$problemas->insertar($descripcion);

            return $resultado;
        }
        finally
        {
            $this->vista="resultado.php"; /*Si ha obtneido un flase durante la funcion se setea esta vista para ver los fallos */
        }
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