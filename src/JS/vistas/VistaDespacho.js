import VistaCarga from './VistaCarga.js';

// En la mesa seguimos un expediente de principio a fin. Primero leemos los papeles,
// después firmamos una medida y por último entregamos los dos papeles y el sobre.
export default class VistaDespacho {
    constructor(controlador, idUsuario) {
        this.idUsuario = idUsuario;
        this.controlador = controlador;
        this.folio = new Audio("./resources/sound/folio.wav");
        this.folio.preload = "auto";
    }

    sonarFolio() {
        // Consultamos el volumen en cada movimiento para que los cambios en Ajustes se oigan enseguida.
        const cookies = Object.fromEntries(document.cookie.split("; ").map(c => c.split("=")));
        const usuario = this.idUsuario;
        const general = Number(cookies["general_" + usuario] ?? 100);
        const efectos = Number(cookies["efectos_" + usuario] ?? 100);
        const volumen = general * efectos / 10000;

        this.folio.pause();
        if (!(volumen > 0)) return;
        this.folio.volume = Math.min(1, volumen);
        this.folio.currentTime = 0;
        this.folio.play().catch(error => {
            if (error.name !== "AbortError") console.warn("Audio de folio no disponible", error);
        });
    }

    // Al abrir el despacho recuperamos los expedientes que quedan por resolver
    async iniciar(carga) {
        let despacho = document.getElementById("despacho");
        let objetos = despacho.querySelectorAll(".papel, #sobre");
        let lector = document.getElementById("lectorPapel");
        let ampliada = lector.querySelector("img");
        try {
            this.zona = document.getElementById("entrega");
            this.objetos = Array.from(objetos);
            this.entregados = 0;
            // Preguntamos dónde se quedó el jugador. Si ya terminó los expedientes, puede tener una escena pendiente.
            const datos = await this.controlador.cargarDespacho();
            if (datos.estado !== 'despacho') {
                window.location.replace(datos.estado === 'secuencia' ? './secuencia.html' : './index.html');
                return;
            }
            this.problemas = datos.problemas;
            await this.cargarActual(carga);
        }
        catch (error) {
            console.error(error);
            carga.ocultar();
            this.mostrarAviso("No se han podido cargar los documentos del despacho.");
            return;
        }

        // Los tres objetos se arrastran igual. Registramos el arrastre antes de los clics para que
        // al soltar un documento no se abra también el lector.
        objetos.forEach(objeto => this.prepararArrastre(objeto, despacho));

        // Los dos papeles comparten un lector. Al pulsar uno, copiamos su imagen y su descripción.
        despacho.querySelectorAll(".papel").forEach(papel => {
            papel.addEventListener("click", () => {
                let imagen = papel.querySelector("img");
                ampliada.src = imagen.src;
                ampliada.alt = imagen.alt;
                lector.showModal();
                this.sonarFolio();
            });
        });

        lector.addEventListener("click", () => lector.close());
        lector.addEventListener("close", () => this.sonarFolio());

        this.prepararSobre();

        // Al reducir la ventana, un papel podría quedar fuera de la mesa. Recolocamos los entregados
        // en su pila y devolvemos los demás a las posiciones que marca el diseño.
        window.addEventListener("resize", () => {
            objetos.forEach(objeto => {
                if (objeto.disabled) return this.colocar(objeto);
                objeto.style.left = "";
                objeto.style.top = "";
                objeto.classList.remove("encima");
            });
        });
    }

    mostrarAviso(mensaje) {
        const aviso = document.getElementById("avisoDespacho");
        aviso.querySelector("p").textContent = mensaje;
        aviso.showModal();
    }

    async mostrarProblema(problema) {
        // Antes de enseñar el expediente comprobamos que haya dos documentos y medidas entre las que elegir.
        if (!problema.decisiones?.length || problema.imagenes?.length < 2) {
            throw new Error("Faltan decisiones o imágenes del problema.");
        }
        document.getElementById("hojaDecisiones").dataset.problema = problema.idProblema;
        document.getElementById("descripcionProblema").textContent = problema.descripcion;
        this.cargarDecisiones(problema);
        await this.cargarImagenes(problema);
    }

