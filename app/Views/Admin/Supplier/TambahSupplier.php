<?= $this->extend('Admin/layouts/default') ?>

<?= $this->section('title') ?>
Tambah Supplier - Inventory ATK
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Tambah Supplier</h1>

    <!-- Form Tambah Supplier -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Form Tambah Supplier</h6>
        </div>
        <div class="card-body">
            <form action="<?= base_url('/admin/supplier/store') ?>" method="post">
                <div class="form-group">
                    <label for="name">Nama Supplier</label>
                    <input type="text" class="form-control" id="name" name="name" placeholder="Masukkan Nama Supplier" required>
                </div>
                <div class="form-group">
                    <label for="code">Kode Supplier</label>
                    <input type="text" class="form-control" id="code" name="code" placeholder="Masukkan Kode Supplier" required>
                </div>
                <div class="form-group">
                    <label for="phone">Telepon</label>
                    <input type="text" class="form-control" id="phone" name="phone" placeholder="Masukkan Nomor Telepon" required>
                </div>
                <div class="form-group">
                    <label for="address">Alamat</label>
                    <textarea class="form-control" id="address" name="address" placeholder="Masukkan Alamat" rows="3" required></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="<?= base_url('/admin/supplier') ?>" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>

</div>
<?= $this->endSection() ?>
