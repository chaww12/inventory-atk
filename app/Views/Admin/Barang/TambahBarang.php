<?= $this->extend('Admin/layouts/default') ?>

<?= $this->section('title') ?>
Tambah Barang - Inventory ATK
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Tambah Barang</h1>

    <!-- Form Tambah Barang -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Form Tambah Barang</h6>
        </div>
        <div class="card-body">
            <form action="<?= base_url('/admin/barang/store') ?>" method="post">
                <div class="form-group">
                    <label for="name">Nama Barang</label>
                    <input type="text" class="form-control" id="name" name="name" placeholder="Masukkan Nama Barang" required>
                </div>

                <!-- Unit Barang -->
                <div class="form-group">
                    <label for="unit_id">Unit Barang</label>
                    <select class="form-control" id="unit_id" name="unit_id" required>
                        <option value="">Pilih Unit</option>
                        <?php foreach ($units as $unit): ?>
                            <option value="<?= $unit['id'] ?>"><?= $unit['name'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Kategori Barang -->
                <div class="form-group">
                    <label for="category_id">Kategori Barang</label>
                    <select class="form-control" id="category_id" name="category_id" required>
                        <option value="">Pilih Kategori</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?= $category['id'] ?>"><?= $category['name'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Stok Barang dihilangkan, stok default adalah 0 -->

                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="<?= base_url('/admin/barang') ?>" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>

</div>
<?= $this->endSection() ?>
