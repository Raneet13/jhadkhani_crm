<?php include("header.php"); ?>
<?php include("sidebar.php"); ?>

<!--=================================
Wrapper -->
<div class="content-wrapper">
    <div class="uk-margin-bottom">
        <div class="uk-grid-small" uk-grid>
            <div class="uk-width-1-2@m">
                <h4 class="uk-heading-divider">Dashboard</h4>
            </div>
        </div>
    </div>
    <!-- Widgets -->
        <!-- <div class="row">-->
        <!--  <div class="col-xl-3 col-lg-6 col-md-6 mb-20">-->
        <!--    <div class="card card-statistics h-100">-->
        <!--      <div class="card-body">-->
        <!--        <div class="clearfix">-->
        <!--          <div class="float-start">-->
        <!--            <span class="text-danger">-->
        <!--              <i class="fa  fa-wrench highlight-icon" aria-hidden="true"></i>-->
        <!--            </span>-->
        <!--          </div>-->
        <!--          <div class="float-end text-end">-->
        <!--            <p class="card-text text-dark"><a href="<?php echo base_url(); ?>/admin/Vendor">Contractor</p></a>-->
        <!--            <h4><?= $total;?></h4>-->
        <!--          </div>-->
        <!--        </div>-->
        <!--        <p class="text-muted pt-3 mb-0 mt-2 border-top">-->
        <!--          <i class="fa fa-exclamation-circle me-1" aria-hidden="true"></i> 81% lower growth-->
        <!--        </p>-->
        <!--      </div>-->
        <!--    </div>-->
        <!--  </div>-->
        <!--  <div class="col-xl-3 col-lg-6 col-md-6 mb-20">-->
        <!--    <div class="card card-statistics h-100">-->
        <!--      <div class="card-body">-->
        <!--        <div class="clearfix">-->
        <!--          <div class="float-start">-->
        <!--            <span class="text-warning">-->
        <!--              <i class="fa fa-users highlight-icon" aria-hidden="true"></i>-->
        <!--            </span>-->
        <!--          </div>-->
        <!--          <div class="float-end text-end">-->
        <!--            <p class="card-text text-dark"> <a href="<?php echo base_url(); ?>/admin/Labour">Labour</p></a>-->
        <!--            <h4><?= $totals;?></h4>-->
        <!--          </div>-->
        <!--        </div>-->
        <!--        <p class="text-muted pt-3 mb-0 mt-2 border-top">-->
        <!--          <i class="fa fa-bookmark-o me-1" aria-hidden="true"></i> -->
        <!--        </p>-->
        <!--      </div>-->
        <!--    </div>-->
        <!--  </div>-->
        <!--  <div class="col-xl-3 col-lg-6 col-md-6 mb-20">-->
        <!--    <div class="card card-statistics h-100">-->
        <!--      <div class="card-body">-->
        <!--        <div class="clearfix">-->
        <!--          <div class="float-start">-->
        <!--            <span class="text-success">-->
        <!--              <i class="fa fa-briefcase highlight-icon" aria-hidden="true"></i>-->
        <!--            </span>-->
        <!--          </div>-->
        <!--          <div class="float-end text-end">-->
        <!--            <p class="card-text text-dark"><a href="<?php echo base_url(); ?>/admin/JobPost">Job Post</p></a>-->
        <!--            <h4><?= $totalss;?></h4>-->
        <!--          </div>-->
        <!--        </div>-->
        <!--        <p class="text-muted pt-3 mb-0 mt-2 border-top">-->
        <!--          <i class="fa fa-calendar me-1" aria-hidden="true"></i> Sales Per Week-->
        <!--        </p>-->
        <!--      </div>-->
        <!--    </div>-->
        <!--  </div>-->
        <!--  <div class="col-xl-3 col-lg-6 col-md-6 mb-20">-->
        <!--    <div class="card card-statistics h-100">-->
        <!--      <div class="card-body">-->
        <!--        <div class="clearfix">-->
        <!--          <div class="float-start">-->
        <!--            <span class="text-primary">-->
        <!--              <i class="fa fa-tags highlight-icon" aria-hidden="true"></i>-->
        <!--            </span>-->
        <!--          </div>-->
        <!--          <div class="float-end text-end">-->
        <!--            <p class="card-text text-dark"> <a href="<?php echo base_url(); ?>/admin/Category">Category</p></a>-->
        <!--            <h4><?= $category;?></h4>-->
        <!--          </div>-->
        <!--        </div>-->
        <!--        <p class="text-muted pt-3 mb-0 mt-2 border-top">-->
        <!--          <i class="fa fa-repeat me-1" aria-hidden="true"></i> Just Updated-->
        <!--        </p>-->
        <!--      </div>-->
        <!--    </div>-->
        <!--  </div>-->
        <!--</div>-->
    <!--<div class="uk-child-width-1-2@s uk-child-width-1-4@m uk-grid-small" uk-grid>-->
    <!--    <div>-->
    <!--         Widget -->
    <!--        <a href="<?php echo base_url(); ?>/admin/Vendor" class="uk-card uk-card-hover uk-card-default uk-card-body">-->
    <!--            <div class="uk-flex uk-flex-middle">-->
    <!--                <div class="uk-margin-right">-->
    <!--                    <span uk-icon="icon: users; ratio: 2"></span>-->
    <!--                </div>-->
    <!--                <div>-->
    <!--                    <h3 class="uk-card-title">Contractor</h3>-->
    <!--                </div>-->
    <!--            </div>-->
    <!--        </a>-->
    <!--         END Widget -->
    <!--    </div>-->
    <!--    <div>-->
    <!--         Widget -->
    <!--        class="uk-card uk-card-hover uk-card-default uk-card-body">-->
    <!--            <div class="uk-flex uk-flex-middle">-->
    <!--                <div class="uk-margin-right">-->
    <!--                    <span uk-icon="icon: users; ratio: 2"></span>-->
    <!--                </div>-->
    <!--                <div>-->
    <!--                    <h3 class="uk-card-title">Labour</h3>-->
    <!--                </div>-->
    <!--            </div>-->
    <!--        </a>-->
    <!--         END Widget -->
    <!--    </div>-->
    <!--    <div>-->
    <!--         Widget -->
    <!--         class="uk-card uk-card-hover uk-card-default uk-card-body">-->
    <!--            <div class="uk-flex uk-flex-middle">-->
    <!--                <div class="uk-margin-right">-->
    <!--                    <span uk-icon="icon: file-edit; ratio: 2"></span>-->
    <!--                </div>-->
    <!--                <div>-->
    <!--                    <h3 class="uk-card-title">Job Post</h3>-->
    <!--                </div>-->
    <!--            </div>-->
    <!--        </a>-->
    <!--         END Widget -->
    <!--    </div>-->
    <!--    <div>-->
    <!--         Widget -->
    <!--        class="uk-card uk-card-hover uk-card-default uk-card-body">-->
    <!--            <div class="uk-flex uk-flex-middle">-->
    <!--                <div class="uk-margin-right">-->
    <!--                    <span uk-icon="icon: folder; ratio: 2"></span>-->
    <!--                </div>-->
    <!--                <div>-->
    <!--                    <h3 class="uk-card-title">Category</h3>-->
    <!--                </div>-->
    <!--            </div>-->
    <!--        </a>-->
    <!--         END Widget -->
    <!--    </div>-->
    <!--</div>-->
</div>

<?php include("footer.php"); ?>
