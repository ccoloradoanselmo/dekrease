export default class VistaDespacho
{
    iniciar()
    {
        let despacho=document.getElementById("despacho");
        let papel=document.getElementById("papelContexto");

        this.prepararArrastre(papel,despacho);

        papel.addEventListener("click",()=>
        {
            papel.classList.toggle("ampliado");
            despacho.classList.toggle("leyendo");
        });

        this.prepararSobre(despacho);
    }

    prepararSobre(despacho)
    {
        let sobre=document.getElementById("sobre");
        let imagenSobre=document.getElementById("imagenSobre");
        let capa=document.getElementById("capaDecisiones");
        let cerrar=document.getElementById("cerrarHoja");

        this.prepararArrastre(sobre,despacho);

        sobre.addEventListener("click",()=>
        {
            imagenSobre.src="resources/img/SobreAbierto.png";
            capa.hidden=false;
            cerrar.focus();
        });

        cerrar.addEventListener("click",()=>
        {
            capa.hidden=true;
            sobre.focus();
        });
    }

    prepararArrastre(elemento,despacho)
    {
        let inX=0;
        let inY=0;
        let elementoX=0;
        let elementoY=0;
        let arrastrado=false;

        elemento.addEventListener("pointerdown",(evento)=>
        {
            if(!evento.isPrimary || evento.button!==0)
            {
                return;
            }

            inX=evento.clientX;
            inY=evento.clientY;
            elementoX=elemento.offsetLeft;
            elementoY=elemento.offsetTop;
            arrastrado=false;

            elemento.setPointerCapture(evento.pointerId);
        });

        elemento.addEventListener("pointermove",(evento)=>
        {
            if(!elemento.hasPointerCapture(evento.pointerId))
            {
                return;
            }

            // Mientras leo el papel ampliado, se queda en el centro.
            if(elemento.classList.contains("ampliado"))
            {
                return;
            }

            let diX=evento.clientX-inX;
            let diY=evento.clientY-inY;

            if(!arrastrado && Math.abs(diX)<=6 && Math.abs(diY)<=6)
            {
                return;
            }

            arrastrado=true;

            let limiteX=despacho.clientWidth-elemento.offsetWidth;
            let limiteY=despacho.clientHeight-elemento.offsetHeight;

            let nuevaX=Math.max(0,Math.min(elementoX+diX,limiteX));
            let nuevaY=Math.max(0,Math.min(elementoY+diY,limiteY));

            elemento.style.right="auto";
            elemento.style.bottom="auto";
            elemento.style.left=nuevaX+"px";
            elemento.style.top=nuevaY+"px";
        });

        // Al soltar después de arrastrar, evito que también se abra el objeto.
        elemento.addEventListener("click",(evento)=>
        {
            if(arrastrado && evento.detail!==0)
            {
                evento.stopImmediatePropagation();
            }
        });
    }
}