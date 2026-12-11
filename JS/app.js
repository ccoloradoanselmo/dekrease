//lista de imports
import VistaInicio from './vistas/VistaInicio.js';
import VistaAjuste from './vistas/VistaAjuste.js';
import VistaFinal from './vistas/VistaFinal.js';
import ControladorFinal from './controladores/ControladorFinal.js';
import ModeloFinal from './modelos/ModeloFinal.js';
import VistaLogin from './vistas/VistaLogin.js';
import ControladorLogin from './controladores/ControladorLogin.js';
/*import VistaJornada from './vistas/VistaJornada.js';
import ControladorJornada from "./controladores/ControladorJornada.js";*/
import VistaDespacho from "./vistas/VistaDespacho.js";
import ModeloPartida from "./modelos/ModeloPartida.js";
import ControladorPartida from "./controladores/ControladorPartida.js";



// Obtener la parte de la ruta, por ejemplo "/pages/about.html"
const path = window.location.pathname; 
// Cortar por "/" y tomar el último elemento, obteniendo "about.html"
const fileName = path.split('/').pop(); 

new VistaAjuste();

switch (fileName) {
    case 'index.html':
        new VistaInicio();
        break;
    case 'final.html':
        let vista = new VistaFinal(new ControladorFinal(new ModeloFinal()));
        await vista.init();
        break;
    case 'login.html':
        let login = new VistaLogin(new ControladorLogin(new ModeloFinal()));
        await login.init();
    case "jornada.html":
    {
        let controlador=new ControladorPartida(new ModeloPartida());

        try
        {
            let partida=await controlador.cargarPartida();

            console.log("Jornada:",partida.jornadaActual);
            console.log("Problema:",partida.problema);
        }
        catch(error)
        {
            console.error(error.message);
        }

        break;
    }
    case "despacho.html":  
        let vistaD = new VistaDespacho();
        vistaD.iniciar();
        break;
    default:
        break;
}