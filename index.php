<?php
 
use Controller\BancoController;
use View\VistaBanco;
 
spl_autoload_register(function (string $class) {
    $relative = str_replace("\\", "/", $class) . ".php";
    $candidates = [
        __DIR__ . "/src/" . $relative,
        __DIR__ . "/" . $relative,
    ];
 
    $parts = explode("/", $relative, 2);
    if (count($parts) === 2) {
        $folder = strtolower($parts[0]);
        $candidates[] = __DIR__ . "/src/" . $folder . "/" . $parts[1];
        $candidates[] = __DIR__ . "/" . $folder . "/" . $parts[1];
    }
 
    foreach ($candidates as $path) {
        if (file_exists($path)) {
            require_once $path;
            return;
        }
    }
 
    die("No se encontró el archivo en la ruta: " . __DIR__ . "/src/" . $relative);
});
 
$vista = new VistaBanco();
$controller = new BancoController($vista);
$controller->mostrarTitulo("Gestión de Clientes del Banco");
$controller->mostrarBanco();
 