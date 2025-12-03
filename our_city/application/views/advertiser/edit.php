<div class="modal-dialog modal-lg" role="document">
  <div class="modal-content">
    <div class="modal-header">
      <h5 class="modal-title" id="exampleModalLabel">Edit Project</h5>
      <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
    </div>
    <div class="modal-body">
    <form class="form-bookmark" id="edit-advertiser-form">
                  <div class="row g-2">
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Name</label>
                      <input class="form-control" id="e_name" type="text" required="" value="<?= $data['name'];?>">
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Email</label>
                      <input class="form-control" id="e_email" type="email" required="" value="<?= $data['email'];?>">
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
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Pincode</label>
                      <input class="form-control" id="e_pincode" type="number" value="<?= $data['pincode']; ?>">
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Country <span class="text-danger">*</span></label>
                      <select name="country" class="countries form-control" id="countryId">
                        <option value="">Select Country</option>
                    </select>                    
                    </div>
                                       <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">State</label>
<select name="state" class="states form-control" id="stateId">
      <option value="">Select State</option>
  </select>                    </div>
                   <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">City</label>
<select name="city" class="cities form-control" id="cityId">
      <option value="">Select City</option>
  </select>    
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Company Name</label>
                      <input class="form-control" id="e_company_name" type="text" value="<?= $data['company_name']; ?>">
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">GST No.</label>
                      <input class="form-control" id="e_gst_no" type="number" value="<?= $data['gst_no']; ?>">
                    </div>
                  </div>
                  <input class="form-control" id="e_id" type="hidden" value="<?= $data['id']; ?>">
                  <button class="btn btn-secondary" type="submit">Save</button>
                  <button class="btn btn-primary" type="button" data-bs-dismiss="modal">Cancel</button>
                </form>
    </div>
  </div>
</div>
<script>
  $("#edit-advertiser-form").submit(function(e){
  e.preventDefault();
  
    var mobileNum = $('#e_mobile').val();
var validateMobNum= /^\d*(?:\.\d{1,2})?$/;
if (validateMobNum.test(mobileNum ) && mobileNum.length == 10) {
 var file_data = $('#pic').prop('files')[0]
    $.ajax({
      url: "<?php echo base_url('advertiser/updateAdvertiser'); ?>",
      method: "POST",
      data: {
          name:$('#e_name').val(),
          email:$('#e_email').val(),
          mobile:$('#e_mobile').val(),
          ccode:$('#e_ccode').val(),
          address:$('#e_address').val(),
          pincode:$('#e_pincode').val(),
          city:$('.cities').val(),
          state:$('.states').val(),
          country:$('.countries').val(),
          company_name:$('#e_company_name').val(),
          gst_no:$('#e_gst_no').val(),
          id:$('#e_id').val(),
      },
      success:function(res){
        $('#editAdvertiserModal').modal('toggle'); 
        $('#tb').html(res);
      }
  }); 
}
else {
    $('#error').html('<span class="text-danger">Enter 10 digit mobile number</span>');
    return false;
}


});
</script>