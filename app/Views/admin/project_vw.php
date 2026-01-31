<?php include("header.php"); ?>
<?php include("sidebar.php"); ?>

<!--=================================
Wrapper -->
 <div class="content-wrapper">
    <!-- Dashboard Header -->
    <!-- For an image header add the class 'content-header-media' and an image as in the following example -->



    <div class="uk-grid-small" uk-grid>
        <div class="uk-width-1-3@m">
            <div class="uk-card  uk-card-default uk-card-small">
                <div class="modal-header">
                    <h4 class="modal-title">Add Project</h4>
                </div>
                <form action="<?php echo base_url(); ?>/admin/addproject" method="post">
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Project Name</label>
                            <input type="text" name="pro_name" class="uk-input" required>
                        </div>
                        <div class="form-group">
                            <label>Address</label>
                            <input type="text" name="address" class="uk-input" required>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Submit</button>

                        </div>
                </form>

            </div>
        </div>
    </div>
    <div class="uk-width-expand@m">
        <div class="uk-card uk-card-body uk-card-default uk-card-small">

            <h3>Project</h3>
            <div class="table-responsive">
                <table id="example-datatable" class="table table-vcenter table-condensed table-bordered">
                    <thead>
                        <tr>
                            <th class="text-center">SlNo.</th>
                            <th class="text-center">Project Name</th>
                            <th class="text-center">Address</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Action</th>
                            <th style="display:none"></th>
                            <th style="display:none"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $i = 1;
                        foreach ($Allproject as $project) {

                        ?>
                            <tr>
                                <td class="text-center"><?= $i++; ?></td>
                                <td><?= $project->pro_name; ?></td>
                                <td><?= $project->address; ?></td>
                                 <td class="text-center">
                <?php if ($project->status == 0) { ?>
                  <button type="button" class="btn btn-danger" onclick="updateStatus('<?= $project->pro_id; ?>', '1')">Deactivate</button>
                <?php } else { ?>
                  <button type="button" class="btn btn-success" onclick="updateStatus('<?= $project->pro_id; ?>', '0')">Active</button>
                <?php } ?>
              </td>
                                <td class="text-center">
                                    <div class="btn-group">

                                        <a href="#modal-center<?= $project->pro_id; ?>" uk-toggle title="Edit" class="btn btn-xs btn-default"><i class="fa fa-pencil"></i></a>
                                       <button class="btn btn-xs btn-danger" onclick="deleteRecord('<?= $project->pro_id; ?>')"><i class="fa fa-times"></i></button>
                                    </div>
                                </td>
                                <th style="display:none"></th>
                                <th style="display:none"></th>
                            </tr>
                        <?php } ?>


                    </tbody>
                </table>



                <?php  foreach ($Allproject as $project) { ?>

                    <div id="modal-center<?= $project->pro_id; ?>" class="uk-flex-top" uk-modal>
                        <div class="uk-modal-dialog uk-modal-body uk-margin-auto-vertical">

                            <button class="uk-modal-close-default" type="button" uk-close></button>
                            <?php if (session()->getFlashdata('uid') == $project->pro_id) : ?>
                                <div class="alert alert-warning">
                                    <?= session()->getFlashdata('msg') ?>
                                </div>
                            <?php endif; ?>


                            <form action="<?php echo base_url(); ?>/admin/editproject" method="post">
                                <div class="modal-body uk-text-left">
                                    <input type="hidden" value="<?= $project->pro_id; ?>" name="pro_id">
                                    <div class="form-group">
                                        <label>Enter Project</label>
                                        <input type="text" name="pro_name" value="<?= $project->pro_name; ?>" class="form-control" />
                                    </div>
                                    <div class="form-group">
                                        <label>Address</label>
                                        <input type="text" name="address" value="<?= $project->address; ?>" class="form-control" />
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
        $.post("<?php echo base_url(); ?>/Admin/deleteproject", {
          user_id: id,
        }).done(function(response) {
          Swal.fire("Deleted!", "The Project has been deleted.", "success").then(() => {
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
        $.post("<?php echo base_url(); ?>/Admin/statusproject", {
          pro_id: id,
          pro_status: status,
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