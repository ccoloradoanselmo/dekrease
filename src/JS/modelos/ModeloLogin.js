// El Modelo:
// - habla con el backend (fetch)
// - traduce respuestas HTTP a errores comprensibles
// - devuelve datos puros
// NO toca el DOM ni decide navegación.
class ModeloLogin {
    // Hace POST /api/login con usuario y contraseña
    async login(usuario, password){
        const res = await fetch('/api/login', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            // Enviamos las credenciales como JSON
            body: JSON.stringify({ usuario, password }),
            // IMPORTANTE si el backend usa cookies de sesión (PHP, Express-session…):
            // sin esto, el navegador no envía ni guarda la cookie de sesión.
            credentials: 'include',
        });

        // fetch NO lanza error en 4xx/5xx → hay que comprobarlo a mano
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

        // Todo OK → devolvemos el JSON del backend
        // Ej: { ok: true, redirectUrl: '/panel.html' }
        return res.json();
    }
}

export default ModeloLogin;