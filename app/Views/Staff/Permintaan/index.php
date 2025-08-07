<?= $this->extend('Staff/layouts/default') ?>

<?= $this->section('title') ?>
Permintaan Barang - Staff Dashboard
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">Permintaan Barang</h1>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>

    <a href="<?= base_url('/staff/permintaan/create') ?>" class="btn btn-success mb-3">
        <i class="fas fa-plus"></i> Ajukan Permintaan Barang
    </a>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">List Permintaan</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal Permintaan</th>
                            <th>
                                Status
                                <a href="<?= base_url('/staff/permintaan?sortBy=status&sortOrder=' . ($sortOrder == 'asc' ? 'desc' : 'asc')) ?>" class="btn btn-link p-0">
                                    <i class="fas fa-sort"></i>
                                </a>
                            </th>
                            <th>Detail Permintaan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; ?>
                        <?php foreach ($requests as $request): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= $request['request_date'] ?></td>
                                <td>
                                    <?php 
                                        if ($request['status'] == 'pending') {
                                            echo '<span class="badge badge-warning">Pending</span>';
                                        } elseif ($request['status'] == 'confirmed') {
                                            echo '<span class="badge badge-success">Approved</span>';
                                        } else {
                                            echo '<span class="badge badge-danger">Rejected</span>';
                                        }
                                    ?>
                                </td>
                                <td>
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
                                    <?php if ($request['status'] === 'pending'): ?>
                                        <a href="<?= base_url('/staff/permintaan/edit/'.$request['id']) ?>" class="btn btn-warning btn-sm">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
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
