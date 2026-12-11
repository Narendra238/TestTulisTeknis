<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Daftar Aset') ?></title>
    <script src="https://jsdelivr.net"></script>
</head>
<body class="bg-gray-100 text-gray-800 antialiased">

<div class="max-w-6xl mx-auto px-4 py-8">
    <!-- Header & Tombol Tambah -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Manajemen Data Aset</h1>
            <h1 class="text-2xl font-bold text-gray-900">Rumah Sakit AMC Muhammadiyah</h1>
            <p class="text-sm text-gray-500">Kelola daftar inventaris dan kondisi aset.</p>
        </div>
        <a href="<?= site_url('aset/create') ?>" class="inline-flex items-center justify-center bg-blue-600 hover:bg-blue-700 text-white font-medium px-4 py-2 rounded-lg shadow-sm transition">
            + Tambah Aset
        </a>
    </div>

    <!-- Alert Pesan Sukses -->
    <?php if (session()->getFlashdata('pesan')): ?>
        <div class="mb-4 p-4 rounded-lg bg-green-100 border border-green-300 text-green-800 text-sm">
            <?= esc(session()->getFlashdata('pesan')) ?>
        </div>
    <?php endif; ?>

    <!-- Alert Pesan Error -->
    <?php if (session()->getFlashdata('error')): ?>
        <div class="mb-4 p-4 rounded-lg bg-red-100 border border-red-300 text-red-800 text-sm">
            <?= esc(session()->getFlashdata('error')) ?>
        </div>
    <?php endif; ?>

    <!-- Tabel Data -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200 text-xs uppercase text-gray-600 font-semibold">
                        <th class="py-3 px-4">No</th>
                        <th class="py-3 px-4">Kode Aset</th>
                        <th class="py-3 px-4">Nama Aset</th>
                        <th class="py-3 px-4">Lokasi</th>
                        <th class="py-3 px-4">Kondisi</th>
                        <th class="py-3 px-4">Keterangan</th>
                        <th class="py-3 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 text-sm">
                    <?php if (empty($aset)): ?>
                        <tr>
                            <td colspan="7" class="py-8 text-center text-gray-500">
                                Belum ada data aset. Klik tombol <strong>+ Tambah Aset</strong> untuk mulai mengisi.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($aset as $i => $row): ?>
                            <tr class="hover:bg-gray-50 transition">
                                <td class="py-3 px-4"><?= $i + 1 ?></td>
                                <td class="py-3 px-4 font-mono font-medium text-blue-600"><?= esc($row['kode_aset']) ?></td>
                                <td class="py-3 px-4 font-medium text-gray-900"><?= esc($row['nama_aset']) ?></td>
                                <td class="py-3 px-4"><?= esc($row['lokasi']) ?></td>
                                <td class="py-3 px-4">
                                    <?php
                                        $kondisi = strtolower($row['kondisi']);
                                        $badge = match(true) {
                                            str_contains($kondisi, 'baik') => 'bg-green-100 text-green-700',
                                            str_contains($kondisi, 'rusak') => 'bg-red-100 text-red-700',
                                            default => 'bg-yellow-100 text-yellow-700',
                                        };
                                    ?>
                                    <span class="px-2.5 py-1 rounded-full text-xs font-medium <?= $badge ?>">
                                        <?= esc($row['kondisi']) ?>
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-gray-600"><?= esc($row['keterangan'] ?: '-') ?></td>
                                <td class="py-3 px-4 text-center space-x-2 whitespace-nowrap">
                                    <a href="<?= site_url('aset/edit/' . $row['id']) ?>" class="inline-block bg-amber-500 hover:bg-amber-600 text-white text-xs font-medium px-3 py-1.5 rounded-md transition">
                                        Edit
                                    </a>
                                    <form action="<?= site_url('aset/delete/' . $row['id']) ?>" method="post" class="inline">
                                        <?= csrf_field() ?>
                                        <button type="submit" onclick="return confirm('Yakin ingin menghapus aset <?= esc($row['nama_aset']) ?>?')" class="bg-red-600 hover:bg-red-700 text-white text-xs font-medium px-3 py-1.5 rounded-md transition">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>
