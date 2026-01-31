<?php include("header.php"); ?>
<?php include("sidebar.php"); ?>

<!--=================================
Wrapper -->
<div class="content-wrapper">
    
        <!-- Dashboard Header -->
        <div class="uk-grid-small" uk-grid>
            <!-- Left Section: Add Buyer Form -->
            <div class="uk-width-1-1@m">
                <div class="uk-card uk-card-default uk-card-small">
                    <div class="modal-header">
                        <h4 class="modal-title">Add Expense</h4>
                    </div>
                    <form action="<?php echo base_url(); ?>/admin/addexpence" method="post">
                   <div class="uk-padding-small"><div class="uk-grid-small uk-child-width-expand@m uk-flex-bottom " uk-grid>
                            <div class="form-group">
                                <label>Date</label>
                                <input type="date" name="date" class="uk-input" required>
                            </div>
                            <div class="form-group">
                                <label>Payment To</label>
                                <input type="text" name="payment_to" class="uk-input">
                            </div>
                            <div class="form-group">
                                <label>Payment Type</label>
                                <select class="form-control" name="payment_type" id="payment_type" >
                                    <option value="">- Select -</option>
                                    <?php foreach ($Allpaymenttype as $paymenttype) { ?>
                                        <option value="<?= $paymenttype->paymenttype_id; ?>" <?= set_value('payment_type') == $paymenttype->paymenttype_id ? 'selected' : ''; ?>>
                                            <?= $paymenttype->type_name; ?>
                                        </option>
                                    <?php } ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Amount</label>
                                <input type="text" name="amount" class="uk-input" required>
                            </div>
                           <div class="form-group">
                                <label>Payment Mood</label>
                                <select name="payment_mood" class="uk-input" required>
                                    <option value="">- Select -</option>
                                    <option value="1" <?= set_value('payment_mood') == '1' ? 'selected' : ''; ?>>Online</option>
                                    <option value="2" <?= set_value('payment_mood') == '2' ? 'selected' : ''; ?>>Cash</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Remark</label>
                                <input type="text" name="remark" class="uk-input" required>
                            </div>
                        <div class="uk-width-auto ">
                            <button type="submit" class="btn btn-primary">Submit</button>
                        </div>
                        </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Right Section: Project List -->
            <div class="uk-width-expand@m">
                <div class="uk-card uk-card-body uk-card-default uk-card-small">
        <form id="filterForm" method="get" action="">
            <div class="uk-grid-small uk-child-width-expand@m uk-flex-bottom uk-margin-bottom" uk-grid>
                <div class="form-group">
                    <label>From Date</label>
                    <input type="date" id="from_date" name="from_date" class="uk-input" value="<?= $from_date ?? old('from_date'); ?>">
                    </div>
                <div class="form-group">
                    <label>To Date</label>
                    <input type="date" id="to_date" name="to_date" class="uk-input" value="<?= $to_date ?? old('to_date'); ?>">
                    </div>
                <div class="form-group">
                    <label>Payment Type</label>
                    <select class="form-control" name="payment_type" id="payment_type" >
                        <option value="">- Select -</option>
                        <?php foreach ($Allpaymenttype as $paymenttype) { ?>
                            <option value="<?= $paymenttype->paymenttype_id; ?>" <?= set_value('payment_type') == $paymenttype->paymenttype_id ? 'selected' : ''; ?>>
                                <?= $paymenttype->type_name; ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
                <div class="uk-width-auto">
                    <button type="submit" class="uk-button uk-button-primary">Filter</button>
                </div>
                <div class="uk-width-auto">
                    <button type="submit" class="uk-button uk-button-primary" formaction="<?= base_url('admin/export_expense'); ?>">Export to Excel</button>
                </div>

            </div>
        </form>
                    <div class="table-responsive">
                        <table id="example-datatable" class="table table-vcenter table-condensed table-bordered">
                            <thead>
                                <tr>
                                    <th class="text-center">SlNo.</th>
                                    <th class="text-center">Date</th>
                                    <th class="text-center">Payment To</th>
                                    <th class="text-center">Payment Type</th>
                                    <th class="text-center">Amount</th>
                                    <th class="text-center">Payment Mood</th>
                                    <th class="text-center">Given By</th>
                                    <th class="text-center">Remark</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $i = 1;
                                $totalAmount = 0; // Initialize the total amount
                                foreach ($Allexpense as $expense) { 
                                $totalAmount += $expense->amount; // Add each amount to the total
                                ?>
                                    <tr>
                                        <td class="text-center"><?= $i++; ?></td>
                                        <td><?= date('d-m-Y', strtotime($expense->date)); ?></td>
                                        <td><?= $expense->payment_to; ?></td>
                                        <td><?= $expense->type_name; ?></td>
                                        <td><?= $expense->amount; ?></td>
                                        <td><?= $expense->payment_mood == 1 ? 'Online' : ($expense->payment_mood == 2 ? 'Offline' : ''); ?></td>
                                        <td><?= $expense->username; ?>(<?= $expense->user_name; ?>)</td>
                                        <td><?= $expense->remark; ?></td>
                                        <td class="text-center">
                                            <div class="btn-group">
                                                <a href="#modal-center<?= $expense->e_id; ?>" uk-toggle title="Edit" class="btn btn-xs btn-default"><i class="fa fa-pencil"></i></a>
                                                <button class="btn btn-xs btn-danger" onclick="deleteRecord('<?= $expense->e_id; ?>')"><i class="fa fa-times"></i></button>
                                            </div>
                                        </td>
                                        <th style="display:none"></th>
                                        <th style="display:none"></th>
                                    </tr>
                                <?php } ?>
                            </tbody>
                                <tfoot>
        <tr>
            <td colspan="3" class="text-right"><strong>Total Amount:</strong></td>
            <td class="text-right"><strong><?= number_format($totalAmount, 2); ?></strong></td>
            <td colspan="2"></td>
        </tr>
    </tfoot>
                        </table>

                        <!-- Modals for Editing Project -->
                     
                    </div>
                    <?= $pager; ?>
                </div>
                   <?php foreach ($Allexpense as $expense) { ?>
                            <div id="modal-center<?= $expense->e_id; ?>" class="uk-flex-top" uk-modal>
                                <div class="uk-modal-dialog uk-modal-body uk-margin-auto-vertical">
                                    <button class="uk-modal-close-default" type="button" uk-close></button>
                                    <?php if (session()->getFlashdata('uid') == $expense->e_id) : ?>
                                        <div class="alert alert-warning">
                                            <?= session()->getFlashdata('msg') ?>
                                        </div>
                                    <?php endif; ?>
                                    <form action="<?php echo base_url(); ?>/admin/editexpense" method="post">
                                        <div class="modal-body uk-text-left">
                                            <input type="hidden" value="<?= $expense->e_id; ?>" name="s_id">
                                            <div class="form-group">
                                                <label>Date</label>
                                                <input type="date" name="date" value="<?= $expense->date; ?>" class="form-control" />
                                            </div>
                                            <div class="form-group">
                                                <label>Payment To</label>
                                                <input type="text" name="payment_to" value="<?= $expense->payment_to; ?>" class="form-control" />
                                            </div>
                                            <div class="form-group">
                                            <label>Select Payment Type</label>
                                            <select class="form-control" name="payment_type" id="payment_type">
                                                <option value="">- Select -</option>
                                                <?php foreach ($Allpaymenttype as $paymenttype) { ?>
                                                    <option value="<?= $paymenttype->paymenttype_id; ?>" 
                                                        <?= ($expense->payment_typeid == $paymenttype->paymenttype_id ) ? 'selected' : ''; ?>>
                                                        <?= $paymenttype->type_name; ?>
                                                    </option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                               <div class="form-group">
                                                <label>Amount</label>
                                                <input type="text" name="amount" value="<?= $expense->amount; ?>" class="form-control" />
                                            </div>
                                           <div class="form-group">
                                                <label>Payment Mood</label>
                                                <select name="payment_mood" class="form-control">
                                                    <option value="1" <?= $expense->payment_mood == 1 ? 'selected' : ''; ?>>Online</option>
                                                    <option value="2" <?= $expense->payment_mood == 2 ? 'selected' : ''; ?>>Offline</option>
                                                </select>
                                            </div>

                                               <div class="form-group">
                                                <label>Remark</label>
                                                <input type="text" name="remark" value="<?= $expense->remark; ?>" class="form-control" />
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="submit" class="btn btn-primary">Submit</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        <?php } ?>
            </div>
        </div>
    
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
 function deleteRecord(id) {
    Swal.fire({
      title: "Are you sure?",
      text: "You won't be able to revert this!",
      icon: "warning",
      showCancelButton: true,
      confirmButtonColor: "#3085d6",
      cancelButtonColor: "#d33",
      confirmButtonText: "Yes",
    }).then((result) => {
      if (result.isConfirmed) {
        $.post("<?php echo base_url(); ?>/Admin/deleteexpense", {
          user_id: id,
        }).done(function(response) {
          Swal.fire("Deleted!", "The Buyer has been deleted.", "success").then(() => {
            location.reload();
          });
        }).fail(function() {
          Swal.fire("Error!", "Something went wrong. Please try again.", "error");
        });
      }
    });
  }
  function updateStatus(id, status) {
    Swal.fire({
      title: "Are you sure?",
      text: "Do you want to change the status?",
      icon: "question",
      showCancelButton: true,
      confirmButtonColor: "#3085d6",
      cancelButtonColor: "#d33",
      confirmButtonText: "Yes",
    }).then((result) => {
      if (result.isConfirmed) {
        $.post("<?php echo base_url(); ?>/Admin/statusexpense", {
          s_id: id,
          s_status: status,
        }).done(function(response) {
          Swal.fire("Updated!", "The status has been changed.", "success").then(() => {
            location.reload();
          });
        }).fail(function() {
          Swal.fire("Error!", "Something went wrong. Please try again.", "error");
        });
      }
    });
  }

</script>



<script>
    UIkit.modal('#modal-center<?= session()->getFlashdata('uid') ?>').show();
</script>


<?php include("footer.php"); ?>