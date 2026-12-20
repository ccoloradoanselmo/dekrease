export default class ControladorFinal {
    constructor(modelo) {
        this.modelo = modelo;
    }

    // Reunimos el desenlace, los puntos del jugador y la lista de mejores partidas
    async resultado() {
        const datos = await this.modelo.obtenerResultadoFinal();
        if (datos.estado === 'menu') return null;
        // Usamos la imagen y el texto del cierre de la historia
        return {
            titulo: datos.descripcion,
            texto: datos.ultimo?.textoDialogo ?? '',
            imagen: datos.ultimo?.imagen
                ? './resources/img/' + datos.ultimo.imagen
                : null,
            nombre: datos.nombre,
            ranking: datos.ranking,
            puntos: datos.puntos
        };
    }
}
