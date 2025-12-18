<?php
class Transaction {
    private $conn;
    private $table = "transactions";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create($user_id, $room_id, $tgl_mulai, $durasi, $total, $bukti) {
        $query = "INSERT INTO " . $this->table . " 
                  (user_id, room_id, tanggal_mulai, durasi_bulan, total_bayar, bukti_bayar, status) 
                  VALUES (:uid, :rid, :tgl, :durasi, :total, :bukti, 'menunggu_verifikasi')";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':uid', $user_id);
        $stmt->bindParam(':rid', $room_id);
        $stmt->bindParam(':tgl', $tgl_mulai);
        $stmt->bindParam(':durasi', $durasi);
        $stmt->bindParam(':total', $total);
        $stmt->bindParam(':bukti', $bukti);

        return $stmt->execute();
    }

    public function getAllTransactions() {
        $query = "SELECT t.*, u.nama_lengkap, r.nomor_kamar 
                  FROM " . $this->table . " t
                  JOIN users u ON t.user_id = u.id
                  JOIN rooms r ON t.room_id = r.id
                  ORDER BY t.tgl_transaksi DESC";
                  
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getTransactionById($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updateStatus($id, $status) {
        $query = "UPDATE " . $this->table . " SET status = :status WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    public function getHistoryByUser($user_id) {
        $query = "SELECT t.*, r.nomor_kamar, r.tipe, r.gambar, r.harga_bulanan 
                  FROM " . $this->table . " t
                  JOIN rooms r ON t.room_id = r.id
                  WHERE t.user_id = :uid
                  ORDER BY t.id DESC";
                  
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':uid', $user_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>