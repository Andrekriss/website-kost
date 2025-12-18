<?php
require_once 'models/Room.php';
require_once 'models/Transaction.php'; 
require_once 'config/database.php';

class AdminController {
    
    public function __construct() {
        if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
            header("Location: index.php?controller=auth&action=login");
            exit;
        }
    }

    public function dashboard() {
        $database = new Database();
        $db = $database->getConnection();
        
        $roomModel = new Room($db);
        $transModel = new Transaction($db);
        
        $rooms = $roomModel->getAllRooms();
        $transactions = $transModel->getAllTransactions(); 

        require_once 'views/admin/dashboard.php';
    }

    public function createRoom() {
        require_once 'views/admin/add_room.php';
    }

    public function storeRoom() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $database = new Database();
            $db = $database->getConnection();
            $roomModel = new Room($db);

            $gambar = 'default_room.jpg';
            if(isset($_FILES['gambar']['name']) && $_FILES['gambar']['name'] != "") {
                $target_dir = "public/assets/";
                $file_name = time() . "_" . basename($_FILES["gambar"]["name"]);
                $target_file = $target_dir . $file_name;
                
                if (move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file)) {
                    $gambar = $file_name;
                }
            }

            if ($roomModel->tambahKamar($_POST['nomor_kamar'], $_POST['tipe'], $_POST['harga'], $_POST['deskripsi'], $gambar)) {
                header("Location: index.php?controller=admin&action=dashboard&msg=sukses");
            } else {
                header("Location: index.php?controller=admin&action=createRoom&msg=gagal");
            }
        }
    }

    public function editRoom() {
        if (isset($_GET['id'])) {
            $id = $_GET['id'];
            $database = new Database();
            $db = $database->getConnection();
            $roomModel = new Room($db);
            
            $room = $roomModel->getRoomById($id);

            if ($room) {
                require_once 'views/admin/edit_room.php';
            } else {
                header("Location: index.php?controller=admin&action=dashboard");
            }
        }
    }

    public function updateRoom() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $database = new Database();
            $db = $database->getConnection();
            $roomModel = new Room($db);

            $id = $_POST['id'];
            $gambar_lama = $_POST['gambar_lama'];
            $gambar_baru = $gambar_lama; 

            if(isset($_FILES['gambar']['name']) && $_FILES['gambar']['name'] != "") {
                $target_dir = "public/assets/";
                $file_name = time() . "_" . basename($_FILES["gambar"]["name"]);
                $target_file = $target_dir . $file_name;
                
                if (move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file)) {
                    $gambar_baru = $file_name;
                    if($gambar_lama != 'default_room.jpg' && file_exists($target_dir . $gambar_lama)){
                        unlink($target_dir . $gambar_lama);
                    }
                }
            }

            if ($roomModel->updateKamar($id, $_POST['nomor_kamar'], $_POST['tipe'], $_POST['harga'], $_POST['status'], $_POST['deskripsi'], $gambar_baru)) {
                header("Location: index.php?controller=admin&action=dashboard&msg=updated");
            } else {
                header("Location: index.php?controller=admin&action=editRoom&id=$id&msg=gagal");
            }
        }
    }

    public function deleteRoom() {
        if(isset($_GET['id'])) {
            $id = $_GET['id'];
            $database = new Database();
            $db = $database->getConnection();
            $roomModel = new Room($db);

            $room = $roomModel->getRoomById($id);

            if($room) {
                $gambar = $room['gambar'];
                $path = "public/assets/" . $gambar;
                if($gambar != 'default_room.jpg' && file_exists($path)) {
                    unlink($path);
                }

                if($roomModel->deleteKamar($id)) {
                    header("Location: index.php?controller=admin&action=dashboard&msg=deleted");
                } else {
                    header("Location: index.php?controller=admin&action=dashboard&msg=error");
                }
            }
        } else {
            header("Location: index.php?controller=admin&action=dashboard");
        }
    }

    public function verifyPayment() {
        if(isset($_GET['id'])) {
            $trans_id = $_GET['id'];
            
            $database = new Database();
            $db = $database->getConnection();
            
            $transModel = new Transaction($db);
            
            $transData = $transModel->getTransactionById($trans_id);
            
            if($transData) {
                $transModel->updateStatus($trans_id, 'lunas');
                
                $queryRoom = "UPDATE rooms SET status = 'terisi' WHERE id = :rid";
                $stmt = $db->prepare($queryRoom);
                $stmt->bindParam(':rid', $transData['room_id']);
                $stmt->execute();
                
                header("Location: index.php?controller=admin&action=dashboard&msg=verified");
                exit;
            } else {
                header("Location: index.php?controller=admin&action=dashboard&msg=error");
                exit;
            }
        }
    }
    
    public function rejectPayment() {
        if(isset($_GET['id'])) {
            $trans_id = $_GET['id'];
            
            $database = new Database();
            $db = $database->getConnection();
            $transModel = new Transaction($db);
            
            $transModel->updateStatus($trans_id, 'ditolak');
            
            header("Location: index.php?controller=admin&action=dashboard&msg=rejected");
            exit;
        }
    }
}
?>