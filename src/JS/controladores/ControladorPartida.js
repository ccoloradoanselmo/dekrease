export default class ControladorPartida {
    constructor(modelo) {
        this.modelo = modelo;
    }

    // Pedimos una partida nueva o retomamos la que estaba en curso
    prepararJornada() {
        return this.modelo.cargarEstado('cargarJornada');
    }

    // Consultamos el estado de la mesa sin iniciar otra partida
    cargarDespacho() {
        return this.modelo.cargarEstado('estadoActual');
    }

    async cargarSecuencia() {
        const estado = await this.modelo.cargarEstado('cogerSecuencia');
        if (estado.estado !== 'secuencia') return estado;
        if (!estado.dialogos.length) throw new Error('Secuencia vacía');
        // Agrupamos cada frase con su personaje y su imagen
        estado.escenas = estado.dialogos.map(fila => ({
            personaje: fila.personaje,
            dialogo: fila.textoDialogo,
            imagen: './resources/img/' + fila.imagen
        }));
        return estado;
    }

    // Comprobamos si el expediente ya tiene una medida firmada
    consultarDecision(idProblema) {
        return this.modelo.consultarDecision(idProblema);
    }

    // Guardamos la medida elegida antes de permitir la entrega
    firmarDecision(idDecision) {
        return this.modelo.enviar('firmarDecision', { idDecision });
    }

    // Avisamos de que los documentos ya se han entregado
    entregarProblema(idProblema) {
        return this.modelo.enviar('entregarProblema', { idProblema });
    }

    // Al acabar la escena pedimos el paso a la siguiente jornada o al final
    terminarSecuencia() {
        return this.modelo.enviar('terminarSecuencia');
    }
}
