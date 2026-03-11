<?php

require_once "model/Equipment.php";

class EquipmentController{

    public function index(){

        $equipment=new Equipment();
        $equipments=$equipment->getAll();

        require_once "views/equipment/index.php";

    }

    public function create(){

        require_once "views/equipment/create.php";

    }

    public function save(){

        if(isset($_POST)){

            $type=$_POST['type'];
            $brand=$_POST['brand'];
            $model=$_POST['model'];
            $serial=$_POST['serial'];
            $assigned=$_POST['assigned'];

            // Validación obligatoria
            if($type && $serial){

                $equipment=new Equipment();
                $equipment->save($type,$brand,$model,$serial,$assigned);

            }

        }

        header("Location:index.php");

    }

    public function edit(){

        if(isset($_GET['id'])){

            $id=$_GET['id'];

            $equipment=new Equipment();
            $equipment=$equipment->getById($id);

            require_once "views/equipment/edit.php";

        }

    }

    public function update(){

        if(isset($_POST)){

            $id=$_POST['id'];
            $type=$_POST['type'];
            $brand=$_POST['brand'];
            $model=$_POST['model'];
            $serial=$_POST['serial'];
            $assigned=$_POST['assigned'];

            $equipment=new Equipment();
            $equipment->update($id,$type,$brand,$model,$serial,$assigned);

        }

        header("Location:index.php");

    }

    public function delete(){

        if(isset($_GET['id'])){

            $id=$_GET['id'];

            $equipment=new Equipment();
            $equipment->delete($id);

        }

        header("Location:index.php");

    }

}