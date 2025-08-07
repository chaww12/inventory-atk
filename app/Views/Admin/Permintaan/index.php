<?= $this->extend('Admin/layouts/default') ?>

<?= $this->section('title') ?>
Permintaan Barang - Inventory ATK
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Daftar Permintaan Barang</h1>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger">
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>

    <!-- Tabel Permintaan Barang -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">List Permintaan Barang</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Pegawai</th>
                            <th>Tanggal Permintaan</th>
                            <th>Status</th>
                            <th>Detail Permintaan</th> <!-- Kolom baru untuk detail permintaan -->
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; ?>
                        <?php foreach ($requests as $request): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= $request['username'] ?></td> <!-- Menampilkan username -->
                                <td><?= $request['request_date'] ?></td>
                                <td><?= ucfirst($request['status']) ?></td>
                                <td>
                                    <!-- Menampilkan detail permintaan -->
                                    <?php if (!empty($request['items'])): ?>
                                        <?php foreach ($request['items'] as $item): ?>
                                            <div>
                                                <?= $item['item_name'] ?> (<?= $item['quantity'] ?>)
                                            </div>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <span>Tidak ada barang yang diminta.</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($request['status'] == 'pending'): ?>
                                        <a href="<?= base_url('/admin/permintaan/confirm/'.$request['id']) ?>" class="btn btn-success btn-sm">
                                            <i class="fas fa-check"></i> Konfirmasi
                                        </a>
                                        <a href="<?= base_url('/admin/permintaan/reject/'.$request['id']) ?>" class="btn btn-danger btn-sm">
                                            <i class="fas fa-times"></i> Tolak
                                        </a>
                                    <?php else: ?>
                                        <span class="badge badge-success">Dikonfirmasi</span>
                                    <?php endif; ?>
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
