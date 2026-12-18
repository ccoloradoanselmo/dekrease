// El Modelo:
// - habla con el backend (fetch)
// - traduce respuestas HTTP a errores comprensibles
// - devuelve datos puros
// NO toca el DOM ni decide navegación.
class ModeloLogin {
    // Hace POST /api/login con usuario y contraseña
    async login(usuario, password){
        const res = await fetch('../php/index.php?c=CUsuario&m=ComprobarUsuario', {
            method: 'POST',
            // FormData → Content-Type: multipart/form-data (lo pone el navegador solo)
            body: new URLSearchParams({ usuario, password }),
            // URLSearchParams → Content-Type: application/x-www-form-urlencoded
            credentials: 'include',
        });
        // fetch NO lanza error en 4xx/5xx → hay que comprobarlo a mano
        console.log("Respuesta:", await res.text());
        if (!res.ok) {
            // Intentamos leer un mensaje del backend, pero si no es JSON no rompemos
            const error = await res.json().catch(() => ({}));

            // 401 = credenciales incorrectas → mensaje genérico
            // (no decimos si falló el usuario o la contraseña: evita enumeración)
            if (res.status === 401) {
                throw new Error('Usuario o contraseña incorrectos');
            }

            // Otros errores (400, 403, 500…): usamos el mensaje del backend o uno genérico
            throw new Error(error.mensaje || 'Error al iniciar sesión');
        }
    }
}

export default ModeloLogin;