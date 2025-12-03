<div class="page-body">
          <div class="container-fluid">
            <div class="page-title">
              <div class="row">
                <div class="col-6">
                  <h3>User</h3>
                </div>
                <!-- <div class="col-6">
                  <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.html">                                       <i data-feather="home"></i></a></li>
                    <li class="breadcrumb-item">Dashboard</li>
                    <li class="breadcrumb-item active">Bootstrap Border Table</li>
                  </ol>
                </div> -->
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
                    <h5>User</h5>
                  </div>
                  <div class="col-sm-6 text-right">
                    <button class="btn btn-success rounded " type="button" onclick="addUser()"><i class="fa fa-plus"></i> Add User</button>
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
                <form class="form-bookmark" id="add-User-form">
                  <div class="row g-2">
                    <div class="mt-0 col-md-12">
                      <p id="error"></p>
                    </div>
                    <div class="mb-3 mt-0 col-md-12">
                      <label for="bm-title">Fullname</label>
                      <input class="form-control" id="fullname" type="text" required="" name="fullname">
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Email</label>
                      <input class="form-control" id="emailid" type="email" required="" name="emailid">
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Mobile</label>
                      <input class="form-control" id="mobile" type="text" pattern="[1-9]{1}[0-9]{9}" title="Enter 10 digit mobile number" maxlength="10" required="" name="mobile">
                    </div>
                    <div class="mb-3 mt-0 col-md-12">
                      <label for="bm-title">Password</label>
                      <input class="form-control" id="password" type="password" required="" name="password">
                    </div>
                     <div class="mb-3 mt-0 col-md-12">
                      <label for="bm-title">Address</label>
                      <textarea class="form-control" id="address" type="text" required="" name="address"></textarea>
                      </div>
                      <div class="mb-3 mt-0 col-md-4">
                        <label for="bm-title">Country</label>
                        <select name="country" class="form-control" id="country" onchange="fetch_state(this.value)">
                            <option value="">Select Country</option>
                            <?php foreach($countries as $country){ ?>
                              <option value="<?= $country['id']; ?>"><?= $country['name']; ?></option>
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
                     <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Pincode</label>
                      <input class="form-control" id="pincode" name="pincode" type="text" pattern="^[1-9][0-9]{5}$" title="minimum 6 digits are allowed" maxlength="6" required="">
                      </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Profile Pic</label>
                      <input class="form-control" id="pic" name="pic" type="file">
                    </div>
                    
                  </div>
                  <button class="btn btn-secondary" type="submit">Save</button>
                  <button class="btn btn-primary" type="button" data-bs-dismiss="modal">Cancel</button>
                </form>
              </div>
            </div>
          </div>
        </div>

        <!-- Modal -->
        <div class="modal fade modal-bookmark" id="editUserModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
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
  $.ajax({
      url: "<?= base_url('User/viewUser'); ?>",
      method: "POST",
      data: '',
      success:function(res){
          $('#tb').html(res);
      }
  });
});
$("#add-User-form").submit(function(e){
  e.preventDefault();
  disableButton();
  disableButton();
 var file_data = $('#pic').prop('files')[0]
  $.ajax({
      url: "<?php echo base_url('User/addUser'); ?>",
      method: "POST",
      data:  new FormData(this),
      cache: false,
      contentType: false,
      processData: false,
      success:function(res){
        enableButton();
        $('#addUserModal').modal('toggle'); 
        $('#add-User-form')[0].reset();
        $('#tb').html(res);
      }
  });
    
});


$("#firstname").on("keyup", function(){
   var text = $("#firstname").val();
   if(text.includes("bhai")){
     $("#firstname").val().replace("Phone", "");
    }
 });
function editUser(id)
{
  $.ajax({
      url: "<?= base_url('User/editUser'); ?>",
      method: "POST",
      data: {
          id:id
      },
      success:function(res){
        $('#editUserModal').html(res); 
        $('#editUserModal').modal('toggle'); 
      }
  });
};
function deleteUser(id)
{
  if (confirm('Are you sure?') == true) {
    $.ajax({
        url: "<?= base_url('User/deleteUser'); ?>",
        method: "POST",
        data: {
            id:id
        },
        success:function(res){
          $('#tb').html(res);
        }
    });
  }
};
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