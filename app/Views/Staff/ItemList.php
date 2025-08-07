<?= $this->extend('Staff/layouts/default') ?>

<?= $this->section('title') ?>
Barang - Inventory ATK
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Daftar Barang</h1>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>

    <!-- Tabel Barang -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">List Barang</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Barang</th>
                            <th>Unit</th>
                            <th>Kategori</th>
                            <th>Stok</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; ?>
                        <?php foreach ($items as $item): ?>
                            <tr>
                                <td><?= $no++ ?></td> <!-- Nomor urut -->
                                <td><?= $item['name'] ?></td>
                                <td><?= $item['unit_name'] ?></td> <!-- Nama unit dari join -->
                                <td><?= $item['category_name'] ?></td> <!-- Nama kategori dari join -->
                                <td><?= $item['current_stock'] ?></td> <!-- Menampilkan stok barang -->
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
<?= $this->endSection() ?>
