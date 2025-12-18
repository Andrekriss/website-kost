<?php
class User {
    private $conn;
    private $table = "users";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function login($email, $password) {
        $query = "SELECT * FROM " . $this->table . " WHERE email = :email LIMIT 1";
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            return $user; 
        }
        return false; 
    }

    public function register($nama, $email, $password, $hp, $nik = null) {
        $query = "INSERT INTO " . $this->table . " 
                  (nama_lengkap, email, password, no_hp, nik, role) 
                  VALUES (:nama, :email, :pass, :hp, :nik, 'penyewa')";
        
        $stmt = $this->conn->prepare($query);

        $password_hash = password_hash($password, PASSWORD_BCRYPT);

        $nama = htmlspecialchars(strip_tags($nama));
        $email = htmlspecialchars(strip_tags($email));
        $hp = htmlspecialchars(strip_tags($hp));
        if($nik) {
            $nik = htmlspecialchars(strip_tags($nik));
        }

        $stmt->bindParam(':nama', $nama);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':pass', $password_hash);
        $stmt->bindParam(':hp', $hp);
        $stmt->bindParam(':nik', $nik);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }
    
    public function checkEmail($email) {
        $query = "SELECT id FROM " . $this->table . " WHERE email = :email";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        
        if($stmt->rowCount() > 0) {
            return true; 
        }
        return false; 
    }
}
?>