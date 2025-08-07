<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
    <!-- Title SI INVENTORY ATK -->
    <div class="sidebar-heading text-center text-white my-4">
        <h2>Sistem Informasi Inventory</h2>
    </div>

    <!-- Subtitle ADMIN -->
    <div class="sidebar-heading text-center text-white mb-4">
        <h5>ADMIN</h5>
    </div>

    <!-- Admin Dashboard -->
    <li class="nav-item <?= (uri_string() == 'adminDashboard') ? 'active' : '' ?>">
        <a class="nav-link" href="<?= base_url('adminDashboard') ?>">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Admin Dashboard</span>
        </a>
        <hr class="sidebar-divider">
    </li>

    <!-- Barang -->
    <li class="nav-item <?= (uri_string() == 'admin/barang') ? 'active' : '' ?>">
        <a class="nav-link" href="<?= base_url('/admin/barang') ?>">
            <i class="fas fa-fw fa-box"></i>
            <span>Barang</span>
        </a>
        <hr class="sidebar-divider">
    </li>

    <!-- Kategori -->
    <li class="nav-item <?= (uri_string() == 'admin/kategori') ? 'active' : '' ?>">
        <a class="nav-link" href="<?= base_url('/admin/kategori') ?>">
            <i class="fas fa-fw fa-tags"></i>
            <span>Kategori</span>
        </a>
        <hr class="sidebar-divider">
    </li>

    <!-- Unit -->
    <li class="nav-item <?= (uri_string() == 'admin/unit') ? 'active' : '' ?>">
        <a class="nav-link" href="<?= base_url('/admin/unit') ?>">
            <i class="fas fa-fw fa-cogs"></i>
            <span>Unit</span>
        </a>
        <hr class="sidebar-divider">
    </li>

    <!-- Supplier -->
    <li class="nav-item <?= (uri_string() == 'admin/supplier' || strpos(uri_string(), 'admin/supplier') === 0) ? 'active' : '' ?>">
        <a class="nav-link" href="<?= base_url('/admin/supplier') ?>">
            <i class="fas fa-fw fa-truck"></i>
            <span>Supplier</span>
        </a>
        <hr class="sidebar-divider">
    </li>

    <!-- Barang Masuk -->
    <li class="nav-item <?= (uri_string() == 'admin/barangmasuk') ? 'active' : '' ?>">
        <a class="nav-link" href="<?= base_url('/admin/barangmasuk') ?>">
            <i class="fas fa-fw fa-rocket"></i>
            <span>Barang Masuk</span>
        </a>
        <hr class="sidebar-divider">
    </li>

</ul>
