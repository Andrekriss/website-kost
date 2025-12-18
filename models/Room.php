<?php
class Room {
    private $conn;
    private $table = "rooms";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAllRooms() {
        $query = "SELECT * FROM " . $this->table . " ORDER BY nomor_kamar ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getRoomById($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function tambahKamar($nomor, $tipe, $harga, $deskripsi, $gambar) {
        $query = "INSERT INTO " . $this->table . " 
                  (nomor_kamar, tipe, harga_bulanan, deskripsi, gambar, status) 
                  VALUES (:nomor, :tipe, :harga, :deskripsi, :gambar, 'tersedia')";
        
        $stmt = $this->conn->prepare($query);

        $nomor = htmlspecialchars(strip_tags($nomor));
        $tipe = htmlspecialchars(strip_tags($tipe));
        $harga = htmlspecialchars(strip_tags($harga));
        $deskripsi = htmlspecialchars(strip_tags($deskripsi));
        $gambar = htmlspecialchars(strip_tags($gambar));

        $stmt->bindParam(':nomor', $nomor);
        $stmt->bindParam(':tipe', $tipe);
        $stmt->bindParam(':harga', $harga);
        $stmt->bindParam(':deskripsi', $deskripsi);
        $stmt->bindParam(':gambar', $gambar);

        return $stmt->execute();
    }

    public function updateKamar($id, $nomor, $tipe, $harga, $status, $deskripsi, $gambar) {
        $query = "UPDATE " . $this->table . " 
                  SET nomor_kamar = :nomor, 
                      tipe = :tipe, 
                      harga_bulanan = :harga, 
                      status = :status,
                      deskripsi = :deskripsi, 
                      gambar = :gambar 
                  WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);

        $nomor = htmlspecialchars(strip_tags($nomor));
        $tipe = htmlspecialchars(strip_tags($tipe));
        $harga = htmlspecialchars(strip_tags($harga));
        $status = htmlspecialchars(strip_tags($status));
        $deskripsi = htmlspecialchars(strip_tags($deskripsi));
        $gambar = htmlspecialchars(strip_tags($gambar));

        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':nomor', $nomor);
        $stmt->bindParam(':tipe', $tipe);
        $stmt->bindParam(':harga', $harga);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':deskripsi', $deskripsi);
        $stmt->bindParam(':gambar', $gambar);

        return $stmt->execute();
    }

    public function deleteKamar($id) {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}
?>