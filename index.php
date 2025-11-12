<?php
$title = 'Beranda - OCR KTP';
include 'header.php';
?>
<div class="max-w-6xl mx-auto">
  <div class="text-center mb-16">
    <div class="w-24 h-24 bg-primary/10 rounded-full flex items-center justify-center mx-auto mb-8">
      <span class="material-symbols-outlined text-primary text-5xl">document_scanner</span>
    </div>
    <h1 class="text-5xl font-bold text-gray-900 mb-6">OCR KTP Indonesia</h1>
    <p class="text-2xl text-gray-600 mb-10 max-w-3xl mx-auto">Ekstrak data KTP secara otomatis dengan teknologi OCR canggih dan akurat</p>
    <div class="flex flex-col sm:flex-row gap-4 justify-center">
      <a href="upload.php" class="inline-flex items-center space-x-3 bg-primary text-white py-4 px-8 rounded-xl font-semibold text-lg hover:bg-primary/90 transition-colors shadow-lg hover:shadow-xl">
        <span class="material-symbols-outlined text-2xl">upload_file</span>
        <span>Mulai Scan KTP</span>
      </a>
      <a href="history.php" class="inline-flex items-center space-x-3 bg-white text-primary py-4 px-8 rounded-xl font-semibold text-lg border-2 border-primary hover:bg-primary/5 transition-colors">
        <span class="material-symbols-outlined text-2xl">history</span>
        <span>Lihat Riwayat</span>
      </a>
    </div>
  </div>

  <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-16">
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8 text-center hover:shadow-lg transition-shadow">
      <div class="w-16 h-16 bg-blue-100 rounded-xl flex items-center justify-center mx-auto mb-6">
        <span class="material-symbols-outlined text-blue-600 text-3xl">target</span>
      </div>
      <h3 class="text-xl font-bold text-gray-900 mb-3">Akurasi Tinggi</h3>
      <p class="text-gray-600 leading-relaxed">Teknologi OCR canggih dengan dukungan API OCR.space dan fallback lokal untuk akurasi maksimal dalam ekstraksi data KTP.</p>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8 text-center hover:shadow-lg transition-shadow">
      <div class="w-16 h-16 bg-green-100 rounded-xl flex items-center justify-center mx-auto mb-6">
        <span class="material-symbols-outlined text-green-600 text-3xl">verified_user</span>
      </div>
      <h3 class="text-xl font-bold text-gray-900 mb-3">Keamanan Terjamin</h3>
      <p class="text-gray-600 leading-relaxed">Data Anda diproses secara lokal dan tidak disimpan di server eksternal. Privasi dan keamanan adalah prioritas utama.</p>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8 text-center hover:shadow-lg transition-shadow">
      <div class="w-16 h-16 bg-purple-100 rounded-xl flex items-center justify-center mx-auto mb-6">
        <span class="material-symbols-outlined text-purple-600 text-3xl">speed</span>
      </div>
      <h3 class="text-xl font-bold text-gray-900 mb-3">Proses Cepat</h3>
      <p class="text-gray-600 leading-relaxed">Dapatkan hasil ekstraksi data dari KTP Anda hanya dalam hitungan detik dengan antarmuka yang user-friendly.</p>
    </div>
  </div>

  <div class="bg-gradient-to-r from-primary to-blue-600 rounded-2xl p-10 text-white text-center relative overflow-hidden">
    <div class="absolute inset-0 bg-black/10"></div>
    <div class="relative z-10">
      <h2 class="text-3xl font-bold mb-6">Siap Memulai?</h2>
      <p class="text-xl mb-8 opacity-90 max-w-2xl mx-auto">Bergabunglah dengan ribuan pengguna yang telah mempercayai OCR KTP untuk kebutuhan ekstraksi data mereka. Cepat, akurat, dan terpercaya.</p>
      <div class="flex flex-col sm:flex-row gap-4 justify-center">
        <a href="upload.php" class="inline-flex items-center space-x-2 bg-white text-primary py-4 px-8 rounded-xl font-bold text-lg hover:bg-gray-50 transition-colors shadow-lg">
          <span class="material-symbols-outlined text-2xl">play_arrow</span>
          <span>Mulai Sekarang</span>
        </a>
        <a href="history.php" class="inline-flex items-center space-x-2 bg-white/20 text-white py-4 px-8 rounded-xl font-bold text-lg hover:bg-white/30 transition-colors backdrop-blur-sm">
          <span class="material-symbols-outlined text-2xl">history</span>
          <span>Lihat Riwayat</span>
        </a>
      </div>
    </div>
  </div>
</div>
<?php include 'footer.php'; ?>
