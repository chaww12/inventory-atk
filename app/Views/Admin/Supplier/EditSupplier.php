<?= $this->extend('Admin/layouts/default') ?>

<?= $this->section('title') ?>
Edit Supplier - Inventory ATK
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Edit Supplier</h1>

    <!-- Form Edit Supplier -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Form Edit Supplier</h6>
        </div>
        <div class="card-body">
            <form action="<?= base_url('/admin/supplier/update/'.$supplier['id']) ?>" method="post">
                <div class="form-group">
                    <label for="name">Nama Supplier</label>
                    <input type="text" class="form-control" id="name" name="name" value="<?= old('name', $supplier['name']) ?>" required>
                </div>
                <div class="form-group">
                    <label for="code">Kode Supplier</label>
                    <input type="text" class="form-control" id="code" name="code" value="<?= old('code', $supplier['code']) ?>" required>
                </div>
                <div class="form-group">
                    <label for="phone">Telepon</label>
                    <input type="text" class="form-control" id="phone" name="phone" value="<?= old('phone', $supplier['phone']) ?>" required>
                </div>
                <div class="form-group">
                    <label for="address">Alamat</label>
                    <textarea class="form-control" id="address" name="address" rows="3" required><?= old('address', $supplier['address']) ?></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="<?= base_url('/admin/supplier') ?>" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>