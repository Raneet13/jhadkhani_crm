    <!-- Main Sidebar -->
   <?php foreach($singleuser as $user) ?>
 <?php if($user->roles!=''){ ?>
<?php $jobAssign = explode(',',$user->roles);   ?>  
<?php }else{ ?>
<?php $jobAssign = explode(',',0,0.0);   ?>
<?php } ?>
      <div class="side-menu-fixed">
        <div class="scrollbar side-menu-bg">
          <ul class="nav navbar-nav side-menu" id="sidebarnav">
            <?php if(in_array(1,$jobAssign)){ ?>
            <li ><a href="<?php echo base_url(); ?>/admin/Dashboard"><i class="ti-dashboard"></i><span class="right-nav-text">Dashboard</span> </a></li>
            <?php }?>
            <?php if(in_array(2,$jobAssign)){ ?>
             <li>
                <a href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#vehicle">

                    <div class="pull-left"><i class="ti-home"></i><span class="right-nav-text"> Manage Payment </span></div>
                    <div class="pull-right"><i class="ti-plus"></i></div><div class="clearfix"></div>
                </a>
                <ul id="vehicle" class="collapse" data-bs-parent="#sidebarnav">
                    <?php if(in_array(3,$jobAssign)){ ?>
                    <li>
        				<a  href="<?php echo base_url();?>/admin/seller_payment">Seller</a>
        			</li>
        			<?php }?>
        			<?php if(in_array(4,$jobAssign)){ ?>
        			<li>
        				<a  href="<?php echo base_url();?>/admin/buyer_payment">Buyer</a>
        			</li>
        			 <?php }?>
        			 <?php if(in_array(5,$jobAssign)){ ?>
        				<li>
        				<a  href="<?php echo base_url(); ?>/admin/expense">Expense</a>
        			</li>
        			<?php }?>
                </ul>
            </li>  
            <?php }?>
            <?php if(in_array(6,$jobAssign)){ ?>
            <li ><a href="<?php echo base_url(); ?>/admin/project"><i class="ti-layout-menu-v"></i><span class="right-nav-text">Project Management</span> </a></li>
            <?php }?>
            <?php if(in_array(7,$jobAssign)){ ?>
            <li ><a href="<?php echo base_url(); ?>/admin/buyer"><i class="ti-layout-menu-v"></i><span class="right-nav-text">Buyer Managenment</span> </a></li>
            <?php }?>
            <?php if(in_array(8,$jobAssign)){ ?>
            <li ><a href="<?php echo base_url(); ?>/admin/seller"><i class="ti-layout-menu-v"></i><span class="right-nav-text">Seller Management</span> </a></li>
            <?php }?>
            <li ><a href="<?php echo base_url(); ?>/admin/expense_master"><i class="ti-layout-menu-v"></i><span class="right-nav-text">Expense Master</span> </a></li>
	        <?php if(in_array(9,$jobAssign)){ ?>
            <li ><a href="<?php echo base_url(); ?>/admin/Subadmin"><i class="ti-layout-menu-v"></i><span class="right-nav-text">Sub Admin</span> </a></li>
            <?php }?>

          </ul>
        </div>
      </div>
