<div class="modal-dialog modal-lg" role="document">
  <div class="modal-content">
    <div class="modal-header">
      <h5 class="modal-title" id="exampleModalLabel">Edit Coupon vendor</h5>
      <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
    </div>
    <div class="modal-body">
    <form class="form-bookmark" id="edit-coupon-vendor-form">
                  <div class="row g-2">
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Name</label>
                      <input class="form-control" id="e_name" type="text" required="" value="<?= $data['name'];?>" required>
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Email</label>
                      <input class="form-control" id="e_email" type="email" required="" value="<?= $data['email'];?>" required>
                    </div>
                    <?php 
                      $mob = explode( ' ', $data['mobile']);
                      $ccode = $mob[0];
                      $contact = $mob[1];
                      ?>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Country Code</label>
                        <select class="form-control select2" name="e_ccode"  id="e_ccode" required>
                            <option value="">Select</option>
                            <?php foreach (getCountryWithPhoneCode() as $ccodekey => $ccodevalue): ?>
                                <option data-atr="<?= $ccodevalue['code'].' +'.$ccodevalue['phone']?>" data-ctr="<?= $ccodevalue['name'].' (+'.$ccodevalue['phone'].')' ?>" value="<?= $ccodevalue['phone'] ?>"  <?php if($ccodevalue['phone'] == $ccode){ echo "selected"; } ?>  ><?= $ccodevalue['name'].' (+'.$ccodevalue['phone'].')' ?></option>
                            <?php endforeach ?>   
                        </select>
                      </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Mobile</label>
                      <input name="mobile"  id="e_mobile" class="form-control" type="number" pattern="[1-9]{1}[0-9]{9}" title="Enter 10 digit mobile number" placeholder="Mobile number" required value="<?= $contact; ?>" >
                    </div>
                    <div class="mb-3 mt-0 col-md-12">
                      <label>Address</label>
                      <textarea class="form-control" id="e_address" required=""><?= $data['address']; ?></textarea>
                    </div>
                    <div class="mb-3 mt-0 col-md-12">
                      <label for="bm-title">Pincode</label>
                      <input class="form-control" id="e_pincode" type="number" value="<?= $data['pincode']; ?>" required>
                    </div>
                    <div class="mb-3 mt-0 col-md-4">
                      <label for="bm-title">Country</label>
                        <select name="country" class="form-control" id="e_country" onchange="fetch_state(this.value)">
                            <option value="">Select Country</option>
                            <?php foreach($countries as $country){ ?>
                              <option value="<?= $country['id']; ?>" <?= ($data['country'] == $country['id']) ? "selected" : "" ?>><?= $country['name']; ?></option>
                            <?php } ?>
                        </select>                     
                    </div>
                    <div class="mb-3 mt-0 col-md-4">
                      <label for="bm-title">State</label>
                      <select name="state" class="state form-control" id="e_state" onchange="fetch_city(this.value)">
                          <option value="">Select State</option>
                          <?php foreach($states as $state){ ?>
                              <option value="<?= $state['id']; ?>" <?= ($data['state'] == $state['id']) ? "selected" : "" ?>><?= $state['name']; ?></option>
                          <?php } ?>
                      </select>                    
                    </div>
                    <div class="mb-3 mt-0 col-md-4">
                      <label for="bm-title">City</label>
                      <select name="city" class="city form-control" id="e_city">
                          <option value="">Select City</option>
                          <?php foreach($cities as $city){ ?>
                              <option value="<?= $city['id']; ?>" <?= ($data['city'] == $city['id']) ? "selected" : "" ?>><?= $city['name']; ?></option>
                          <?php } ?>
                      </select>                 
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Company Name</label>
                      <input class="form-control" id="e_company_name" type="text" value="<?= $data['company_name']; ?>" required>
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">GST No.</label>
                      <input class="form-control" id="e_gst_no" type="number" value="<?= $data['gst_no']; ?>" required>
                    </div>
                  </div>
                  
      <input type="hidden" id="e_id" value="<?= $data['id']; ?>">
                  <input class="form-control" id="e_id" type="hidden" value="<?= $data['id']; ?>">
                  <button class="btn btn-secondary" type="submit">Save</button>
                  <button class="btn btn-primary" type="button" data-bs-dismiss="modal">Cancel</button>
                </form>
    </div>
  </div>
</div>

<script>


  $("#edit-coupon-vendor-form").submit(function(e){
  e.preventDefault();
  disableButton();
  $.ajax({
      url: "<?php echo base_url('coupon/updateCouponVendor'); ?>",
      method: "POST",
      data: {
          name:$('#e_name').val(),
          email:$('#e_email').val(),
          mobile:$('#e_mobile').val(),
          ccode:$('#e_ccode').val(),
          address:$('#e_address').val(),
          pincode:$('#e_pincode').val(),
          country:$('#e_country').val(),
          state:$('#e_state').val(),
          city:$('#e_city').val(),
          company_name:$('#e_company_name').val(),
          gst_no:$('#e_gst_no').val(),
          id:$('#e_id').val(),
      },
      success:function(res){
        enableButton();
        $('#editCouponVendorModal').modal('toggle'); 
        $('#tb').html(res);
      }
  });
});
$('#editCouponVendorModal').modal({
    backdrop: 'static',
    keyboard: false
  })
</script>