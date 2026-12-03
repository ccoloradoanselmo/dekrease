class VistaInicio{

    constructor(controlador) {
            this.controlador = controlador;

            // 1. Parsear cookies correctamente
            const cookies = this.getCookies();
            console.log(cookies);

            // 2. Comprobar el id (mismo nombre que usas al crear)
            if (cookies.idUsuario !== String(controlador.cogerId())) {
                document.cookie = `idUsuario=${controlador.cogerId()}; path=/`;
                document.cookie = `general=100; path=/`;
                document.cookie = `musica=100; path=/`;
                document.cookie = `efectos=100; path=/`;
                document.cookie = `velocidadTexto=100; path=/`;
                console.log('hecho');
            }

            this.btn_home_settings = document.getElementById('btn_home_settings');
            this.btn_home_settings?.addEventListener('click', () => this.crearConfig());
        }

      // 4. Método correcto de la clase
        crearConfig() {
            let divConf = document.createElement('div');

            let divAudio = document.createElement('div');

            let lGeneral = document.createElement('label');
            lGeneral.innerText=this.getValorCookie('general');
            let vGeneral = document.createElement('input');
            vGeneral.type='range';
            vGeneral.value=this.getValorCookie('general');
            
            vGeneral.addEventListener('input',()=>{
                lGeneral.innerText=vGeneral.value;
                this.setCookie('general',vGeneral.value);
            });

            let lMusica = document.createElement('label');
            lMusica.innerText=this.getValorCookie('musica');
            let vMusica = document.createElement('input');
            vMusica.type='range';
            vMusica.value=this.getValorCookie('musica');

            vMusica.addEventListener('input',()=>{
                lMusica.innerText=vMusica.value;
                this.setCookie('musica',vMusica.value);
            });

            let lEfectos = document.createElement('label');
            lEfectos.innerText=this.getValorCookie('efectos');
            let vEfectos = document.createElement('input');
            vEfectos.type='range';
            vEfectos.value=this.getValorCookie('efectos');

            vEfectos.addEventListener('input',()=>{
                lEfectos.innerText=vEfectos.value;
                this.setCookie('efectos',vEfectos.value);
            });

            let divVelocidad=document.createElement('div');
            let baja=document.createElement('label');
            baja.innerText='Baja';
            let normal=document.createElement('label');
            normal.innerText='Normal';
            let alta=document.createElement('label');
            alta.innerText='Alta';
            let velocidadTexto=document.createElement('input');
            velocidadTexto.type='range';
            velocidadTexto.value=this.getValorCookie('velocidadTexto');

            velocidadTexto.addEventListener('input', ()=>{
                this.setCookie('velocidadTexto',velocidadTexto.value);
            });

            let btn_restablecer=document.createElement('button');
            btn_restablecer.innerText='Restablecer por defecto';
            btn_restablecer.addEventListener('click',()=>{
                lGeneral.innerText=100;
                vGeneral.value=100;
                this.setCookie('general',vGeneral.value);

                lMusica.innerText=100;
                vMusica.value=100;
                this.setCookie('musica',vMusica.value);

                lEfectos.innerText=100;
                vEfectos.value=100;
                this.setCookie('efectos',vEfectos.value);

                velocidadTexto.value=50;
                this.setCookie('velocidadTexto',velocidadTexto.value);
            });

            let btn_cerrar=document.createElement('button');

            divAudio.appendChild(vGeneral);
            divAudio.appendChild(lGeneral);
            divAudio.appendChild(vMusica);
            divAudio.appendChild(lMusica);
            divAudio.appendChild(vEfectos);
            divAudio.appendChild(lEfectos);
            divVelocidad.appendChild(velocidadTexto);
            divVelocidad.appendChild(baja);
            divVelocidad.appendChild(normal);
            divVelocidad.appendChild(alta);
            divConf.appendChild(divAudio);
            divConf.appendChild(divVelocidad);
            divConf.appendChild(btn_restablecer);
            divConf.appendChild(btn_cerrar);

            let body=document.querySelector('body');
            body.appendChild(divConf);
        }

        setCookie(clave,valor){
            document.cookie=String(clave+"="+valor+"; path=/");
        }

        getCookies(){
            return document.cookie.split(';').reduce((acc,  cookie) => {
                const [clave, valor] = cookie.trim().split('=');
                acc[clave] = valor;
                return acc;
            }, {});
        }

        getValorCookie(clave2){
            return document.cookie.split(';').find(cookie => {
                const [clave, valor] = cookie.trim().split('=');
                if(clave===clave2)
                    return valor;
            });
        }
  }
export default VistaInicio;