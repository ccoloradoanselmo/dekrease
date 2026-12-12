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

        elemento.addEventListener("pointerup",(evento)=>
        {
            if(elemento.hasPointerCapture(evento.pointerId) && arrastrado)
            {
                this.crearPolvo(elemento,despacho);
            }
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

            elemento.style.visibility="visible";

            let animacion=elemento.animate(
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

            setTimeout(()=>
            {
                this.crearPolvo(elemento,despacho);
            },450);
        });
    }

    crearPolvo(elemento,despacho)
    {
        // Creo 12 particulas de polvo
        for(let i=0;i<12;i++)
        {
            let polvo=document.createElement("div");

            polvo.classList.add("polvo");

            let x;
            let movimientoX;

            // La mitad de las particulas salen por la izquierda
            if(i<6)
            {
                x=elemento.offsetLeft;
                movimientoX=-(10+Math.random()*40);
            }
            else
            {
                // La otra mitad salen por la derecha
                x=elemento.offsetLeft+elemento.offsetWidth;
                movimientoX=10+Math.random()*40;
            }

            // Las particulas aparecen cerca de la parte inferior del papel
            let y=elemento.offsetTop+elemento.offsetHeight-Math.random()*20;

            let movimientoY=-(10+Math.random()*35);

            // Cada particula tiene un tamaño diferente
            let tamanio=3+Math.random()*6;

            polvo.style.width=tamanio+"px";
            polvo.style.height=tamanio+"px";

            polvo.style.left=x+"px";
            polvo.style.top=y+"px";

            despacho.appendChild(polvo);

            let animacion=polvo.animate(
                [
                    {
                        transform:"translate(0,0) scale(0.5)",
                        opacity:0.9
                    },
                    {
                        transform:"translate("+movimientoX*0.6+"px,"+movimientoY*0.4+"px) scale(1.4)",
                        opacity:0.7,
                        offset:0.4
                    },
                    {
                        transform:"translate("+movimientoX+"px,"+movimientoY+"px) scale(0.3)",
                        opacity:0
                    }
                ],
                {
                    duration:350+Math.random()*250,
                    easing:"ease-out"
                }
            );

            // Cuando termina la animacion elimino la particula del HTML
            animacion.onfinish=()=>
            {
                polvo.remove();
            };
        }
    }
}