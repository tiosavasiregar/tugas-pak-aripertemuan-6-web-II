<?php
//1

class Database{

    private $host = "localhost:8110";
    private $user = "root";
    private $pw = "";
    private $db = "db_toko";

    private $conn;

    public function __construct(){
        
        $this->connect();//ke Fungction connect
        
    }

    private function connect(){

        $this->conn = mysqli_connect($this->host,$this->user,$this->pw,$this->db);//konek ke database
        if($this->conn->connect_error){//kila eror

            die("Koneksi Gagal : ".$this->conn->connect_error);
        }
    }

    public function getConnection(){//Lewat jalur barang.php dst

        return $this->conn; //mengambil conn yang sudah terkoneksi
    }
}

?>