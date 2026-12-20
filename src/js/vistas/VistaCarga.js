// Esperamos medio segundo antes del aviso habitual y lo mantenemos al menos dos segundos si aparece
const DURACION_MINIMA = 2000;
const UMBRAL_CARGA = 500;

export default class VistaCarga {
    // Al empezar la partida mostramos la pantalla enseguida. En las demás cargas esperamos medio segundo
    // por si todo está listo antes y podemos evitar un destello.
    programar(inmediata = false) {
        if (inmediata) this.mostrar();
        else this.temporizador = setTimeout(() => this.mostrar(), UMBRAL_CARGA);
    }

    mostrar() {
        this.panel = document.createElement('dialog');
        this.panel.className = 'pantalla_carga';
        this.panel.setAttribute('aria-label', 'Cargando');
        this.panel.innerHTML = `
            <img src="./resources/img/expedientes.gif" width="224" alt="">
            <p role="status">Cargando...</p>
            <img src="./resources/img/barra_carga.gif" alt="">
        `;
        // Mientras se prepara el juego, el diálogo bloquea los botones de detrás y no se cierra con Escape.
        this.panel.addEventListener('cancel', evento => evento.preventDefault());
        document.body.append(this.panel);
        this.panel.showModal();
        // Los dos segundos empiezan al aparecer el dibujo. El tiempo que tardan los datos ya cuenta.
        this.minimo = new Promise(resolve => setTimeout(resolve, DURACION_MINIMA));
    }

    async finalizar() {
        // Si la carga fue rápida, cancelamos el aviso antes de que aparezca.
        clearTimeout(this.temporizador);
        if (this.panel) {
            // Si ya se ve, esperamos solo lo que falte para completar el tiempo mínimo.
            await this.minimo;
            this.ocultar();
        }
    }

    ocultar() {
        clearTimeout(this.temporizador);
        this.panel?.close();
        this.panel?.remove();
        this.panel = null;
    }

    // Cada vista nos pasa la tarea que necesita completar, como preparar los documentos del despacho.
    async cargar(operacion) {
        try {
            const resultado = await operacion();
            await this.finalizar();
            return resultado;
        } finally {
            // También retiramos el panel si la tarea falla, para que se pueda leer el mensaje de error.
            this.ocultar();
        }
    }
}
