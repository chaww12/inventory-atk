<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
    <!-- Title SI INVENTORY ATK -->
            <div class="text-center mb-4 mt-5">
              <img src="<?= base_url('image/logo.png') ?>" alt="Logo" style="max-width: 200px;">
            </div>

    <!-- Subtitle STAFF -->
    <div class="sidebar-heading text-center text-white mb-4">
        <h6>Staff</h6>
    </div>

    <!-- Staff Dashboard -->
    <li class="nav-item <?= (uri_string() == 'staffDashboard') ? 'active' : '' ?>">
        <a class="nav-link" href="<?= base_url('staffDashboard') ?>">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Staff Dashboard</span>
        </a>
        <hr class="sidebar-divider mt-0 mb-1">
    </li>

    <!-- Segmen: Barang -->
    <div class="sidebar-heading text-white">
        Barang
    </div>

    <!-- Barang -->
    <li class="nav-item <?= (uri_string() == 'staff/barang') ? 'active' : '' ?>">
        <a class="nav-link" href="<?= base_url('staff/barang') ?>">
            <i class="fas fa-fw fa-box"></i>
            <span>Barang</span>
        </a>
        <hr class="sidebar-divider mt-0 mb-1">
    </li>

    <!-- Segmen: Stok dan Permintaan -->
    <div class="sidebar-heading text-white">
        Stok dan Permintaan
    </div>

    <li class="nav-item <?= (uri_string() == 'staff/permintaan') ? 'active' : '' ?>">
        <a class="nav-link" href="<?= base_url('staff/permintaan') ?>">
            <i class="fas fa-fw fa-archive"></i>
            <span>Permintaan Barang</span>
        </a>
        <hr class="sidebar-divider mt-0 mb-1">
    </li>

</ul>
