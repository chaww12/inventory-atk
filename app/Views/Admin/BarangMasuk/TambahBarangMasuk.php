<?= $this->extend('Admin/layouts/default') ?>

<?= $this->section('title') ?>
Tambah Barang Masuk - Inventory ATK
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Tambah Barang Masuk</h1>

    <!-- Form Tambah Barang Masuk -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Form Tambah Barang Masuk</h6>
        </div>
        <div class="card-body">
            <form action="<?= base_url('/admin/barangmasuk/store') ?>" method="post">
                <!-- Item Barang -->
                <div class="form-group">
                    <label for="item_id">Nama Barang</label>
                    <select class="form-control" id="item_id" name="item_id" required>
                        <option value="">Pilih Barang</option>
                        <?php foreach ($items as $item): ?>
                            <option value="<?= $item['id'] ?>"><?= $item['name'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Supplier Barang -->
                <div class="form-group">
                    <label for="supplier_id">Supplier</label>
                    <select class="form-control" id="supplier_id" name="supplier_id" required>
                        <option value="">Pilih Supplier</option>
                        <?php foreach ($suppliers as $supplier): ?>
                            <option value="<?= $supplier['id'] ?>"><?= $supplier['name'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Quantity Barang Masuk -->
                <div class="form-group">
                    <label for="quantity">Jumlah Barang</label>
                    <input type="number" class="form-control" id="quantity" name="quantity" placeholder="Masukkan Jumlah Barang" required min="1">
                </div>

                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="<?= base_url('/admin/barangmasuk') ?>" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>

</div>
<?= $this->endSection() ?>
