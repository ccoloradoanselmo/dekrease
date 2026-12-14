export default class ControladorPartida
{
    constructor(modelo)
    {
        this.modelo=modelo;
    }

    async cargarPartida()
    {
        const partida=await this.modelo.cargarPartida();
        const jornada=Number(partida?.jornadaActual);

        if(!Number.isInteger(jornada) || jornada<1)
        {
            throw new Error("La partida no tiene una jornada válida.");
        }

        return partida;
    }

    async consultarDecision(problema)
    {
        const partida=await this.cargarPartida();
        return partida.decisiones?.[partida.jornadaActual]?.[problema] ?? "";
    }

    async firmarDecision(problema,decision)
    {
        const partida=await this.cargarPartida();
        partida.decisiones ??= {};
        partida.decisiones[partida.jornadaActual] ??= {};
        partida.decisiones[partida.jornadaActual][problema]=decision;
        this.modelo.guardarPartida(partida);
    }
}
