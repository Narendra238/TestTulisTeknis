<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Tambah Aset') ?></title>
    <script src="https://jsdelivr.net"></script>
</head>
<body class="bg-gray-100 text-gray-800 antialiased">

<div class="max-w-xl mx-auto px-4 py-8">
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <div class="mb-6">
            <h1 class="text-xl font-bold text-gray-900">Tambah Aset Baru</h1>
            <p class="text-sm text-gray-500">Isi detail informasi aset di bawah ini.</p>
        </div>

        <!-- Alert Validasi Error -->
        <?php if (session()->getFlashdata('errors')): ?>
            <div class="mb-4 p-4 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm">
                <ul class="list-disc list-inside space-y-1">
                    <?php foreach (session()->getFlashdata('errors') as $err): ?>
                        <li><?= esc($err) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="<?= site_url('aset/store') ?>" method="post" class="space-y-4">
            <?= csrf_field() ?>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Kode Aset <span class="text-red-500">*</span></label>
                <input type="text" name="kode_aset" value="<?= old('kode_aset') ?>" placeholder="Contoh: AST-001" required
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Aset <span class="text-red-500">*</span></label>
                <input type="text" name="nama_aset" value="<?= old('nama_aset') ?>" placeholder="Contoh: Laptop Asus ROG" required
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Lokasi <span class="text-red-500">*</span></label>
                <input type="text" name="lokasi" value="<?= old('lokasi') ?>" placeholder="Contoh: Ruang IT Lantai 2" required
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Kondisi <span class="text-red-500">*</span></label>
                <select name="kondisi" required
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none">
                    <option value="Baik" <?= old('kondisi') === 'Baik' ? 'selected' : '' ?>>Baik</option>
                    <option value="Perbaikan" <?= old('kondisi') === 'Perbaikan' ? 'selected' : '' ?>>Perbaikan</option>
                    <option value="Rusak" <?= old('kondisi') === 'Rusak' ? 'selected' : '' ?>>Rusak</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Keterangan</label>
                <textarea name="keterangan" rows="3" placeholder="Catatan tambahan (opsional)"
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none"><?= old('keterangan') ?></textarea>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">
                <a href="<?= site_url('aset') ?>" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg transition">
                    Batal
                </a>
                <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-lg shadow-sm transition">
                    Simpan Aset
                </button>
            </div>
        </form>
    </div>
</div>

</body>
</html>
