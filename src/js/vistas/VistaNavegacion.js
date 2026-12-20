// Estas medidas solo se activan al crear una instancia de la vista. La llamada del final está comentada.
class VistaNavegacion {
    // Preparamos los avisos y controles para evitar que el jugador salga por accidente
    constructor() {
        // this.evitarRecarga();
        this.evitarRetroceso();
        // this.avisarSalida();
    }

    evitarRecarga() {
        // Interceptamos los atajos habituales de recarga para evitar que se pierda la pantalla por accidente.
        window.addEventListener("keydown", evento => {
            const recargar = (evento.ctrlKey || evento.metaKey) && evento.key.toLowerCase() === "r";
            if (evento.key === "F5" || recargar) {
                evento.preventDefault();
            }
        });
    }

    evitarRetroceso() {
        // Dejamos dos entradas de la misma página en el historial, una de inicio y otra activa.
        // Si ya estamos en la activa, evitamos añadir otra pareja al recargar.
        if (history.state?.vistaNavegacion !== "activa") {
            history.replaceState({ ...history.state, vistaNavegacion: "inicio" }, "");
            history.pushState({ ...history.state, vistaNavegacion: "activa" }, "");
        }

        // Al pulsar Atrás se llega a la primera entrada. Desde ahí volvemos a la activa.
        window.addEventListener("popstate", evento => {
            if (evento.state?.vistaNavegacion === "inicio") {
                history.forward();
            }
        });
    }

    avisarSalida() {
        // Pedimos al navegador que avise antes de salir. Él decide si muestra la confirmación.
        window.addEventListener("beforeunload", evento => {
            evento.preventDefault();
            evento.returnValue = true;
        });
    }
}

new VistaNavegacion();
