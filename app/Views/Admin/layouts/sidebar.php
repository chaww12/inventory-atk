<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
    <!-- Title SI INVENTORY ATK -->
    <div class="sidebar-heading text-center text-white my-4">
        <h5>Sistem Informasi Inventory</h5>
    </div>

    <!-- Subtitle ADMIN -->
    <div class="sidebar-heading text-center text-white mb-4">
        <h6>ADMIN</h6>
    </div>

    <!-- Admin Dashboard -->
    <li class="nav-item <?= (uri_string() == 'adminDashboard') ? 'active' : '' ?>">
        <a class="nav-link" href="<?= base_url('adminDashboard') ?>">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Admin Dashboard</span>
        </a>
        <hr class="sidebar-divider">
    </li>

    <!-- Segmen: Barang -->
    <div class="sidebar-heading text-white">
        Barang
    </div>

    <li class="nav-item <?= (uri_string() == 'admin/barang') ? 'active' : '' ?>">
        <a class="nav-link" href="<?= base_url('/admin/barang') ?>">
            <i class="fas fa-fw fa-box"></i>
            <span>Barang</span>
        </a>
        <hr class="sidebar-divider">
    </li>

    <li class="nav-item <?= (uri_string() == 'admin/kategori') ? 'active' : '' ?>">
        <a class="nav-link" href="<?= base_url('/admin/kategori') ?>">
            <i class="fas fa-fw fa-tags"></i>
            <span>Kategori</span>
        </a>
        <hr class="sidebar-divider">
    </li>

    <li class="nav-item <?= (uri_string() == 'admin/unit') ? 'active' : '' ?>">
        <a class="nav-link" href="<?= base_url('/admin/unit') ?>">
            <i class="fas fa-fw fa-cogs"></i>
            <span>Unit</span>
        </a>
        <hr class="sidebar-divider">
    </li>

    <li class="nav-item <?= (uri_string() == 'admin/supplier' || strpos(uri_string(), 'admin/supplier') === 0) ? 'active' : '' ?>">
        <a class="nav-link" href="<?= base_url('/admin/supplier') ?>">
            <i class="fas fa-fw fa-truck"></i>
            <span>Supplier</span>
        </a>
        <hr class="sidebar-divider">
    </li>

    <!-- Segmen: Stok dan Permintaan -->
    <div class="sidebar-heading text-white">
        Stok dan Permintaan
    </div>

    <li class="nav-item <?= (uri_string() == 'admin/barangmasuk') ? 'active' : '' ?>">
        <a class="nav-link" href="<?= base_url('/admin/barangmasuk') ?>">
            <i class="fas fa-fw fa-rocket"></i>
            <span>Barang Masuk</span>
        </a>
        <hr class="sidebar-divider">
    </li>

    <li class="nav-item <?= (uri_string() == 'admin/permintaan') ? 'active' : '' ?>">
        <a class="nav-link" href="<?= base_url('/admin/permintaan') ?>">
            <i class="fas fa-fw fa-archive"></i>
            <span>Permintaan Barang</span>
        </a>
        <hr class="sidebar-divider">
    </li>

    <!-- Segmen: Laporan -->
    <div class="sidebar-heading text-white">
        Laporan
    </div>

    <li class="nav-item <?= (uri_string() == 'admin/laporan') ? 'active' : '' ?>">
        <a class="nav-link" href="#" data-toggle="collapse" data-target="#laporanMenu" aria-expanded="true" aria-controls="laporanMenu">
            <i class="fas fa-fw fa-chart-bar"></i>
            <span>Laporan</span>
        </a>
        <div id="laporanMenu" class="collapse <?= (uri_string() == 'admin/laporan' || strpos(uri_string(), 'admin/laporan') !== false) ? 'show' : '' ?>" aria-labelledby="headingLaporan" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item <?= (uri_string() == 'admin/laporan/barangmasuk') ? 'active' : '' ?>" href="<?= base_url('/admin/laporan/barangmasuk') ?>">Laporan Barang Masuk</a>
                <a class="collapse-item <?= (uri_string() == 'admin/laporan/barangkeluar') ? 'active' : '' ?>" href="<?= base_url('/admin/laporan/barangkeluar') ?>">Laporan Barang Keluar</a>
            </div>
        </div>
        <hr class="sidebar-divider">
    </li>

</ul>
