//lista de imports
import VistaInicio from './vistas/VistaInicio.js';
import VistaAjuste from './vistas/VistaAjuste.js';





// Obtener la parte de la ruta, por ejemplo "/pages/about.html"
const path = window.location.pathname; 
// Cortar por "/" y tomar el último elemento, obteniendo "about.html"
const fileName = path.split('/').pop(); 

new VistaAjuste();

switch (fileName) {
    case 'index.html':
        new VistaInicio();
        break;

    default:
        break;
}