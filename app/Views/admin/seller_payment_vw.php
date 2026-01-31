<?php include("header.php"); ?>
<?php include("sidebar.php"); ?>

<!--=================================

Wrapper -->
<div class="content-wrapper">
    
        <!-- Dashboard Header -->
        <div class="uk-grid-small " uk-grid>
            <!-- Left Section: Add Buyer Form -->
            <div class="uk-width-1-1@m">
                <div class="uk-card uk-card-default uk-card-small">
                    <div class="modal-header">
                        <h4 class="modal-title">Seller Payment</h4>
                          <div>
        <a href="<?= base_url('admin/seller'); ?>" class="uk-button uk-button-secondary">
            Add Seller
        </a>
    </div>
                    </div>
                     <form action="<?php echo base_url(); ?>/admin/addseller_payment"  method="post">
                   <div class="uk-padding-small"><div class="uk-grid-small uk-child-width-expand@m uk-flex-bottom " uk-grid>
        <div class="form-group">
            <label>Date</label>
            <input type="date" name="date" class="uk-input" required>
        </div>
       <div class="form-group">
    <label>Seller</label>
    <select class="select2 uk-input" name="seller_id" id="seller_id">
        <option value="">- Select -</option>
        <?php foreach ($Allseller as $seller) { ?>
            <option value="<?= $seller->s_id; ?>" <?= set_value('seller_id') == $seller->s_id ? 'selected' : ''; ?>>
                <?= $seller->s_name; ?>(<?= $seller->contact; ?>)
            </option>
        <?php } ?>
    </select>
</div>
        <div class="form-group">
            <label>Select Project</label>
            <select class="form-control" name="p_id" id="p_id" >
                <option value="">- Select -</option>
                <?php foreach ($Allproject as $project) { ?>
                    <option value="<?= $project->pro_id; ?>" <?= set_value('p_id') == $project->pro_id ? 'selected' : ''; ?>>
                        <?= $project->pro_name; ?>
                    </option>
                <?php } ?>
            </select>
        </div>
   <div class="form-group">
    <label>Square ft</label>
    <input type="text" name="sqft" id="sqft" class="uk-input" required>
</div>

<div class="form-group">
    <label>Per Square ft Amount</label>
    <input type="text" name="sqft_amount" id="sqft_amount" class="uk-input" required>
</div>

<div class="form-group">
    <label>Total Amount</label>
    <input type="text" name="amount" id="amount" class="uk-input" readonly>
</div>

<script>
    // Get the elements
    const sqft = document.getElementById('sqft');
    const sqftAmount = document.getElementById('sqft_amount');
    const amount = document.getElementById('amount');

    // Function to calculate total
    function calculateTotal() {
        const sq = parseFloat(sqft.value) || 0;
        const rate = parseFloat(sqftAmount.value) || 0;
        const total = sq * rate;
        amount.value = total.toFixed(2); // two decimal places
    }

    // Add event listeners
    sqft.addEventListener('input', calculateTotal);
    sqftAmount.addEventListener('input', calculateTotal);
</script>

        <!--<div class="form-group">-->
        <!--    <label>Payment Mood</label>-->
        <!--    <select name="payment_mood" id="payment_mood" class="uk-input" required>-->
        <!--        <option value="">- Select -</option>-->
        <!--        <option value="1" <?= set_value('payment_mood') == '1' ? 'selected' : ''; ?>>Received</option>-->
        <!--        <option value="2" <?= set_value('payment_mood') == '2' ? 'selected' : ''; ?>>Refund</option>-->
        <!--    </select>-->
        <!--</div>-->
        <!--<div class="form-group">-->
        <!--    <label>Received/Refaund Amount</label>-->
        <!--    <input type="text" name="received_amount" class="uk-input" required>-->
        <!--</div>-->
        <div class="form-group">
            <label>Remark</label>
            <input type="text" name="remark" class="uk-input" required>
        </div>
        <div class="uk-width-auto ">
        <button type="submit" class="uk-button uk-button-primary">Submit</button>
    </div>
    </div></div>
                   
                    </form>
                  
                </div>
            </div>
<div class="uk-width-expand@m">
    <div class="uk-card uk-card-body uk-card-default uk-card-small">
<?php
$totalReceived = 0;
$totalRefund = 0;

foreach ($AllsellerPayment as $sp) {

    // Fetch payment details
    $paymentDetails = $this->db
        ->table('seller_payment_details')
        ->where('seller_payment_id', $sp->id)
        ->get()
        ->getResult();

    // Calculate totals like modal
    foreach ($paymentDetails as $pd) {
        if ($pd->payment_mood == 1) {
            $totalReceived += $pd->amount;
        } elseif ($pd->payment_mood == 2) {
            $totalRefund += $pd->amount;
        }
    }
}
?>


