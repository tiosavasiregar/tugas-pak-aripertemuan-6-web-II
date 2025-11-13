<?php
//2
require_once 'config/database.php';

class Barang{

    private $conn;

    public function __construct(){
        
        $database = new Database();//new objek untuk class database
        $this->conn = $database->getConnection();
    }

    public function tampilkanSemuaProduk(){
        $sql = "SELECT * FROM barang";
        $result = mysqli_query($this->conn,$sql);
        return $result->fetch_all(MYSQLI_ASSOC);//mengubah menjadi array asosiasi
    }
}

?>