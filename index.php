<?php

require_once 'config/database.php';
require_once 'app/Controllers/barangController.php';
require_once 'app/Controllers/pelangganController.php';

$action = isset($_GET['action']) ? $_GET['action'] : 'index';//Lanjutan dari tombol nav yang ada di index dLm //menghasilkan True

$controller = null;

switch (true) {
    case str_contains($action, 'produk'):
        # code...
        $controller = new BarangController();
        if($action === 'produk'){//melihat dari tombol nav
            $controller->daftarBarang();
        }
        break;
    case str_contains($action, 'pelanggan'):
        # code...
        $controller = new PelangganController();
        if($action === 'pelanggan'){
            $controller->daftarPelanggan();
        }
        break;
    
    default:
        # code...
        require_once 'app/Views/index.php';
        break;
}
?>