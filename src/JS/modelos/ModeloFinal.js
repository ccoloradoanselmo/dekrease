import ModeloPartida from './ModeloPartida.js';

export default class ModeloFinal {
    obtenerResultadoFinal() {
        return new ModeloPartida().solicitar('obtenerResultadoFinal');
    }
}
