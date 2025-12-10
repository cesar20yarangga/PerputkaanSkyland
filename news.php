<?php 
include_once 'config/db.php'; 
include_once 'includes/header.php'; 

$news_list = [];
try {
    $stmt = $conn->query("SELECT id, title, content, created_at, posted_by FROM news ORDER BY created_at DESC");
    $news_list = $stmt->fetchAll();
} catch (PDOException $e) {
    // Error handling
}
?>

<h1 class="mb-4 text-primary"><i class="fas fa-bullhorn me-2"></i>Berita dan Pengumuman Terbaru</h1>

<?php if (!empty($news_list)): ?>
<div class="row">
    <?php foreach ($news_list as $news): ?>
    <div class="col-md-12 mb-4">
        <div class="card shadow border-start border-primary border-3">
            <div class="card-body">
                <h5 class="card-title text-success"><?php echo htmlspecialchars($news['title']); ?></h5>
                <p class="card-text text-muted small">
                    <i class="fas fa-calendar-alt"></i> <?php echo date("d F Y", strtotime($news['created_at'])); ?> | 
                    <i class="fas fa-user"></i> Oleh: <?php echo htmlspecialchars($news['posted_by'] ?? 'Admin'); ?>
                </p>
                <p class="card-text"><?php echo nl2br(htmlspecialchars($news['content'])); ?></p>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php else: ?>
<div class="alert alert-info shadow-sm">Belum ada berita atau pengumuman terbaru.</div>
<?php endif; ?>

<?php 
include_once 'includes/footer.php'; 
?>
