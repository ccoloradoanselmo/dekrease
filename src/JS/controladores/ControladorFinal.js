export default class ControladorFinal {
    constructor(modelo) {
        this.modelo = modelo;
    }

    async resultado() {
        const datos = await this.modelo.obtenerResultadoFinal();
        if (datos.estado === 'menu') return null;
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
