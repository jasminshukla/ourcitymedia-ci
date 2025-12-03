<div class="modal-dialog modal-lg" role="document">
  <div class="modal-content">
    <div class="modal-header">
      <h5 class="modal-title" id="exampleModalLabel">Edit Coupon</h5>
      <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
    </div>
    <div class="modal-body">
      <form class="form-bookmark" id="edit-coupon-form">
          <div class="row g-2">
            <div class="mb-3 mt-0 col-md-6">
              <label for="bm-title">Coupon Vendors</label>
              <select id="vendor_id" name="vendor_id" class="form-control" required>
                <option value="">Select</option>
                <?php foreach($vendors as $vendor){ ?>
                <option value="<?= $vendor['id'] ?>" <?= ($data['vendor_id'] == $vendor['id']) ? "selected" : ""; ?>><?= $vendor['name']; ?></option>
                <?php } ?>
              </select>  
            </div>
            <div class="mb-3 mt-0 col-md-6">
              <label for="bm-title">Coupon Code</label>
              <input class="form-control" name="coupon_code" id="coupon_code" type="text" value="<?= $data['coupon_code']; ?>" required="">
            </div>
            <div class="mb-3 mt-0 col-md-12">
              <label for="bm-title">Banner</label>
              <input class="form-control" name="banner" id="banner" type="file" value="<?= $data['banner']; ?>">
              <?php if(!empty($data['banner'])) { ?>
                    <img src="<?= base_url('assets/uploads/'.$data['banner'].'');?>" alt="<?= $data['banner']; ?>" height="50">
                <?php } ?> 
            </div>
            <div class="mb-3 mt-0 col-md-6">
              <label for="bm-title">Start Date</label>
              <input class="form-control" name="startdate" id="startdate" type="date" value="<?= $data['startdate']; ?>" required="">
            </div>
            <div class="mb-3 mt-0 col-md-6">
              <label for="bm-title">End Date</label>
              <input class="form-control" name="enddate" id="enddate" type="date" value="<?= $data['enddate']; ?>" required="">
            </div>
            <div class="mb-3 mt-0 col-md-12">
              <label for="bm-title">Description</label>
              <textarea class="form-control" name="description"><?= $data['description']; ?></textarea>
            </div>
          </div>
          <input type="hidden" name="id" value="<?= $data['id']; ?>">
          <button class="btn btn-secondary" type="submit">Save</button>
          <button class="btn btn-primary" type="button" data-bs-dismiss="modal">Cancel</button>
        </form>
    </div>
  </div>
</div>
<script>
  $("#edit-coupon-form").submit(function(e){
  e.preventDefault();
  disableButton();
  $.ajax({
      url: "<?php echo base_url('coupon/updateCoupon'); ?>",
      method: "POST",
      data:  new FormData(this),
      cache: false,
      contentType: false,
      processData: false,
      success:function(res){
        $('#editCouponModal').modal('toggle'); 
        $('#tb').html(res);
      }
  });
});
$('#editCouponModal').modal({
    backdrop: 'static',
    keyboard: false
  })
</script>