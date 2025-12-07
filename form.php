<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <!-- Tailwind -->
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  <title>Form Input Mahasiswa</title>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-6">

  <div class="w-full max-w-lg">
    <div class="mb-6 text-center">
      <h1 class="text-2xl font-semibold text-gray-800">Input Data Mahasiswa</h1>
      <p class="text-sm text-gray-500">Lengkapi form di bawah lalu klik <span class="font-medium">Simpan Data</span></p>
    </div>
   
    <div class="bg-white rounded-xl shadow-md border border-gray-200 overflow-hidden">
      <div class="p-6">
        
        <?php if (isset($_GET['status']) && $_GET['status'] === 'error'): ?>
          <div class="mb-4 rounded-md bg-red-50 border border-red-100 p-3 text-sm text-red-700">
            Terjadi kesalahan saat menyimpan. Cek kembali data dan coba lagi.
          </div>
        <?php elseif (isset($_GET['status']) && $_GET['status'] === 'ok'): ?>
          <div class="mb-4 rounded-md bg-green-50 border border-green-100 p-3 text-sm text-green-700">
            Data berhasil disimpan.
          </div>
        <?php endif; ?>

        <form action="simpan.php" method="POST" id="formMahasiswa" class="space-y-4">
          <!-- NIM -->
          <div>
            <label for="nim" class="block text-sm font-medium text-gray-700">NIM</label>
            <input
              id="nim"
              name="nim"
              type="text"
              required
              maxlength="20"
              placeholder="Contoh: 2012345678"
              class="mt-1 w-full px-4 py-2 rounded-lg bg-gray-50 border border-gray-200 text-gray-800
                     focus:ring-2 focus:ring-indigo-500 focus:outline-none"
            />
          </div>

          <!-- Nama -->
          <div>
            <label for="nama" class="block text-sm font-medium text-gray-700">Nama</label>
            <input
              id="nama"
              name="nama"
              type="text"
              required
              maxlength="100"
              placeholder="Nama lengkap"
              class="mt-1 w-full px-4 py-2 rounded-lg bg-gray-50 border border-gray-200 text-gray-800
                     focus:ring-2 focus:ring-indigo-500 focus:outline-none"
            />
          </div>

          <!-- Program Studi & Jenis Kelamin -->
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label for="prodi" class="block text-sm font-medium text-gray-700">Program Studi</label>
              <input
                id="prodi"
                name="prodi"
                type="text"
                required
                maxlength="100"
                placeholder="Contoh: Teknik Informatika"
                class="mt-1 w-full px-4 py-2 rounded-lg bg-gray-50 border border-gray-200 text-gray-800
                       focus:ring-2 focus:ring-indigo-500 focus:outline-none"
              />
            </div>

            <div>
              <label for="jk" class="block text-sm font-medium text-gray-700">Jenis Kelamin</label>
              <select
                id="jk"
                name="jk"
                required
                class="mt-1 w-full px-4 py-2 rounded-lg bg-gray-50 border border-gray-200 text-gray-800
                       focus:ring-2 focus:ring-indigo-500 focus:outline-none"
              >
                <option value="">-- Pilih --</option>
                <option value="Laki-laki">Laki-laki</option>
                <option value="Perempuan">Perempuan</option>
              </select>
            </div>
          </div>

          <!-- Alamat -->
          <div>
            <label for="alamat" class="block text-sm font-medium text-gray-700">Alamat</label>
            <textarea
              id="alamat"
              name="alamat"
              rows="4"
              required
              placeholder="Alamat lengkap"
              class="mt-1 w-full px-4 py-2 rounded-lg bg-gray-50 border border-gray-200 text-gray-800
                     focus:ring-2 focus:ring-indigo-500 focus:outline-none resize-none"
            ></textarea>
          </div>

          <div class="flex gap-3 items-center">
            <button
              type="submit"
              class="flex-1 py-3 rounded-lg bg-indigo-600 text-white font-medium hover:bg-indigo-700 transition"
            >Simpan Data</button>

            <a href="hasil.php" class="inline-flex items-center gap-2 px-4 py-3 rounded-lg border border-gray-200
                                      bg-white text-sm font-medium hover:bg-gray-50 transition">
              Lihat Data
            </a>
          </div>
        </form>
      </div>
    </div>
  </div>


  <script>
    (function(){
      const form = document.getElementById('formMahasiswa');
      const nim = document.getElementById('nim');
      
      nim.focus();

      form.addEventListener('submit', function(e){
        
        const nimVal = nim.value.trim();
        if (!/^\d+$/.test(nimVal)) {
          e.preventDefault();
          alert('NIM harus berupa angka tanpa spasi.');
          nim.focus();
          return false;
        }
      });
    })();
  </script>

</body>
</html>
