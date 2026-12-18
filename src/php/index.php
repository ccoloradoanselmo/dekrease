<?php

    session_start();
    header('Content-Type: application/json; charset=utf-8');

    $metodo=$_GET['m'] ?? '';
    $controlador=$_GET['c'] ?? '';

    if (!in_array($controlador, ['CUsuario', 'CPartida', 'CProblemas', 'CDecision'], true)) {
        http_response_code(404);
        echo json_encode(['error' => 'Controlador desconocido']);
        exit;
    }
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
    $resultado=$c->$metodo();

    echo json_encode($resultado);

?>
