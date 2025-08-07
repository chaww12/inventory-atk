<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
    <!-- Admin Dashboard -->
    <li class="nav-item <?= (uri_string() == 'adminDashboard') ? 'active' : '' ?>">
        <a class="nav-link" href="<?= base_url('adminDashboard') ?>">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Admin Dashboard</span>
        </a>
    </li>

    <!-- Barang -->
    <li class="nav-item <?= (uri_string() == 'barang') ? 'active' : '' ?>">
        <a class="nav-link" href="<?= base_url('/barang') ?>">
            <i class="fas fa-fw fa-box"></i>
            <span>Barang</span>
        </a>
    </li>

    <!-- Supplier -->
    <li class="nav-item <?= (uri_string() == 'admin/supplier' || strpos(uri_string(), 'admin/supplier') === 0) ? 'active' : '' ?>">
        <a class="nav-link" href="<?= base_url('/admin/supplier') ?>">
            <i class="fas fa-fw fa-truck"></i>
            <span>Supplier</span>
        </a>
    </li>
</ul>
