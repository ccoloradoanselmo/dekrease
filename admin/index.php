<?php

session_start();

// Si ya está logueado como admin (id=0) → mostrar dashboard
if (isset($_SESSION['admin_id']) && $_SESSION['admin_id'] === 0) {
    // Ruteo normal a controladores/vistas
    if (!isset($_GET['m'], $_GET['c']) || $_GET['m'] === '' || $_GET['c'] === '') {
        include __DIR__.'/Vistas/inicio.html';
    } else {
        $metodo = $_GET['m'];
        $controlador = $_GET['c'];

        require_once __DIR__.'/Controladores/'.$controlador.'.php';

        $c = new $controlador();

        $resultado = $c->$metodo();

        include __DIR__.'/Vistas/'.$c->vista;
    }
    return;
}

// NO logueado → manejar login/logout o mostrar formulario
$accion = $_GET['m'] ?? '';
$controlador = $_GET['c'] ?? '';

if ($controlador === 'CUsuario' && $accion === 'login') {
    // Procesar login
    require_once __DIR__.'/Controladores/CUsuario.php';
    $c = new CUsuario();
    $c->login();
    return;
}

if ($controlador === 'CUsuario' && $accion === 'logout') {
    // Procesar logout
    require_once __DIR__.'/Controladores/CUsuario.php';
    $c = new CUsuario();
    $c->logout();
    return;
}

// Mostrar formulario de login
include __DIR__.'/Vistas/login.php';


?>