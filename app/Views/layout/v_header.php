<body class="hold-transition skin-blue sidebar-mini">
    <!-- Site wrapper -->
    <div class="wrapper">

        <header class="main-header">
            <!-- Logo -->
            <a href="<?= base_url('home') ?>" class="logo" style="background-color: #002266;">
                <!-- mini logo for sidebar mini 50x50 pixels -->
                <span class="logo-mini"><b>B</b>LG</span>
                <!-- logo for regular state and mobile devices -->
                <span class="logo-lg"><b>E-Arsip</b> BULOG</span>
            </a>

            <!-- Header Navbar: style can be found in header.less -->
            <nav class="navbar navbar-static-top" style="background-color: #003399;">
                <!-- Sidebar toggle button-->
                <a href="#" class="sidebar-toggle" data-toggle="push-menu" role="button">
                    <span class="sr-only">Toggle navigation</span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </a>

                <div class="navbar-custom-menu">
                    <ul class="nav navbar-nav">
                        <!-- User Account: style can be found in dropdown.less -->
                        <li class="dropdown user user-menu">
                            <a href="#" class="dropdown-toggle" data-toggle="dropdown" style="color: #ffcc00;">
                                <img src="<?= base_url('foto/' . session()->get('foto')) ?>" class="user-image" alt="User Image" style="border: 1px solid #ffcc00;">
                                <span class="hidden-xs" style="font-weight: bold;"><?= session()->get('nama_user') ?></span>
                            </a>
                            <ul class="dropdown-menu" style="border: 1px solid #003399; box-shadow: 0 5px 15px rgba(0,0,0,0.2);">
                                <!-- User image -->
                                <li class="user-header" style="background-color: #003399;">
                                    <img src="<?= base_url('foto/' . session()->get('foto')) ?>" class="img-circle" alt="User Image" style="border: 3px solid #ffcc00;">
                                    <p style="color: white;">
                                        <?= session()->get('nama_user') ?>
                                        <small style="color: #ffcc00;">
                                            <?php if (session()->get('level') == 1) {
                                                echo 'Super Admin';
                                            } else if (session()->get('level') == 2) {
                                                echo 'Admin';
                                            } else {
                                                echo 'User / Staff';
                                            } ?>
                                        </small>
                                    </p>
                                </li>
                                <!-- Menu Footer-->
                                <li class="user-footer" style="background-color: #f4f4f4;">
                                    <div class="pull-left">
                                        <a href="#" class="btn btn-default btn-flat" style="border-radius: 4px;"><i class="fa fa-user"></i> Profile</a>
                                    </div>
                                    <div class="pull-right">
                                        <a href="<?= base_url('auth/logout') ?>" class="btn btn-danger btn-flat" style="background-color: #cc0000; border-radius: 4px;">
                                            <i class="fa fa-sign-out"></i> Sign Out
                                        </a>
                                    </div>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </nav>
        </header>