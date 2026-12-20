import { limpiarJornada } from '../modelos/ModeloPartida.js';

export default class VistaInicio {
    init(modeloLogin, ajustes) {
        // Al cerrar la ayuda volvemos al menú sin recargar la página.
        const ayuda = document.getElementById('explicacion-dialogo');
        document.getElementById('btn_how_to_play_close').onclick = () => {
            ayuda.close();
        };

        // Si hacemos doble clic, esperamos la primera respuesta antes de aceptar otra acción.
        let consultando = false;
        for (const boton of document.querySelectorAll('.btn_home')) {
            boton.addEventListener('click', async () => {
                if (consultando) return;
                consultando = true;
                try {
                    // La sesión puede caducar mientras el menú sigue abierto. Por eso la comprobamos en cada clic.
                    const id = await modeloLogin.cogerId();
                    // Al salir cerramos la sesión si sigue activa. Si ya caducó, también limpiamos la pestaña antes de ir al login.
                    if (id === null || boton.id === 'btn_home_logout') {
                        if (id !== null) await modeloLogin.cerrarSesion();
                        limpiarJornada();
                        window.location.href = './login.html';
                        return;
                    }

                    // Cada uno de estos botones abre una parte distinta del juego
                    if (boton.id === 'btn_home_start') window.location.href = './jornada.html';
                    if (boton.id === 'btn_home_context') ayuda.showModal();
                    if (boton.id === 'btn_home_settings') {
                        // Si se cambió de cuenta en otra pestaña, reconstruimos el panel con los ajustes del nuevo jugador.
                        if (this.usuarioAjustes && this.usuarioAjustes !== id) {
                            window.location.reload();
                            return;
                        }
                        this.usuarioAjustes = id;
                        ajustes.abrir(id);
                    }
                } catch (error) {
                    console.error(error);
                    window.alert('No se pudo contactar con el servidor. Vuelve a intentarlo.');
                } finally {
                    // Incluso si falla la conexión, dejamos el menú listo para volver a intentarlo.
                    consultando = false;
                }
            });
        }
    }
}
