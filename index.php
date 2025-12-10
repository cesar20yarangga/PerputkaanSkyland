<?php 
include_once 'config/db.php'; 
include_once 'includes/header.php'; 

$latest_books = [];
try {
    $stmt = $conn->query("
        SELECT id, title, author, cover_image
        FROM books
        ORDER BY created_at DESC
        LIMIT 10
    ");
    $latest_books = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "<p>Error fetching books: " . $e->getMessage() . "</p>";
}
?>

<!-- Hero Section -->
<div class="p-5 mb-4 bg-light rounded-3 shadow-sm">
    <div class="container-fluid py-5 text-center">
        <h1 class="display-5 fw-bold text-primary">
            <i class="fas fa-university me-2"></i>Selamat Datang di Perpustakaan Digital Kampung Buton Skyland
        </h1>
        <p class="col-md-8 fs-4 mx-auto">
            Aplikasi ini dikembangkan untuk memudahkan masyarakat membaca.
        </p>
        <a href="about.php" class="btn btn-primary btn-lg mt-3">
            <i class="fas fa-info-circle me-1"></i> Pelajari Lebih Lanjut
        </a>
    </div>
</div>

<h3 class="mt-5 mb-3 text-primary text-center">
    <i class="fas fa-book me-2"></i> Koleksi Buku Terbaru
</h3>

<style>
.marquee-container {
    width: 100%;
    overflow: hidden;
    white-space: nowrap;
    position: relative;
    padding: 20px 0;
}

.marquee-track {
    display: inline-flex;
    gap: 25px;
    animation: marqueeScroll 18s linear infinite;
}

@keyframes marqueeScroll {
    from { transform: translateX(100%); }
    to { transform: translateX(-100%); }
}

.marquee-item {
    background: #ffffff;
    border-radius: 10px;
    padding: 12px 20px;
    box-shadow: 0 2px 6px rgba(0,0,0,.15);
    border-left: 4px solid #0d6efd;
    font-size: 16px;
    display: flex;
    flex-direction: column; /* gambar atas, teks bawah */
    align-items: center;    /* center horizontal */
    text-align: center;     /* teks rata tengah */
    gap: 8px;
    min-width: 120px;
}

.marquee-item img {
    width: 45px;
    height: 60px;
    object-fit: cover;
    border-radius: 4px;
    box-shadow: 0 1px 4px rgba(0,0,0,0.3);
}
</style>

<div class="marquee-container">
    <div class="marquee-track" id="marqueeTrack">
        <?php foreach ($latest_books as $book): ?>
            <div class="marquee-item">
                <?php 
                    $coverPath = "assets/img/covers/" . $book['cover_image'];
                    if (!empty($book['cover_image']) && file_exists($coverPath)) {
                        echo '<img src="'. $coverPath .'" alt="cover">';
                    } else {
                        echo '<img src="https://via.placeholder.com/45x60?text=No+Cover" alt="no cover">';
                    }
                ?>
                <div>
                    <strong><?= htmlspecialchars($book['title']); ?></strong><br>
                    <small><?= htmlspecialchars($book['author']); ?></small>
                </div>
            </div>
        <?php endforeach; ?>

        <!-- Gandakan item untuk animasi infinite -->
        <?php foreach ($latest_books as $book): ?>
            <div class="marquee-item">
                <?php 
                    $coverPath = "assets/img/covers/" . $book['cover_image'];
                    if (!empty($book['cover_image']) && file_exists($coverPath)) {
                        echo '<img src="'. $coverPath .'" alt="cover">';
                    } else {
                        echo '<img src="https://via.placeholder.com/45x60?text=No+Cover" alt="no cover">';
                    }
                ?>
                <div>
                    <strong><?= htmlspecialchars($book['title']); ?></strong><br>
                    <small><?= htmlspecialchars($book['author']); ?></small>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<script>
// Percepat marquee jika item sedikit
const track = document.getElementById('marqueeTrack');
if (track.children.length < 4) {
    track.style.animationDuration = "10s";
}
</script>

<?php 
include_once 'includes/footer.php'; 
?>
