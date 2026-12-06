class ModeloFinal {
    constructor(){

    }

    async situacionFinal(){

        /*switch($puntos[0][0]){
            case rango:                 //hay que crear los rangos para los finales y poner las imagenes para su respectivo final
        }*/
        return [['Un nuevo comienzo', 'Decidiste confiar en quienes te acompañaron. Juntos encontrasteis una salida, aunque para tomarla tuvisteis que dejar atrás el lugar al que llamabais hogar.']];
    }

    async tuRanking(){
        return [["24", "Tú", "3250"]];

        //response = await fetch('../../PHP/index.php/controlador=ControladorFinal&metodo=tuRanking');
    }

    async obtenerRanking(){
        return [
            { rank: 1, name: "Shadow", score: 9850 },
            { rank: 2, name: "Ghost", score: 9420 },
            { rank: 3, name: "Morgan", score: 8760 },
            { rank: 4, name: "Raven", score: 8120 },
            { rank: 5, name: "Alex", score: 7540 },
            { rank: 6, name: "Hunter", score: 7200 },
            { rank: 7, name: "Daniel", score: 6890 },
            { rank: 8, name: "Zero", score: 6350 },
            { rank: 9, name: "Victor", score: 5980 },
            { rank: 10, name: "Phoenix", score: 5420 }
        ];
        
        //response = await fetch('../../PHP/index.php/controlador=ControladorFinal&metodo=obtenerRanking');
    }
}

export default ModeloFinal;