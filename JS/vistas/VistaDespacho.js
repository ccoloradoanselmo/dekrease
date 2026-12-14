export default class VistaDespacho
{
    constructor(controlador)
    {
        this.controlador=controlador;
    }

    iniciar()
    {
        let despacho=document.getElementById("despacho");
        let objetos=despacho.querySelectorAll(".papel, #sobre");
        let lector=document.getElementById("lectorPapel");
        let ampliada=lector.querySelector("img");

        //Como los papeles y el sobre se mueven igual le paso a la misma funcion cada objeto y la mesa
        objetos.forEach(objeto=>this.prepararArrastre(objeto,despacho));

        /*Aqui recorro solo los papeles pq al darle al sobre tienen que salir las decisiones
          Para los dos papeles uso el mismo dialog, lo que cambio es la imagen segun a cual le de */
        despacho.querySelectorAll(".papel").forEach(papel=>
        {
            papel.addEventListener("click",()=>
            {
                let imagen=papel.querySelector("img");
                ampliada.src=imagen.src;
                ampliada.alt=imagen.alt;
                lector.showModal();
            });
        });

        lector.addEventListener("click",()=>lector.close());

        this.prepararSobre();
        this.animarEntrada(despacho,objetos);

        /*Si arrastro el sobre a la derecha y luego hago la ventana mas pequeña se me puede quedar fuera
          Por eso quito las posiciones que le puse al moverlo y asi vuelve a coger las del css */
        window.addEventListener("resize",()=>
        {
            objetos.forEach(objeto=>
            {
                objeto.style.left="";
                objeto.style.top="";
                objeto.classList.remove("encima");
            });
        });
    }

    prepararSobre()
    {
        let sobre=document.getElementById("sobre");
        let imagen=document.getElementById("imagenSobre");
        let capa=document.getElementById("capaDecisiones");
        let hoja=document.getElementById("hojaDecisiones");
        let problema=hoja.dataset.problema;
        let firmar=document.getElementById("firmar");
        let medida=document.getElementById("medidaElegida");
        let opciones=hoja.elements.decision;
        let firmada="";

        /*Aqui cojo la opcion que he marcado y compruebo si es la que ya habia firmado
          Por ejemplo en el value tengo alquiler pero en la hoja quiero que salga Conceder ayudas al alquiler
          por eso cojo el texto del label. Si no marco ninguna o ya firme esa misma no me deja firmar */
        function actualizarHoja()
        {
            let elegida=hoja.querySelector("input:checked");
            let coincide=elegida && elegida.value===firmada;

            medida.textContent=elegida ? elegida.labels[0].textContent.trim() : "";
            firmar.disabled=!elegida || coincide;
            firmar.textContent=coincide ? "Firmada" : "Firmar";
        }

        /*Al abrir el sobre limpio el formulario pq puedo haber marcado una opcion y haber salido sin firmar
          Ahora le paso el problema al controlador para que me devuelva la que firme en esta jornada */
        sobre.addEventListener("click",async ()=>
        {
            imagen.src="resources/img/Sobre_abierto.png";
            hoja.reset();
            try
            {
                firmada=await this.controlador.consultarDecision(problema);
                opciones.value=firmada;
                actualizarHoja();
            }
            catch(error)
            {
                medida.textContent="No se ha podido consultar la decisión.";
                firmar.disabled=true;
                console.error(error);
            }
            capa.showModal();
        });

        //Cada vez que cambio de opcion vuelvo a poner en la hoja la medida que he elegido
        hoja.addEventListener("change",actualizarHoja);

        /*Con el preventDefault evito que se recargue la pagina al darle a firmar
          Deshabilito el boton mientras se guarda por si le doy dos veces y si falla lo vuelvo a habilitar */
        hoja.addEventListener("submit",async evento=>
        {
            evento.preventDefault();
            let decision=opciones.value;
            if(!decision || firmar.disabled) return;

            firmar.disabled=true;
            try
            {
                await this.controlador.firmarDecision(problema,decision);
                firmada=decision;
                actualizarHoja();
            }
            catch(error)
            {
                medida.textContent="No se ha podido guardar la decisión. Vuelve a intentarlo.";
                firmar.disabled=false;
                console.error(error);
            }
        });

        document.getElementById("cerrarHoja").addEventListener("click",()=>capa.close());

        //Lo pongo en el close pq tambien puedo cerrar la hoja con el Escape
        capa.addEventListener("close",()=>
        {
            imagen.src="resources/img/Sobre_cerrado.png";
        });
    }

    prepararArrastre(elemento,despacho)
    {
        let inX=0;
        let inY=0;
        let elementoX=0;
        let elementoY=0;
        let arrastrado=false;

        /*Cuando pulso guardo donde tengo el raton y donde esta el objeto en la mesa
          Me hacen falta las dos posiciones pq si cojo el papel por la mitad quiero seguir
          cogiendolo por ahi cuando lo mueva */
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

            //Con esto aunque se me salga el raton del papel al moverlo rapido lo puedo seguir arrastrando
            elemento.setPointerCapture(evento.pointerId);
        });

        elemento.addEventListener("pointermove",(evento)=>
        {
            if(!elemento.hasPointerCapture(evento.pointerId))
            {
                return;
            }

            /*Resto la posicion donde pulse a la que tengo ahora para saber cuanto me he movido
              Le dejo 6px de margen pq al hacer click sin querer puedes mover un poco el raton */
            let diX=evento.clientX-inX;
            let diY=evento.clientY-inY;

            if(!arrastrado && Math.abs(diX)<=6 && Math.abs(diY)<=6)
            {
                return;
            }

            //La primera vez que paso de esos 6px pongo el que estoy moviendo por encima de lso demas
            if(!arrastrado)
            {
                despacho.querySelector(".encima")?.classList.remove("encima");
                elemento.classList.add("encima");
                arrastrado=true;
            }

            /*Por ejemplo si la mesa mide 800px y el papel 150px lo mas a la derecha que puedo ponerlo es a 650px
              Con el min compruebo que no me pase de esos 650 y con el max que no baje de 0
              Para arriba y abajo hago lo mismo pero con el alto */
            let limiteX=despacho.clientWidth-elemento.offsetWidth;
            let limiteY=despacho.clientHeight-elemento.offsetHeight;

            let nuevaX=Math.max(0,Math.min(elementoX+diX,limiteX));
            let nuevaY=Math.max(0,Math.min(elementoY+diY,limiteY));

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

        /*Al soltar el papel despues de arrastrarlo tambien puede saltar el click y se me abriria
          Por eso en iniciar pongo este click antes que el de abrir. Si le doy con el teclado
          el detail vale 0 y lo dejo pasar */
        elemento.addEventListener("click",(evento)=>
        {
            if(arrastrado && evento.detail!==0)
            {
                evento.stopImmediatePropagation();
            }
        });
    }

    async animarEntrada(despacho,objetos)
    {
        /*Los tengo ocultos en el css pq antes se veian en la mesa y luego caian
          Aqui espero a que se preparen las imagenes, uso allSettled por si falla alguna
          que se puedan seguir viendo las demas */
        let imagenes=despacho.querySelectorAll("img");
        await Promise.allSettled(Array.from(imagenes,imagen=>imagen.decode()));
        let inicioX=objetos[0].offsetLeft;

        /*Cojo la posicion del primer papel y le resto la de cada objeto para que salgan todos del mismo sitio en la X
          Al acabar la animacion el translate se queda a 0 y cada uno cae donde le puse en el css */
        objetos.forEach(elemento=>
        {
            let desplazamientoX=inicioX-elemento.offsetLeft;
            elemento.animate(
                [
                    {transform:"translate("+desplazamientoX+"px,-110vh) rotate(-6deg)"},
                    {transform:"translate(-10px,-5px) rotate(-1deg)",offset:0.75},
                    {transform:"translate(0,0)"}
                ],
                {duration:700,easing:"ease-out",fill:"backwards"}
            );
            elemento.style.visibility="visible";

            //La caida dura 700 milisegundos pero a los 450 ya esta llegando a la mesa y es cuando saco el polvo
            setTimeout(()=>this.crearPolvo(elemento,despacho),450);
        });
    }

    crearPolvo(elemento,despacho)
    {
        /*A esta funcion la llamo cuando caen los objetos y cuando suelto uno despues de moverlo
          Creo 12 div, los 6 primeros salen por la izquierda y para los otros 6 le sumo el ancho
          del objeto a la X para que salgan por la derecha */
        for(let i=0;i<12;i++)
        {
            let polvo=document.createElement("div");
            polvo.classList.add("polvo");

            let x;
            let movimientoX;

            if(i<6)
            {
                x=elemento.offsetLeft;
                movimientoX=-(10+Math.random()*40);
            }
            else
            {
                x=elemento.offsetLeft+elemento.offsetWidth;
                movimientoX=10+Math.random()*40;
            }

            /*Sumando el alto a la posicion de arriba saco la parte de abajo del objeto
              Le resto un numero aleatorio para que no salgan todas a la misma altura
              y con el movimientoY en negativo hago que suban */
            let y=elemento.offsetTop+elemento.offsetHeight-Math.random()*20;
            let movimientoY=-(10+Math.random()*35);
            let tamanio=3+Math.random()*6;

            polvo.style.width=tamanio+"px";
            polvo.style.height=tamanio+"px";

            polvo.style.left=x+"px";
            polvo.style.top=y+"px";

            despacho.appendChild(polvo);

            //Primero hago que la particula se agrande un poco y luego la voy haciendo mas pequeña hasta que desaparece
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

            //Aunque ya no se vea sigue en el html, si no la borro cada vez que mueva un papel se me quedan otros 12 div
            animacion.onfinish=()=>
            {
                polvo.remove();
            };
        }
    }
}
