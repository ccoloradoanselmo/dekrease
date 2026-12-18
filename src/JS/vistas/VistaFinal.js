import { limpiarJornada } from '../modelos/ModeloPartida.js';

export default class VistaFinal {
    constructor(controlador) {
        this.controlador = controlador;
    }

    async init() {
        // Recuperamos el desenlace de la última partida terminada y la puntuación que consiguió el jugador.
        const fin = await this.controlador.resultado();
        // Si alguien abre esta página sin haber terminado una partida, volvemos al menú.
        if (!fin) return window.location.replace('./index.html');
        // Limpiamos los datos de esta pestaña. El resultado sigue guardado en la base de datos.
        limpiarJornada();
        document.querySelector('#final-title').textContent = fin.titulo;
        document.querySelector('#final_text').textContent = fin.texto;
        document.querySelector('#final_score').textContent = fin.puntos + ' puntos';
        const imagen = document.querySelector('#final_image');
        imagen.src = fin.imagen;
        // Si la ilustración falla, ocultamos solo la imagen para que se sigan viendo el texto y los puntos.
        await imagen.decode().catch(() => { imagen.hidden = true; });
    }
}
