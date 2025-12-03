        <div class="page-body">
          <div class="container-fluid">
            <div class="page-title">
              <div class="row">
                <div class="col-6">
                  <h3>Calculation</h3>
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
                    <h5>Calculation</h5>
                  </div>
                  <div class="col-sm-6 text-right">
                    <button class="btn btn-success rounded add-btn" type="button" onclick="addCalculation()"><i class="fa fa-plus"></i> Add Calculation</button>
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
        <div class="modal fade modal-bookmark" id="addUserModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add User</h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <form class="form-bookmark" id="add-user-form">
                  <div class="row g-2">
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Fullname <span class="text-danger">*</span></label>
                      <input class="form-control" id="fullname" type="text" name="fullname" required>
                    </div>
                     <!-- <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Country Code</label>
                        <select class="form-control select2" name="ccode"  id="ccode" required>
                            <option value="">Select</option>
                            <?php foreach (getCountryWithPhoneCode() as $ccodekey => $ccodevalue): ?>
                                <option data-atr="<?= $ccodevalue['code'].' +'.$ccodevalue['phone']?>" data-ctr="<?= $ccodevalue['name'].' (+'.$ccodevalue['phone'].')' ?>" value="<?= $ccodevalue['phone'] ?>"><?= $ccodevalue['name'].' (+'.$ccodevalue['phone'].')' ?></option>
                            <?php endforeach ?>   
                        </select>
                      </div> -->
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Mobile <span class="text-danger">*</span></label>
                      <input name="mobile"  id="mobile" class="form-control" type="text" pattern="[1-9]{1}[0-9]{9}" title="Enter 10 digit mobile number" placeholder="Mobile number" maxlength="10" required>
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Email <span class="text-danger">*</span></label>
                      <input class="form-control" id="emailid" type="email" name="email" required>
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Pincode</label>
                      <input class="form-control" id="pincode" name="pincode" type="text" pattern="^[1-9][0-9]{5}$" title="minimum 6 digits are allowed" maxlength="6">
                    </div>
                    <div class="mb-3 mt-0 col-md-4">
                      <label for="bm-title">Country</label>
                      <select name="country" class="form-control" id="country" onchange="fetch_state(this.value)">
                          <option value="">Select Country</option>
                          <?php foreach($countries as $country){ ?>
                            <option value="<?= $country['id']; ?>" required><?= $country['name']; ?></option>
                          <?php } ?>
                      </select>                   
                    </div>
                    <div class="mb-3 mt-0 col-md-4">
                      <label for="bm-title">State</label>
                      <select name="state" class="state form-control" id="state" onchange="fetch_city(this.value)">
                      </select>                    
                    </div>
                    <div class="mb-3 mt-0 col-md-4">
                      <label for="bm-title">City</label>
                      <select name="city" class="city form-control" id="city">
                      </select>                 
                    </div>
                    <div class="mb-3 mt-0 col-md-12">
                      <label for="bm-title">Address</label>
                      <textarea class="form-control" id="address" name="address"></textarea>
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
        <div class="modal fade modal-bookmark" id="editUserModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Edit User</h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
              <form class="form-bookmark" id="edit-user-form">
                  <div class="row g-2">
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title">Fullname <span class="text-danger">*</span></label>
                        <input class="form-control" id="efullname" type="text" required="">
                      </div>            
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title">Email <span class="text-danger">*</span></label>
                        <input class="form-control" id="eemailid" type="email" required="">
                      </div>
                      <!-- <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title">Country Code</label>
                        <select class="form-control select2" name="e_ccode"  id="e_ccode" required>
                            <option value="">Select</option>
                            <?php foreach (getCountryWithPhoneCode() as $ccodekey => $ccodevalue): ?>
                                <option data-atr="<?= $ccodevalue['code'].' +'.$ccodevalue['phone']?>" data-ctr="<?= $ccodevalue['name'].' (+'.$ccodevalue['phone'].')' ?>" value="<?= $ccodevalue['phone'] ?>"><?= $ccodevalue['name'].' (+'.$ccodevalue['phone'].')' ?></option>
                            <?php endforeach ?>   
                        </select>
                      </div> -->
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title">Mobile <span class="text-danger">*</span></label>
                        <input name="mobile"  id="e_mobile" class="form-control" type="text" pattern="[1-9]{1}[0-9]{9}" title="Enter 10 digit mobile number" placeholder="Mobile number" maxlength="10" required >
                      </div>     
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title">Pincode</label>
                        <input class="form-control" id="e_pincode" name="pincode" type="text" pattern="^[1-9][0-9]{5}$" title="minimum 6 digits are allowed" maxlength="6">
                      </div>
                      <div class="mb-3 mt-0 col-md-4">
                        <label for="bm-title">Country</label>
                          <select name="country" class="form-control" id="e_country" onchange="fetch_state(this.value)">
                              <option value="">Select Country</option>
                              <?php foreach($countries as $country){ ?>
                                <option value="<?= $country['id']; ?>" required><?= $country['name']; ?></option>
                              <?php } ?>
                          </select>                     
                      </div>
                      <div class="mb-3 mt-0 col-md-4">
                        <label for="bm-title">State</label>
                        <select name="state" class="state form-control" id="e_state" onchange="fetch_city(this.value)">
                            <option value="">Select State</option>
                        </select>                    
                      </div>
                      <div class="mb-3 mt-0 col-md-4">
                        <label for="bm-title">City</label>
                        <select name="city" class="city form-control" id="e_city">
                            <option value="">Select City</option>
                        </select>                 
                      </div>
                      <div class="mb-3 mt-0 col-md-12">
                        <label for="bm-title">Address</label>
                        <textarea class="form-control" id="e_address" name="address"></textarea>
                      </div>
                  </div>
                  <input type="hidden" id="e_id">
                  <button class="btn btn-secondary" type="submit">Update</button>
                  <button class="btn btn-primary" type="button" data-bs-dismiss="modal">Cancel</button>
              </form>
              </div>
            </div>
          </div>
        </div>

