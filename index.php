<?php
require_once 'koneksi.php';

// Ambil data dari database
$kategories = $db->getKategories();
$filter = $_GET['filter'] ?? '';
$tugas = $db->getTugas($filter);
$stats = $db->getStats();

// Tangani pesan notifikasi
$success = $_GET['success'] ?? '';
$error = $_GET['error'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskMaster - Aplikasi Manajemen Tugas</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <nav class="navbar">
                <div class="logo">
                    <i class="fas fa-tasks"></i>
                    <span>TaskMaster</span>
                </div>
                <div class="nav-links">
                    <a href="#dashboard" class="nav-link active">
                        <i class="fas fa-home"></i> Dashboard
                    </a>
                    <a href="#tugas" class="nav-link">
                        <i class="fas fa-list-check"></i> Tugas
                    </a>
                    <a href="#tambah" class="nav-link">
                        <i class="fas fa-plus-circle"></i> Tambah
                    </a>
                    <div class="user-profile">
                        <i class="fas fa-user-circle"></i>
                    </div>
                </div>
                <button class="menu-toggle">
                    <i class="fas fa-bars"></i>
                </button>
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main class="main-content">
        <div class="container">
            <!-- Dashboard Section -->
            <section id="dashboard" class="section dashboard-section">
                <h1 class="section-title">
                    <i class="fas fa-chart-line"></i> Dashboard
                </h1>
                
                <!-- Stats Cards -->
                <div class="stats-grid">
                    <div class="stat-card total">
                        <div class="stat-icon">
                            <i class="fas fa-tasks"></i>
                        </div>
                        <div class="stat-info">
                            <h3>Total Tugas</h3>
                            <p class="stat-number"><?php echo $stats['total']; ?></p>
                        </div>
                    </div>
                    
                    <div class="stat-card selesai">
                        <div class="stat-icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="stat-info">
                            <h3>Selesai</h3>
                            <p class="stat-number"><?php echo $stats['selesai']; ?></p>
                        </div>
                    </div>
                    
                    <div class="stat-card pending">
                        <div class="stat-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="stat-info">
                            <h3>Pending</h3>
                            <p class="stat-number"><?php echo $stats['pending']; ?></p>
                        </div>
                    </div>
                    
                    <div class="stat-card terlambat">
                        <div class="stat-icon">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                        <div class="stat-info">
                            <h3>Terlambat</h3>
                            <p class="stat-number"><?php echo $stats['terlambat']; ?></p>
                        </div>
                    </div>
                </div>

                <!-- Category Stats -->
                <div class="category-stats">
                    <h2 class="subsection-title">
                        <i class="fas fa-chart-pie"></i> Distribusi per Kategori
                    </h2>
                    <div class="category-grid">
                        <?php foreach($stats['per_kategori'] as $kategori): ?>
                        <div class="category-item">
                            <div class="category-header">
                                <span class="category-color" style="background-color: <?php echo $kategori['warna']; ?>"></span>
                                <span class="category-name"><?php echo $kategori['nama']; ?></span>
                                <span class="category-count"><?php echo $kategori['jumlah']; ?></span>
                            </div>
                            <div class="category-progress">
                                <?php 
                                $percentage = $stats['total'] > 0 ? ($kategori['jumlah'] / $stats['total']) * 100 : 0;
                                ?>
                                <div class="progress-bar">
                                    <div class="progress-fill" style="width: <?php echo $percentage; ?>%; background-color: <?php echo $kategori['warna']; ?>"></div>
                                </div>
                                <span class="percentage"><?php echo round($percentage); ?>%</span>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </section>

            <!-- Filter Section -->
            <section class="section filter-section">
                <div class="filter-group">
                    <h3 class="filter-title">
                        <i class="fas fa-filter"></i> Filter Tugas
                    </h3>
                    <div class="filter-buttons">
                        <a href="?filter=" class="filter-btn <?php echo empty($filter) ? 'active' : ''; ?>">
                            Semua Tugas
                        </a>
                        <a href="?filter=pending" class="filter-btn <?php echo $filter == 'pending' ? 'active' : ''; ?>">
                            <i class="fas fa-clock"></i> Pending
                        </a>
                        <a href="?filter=selesai" class="filter-btn <?php echo $filter == 'selesai' ? 'active' : ''; ?>">
                            <i class="fas fa-check-circle"></i> Selesai
                        </a>
                        <?php foreach($kategories as $kategori): ?>
                        <a href="?filter=<?php echo $kategori['id']; ?>" 
                           class="filter-btn <?php echo $filter == $kategori['id'] ? 'active' : ''; ?>"
                           style="border-left-color: <?php echo $kategori['warna']; ?>">
                            <i class="<?php echo $kategori['ikon']; ?>"></i> <?php echo $kategori['nama']; ?>
                        </a>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" id="searchInput" placeholder="Cari tugas...">
                </div>
            </section>

            <!-- Add Task Section -->
            <section id="tambah" class="section form-section">
                <h2 class="section-title">
                    <i class="fas fa-plus-circle"></i> Tambah Tugas Baru
                </h2>
                
                <form id="taskForm" action="proses.php" method="POST" class="task-form">
                    <input type="hidden" name="action" value="create">
                    
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="judul">
                                <i class="fas fa-heading"></i> Judul Tugas *
                            </label>
                            <input type="text" id="judul" name="judul" class="form-control" 
                                   placeholder="Masukkan judul tugas" required>
                            <div class="error-message" id="judulError"></div>
                        </div>
                        
                        <div class="form-group">
                            <label for="kategori_id">
                                <i class="fas fa-tags"></i> Kategori
                            </label>
                            <select id="kategori_id" name="kategori_id" class="form-control">
                                <option value="">Pilih Kategori</option>
                                <?php foreach($kategories as $kategori): ?>
                                <option value="<?php echo $kategori['id']; ?>">
                                    <?php echo $kategori['nama']; ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="deadline">
                                <i class="fas fa-calendar-alt"></i> Tenggat Waktu
                            </label>
                            <input type="date" id="deadline" name="deadline" class="form-control">
                        </div>
                        
                        <div class="form-group full-width">
                            <label for="deskripsi">
                                <i class="fas fa-align-left"></i> Deskripsi
                            </label>
                            <textarea id="deskripsi" name="deskripsi" class="form-control" 
                                      rows="3" placeholder="Masukkan deskripsi tugas (opsional)"></textarea>
                        </div>
                    </div>
                    
                    <div class="form-actions">
                        <button type="reset" class="btn btn-secondary">
                            <i class="fas fa-redo"></i> Reset
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan Tugas
                        </button>
                    </div>
                </form>
            </section>

            <!-- Tasks Section -->
            <section id="tugas" class="section tasks-section">
                <div class="section-header">
                    <h2 class="section-title">
                        <i class="fas fa-list-check"></i> Daftar Tugas
                        <span class="badge"><?php echo count($tugas); ?> tugas</span>
                    </h2>
                    <div class="section-actions">
                        <button class="btn btn-outline" onclick="sortTasks('deadline')">
                            <i class="fas fa-sort-amount-down"></i> Urutkan
                        </button>
                    </div>
                </div>
                
                <?php if(empty($tugas)): ?>
                <div class="empty-state">
                    <i class="fas fa-inbox"></i>
                    <h3>Belum ada tugas</h3>
                    <p>Tambahkan tugas pertama Anda!</p>
                </div>
                <?php else: ?>
                <div class="tasks-grid">
                    <?php foreach($tugas as $task): ?>
                    <div class="task-card" data-id="<?php echo $task['id']; ?>">
                        <div class="task-header">
                            <div class="task-title">
                                <h3><?php echo htmlspecialchars($task['judul']); ?></h3>
                                <?php if($task['deadline'] && strtotime($task['deadline']) < strtotime('today')): ?>
                                <span class="deadline-warning">
                                    <i class="fas fa-exclamation-circle"></i> Terlambat
                                </span>
                                <?php endif; ?>
                            </div>
                            <div class="task-actions">
                                <button class="action-btn" onclick="toggleStatus(<?php echo $task['id']; ?>)">
                                    <?php if($task['status'] == 'Pending'): ?>
                                    <i class="fas fa-check"></i> Tandai Selesai
                                    <?php else: ?>
                                    <i class="fas fa-undo"></i> Tandai Pending
                                    <?php endif; ?>
                                </button>
                                <button class="action-btn delete" onclick="confirmDelete(<?php echo $task['id']; ?>, '<?php echo addslashes($task['judul']); ?>')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                        
                        <?php if(!empty($task['deskripsi'])): ?>
                        <div class="task-description">
                            <?php echo nl2br(htmlspecialchars($task['deskripsi'])); ?>
                        </div>
                        <?php endif; ?>
                        
                        <div class="task-footer">
                            <div class="task-meta">
                                <?php if($task['kategori_nama']): ?>
                                <span class="task-category" style="background-color: <?php echo $task['kategori_warna']; ?>20; color: <?php echo $task['kategori_warna']; ?>; border-color: <?php echo $task['kategori_warna']; ?>">
                                    <i class="<?php echo $task['kategori_ikon']; ?>"></i>
                                    <?php echo $task['kategori_nama']; ?>
                                </span>
                                <?php endif; ?>
                                
                                <?php if($task['deadline']): ?>
                                <span class="task-deadline">
                                    <i class="fas fa-calendar"></i>
                                    <?php echo date('d M Y', strtotime($task['deadline'])); ?>
                                </span>
                                <?php endif; ?>
                            </div>
                            
                            <div class="task-status">
                                <span class="status-badge <?php echo strtolower($task['status']); ?>">
                                    <?php echo $task['status']; ?>
                                </span>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </section>
        </div>
    </main>

    <!-- Modal Delete Confirmation -->
    <div id="deleteModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3><i class="fas fa-exclamation-triangle"></i> Konfirmasi Hapus</h3>
                <button onclick="closeModal()" class="modal-close">&times;</button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menghapus tugas "<span id="taskTitle"></span>"?</p>
                <p class="text-muted">Tugas yang dihapus tidak dapat dikembalikan.</p>
            </div>
            <div class="modal-footer">
                <button onclick="closeModal()" class="btn btn-secondary">Batal</button>
                <button id="confirmDeleteBtn" class="btn btn-danger">
                    <i class="fas fa-trash"></i> Hapus
                </button>
            </div>
        </div>
    </div>

    <!-- Notification Toast -->
    <div id="notification" class="notification-toast"></div>

    <!-- Scripts -->
    <script src="assets/js/script.js"></script>
    
    <?php if($success): ?>
    <script>
        showNotification('<?php echo addslashes($success); ?>', 'success');
    </script>
    <?php endif; ?>
    
    <?php if($error): ?>
    <script>
        showNotification('<?php echo addslashes($error); ?>', 'error');
    </script>
    <?php endif; ?>
</body>
</html>