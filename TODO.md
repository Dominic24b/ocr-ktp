# TODO: Buat Website OCR KTP dengan PHP Native

## Langkah-langkah Utama
- [x] Buat file header.php untuk navigasi dan header bersama
- [x] Buat file footer.php untuk footer bersama
- [x] Buat index.php (halaman beranda) berdasarkan halaman_beranda/code.html
- [x] Buat upload.php (halaman unggah/pindai) berdasarkan halaman_unggah/pindai_dokumen/code.html
- [x] Buat results.php (halaman hasil OCR) berdasarkan halaman_hasil_ocr/code.html
- [x] Buat history.php (halaman riwayat scan) berdasarkan halaman_riwayat_scan/code.html
- [x] Tambahkan navigasi antar halaman
- [x] Tambahkan form handling di upload.php untuk simulasi upload
- [x] Tambahkan simulasi data OCR di results.php
- [x] Tambahkan simulasi riwayat di history.php menggunakan session
- [x] Test website di server lokal PHP (XAMPP) - Website berhasil di-deploy dan fitur upload file sudah berfungsi
- [x] Integrasi OCR API untuk ekstraksi data KTP nyata - Menggunakan OCR.space API dengan fallback ke data contoh

## Detail Implementasi
- Konversi HTML ke PHP dengan echo untuk konten dinamis
- Gunakan include untuk header dan footer
- Tambahkan PHP untuk form submission dan redirect
- Simulasi data tanpa backend OCR nyata
- Pastikan responsive dengan Tailwind CSS
