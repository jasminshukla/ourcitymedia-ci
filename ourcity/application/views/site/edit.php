<div class="modal-dialog modal-lg" role="document">
  <div class="modal-content">
    <div class="modal-header">
      <h5 class="modal-title" id="exampleModalLabel">Edit Terms</h5>
      <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
    </div>
    <div class="modal-body">
                    <form class="form-bookmark" id="edit-site-form">
                  <div class="row g-2">
                    <div class="mt-0 col-md-12">
                      <p id="error"></p>
                    </div>
                    <div class="mb-3 mt-0 col-md-12">
                      <label for="bm-title">Terms</label>
                      <textarea class="form-control" name="condition"  id="condition" rows="10"><?php echo $data['terms']; ?></textarea>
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
$("#edit-site-form").submit(function(e){
  e.preventDefault();
 
  $.ajax({
      url: "<?php echo base_url('site/updateSite'); ?>",
      method: "POST",
      data: {
          condition:$('#condition').val(),
        id:$('#e_id').val(),
      },
      success:function(res){
        $('#editsiteModal').modal('toggle'); 
        $('#tb').html(res);
      }
  });
});
</script>