<!-- Summary Cards -->
<!-- Summary Cards -->
<div class="uk-grid-small uk-grid-match uk-margin-bottom" uk-grid>
    
    <!-- Total Received -->
    <div class="uk-width-1-2@s uk-width-1-4@m">
        <div class="uk-card uk-card-body uk-card-primary uk-light uk-border-rounded">
            <h3 class="uk-card-title uk-text-bold">Total Received</h3>
            <p class="uk-text-large">₹<?= number_format($totalReceived, 2); ?></p>
        </div>
    </div>

    <!-- Total Refund -->
    <div class="uk-width-1-2@s uk-width-1-4@m">
        <div class="uk-card uk-card-body uk-card-danger uk-light uk-border-rounded" style="background:#d9534f;">
            <h3 class="uk-card-title uk-text-bold">Total Refund</h3>
            <p class="uk-text-large">₹<?= number_format($totalRefund, 2); ?></p>
        </div>
    </div>

</div>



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
            <label>Seller</label>
            <select class="form-control" name="seller_id" id="seller_id">
                <option value="">- Select -</option>
                <?php foreach ($Allseller as $seller) { ?>
                    <option value="<?= $seller->s_id; ?>" <?= set_value('seller_id') == $seller->s_id ? 'selected' : ''; ?>>
                        <?= $seller->s_name; ?>
                    </option>
                <?php } ?>
            </select>
        </div>
        <div class="form-group">
            <label>Select Project</label>
            <select class="form-control" name="p_id" id="p_id" >
                <option value="">- Select -</option>
                <?php foreach ($Allproject as $project) { ?>
                    <option value="<?= $project->pro_id; ?>" <?= set_value('p_id') == $project->pro_id ? 'selected' : ''; ?>>
                        <?= $project->pro_name; ?>
                    </option>
                <?php } ?>
            </select>
        </div>
<div class="form-group">
    <label>Payment Mood</label>
    <select name="payment_mood" id="payment_mood" class="uk-input">
        <option value="">All</option>
        <option value="1" <?= set_value('payment_mood') == '1' ? 'selected' : ''; ?>>Received</option>
        <option value="2" <?= set_value('payment_mood') == '2' ? 'selected' : ''; ?>>Refund</option>
    </select>
</div>

                <div class="uk-width-auto">
                    <button type="submit" class="uk-button uk-button-primary">Filter</button>
                </div>
                <div class="uk-width-auto">
                    <button type="submit" class="uk-button uk-button-primary" formaction="<?= base_url('admin/export_seller_payment'); ?>">Export to Excel</button>
                </div>

            </div>
        </form>

        <!-- Seller Payments Table -->
        <div>
<table id="example-datatable" class="table table-vcenter table-condensed table-bordered">
    <thead>
        <tr>
            <th class="text-center">Sl No.</th>
            <th class="text-center">Date</th>
            <th class="text-center">Seller Name</th>
            <th class="text-center">Project Name</th>
            <th class="text-center">Square ft</th>
            <th class="text-center">Per Square ft Amount</th>
            <th class="text-center">Total Amount</th>
            <th class="text-center">Payments</th>
            <th class="text-center">Received Amount</th>
            <th class="text-center">Status</th>
                        <th class="text-center">Print</th>
            <th class="text-center">Action</th>
        </tr>
    </thead>

    <tbody>
        <?php 
        $i = 1;
        foreach ($AllsellerPayment as $sp): 
            // Fetch payment details
            $sp->paymentDetails = $this->db->table('seller_payment_details')
                ->where('seller_payment_id', $sp->id)
                ->get()
                ->getResult();

            // Calculate totals
            $totalReceived = 0;
            $totalRefund = 0;
            foreach ($sp->paymentDetails as $pd) {
                if ($pd->payment_mood == 1) $totalReceived += $pd->amount;
                if ($pd->payment_mood == 2) $totalRefund += $pd->amount;
            }

            $remaining = $sp->amount - $totalReceived + $totalRefund;
        ?>
        <tr>
            <td class="text-center"><?= $i++; ?></td>
            <td class="text-center"><?= date('d-m-Y', strtotime($sp->date)); ?></td>
            <td class="text-center"><?= $sp->s_name; ?></td>
            <td class="text-center"><?= $sp->pro_name; ?></td>
            <td class="text-center"><?= $sp->sqft; ?></td>
            <td class="text-center"><?=number_format($sp->sqft_amount, 2); ?></td>
            <td class="text-right">₹<?= number_format($sp->amount, 2); ?></td>
            <!-- Payments Column -->
        <td class="text-center">
   <button class="uk-button uk-button-primary uk-button-small" uk-toggle="target: #paymentModal<?= $sp->id; ?>">
    View / Add Payment
