<?= $this->extend('Admin/layouts/default') ?>

<?= $this->section('title') ?>
Edit Unit - Inventory ATK
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Edit Unit</h1>

    <!-- Form Edit Unit -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Form Edit Unit</h6>
        </div>
        <div class="card-body">
            <form action="<?= base_url('/admin/unit/update/'.$unit['id']) ?>" method="post">
                <div class="form-group">
                    <label for="name">Nama Unit</label>
                    <input type="text" class="form-control" id="name" name="name" value="<?= old('name', $unit['name']) ?>" required>
                </div>
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="<?= base_url('/admin/unit') ?>" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>

</div>
<?= $this->endSection() ?>
