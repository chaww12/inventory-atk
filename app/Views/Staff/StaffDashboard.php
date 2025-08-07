<?= $this->extend('Staff/layouts/default') ?>

<?= $this->section('title') ?>
Staff Dashboard - Inventory ATK
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container-fluid">

    <div class="row">
        <!-- Total Permintaan Pending -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Permintaan Pending</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $pending_requests ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-fw fa-hourglass-start fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Permintaan Dikonfirmasi (Approved) -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Permintaan Dikonfirmasi</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $approved_requests ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-fw fa-check-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Permintaan Ditolak -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Permintaan Ditolak</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $rejected_requests ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-fw fa-times-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
