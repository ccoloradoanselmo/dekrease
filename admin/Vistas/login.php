<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión | Dekrease</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Pixelify+Sans:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../src/JS/style.css">
</head>
<body id="login_screen">
    <main id="login_layout">
        <div id="login_brand">
            <img id="login_logo" src="./imagenes/logo.png" alt="Dekrease">
        </div>

        <section id="login_panel" aria-labelledby="login_title">
            <header id="login_header" class="config-header">
                <h1 id="login_title">Iniciar sesión</h1>
                <div id="login_divider" class="config-divider" aria-hidden="true"></div>
            </header>

            <form action="index.php?c=CUsuario&m=login" method="POST" id="login_form">
                <label for="login_username">Usuario</label>
                <input name="usuario" id="login_username" type="text" autocomplete="username">

                <label for="login_password">Contraseña</label>
                <input name="password" id="login_password" type="password" autocomplete="current-password">

                    <?php if (isset($_GET['error'])): ?>
                    <p class="login-error" role="alert">
                        <?php
                            switch ($_GET['error']) {
                                case '1':
                                    echo 'Usuario o contraseña incorrectos';
                                    break;
                                case '2':
                                    echo 'Solo administradores (ID 0) pueden acceder';
                                    break;
                                default:
                                    echo 'Error al iniciar sesión';
                            }
                        ?>
                    </p>
                <?php endif; ?>

                <button id="btn_login_submit" class="btn_config" type="submit">Iniciar sesión</button>
            </form>
        </section>
    </main>
</body>
</html>
            

