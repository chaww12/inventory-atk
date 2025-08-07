<?= $this->extend('Admin/layouts/default') ?>

<?= $this->section('title') ?>
Edit Barang Masuk - Inventory ATK
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Edit Barang Masuk</h1>

    <!-- Form Edit Barang Masuk -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Form Edit Barang Masuk</h6>
        </div>
        <div class="card-body">
            <form action="<?= base_url('/admin/barangmasuk/update/'.$barangMasuk['id']) ?>" method="post">
                <!-- Item Barang -->
                <div class="form-group">
                    <label for="item_id">Nama Barang</label>
                    <select class="form-control" id="item_id" name="item_id" required>
                        <option value="">Pilih Barang</option>
                        <?php foreach ($items as $item): ?>
                            <option value="<?= $item['id'] ?>" <?= $barangMasuk['item_id'] == $item['id'] ? 'selected' : '' ?>>
                                <?= $item['name'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Supplier Barang -->
                <div class="form-group">
                    <label for="supplier_id">Supplier</label>
                    <select class="form-control" id="supplier_id" name="supplier_id" required>
                        <option value="">Pilih Supplier</option>
                        <?php foreach ($suppliers as $supplier): ?>
                            <option value="<?= $supplier['id'] ?>" <?= $barangMasuk['supplier_id'] == $supplier['id'] ? 'selected' : '' ?>>
                                <?= $supplier['name'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Quantity Barang Masuk -->
                <div class="form-group">
                    <label for="quantity">Jumlah Barang</label>
                    <input type="number" class="form-control" id="quantity" name="quantity" value="<?= $barangMasuk['quantity'] ?>" required min="1">
                </div>

                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="<?= base_url('/admin/barangmasuk') ?>" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>

</div>
<?= $this->endSection() ?>
