<?php

require_once "../config/database.php";
require_once "../src/Controller/UserController.php";
require_once "../src/Model/User.php";

$rota = isset($_GET["action"]) ? $_GET["action"] : "";


$controller = new UserController();

switch ($rota) {
    case 'list':
        $controller->selectAll();
        break;
    case 'save':
        $controller->save();
        break;
    case 'delete':
        $controller->delete();
        break;
    
    default:
        require_once "../src/View/spa.php";
        break;
}