class VistaInicio{

        

    constructor() {
        
        let cookies=this.getCookies();
        let idUsuario= this.cogerId();
        // 2. Comprobar el id (mismo nombre que usas al crear)
        if (cookies.idUsuario !== String(idUsuario)) {
            document.cookie = `idUsuario=${idUsuario}; path=/`;
            document.cookie = `general_${idUsuario}=100; path=/`;
            document.cookie = `musica_${idUsuario}=100; path=/`;
            document.cookie = `efectos_${idUsuario}=100; path=/`;
            document.cookie = `velocidadTexto_${idUsuario}=100; path=/`;
        }

        this.btn_home_context = document.getElementById('btn_home_context');
        this.btn_home_context?.addEventListener('click', ()=> this.mostraComoJugar());
        
        let botonEmpezar=document.getElementById("btn_home_start");

        botonEmpezar.addEventListener("click",function()
        {
            window.location.href="./jornada.html";
        });
    }

    
    getCookies(){
            return document.cookie.split(';').reduce((acc,  cookie) => {
                const [clave, valor] = cookie.trim().split('=');
                acc[clave] = valor;
                return acc;
            }, {});
        }


    cogerId(){
    /*return fetch('../../PHP/inde.php?controlador=el que sea&metodo=el que sea')  //cambiar controlador y metodo
        .then((response)=>{
            if(!response.ok)
                throw new Error("sin acceso a datos");
            else
                return response.json();
        })
        .catch((error)=>{
            console.log(error);
        });*/
    return 'user-12';
    }

        mostraComoJugar(){
            let explicacion_dialogo = document.getElementById('explicacion-dialogo');
            explicacion_dialogo.style.display = 'block';

            let btn_how_to_play_close = document.getElementById('btn_how_to_play_close');
            btn_how_to_play_close.addEventListener('click', ()=>{
                explicacion_dialogo.style.display = 'none';
            })
        }
  }
export default VistaInicio;