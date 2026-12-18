class VistaAjuste{
    constructor(){}

    async init(){
        const boton = document.querySelector('#btn_home_settings, #btn_config');
        if (!boton) return;
        if(await this.cogerId()===null){
            boton.addEventListener("click",function()
            {
                window.location.href="./login.html";
            });
        }
        else{
            const panel = document.getElementById('config-overlay');
            // Preparo los controles una sola vez, aunque se abra varias veces el menú.
            boton.addEventListener('click', () => this.crearConfig(awaitthis.cogerId()), { once: true });
            boton.addEventListener('click', () => {
                if (panel.showModal) panel.showModal();
                else panel.style.display = 'flex';
            });
            document.getElementById('btn_config_back').addEventListener('click', () => {
                if (panel.close) panel.close();
                else panel.style.display = 'none';
            });
        }
        
    }

    cogerId(){
        return fetch('../php/index.php?c=CUsuario&m=cogerId')  //cambiar controlador y metodo
            .then((response)=>{
                if(!response.ok)
                    throw new Error("sin acceso a datos");
                else
                    return response.json();
            })
            .catch((error)=>{
                console.log(error);
            });
    }

    crearConfig(idUsuario) {

            // Se puede entrar directamente al despacho sin pasar por el inicio.
            if (!this.getCookies().idUsuario) this.setCookie('idUsuario', idUsuario);

            let lGeneral = document.getElementById('spGeneral');
            lGeneral.innerText=this.getValorCookie(`general_${idUsuario}`)+'%';
            let vGeneral = document.getElementById('vol_general');
            vGeneral.type='range';
            vGeneral.style.setProperty('--progress',this.getValorCookie(`general_${idUsuario}`)+'%');
            vGeneral.value=this.getValorCookie(`general_${idUsuario}`);
            
            vGeneral.addEventListener('input',()=>{
                lGeneral.innerText=vGeneral.value+'%';
                vGeneral.style.setProperty('--progress',vGeneral.value+'%');
                this.setCookie(`general_${idUsuario}`,vGeneral.value);
            });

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

        getValorCookie(clave){
            return this.getCookies()[clave] || '100';
        }

}

export default VistaAjuste;
