<?php

    session_start();
    header('Content-Type: application/json; charset=utf-8');

    // Leemos el apartado del juego y la tarea que pide la pantalla
    $metodo=$_GET['m'] ?? '';
    $controlador=$_GET['c'] ?? '';

    // Solo atendemos los apartados de esta lista
    if (!in_array($controlador, ['CUsuario', 'CPartida', 'CProblemas', 'CDecision'], true)) {
        http_response_code(404);
        echo json_encode(['error' => 'Controlador desconocido']);
        exit;
    }
    // Para consultar o cambiar una partida necesitamos saber quien juega
    if ($controlador === 'CPartida' && empty($_SESSION['id'])) {
        http_response_code(401);
        echo json_encode(['error' => 'Sesión no iniciada']);
        exit;
    }

    require_once __DIR__.'/Controladores/'.$controlador.'.php';

    $c= new $controlador();

    if (!is_string($metodo) || !is_callable([$c, $metodo])) {
        http_response_code(404);
        echo json_encode(['error' => 'Método desconocido']);
        exit;
    }
    // Ejecutamos la tarea y devolvemos el resultado a la pantalla
    $resultado=$c->$metodo();

    echo json_encode($resultado);

?>
