<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa</title>
    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen p-6">

    <div class="max-w-5xl mx-auto">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-3xl font-bold text-gray-800">Daftar Mahasiswa</h2>
            <a href="form.php" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition shadow">
                + Tambah Data
            </a>
        </div>

        <div class="bg-white shadow-md rounded-lg overflow-hidden border border-gray-200">
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm text-left text-gray-600">
                    <thead class="bg-gray-800 text-white uppercase text-xs">
                        <tr>
                            <th class="px-6 py-3">No</th>
                            <th class="px-6 py-3">NIM</th>
                            <th class="px-6 py-3">Nama Lengkap</th>
                            <th class="px-6 py-3">Prodi</th>
                            <th class="px-6 py-3">Jenis Kelamin</th>
                            <th class="px-6 py-3">Alamat</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php
                        include "koneksi.php";
                        $no = 1;
                        $query = mysqli_query($koneksi, "SELECT * FROM mahasiswa ORDER BY nim ASC");
                        
                        while ($data = mysqli_fetch_array($query)) {
                        ?>
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 font-medium text-gray-900"><?php echo $no++; ?></td>
                            <td class="px-6 py-4"><?php echo $data['nim']; ?></td>
                            <td class="px-6 py-4 font-semibold text-gray-800"><?php echo $data['nama']; ?></td>
                            <td class="px-6 py-4">
                                <span class="bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded">
                                    <?php echo $data['prodi']; ?>
                                </span>
                            </td>
                            <td class="px-6 py-4"><?php echo $data['jk']; ?></td>
                            <td class="px-6 py-4 truncate max-w-xs" title="<?php echo $data['alamat']; ?>">
                                <?php echo $data['alamat']; ?>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
            
            <?php if (mysqli_num_rows($query) == 0): ?>
                <div class="p-6 text-center text-gray-500">
                    Belum ada data mahasiswa.
                </div>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>