<nav class="mt-2">
    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">

        <li class="nav-item">
            <a href="{{ route('dashboard') }}" class="nav-link">
                <i class="nav-icon fas fa-home"></i>
                <p>Dashboard</p>
            </a>
        </li>
        <li class="nav-item">
            <a href="#" class="nav-link">
                <i class="nav-icon fas fa-table"></i>
                <p>
                    Menu Utama
                    <i class="fas fa-angle-left right"></i>
                </p>
            </a>
            <ul class="nav nav-treeview">
                <li class="nav-item">
                    <a href="{{ route('pelanggan.index') }}" class="nav-link">
                        <i class="far fa-circle nav-icon"></i>
                        <p>Pelanggan</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('produk.index') }}" class="nav-link">
                        <i class="far fa-circle nav-icon"></i>
                        <p>Produk</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('detailpenjualan.index') }}" class="nav-link">
                        <i class="far fa-circle nav-icon"></i>
                        <p>DetailPenjualan</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('penjualan.index') }}" class="nav-link">
                        <i class="far fa-circle nav-icon"></i>
                        <p>Penjualan</p>
                    </a>
                </li>
                     <li class="nav-item">
                    <a href="{{ route('transaksi.index') }}" class="nav-link">
                        <i class="far fa-circle nav-icon"></i>
                        <p>Transaksi</p>
                    </a>
                </li>
                      <li class="nav-item">
                    <a href="{{ route('admin.index') }}" class="nav-link">
                        <i class="far fa-circle nav-icon"></i>
                        <p>Admin</p>
                    </a>
                </li>
            </ul>
        </li>
        <li class="nav-item">
            <a href="#" class="nav-link">
                <i class="nav-icon fas fa-search"></i>
                <p>
                    Setting
                    <i class="fas fa-angle-left right"></i>
                </p>
            </a>
            <ul class="nav nav-treeview">
                <li class="nav-item">
                   <a href="{{ route('profile') }}" class="nav-link">
                     <i class="nav-icon fas fa-user"></i>
                     <p>Profil</p>
                   </a>
                </li>
                <li class="nav-item">
                   <form id="logout-form" action="{{ route('logout') }}" method="POST">
                     @csrf
                    <button type="submit" class="nav-link btn btn-link text-start p-0" style="color: #fff;">
                    <i class="far fa-circle nav-icon"></i>
                    <p>Logout</p>
                    </button>
                    </form>
                </li>
            </ul>
        </li>
    </ul>
</nav>
<style>
.main-sidebar {
    background: linear-gradient(180deg, #1e3a8a, #3b82f6); /* biru gelap ke biru cerah */
    color: #10363b;
    font-family: 'Inter', sans-serif;
}
.nav-sidebar .nav-link {
    color: #03aecc;
    font-weight: 500;
    transition: all 0.3s;
}
.nav-sidebar .nav-link.active {
    background-color: #60a5fa;
    color: #07ff13;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.2);
}
.nav-sidebar .nav-link:hover {
    background-color: rgba(255, 255, 255, 0.1);
    color: #00ff0d;
    transform: translateX(4px);
}
.nav-treeview {
    background-color: rgba(255, 255, 255, 0.05);
    border-left: 3px solid #93c5fd;
}
.nav-sidebar .nav-icon {
    color: #087bff;
    transition: all 0.3s;
}
.nav-sidebar .nav-link:hover .nav-icon {
    color:  #c8ff00;
}
.nav-sidebar .btn-link {
    color: #00ff55;
    text-align: left;
    width: 100%;
    padding-left: 1rem;
}
.nav-sidebar .btn-link:hover {
    color: #00ccff;
}
</style>