    async cargarImagenes(problema) {
        const papeles = document.querySelectorAll("#despacho .papel img");
        // Preparamos los dos papeles a la vez para que entren en la mesa con sus imágenes listas.
        await Promise.all(Array.from(papeles, (imagen, i) => {
            imagen.src = "resources/img/" + encodeURIComponent(problema.imagenes[i]);
            imagen.alt = "Documento " + (i + 1) + " del problema " + problema.idProblema;
            return imagen.decode();
        }));
    }

    cargarDecisiones(problema) {
        const medidas = document.getElementById("medidas");
        // Retiramos las opciones anteriores y dejamos el título de la pregunta en su sitio.
        medidas.querySelectorAll("label").forEach(label => label.remove());

        // Barajamos una copia una sola vez por expediente. Así, si volvemos a leer los papeles,
        // al abrir el sobre encontraremos cada opción donde la dejamos.
        const decisiones = [...problema.decisiones];
        for (let i = decisiones.length - 1; i > 0; i--) {
            // Elegimos una posición al azar entre las que quedan y llevamos esa medida al final de ese grupo.
            const aleatoria = Math.floor(Math.random() * (i + 1));
            const auxiliar = decisiones[i];
            decisiones[i] = decisiones[aleatoria];
            decisiones[aleatoria] = auxiliar;
        }

        // El jugador ve el nombre de la medida. Para guardar la elección usamos su identificador,
        // que sigue siendo el mismo aunque la opción haya cambiado de sitio.
        for (const decision of decisiones) {
            const label = document.createElement("label");
            const input = document.createElement("input");
            input.type = "radio";
            input.name = "decision";
            input.required = true;
            input.value = decision.idDecision;
            input.dataset.descripcion = decision.descripcion;
            label.append(input, decision.nombre);
            medidas.appendChild(label);
        }
    }

    // El sobre permite elegir una medida y firmarla antes de entregar los papeles
    prepararSobre() {
        let sobre = document.getElementById("sobre");
        let imagen = document.getElementById("imagenSobre");
        let capa = document.getElementById("capaDecisiones");
        let hoja = document.getElementById("hojaDecisiones");
        let firmar = document.getElementById("firmar");
        let medida = document.getElementById("medidaElegida");
        const cerrarHoja = document.getElementById("cerrarHoja");
        // Firmar deja una elección pendiente. Al pulsar Continuar la enviamos y solo la damos
        // por confirmada cuando responde el servidor. Mientras tanto evitamos un segundo envío.
        let firmada = "";
        let confirmada = false;
        let guardando = false;

        function bloquearOpciones(bloquear) {
            hoja.querySelectorAll("input[name=decision]").forEach(opcion => {
                opcion.disabled = bloquear;
            });
        }

        // Al elegir una medida, la resolución muestra su texto completo. Si cambiamos de opinión
        // después de firmar, hay que firmar la nueva opción antes de continuar.
        function actualizarHoja() {
            let elegida = hoja.querySelector("input:checked");
            let coincide = elegida && elegida.value === firmada;

            medida.textContent = elegida?.dataset.descripcion ?? "";
            firmar.disabled = confirmada || !elegida || coincide;
            cerrarHoja.disabled = Boolean(firmada) && !coincide;
            firmar.textContent = coincide ? "Firmada" : "Firmar";
            cerrarHoja.textContent = firmada ? "Continuar →" : "← Volver a la mesa";
            cerrarHoja.classList.toggle("continuar", Boolean(firmada));
        }

        // Empezamos con la hoja limpia para no arrastrar marcas de otra consulta o del expediente anterior.
        sobre.addEventListener("click", async () => {
            this.sonarFolio();
            imagen.src = "resources/img/Sobre_abierto.png";
            confirmada = false;
            bloquearOpciones(false);
            hoja.reset();
            firmada = "";
            actualizarHoja();
            try {
                // Si ya hay una decisión guardada, la mostramos marcada y bloqueamos las demás opciones.
                firmada = await this.controlador.consultarDecision(hoja.dataset.problema);
                confirmada = Boolean(firmada);
                bloquearOpciones(confirmada);
                hoja.querySelectorAll("input[name=decision]").forEach(opcion => {
                    opcion.checked = opcion.value === firmada;
                });
                actualizarHoja();
            }
            catch (error) {
                medida.textContent = "No se ha podido consultar la decisión.";
                bloquearOpciones(true);
                firmar.disabled = true;
                console.error(error);
            }
            capa.showModal();
        });

        hoja.addEventListener("change", actualizarHoja);

        // Aquí solo recordamos qué medida se ha firmado. Todavía se puede revisar antes de enviarla.
        hoja.addEventListener("submit", evento => {
            evento.preventDefault();
            if (firmar.disabled || guardando) return;
            firmada = hoja.querySelector("input:checked").value;
            actualizarHoja();
        });

        // Evitamos que Escape cierre el sobre a mitad del guardado.
        capa.addEventListener("cancel", evento => {
            if (guardando) evento.preventDefault();
        });

        cerrarHoja.addEventListener("click", async () => {
            if (guardando) return;
            // Sin firma se puede volver a la mesa. Si ya estaba guardada, pasamos a la entrega sin enviarla otra vez.
            if (!firmada || confirmada) {
                capa.close();
                if (confirmada) this.activarEntrega();
                return;
            }

            guardando = true;
            cerrarHoja.disabled = true;
            bloquearOpciones(true);
            try {
                // Esperamos la confirmación antes de cerrar la hoja. Si falla, dejamos que el jugador vuelva a intentarlo.
                await this.controlador.firmarDecision(firmada);
                confirmada = true;
                capa.close();
                this.activarEntrega();
            } catch (error) {
                medida.textContent = error.message;
                bloquearOpciones(false);
            } finally {
                guardando = false;
                cerrarHoja.disabled = false;
            }
        });

        // Tanto el botón como Escape cierran la hoja. En ambos casos volvemos a dibujar el sobre cerrado.
        capa.addEventListener("close", () => {
            this.sonarFolio();
            imagen.src = "resources/img/Sobre_cerrado.png";
        });
    }

