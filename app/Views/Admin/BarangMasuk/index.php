<?= $this->extend('Admin/layouts/default') ?>

<?= $this->section('title') ?>
Barang Masuk - Inventory ATK
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Daftar Barang Masuk</h1>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>

    <a href="<?= base_url('/admin/barangmasuk/create') ?>" class="btn btn-success mb-3">
        <i class="fas fa-plus"></i> Tambah Barang Masuk
    </a>

    <!-- Tabel Barang Masuk -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">List Barang Masuk</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Barang</th>
                            <th>Supplier</th>
                            <th>Jumlah</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>  <!-- Kolom untuk tombol Edit dan Hapus -->
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; ?>
                        <?php foreach ($barangMasuk as $barang): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= $barang['item_name'] ?></td>
                                <td><?= $barang['supplier_name'] ?></td>
                                <td><?= $barang['quantity'] ?></td>
                                <td><?= $barang['date'] ?></td>
                                <td>
                                    <!-- Tombol Edit -->
                                    <a href="<?= base_url('/admin/barangmasuk/edit/'.$barang['id']) ?>" class="btn btn-warning btn-sm">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <!-- Tombol Hapus -->
                                    <a href="<?= base_url('/admin/barangmasuk/delete/'.$barang['id']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus barang masuk ini?')">
                                        <i class="fas fa-trash"></i> Hapus
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
<?= $this->endSection() ?>