</button>

<div id="paymentModal<?= $sp->id; ?>" uk-modal>
    <div class="uk-modal-dialog uk-modal-body">
        <h4 class="uk-modal-title">
            Payments for <?= $sp->s_name; ?> (₹<?= number_format($sp->amount, 2); ?>)
        </h4>

        <table class="uk-table uk-table-small uk-table-divider">
            <thead>
                <tr>
                    <th>Type</th>
                    <th>Amount</th>
                    <th>Mode</th>
                    <th>Cheque/Txn ID</th>
                    <th>Date</th>
                                <th>Action</th>

                </tr>
            </thead>
            <tbody>
                <?php foreach ($sp->paymentDetails as $pd): ?>
                <tr>
                    <td><?= $pd->payment_mood == 1 ? 'Received' : 'Refund'; ?></td>
                    <td>₹<?= number_format($pd->amount, 2); ?></td>
                    <td><?= ucfirst($pd->payment_mode); ?></td>
                    <td><?= $pd->payment_ref; ?></td>
                    <td><?= date('d-m-Y', strtotime($pd->date)); ?></td>
                      <td>
           <button class="uk-button uk-button-primary uk-button-small editBtn"
    data-id="<?= $pd->id; ?>">
    Edit
</button>



                <button class="uk-button uk-button-danger uk-button-small deleteBtn"
                        data-id="<?= $pd->id; ?>">
                    Delete
                </button>
            </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
<div id="editModal" uk-modal>
    <div class="uk-modal-dialog uk-modal-body">
        <h3>Edit Payment</h3>
        
        <form id="editPaymentForm">
            <input type="hidden" name="id" id="edit_id">

            <div class="uk-margin">
                <label>Amount</label>
                <input class="uk-input" type="number" step="0.01" name="amount" id="edit_amount" required>
            </div>

            <div class="uk-margin">
                <label>Mode</label>
                <input class="uk-input" type="text" name="payment_mode" id="edit_mode" required>
            </div>

            <div class="uk-margin">
                <label>Ref No</label>
                <input class="uk-input" type="text" name="payment_ref" id="edit_ref">
            </div>

            <button class="uk-button uk-button-primary" type="submit">Update</button>
            <button class="uk-button uk-button-default uk-modal-close" type="button">Cancel</button>
        </form>
    </div>
</div>

        <hr>

        <?php
        // Calculate totals
        $totalReceived = array_sum(array_map(fn($p) => $p->payment_mood == 1 ? $p->amount : 0, $sp->paymentDetails));
        $totalRefund = array_sum(array_map(fn($p) => $p->payment_mood == 2 ? $p->amount : 0, $sp->paymentDetails));
        $remaining = $sp->amount - $totalReceived;
        $refaund_remaining = $totalReceived - $totalRefund;

        // Status Logic
        if ($totalRefund > 0) {
            $sp->status = 'Cancel';
        } elseif ($remaining <= 0) {
            $sp->status = 'Complete';
        } else {
            $sp->status = 'Pending';
        }
        ?>

        <p><b>Total Amount:</b> ₹<?= number_format($sp->amount, 2); ?></p>
        <p><b>Total Received:</b> ₹<?= number_format($totalReceived, 2); ?></p>
        <p><b>Total Refund:</b> ₹<?= number_format($totalRefund, 2); ?></p>
<?php if ($totalRefund > 0): ?>
    <p><b>Refund Remaining:</b> 
        ₹<?= number_format($refaund_remaining, 2); ?>
    </p>
<?php else: ?>
    <p><b>Received Remaining:</b> 
        ₹<?= number_format($remaining, 2); ?>
    </p>
