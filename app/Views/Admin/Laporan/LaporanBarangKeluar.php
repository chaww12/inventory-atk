<?= $this->extend('Admin/layouts/default') ?>

<?= $this->section('title') ?>
Laporan Barang Keluar - Inventory ATK
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">Laporan Barang Keluar</h1>

    <form method="get" action="<?= base_url('admin/laporan/barangkeluar') ?>" class="mb-3">
        <div class="form-row">
            <div class="form-group col-md-3">
                <label for="start_date">Tanggal Mulai</label>
                <input type="date" class="form-control" id="start_date" name="start_date" value="<?= isset($startDate) ? $startDate : '' ?>">
            </div>
            <div class="form-group col-md-3">
                <label for="end_date">Tanggal Selesai</label>
                <input type="date" class="form-control" id="end_date" name="end_date" value="<?= isset($endDate) ? $endDate : '' ?>">
            </div>
            <div class="form-group col-md-3 align-self-end">
                <button type="submit" class="btn btn-primary">Filter</button>
            </div>
        </div>
    </form>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Barang Keluar</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Pegawai</th>
                            <th>Tanggal Permintaan</th>
                            <th>Status</th>
                            <th>Barang</th>
                            <th>Jumlah</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; ?>
                        <?php foreach ($requests as $request): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= $request['user_name'] ?></td>
                                <td><?= $request['confirmed_at'] ?></td>
                                <td><?= ucfirst($request['status']) ?></td>
                                <td>
                                    <?php foreach ($request['items'] as $item): ?>
                                        <div>
                                            <?= $item['item_name'] ?>
                                        </div>
                                    <?php endforeach; ?>
                                </td>
                                <td>
                                    <?php foreach ($request['items'] as $item): ?>
                                        <div>
                                            <?= $item['quantity'] ?>
                                        </div>
                                    <?php endforeach; ?>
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
