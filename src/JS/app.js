import VistaCarga from './vistas/VistaCarga.js';
import VistaInicio from './vistas/VistaInicio.js';
import VistaAjuste from './vistas/VistaAjuste.js';
import VistaFinal from './vistas/VistaFinal.js';
import ControladorFinal from './controladores/ControladorFinal.js';
import ModeloFinal from './modelos/ModeloFinal.js';
import VistaLogin from './vistas/VistaLogin.js';
import ControladorLogin from './controladores/ControladorLogin.js';
import VistaSecuencia from "./vistas/VistaSecuencia.js";
import VistaJornada from "./vistas/VistaJornada.js";
import VistaDespacho from "./vistas/VistaDespacho.js";
import ModeloPartida, { limpiarJornada } from "./modelos/ModeloPartida.js";
import ControladorPartida from "./controladores/ControladorPartida.js";
import ModeloLogin from './modelos/ModeloLogin.js';



// Obtener la parte de la ruta, por ejemplo "/pages/about.html"
const path = window.location.pathname; 
// Cortar por "/" y tomar el último elemento, obteniendo "about.html"
const fileName = path.split('/').pop() || 'index.html';

const modeloLogin = new ModeloLogin();
// Preparamos solo la pantalla que ha abierto el jugador
if (fileName === 'index.html') {
    new VistaInicio().init(modeloLogin, new VistaAjuste());
} else if (fileName === 'login.html' || fileName === 'registro.html') {
    // Usamos el mismo formulario para crear una cuenta y para entrar
    const registro = fileName === 'registro.html';
    await new VistaLogin(new ControladorLogin(modeloLogin), registro).init();
} else {
    // Mientras llega la partida mostramos un aviso si la espera se alarga
    const carga = new VistaCarga();
    carga.programar(fileName === 'jornada.html' && !new URLSearchParams(location.search).has('continuar'));
    try {
        await iniciarJuego(carga);
    } catch (error) {
        console.error(error);
        document.body.textContent = 'No se pudo cargar el juego. Recarga la página.';
    } finally {
        carga.ocultar();
    }
}

async function iniciarJuego(carga) {
    // Comprobamos la cuenta activa antes de recuperar una partida
    const idUsuario = await modeloLogin.cogerId();
    // Al cambiar de cuenta quitamos las referencias a la partida anterior del navegador
    if (idUsuario === null || sessionStorage.getItem('usuarioJornada') !== String(idUsuario)) {
        limpiarJornada();
    }
    if (idUsuario !== null) sessionStorage.setItem('usuarioJornada', String(idUsuario));

    // Para entrar en una partida primero hay que identificarse
    if (idUsuario === null && ['jornada.html', 'secuencia.html', 'despacho.html', 'final.html'].includes(fileName)) {
        window.location.replace('./login.html');
        return;
    }
    new VistaAjuste().init(idUsuario);

    // Cada pantalla recibe las herramientas que necesita para funcionar
    switch (fileName) {
        case 'final.html':
            let final = new VistaFinal(new ControladorFinal(new ModeloFinal()));
            await carga.cargar(() => final.init());
            break;
        case "secuencia.html":
            await new VistaSecuencia(new ControladorPartida(new ModeloPartida()), idUsuario).iniciar(carga);
            break;
        case "jornada.html":
        {
            let jornada=new VistaJornada(new ControladorPartida(new ModeloPartida()));
            await jornada.iniciar(carga);
            break;
        }
        case "despacho.html":
            let vistaD = new VistaDespacho(new ControladorPartida(new ModeloPartida()), idUsuario);
            await vistaD.iniciar(carga);
            break;
        default:
            break;
    }
}
