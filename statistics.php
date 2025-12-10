<?php 
include_once 'config/db.php'; 
include_once 'includes/header.php'; 

// Query untuk Statistik Jumlah Buku per Kategori
$stats = [];
try {
    $stmt = $conn->query("SELECT c.name, COUNT(b.id) AS total_books 
                          FROM categories c 
                          LEFT JOIN books b ON c.id = b.category_id 
                          GROUP BY c.name
                          ORDER BY total_books DESC");
    $stats = $stmt->fetchAll();
} catch (PDOException $e) {
    // Error handling
}

// Menghitung Total Semua Buku
$total_books_all = 0;
foreach ($stats as $item) {
    $total_books_all += $item['total_books'];
}

// Menghitung Total Kategori
$total_categories = count($stats);

?>

<h1 class="mb-4 text-primary"><i class="fas fa-chart-pie me-2"></i>Statistik Koleksi Buku</h1>
<p class="lead">Statistik berdasarkan jumlah buku yang tercatat dalam setiap kategori.</p>

<div class="row mb-4">
    <div class="col-md-6">
        <div class="card shadow bg-info text-white h-100">
            <div class="card-body">
                <h5 class="card-title"><i class="fas fa-book me-2"></i>Total Keseluruhan Buku</h5>
                <p class="display-4"><?php echo $total_books_all; ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card shadow bg-secondary text-white h-100">
            <div class="card-body">
                <h5 class="card-title"><i class="fas fa-list me-2"></i>Total Kategori</h5>
                <p class="display-4"><?php echo $total_categories; ?></p>
            </div>
        </div>
    </div>
</div>

<h2 class="mb-3 text-secondary">Rincian Jumlah Buku per Kategori</h2>

<?php if (!empty($stats)): ?>
<div class="card shadow mb-4">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Kategori</th>
                        <th>Jumlah Buku</th>
                        <th>Persentase</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; ?>
                    <?php foreach ($stats as $stat): ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo htmlspecialchars($stat['name']); ?></td>
                        <td><?php echo $stat['total_books']; ?></td>
                        <td>
                            <?php 
                                $percentage = ($total_books_all > 0) ? round(($stat['total_books'] / $total_books_all) * 100, 2) : 0;
                                echo $percentage . '%';
                            ?>
                            <div class="progress mt-1" style="height: 20px;">
                                <div class="progress-bar bg-primary" role="progressbar" style="width: <?php echo $percentage; ?>%" aria-valuenow="<?php echo $percentage; ?>" aria-valuemin="0" aria-valuemax="100">
                                    <small><?php echo $percentage; ?>%</small>
                                </div>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php else: ?>
<div class="alert alert-warning shadow-sm">Belum ada data statistik yang dapat ditampilkan.</div>
<?php endif; ?>

<?php 
include_once 'includes/footer.php'; 
?>
