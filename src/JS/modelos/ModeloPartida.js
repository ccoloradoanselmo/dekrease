// Limpiamos los datos temporales sin borrar el progreso guardado en el servidor
export function limpiarJornada() {
    for (const clave of ['partida', 'jornada', 'jornadaTrasIntro', 'usuarioJornada']) {
        sessionStorage.removeItem(clave);
    }
}

export default class ModeloPartida {
    // Todas las acciones de la partida pasan por las mismas comprobaciones
    async solicitar(metodo, opciones) {
        const respuesta = await fetch("../php/index.php?c=CPartida&m=" + metodo, opciones);
        // Si ha caducado el acceso pedimos al jugador que vuelva a entrar
        if (respuesta.status === 401) {
            limpiarJornada();
            window.location.replace('./login.html');
            throw new Error('Sesión caducada');
        }
        const datos = await respuesta.json();
        if (!respuesta.ok || datos.error) {
            throw new Error(datos.error || "Error al consultar la partida.");
        }
        return datos;
    }

    // Recordamos la partida y la jornada para identificar las siguientes acciones
    async cargarEstado(metodo) {
        const opciones = metodo === 'cargarJornada' ? { method: 'POST' } : { cache: 'no-store' };
        const estado = await this.solicitar(metodo, opciones);
        this.contexto = { idPartida: estado.idPartida, jornada: estado.jornada };
        return estado;
    }

    // Enviamos cada cambio junto con la partida y la jornada a las que pertenece
    enviar(metodo, campos = {}) {
        const body = new URLSearchParams({ ...this.contexto, ...campos });
        return this.solicitar(metodo, { method: 'POST', body });
    }

    // Consultamos la firma guardada para este expediente
    async consultarDecision(problema) {
        const datos = await this.solicitar("consultarDecision&idProblema=" + encodeURIComponent(problema));
        return datos.idDecision;
    }
}
