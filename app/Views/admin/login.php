<!DOCTYPE html>
<html lang="en">

<!-- Mirrored from themes.potenzaglobalsolutions.com/html/webmin-bootstrap-4-angular-12-admin-dashboard-template/html/login.html by HTTrack Website Copier/3.x [XR&CO'2014], Mon, 09 Dec 2024 04:58:41 GMT -->
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="keywords" content="HTML5 Template" />
<meta name="description" content="Webmin - Bootstrap 5 & Angular 5 Admin Dashboard Template" />
<meta name="author" content="potenzaglobalsolutions.com" />
<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
<title>Webmin - Bootstrap 5 & Angular 5 Admin Dashboard Template</title>

<!-- Favicon -->
<link rel="shortcut icon" href="<?= base_url(); ?>/images/favicon.ico" />

<!-- Font -->
<link  rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:200,300,300i,400,400i,500,500i,600,600i,700,700i,800,800i,900">

<!-- css -->
<link rel="stylesheet" type="text/css" href="<?= base_url(); ?>assets/css/style.css" />

</head>

<body>

  <div class="wrapper">

    <!--=================================
    preloader -->
    <div id="pre-loader">
      <img src="<?= base_url(); ?>assets/images/pre-loader/loader-01.svg" alt="">
    </div>
    <!--=================================
    preloader -->

    <!--=================================
    login-->
    <section class="height-100vh d-flex align-items-center page-section-ptb login" style="background-image: url(<?= base_url(); ?>assets/images/login-bg.jpg);" >
      <div class="container">
        <div class="row justify-content-center g-0 vertical-align">
     <div class="col-lg-4 col-md-6 login-fancy-bg bg">
    <div class="login-fancy">

        <div class="d-flex align-items-center mb-20">
            <img src="<?= base_url(); ?>assets/images/newlogo.jpeg" alt="Logo" 
                 style="height: 40px; width: auto; margin-right: 10px;">
            <h3 class="text-white mb-0">Maa Jhadakhandi Estcon</h3>
        </div>

        <p class="mb-20 text-white"><br><br></p>

    </div>
</div>

          <div class="col-lg-4 col-md-6 bg-white">
            <div class="login-fancy pb-40 clearfix">
                <form action="<?=base_url();?>/admin/login" method="post" >
              <h3 class="mb-30">Sign In To Admin</h3>
              <div class="section-field mb-20">
                <label class="mb-10" for="name">User name* </label>
                <input id="name" class="web form-control" type="text" value="<?= set_value('username') ?>" placeholder="User name" name="username">
              </div>
              <div class="section-field mb-20">
                <label class="mb-10" for="Password">Password* </label>
                <input id="Password" class="Password form-control" type="password" value="<?= set_value('password') ?>" placeholder="Password" name="password">
              </div>
              <div class="section-field">
                <?php if(session()->getFlashdata('msg')):?>
                                                <div class="alert alert-warning">
                                                <?= session()->getFlashdata('msg') ?>
                                                </div>
                                            <?php endif;?>
              </div>
              <button type="submit" class="button">
                <span>Log in</span>
                <i class="fa fa-check"></i>
              </button>
              </form>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!--=================================
    login-->
  </div>

  <!--=================================
   jquery -->

  <!-- jquery -->
  <script src="<?= base_url(); ?>assets/js/jquery-3.6.0.min.js"></script>

  <!-- plugins-jquery -->
  <script src="<?= base_url(); ?>assets/js/plugins-jquery.js"></script>

  <!-- plugin_path -->
  <script>var plugin_path = '<?= base_url(); ?>js/index.html';</script>

  <!-- chart -->
  <script src="<?= base_url(); ?>assets/js/chart-init.js"></script>

  <!-- calendar -->
  <script src="<?= base_url(); ?>assets/js/calendar.init.js"></script>

  <!-- charts sparkline -->
  <script src="<?= base_url(); ?>assets/js/sparkline.init.js"></script>

  <!-- charts morris -->
  <script src="<?= base_url(); ?>assets/js/morris.init.js"></script>

  <!-- datepicker -->
  <script src="<?= base_url(); ?>assets/js/datepicker.js"></script>

  <!-- sweetalert2 -->
  <script src="<?= base_url(); ?>assets/js/sweetalert2.js"></script>

  <!-- toastr -->
  <script src="<?= base_url(); ?>assets/js/toastr.js"></script>

  <!-- validation -->
  <script src="<?= base_url(); ?>assets/js/validation.js"></script>

  <!-- lobilist -->
  <script src="<?= base_url(); ?>assets/js/lobilist.js"></script>

  <!-- custom -->
  <script src="<?= base_url(); ?>assets/js/custom.js"></script>

</body>

<!-- Mirrored from themes.potenzaglobalsolutions.com/html/webmin-bootstrap-4-angular-12-admin-dashboard-template/html/login.html by HTTrack Website Copier/3.x [XR&CO'2014], Mon, 09 Dec 2024 04:58:47 GMT -->
</html>
