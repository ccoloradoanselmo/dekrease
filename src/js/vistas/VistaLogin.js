import { limpiarJornada } from '../modelos/ModeloPartida.js';

// Esta vista recoge los datos del jugador y muestra la respuesta que recibe del controlador.
class VistaLogin {
    constructor(controlador, registro = false){
        this.controlador = controlador;
        this.registro = registro;
    }

    async init(){
        // Localizamos una sola vez los campos que vamos a leer y el botón que vamos a bloquear durante el envío.
        this.form          = document.getElementById('login_form');
        this.inputUsuario  = document.getElementById('login_username');
        this.inputPassword = document.getElementById('login_password');
        this.btnSubmit     = document.getElementById('btn_login_submit');

        if (!this.form || !this.btnSubmit) {
            console.error('No existe #login_form o #btn_login_submit');
            return;
        }

        // Si el navegador envía el formulario, evitamos que recargue la página y borre lo que se ha escrito.
        this.form.addEventListener('submit', (e) => {
            e.preventDefault();
            this.onSubmit();
        });
    }

    async onSubmit(){
        // Evitamos enviar dos veces los mismos datos si el jugador pulsa varias veces
        if (this.btnSubmit.disabled) return;
        // Un nuevo intento empieza sin el aviso anterior y con el botón bloqueado para evitar otro clic.
        this.limpiarError();

        this.deshabilitarBoton(true);

        const datos = this.leerDatos();


        try {
            // Esperamos la respuesta antes de cambiar de pantalla. Si algo falla, el jugador puede corregir sus datos aquí.
            // Al crear una cuenta volvemos al acceso sin iniciar la partida
            if (this.registro) {
                this.irA(await this.controlador.registrarUsuario(datos));
                return;
            }
            const redirectUrl = await this.controlador.iniciarSesion(datos);

            // La pestaña puede conservar datos de otra cuenta. Los quitamos antes de entrar al menú.
            limpiarJornada();
            this.irA(redirectUrl);

        } catch (err) {
            this.mostrarError(err.message);

            // Si la entrada falla, el botón vuelve a estar disponible para otro intento.
            this.deshabilitarBoton(false);
        }
    }

    // Quitamos los espacios de los extremos del nombre. En la contraseña esos espacios pueden ser intencionados.
    leerDatos(){
        return {
            usuario:  this.inputUsuario.value.trim(),
            password: this.inputPassword.value,
        };
    }

    mostrarError(msg){
        // Creamos el aviso la primera vez y reutilizamos ese mismo espacio en los intentos siguientes.
        if (!this.errorBox) {
            this.errorBox = document.createElement('p');
            this.errorBox.id = 'login_error';
            this.errorBox.className = 'login-error';
            this.form.appendChild(this.errorBox);
        }
        this.errorBox.textContent = msg;
        this.errorBox.hidden = false;
    }

    limpiarError(){
        if (!this.errorBox) return;
        this.errorBox.textContent = '';
        this.errorBox.hidden = true;
    }

    // El texto del mismo formulario cambia al entrar o al crear una cuenta
    deshabilitarBoton(estado){
        // El texto del botón indica si todavía estamos esperando una respuesta.
        this.btnSubmit.disabled = estado;
        if (this.registro) {
            this.btnSubmit.textContent = estado ? 'Registrando…' : 'Registrarse';
        } else {
            this.btnSubmit.textContent = estado ? 'Entrando…' : 'Iniciar sesión';
        }
    }

    irA(url){
        window.location.href = url;
    }
}

export default VistaLogin;
