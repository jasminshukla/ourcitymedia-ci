<div class="modal-dialog modal-lg" role="document">
  <div class="modal-content">
    <div class="modal-header">
      <h5 class="modal-title" id="exampleModalLabel">Edit Property Type</h5>
      <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
    </div>
    <div class="modal-body">
      <form class="form-bookmark" id="edit-property-type-form">
        <div class="row g-2">
          <div class="mb-3 mt-0 col-md-12">
            <label for="bm-title">Name</label>
            <input class="form-control" id="e_name" type="text" value="<?= $data['name'] ?>" required="">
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
  $("#edit-property-type-form").submit(function(e){
  e.preventDefault();
  disableButton();
  $.ajax({
      url: "<?php echo base_url('master/updatePropertyType'); ?>",
      method: "POST",
      data: {
          name:$('#e_name').val(),
          id:$('#e_id').val(),
      },
      success:function(res){
        enableButton();
        $('#editPropertyTypeModal').modal('toggle'); 
        $('#tb').html(res);
      }
  });
});
</script>