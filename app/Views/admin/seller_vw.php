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
                        <h4 class="modal-title">Add Seller</h4>
                    </div>
<form action="<?= base_url(); ?>/admin/addseller" method="post">
    <div class="modal-body">
        <?php $errors = session()->getFlashdata('errors'); ?>

        <div class="form-group">
            <label>Seller Name</label>
            <input type="text" name="name" class="uk-input" value="<?= old('name') ?>" required>
            <?php if (!empty($errors['name'])) : ?>
                <span class="text-danger"><?= $errors['name']; ?></span>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="text" name="email" class="uk-input" value="<?= old('email') ?>">
            <?php if (!empty($errors['email'])) : ?>
                <span class="text-danger"><?= $errors['email']; ?></span>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label>Contact</label>
            <input type="text" name="contact" class="uk-input" value="<?= old('contact') ?>" required>
            <?php if (!empty($errors['contact'])) : ?>
                <span class="text-danger"><?= $errors['contact']; ?></span>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label>Alternate Contact No</label>
            <input type="text" name="alt_c_no" class="uk-input" value="<?= old('alt_c_no') ?>">
            <?php if (!empty($errors['alt_c_no'])) : ?>
                <span class="text-danger"><?= $errors['alt_c_no']; ?></span>
            <?php endif; ?>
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
            <?php if (!empty($errors['p_id'])) : ?>
                <span class="text-danger"><?= $errors['p_id']; ?></span>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label>Remark</label>
            <input type="text" name="remark" class="uk-input" value="<?= old('remark') ?>" required>
            <?php if (!empty($errors['remark'])) : ?>
                <span class="text-danger"><?= $errors['remark']; ?></span>
            <?php endif; ?>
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
                    <h3>Seller</h3>
                    <div class="table-responsive">
                        <table id="example-datatable" class="table table-vcenter table-condensed table-bordered">
                            <thead>
                                <tr>
                                    <th class="text-center">SlNo.</th>
                                    <th class="text-center">Seller Name</th>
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
                                foreach ($Allseller as $seller) { ?>
                                    <tr>
                                        <td class="text-center"><?= $i++; ?></td>
                                        <td><?= $seller->s_name; ?></td>
                                        <td><?= $seller->pro_name; ?></td>
                                        <td><?= $seller->email; ?></td>
                                        <td><?= $seller->contact; ?></td>
                                        <td><?= $seller->alt_c_no; ?></td>
                                        <td><?= $seller->remark; ?></td>
                                        <td class="text-center">
                                            <?php if ($seller->status == 0) { ?>
                                                <button type="button" class="btn btn-danger" onclick="updateStatus('<?= $seller->s_id; ?>', '1')">Deactivate</button>
                                            <?php } else { ?>
                                                <button type="button" class="btn btn-success" onclick="updateStatus('<?= $seller->s_id; ?>', '0')">Active</button>
                                            <?php } ?>
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group">
                                                <a href="#modal-center<?= $seller->s_id; ?>" uk-toggle title="Edit" class="btn btn-xs btn-default"><i class="fa fa-pencil"></i></a>
                                                <button class="btn btn-xs btn-danger" onclick="deleteRecord('<?= $seller->s_id; ?>')"><i class="fa fa-times"></i></button>
                                            </div>
                                        </td>
                                        <th style="display:none"></th>
                                        <th style="display:none"></th>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>

                        <!-- Modals for Editing Project -->
                        <?php foreach ($Allseller as $seller) { ?>
                            <div id="modal-center<?= $seller->s_id; ?>" class="uk-flex-top" uk-modal>
                                <div class="uk-modal-dialog uk-modal-body uk-margin-auto-vertical">
                                    <button class="uk-modal-close-default" type="button" uk-close></button>
                                    <?php if (session()->getFlashdata('uid') == $seller->s_id) : ?>
                                        <div class="alert alert-warning">
                                            <?= session()->getFlashdata('msg') ?>
                                        </div>
                                    <?php endif; ?>
                                    <form action="<?php echo base_url(); ?>/admin/editseller" method="post">
                                        <div class="modal-body uk-text-left">
                                            <input type="hidden" value="<?= $seller->s_id; ?>" name="s_id">
                                        <div class="form-group">
                                            <label>Select Project</label>
                                            <select class="form-control" name="p_id" id="p_id">
                                                <option value="">- Select -</option>
                                                <?php foreach ($Allproject as $project) { ?>
                                                    <option value="<?= $project->pro_id; ?>" 
                                                        <?= ($seller->p_id == $project->pro_id) ? 'selected' : ''; ?>>
                                                        <?= $project->pro_name; ?>
                                                    </option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                            <div class="form-group">
                                                <label>Seller Name</label>
                                                <input type="text" name="name" value="<?= $seller->s_name; ?>" class="form-control" />
                                            </div>
                                            <div class="form-group">
                                                <label>Email</label>
                                                <input type="text" name="email" value="<?= $seller->email; ?>" class="form-control" />
                                            </div>
                                               <div class="form-group">
                                                <label>Contact No</label>
                                                <input type="text" name="contact" value="<?= $seller->contact; ?>" class="form-control" />
                                            </div>
                                            <div class="form-group">
                                                <label>Alt Contact</label>
                                                <input type="text" name="alt_c_no" value="<?= $seller->alt_c_no; ?>" class="form-control" />
                                            </div>
                                               <div class="form-group">
                                                <label>Remark</label>
                                                <input type="text" name="remark" value="<?= $seller->remark; ?>" class="form-control" />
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
        $.post("<?php echo base_url(); ?>/Admin/deleteseller", {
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
        $.post("<?php echo base_url(); ?>/Admin/statusseller", {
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