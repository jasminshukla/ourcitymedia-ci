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
                    <button class="btn btn-success rounded " type="button" data-bs-toggle="modal" data-bs-target="#addUserModal" data-bs-original-title="Add User"><i class="fa fa-plus"></i> Add User</button>
                    <button id="delete_all" class="btn btn-danger btn-rounded"><i class="fa fa-trash"></i> Delete Selected</button>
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
                      <input class="form-control" id="fullname" type="text"  name="fullname">
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Email</label>
                      <input class="form-control" id="emailid" type="email"  name="emailid">
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Mobile</label>
                      <input class="form-control" id="mobile" type="text"  name="mobile">
                    </div>
                    <div class="mb-3 mt-0 col-md-12">
                      <label for="bm-title">Password</label>
                      <input class="form-control" id="password" type="password"  name="password">
                    </div>
                     <div class="mb-3 mt-0 col-md-12">
                      <label for="bm-title">Address</label>
                      <textarea class="form-control" id="address" type="text"  name="address"></textarea>
                    </div>
                   <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Country</label>
 <select name="country" class="countries form-control" id="countryId" >
                        <option value="">Select Country</option>
                    </select>                    
                    </div>
                                       <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">State</label>
<select name="state" class="states form-control" id="stateId" >
      <option value="">Select State</option>
  </select>                    </div>
                   <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">City</label>
<select name="city" class="cities form-control" id="cityId" >
      <option value="">Select City</option>
  </select>                    </div>

                     <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Pincode</label>
                      <input class="form-control" id="pincode" name="pincode" type="text" >
                    </div>
                    <div class="mb-3 mt-0 col-md-12">
                      <label for="bm-title">Profile Pic</label>
                      <input class="form-control" id="pic" name="pic" type="file" >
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
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.0/jquery.validate.js"></script>  
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.0/additional-methods.min.js"></script>

<script>
$(document).ready(function(){
  $.ajax({
      url: "<?= base_url('User/viewUser'); ?>",
      method: "POST",
      data: '',
      success:function(res){
          $('#tb').html(res);
      }
  });
});

if ($("#add-User-form").length > 0) {
    $("#add-User-form").validate({
      
    rules: {
      fullname: {
        required: true,
        maxlength: 50
      },
      ccode:{
           required: true,
      },
   mobile: {
            required: true,
            digits:true,
            minlength: 10,
            maxlength:12,
        },
        emailid: {
                required: true,
                maxlength: 50,
                email: true,
            },
            password: {
                 required: true,
            },
            country: {
                 required: true,
            },
        state: {
                 required: true,
            },
             city: {
                 required: true,
            },
             pincode: {
                 required: true,
            },
             pic: {
                 required: true,
            },
    },
   
    messages: {
        
      fullname: {
        required: "Please enter Fullname",
      },
      ccode: {
        required: "Please select Country code",
      },
      mobile: {
        required: "Please enter contact number",
        minlength: "The contact number should be 10 digits",
        digits: "Please enter only numbers",
        maxlength: "The contact number should be 12 digits",
      },
      email: {
          required: "Please enter valid email",
          email: "Please enter valid email",
          maxlength: "The email name should less than or equal to 50 characters",
        },
        password: {
        required: "Please enter Password",
      },
      country: {
        required: "Please select Country",
      },
        city: {
        required: "Please select city",
      },
      state: {
        required: "Please select State",
      },
       pincode: {
        required: "Please enter Pincode",
      },
       pic: {
        required: "Please select Image",
      },
    
    },
    submitHandler: function(form) {
        
      $.ajax({
      url: "<?php echo base_url('User/addUser'); ?>",
      method: "POST",
      data:  new FormData(this),
      cache: false,
      contentType: false,
      processData: false,
      success:function(res){
        $('#addUserModal').modal('toggle'); 
        $('#add-User-form')[0].reset();
        $('#tb').html(res);
      }
  });
 
    }
  })
}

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

</script>