class ControladorFinal {
    ModeloFinal;
    constructor(ModeloFinal){
        this.ModeloFinal = ModeloFinal;
    }

    async situacionFinal(){
        return await this.ModeloFinal.situacionFinal();
    }

    async tuRanking(){
        return await this.ModeloFinal.tuRanking();
    }

    async obtenerRanking(){
        let filas = await this.ModeloFinal.obtenerRanking();
        let filasFinal = [];

        for(let i=0;i<filas.length;i++) filasFinal.push(`<tr><td>${filas[i].rank}</td><td>${filas[i].name}</td><td>${filas[i].score}</td></tr>`);

        if(filasFinal.length<10)
            while(filasFinal.length<10) filasFinal.push(`<tr><td></td><td></td><td></td></tr>`);
        return filasFinal;
    }
}

export default ControladorFinal;