    // El contador empieza en cero porque aún hay que entregar dos papeles y un sobre.
    activarEntrega() {
        this.zona.hidden = false;
        this.zona.querySelector("b").textContent = "0/3";
        this.zona.animate([{ opacity: 0 }, { opacity: 1 }], 200);
    }

    // Basta con que el centro del objeto esté dentro del recuadro, aunque sobresalga alguna esquina.
    dentro(elemento) {
        const z = this.zona.getBoundingClientRect();
        const r = elemento.getBoundingClientRect();
        const x = r.left + r.width / 2;
        const y = r.top + r.height / 2;
        return x >= z.left && x <= z.right && y >= z.top && y <= z.bottom;
    }

    async depositar(elemento) {
        // Un objeto ya entregado queda desactivado para que no cuente dos veces.
        if (this.zona.hidden || elemento.disabled) return;
        this.sonarFolio();
        this.zona.classList.remove("dentro");
        // Comparamos la posición de partida con la de la pila para que el objeto se deslice hasta allí.
        const antes = elemento.getBoundingClientRect();
        elemento.disabled = true;
        elemento.classList.add("depositado");
        const n = ++this.entregados;
        elemento.style.zIndex = n;
        this.colocar(elemento);
        const ahora = elemento.getBoundingClientRect();
        this.zona.querySelector("b").textContent = `${n}/3`;
        await elemento.animate([
            { transform: `translate(${antes.left-ahora.left}px,${antes.top-ahora.top}px)` },
            { transform: "none" }
        ], { duration: 180, easing: "ease-out" }).finished;
        // El tercer objeto completa el expediente. Esperamos a que termine de colocarse antes de retirar la pila.
        if (n === 3) await this.avanzar();
    }

    // Desplazamos un poco cada pieza para que se note que hay varios documentos apilados.
    colocar(elemento) {
        const z = this.zona;
        const margen = (Number(elemento.style.zIndex) - 2) * z.clientWidth * .03;
        elemento.style.left = (z.offsetLeft + (z.offsetWidth - elemento.offsetWidth) / 2 + margen) + "px";
        elemento.style.top = (z.offsetTop + (z.offsetHeight - elemento.offsetHeight) / 2 + margen) + "px";
    }

