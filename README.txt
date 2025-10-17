Instruksi singkat:
1. Ekstrak folder ini ke folder htdocs (XAMPP) atau www (Laragon).
2. Import database: database/toko_tya.sql ke MySQL (phpMyAdmin).
3. Buka http://localhost/toko_tya/index.php
4. Jika koneksi DB berbeda, ubah pengaturan di app/core/Database.php
5. Untuk fitur cetak PDF otomatis via server, kamu bisa pasang library dompdf melalui composer:
   composer require dompdf/dompdf
   lalu ubah TransaksiController->laporan untuk menggunakan dompdf.
