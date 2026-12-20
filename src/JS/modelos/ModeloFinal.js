import ModeloPartida from './ModeloPartida.js';

export default class ModeloFinal {
    // Pedimos los datos del final y la tabla de puntos en una sola llamada
    obtenerResultadoFinal() {
        return new ModeloPartida().solicitar('obtenerResultadoFinal');
    }
}
