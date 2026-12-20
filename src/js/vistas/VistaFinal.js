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
        document.querySelector('#final_sequence_title').textContent = fin.titulo;
        document.querySelector('#final_text').textContent = fin.texto;
        this.mostrarRanking(fin);
        const imagen = document.querySelector('#final_image');
        if (!fin.imagen) {
            imagen.hidden = true;
            return;
        }
        imagen.src = fin.imagen;
        imagen.alt = fin.titulo;
        // Si falla la ilustración, mantenemos el título y el diálogo.
        await imagen.decode().catch(() => { imagen.hidden = true; });
    }

    // El puesto depende del orden de la lista que recibimos
    mostrarRanking(fin) {
        const tabla = document.getElementById('ranking_entries');
        tabla.replaceChildren();

        fin.ranking.forEach((jugador, indice) => {
            const fila = tabla.insertRow();
            fila.insertCell().textContent = indice + 1;
            fila.insertCell().textContent = jugador.nombre;
            fila.insertCell().textContent = jugador.puntos;
        });

        // La fila personal muestra los puntos de esta partida aunque el jugador tenga un mejor resultado
        document.getElementById('player_name').textContent = fin.nombre;
        document.getElementById('player_score').textContent = fin.puntos;
    }
}
