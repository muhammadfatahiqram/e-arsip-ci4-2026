<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>e-Arsip | BULOG Langsa</title>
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
  <!-- DataTables -->
  <link rel="stylesheet" href="<?= base_url() ?>/template/bower_components/datatables.net-bs/css/dataTables.bootstrap.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="<?= base_url() ?>/template/dist/css/AdminLTE.min.css">
  <!-- AdminLTE Skins. Choose a skin from the css/skins
       folder instead of downloading all of them to reduce the load. -->
  <link rel="stylesheet" href="<?= base_url() ?>/template/dist/css/skins/_all-skins.min.css">

  <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
  <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
  <!--[if lt IE 9]>
  <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
  <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
  <![endif]-->

  <!-- Google Font -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">

  <link rel="stylesheet" href="<?= base_url() ?>/template/bower_components/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css">
  <script src="<?= base_url() ?>/chart/dist/Chart.min.js"></script>

  <style>
    /* Bulog Global Branding */
    .main-sidebar { background-color: #001a4d !important; }
    .sidebar-menu > li.header { background: #001133; color: #ffffff !important; letter-spacing: 1px; font-weight: bold; }
    .sidebar-menu > li > a { border-left: 4px solid transparent; color: #b8c7ce; }
    .sidebar-menu > li:hover > a, .sidebar-menu > li.active > a {
        color: #ffcc00 !important;
        background: #002266 !important;
        border-left-color: #ffcc00 !important;
    }
    .sidebar-menu .treeview-menu { background: #001133 !important; }
    .sidebar-menu .treeview-menu > li > a { color: #8aa4af; padding-left: 20px; border-left: 3px solid transparent; }
    .sidebar-menu .treeview-menu > li > a:hover, .sidebar-menu .treeview-menu > li.active > a { 
        color: #ffcc00 !important; 
        background: rgba(255, 204, 0, 0.1) !important;
        border-left-color: #ffcc00 !important;
    }

    /* Skin & Logo Tweaks */
    .skin-blue .main-header .navbar { background-color: #003399 !important; }
    .skin-blue .main-header .logo { background-color: #002266 !important; color: #ffcc00 !important; font-weight: bold; }
    .skin-blue .main-header .logo:hover { background-color: #001a4d !important; }
    
    /* Box & UI Components */
    .box.box-solid.box-primary > .box-header { background: #003399 !important; color: #ffffff !important; }
    .box.box-primary { border-top-color: #003399 !important; }
    .box-header .box-title { font-weight: bold; }
    
    /* Buttons */
    .btn-primary { background-color: #003399 !important; border-color: #002266 !important; }
    .btn-primary:hover { background-color: #002266 !important; }
    .btn-danger { background-color: #cc0000 !important; }
    .btn-warning, .bg-yellow, .bg-orange { background-color: #ffcc00 !important; color: #003399 !important; border-color: #e6b800 !important; font-weight: bold; }
    .btn-warning:hover, .bg-yellow:hover, .bg-orange:hover { background-color: #e6b800 !important; color: #002266 !important; }
    
    /* Pagination & Interactive Elements */
    .pagination > .active > a { background-color: #003399 !important; border-color: #003399 !important; }
    .table thead th { background-color: #f4f4f4; color: #003399; }
    
    /* Content Header */
    .content-header > h1 { font-weight: bold; color: #003399; }
    .breadcrumb > li > a { color: #003399; }
  </style>
</head>