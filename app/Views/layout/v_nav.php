<!-- Left side column. contains the sidebar -->
<aside class="main-sidebar">
    <!-- sidebar: style can be found in sidebar.less -->
    <section class="sidebar">
        <!-- Sidebar user panel -->
        <div class="user-panel">
            <div class="pull-left image">
                <img src="<?= base_url('foto/' . session()->get('foto')) ?>" class="img-circle" alt="User Image" style="border: 1px solid #ffcc00;">
            </div>
            <div class="pull-left info">
                <p style="color: white;"><?= session()->get('nama_user') ?></p>
                <a href="#"><i class="fa fa-circle text-success"></i> 
                    <?php if (session()->get('level') == 1) {
                        echo 'Super Admin';
                    } else if (session()->get('level') == 2) {
                        echo 'Admin';
                    } else {
                        echo 'User / Staff';
                    } ?>
                </a>
            </div>
        </div>

        <!-- SIDEBAR MENU -->
        <ul class="sidebar-menu" data-widget="tree">
            <li class="header">NAVIGASI UTAMA</li>

            <!-- DASHBOARD -->
            <li class="<?= (uri_string() == 'home') ? 'active' : '' ?>">
                <a href="<?= base_url('home') ?>">
                    <i class="fa fa-dashboard" style="color: #ffcc00;"></i> <span>Dashboard</span>
                </a>
            </li>

            <!-- SEARCH -->
            <li class="<?= (uri_string() == 'Cari') ? 'active' : '' ?>">
                <a href="<?= base_url('Cari') ?>">
                    <i class="fa fa-search" style="color: #ffcc00;"></i> <span>Pencarian Arsip</span>
                </a>
            </li>

            <!-- SURAT / ARSIP (SEMUA LEVEL) -->
            <li class="treeview <?= (strpos(uri_string(), 'file') !== false) ? 'active' : '' ?>">
                <a href="#">
                    <i class="fa fa-folder-open" style="color: #ffcc00;"></i> <span>Manajemen Arsip</span>
                    <span class="pull-right-container">
                        <i class="fa fa-angle-left pull-right"></i>
                    </span>
                </a>
                <ul class="treeview-menu">
                    <li class="<?= (uri_string() == 'file') ? 'active' : '' ?>">
                        <a href="<?= base_url('file') ?>"><i class="fa fa-database"></i> Semua Dokumen</a>
                    </li>
                    <li class="<?= (urldecode(uri_string()) == 'file/kategori/Surat Masuk') ? 'active' : '' ?>">
                        <a href="<?= base_url('file/kategori/' . 'Surat Masuk') ?>"><i class="fa fa-envelope-o"></i> Surat Masuk</a>
                    </li>
                    <li class="<?= (urldecode(uri_string()) == 'file/kategori/Surat Keluar') ? 'active' : '' ?>">
                        <a href="<?= base_url('file/kategori/' . 'Surat Keluar') ?>"><i class="fa fa-send-o"></i> Surat Keluar</a>
                    </li>
                </ul>
            </li>

            <!-- DATA MASTER (SUPER ADMIN & ADMIN) -->
            <?php if (session()->get('level') == 1 || session()->get('level') == 2) { ?>
                <li class="header">DATA MASTER</li>
                
                <li class="<?= (uri_string() == 'kategori') ? 'active' : '' ?>">
                    <a href="<?= base_url('kategori') ?>">
                        <i class="fa fa-tags" style="color: #ffcc00;"></i> <span>Kategori Arsip</span>
                    </a>
                </li>
                
                <li class="<?= (uri_string() == 'dep') ? 'active' : '' ?>">
                    <a href="<?= base_url('dep') ?>">
                        <i class="fa fa-building-o" style="color: #ffcc00;"></i> <span>Instansi / Unit</span>
                    </a>
                </li>
            <?php } ?>

            <!-- SETTINGS (SUPER ADMIN ONLY) -->
            <?php if (session()->get('level') == 1) { ?>
                <li class="header">SISTEM</li>
                <li class="<?= (uri_string() == 'user') ? 'active' : '' ?>">
                    <a href="<?= base_url('user') ?>">
                        <i class="fa fa-users" style="color: #ffcc00;"></i> <span>Manajemen User</span>
                    </a>
                </li>
            <?php } ?>

            <li>
                <a href="<?= base_url('auth/logout') ?>">
                    <i class="fa fa-sign-out text-danger"></i> <span>Keluar</span>
                </a>
            </li>
        </ul>
    </section>
</aside>

<div class="content-wrapper">
    <section class="content-header">
        <h1>
            E-Arsip <small>Perum BULOG Cabang Langsa</small>
        </h1>
        <ol class="breadcrumb">
            <li><a href="<?= base_url('home') ?>"><i class="fa fa-dashboard"></i> Home</a></li>
            <li class="active"><?= $title ?></li>
        </ol>
    </section>
    <section class="content">