<?= $this->extend('Staff/layouts/default') ?>

<?= $this->section('title') ?>
Tambah Permintaan Barang - Staff Dashboard
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">Tambah Permintaan Barang</h1>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>

    <form action="<?= base_url('staff/permintaan/store') ?>" method="post">
        <?= csrf_field() ?>
        
        <!-- Pilih Barang -->
        <div class="form-group">
            <label for="items">Pilih Barang</label>
            <select class="form-control" id="items" name="items[]" multiple required>
                <?php foreach ($items as $item): ?>
                    <option value="<?= $item['id'] ?>"><?= $item['name'] ?> (Stok: <?= $item['current_stock'] ?>)</option>
                <?php endforeach; ?>
            </select>
        </div>

        <!-- Masukkan Jumlah Barang -->
        <div class="form-group">
            <label for="quantities">Jumlah Barang</label>
            <input type="text" class="form-control" id="quantities" name="quantities[]" placeholder="Masukkan jumlah barang" required>
        </div>

        <!-- Tombol Kirim -->
        <button type="submit" class="btn btn-primary">Ajukan Permintaan</button>
        <a href="<?= base_url('staff/permintaan') ?>" class="btn btn-secondary">Batal</a>
    </form>

</div>
<?= $this->endSection() ?>
