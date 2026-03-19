<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Login | E-Arsip BULOG</title>
    <!-- Favicon - Building Icon -->
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 512 512'%3E%3Crect width='512' height='512' rx='64' fill='%23003399'/%3E%3Cpath d='M432 448V128l-80-64-80 64-80-64-80 64v320h320z' fill='%23ffffff'/%3E%3Crect x='152' y='160' width='48' height='48' rx='4' fill='%23ffcc00'/%3E%3Crect x='232' y='160' width='48' height='48' rx='4' fill='%23ffcc00'/%3E%3Crect x='312' y='160' width='48' height='48' rx='4' fill='%23ffcc00'/%3E%3Crect x='152' y='240' width='48' height='48' rx='4' fill='%23ffcc00'/%3E%3Crect x='232' y='240' width='48' height='48' rx='4' fill='%23ffcc00'/%3E%3Crect x='312' y='240' width='48' height='48' rx='4' fill='%23ffcc00'/%3E%3Crect x='152' y='320' width='48' height='48' rx='4' fill='%23ffcc00'/%3E%3Crect x='232' y='320' width='48' height='48' rx='4' fill='%23ffcc00'/%3E%3Crect x='312' y='320' width='48' height='48' rx='4' fill='%23ffcc00'/%3E%3Cpath d='M216 448v-80h80v80' fill='%23002266'/%3E%3C/svg%3E">
    <!-- Tell the browser to be responsive to screen width -->
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <!-- Bootstrap 3.3.7 -->
    <link rel="stylesheet" href="<?= base_url() ?>/template/bower_components/bootstrap/dist/css/bootstrap.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="<?= base_url() ?>/template/bower_components/font-awesome/css/font-awesome.min.css">
    <!-- Ionicons -->
    <link rel="stylesheet" href="<?= base_url() ?>/template/bower_components/Ionicons/css/ionicons.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="<?= base_url() ?>/template/dist/css/AdminLTE.min.css">
    <!-- iCheck -->
    <link rel="stylesheet" href="<?= base_url() ?>/template/plugins/iCheck/square/blue.css">

    <!-- Google Font -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">

    <style>
        .login-page {
            /* Ganti 'background_bulog.jpg' dengan nama file gambar Anda di folder public */
            background-image: linear-gradient(rgba(0, 51, 153, 0.8), rgba(0, 51, 153, 0.8)), url('<?= base_url('background_bulog.jpg') ?>');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
        }

        .login-box {
            margin: 0;
            width: 400px;
        }

        .login-logo b {
            color: #ffffff;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        }

        .login-logo a {
            color: #ffcc00 !important; /* Warna Kuning Khas Bulog */
            font-size: 35px;
        }

        .login-box-body {
            background: rgba(255, 255, 255, 0.95);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
            border-top: 5px solid #003399;
        }

        .btn-bulog {
            background-color: #003399;
            color: white;
            border-radius: 5px;
            transition: all 0.3s;
        }

        .btn-bulog:hover {
            background-color: #002266;
            color: #ffcc00;
            transform: translateY(-2px);
        }

        .login-box-msg {
            font-weight: 600;
            color: #333;
        }
        
        .footer-bulog {
            margin-top: 20px;
            text-align: center;
            color: white;
            font-size: 12px;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.5);
        }
    </style>
</head>

<body class="hold-transition login-page">
    <div class="login-box">
        <div class="login-logo">
            <a href="#"><b>E-Arsip</b> BULOG</a>
            <p style="color: white; font-size: 16px; margin-top: -10px;">Kantor Cabang Langsa</p>
        </div>
        <!-- /.login-logo -->
        <div class="login-box-body">
            <div class="text-center" style="margin-bottom: 20px;">
                <i class="fa fa-university fa-3x" style="color: #003399;"></i>
            </div>
            <p class="login-box-msg">Sistem Informasi Manajemen Arsip</p>
            
            <?php
            $errors = session()->getFlashdata('errors');
            if (!empty($errors)) { ?>
                <div class="alert alert-danger alert-dismissible">
                    <ul>
                        <?php foreach ($errors as $key => $value) { ?>
                            <li><?= esc($value) ?></li>
                        <?php } ?>
                    </ul>
                </div>
            <?php } ?>

            <?php
            if (session()->getFlashdata('pesan')) {
                echo '<div class="alert alert-danger alert-dismissible">';
                echo session()->getFlashdata('pesan');
                echo '</div>';
            } ?>

            <?php echo form_open('auth/login') ?>
            <div class="form-group has-feedback">
                <input type="email" name="email" class="form-control" placeholder="Email / Username" required>
                <span class="glyphicon glyphicon-envelope form-control-feedback"></span>
            </div>

            <div class="form-group has-feedback">
                <input type="password" name="password" class="form-control" placeholder="Password" required>
                <span class="glyphicon glyphicon-lock form-control-feedback"></span>
            </div>
            
            <div class="row">
                <div class="col-xs-12">
                    <button type="submit" class="btn btn-bulog btn-block btn-flat btn-lg">
                        <i class="fa fa-sign-in"></i> Masuk ke Sistem
                    </button>
                </div>
            </div>
            <?php echo form_close() ?>

        </div>
        <!-- /.login-box-body -->
        <div class="footer-bulog">
            &copy; <?= date('Y') ?> Perum BULOG Cabang Langsa. All Rights Reserved.
        </div>
    </div>
    <!-- /.login-box -->

    <!-- jQuery 3 -->
    <script src="<?= base_url() ?>/template/bower_components/jquery/dist/jquery.min.js"></script>
    <!-- Bootstrap 3.3.7 -->
    <script src="<?= base_url() ?>/template/bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
</body>

</html>