class VistaFinal {
    constructor(controlador){
        this.controlador = controlador;
    }

    async init(){
        await this.mostrarRanking();
        await this.tuRanking();
        await this.situacionFinal();
    }

    async situacionFinal(){
         const datos = await this.controlador.situacionFinal();

        const contenedor = document.getElementById('final_result');
        // o si quieres insertar justo tras la imagen:
        const imagen = document.getElementById('final_image');

        if (!contenedor) { console.error('No existe #final_result'); return; }

        // insertAdjacentHTML en un contenedor concreto
        imagen.insertAdjacentHTML('afterend', `
            <h2>${datos[0][0]}</h2>
            <p>${datos[0][1]}</p>
        `);
    }

    async tuRanking(){
        const datos= await this.controlador.tuRanking();
        const ranking_position = document.getElementById('ranking_position');
        ranking_position.innerHTML=`<span>${datos[0][0]}</span>
                        <span>${datos[0][1]}</span>
                        <span>${datos[0][2]}</span`;
    }

    async mostrarRanking(){
        const tbody = document.getElementById('ranking_entries');
        if (!tbody) throw new Error('No existe #ranking_entries');

        const filas = await this.controlador.obtenerRanking();
        tbody.insertAdjacentHTML('beforeend', filas.join(''));

        const trs = tbody.querySelectorAll('tr');
        trs.forEach((fila, i) => {
            fila.animate(
                [
                    { opacity: 0, transform: 'translateY(-30px)' },  //estado inicial
                    { opacity: 1, transform: 'translateY(0)' }       //estado final
                ],
                {
                    duration: 500,          //duracion de la animacion en ms
                    delay: i * 80,          //tiempo de espera entre
                    easing: 'ease-out',     //suaviza la animacion primero empieza rrapido y termina lento
                    fill: 'both'            //Mantiene el estado inicial antes de empezar y el final después de terminar.
                }
            );
        });
    }
}

export default VistaFinal;