<?php
// Memastikan request menggunakan metode POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Menangkap dan membersihkan spasi berlebih pada input nama
    $nama = isset($_POST['nama']) ? trim($_POST['nama']) : '';

    // Validasi input tidak boleh kosong
    if (empty($nama)) {
        http_response_code(400); // Bad Request (memicu styling error di frontend)
        echo "Input nama tidak boleh kosong!";
    } else {
        // Mengamankan output dari karakter khusus HTML (mencegah XSS)
        $namaAman = htmlspecialchars($nama, ENT_QUOTES, 'UTF-8');
        http_response_code(200); // OK (memicu styling success di frontend)
        echo "Halo, " . $namaAman . "! Selamat datang di AJAX!";
    }
} else {
    http_response_code(405); // Method Not Allowed
    echo "Metode request tidak diizinkan.";
}
?>