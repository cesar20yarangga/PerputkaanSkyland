<?php 
include_once 'config/db.php'; 
include_once 'includes/header.php'; 
?>

<style>
body {
  background-color: #f5f6fa;
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}
.card-modern {
  border-radius: 15px;
  box-shadow: 0 10px 25px rgba(0,0,0,0.08);
  transition: transform 0.3s, box-shadow 0.3s;
  background-color: #fff;
}
.card-modern:hover {
  transform: translateY(-5px);
  box-shadow: 0 15px 35px rgba(0,0,0,0.15);
}
.card-header-modern {
  border-top-left-radius: 15px;
  border-top-right-radius: 15px;
  color: #fff;
  font-weight: 600;
  font-size: 1.2rem;
}
.bg-gradient-primary {
  background: linear-gradient(45deg, #1d8cf8, #3358f4);
}
.bg-gradient-secondary {
  background: linear-gradient(45deg, #6c757d, #5a6268);
}
.bg-gradient-warning {
  background: linear-gradient(45deg, #ffc107, #e0a800);
}
.list-group-item {
  border-radius: 8px;
  margin-bottom: 5px;
  transition: background 0.3s;
}
.list-group-item:hover {
  background-color: rgba(0,0,0,0.05);
}
ul {
  padding-left: 1.25rem;
}
</style>

<div class="container mt-5 mb-5">
  <h1 class="mb-4 text-primary"><i class="fas fa-info-circle me-2"></i>Tentang Perpustakaan Kami</h1>
  <p class="lead">Halaman ini memuat informasi Sejarah, Visi, Misi, dan Struktur Organisasi perpustakaan.</p>

  <div class="row g-4">
    <div class="col-md-6">
      <!-- Sejarah -->
      <div class="card card-modern">
        <div class="card-header card-header-modern bg-gradient-primary">
          <h4>Sejarah Singkat</h4>
        </div>
        <div class="card-body">
          <p>Perpustakaan Digital 2025 di Kampung Buton bukan sekadar proyek, melainkan sebuah lompatan besar dalam mewujudkan masyarakat literat berbasis teknologi. Berikut adalah kilas balik perjalanan pembangunannya.</p>
        </div>
      </div>

      <!-- Visi & Misi (dari referensi) -->
      <div class="card card-modern mt-4">
        <div class="card-header card-header-modern bg-gradient-secondary">
          <h4>Visi & Misi</h4>
        </div>
        <div class="card-body">
          <h5>Visi:</h5>
          <p>Menjadi pusat pemberdayaan dan pelayanan untuk masyarakat, berlandaskan kualitas, kemajuan, dan kebersamaan.</p>

          <h5>Misi:</h5>
          <ul>
            <li>Menyediakan layanan informasi, pendidikan, dan literasi yang mudah akses bagi semua kalangan.</li>
            <li>Mendorong kebiasaan membaca dan ilmu pengetahuan sebagai bagian dari pembangunan kualitas manusia.</li>
            <li>Memfasilitasi transformasi digital perpustakaan agar lebih modern dan user-friendly.</li>
            <li>Membangun komunitas pembelajar yang aktif, inklusif, dan berbudaya berbagi ilmu.</li>
            <li>Mendukung kerjasama dengan institusi pendidikan untuk memperluas jangkauan layanan informasi.</li>
          </ul>
        </div>
      </div>
    </div>

    <div class="col-md-6">
      <!-- Struktur Organisasi -->
      <div class="card card-modern">
        <div class="card-header card-header-modern bg-gradient-warning text-dark">
          <h4>Struktur Organisasi</h4>
        </div>
        <div class="card-body">
          <p>Perpustakaan dipimpin oleh Kepala Perpustakaan, dibantu oleh Staf Administrasi dan Tim IT yang mengelola sistem digital ini.</p>
          <ul class="list-group">
            <li class="list-group-item">Kepala Perpustakaan: [Geradus Eleuyaan]</li>
            <li class="list-group-item">Staf Administrasi: [Orpa Altreda Marisan]</li>
            <li class="list-group-item">Tim IT (Pengembang): [Sifrit Alberto Wanma]</li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</div>

<?php 
include_once 'includes/footer.php'; 
?>
