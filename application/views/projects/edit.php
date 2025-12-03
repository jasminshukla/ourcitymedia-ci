<div class="modal-dialog modal-lg" role="document">
  <div class="modal-content">
    <div class="modal-header">
      <h5 class="modal-title" id="exampleModalLabel">Edit Project</h5>
      <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
    </div>
    <div class="modal-body">
      <form class="form-bookmark" id="edit-project-form">
        <div class="row g-2">
          <div class="mb-3 mt-0 col-md-12">
            <label for="bm-title">Name</label>
            <input class="form-control" id="e_name" type="text" value="<?= $data['name'] ?>" required="">
          </div>
          <div class="mb-3 mt-0 col-md-12">
            <label>Description</label>
            <textarea class="form-control" id="e_description" required=""><?= $data['description']; ?></textarea>
          </div>
          <div class="form-group row">
            <label class="col col-form-label">Disabled</label>
            <div class="col-lg-9">
              <div class="element-type grp-btns" data-bs-toggle="buttons">
                <label class="btn btn-light">
                  <input type="radio" name="e_is_disabled" value="1" <?= ($data['is_disabled'] == '1') ? "checked" : ""; ?>> yes
                </label>
                <label class="btn btn-light">
                  <input type="radio" name="e_is_disabled" value="0" <?= ($data['is_disabled'] == '0') ? "checked" : ""; ?>> no
                </label>
              </div>
            </div>
          </div>
        </div>
        <input type="hidden" id="e_id" value="<?= $data['id']; ?>">
        <button class="btn btn-secondary" type="submit">Save</button>
        <button class="btn btn-primary" type="button" data-bs-dismiss="modal">Cancel</button>
      </form>
    </div>
  </div>
</div>
<script>
  $("#edit-project-form").submit(function(e){
  e.preventDefault();
  disableButton();
  $.ajax({
      url: "<?php echo base_url('project/updateProject'); ?>",
      method: "POST",
      data: {
          name:$('#e_name').val(),
          description:$('#e_description').val(),
          is_disabled:$("input[name='e_is_disabled']:checked").val(),
          id:$('#e_id').val(),
      },
      success:function(res){
        $('#editProjectModal').modal('toggle'); 
        $('#tb').html(res);
      }
  });
});
</script>