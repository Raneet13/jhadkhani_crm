<?php include("header.php"); ?>
<?php include("sidebar.php"); ?>

<!--=================================
Wrapper -->
<div class="content-wrapper">
  
        <!-- Dashboard Header -->
        <div class="uk-grid-small" uk-grid>
            <!-- Left Section: Add Buyer Form -->
            <div class="uk-width-1-3@m">
                <div class="uk-card uk-card-default uk-card-small">
                    <div class="modal-header">
                        <h4 class="modal-title">Add Buyer</h4>
                    </div>
<form action="<?= base_url(); ?>/admin/addbuyer" method="post">
    <div class="modal-body">
        <div class="form-group">
            <label>Buyer Name</label>
            <input type="text" name="name" class="uk-input" value="<?= old('name') ?>" required>
            <span class="text-danger"><?= session('errors.name') ?></span>
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="text" name="email" class="uk-input" value="<?= old('email') ?>">
            <span class="text-danger"><?= session('errors.email') ?></span>
        </div>

        <div class="form-group">
            <label>Contact</label>
            <input type="text" name="contact" class="uk-input" value="<?= old('contact') ?>" required>
            <span class="text-danger"><?= session('errors.contact') ?></span>
        </div>

        <div class="form-group">
            <label>Alternate Contact No</label>
            <input type="text" name="alt_c_no" class="uk-input" value="<?= old('alt_c_no') ?>">
            <span class="text-danger"><?= session('errors.alt_c_no') ?></span>
        </div>

        <div class="form-group">
            <label>Select Project</label>
            <select class="form-control" name="p_id" id="p_id">
                <option value="">- Select -</option>
                <?php foreach ($Allproject as $project) { ?>
                    <option value="<?= $project->pro_id; ?>" <?= old('p_id') == $project->pro_id ? 'selected' : ''; ?>>
                        <?= $project->pro_name; ?>
                    </option>
                <?php } ?>
            </select>
            <span class="text-danger"><?= session('errors.p_id') ?></span>
        </div>

        <div class="form-group">
            <label>Remark</label>
            <input type="text" name="remark" class="uk-input" value="<?= old('remark') ?>" required>
            <span class="text-danger"><?= session('errors.remark') ?></span>
        </div>
    </div>
    
    <div class="modal-footer">
        <button type="submit" class="btn btn-primary">Submit</button>
    </div>
</form>
                </div>
            </div>

            <!-- Right Section: Project List -->
            <div class="uk-width-expand@m">
                <div class="uk-card uk-card-body uk-card-default uk-card-small">
                    <h3>Buyer</h3>
                    <div class="table-responsive">
                        <table id="example-datatable" class="table table-vcenter table-condensed table-bordered">
                            <thead>
                                <tr>
                                    <th class="text-center">SlNo.</th>
                                    <th class="text-center">Buyer Name</th>
                                    <th class="text-center">Project Name</th>
                                    <th class="text-center">Email</th>
                                    <th class="text-center">Contact</th>
                                    <th class="text-center">Alternate Contact No</th>
                                    <th class="text-center">Remark</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $i = 1;
                                foreach ($Allbuyer as $buyer) { ?>
                                    <tr>
                                        <td class="text-center"><?= $i++; ?></td>
                                        <td><?= $buyer->buyer_name; ?></td>
                                        <td><?= $buyer->pro_name; ?></td>
                                        <td><?= $buyer->email; ?></td>
                                        <td><?= $buyer->contact; ?></td>
                                        <td><?= $buyer->alt_c_no; ?></td>
                                        <td><?= $buyer->remark; ?></td>
                                        <td class="text-center">
                                            <?php if ($buyer->status == 0) { ?>
                                                <button type="button" class="btn btn-danger" onclick="updateStatus('<?= $buyer->buyer_id; ?>', '1')">Deactivate</button>
                                            <?php } else { ?>
                                                <button type="button" class="btn btn-success" onclick="updateStatus('<?= $buyer->buyer_id; ?>', '0')">Active</button>
                                            <?php } ?>
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group">
                                                <a href="#modal-center<?= $buyer->buyer_id; ?>" uk-toggle title="Edit" class="btn btn-xs btn-default"><i class="fa fa-pencil"></i></a>
                                                <button class="btn btn-xs btn-danger" onclick="deleteRecord('<?= $buyer->buyer_id; ?>')"><i class="fa fa-times"></i></button>
                                            </div>
                                        </td>
                                        <th style="display:none"></th>
                                        <th style="display:none"></th>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>

                        <!-- Modals for Editing Project -->
                        <?php foreach ($Allbuyer as $buyer) { ?>
                            <div id="modal-center<?= $buyer->buyer_id; ?>" class="uk-flex-top" uk-modal>
                                <div class="uk-modal-dialog uk-modal-body uk-margin-auto-vertical">
                                    <button class="uk-modal-close-default" type="button" uk-close></button>
                                    <?php if (session()->getFlashdata('uid') == $buyer->buyer_id) : ?>
                                        <div class="alert alert-warning">
                                            <?= session()->getFlashdata('msg') ?>
                                        </div>
                                    <?php endif; ?>
                                    <form action="<?php echo base_url(); ?>/admin/editbuyer" method="post">
                                        <div class="modal-body uk-text-left">
                                            <input type="hidden" value="<?= $buyer->buyer_id; ?>" name="b_id">
                                            <div class="form-group">
                                                <label>Buyer Name</label>
                                                <input type="text" name="name" value="<?= $buyer->buyer_name; ?>" class="form-control" />
                                            </div>
                                            <div class="form-group">
                                                <label>Email</label>
                                                <input type="text" name="email" value="<?= $buyer->email; ?>" class="form-control" />
                                            </div>
                                               <div class="form-group">
                                                <label>Contact No</label>
                                                <input type="text" name="contact" value="<?= $buyer->contact; ?>" class="form-control" />
                                            </div>
                                            <div class="form-group">
                                                <label>Alt Contact</label>
                                                <input type="text" name="alt_c_no" value="<?= $buyer->alt_c_no; ?>" class="form-control" />
                                            </div>
                                            <div class="form-group">
                                            <label>Select Project</label>
                                            <select class="form-control" name="p_id" id="p_id">
                                                <option value="">- Select -</option>
                                                <?php foreach ($Allproject as $project) { ?>
                                                    <option value="<?= $project->pro_id; ?>" 
                                                        <?= ($buyer->p_id == $project->pro_id) ? 'selected' : ''; ?>>
                                                        <?= $project->pro_name; ?>
                                                    </option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                               <div class="form-group">
                                                <label>Remark</label>
                                                <input type="text" name="remark" value="<?= $buyer->remark; ?>" class="form-control" />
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
        $.post("<?php echo base_url(); ?>/Admin/deletebuyer", {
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
        $.post("<?php echo base_url(); ?>/Admin/statusbuyer", {
          b_id: id,
          b_status: status,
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