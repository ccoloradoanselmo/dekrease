//lista de imports
import VistaInicio from './vistas/VistaInicio.js';
import VistaAjuste from './vistas/VistaAjuste.js';
import VistaFinal from './vistas/VistaFinal.js';
import ControladorFinal from './controladores/ControladorFinal.js';
import ModeloFinal from './modelos/ModeloFinal.js';
import VistaLogin from './vistas/VistaLogin.js';
import ControladorLogin from './controladores/ControladorLogin.js';
import VistaJornada from "./vistas/VistaJornada.js";
import VistaDespacho from "./vistas/VistaDespacho.js";
import ModeloPartida from "./modelos/ModeloPartida.js";
import ControladorPartida from "./controladores/ControladorPartida.js";
import ModeloLogin from './modelos/ModeloLogin.js';



// Obtener la parte de la ruta, por ejemplo "/pages/about.html"
const path = window.location.pathname; 
// Cortar por "/" y tomar el último elemento, obteniendo "about.html"
const fileName = path.split('/').pop() || 'index.html';

let ajustes = new VistaAjuste();
await ajustes.init();

switch (fileName) {
    case 'index.html':
        let inicio = new VistaInicio();
        await inicio.init();
        break;
    case 'final.html':
        let final = new VistaFinal(new ControladorFinal(new ModeloFinal()));
        await final.init();
        break;
    case 'login.html':
        let login = new VistaLogin(new ControladorLogin(new ModeloLogin()));
        await login.init();
        break;
    case "jornada.html":
    {
        let jornada=new VistaJornada(new ControladorPartida(new ModeloPartida()));
        await jornada.iniciar();
        break;
    }
    case "despacho.html":  
        let vistaD = new VistaDespacho(new ControladorPartida(new ModeloPartida()));
        vistaD.iniciar();
        break;
    default:
        break;
}
