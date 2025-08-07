<?= $this->extend('Admin/layouts/default') ?>

<?= $this->section('title') ?>
Admin Dashboard - Inventory ATK
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row">
    <!-- Total Supplier -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Supplier</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $total_supplier ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-fw fa-truck fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Barang -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Barang</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $total_barang ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-fw fa-box fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Barang Masuk -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Total Barang Masuk</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $total_barang_masuk ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-fw fa-arrow-alt-circle-down fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Barang Keluar -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-danger shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Total Barang Keluar</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $total_barang_keluar ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-fw fa-arrow-alt-circle-up fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Stok -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total Stok</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $total_stok ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-fw fa-cogs fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Staff -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total Staff</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $total_staff ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-fw fa-users fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
