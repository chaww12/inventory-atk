<?= $this->extend('Admin/layouts/default') ?>

<?= $this->section('title') ?>
Tambah Kategori - Inventory ATK
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Tambah Kategori</h1>

    <!-- Form Tambah Kategori -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Form Tambah Kategori</h6>
        </div>
        <div class="card-body">
            <form action="<?= base_url('/admin/kategori/store') ?>" method="post">
                <div class="form-group">
                    <label for="name">Nama Kategori</label>
                    <input type="text" class="form-control" id="name" name="name" placeholder="Masukkan Nama Kategori" required>
                </div>
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="<?= base_url('/admin/kategori') ?>" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>

</div>
<?= $this->endSection() ?>
