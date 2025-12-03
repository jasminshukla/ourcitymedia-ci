<div class="modal-dialog modal-lg" role="document">
  <div class="modal-content">
    <div class="modal-header">
      <h5 class="modal-title" id="exampleModalLabel">Edit Project</h5>
      <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
    </div>
    <div class="modal-body">
                    <form class="form-bookmark" id="edit-privacy-form">
                  <div class="row g-2">
                    <div class="mt-0 col-md-12">
                      <p id="error"></p>
                    </div>
                    <div class="mb-3 mt-0 col-md-12">
                      <label for="bm-title">Privacy</label>
                      <textarea class="form-control" name="privacy"  id="privacy" rows="10"><?php echo $data['privacy']; ?></textarea>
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
$("#edit-privacy-form").submit(function(e){
  e.preventDefault();
  disableButton();
 
  $.ajax({
      url: "<?php echo base_url('Site/updatePrivacy'); ?>",
      method: "POST",
      data: {
          privacy:$('#privacy').val(),
        id:$('#e_id').val(),
      },
      success:function(res){
        $('#editprivacyModal').modal('toggle'); 
        $('#tb').html(res);
      }
  });
});
</script>