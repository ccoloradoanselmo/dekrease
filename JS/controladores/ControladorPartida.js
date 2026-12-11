export default class ControladorPartida
{
    constructor(modelo)
    {
        this.modelo=modelo;
    }

    async cargarPartida()
    {
        let partida=await this.modelo.cargarPartida("poner ruta de cargar partida");

        return partida;
    }
}