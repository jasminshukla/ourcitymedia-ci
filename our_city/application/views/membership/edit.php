<div class="modal-dialog modal-lg" role="document">
  <div class="modal-content">
    <div class="modal-header">
      <h5 class="modal-title" id="exampleModalLabel">Edit Membership</h5>
      <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
    </div>
    <div class="modal-body">
    <form class="form-bookmark" id="edit-Membership-form">
        <div class="row g-2">
                    <div class="mt-0 col-md-12">
                      <p id="error"></p>
                    </div>
                    <div class="row g-2">
                    <div class="mt-0 col-md-12">
                      <p id="error"></p>
                    </div>
                    <div class="mb-3 mt-0 col-md-12">
                      <label for="bm-title">Package Name</label>
                      <input class="form-control" id="epackage_name" type="text" value="<?= $data['package_name']; ?>" required="">
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Package Price</label>
                      <input class="form-control" id="epackage_price" type="text" value="<?= $data['package_price']; ?>" required="">
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Duration</label>
                      <input class="form-control" id="eduration" type="time" value="<?= $data['duration']; ?>" required="">
                    </div>
                    <div class="mb-3 mt-0 col-md-12">
                      <label for="bm-title">Package Description</label>
                      <input class="form-control" id="epackage_description" value="<?= $data['package_description']; ?>" type="text" required="">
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
<script src="<?= base_url('assets/js/countrystatecity.js');?>"></script>
<script>
  $("#edit-Membership-form").submit(function(e){
  e.preventDefault();
  if ($('#epackage_name').val().indexOf("bhai") >= 0 || $('#epackage_name').val().indexOf("ben") >= 0){
    $('#epackage_name').focus();
    $('#error').html('<span class="text-danger">"bhai" and "ben" words are restricted!!</span>');
    return false;
  }
  $.ajax({
      url: "<?php echo base_url('Membership/updateMembership'); ?>",
      method: "POST",
      data: {
       package_name:$('#epackage_name').val(),
          package_price:$('#epackage_price').val(),
          duration:$('#eduration').val(),
          package_description:$('#epackage_description').val(),
        id:$('#e_id').val(),
      },
      success:function(res){
        $('#editMembershipModal').modal('toggle'); 
        $('#tb').html(res);
      }
  });
});
</script>