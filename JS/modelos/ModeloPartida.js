export default class ModeloPartida
{
    guardarPartida(partida)
    {
        sessionStorage.setItem("partida",JSON.stringify(partida));
    }

    async cargarPartida(ruta)
    {
        // Mientras no haya una ruta PHP, la partida se conserva en esta pestaña.
        if(!ruta)
        {
            const guardada=sessionStorage.getItem("partida");
            return guardada===null ? {jornadaActual:1} : JSON.parse(guardada);
        }

        let respuesta=await fetch(ruta);

        if(!respuesta.ok)
        {
            throw new Error("No se ha podido cargar la partida ("+respuesta.status+").");
        }

        let partida=await respuesta.json();

        return partida;
    }
}
