<div class="modal-dialog modal-lg" role="document">
  <div class="modal-content">
    <div class="modal-header">
      <h5 class="modal-title" id="exampleModalLabel">Edit User</h5>
      <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
    </div>
    <div class="modal-body">
    <form class="form-bookmark" id="edit-user-form">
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
                      <input class="form-control" id="mobile" type="text" pattern="[1-9]{1}[0-9]{9}" title="Enter 10 digit mobile number" maxlength="10" required="" value="<?= $data['mobile']; ?>" name="mobile">
                    </div>
                    <div class="mb-3 mt-0 col-md-12">
                      <label for="bm-title">Password</label>
                      <input class="form-control" id="password" type="password" required="" value="<?= $data['password']; ?>" name="password">
                    </div>
                     <div class="mb-3 mt-0 col-md-12">
                      <label for="bm-title">Address</label>
                      <textarea class="form-control" id="address" type="text" required=""   name="address"><?= $data['address']; ?></textarea>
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
                      <label for="bm-title">Pincode</label>
                      <input class="form-control" id="pincode" name="pincode" type="text" pattern="^[1-9][0-9]{5}$" title="minimum 6 digits are allowed" maxlength="6" value="<?= $data['pincode']; ?>" required="">
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Profile Pic</label>
                      <input class="form-control" id="pic" name="pic" type="file" >
                      <img src ="<?= base_url('assets/uploads/'.$data['profile_pic'].''); ?>" height="50" >
                    </div>
  
  </div>
  
      <input type="hidden" id="e_id" name="e_id" value="<?= $data['id']; ?>">
      <button class="btn btn-secondary" type="submit">Save</button>
      <button class="btn btn-primary" type="button" data-bs-dismiss="modal">Cancel</button>
    </form>
    </div>
  </div>
</div>
<script>

  $("#edit-user-form").submit(function(e){
  e.preventDefault();
  disableButton();
 $.ajax({
      url: "<?php echo base_url('User/updateUser'); ?>",
      method: "POST",
     data:  new FormData(this),
      cache: false,
      contentType: false,
      processData: false,
      success:function(res){
        enableButton();
        $('#editUserModal').modal('toggle'); 
        $('#tb').html(res);
      }
  });

});
$('#editUserModal').modal({
           backdrop: 'static',
           keyboard: false
    })
</script>