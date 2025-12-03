        <div class="page-body">
          <div class="container-fluid">
            <div class="page-title">
              <div class="row">
                <div class="col-6">
                  <h3>Vendor</h3>
                </div>
              </div>
            </div>
          </div>
          <!-- Container-fluid starts-->
          <div class="container-fluid">
            <div class="row">
              <div class="col-sm-12">
                <div class="card">
                  <div class="card-header">
                  <div class="row">
                  <div class="col-sm-6">
                    <h5>Vendor</h5>
                  </div>
                  <div class="col-sm-6 text-right">
                    <button class="btn btn-success rounded add-btn" type="button" onclick="addVendor()"><i class="fa fa-plus"></i> Add Vendor</button>
                   </div>
                 </div>
                  </div>
                  <div class="card-body">
                    <div class="table-responsive" id="tb">
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-- Container-fluid Ends-->
        </div>
        <!-- Modal -->
        <div class="modal fade modal-bookmark" id="addVendorModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add Vendor</h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <form class="form-bookmark" id="add-vendor-form">
                  <div class="row g-2">
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Name <span class="text-danger">*</span></label>
                      <input class="form-control" id="name" type="text" name="name" required>
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Email <span class="text-danger">*</span></label>
                      <input class="form-control" id="email" type="email" name="email" required>
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Contact Name <span class="text-danger">*</span></label>
                      <input name="contact_name"  id="contact_name" class="form-control" type="text" required>
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Contact Mobile <span class="text-danger">*</span></label>
                      <input name="contact_mobile"  id="contact_mobile" class="form-control" type="text" pattern="[1-9]{1}[0-9]{9}" title="Enter 10 digit mobile number" required>
                    </div>
                    <div class="mb-3 mt-0 col-md-12">
                      <label for="bm-title">Password <span class="text-danger">*</span></label>
                      <input name="password"  id="password" class="form-control" type="password" required>
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Icon</label>
                      <input class="form-control" name="icon" id="icon" type="file">
                    </div> 
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Banner</label>
                      <input class="form-control" name="banner" id="banner" type="file">
                    </div>
                    <div class="mb-3 mt-0 col-md-4">
                      <label for="bm-title">Country <span class="text-danger">*</span></label>
                      <select name="country" class="form-control" id="country" onchange="fetch_state(this.value)" required>
                          <option value="">Select Country</option>
                          <?php foreach($countries as $country){ ?>
                            <option value="<?= $country['id']; ?>" required><?= $country['name']; ?></option>
                          <?php } ?>
                      </select>                   
                    </div>
                    <div class="mb-3 mt-0 col-md-4">
                      <label for="bm-title">State <span class="text-danger">*</span></label>
                      <select name="state" class="state form-control" id="state" onchange="fetch_city(this.value)" required>
                      </select>                    
                    </div>
                    <div class="mb-3 mt-0 col-md-4">
                      <label for="bm-title">City <span class="text-danger">*</span></label>
                      <select name="city" class="city form-control" id="city" required>
                      </select>                 
                    </div>
                    <div class="mb-3 mt-0 col-md-12">
                      <label for="bm-title">Address <span class="text-danger">*</span></label>
                      <textarea class="form-control" id="address" name="address" required></textarea>
                    </div>
                    <div class="mb-3 mt-0 col-md-12">
                      <label for="bm-title">Location <span class="text-danger">*</span></label>
                      <textarea class="form-control" id="location" name="location" required></textarea>
                    </div>
                    
                  </div>
                  <button class="btn btn-secondary" type="submit">Add</button>
                  <button class="btn btn-primary" type="button" data-bs-dismiss="modal">Cancel</button>
                </form>
              </div>
            </div>
          </div>
        </div>

        <!-- Modal -->
        <div class="modal fade modal-bookmark" id="editVendorModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Edit Vendor</h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
              <form class="form-bookmark" id="edit-vendor-form">
                  <div class="row g-2">
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Name <span class="text-danger">*</span></label>
                      <input class="form-control" id="e_name" type="text" name="name" required>
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Email <span class="text-danger">*</span></label>
                      <input class="form-control" id="e_email" type="email" name="email" required>
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Contact Name <span class="text-danger">*</span></label>
                      <input name="contact_name"  id="e_contact_name" class="form-control" type="text" required>
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Contact Mobile <span class="text-danger">*</span></label>
                      <input name="contact_mobile"  id="e_contact_mobile" class="form-control" type="text" pattern="[1-9]{1}[0-9]{9}" title="Enter 10 digit mobile number" required>
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Icon</label>
                      <input class="form-control" name="icon" id="e_icon" type="file" >
                      <img id="iconview" height="70" style="display:none;margin-top:20px">
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Banner</label>
                      <input class="form-control" name="banner" id="e_banner" type="file" >
                      <img id="bannerview" height="70" style="display:none;margin-top:20px">
                    </div>
                    <div class="mb-3 mt-0 col-md-4">
                      <label for="bm-title">Country <span class="text-danger">*</span></label>
                        <select name="country" class="form-control" id="e_country" onchange="fetch_state(this.value)" required>
                            <option value="">Select Country</option>
                            <?php foreach($countries as $country){ ?>
                              <option value="<?= $country['id']; ?>" required><?= $country['name']; ?></option>
                            <?php } ?>
                        </select>                     
                    </div>
                    <div class="mb-3 mt-0 col-md-4">
                      <label for="bm-title">State <span class="text-danger">*</span></label>
                      <select name="state" class="state form-control" id="e_state" onchange="fetch_city(this.value)" required>
                          <option value="">Select State</option>
                      </select>                    
                    </div>
                    <div class="mb-3 mt-0 col-md-4">
                      <label for="bm-title">City <span class="text-danger">*</span></label>
                      <select name="city" class="city form-control" id="e_city" required>
                          <option value="">Select City</option>
                      </select>                 
                    </div>
                    <div class="mb-3 mt-0 col-md-12">
                      <label for="bm-title">Address <span class="text-danger">*</span></label>
                      <textarea class="form-control" id="e_address" name="address" required></textarea>
                    </div>
                    <div class="mb-3 mt-0 col-md-12">
                      <label for="bm-title">Location <span class="text-danger">*</span></label>
                      <textarea class="form-control" id="e_location" name="location" required></textarea>
                    </div>
                  </div>
                  <input type="hidden" id="e_id" name="id">
                  <button class="btn btn-secondary" type="submit">Update</button>
                  <button class="btn btn-primary" type="button" data-bs-dismiss="modal">Cancel</button>
              </form>
              </div>
            </div>
          </div>
        </div>
