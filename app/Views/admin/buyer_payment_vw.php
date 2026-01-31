<?php include("header.php"); ?>
<?php include("sidebar.php"); ?>

<!--=================================
Wrapper -->
<?php
// Fix for "Undefined variable $db"
$db = \Config\Database::connect();
?>
<div class="content-wrapper">
   
        <!-- Dashboard Header -->
        <div class="uk-grid-small" uk-grid>
            <!-- Left Section: Add Buyer Form -->
            <div class="uk-width-1-1@m">
                <div class="uk-card uk-card-default uk-card-small">
                    <div class="modal-header">
                        <h4 class="modal-title">Buyer Payment</h4>
                    </div>
<form action="<?php echo base_url(); ?>/admin/addbuyer_payment" method="post">
                   <div class="uk-padding-small"><div class="uk-grid-small uk-child-width-expand@m uk-flex-bottom " uk-grid>
        <div class="form-group">
            <label>Date</label>
            <input type="date" name="date" class="uk-input" required>
        </div>
        <div class="form-group">
            <label>Buyer</label>
            <select class="form-control" name="buyer_id" id="buyer_id">
                <option value="">- Select -</option>
                <?php foreach ($Allbuyer as $buyer) { ?>
                    <option value="<?= $buyer->buyer_id; ?>" <?= set_value('buyer_id') == $buyer->buyer_id ? 'selected' : ''; ?>>
                        <?= $buyer->buyer_name; ?>(<?= $buyer->contact; ?>)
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
        <div class="form-group">
            <label>Payment Mood</label>
            <select name="payment_mood" id="payment_mood" class="uk-input" required>
                <option value="">- Select -</option>
                <option value="1" <?= set_value('payment_mood') == '1' ? 'selected' : ''; ?>>Cash</option>
                <option value="2" <?= set_value('payment_mood') == '2' ? 'selected' : ''; ?>>cheque</option>
            </select>
        </div>

        <!-- Hidden fields for check details (will be shown when "Check" is selected) -->
        <div id="check_details" style="display: none;">
            <div class="form-group">
                <label>Check Number</label>
                <input type="text" name="check_number" class="uk-input">
            </div>
            <div class="form-group">
                <label>Check Date</label>
                <input type="date" name="check_date" class="uk-input">
            </div>
            <div class="form-group">
                <label>Bank Name</label>
                <input type="text" name="bank_name" class="uk-input">
            </div>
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

<!-- JavaScript to toggle visibility of check details -->
<script>
    document.getElementById('payment_mood').addEventListener('change', function () {
        const checkDetails = document.getElementById('check_details');
        if (this.value === '2') { // Show check details if "Check" is selected
            checkDetails.style.display = 'block';
        } else { // Hide check details if anything else is selected
            checkDetails.style.display = 'none';
        }
    });
</script>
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
                    <label>Buyer</label>
                    <select class="form-control" name="buyer_id" id="buyer_id">
                        <option value="">- Select -</option>
                        <?php foreach ($Allbuyer as $buyer) { ?>
                            <option value="<?= $buyer->buyer_id; ?>" <?= set_value('buyer_id') == $buyer->buyer_id ? 'selected' : ''; ?>>
                                <?= $buyer->buyer_name; ?>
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
                <div class="uk-width-auto">
                    <button type="submit" class="uk-button uk-button-primary">Filter</button>
                </div>
                <div class="uk-width-auto">
                    <button type="submit" class="uk-button uk-button-primary" formaction="<?= base_url('admin/export_buyer_payment'); ?>">Export to Excel</button>
                </div>

            </div>
        </form>

                    <div class="table-responsive">
                        <table id="example-datatable" class="table table-vcenter table-condensed table-bordered">
                            <thead>
                                <tr>
                                    <th class="text-center">SlNo.</th>
                                    <th class="text-center">Date</th>
                                    <th class="text-center">Buyer Name</th>
                                    <th class="text-center">Project Name</th>
                                                <th class="text-center">Square ft</th>
            <th class="text-center">Per Square ft Amount</th>
                                    <th class="text-center">Amount</th>
                                    <th class="text-center">Payment Mood</th>
                                    <th class="text-center">Remark</th>
                                    <th class="text-center">Payment</th>
                                    <th class="text-center">Received Amount</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $i = 1;
                                        $totalAmount = 0; // Initialize the total amount

                                foreach ($AllbuyerPayment as $buyerPayment) {
                                            $totalAmount += $buyerPayment->amount; // Add each amount to the total

                                ?>
                                    <tr>
                                        <td class="text-center"><?= $i++; ?></td>
                                        <td><?= date('d-m-y', strtotime($buyerPayment->date)); ?></td>
                                        <td><?= $buyerPayment->buyer_name; ?></td>
                                        <td><?= $buyerPayment->pro_name; ?></td>
                                        <td class="text-center"><?= $buyerPayment->sqft; ?></td>
                                        <td class="text-center"><?=number_format( $buyerPayment->sqft_amount, 2); ?></td>
                                        <td><?=number_format( $buyerPayment->amount, 2); ?></td>
                                        <td><?= $buyerPayment->payment_mood == 1 ? 'Cash' : ($buyerPayment->payment_mood == 2 ? 'cheque' : ''); ?></td>
                                        <td><?= $buyerPayment->remark; ?></td>
<td class="text-center">
    <button class="uk-button uk-button-primary uk-button-small" 
            uk-toggle="target: #paymentModal<?= $buyerPayment->id; ?>">
        View / Add Payment
    </button>

    <!-- MODAL -->
    <div id="paymentModal<?= $buyerPayment->id; ?>" uk-modal>
        <div class="uk-modal-dialog uk-modal-body">

            <h4 class="uk-modal-title">
                Payments for <?= esc($buyerPayment->buyer_name); ?> 
                (₹<?= number_format($buyerPayment->amount, 2); ?>)
            </h4>

            <?php
            // GET PAYMENT DETAILS
            $paymentDetails = $db->table('buyer_payment_details')
                ->where('buyer_payment_id', $buyerPayment->id)
                ->orderBy('id', 'ASC')
                ->get()
                ->getResult();

            // CALCULATE TOTALS
            $totalReceived = array_sum(array_map(fn($p) => $p->payment_mood == 1 ? $p->amount : 0, $paymentDetails));
            $totalRefund   = array_sum(array_map(fn($p) => $p->payment_mood == 2 ? $p->amount : 0, $paymentDetails));
            $remaining     = $buyerPayment->amount - $totalReceived;

            // STATUS
            if ($totalRefund > 0) {
                $status = "Cancel";
            } elseif ($remaining <= 0) {
                $status = "Complete";
            } else {
                $status = "Pending";
            }
            ?>

            <!-- STATUS -->
            <p><b>Status:</b>
                <?php if ($status == "Cancel"): ?>
                    <span class="uk-text-danger"><b>Cancelled</b></span>
                <?php elseif ($status == "Complete"): ?>
                    <span class="uk-text-success"><b>Complete</b></span>
                <?php else: ?>
                    <span class="uk-text-warning"><b>Pending</b></span>
                <?php endif; ?>
            </p>

            <!-- PAYMENT TABLE -->
       <table class="uk-table uk-table-small uk-table-divider">
    <thead>
        <tr>
            <th>Type</th>
            <th>Amount</th>
            <th>Mode</th>
            <th>Ref No</th>
            <th>Date</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>

    <?php if (!empty($paymentDetails)): ?>
        <?php foreach ($paymentDetails as $pd): ?>
        <tr>
            <td><?= $pd->payment_mood == 1 ? "Received" : "Refund"; ?></td>
            <td>₹<?= number_format($pd->amount, 2); ?></td>
            <td><?= ucfirst($pd->payment_mode); ?></td>
            <td><?= $pd->payment_ref; ?></td>
            <td><?= date("d-m-Y", strtotime($pd->created_at)); ?></td>

            <td>
                <button class="uk-button uk-button-primary uk-button-small editBtn"
                        data-id="<?= $pd->id; ?>"
                        uk-toggle="target: #editModal">
                    Edit
                </button>

                <button class="uk-button uk-button-danger uk-button-small deleteBtn"
                        data-id="<?= $pd->id; ?>">
                    Delete
                </button>
            </td>
        </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr><td colspan="6" class="uk-text-center">No payments yet.</td></tr>
    <?php endif; ?>

    </tbody>
</table>
<div id="editModal" uk-modal>
    <div class="uk-modal-dialog uk-modal-body">
        <h3>Edit Payment</h3>
        
        <form id="editPaymentForm">
            <input type="hidden" name="id" id="edit_id">

            <div class="uk-margin">
                <label>Amount</label>
                <input class="uk-input" type="number" step="0.01" name="amount" id="edit_amount" >
            </div>

            <div class="uk-margin">
                <label>Mode</label>
                <input class="uk-input" type="text" name="payment_mode" id="edit_mode" >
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

            <!-- TOTALS -->
            <p><b>Total Amount:</b> ₹<?= number_format($buyerPayment->amount, 2); ?></p>
            <p><b>Total Received:</b> ₹<?= number_format($totalReceived, 2); ?></p>
            <p><b>Total Refund:</b> ₹<?= number_format($totalRefund, 2); ?></p>
            <p><b>Remaining:</b> ₹<?= number_format($remaining, 2); ?></p>

            <hr>

            <!-- ADD PAYMENT / REFUND -->
            <?php if ($status != "Cancel"): ?>
            <form action="<?= base_url('admin/addBuyerPaymentDetail'); ?>" method="post">
                <input type="hidden" name="buyer_payment_id" value="<?= $buyerPayment->id; ?>">

                <div class="uk-grid-small" uk-grid>

                    <!-- PAYMENT MOOD -->
                    <div class="uk-width-1-3">
                        <select name="payment_mood" class="uk-select" required>
                            <?php if ($remaining > 0): ?>
                                <option value="1">Received</option>
                            <?php endif; ?>
                            <option value="2">Refund</option>
                        </select>
                    </div>

                    <!-- AMOUNT -->
                    <div class="uk-width-1-3">
                        <input type="number" step="0.01" name="amount" class="uk-input" placeholder="Amount" required>
                    </div>

                    <!-- MODE -->
                    <div class="uk-width-1-3">
                        <select name="payment_mode" id="paymentMode<?= $buyerPayment->id; ?>" 
                                class="uk-select" required 
                                onchange="toggleRefField<?= $buyerPayment->id; ?>()">
                            <option value="">Payment Mode</option>
                            <option value="cash">Cash</option>
                            <option value="cheque">Cheque</option>
                            <option value="online">Online</option>
                        </select>
                    </div>

                    <!-- REF FIELD -->
                    <div class="uk-width-1-1" id="refField<?= $buyerPayment->id; ?>" style="display:none;">
                        <input type="text" name="payment_ref" class="uk-input"
                               placeholder="Cheque No / Transaction ID">
                    </div>

                    <script>
                        function toggleRefField<?= $buyerPayment->id; ?>() {
                            let mode = document.getElementById("paymentMode<?= $buyerPayment->id; ?>").value;
                            document.getElementById("refField<?= $buyerPayment->id; ?>").style.display =
                                (mode === "cheque" || mode === "online") ? "block" : "none";
                        }
                    </script>

                    <!-- SAVE BUTTON -->
                    <div class="uk-width-1-1 uk-text-right">
                        <button type="submit" class="uk-button uk-button-primary uk-button-small">Save</button>
                    </div>

                </div>
            </form>
            <?php else: ?>
                <p class="uk-text-danger"><b>Refund processed. Payment closed.</b></p>
            <?php endif; ?>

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
                <?php if ($status == "Cancel"): ?>
                    <span class="uk-text-danger"><b>Cancelled</b></span>
                <?php elseif ($status == "Complete"): ?>
                    <span class="uk-text-success"><b>Complete</b></span>
                <?php else: ?>
                    <span class="uk-text-warning"><b>Pending</b></span>
                <?php endif; ?>
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group">
                                                <a href="#modal-center<?= $buyerPayment->id; ?>" uk-toggle title="Edit" class="btn btn-xs btn-default"><i class="fa fa-pencil"></i></a>
                                                <button class="btn btn-xs btn-danger" onclick="deleteRecord('<?= $buyerPayment->id; ?>')"><i class="fa fa-times"></i></button>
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
                        <?php foreach ($AllbuyerPayment as $buyerPayment) { ?>
<div id="modal-center<?= $buyerPayment->id; ?>" class="uk-flex-top" uk-modal>
    <div class="uk-modal-dialog uk-modal-body uk-margin-auto-vertical">
        <button class="uk-modal-close-default" type="button" uk-close></button>
        <?php if (session()->getFlashdata('uid') == $buyerPayment->id) : ?>
            <div class="alert alert-warning">
                <?= session()->getFlashdata('msg') ?>
            </div>
        <?php endif; ?>
        <form action="<?php echo base_url(); ?>/admin/editbuyerPayment" method="post">
            <div class="modal-body uk-text-left">
                <input type="hidden" value="<?= $buyerPayment->id; ?>" name="s_id">
                <div class="form-group">
                    <label>Date</label>
<input type="date" name="date" value="<?= date('Y-m-d', strtotime($buyerPayment->date)); ?>" class="form-control" />
                </div>
                <div class="form-group">
                    <label>Select Buyer</label>
                    <select class="form-control" name="buyer_id" id="buyer_id">
                        <option value="">- Select -</option>
                        <?php foreach ($Allbuyer as $buyer) { ?>
                            <option value="<?= $buyer->buyer_id; ?>" 
                                <?= ($buyerPayment->byer_id == $buyer->buyer_id) ? 'selected' : ''; ?>>
                                <?= $buyer->buyer_name; ?>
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
                                <?= ($buyerPayment->p_id == $project->pro_id) ? 'selected' : ''; ?>>
                                <?= $project->pro_name; ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
<div class="form-group">
    <label>Square ft</label>
    <input type="text" name="sqft1" id="sqft1" value="<?= $buyerPayment->sqft; ?>" class="form-control" />
</div>

<div class="form-group">
    <label>Per Square ft Amount</label>
    <input type="text" name="sqft_amount1" id="sqft_amount1" value="<?= $buyerPayment->sqft_amount; ?>" class="form-control" />
</div>

<div class="form-group">
    <label>Amount</label>
    <input type="text" name="amount1" id="amount1" value="<?= $buyerPayment->amount; ?>" class="form-control" readonly />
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
                    <select name="payment_mood" id="payment_mood_<?= $buyerPayment->id; ?>" class="form-control">
                        <option value="1" <?= $buyerPayment->payment_mood == 1 ? 'selected' : ''; ?>>Cash</option>
                        <option value="2" <?= $buyerPayment->payment_mood == 2 ? 'selected' : ''; ?>>cheque</option>
                    </select>
                </div>

                <!-- Check details fields -->
                <div id="check_details_<?= $buyerPayment->id; ?>" style="display: none;">
                    <div class="form-group">
                        <label>Check Number</label>
                        <input type="text" name="check_number" value="<?= $buyerPayment->check_number ?? ''; ?>" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Check Date</label>
                        <input type="date" name="check_date" value="<?= $buyerPayment->check_date ?? ''; ?>" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Bank Name</label>
                        <input type="text" name="bank_name" value="<?= $buyerPayment->bank_name ?? ''; ?>" class="form-control">
                    </div>
                </div>

                <div class="form-group">
                    <label>Remark</label>
                    <input type="text" name="remark" value="<?= $buyerPayment->remark; ?>" class="form-control" />
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Submit</button>
            </div>
        </form>
    </div>
</div>

<!-- JavaScript to toggle visibility of check details -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const paymentMoodSelect = document.getElementById('payment_mood_<?= $buyerPayment->id; ?>');
        const checkDetails = document.getElementById('check_details_<?= $buyerPayment->id; ?>');

        // Show/hide check details based on initial selection
        if (paymentMoodSelect.value === '2') {
            checkDetails.style.display = 'block';
        }

        // Add event listener to toggle check details
        paymentMoodSelect.addEventListener('change', function () {
            if (this.value === '2') {
                checkDetails.style.display = 'block';
            } else {
                checkDetails.style.display = 'none';
            }
        });
    });
</script>
                        <?php } ?>
                    </div>
                    <?= $pager; ?>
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
        $.post("<?php echo base_url(); ?>/Admin/deletebuyer_payment", {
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
        $("#buyer_id").select2({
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

    // 🔹 Load Payment Details in Modal
    $(".editBtn").click(function() {
        let id = $(this).data('id');

        $.ajax({
            url: "<?= base_url('admin/getPayment'); ?>/" + id,
            type: "GET",
            dataType: "json",
            success: function(res) {
                $("#edit_id").val(res.id);
                $("#edit_amount").val(res.amount);
                $("#edit_mode").val(res.payment_mode);
                $("#edit_ref").val(res.payment_ref);
            }
        });
    });

    // 🔹 Update payment
    $("#editPaymentForm").submit(function(e) {
        e.preventDefault();

        $.ajax({
            url: "<?= base_url('admin/updatePayment'); ?>",
            type: "POST",
            data: $("#editPaymentForm").serialize(),
            success: function() {
                alert("Payment updated successfully!");
                location.reload();
            }
        });
    });

    // 🔹 Delete payment
    $(".deleteBtn").click(function() {
        if (!confirm("Are you sure you want to delete this payment?")) return;

        let id = $(this).data('id');

        $.ajax({
            url: "<?= base_url('admin/deletePayment'); ?>/" + id,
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