<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
    <!-- Title SI INVENTORY ATK -->
            <div class="text-center mb-4 mt-5">
              <img src="<?= base_url('image/logo.png') ?>" alt="Logo" style="max-width: 200px;">
            </div>

    <!-- Subtitle ADMIN -->
    <div class="sidebar-heading text-center text-white mb-4">
        <h6>ADMIN</h6>
    </div>

    <!-- Admin Dashboard -->
    <li class="nav-item <?= (uri_string() == 'admin/dashboard') ? 'active' : '' ?>">
        <a class="nav-link" href="<?= base_url('admin/dashboard') ?>">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Admin Dashboard</span>
        </a>
        <hr class="sidebar-divider mt-0 mb-1">
    </li>

    <!-- Segmen: Barang -->
    <div class="sidebar-heading text-white">
        Barang
    </div>

    <!-- Barang -->
    <li class="nav-item <?= (uri_string() == 'admin/barang' || uri_string() == 'admin/kategori' || uri_string() == 'admin/unit') ? 'active' : '' ?>">
        <a class="nav-link" href="#" data-toggle="collapse" data-target="#barangSubMenu" aria-expanded="true" aria-controls="barangSubMenu">
            <i class="fas fa-fw fa-box"></i>
            <span>Barang</span>
        </a>
        <div id="barangSubMenu" class="collapse <?= (uri_string() == 'admin/barang' || uri_string() == 'admin/kategori' || uri_string() == 'admin/unit') ? 'show' : '' ?>" aria-labelledby="headingBarang" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item <?= (uri_string() == 'admin/barang') ? 'active' : '' ?>" href="<?= base_url('/admin/barang') ?>">Barang</a>
                <a class="collapse-item <?= (uri_string() == 'admin/kategori') ? 'active' : '' ?>" href="<?= base_url('/admin/kategori') ?>">Kategori</a>
                <a class="collapse-item <?= (uri_string() == 'admin/unit') ? 'active' : '' ?>" href="<?= base_url('/admin/unit') ?>">Unit</a>
            </div>
        </div>
        <hr class="sidebar-divider mt-0 mb-1">
    </li>

    <!-- Segmen: Supplier -->
    <div class="sidebar-heading text-white">
        Supplier
    </div>

    <li class="nav-item <?= (uri_string() == 'admin/supplier') ? 'active' : '' ?>">
        <a class="nav-link" href="<?= base_url('/admin/supplier') ?>">
            <i class="fas fa-fw fa-truck"></i>
            <span>Supplier</span>
        </a>
        <hr class="sidebar-divider mt-0 mb-1">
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
        <hr class="sidebar-divider mt-0 mb-1">
    </li>

    <li class="nav-item <?= (uri_string() == 'admin/permintaan') ? 'active' : '' ?>">
        <a class="nav-link" href="<?= base_url('/admin/permintaan') ?>">
            <i class="fas fa-fw fa-archive"></i>
            <span>Permintaan Barang</span>
        </a>
        <hr class="sidebar-divider mt-0 mb-1">
    </li>

    <!-- Segmen: Laporan -->
    <div class="sidebar-heading text-white">
        Laporan
    </div>

    <li class="nav-item <?= (uri_string() == 'admin/laporan/barangmasuk') ? 'active' : '' ?>">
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
        <hr class="sidebar-divider mt-0 mb-1">
    </li>

    <!-- Segmen: Manajemen User -->
    <div class="sidebar-heading text-white">
        Manajemen User
    </div>

    <li class="nav-item <?= (uri_string() == 'admin/users') ? 'active' : '' ?>">
        <a class="nav-link" href="<?= base_url('/admin/users') ?>">
            <i class="fas fa-fw fa-users"></i>
            <span>Manajemen User</span>
        </a>
        <hr class="sidebar-divider mt-0 mb-1">
    </li>

</ul>
