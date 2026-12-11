export default class ModeloPartida
{
    async cargarPartida(ruta)
    {
        let respuesta=await fetch(ruta);

        if(!respuesta.ok)
        {
            throw new Error("No se ha podido cargar la partida ("+respuesta.status+").");
        }

        let partida=await respuesta.json();

        return partida;
    }
}