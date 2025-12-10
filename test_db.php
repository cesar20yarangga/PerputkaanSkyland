<?php
include_once 'config/db.php';
if ($conn) {
    echo "<h1>✅ Koneksi database BERHASIL!</h1>";
} else {
    echo "<h1>❌ Koneksi database GAGAL! Cek error di terminal XAMPP Anda.</h1>";
}
?>