    // Tras la entrega comprobamos si queda otro expediente o toca ver la historia
    async avanzar() {
        this.zona.hidden = true;
        // Hacemos que los tres objetos salgan juntos y esperamos a que desaparezcan antes de reutilizarlos.
        await Promise.all(this.objetos.map(objeto => objeto.animate([
            { transform: "translateY(-110vh) rotate(-6deg)" },
            { transform: "translate(-10px,-5px) rotate(-1deg)", offset: .75 },
            { transform: "none" }
        ], { duration: 600, direction: "reverse", easing: "ease-out" }).finished));

        this.entregados = 0;
        for (const objeto of this.objetos) {
            objeto.style.visibility = "hidden";
            objeto.style.left = objeto.style.top = objeto.style.zIndex = "";
            objeto.classList.remove("depositado", "encima");
            objeto.disabled = false;
        }
        const carga = new VistaCarga();
        carga.programar();
        try {
            // El servidor confirma la entrega y nos dice si toca abrir otro expediente o ver la historia.
            const datos = await this.controlador.entregarProblema(this.problemas[0].idProblema);
            if (datos.estado === 'secuencia') {
                await carga.finalizar();
                window.location.replace('./secuencia.html');
                return;
            }
            // Solo quitamos el expediente de la lista cuando sabemos que la entrega se ha guardado.
            this.problemas.shift();
            await this.cargarActual(carga);
        } catch (error) {
            console.error(error);
            carga.ocultar();
            this.mostrarAviso("No se pudo continuar. Recarga la jornada para recuperar el expediente.");
        }
    }

    async cargarActual(carga) {
        // El primer expediente pendiente es el que debe aparecer en la mesa al entrar o al reanudar la partida.
        const problema = this.problemas[0];
        if (!problema) {
            carga.ocultar();
            this.mostrarAviso("No quedan problemas disponibles para esta jornada.");
            return;
        }
        const despacho = document.getElementById("despacho");
        const firmada = await carga.cargar(async () => {
            await this.mostrarProblema(problema);
            const imagenes = despacho.querySelectorAll("img");
            // Mientras se preparan las imágenes, consultamos si el jugador llegó a firmar antes de salir.
            const [decision] = await Promise.all([
                this.controlador.consultarDecision(problema.idProblema),
                Promise.allSettled(Array.from(imagenes, imagen => imagen.decode()))
            ]);
            return decision;
        });
        this.animarEntrada(despacho, this.objetos);
        // Si quedó pendiente la entrega, podemos retomarla sin volver a firmar.
        if (firmada) this.activarEntrega();
    }

    prepararArrastre(elemento, despacho) {
        let inX = 0;
        let inY = 0;
        let elementoX = 0;
        let elementoY = 0;
        let arrastrado = false;

        // Nos quedamos con el dedo o el botón principal que inició el movimiento.
        elemento.addEventListener("pointerdown", (evento) => {
            if (!evento.isPrimary || evento.button !== 0) {
                return;
            }

            // Recordamos dónde estaban el puntero y el papel para que el papel no salte al tocarlo.
            inX = evento.clientX;
            inY = evento.clientY;
            elementoX = elemento.offsetLeft;
            elementoY = elemento.offsetTop;
            arrastrado = false;

            // Seguimos recibiendo el movimiento aunque el puntero salga de los bordes del papel.
            elemento.setPointerCapture(evento.pointerId);
        });

        elemento.addEventListener("pointermove", (evento) => {
            if (!elemento.hasPointerCapture(evento.pointerId)) {
                return;
            }

            let diX = evento.clientX - inX;
            let diY = evento.clientY - inY;

            // Damos seis píxeles de margen porque al hacer clic es fácil mover un poco la mano.
            if (!arrastrado && Math.abs(diX) <= 6 && Math.abs(diY) <= 6) {
                return;
            }

            // Al empezar a arrastrar, ponemos este objeto por encima de los demás y hacemos sonar el papel una vez.
            if (!arrastrado) {
                this.sonarFolio();
                despacho.querySelector(".encima")?.classList.remove("encima");
                elemento.classList.add("encima");
                arrastrado = true;
            }

            // Restamos el tamaño del objeto al de la mesa. Así, al llegar al borde, el papel sigue entero a la vista.
            let limiteX = despacho.clientWidth - elemento.offsetWidth;
            let limiteY = despacho.clientHeight - elemento.offsetHeight;

            let nuevaX = Math.max(0, Math.min(elementoX + diX, limiteX));
            let nuevaY = Math.max(0, Math.min(elementoY + diY, limiteY));

            elemento.style.left = nuevaX + "px";
            elemento.style.top = nuevaY + "px";
            if (!this.zona.hidden) this.zona.classList.toggle("dentro", this.dentro(elemento));
        });

        // Al soltar el objeto comprobamos dónde ha caído. Solo se entrega si la zona está activa y ha entrado en ella.
        elemento.addEventListener("pointerup", (evento) => {
            if (elemento.hasPointerCapture(evento.pointerId) && arrastrado) {
                this.crearPolvo(elemento, despacho);
                if (!this.zona.hidden && this.dentro(elemento)) this.depositar(elemento);
                else this.sonarFolio();
            }
        });

        // El navegador puede enviar un clic justo después de soltar un papel. Lo interceptamos para que
        // no se abra. Durante la entrega también admitimos la activación por teclado, que llega con detail igual a cero.
        elemento.addEventListener("click", (evento) => {
            if (!this.zona.hidden) {
                evento.stopImmediatePropagation();
                if (evento.detail === 0) this.depositar(elemento);
                return;
            }
            if (arrastrado && evento.detail !== 0) {
                evento.stopImmediatePropagation();
            }
        });
    }