<script>
  function addUser()
  {
    $('#addUserModal').modal('toggle'); 
    $('#add-user-form')[0].reset();
    $('#city').find('option:not(:first)').remove();
    $('#state').find('option:not(:first)').remove();
  }
$(document).ready(function(){
  $('#addUserModal').modal({
           backdrop: 'static',
           keyboard: false
    })
    $('#editUserModal').modal({
           backdrop: 'static',
           keyboard: false
    })
  $('#tb').load('<?= base_url('user/viewUser'); ?>');
});


$("#add-user-form").submit(function(e){
  e.preventDefault();
  disableButton();
  $.ajax({
      url: "<?php echo base_url('user/addUser'); ?>",
      method: "POST",
      data: {
          
         fullname:$('#fullname').val(),
         emailid:$('#emailid').val(),
        //  mobile:'+'+$('#ccode').val()+' '+$('#mobile').val(),
         mobile:$('#mobile').val(),
         country	:$('#country').val(),
         state:$('#state').val(),
         city:$('#city').val(),
         pincode:$('#pincode').val(),
         address:$('#address').val(),
            
      },
      dataType:'json',
      success:function(res){
        enableButton();
        if(res.return)
        {
          $('#addUserModal').modal('toggle'); 
          $('#add-user-form')[0].reset();
          $('#tb').load('<?= base_url('user/viewUser'); ?>');
          toastr.success(res.msg);
        }
        else
        {
          toastr.error(res.msg);
        }
        
      }
  });
})
function editUser(id)
{
  $.ajax({
      url: "<?= base_url('user/editUser'); ?>",
      method: "POST",
        dataType: 'json',
      data: {
          id:id
      },
      success:function(res){
          fetch_state(res.country,res.state);
          fetch_city(res.state,res.city);
          $("#e_id").val(res.id);
          $("#efullname").val(res.fullname);
          $("#eemailid").val(res.email);
          $("#e_mobile").val(res.mobile);
          // $("#e_ccode option[value='"+res.ccode+"']").attr("selected", "selected");
          $("#e_pincode").val(res.pincode);
          $("#e_address").val(res.address);
          $("#e_country option[value='"+res.country+"']").attr("selected", "selected");
      }
  });
};
$("#edit-user-form").submit(function(e){
  e.preventDefault();
  disableButton();
  $.ajax({
      url: "<?php echo base_url('user/updateUser'); ?>",
      method: "POST",
      data: {
          fullname:$('#efullname').val(),
          emailid:$('#eemailid').val(),
          // mobile:'+'+$('#e_ccode').val()+' '+$('#e_mobile').val(),
          mobile:$('#e_mobile').val(),
          country	:$('#e_country').val(),
          state:$('#e_state').val(),
          city:$('#e_city').val(),
          pincode:$('#e_pincode').val(),
          address:$('#e_address').val(),
          id:$('#e_id').val(),
      },
      dataType:'json',
      success:function(res){
        enableButton();
        if(res.return)
        {
          $('#editUserModal').modal('toggle'); 
          $('#add-user-form')[0].reset();
          $('#tb').load('<?= base_url('user/viewUser'); ?>');
          toastr.success(res.msg);
        }
        else
        {
          toastr.error(res.msg);
        }
      }
  });
})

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