<?php
$controllerName = isset($_GET['controller']) ? ucfirst($_GET['controller']) . 'Controller' : 'UsuarioControler';
$methodname = isset($_GET['action']) ? $_GET['action'] : 'index';

$controllerFile = __DIR__ . "/../app/controler/" . $controllerName . "php";

if(file_exists($controllerFile)){
    require_once $controllerFile;
    $controller = new $controllerName();
    if(method_exists($controller, $methodname)){
        $controller->$methodname();
    } else {
        echo "Ação não encontrada";
    } 
    } else{
        echo "Controller não encontrado. ";
}
?>