    animarEntrada(despacho, objetos) {
        let inicioX = objetos[0].offsetLeft;

        // Los tres objetos caen desde el mismo punto y se separan hasta ocupar su lugar en la mesa.
        objetos.forEach(elemento => {
            let desplazamientoX = inicioX - elemento.offsetLeft;
            elemento.animate(
                [
                    { transform: "translate(" + desplazamientoX + "px,-110vh) rotate(-6deg)" },
                    { transform: "translate(-10px,-5px) rotate(-1deg)", offset: 0.75 },
                    { transform: "translate(0,0)" }
                ],
                { duration: 700, easing: "ease-out", fill: "backwards" }
            );
            elemento.style.visibility = "visible";

            // Levantamos el polvo al tocar la mesa, antes de que termine el pequeño rebote.
            setTimeout(() => this.crearPolvo(elemento, despacho), 450);
        });
    }

    crearPolvo(elemento, despacho) {
        // Al caer el papel salen seis motas por cada lado.
        for (let i = 0; i < 12; i++) {
            let polvo = document.createElement("div");
            polvo.classList.add("polvo");

            let x;
            let movimientoX;

            if (i < 6) {
                x = elemento.offsetLeft;
                movimientoX = -(10 + Math.random() * 40);
            }
            else {
                x = elemento.offsetLeft + elemento.offsetWidth;
                movimientoX = 10 + Math.random() * 40;
            }

            // Variamos la altura, el recorrido y el tamaño para que las motas no suban todas en fila.
            let y = elemento.offsetTop + elemento.offsetHeight - Math.random() * 20;
            let movimientoY = -(10 + Math.random() * 35);
            let tamanio = 3 + Math.random() * 6;

            polvo.style.width = tamanio + "px";
            polvo.style.height = tamanio + "px";

            polvo.style.left = x + "px";
            polvo.style.top = y + "px";

            despacho.appendChild(polvo);

            let animacion = polvo.animate(
                [
                    {
                        transform: "translate(0,0) scale(0.5)",
                        opacity: 0.9
                    },
                    {
                        transform: "translate(" + movimientoX * 0.6 + "px," + movimientoY * 0.4 + "px) scale(1.4)",
                        opacity: 0.7,
                        offset: 0.4
                    },
                    {
                        transform: "translate(" + movimientoX + "px," + movimientoY + "px) scale(0.3)",
                        opacity: 0
                    }
                ],
                {
                    duration: 350 + Math.random() * 250,
                    easing: "ease-out"
                }
            );

            // Al desaparecer las retiramos de la página para que no se acumulen con cada movimiento.
            animacion.onfinish = () => {
                polvo.remove();
            };
        }
    }
}
