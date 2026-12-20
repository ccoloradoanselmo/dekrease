class VistaAjuste {
    // En el despacho abrimos los ajustes desde el engranaje. En el menú se encarga VistaInicio.
    init(idUsuario) {
        document.getElementById('btn_config')?.addEventListener('click', () => this.abrir(idUsuario));
    }

    abrir(idUsuario) {
        const panel = document.getElementById('config-overlay');
        // Al abrir el panel por primera vez conectamos los controles. Si repitiéramos este paso,
        // cada movimiento de una barra se procesaría varias veces.
        if (!this.configurada) {
            this.crearConfig(idUsuario);
            document.getElementById('btn_config_back').addEventListener('click', () => {
                if (panel.close) panel.close();
                else panel.style.display = 'none';
            });
            this.configurada = true;
        }
        // En el despacho el panel es un diálogo. En el inicio mostramos el contenedor que oscurece el menú.
        if (panel.showModal) panel.showModal();
        else panel.style.display = 'flex';
    }

    // Cada jugador conserva sus propios ajustes aunque comparta el navegador
    crearConfig(idUsuario) {


            // Cada ajuste lleva el número del jugador en su nombre. Así dos personas que usan
            // el mismo navegador pueden tener volúmenes distintos.
            let lGeneral = document.getElementById('spGeneral');
            lGeneral.innerText=this.getValorCookie(`general_${idUsuario}`)+'%';
            let vGeneral = document.getElementById('vol_general');
            vGeneral.type='range';
            vGeneral.style.setProperty('--progress',this.getValorCookie(`general_${idUsuario}`)+'%');
            vGeneral.value=this.getValorCookie(`general_${idUsuario}`);
            
            // Mientras arrastramos la barra, cambian el porcentaje y el relleno. El valor se guarda al instante.
            vGeneral.addEventListener('input',()=>{
                lGeneral.innerText=vGeneral.value+'%';
                vGeneral.style.setProperty('--progress',vGeneral.value+'%');
                this.setCookie(`general_${idUsuario}`,vGeneral.value);
            });

            // La música tiene su propia barra para poder bajarla sin tocar los efectos.
            let lMusica = document.getElementById('spMusica');
            lMusica.innerText=this.getValorCookie(`musica_${idUsuario}`)+'%';
            let vMusica = document.getElementById('vol_musica');
            vMusica.type='range';
            vMusica.style.setProperty('--progress',this.getValorCookie(`musica_${idUsuario}`)+'%');
            vMusica.value=this.getValorCookie(`musica_${idUsuario}`);

            vMusica.addEventListener('input',()=>{
                lMusica.innerText=vMusica.value+'%';
                vMusica.style.setProperty('--progress',vMusica.value+'%');
                this.setCookie(`musica_${idUsuario}`,vMusica.value);
            });

            // Este nivel se usa, por ejemplo, para el sonido que hacen los papeles al moverlos.
            let lEfectos = document.getElementById('spEfectos');
            lEfectos.innerText=this.getValorCookie(`efectos_${idUsuario}`)+'%';
            let vEfectos = document.getElementById('vol_efectos');
            vEfectos.type='range';
            vEfectos.style.setProperty('--progress',this.getValorCookie(`efectos_${idUsuario}`)+'%');
            vEfectos.value=this.getValorCookie(`efectos_${idUsuario}`);

            vEfectos.addEventListener('input',()=>{
                lEfectos.innerText=vEfectos.value+'%';
                vEfectos.style.setProperty('--progress',vEfectos.value+'%');
                this.setCookie(`efectos_${idUsuario}`,vEfectos.value);
            });

            // Esta barra controla el ritmo al que aparecen las letras durante la historia.
            let velocidadTexto=document.getElementById('vel_texto');
            velocidadTexto.type='range';
            velocidadTexto.value=this.getValorCookie(`velocidadTexto_${idUsuario}`);
            velocidadTexto.style.setProperty('--progress', velocidadTexto.value+'%');

            velocidadTexto.addEventListener('input', ()=>{
                velocidadTexto.style.setProperty('--progress', velocidadTexto.value+'%');
                this.setCookie(`velocidadTexto_${idUsuario}`,velocidadTexto.value);
            });

            let btn_restablecer=document.getElementById('btn_config_reset');
            btn_restablecer.innerText='Restablecer por defecto';
            // Restablecer deja los tres volúmenes al máximo y la velocidad del texto a la mitad.
            // También guardamos esos valores para que se mantengan al cambiar de pantalla.
            btn_restablecer.addEventListener('click',()=>{
                lGeneral.innerText=100+'%';
                vGeneral.value=100;
                vGeneral.style.setProperty('--progress',vGeneral.value+'%');
                this.setCookie(`general_${idUsuario}`,vGeneral.value);

                lMusica.innerText=100+'%';
                vMusica.value=100;
                vMusica.style.setProperty('--progress',vMusica.value+'%');
                this.setCookie(`musica_${idUsuario}`,vMusica.value);

                lEfectos.innerText=100+'%';
                vEfectos.value=100;
                vEfectos.style.setProperty('--progress', vEfectos.value+'%');
                this.setCookie(`efectos_${idUsuario}`,vEfectos.value);

                velocidadTexto.value=50;
                velocidadTexto.style.setProperty('--progress',velocidadTexto.value+'%');
                this.setCookie(`velocidadTexto_${idUsuario}`,velocidadTexto.value);
            });

        }

        // Guardamos la preferencia en el navegador para que se pueda leer desde todas las pantallas.
        setCookie(clave,valor){
            document.cookie=String(clave+"="+valor+"; path=/");
        }

        // El navegador entrega las cookies en una sola cadena. Separamos cada nombre de su valor
        // para poder buscar un ajuste concreto, por ejemplo el volumen de efectos del jugador.
        getCookies(){
            return document.cookie.split(';').reduce((acc,  cookie) => {
                const [clave, valor] = cookie.trim().split('=');
                acc[clave] = valor;
                return acc;
            }, {});
        }

        // Si el jugador aún no ha guardado este ajuste, la barra empieza en 100.
        getValorCookie(clave){
            return this.getCookies()[clave] || '100';
        }

}

export default VistaAjuste;
