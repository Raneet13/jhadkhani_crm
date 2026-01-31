<!DOCTYPE html>
<html lang="en">
<?php 
$this->db = db_connect();
foreach( $setting as $setting_data){ } ?>
<?php foreach( $singleuser as $user){ } ?>

<!-- Mirrored from themes.potenzaglobalsolutions.com/html/webmin-bootstrap-4-angular-12-admin-dashboard-template/html/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Mon, 09 Dec 2024 04:56:09 GMT -->
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="keywords" content="HTML5 Template" />
<meta name="description" content="Webmin - Bootstrap 5 & Angular 5 Admin Dashboard Template" />
<meta name="author" content="potenzaglobalsolutions.com" />
<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
<title>Webmin - Bootstrap 5 & Angular 5 Admin Dashboard Template</title>

<!-- Favicon -->
<link rel="shortcut icon" href="<?php echo base_url(); ?>assets/images/favicon.ico" />

<!-- Font -->
<link  rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:200,300,300i,400,400i,500,500i,600,600i,700,700i,800,800i,900">

<!-- UIkit CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/uikit@3.21.16/dist/css/uikit.min.css" />

<!-- UIkit JS -->
<script src="https://cdn.jsdelivr.net/npm/uikit@3.21.16/dist/js/uikit.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/uikit@3.21.16/dist/js/uikit-icons.min.js"></script>

<!-- css -->
<link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>assets/css/style.css" />


</head>

<body>

  <div class="wrapper">

    <!--=================================
    preloader -->
    <div id="pre-loader">
      <img src="<?php echo base_url(); ?>assets/images/pre-loader/loader-01.svg" alt="">
    </div>
    <!--=================================
    preloader -->

    <!--=================================
    header start-->

    <nav class="admin-header navbar navbar-default col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
      <!-- logo -->
      <div class="text-start navbar-brand-wrapper">
          
        <a class="navbar-brand brand-logo" href="#"><img src="<?php echo base_url(); ?>/uploads/<?= $setting_data->logo; ?>" alt="" ></a>
        <a class="navbar-brand brand-logo-mini" href="#"><img src="<?php echo base_url(); ?>assets/images/logo-icon-dark.png" alt=""></a>
      </div>
      <!-- Top bar left -->
      <ul class="nav navbar-nav me-auto">
        <li class="nav-item">
          <a id="button-toggle" class="button-toggle-nav inline-block ml-20 pull-left" href="javascript:void(0);"><i class="zmdi zmdi-menu ti-align-right"></i></a>
        </li>
       
      </ul>
      <!-- top bar right -->
      <ul class="nav navbar-nav ms-auto">
        <li class="nav-item fullscreen">
          <a id="btnFullscreen" href="#" class="nav-link" ><i class="ti-fullscreen"></i></a>
        </li>
        
        <li class="nav-item dropdown ">
          <a class="nav-link top-nav" data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="true" aria-expanded="true"> <i class=" ti-view-grid"></i> </a>
          <div class="dropdown-menu dropdown-menu-right dropdown-big">
            <div class="dropdown-header">
              <strong>Quick Links</strong>
            </div>
            <div class="dropdown-divider"></div>
            <div class="nav-grid">
              <a href="<?php echo base_url(); ?>/admin/Profile" class="nav-grid-item"><i class="ti-user text-primary"></i><h5>Profile</h5></a>
              <a href="<?php echo base_url(); ?>/admin/Setting" class="nav-grid-item"><i class="fa  fa-cog text-success"></i><h5>Setting</h5></a>
              <a href="<?php echo base_url(); ?>/admin/Dashboard" class="nav-grid-item"><i class="ti-dashboard text-warning"></i><h5>Dashboard</h5></a>
              <a href="<?php echo base_url(); ?>/admin/logout" class="nav-grid-item"><i class="fa fa-sign-out text-danger "></i><h5>Logout</h5></a>
            </div>
            
          </div>
        </li>
        <li class="nav-item dropdown mr-30">
          <a class="nav-link nav-pill user-avatar" data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="true" aria-expanded="false">
            <img src="<?php echo base_url(); ?>/uploads/<?= $user->profile_image; ?>" alt="avatar">
          </a>
          <div class="dropdown-menu dropdown-menu-right">
            <div class="dropdown-header">
              <h5 class="mt-0 mb-0"><?= $user->full_name; ?></h5>
              <span><?= $user->email; ?></span>
            </div>
            <div class="dropdown-divider"></div>
           
            <a class="dropdown-item" href="<?php echo base_url(); ?>/admin/Profile"><i class="text-warning ti-user"></i>Profile</a>
            
            <a class="dropdown-item" href="<?php echo base_url(); ?>/admin/Setting"><i class="text-info ti-settings"></i>Settings</a>
            <a class="dropdown-item" href="<?php echo base_url(); ?>/admin/logout"><i class="text-danger ti-unlock"></i>Logout</a>
          </div>
        </li>
      </ul>
    </nav>
    <!--=================================
    header End-->
       <div class="container-fluid">