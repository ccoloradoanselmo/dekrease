class VistaInicio{

    constructor() {}

    async init() {
        let cookies=this.getCookies();
        let idUsuario= await this.cogerId();
        console.log(idUsuario);
        this.btn_home_context = document.getElementById('btn_home_context');
        let botonEmpezar=document.getElementById("btn_home_start");
        // 2. Comprobar el id (mismo nombre que usas al crear)
        if(idUsuario===null){
            console.log("ha entrado como null");
            botonEmpezar.addEventListener("click",function()
            {
                window.location.href="./login.html";
            });
        }
        else{
            console.log("ha entrado como no null");
           if (cookies.idUsuario !== String(idUsuario)) {
                document.cookie = `idUsuario=${idUsuario}; path=/`;
                document.cookie = `general_${idUsuario}=100; path=/`;
                document.cookie = `musica_${idUsuario}=100; path=/`;
                document.cookie = `efectos_${idUsuario}=100; path=/`;
                document.cookie = `velocidadTexto_${idUsuario}=100; path=/`;
            } 
            

            botonEmpezar.addEventListener("click",function()
            {
                window.location.href="./jornada.html";
            });
        }
        this.btn_home_context?.addEventListener('click', ()=> this.mostraComoJugar());
    }

    
    getCookies(){
            return document.cookie.split(';').reduce((acc,  cookie) => {
                const [clave, valor] = cookie.trim().split('=');
                acc[clave] = valor;
                return acc;
            }, {});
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