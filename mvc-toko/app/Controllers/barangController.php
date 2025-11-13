<?php
//3
require_once 'app/Models/barang.php';

class BarangController{

    public function daftarBarang(){
        $barang = new Barang(); //new objek untuk class Barang
        $data = $barang->tampilkanSemuaProduk();
        require 'app/Views/barang_view.php';//mengimport ke barang_view.php untuk di gunakan
    }
}

?>