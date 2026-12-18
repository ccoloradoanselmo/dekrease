import { limpiarJornada } from '../modelos/ModeloPartida.js';

// Esta vista recoge los datos del jugador y muestra la respuesta que recibe del controlador.
class VistaLogin {
    constructor(controlador){
        this.controlador = controlador;
    }

    async init(){
        // Localizamos una sola vez los campos que vamos a leer y el botón que vamos a bloquear durante el envío.
        this.form          = document.getElementById('login_form');
        this.inputUsuario  = document.getElementById('login_username');
        this.inputPassword = document.getElementById('login_password');
        this.btnSubmit     = document.getElementById('btn_login_submit');
        this.signupLink    = document.getElementById('login_signup_link');

        if (!this.form || !this.btnSubmit) {
            console.error('No existe #login_form o #btn_login_submit');
            return;
        }

        // El botón es de tipo button. Al pulsarlo llamamos directamente al mismo método que usa el formulario.
        this.btnSubmit.addEventListener('click', () => this.onSubmit());

        // Si el navegador envía el formulario, evitamos que recargue la página y borre lo que se ha escrito.
        this.form.addEventListener('submit', (e) => {
            e.preventDefault();
            this.onSubmit();
        });
    }

    async onSubmit(){
        // Un nuevo intento empieza sin el aviso anterior y con el botón bloqueado para evitar otro clic.
        this.limpiarError();

        this.deshabilitarBoton(true);

        const datos = this.leerDatos();


        try {
            // Esperamos la respuesta antes de cambiar de pantalla. Si algo falla, el jugador puede corregir sus datos aquí.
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

    deshabilitarBoton(estado){
        // El texto del botón indica si todavía estamos esperando una respuesta.
        this.btnSubmit.disabled = estado;
        this.btnSubmit.textContent = estado ? 'Entrando…' : 'Iniciar sesión';
    }

    irA(url){
        window.location.href = url;
    }
}

export default VistaLogin;