// Cada escena combina una ilustración, el nombre de quien habla y una frase que aparece letra a letra.
export default class VistaSecuencia {
    constructor(controlador, idUsuario) {
        this.idUsuario = idUsuario;
        this.controlador = controlador;
        this.vertical = matchMedia("(orientation: portrait)");
        this.imagenes = new Map();
        this.caja = document.querySelector("#dialog_box");
        this.texto = document.querySelector("#dialog_text");
        this.flecha = document.querySelector("#dialog_next");
        this.vinetas = document.querySelector("#vinetas");
        // El índice indica qué frase toca. La fase nos permite distinguir entre completar esa frase y pasar a la siguiente.
        this.indice = 0;
        this.fase = "cargando";
    }

    // Recuperamos la escena pendiente antes de mostrar la primera imagen
    async iniciar(carga) {
        // Buscamos los ajustes de esta cuenta en el navegador. Si falta alguno, usamos el valor 100.
        const cookies = Object.fromEntries(document.cookie.split("; ").map(c => c.split("=")));
        const ajuste = clave => Number(cookies[clave + "_" + this.idUsuario] ?? 100);
        // Cuanto más rápida sea la lectura, menos tiempo dejamos entre dos letras.
        this.intervalo = ({ 0: 80, 50: 50, 100: 30 })[ajuste("velocidadTexto")] ?? 30;
        // La voz respeta tanto el volumen general como el de los efectos.
        this.volumen = ajuste("general") * ajuste("efectos") / 10000;
        // Preparamos el sonido mientras se carga la historia. Si falla, se puede seguir leyendo.
        this.prepararAudio().catch(error => console.warn("Audio no disponible", error));

        // Tocar la pantalla y pulsar espacio hacen lo mismo. Mantener la tecla pulsada no salta varias frases.
        document.querySelector("#comic").addEventListener("click", () => this.avanzar());
        document.addEventListener("keydown", evento => {
            if (evento.code === "Space" && !evento.repeat && this.fase !== "error") {
                evento.preventDefault();
                this.avanzar();
            }
        });
        document.querySelector("#reintentar").onclick = () => location.reload();
        // Al girar el móvil a vertical se oculta la escena. Cortamos también el sonido de la última letra.
        this.vertical.addEventListener("change", () => {
            if (this.vertical.matches) this.silenciar();
        });
        try {
            await carga.cargar(async () => {
                const datos = await this.controlador.cargarSecuencia();
                // Si se abrió esta página sin una escena pendiente, volvemos al menú o a la jornada que corresponda.
                if (datos.estado !== 'secuencia') {
                    window.location.replace(datos.estado === 'menu' ? './index.html' : './jornada.html?continuar');
                    return;
                }
                this.escenas = datos.escenas;
                // Esperamos a que se pueda dibujar la primera imagen antes de retirar la pantalla de carga.
                await this.imagen(this.escenas[0].imagen).decode();
            });
            if (this.escenas) this.mostrar();
        } catch {
            this.error();
        }
    }

    async prepararAudio() {
        if (!this.volumen) return;
        // Todas las letras pasan por el mismo control de volumen.
        this.audio = new AudioContext();
        this.salida = this.audio.createGain();
        this.salida.gain.value = this.volumen;
        this.salida.connect(this.audio.destination);
        // Descargamos el sonido una sola vez y lo dejamos preparado para repetirlo durante el diálogo.
        const respuesta = await fetch("./resources/sound/voz_letra.wav");
        this.voz = await this.audio.decodeAudioData(await respuesta.arrayBuffer());
    }

    silenciar() {
        this.sonido?.stop();
        this.sonido = null;
    }

    // Cortamos el sonido anterior antes de reproducir el de la siguiente letra para que no se superpongan.
    sonar() {
        if (!this.voz || this.audio.state !== "running") return;
        this.silenciar();
        this.sonido = this.audio.createBufferSource();
        this.sonido.buffer = this.voz;
        this.sonido.connect(this.salida);
        this.sonido.start();
    }

    // Si cambiamos de pestaña o giramos el móvil a vertical, dejamos de contar el tiempo de lectura.
    esperar(ms, cancelar = () => false) {
        return new Promise(resolve => {
            let anterior = performance.now();
            const paso = ahora => {
                if (!this.vertical.matches && !document.hidden) {
                    // Después de una pausa larga descontamos como máximo una décima de segundo para evitar un salto brusco.
                    ms -= Math.min(ahora - anterior, 100);
                    // Un toque puede interrumpir la espera entre letras y mostrar la frase entera.
                    if (ms <= 0 || cancelar()) return resolve();
                }
                anterior = ahora;
                requestAnimationFrame(paso);
            };
            requestAnimationFrame(paso);
        });
    }

