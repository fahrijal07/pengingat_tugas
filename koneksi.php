<?php
class Database {
    private $host = 'localhost';
    private $user = 'root';
    private $pass = '';
    private $dbname = 'db_praktikum';
    private $conn;

    public function __construct() {
        $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->dbname);
        
        if ($this->conn->connect_error) {
            die("Koneksi gagal: " . $this->conn->connect_error);
        }
        
        $this->conn->set_charset("utf8mb4");
    }

    public function getConnection() {
        return $this->conn;
    }

    // Fungsi untuk mendapatkan semua kategori
    public function getKategories() {
        $sql = "SELECT * FROM kategori ORDER BY nama";
        $result = $this->conn->query($sql);
        $kategories = [];

        while($row = $result->fetch_assoc()) {
            $kategories[] = $row;
        }

        return $kategories;
    }

    // Fungsi untuk mendapatkan semua tugas dengan join kategori
    public function getTugas($filter = '') {
        $sql = "SELECT t.*, k.nama as kategori_nama, k.warna as kategori_warna, k.ikon as kategori_ikon 
                FROM tugas t 
                LEFT JOIN kategori k ON t.kategori_id = k.id";

        if (!empty($filter)) {
            if ($filter == 'selesai') {
                $sql .= " WHERE t.status = 'Selesai'";
            } elseif ($filter == 'pending') {
                $sql .= " WHERE t.status = 'Pending'";
            } elseif (is_numeric($filter)) {
                $sql .= " WHERE t.kategori_id = $filter";
            }
        }

        $sql .= " ORDER BY t.deadline ASC, t.created_at DESC";
        
        $result = $this->conn->query($sql);
        $tugas = [];

        while($row = $result->fetch_assoc()) {
            $tugas[] = $row;
        }

        return $tugas;
    }

    // Fungsi untuk mendapatkan statistik
    public function getStats() {
        $stats = [];
        
        // Total tugas
        $sql = "SELECT COUNT(*) as total FROM tugas";
        $result = $this->conn->query($sql);
        $stats['total'] = $result->fetch_assoc()['total'];

        // Tugas selesai
        $sql = "SELECT COUNT(*) as selesai FROM tugas WHERE status = 'Selesai'";
        $result = $this->conn->query($sql);
        $stats['selesai'] = $result->fetch_assoc()['selesai'];

        // Tugas pending
        $sql = "SELECT COUNT(*) as pending FROM tugas WHERE status = 'Pending'";
        $result = $this->conn->query($sql);
        $stats['pending'] = $result->fetch_assoc()['pending'];

        // Tugas terlambat
        $sql = "SELECT COUNT(*) as terlambat FROM tugas WHERE deadline < CURDATE() AND status = 'Pending'";
        $result = $this->conn->query($sql);
        $stats['terlambat'] = $result->fetch_assoc()['terlambat'];

        // Statistik per kategori
        $sql = "SELECT k.nama, k.warna, COUNT(t.id) as jumlah 
                FROM kategori k 
                LEFT JOIN tugas t ON k.id = t.kategori_id 
                GROUP BY k.id 
                ORDER BY jumlah DESC";
        $result = $this->conn->query($sql);
        $stats['per_kategori'] = [];

        while($row = $result->fetch_assoc()) {
            $stats['per_kategori'][] = $row;
        }

        return $stats;
    }

    public function __destruct() {
        if ($this->conn) {
            $this->conn->close();
        }
    }
}

// Inisialisasi database
$db = new Database();
$conn = $db->getConnection();
?>
