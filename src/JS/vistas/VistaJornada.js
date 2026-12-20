export default class VistaJornada
{
    constructor(controlador)
    {
        this.controlador=controlador;
    }

    // Anunciamos la jornada antes de llevar al jugador a su mesa
    async iniciar(carga)
    {
        let titulo=document.getElementById("tituloJornada");

        try
        {
            // Consultamos dónde se quedó el jugador antes de anunciar el número de jornada.
            const { jornada: numero, estado } = await carga.cargar(() => this.controlador.prepararJornada());
            // Si queda por ver la introducción o una escena de la historia, la mostramos primero.
            if (estado === "secuencia") {
                window.location.replace("./secuencia.html");
                return;
            }

            titulo.textContent="JORNADA "+numero;

            // El título sube desde abajo, se queda quieto la mitad del tiempo para poder leerlo y sale por arriba.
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

            // Entramos al despacho justo cuando desaparece el título. Así no se corta la animación.
            animacion.onfinish=()=>
            {
                window.location.replace("./despacho.html");
            };
        }
        catch(error)
        {
            // El título empieza siendo transparente. Lo hacemos visible para que se pueda leer el error.
            titulo.textContent="Error al cargar la partida";
            titulo.style.opacity=1;
            console.error(error);
        }
    }
}
