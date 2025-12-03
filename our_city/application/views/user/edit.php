<div class="modal-dialog modal-lg" role="document">
  <div class="modal-content">
    <div class="modal-header">
      <h5 class="modal-title" id="exampleModalLabel">Edit Project</h5>
      <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
    </div>
    <div class="modal-body">
    <form class="form-bookmark" id="edit-staff-form">
        <div class="row g-2">
                    <div class="mt-0 col-md-12">
                      <p id="error"></p>
                    </div>
                    <div class="mb-3 mt-0 col-md-12">
                      <label for="bm-title">Fullname</label>
                      <input class="form-control" id="fullname" type="text" required="" value="<?= $data['fullname']; ?>" name="fullname">
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Email</label>
                      <input class="form-control" id="emailid" type="email" required="" value="<?= $data['emailid']; ?>" name="emailid">
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Mobile</label>
                      <input class="form-control" id="mobile" type="text" required="" value="<?= $data['mobile']; ?>" name="mobile">
                    </div>
                    <div class="mb-3 mt-0 col-md-12">
                      <label for="bm-title">Password</label>
                      <input class="form-control" id="password" type="password" required="" value="<?= $data['password']; ?>" name="password">
                    </div>
                     <div class="mb-3 mt-0 col-md-12">
                      <label for="bm-title">Address</label>
                      <textarea class="form-control" id="address" type="text" required=""   name="address"><?= $data['address']; ?></textarea>
                    </div>
                   <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Country</label>
 <select name="country" class="countries form-control" id="countryId" name="countryId">
               <option value="">Select Country</option>
                    </select>                    
                    </div>
                                       <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">State</label>
<select name="state" class="states form-control" id="stateId" name="stateId">
 <option value="">Select State</option>
 </select>                    </div>
                   <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">City</label>
<select name="city" class="cities form-control" id="cityId" name="cityId">
     <option value="">Select City</option>
          <!--<option <?php  if($data['city']){  ?>value="<?php echo $data['city']; ?>" <?php } else { ?> value="" <?php } ?> ><?php  if($data['city']){ echo $data['city']; } else { ?>Select City <?php } ?></option>-->

  </select>                   
  </div>

                     <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Pincode</label>
                      <input class="form-control" id="pincode" name="pincode" type="text" value="<?= $data['pincode']; ?>" required="">
                    </div>
                    <div class="mb-3 mt-0 col-md-12">
                      <label for="bm-title">Profile Pic</label>
                      <input class="form-control" id="pic" name="pic" type="file"  required="">
                      <img src ="<?= base_url('assets/uploads'.$data['profile_pic'].''); ?>"  >
                    </div>
  
  </div>
  
      <input type="hidden" id="e_id" name="e_id" value="<?= $data['id']; ?>">
       <input type="hidden" id="con" name="con" value="<?= $data['country']; ?>">
        <input type="hidden" id="cid" name="cid" value="<?= $data['city']; ?>">
         <input type="hidden" id="sid" name="sid" value="<?= $data['state']; ?>">
      <button class="btn btn-secondary" type="submit">Save</button>
      <button class="btn btn-primary" type="button" data-bs-dismiss="modal">Cancel</button>
    </form>
    </div>
  </div>
</div>
<script src="<?= base_url('assets/js/countrystatecity.js');?>"></script>
<script>


  $("#edit-staff-form").submit(function(e){
  e.preventDefault();
  if ($('#fullname').val().indexOf("bhai") >= 0 || $('#fullname').val().indexOf("ben") >= 0){
    $('#fullname').focus();
    $('#error').html('<span class="text-danger">"bhai" and "ben" words are restricted!!</span>');
    return false;
  }
  
  var mobileNum = $('#mobile').val();
var validateMobNum= /^\d*(?:\.\d{1,2})?$/;
if (validateMobNum.test(mobileNum ) && mobileNum.length == 10) {
 $.ajax({
      url: "<?php echo base_url('User/updateUser'); ?>",
      method: "POST",
     data:  new FormData(this),
      cache: false,
      contentType: false,
      processData: false,
      success:function(res){
        $('#editStaffModal').modal('toggle'); 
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