<?php endif; ?>

        <p><b>Status:</b>
            <?php if ($sp->status == 'Cancel'): ?>
                <span class="uk-text-danger"><b>Cancelled</b></span>
            <?php elseif ($sp->status == 'Complete'): ?>
                <span class="uk-text-success"><b>Complete</b></span>
            <?php else: ?>
                <span class="uk-text-warning"><b>Pending</b></span>
            <?php endif; ?>
        </p>

        <!-- ADD PAYMENT FORM -->
            <form action="<?= base_url('admin/addPaymentDetail'); ?>" method="post">
                <input type="hidden" name="seller_payment_id" value="<?= $sp->id; ?>">

                <div class="uk-grid-small" uk-grid>
                <div class="uk-width-1-4">
                        <input type="date" name="date" class="uk-input"  required>
                    </div>
                    <!-- Payment Mood -->
                    <div class="uk-width-1-4">
                        <select name="payment_mood" class="uk-select" required>
                            <?php if ($remaining > 0): ?>
                                <option value="1">Received</option>
                            <?php endif; ?>

                            <option value="2">Refund</option>
                        </select>
                    </div>

                    <!-- Amount -->
                    <div class="uk-width-1-4">
                        <input type="number" step="0.01" name="amount" class="uk-input" placeholder="Amount" required>
                    </div>

                    <!-- Payment Mode -->
                    <div class="uk-width-1-4">
                        <select name="payment_mode" id="paymentMode<?= $sp->id; ?>" class="uk-select" required
                                onchange="toggleRefField<?= $sp->id; ?>()">
                            <option value="">Payment Mode</option>
                            <option value="cash">Cash</option>
                            <option value="cheque">Cheque</option>
                            <option value="online">Online</option>
                        </select>
                    </div>

                    <!-- Cheque/Transaction -->
                    <div class="uk-width-1-1" id="refField<?= $sp->id; ?>" style="display:none;">
                        <input type="text" name="payment_ref" class="uk-input"
                               placeholder="Cheque Number / Transaction ID">
                    </div>

                    <script>
                        function toggleRefField<?= $sp->id; ?>() {
                            let mode = document.getElementById("paymentMode<?= $sp->id; ?>").value;
                            let refField = document.getElementById("refField<?= $sp->id; ?>");

                            if (mode === 'cheque' || mode === 'online') {
                                refField.style.display = "block";
                            } else {
                                refField.style.display = "none";
                            }
                        }
                    </script>

                    <div class="uk-width-1-1 uk-text-right">
                        <button type="submit" class="uk-button uk-button-primary uk-button-small">Save</button>
                    </div>
                </div>
            </form>
    

        <div class="uk-modal-footer uk-text-right">
            <button class="uk-button uk-button-default uk-modal-close" type="button">Close</button>
        </div>
    </div>
</div>

</td>
<td class="text-center">
         ₹<?= number_format($totalReceived, 2); ?>
            </td>
