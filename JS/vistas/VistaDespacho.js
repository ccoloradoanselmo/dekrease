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
        this.animarEntrada(despacho);
        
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

   animarEntrada(despacho)
    {
        let objetos=[...despacho.querySelectorAll(".papel")];
        let sobre=despacho.querySelector("#sobre");

        if(sobre)
        {
            objetos.push(sobre);
        }

        let inicioX=despacho.clientWidth*0.15;
        let y=despacho.clientHeight*0.40;
        let x=inicioX;

        objetos.forEach((elemento)=>
        {
            // Todos quedan a la misma altura. Solo cambia la posición horizontal.
            elemento.style.right="auto";
            elemento.style.bottom="auto";
            elemento.style.left=x+"px";
            elemento.style.top=y+"px";

            // Cada objeto queda por encima del anterior en la parte que se solapa.
            despacho.appendChild(elemento);

            // Compenso la distancia horizontal para que todos salgan del mismo punto.
            let desplazamientoX=inicioX-x;

            elemento.animate(
                [
                    {
                        transform:"translate("+desplazamientoX+"px,-110vh) rotate(-6deg)"
                    },
                    {
                        transform:"translate(-10px,-5px) rotate(-1deg)",
                        offset:0.75
                    },
                    {
                        transform:"translate(0,0) rotate(0deg)"
                    }
                ],
                {
                    duration:700,
                    easing:"ease-out"
                }
            );

            // Avanzo el 80 % del ancho: el siguiente tapa el último 20 %.
            x=x+elemento.offsetWidth*0.80;
        });
    }
}