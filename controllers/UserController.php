<?php
require_once 'models/Room.php';
require_once 'models/Transaction.php'; 
require_once 'config/database.php';

class UserController {
    
    public function __construct() {
        if (!isset($_SESSION['role']) || $_SESSION['role'] != 'penyewa') {
            header("Location: index.php?controller=auth&action=login");
            exit;
        }
    }

    public function dashboard() {
        $database = new Database();
        $db = $database->getConnection();
        $roomModel = new Room($db);
        $rooms = $roomModel->getAllRooms();
        require_once 'views/user/dashboard.php';
    }

    public function myRentals() {
        $database = new Database();
        $db = $database->getConnection();
        
        $transModel = new Transaction($db);
        
        $userId = $_SESSION['user_id'];
        
        $rentals = $transModel->getHistoryByUser($userId);
        
        require_once 'views/user/my_rentals.php'; 
    }

    public function ajukanSewa() {
        if(isset($_GET['id_kamar'])) {
            $id_kamar = $_GET['id_kamar'];
            $database = new Database();
            $db = $database->getConnection();
            $roomModel = new Room($db);
            $room = $roomModel->getRoomById($id_kamar);
            if($room && $room['status'] == 'tersedia') {
                require_once 'views/user/form_sewa.php';
            } else {
                echo "<script>alert('Kamar tidak tersedia!'); window.location='index.php?controller=user&action=dashboard';</script>";
            }
        }
    }

    public function processSewa() {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $database = new Database();
            $db = $database->getConnection();
            $transModel = new Transaction($db);
            
            $user_id = $_SESSION['user_id'];
            $room_id = $_POST['room_id'];
            $tgl_mulai = $_POST['tgl_mulai'];
            $durasi = $_POST['durasi'];
            $total_bayar = $_POST['harga_bulanan'] * $durasi; 
            
            $bukti = 'no_image.jpg';
            if(isset($_FILES['bukti_bayar']['name']) && $_FILES['bukti_bayar']['name'] != "") {
                $target_dir = "public/assets/";
                $file_name = time() . "_bukti_" . basename($_FILES["bukti_bayar"]["name"]);
                $target_file = $target_dir . $file_name;
                if (move_uploaded_file($_FILES["bukti_bayar"]["tmp_name"], $target_file)) {
                    $bukti = $file_name;
                }
            }

            if($transModel->create($user_id, $room_id, $tgl_mulai, $durasi, $total_bayar, $bukti)) {
                header("Location: index.php?controller=user&action=myRentals&msg=success_sewa");
            } else {
                header("Location: index.php?controller=user&action=ajukanSewa&id_kamar=$room_id&msg=gagal");
            }
        }
    }
}
?>