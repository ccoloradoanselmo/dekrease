// La Vista SOLO se encarga del DOM:
// - leer los inputs
// - mostrar errores
// - habilitar/deshabilitar el botón
// - navegar cuando el controlador lo indique
// NO llama al backend ni decide el flujo.
class VistaLogin {
    constructor(controlador){
        this.controlador = controlador;
    }

    // Punto de entrada: guarda referencias al DOM y engancha eventos
    async init(){
        // Referencias a los elementos del HTML (por los id reales de tu login)
        this.form          = document.getElementById('login_form');
        this.inputUsuario  = document.getElementById('login_username');
        this.inputPassword = document.getElementById('login_password');
        this.btnSubmit     = document.getElementById('btn_login_submit');
        this.signupLink    = document.getElementById('login_signup_link');

        // Si falta lo esencial, avisamos y no seguimos (evita errores raros después)
        if (!this.form || !this.btnSubmit) {
            console.error('No existe #login_form o #btn_login_submit');
            return;
        }

        // Tu botón es type="button", así que NO dispara "submit".
        // Escuchamos su click para lanzar el login.
        this.btnSubmit.addEventListener('click', () => this.onSubmit());

        // Además, permitimos enviar con Enter dentro de los inputs:
        // el navegador dispara "submit" del form al pulsar Enter,
        // así que lo capturamos y hacemos lo mismo.
        this.form.addEventListener('submit', (e) => {
            e.preventDefault(); // evita que el form recargue la página
            this.onSubmit();
        });
    }

    // Lógica del envío: leer datos → llamar al controlador → navegar o mostrar error
    async onSubmit(){
        // Limpiamos errores previos (si los hubiera)
        this.limpiarError();

        // Bloqueamos el botón para evitar doble submit mientras esperamos al backend
        this.deshabilitarBoton(true);

        // Leemos los valores actuales de los inputs
        const datos = this.leerDatos();
        console.log(datos);

        try {
            // El controlador valida y llama al modelo.
            // Devuelve la URL a la que hay que navegar si todo va bien.
            const redirectUrl = await this.controlador.iniciarSesion(datos);

            // Solo navegamos si el controlador no lanzó error.
            // (await asegura que el guardado/validación terminó antes de salir)
            //this.irA();

        } catch (err) {
            // Si el backend rechazó el login (401) o hubo fallo de red,
            // mostramos el mensaje y NO navegamos.
            this.mostrarError(err.message);

            // Rehabilitamos el botón para que el usuario pueda reintentar
            this.deshabilitarBoton(false);
        }
    }

    // Lee los valores de los inputs.
    // OJO: tus inputs no tienen "name", por eso leemos por id y no con FormData.
    leerDatos(){
        return {
            usuario:  this.inputUsuario.value.trim(), // trim: quita espacios sobrantes
            password: this.inputPassword.value,       // la contraseña NO se trimea
        };
    }

    // Muestra un mensaje de error debajo del formulario.
    // Si el HTML no tiene contenedor de error, lo creamos la primera vez.
    mostrarError(msg){
        if (!this.errorBox) {
            this.errorBox = document.createElement('p');
            this.errorBox.id = 'login_error';
            this.errorBox.className = 'login-error';
            this.form.appendChild(this.errorBox); // lo colgamos del form
        }
        this.errorBox.textContent = msg;
        this.errorBox.hidden = false; // lo hacemos visible
    }

    // Limpia y oculta el mensaje de error anterior
    limpiarError(){
        if (!this.errorBox) return;
        this.errorBox.textContent = '';
        this.errorBox.hidden = true;
    }

    // Habilita/deshabilita el botón y cambia su texto mientras espera
    deshabilitarBoton(estado){
        this.btnSubmit.disabled = estado;
        this.btnSubmit.textContent = estado ? 'Entrando…' : 'Iniciar sesión';
    }

    // Navegación real: la hacemos en la Vista porque es "presentación".
    // El controlador solo decide CUÁNDO, no ejecuta window.location.
    irA(){
        window.location.href = './index.html';
    }
}

// Exportamos la clase para importarla desde el HTML
export default VistaLogin;