<!-- Modal -->
<div class="modal fade modal-bookmark" id="changePasswordModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="exampleModalLabel">Change Password</h5>
              <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <form class="form-bookmark" id="change-password-form">
                <div class="row g-2">
                  <div class="mb-3 mt-0 col-md-6">
                    <label for="bm-title">New Password</label>
                    <input class="form-control" id="new_password" type="password" required="">
                  </div>
                  <div class="mb-3 mt-0 col-md-6">
                    <label for="bm-title">Confirm Password</label>
                    <input class="form-control" id="confirm_password" type="password" required="">
                  </div>
                  <input type="hidden" id="staff_id">
                </div>
                <button class="btn btn-secondary submit-btn" type="submit">Save</button>
                <button class="btn btn-primary cancel-btn" type="button">Cancel</button>
              </form>
            </div>
          </div>
        </div>
      </div>
<script>
  function addVendor()
  {
    $('#addVendorModal').modal('toggle'); 
    $('#add-vendor-form')[0].reset();
  }
$(document).ready(function(){
  $('#addVendorModal').modal({
           backdrop: 'static',
           keyboard: false
    })
    $('#editVendorModal').modal({
           backdrop: 'static',
           keyboard: false
    })
  $('#tb').load('<?= base_url('vendor/viewVendor'); ?>');
});


