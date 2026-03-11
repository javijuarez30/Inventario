<?php

require_once "config/database.php";

class Equipment{

    private $db;

    public function __construct(){

        $database=new Database();
        $this->db=$database->connect();

    }

    public function getAll(){

        // EXTRA ordenar por id DESC
        $sql="SELECT * FROM equipment ORDER BY id DESC";

        return $this->db->query($sql);

    }

    public function save($type,$brand,$model,$serial,$assigned){

        $sql="INSERT INTO equipment(type,brand,model,serial_number,assigned_to)
              VALUES('$type','$brand','$model','$serial','$assigned')";

        return $this->db->query($sql);

    }

    public function getById($id){

        $sql="SELECT * FROM equipment WHERE id=$id";

        return $this->db->query($sql)->fetch_object();

    }

    public function update($id,$type,$brand,$model,$serial,$assigned){

        $sql="UPDATE equipment 
              SET type='$type',
              brand='$brand',
              model='$model',
              serial_number='$serial',
              assigned_to='$assigned'
              WHERE id=$id";

        return $this->db->query($sql);

    }

    public function delete($id){

        $sql="DELETE FROM equipment WHERE id=$id";

        return $this->db->query($sql);

    }

}