    // Si volvemos al mismo escenario, aprovechamos la imagen que ya tenemos guardada.
    imagen(ruta) {
        if (!this.imagenes.has(ruta)) {
            const img = new Image();
            img.alt = "";
            img.src = ruta;
            this.imagenes.set(ruta, img);
        }
        return this.imagenes.get(ruta);
    }

    async mostrar() {
        // Durante el cambio de imagen ignoramos los toques para que nadie se salte un diálogo por accidente.
        this.fase = "transicion";
        this.flecha.hidden = true;
        const actual = this.escenas[this.indice];
        const anterior = this.escenas[this.indice - 1];
        const siguiente = this.escenas[this.indice + 1];
        // Mientras el jugador lee, adelantamos la descarga de la próxima ilustración.
        if (siguiente) this.imagen(siguiente.imagen);

        if (anterior) {
            // Desvanecemos la frase anterior antes de cambiar el nombre y el texto.
            this.caja.style.opacity = "0";
            await this.esperar(180);
            this.caja.hidden = true;
            this.caja.style.opacity = "";
        }
        // Dos personajes pueden hablar sobre la misma imagen. En ese caso seguimos con el diálogo sin repetir el fundido.
        if (actual.imagen !== anterior?.imagen) {
            const img = this.imagen(actual.imagen);
            try {
                await img.decode();
            } catch {
                this.error();
                return;
            }
            document.querySelector("#estado").hidden = true;
            // Colocamos la nueva viñeta encima de la anterior y retiramos la de abajo cuando termina el fundido.
            const previa = this.vinetas.firstElementChild;
            this.vinetas.append(img);
            const fundido = img.getAnimations().find(animacion => animacion.animationName === "fundido");
            if (fundido) await fundido.finished;
            else await this.esperar(500);
            previa?.remove();
            // Damos un momento para mirar la ilustración antes de que aparezca el cuadro de texto.
            await this.esperar(1500);
        }

        document.querySelector("#dialog_name").textContent = actual.personaje.toUpperCase();
        this.texto.textContent = "";
        this.caja.hidden = false;
        // Esperamos a que el cuadro termine de entrar antes de escribir la primera letra.
        await this.esperar(300);
        this.fase = "escribiendo";
        for (const letra of actual.dialogo) {
            this.texto.textContent += letra;
            // Los espacios y los signos de puntuación también marcan el ritmo, pero solo las letras suenan.
            if (/\p{L}/u.test(letra)) this.sonar();
            await this.esperar(this.intervalo, () => this.fase === "completar");
            if (this.fase === "completar") break;
        }
        // Si el jugador interrumpió la escritura, completamos lo que faltaba. La flecha indica que ya puede avanzar.
        this.texto.textContent = actual.dialogo;
        this.flecha.hidden = false;
        this.fase = "listo";
    }

    async avanzar() {
        // En vertical esperamos a que el jugador gire la pantalla para seguir leyendo
        if (this.vertical.matches) return;
        // Algunos navegadores esperan al primer toque del jugador para permitir el sonido.
        if (this.audio?.state === "suspended") this.audio.resume();
        // Un toque mientras se escribe completa la frase. Cuando ya está entera, el siguiente toque avanza.
        if (this.fase === "escribiendo") {
            this.silenciar();
            this.fase = "completar";
        } else if (this.fase === "listo") {
            this.silenciar();
            if (++this.indice < this.escenas.length) {
                this.mostrar();
            } else {
                // Al terminar la última frase bloqueamos más avances hasta saber si toca otra jornada o el desenlace.
                this.fase = "fin";
                try {
                    const datos = await this.controlador.terminarSecuencia();
                    const final = datos.estado === 'finalizada';
                    window.location.replace(final ? './final.html' : './jornada.html?continuar');
                } catch {
                    this.error();
                }
            }
        }
    }

    // Si algo falla, retiramos la viñeta y mostramos el botón para volver a intentarlo.
    error() {
        this.fase = "error";
        this.vinetas.replaceChildren();
        const estado = document.querySelector("#estado");
        estado.hidden = false;
        estado.textContent = "No se pudo completar la secuencia.";
        document.querySelector("#reintentar").hidden = false;
    }
}
