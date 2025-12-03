<div class="modal-dialog modal-lg" role="document">
  <div class="modal-content">
    <div class="modal-header">
      <h5 class="modal-title" id="exampleModalLabel">Edit Membership</h5>
      <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
    </div>
    <div class="modal-body">
      <form class="form-bookmark" id="edit-Membership-form">
          <div class="row g-2">
            <div class="mb-3 mt-0 col-md-12">
              <label for="bm-title">Package Name</label>
              <input class="form-control" id="epackage_name" type="text" value="<?= $data['package_name']; ?>" required="">
            </div>
            <div class="mb-3 mt-0 col-md-6">
              <label for="bm-title">Package Price</label>
              <input class="form-control" id="epackage_price" type="number" value="<?= $data['package_price']; ?>" required="">
            </div>
            <div class="mb-3 mt-0 col-md-6">
              <label for="bm-title">Duration</label>
              <select class="form-control" id="eduration" required="">
                <option value="">Select</option>
                <option value="1 month" <?= ($data['duration'] == '1 month') ? "selected" : "";  ?>>1 month</option>
                <option value="1 year" <?= ($data['duration'] == '1 year') ? "selected" : "";  ?>>1 year</option>
              </select>
            </div>
            <div class="mb-3 mt-0 col-md-12">
              <label for="bm-title">Package Description</label>
              <input class="form-control" id="epackage_description" value="<?= $data['package_description']; ?>" type="text" required="">
            </div>
            
          </div>
          
          <input type="hidden" id="e_id" value="<?= $data['id']; ?>">
          <button class="btn btn-secondary" type="submit">Update</button>
          <button class="btn btn-primary" type="button" data-bs-dismiss="modal">Cancel</button>
      </form>
    </div>
  </div>
</div>
<script src="<?= base_url('assets/js/countrystatecity.js');?>"></script>
<script>
  $("#edit-Membership-form").submit(function(e){
  e.preventDefault();
  disableButton();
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
        enableButton();
        $('#editMembershipModal').modal('toggle'); 
        $('#tb').html(res);
      }
  });
});
$('#editMembershipModal').modal({
           backdrop: 'static',
           keyboard: false
    })
</script>