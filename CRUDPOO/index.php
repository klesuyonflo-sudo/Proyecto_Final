<?php
$controller = isset($_GET['c']) ? $_GET['c'] : 'auth';
$action = isset($_GET['a']) ? $_GET['a'] : 'mostrarLogin';
$controllerName = ucfirst($controller) . 'Controller';
$file = __DIR__ . '/controlador/' . strtolower($controller) . '_controller.php';

if (file_exists($file)) {
    require_once $file;
    $ctrl = new $controllerName();
    if (method_exists($ctrl, $action)) {
        $ctrl->$action();
    } else {
        echo "Error: La acción no existe.";
    }
} else {
    echo "Error: El controlador no existe.";
}
?>