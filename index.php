<?php
require_once 'controller/StudentController.php';

$controller = new StudentController();
$action = $_GET['action'] ?? 'index';

switch ($action) {
    case 'add':
        $controller->create();
        break;
    case 'edit':
        $controller->edit();
        break;
    case 'delete':
        $controller->delete();
        break;
    default:
        $controller->index();
        break;
}
