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
                <div class="form-group">
                    <label for="unit_id">Unit Barang</label>
                    <select class="form-control" id="unit_id" name="unit_id" required>
                        <option value="">Pilih Unit</option>
                        <option value="1">Unit 1</option>
                        <option value="2">Unit 2</option>
                        <!-- Add more units dynamically from your database if needed -->
                    </select>
                </div>
                <div class="form-group">
                    <label for="category_id">Kategori Barang</label>
                    <select class="form-control" id="category_id" name="category_id" required>
                        <option value="">Pilih Kategori</option>
                        <option value="1">Kategori 1</option>
                        <option value="2">Kategori 2</option>
                        <!-- Add more categories dynamically from your database if needed -->
                    </select>
                </div>
                <div class="form-group">
                    <label for="current_stock">Stok Barang</label>
                    <input type="number" class="form-control" id="current_stock" name="current_stock" placeholder="Masukkan Stok Barang" required>
                </div>
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="<?= base_url('/admin/barang') ?>" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>

</div>
<?= $this->endSection() ?>
