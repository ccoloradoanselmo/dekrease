export default class ControladorPartida {
    constructor(modelo) {
        this.modelo = modelo;
    }

    prepararJornada() {
        return this.modelo.cargarEstado('cargarJornada');
    }

    cargarDespacho() {
        return this.modelo.cargarEstado('estadoActual');
    }

    async cargarSecuencia() {
        const estado = await this.modelo.cargarEstado('cogerSecuencia');
        if (estado.estado !== 'secuencia') return estado;
        if (!estado.dialogos.length) throw new Error('Secuencia vacía');
        estado.escenas = estado.dialogos.map(fila => ({
            personaje: fila.personaje,
            dialogo: fila.textoDialogo,
            imagen: './resources/img/' + fila.imagen
        }));
        return estado;
    }

    consultarDecision(idProblema) {
        return this.modelo.consultarDecision(idProblema);
    }

    firmarDecision(idDecision) {
        return this.modelo.enviar('firmarDecision', { idDecision });
    }

    entregarProblema(idProblema) {
        return this.modelo.enviar('entregarProblema', { idProblema });
    }

    terminarSecuencia() {
        return this.modelo.enviar('terminarSecuencia');
    }
}
