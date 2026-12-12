export default class VistaJornada
{
    constructor(controlador)
    {
        this.controlador=controlador;
    }

    async iniciar()
    {
        let titulo=document.getElementById("tituloJornada");

        try
        {
            // Recogemos el objeto con los datos de la partida
            let partida=await this.controlador.cargarPartida();

            // Guardamos los datos para utilizarlos en el despacho
            sessionStorage.setItem("partida",JSON.stringify(partida));

            // Mostramos el numero de jornada
            titulo.textContent="JORNADA "+partida.jornadaActual;

            let animacion=titulo.animate(
                [
                    {
                        opacity:0,
                        transform:"translateY(25px)"
                    },
                    {
                        opacity:1,
                        transform:"translateY(0)",
                        offset:0.25
                    },
                    {
                        opacity:1,
                        transform:"translateY(0)",
                        offset:0.75
                    },
                    {
                        opacity:0,
                        transform:"translateY(-25px)"
                    }
                ],
                {
                    duration:3000,
                    easing:"ease-in-out"
                }
            );

            // Cuando termina la animacion vamos al despacho
            animacion.onfinish=()=>
            {
                window.location.replace("./despacho.html");
            };
        }
        catch(error)
        {
            titulo.textContent="Error al cargar la partida";
            titulo.style.opacity=1;
            console.error(error);
        }
    }
}