<td class="text-center">
            <?php if ($sp->status == 'Cancel'): ?>
                <span class="uk-text-danger"><b>Cancelled</b></span>
            <?php elseif ($sp->status == 'Complete'): ?>
                <span class="uk-text-success"><b>Complete</b></span>
            <?php else: ?>
                <span class="uk-text-warning"><b>Pending</b></span>
            <?php endif; ?>
        </td>
   <td class="text-center">
                <a class="btn btn-primary" href="<?= base_url('admin/print_invoice/' . $sp->id); ?>" target="_blank">Print</a>
            </td>
            <td class="text-center">
                  <a href="#modal-center<?= $sp->id; ?>" uk-toggle title="Edit" class="btn btn-xs btn-default"><i class="fa fa-pencil"></i></a>
                                                <button class="btn btn-xs btn-danger" onclick="deleteRecord('<?= $sp->id; ?>')"><i class="fa fa-times"></i></button>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php    foreach ($AllsellerPayment as $sellerPayment) { ?>
<div id="modal-center<?= $sellerPayment->id; ?>" class="uk-flex-top" uk-modal>
    <div class="uk-modal-dialog uk-modal-body uk-margin-auto-vertical">
        <button class="uk-modal-close-default" type="button" uk-close></button>
        <?php if (session()->getFlashdata('uid') == $sellerPayment->id) : ?>
            <div class="alert alert-warning">
                <?= session()->getFlashdata('msg') ?>
            </div>
        <?php endif; ?>
        <form action="<?php echo base_url(); ?>/admin/editsellerPayment" method="post">
            <div class="modal-body uk-text-left">
                <input type="hidden" value="<?= $sellerPayment->id; ?>" name="s_id">
                <div class="form-group">
                    <label>Date</label>
<input type="date" name="date" value="<?= date('Y-m-d', strtotime($sellerPayment->date)); ?>" class="form-control" />
                </div>
                <div class="form-group">
                    <label>Select Buyer</label>
                    <select class="form-control" name="seller_id" id="seller_id">
                        <option value="">- Select -</option>
                        <?php foreach ($Allseller as $seller) { ?>
                            <option value="<?= $seller->s_id; ?>" 
                                <?= ($sellerPayment->seller_id == $seller->s_id) ? 'selected' : ''; ?>>
                                <?= $seller->s_name; ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
                   <div class="form-group">
                    <label>Select Project</label>
                    <select class="form-control" name="p_id" id="p_id">
                        <option value="">- Select -</option>
                        <?php foreach ($Allproject as $project) { ?>
                            <option value="<?= $project->pro_id; ?>" 
                                <?= ($sellerPayment->p_id == $project->pro_id) ? 'selected' : ''; ?>>
                                <?= $project->pro_name; ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
               
      <div class="form-group">
    <label>Square ft</label>
    <input type="text" name="sqft1" id="sqft1" value="<?= $sellerPayment->sqft; ?>" class="form-control" />
</div>

<div class="form-group">
    <label>Per Square ft Amount</label>
    <input type="text" name="sqft_amount1" id="sqft_amount1" value="<?= $sellerPayment->sqft_amount; ?>" class="form-control" />
</div>

<div class="form-group">
    <label>Amount</label>
    <input type="text" name="amount1" id="amount1" value="<?= $sellerPayment->amount; ?>" class="form-control" readonly />
</div>

<script>
// Get the elements
const sqft1 = document.getElementById('sqft1');
const sqftAmount1 = document.getElementById('sqft_amount1');
const amount1 = document.getElementById('amount1');

// Function to calculate total
function calculateTotal() {
    const sq1 = parseFloat(sqft1.value) || 0;
    const rate1 = parseFloat(sqftAmount1.value) || 0;
    const total1 = sq1 * rate1;
    amount1.value = total1.toFixed(2); // two decimal places
}

// Add event listeners
sqft1.addEventListener('input', calculateTotal);
sqftAmount1.addEventListener('input', calculateTotal);
</script>

                <div class="form-group">
                    <label>Payment Mood</label>
                    <select name="payment_mood" id="payment_mood_<?= $sellerPayment->id; ?>" class="form-control">
                        <option value="1" <?= $sellerPayment->payment_mood == 1 ? 'selected' : ''; ?>>Received</option>
                        <option value="2" <?= $sellerPayment->payment_mood == 2 ? 'selected' : ''; ?>>Refund</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Remark</label>
                    <input type="text" name="remark" value="<?= $sellerPayment->remark; ?>" class="form-control" />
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

        <!-- Pagination Links -->
        <div class="uk-margin-top">
            <?= $pager; ?>
        </div>
    </div>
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
        $.post("<?php echo base_url(); ?>/Admin/deleteseller_payment", {
          user_id: id,
        }).done(function(response) {
          Swal.fire("Deleted!", "The Payments has been deleted.", "success").then(() => {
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
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6-rc.0/css/select2.min.css" rel="stylesheet" />
    <!-- jQuery -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <!-- Select2 -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6-rc.0/js/select2.min.js"></script>
    <script>
        $("#seller_id").select2({
            placeholder: "Select a option",
            allowClear: true
         });
      
        $("#product_id").select2({
            placeholder: "Select options",
            allowClear: true
        });
      
    </script>
<script>
$(document).ready(function() {

    // Load Payment Details
    $(".editBtn").click(function() {
        let id = $(this).data('id');

        $.ajax({
            url: "<?= base_url('admin/getsellerPayment'); ?>/" + id,
            type: "GET",
            dataType: "json",
            success: function(res) {
                $("#edit_id").val(res.id);
                $("#edit_amount").val(res.amount);
                $("#edit_mode").val(res.payment_mode);
                $("#edit_ref").val(res.payment_ref);

                UIkit.modal("#editModal").show(); // 👉 open after load
            }
        });
    });

    // Update Payment
  $("#editPaymentForm").submit(function(e) {
        e.preventDefault();

        $.ajax({
            url: "<?= base_url('admin/updatesellerPayment'); ?>",
            type: "POST",
            data: $(this).serialize(),
            success: function(response) {

                if (response == "success") {
                    alert("Payment updated successfully");
                    location.reload();
                } else {
                    alert("Something went wrong");
                }
            }
        });
    });

    // Delete Payment
    $(".deleteBtn").click(function() {
        if (!confirm("Are you sure you want to delete this payment?")) return;

        let id = $(this).data('id');

        $.ajax({
            url: "<?= base_url('admin/deletesellerPayment'); ?>/" + id,
            type: "GET",
            success: function() {
                alert("Payment deleted successfully!");
                location.reload();
            }
        });
    });

});
</script>
<?php include("footer.php"); ?>