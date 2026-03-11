<?php

require_once "controller/EquipmentController.php";

$controller=new EquipmentController();

if(isset($_GET['action'])){

    $action=$_GET['action'];

}else{

    $action="index";

}

switch($action){

    case "create":
        $controller->create();
    break;

    case "save":
        $controller->save();
    break;

    case "edit":
        $controller->edit();
    break;

    case "update":
        $controller->update();
    break;

    case "delete":
        $controller->delete();
    break;

    default:
        $controller->index();
    break;

}