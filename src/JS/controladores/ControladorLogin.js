// El Controlador:
// - recibe los datos de la Vista
// - valida reglas de negocio básicas
// - llama al Modelo
// - decide a qué URL se navega
// NO toca el DOM.
class ControladorLogin {
    // Recibe el modelo y una URL por defecto (si el backend no devuelve una)
    constructor(modelo, urlDestino = './index.html'){
        this.modelo = modelo;
        this.urlDestino = urlDestino;
    }

    // Devuelve la URL a la que hay que navegar (o lanza error si falla)
    async iniciarSesion(datos){
        // Validación mínima de negocio: campos obligatorios.
        // El backend validará de verdad (credenciales, usuario existente, etc.),
        // pero esto evita llamadas inútiles.
        if (!datos.usuario || !datos.password) {
            throw new Error('Usuario y contraseña son obligatorios');
        }

        // Llamamos al modelo (que hace el fetch al backend)
        const res = await this.modelo.login(datos.usuario, datos.password);

        // El backend puede decidir la URL de destino (ej. según rol).
        // Si no la envía, usamos la de por defecto.
        return res?.redirectUrl || this.urlDestino;
    }
}

export default ControladorLogin;