<?php
require_once 'koneksi.php';

// Set header untuk JSON response
header('Content-Type: application/json');

// Ambil action dari request
$action = $_GET['action'] ?? $_POST['action'] ?? '';

// Fungsi untuk validasi input
function validate_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

// Fungsi untuk response JSON
function json_response($success, $message = '', $data = []) {
    echo json_encode([
        'success' => $success,
        'message' => $message,
        'data' => $data
    ]);
    exit;
}

// Handle different actions
switch ($action) {
    case 'create':
        handleCreate();
        break;
        
    case 'toggle-status':
        handleToggleStatus();
        break;
        
    case 'delete':
        handleDelete();
        break;
        
    case 'update':
        handleUpdate();
        break;
        
    default:
        json_response(false, 'Aksi tidak valid');
}

// CREATE - Tambah tugas baru
function handleCreate() {
    global $db;
    
    // Validasi input
    if (empty($_POST['judul'])) {
        header('Location: index.php?error=Judul tugas tidak boleh kosong');
        exit;
    }
    
    // Sanitize input
    $judul = validate_input($_POST['judul']);
    $deskripsi = validate_input($_POST['deskripsi'] ?? '');
    $kategori_id = !empty($_POST['kategori_id']) ? (int)$_POST['kategori_id'] : null;
    $deadline = !empty($_POST['deadline']) ? $_POST['deadline'] : null;
    $status = 'Pending';
    
    // Validasi kategori jika dipilih
    if ($kategori_id) {
        $kategories = $db->getKategories();
        $valid_kategori = false;
        foreach ($kategories as $kategori) {
            if ($kategori['id'] == $kategori_id) {
                $valid_kategori = true;
                break;
            }
        }
        
        if (!$valid_kategori) {
            header('Location: index.php?error=Kategori tidak valid');
            exit;
        }
    }
    
    // Validasi deadline
    if ($deadline && strtotime($deadline) < strtotime('today')) {
        header('Location: index.php?error=Deadline tidak boleh di masa lalu');
        exit;
    }
    
    // Prepare SQL
    $sql = "INSERT INTO tugas (judul, deskripsi, kategori_id, deadline, status) 
            VALUES (?, ?, ?, ?, ?)";
    
    $stmt = $db->getConnection()->prepare($sql);
    $stmt->bind_param("ssiss", $judul, $deskripsi, $kategori_id, $deadline, $status);
    
    if ($stmt->execute()) {
        header('Location: index.php?success=Tugas berhasil ditambahkan');
    } else {
        header('Location: index.php?error=Gagal menambahkan tugas: ' . $stmt->error);
    }
    
    $stmt->close();
}

// TOGGLE STATUS - Ubah status tugas
function handleToggleStatus() {
    global $db;
    
    if (empty($_GET['id'])) {
        header('Location: index.php?error=ID tugas tidak valid');
        exit;
    }
    
    $id = (int)$_GET['id'];
    
    // Dapatkan status saat ini
    $sql = "SELECT status FROM tugas WHERE id = ?";
    $stmt = $db->getConnection()->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        header('Location: index.php?error=Tugas tidak ditemukan');
        exit;
    }
    
    $task = $result->fetch_assoc();
    $new_status = $task['status'] === 'Pending' ? 'Selesai' : 'Pending';
    
    // Update status
    $update_sql = "UPDATE tugas SET status = ? WHERE id = ?";
    $update_stmt = $db->getConnection()->prepare($update_sql);
    $update_stmt->bind_param("si", $new_status, $id);
    
    if ($update_stmt->execute()) {
        header('Location: index.php?success=Status tugas berhasil diubah');
    } else {
        header('Location: index.php?error=Gagal mengubah status tugas');
    }
    
    $stmt->close();
    $update_stmt->close();
}

// DELETE - Hapus tugas
function handleDelete() {
    global $db;
    
    if (empty($_GET['id'])) {
        header('Location: index.php?error=ID tugas tidak valid');
        exit;
    }
    
    $id = (int)$_GET['id'];
    
    // Hapus tugas
    $sql = "DELETE FROM tugas WHERE id = ?";
    $stmt = $db->getConnection()->prepare($sql);
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        header('Location: index.php?success=Tugas berhasil dihapus');
    } else {
        header('Location: index.php?error=Gagal menghapus tugas');
    }
    
    $stmt->close();
}

// UPDATE - Update tugas (untuk future enhancement)
function handleUpdate() {
    global $db;
    
    if (empty($_POST['id'])) {
        json_response(false, 'ID tugas tidak valid');
    }
    
    $id = (int)$_POST['id'];
    $judul = validate_input($_POST['judul'] ?? '');
    $deskripsi = validate_input($_POST['deskripsi'] ?? '');
    $kategori_id = !empty($_POST['kategori_id']) ? (int)$_POST['kategori_id'] : null;
    $deadline = !empty($_POST['deadline']) ? $_POST['deadline'] : null;
    
    // Validasi
    if (empty($judul)) {
        json_response(false, 'Judul tugas tidak boleh kosong');
    }
    
    // Update data
    $sql = "UPDATE tugas SET judul = ?, deskripsi = ?, kategori_id = ?, deadline = ? WHERE id = ?";
    $stmt = $db->getConnection()->prepare($sql);
    $stmt->bind_param("ssisi", $judul, $deskripsi, $kategori_id, $deadline, $id);
    
    if ($stmt->execute()) {
        json_response(true, 'Tugas berhasil diperbarui');
    } else {
        json_response(false, 'Gagal memperbarui tugas');
    }
    
    $stmt->close();
}

?>