$("#add-vendor-form").submit(function(e){
  e.preventDefault();
  disableButton();
  $.ajax({
      url: "<?php echo base_url('vendor/addVendor'); ?>",
      method: "POST",
      data:  new FormData(this),
      cache: false,
      contentType: false,
      processData: false,
      dataType:'json',
      success:function(res){
        enableButton();
        if(res.return)
        {
          $('#addVendorModal').modal('toggle'); 
        $('#add-vendor-form')[0].reset();
          $('#tb').load('<?= base_url('vendor/viewVendor'); ?>');
          toastr.success(res.msg);
        }
        else
        {
          toastr.error(res.msg);
        }
      }
  });
})
function editVendor(id)
{
  $.ajax({
      url: "<?= base_url('vendor/editVendor'); ?>",
      method: "POST",
        dataType: 'json',
      data: {
          id:id
      },
      success:function(res){
          fetch_state(res.country,res.state);
          fetch_city(res.state,res.city);
          $("#e_id").val(res.id);
          $("#e_name").val(res.name);
          $("#e_email").val(res.email);
          $("#e_address").val(res.address);
          $("#e_location").val(res.location);
          $("#e_contact_name").val(res.contact_name);
          $("#e_contact_mobile").val(res.contact_mobile);
          $("#iconview").css('display','block');
          $("#iconview").attr("src", ""+res.icon+"");
          $("#iconview").val(res.icon);
          $("#bannerview").css('display','block');
          $("#bannerview").attr("src", ""+res.banner+"");
          $("#bannerview").val(res.banner);
      }
  });
};
$("#edit-vendor-form").submit(function(e){
  e.preventDefault();
  disableButton();
  $.ajax({
      url: "<?php echo base_url('vendor/updateVendor'); ?>",
      method: "POST",
      data:  new FormData(this),
      cache: false,
      contentType: false,
      processData: false,
      dataType:'json',
      success:function(res){
        enableButton();
        if(res.return)
        {
          $('#editVendorModal').modal('toggle'); 
          $('#tb').load('<?= base_url('vendor/viewVendor'); ?>');
          toastr.success(res.msg);
        }
        else
        {
          toastr.error(res.msg);
        }
      }
  });
})
function changePassword(id)
{
  $('#changePasswordModal').modal('toggle'); 
  $('#staff_id').val(id); 
};
$("#change-password-form").submit(function(e){
  e.preventDefault();
  disableButton();
  if($('#new_password').val() !== $('#confirm_password').val()){
    toastr.error("New Password and confirm password does not match");
    return false;
  }
  $.ajax({
      url: "<?php echo base_url('vendor/changePassword'); ?>",
      method: "POST",
      data: {
          id:$('#staff_id').val(),
          password:$('#new_password').val()
      },
      success:function(res){
        enableButton();
        $('#changePasswordModal').modal('toggle'); 
        $('#change-password-form')[0].reset();
        $('#tb').html(res);
        toastr.success("Password Changed Successfully");
      }
  });
});
function fetch_state(country_id,state_id) {
    $.ajax({
      url: "<?= base_url('dashboard/fetch_state'); ?>",
      method: "POST",
      data: {
        country_id: country_id,
        state_id: state_id
      },
      success: function(data) {
        if(state_id == null)
        {
          $(".state").html(data);
        }
        else
        {
          $("#e_state").html(data);
        }
      },
    });
  }
  function fetch_city(state_id,city_id) {
    $.ajax({
      url: "<?= base_url('dashboard/fetch_city'); ?>",
      method: "POST",
      data: {
        state_id: state_id,
        city_id: city_id
      },
      success: function(data) {
        if(city_id == null)
        {
          $(".city").html(data);
        }
        else
        {
          $("#e_city").html(data);
        }
      },
    });
  }
</script>