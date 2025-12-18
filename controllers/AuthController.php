<?php
require_once 'models/User.php';
require_once 'config/database.php';

class AuthController {

    public function login() {
        if (isset($_SESSION['user_id'])) {
            if ($_SESSION['role'] == 'admin') {
                header("Location: index.php?controller=admin&action=dashboard");
            } else {
                header("Location: index.php?controller=user&action=dashboard");
            }
            exit;
        }
        require_once 'views/auth/login.php';
    }

    public function register() {
        require_once 'views/auth/register.php';
    }

    public function authenticate() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $database = new Database();
            $db = $database->getConnection();
            $user = new User($db);

            $email = $_POST['email'];
            $password = $_POST['password'];

            $data = $user->login($email, $password);

            if ($data) {
                if(isset($_SESSION['login_attempts'])) {
                    unset($_SESSION['login_attempts']);
                }

                $_SESSION['user_id'] = $data['id'];
                $_SESSION['role'] = $data['role'];
                $_SESSION['nama'] = $data['nama_lengkap'];

                if ($data['role'] == 'admin') {
                    header("Location: index.php?controller=admin&action=dashboard");
                } else {
                    header("Location: index.php?controller=user&action=dashboard");
                }
            } else {
                if(!isset($_SESSION['login_attempts'])) {
                    $_SESSION['login_attempts'] = 0;
                }
                $_SESSION['login_attempts'] += 1;
                
                $attempts = $_SESSION['login_attempts'];

                header("Location: index.php?controller=auth&action=login&error=1&attempts=$attempts");
            }
        }
    }
    
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
             $database = new Database();
             $db = $database->getConnection();
             $user = new User($db);
             
             $nama = $_POST['nama'];
             $email = $_POST['email'];
             $password = $_POST['password'];
             $hp = $_POST['hp'];
             $nik = isset($_POST['nik']) ? $_POST['nik'] : null;

             if($user->register($nama, $email, $password, $hp, $nik)){
                 header("Location: index.php?controller=auth&action=login&success=1");
             } else {
                 header("Location: index.php?controller=auth&action=register&error=gagal_daftar");
             }
        }
    }

    public function logout() {
        session_destroy();
        header("Location: index.php?controller=auth&action=login");
    }
}
?>