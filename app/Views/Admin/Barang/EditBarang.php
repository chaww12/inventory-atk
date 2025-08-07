<?= $this->extend('Admin/layouts/default') ?>

<?= $this->section('title') ?>
Edit Barang - Inventory ATK
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Edit Barang</h1>

    <!-- Form Edit Barang -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Form Edit Barang</h6>
        </div>
        <div class="card-body">
            <form action="<?= base_url('/admin/barang/update/'.$item['id']) ?>" method="post">
                <div class="form-group">
                    <label for="name">Nama Barang</label>
                    <input type="text" class="form-control" id="name" name="name" value="<?= old('name', $item['name']) ?>" required>
                </div>

                <!-- Unit Barang -->
                <div class="form-group">
                    <label for="unit_id">Unit Barang</label>
                    <select class="form-control" id="unit_id" name="unit_id" required>
                        <option value="">Pilih Unit</option>
                        <?php foreach ($units as $unit): ?>
                            <option value="<?= $unit['id'] ?>" <?= $unit['id'] == $item['unit_id'] ? 'selected' : '' ?>>
                                <?= $unit['name'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Kategori Barang -->
                <div class="form-group">
                    <label for="category_id">Kategori Barang</label>
                    <select class="form-control" id="category_id" name="category_id" required>
                        <option value="">Pilih Kategori</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?= $category['id'] ?>" <?= $category['id'] == $item['category_id'] ? 'selected' : '' ?>>
                                <?= $category['name'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Stok Barang (readonly) -->
                <div class="form-group">
                    <label for="current_stock">Stok Barang</label>
                    <input type="text" class="form-control" id="current_stock" name="current_stock" value="<?= old('current_stock', $item['current_stock']) ?>" readonly>
                </div>

                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="<?= base_url('/admin/barang') ?>" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>

</div>
<?= $this->endSection() ?>
