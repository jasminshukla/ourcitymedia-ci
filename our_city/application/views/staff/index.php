        <div class="page-body">
          <div class="container-fluid">
            <div class="page-title">
              <div class="row">
                <div class="col-6">
                  <h3>Staff</h3>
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
                    <h5>Staff</h5>
                  </div>
                  <div class="col-sm-6 text-right">
                    <button class="btn btn-success rounded " type="button" data-bs-toggle="modal" data-bs-target="#addStaffModal" data-bs-original-title="Add Staff"><i class="fa fa-plus"></i> Add Staff</button>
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
        <div class="modal fade modal-bookmark" id="addStaffModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add Staff</h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <form class="form-bookmark" id="add-staff-form">
                  <div class="row g-2">
                    <div class="mt-0 col-md-12">
                      <p id="error"></p>
                    </div>
                    <div class="mb-3 mt-0 col-md-12">
                      <label for="bm-title" id="fullname">Fullname</label>
                      <input class="form-control" id="fullname" name="fullname" type="text">

                    </div>
                     <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Country Code</label>
                        <select class="form-control select2" name="ccode"  id="ccode">
                            <option value="">Select</option>
                            <?php foreach (getCountryWithPhoneCode() as $ccodekey => $ccodevalue): ?>
                                <option data-atr="<?= $ccodevalue['code'].' +'.$ccodevalue['phone']?>" data-ctr="<?= $ccodevalue['name'].' (+'.$ccodevalue['phone'].')' ?>" value="<?= $ccodevalue['phone'] ?>"><?= $ccodevalue['name'].' (+'.$ccodevalue['phone'].')' ?></option>
                            <?php endforeach ?>   
                        </select>
                      </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Mobile</label>
                      <input name="mobile"  id="mobile" name="mobile" class="form-control" type="number">
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Email</label>
                      <input class="form-control" id="emailid" name="email" type="email">
                    </div>
                  
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Password</label>
                      <input class="form-control" id="password" name="password" type="password" >
                    </div>
                   <div class="mb-3 mt-0 col-md-12">
                      <label for="bm-title">Country</label>
 <select name="country" class="countries form-control"  id="countryId">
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
  </select>                    </div>

                    
                  </div>
                  <button class="btn btn-secondary" type="submit">Save</button>
                  <button class="btn btn-primary" type="button" data-bs-dismiss="modal">Cancel</button>
                </form>
              </div>
            </div>
          </div>
        </div>

        <!-- Modal -->
        <div class="modal fade modal-bookmark" id="editStaffModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        </div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.0/jquery.validate.js"></script>  
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.0/additional-methods.min.js"></script>
<script>
$(document).ready(function(){
    
    
    
  $.ajax({
      url: "<?= base_url('staff/viewStaff'); ?>",
      method: "POST",
      data: '',
      success:function(res){
          $('#tb').html(res);
      }
  });
});


 $.validator.addMethod("checkmobile", 
        function(value, element) {
            var result = false;
            $.ajax({
                type:"POST",
                async: false,
                url: "<?php echo site_url('Staff/validate');?>",
                data: {mobile: value},
                success: function(data) {
                    result = (data == true) ? true : false;
                }
            });
            // return true if username is exist in database
            return result; 
             
        }, 
     
        "This mobile is already taken! Try another."
    );
    
    $.validator.addMethod("checkemail", 
        function(value, element) {
            var result = false;
            $.ajax({
                type:"POST",
                async: false,
                url: "<?php echo site_url('Staff/validate_email');?>",
                data: {email: value},
                success: function(data) {
                    result = (data == true) ? true : false;
                }
            });
            // return true if username is exist in database
            return result; 
             
        }, 
     
        "This emailid is already taken! Try another."
    );

if ($("#add-staff-form").length > 0) {
    $("#add-staff-form").validate({
      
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
            checkmobile:true,
        },
        email: {
                required: true,
                maxlength: 50,
                email: true,
                checkemail:true,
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
    
    },
    submitHandler: function(form) {
    //   $('#send_form').html('Sending..');
    //   $.ajax({
    //     url: "<?php echo base_url('ajax/store') ?>",
    //     type: "POST",
    //     data: $('#ajax_form').serialize(),
    //     dataType: "json",
    //     success: function( response ) {
    //         console.log(response);
    //         console.log(response.success);
    //         $('#send_form').html('Submit');
    //         $('#res_message').html(response.msg);
    //         $('#res_message').show();
    //         $('#msg_div').removeClass('d-none');
 
    //         document.getElementById("ajax_form").reset(); 
    //         setTimeout(function(){
    //         $('#res_message').hide();
    //         $('#msg_div').hide();
    //         },10000);
    //     }
    //   });
      $.ajax({
      url: "<?php echo base_url('staff/addStaff'); ?>",
      method: "POST",
      data: {
          
          fullname:$('#fullname').val(),
          emailid:$('#emailid').val(),
          password:$('#password').val(),
          mobile:$('#mobile').val(),
          ccode:$('#ccode').val(),
          country:$('.countries').val(),
          state:$('.states').val(),
            city:$('.cities').val(),
            
      },
      success:function(res){
          alert(res);
        // $('#addStaffModal').modal('toggle'); 
        // $('#add-staff-form')[0].reset();
        $('#tb').html(res);
      }
  });
    }
  })
}

// $("#add-staff-form").submit(function(e){
//   e.preventDefault();
//   var mobileNum = $('#mobile').val();
// var validateMobNum= /^\d*(?:\.\d{1,2})?$/;
// if (validateMobNum.test(mobileNum ) && mobileNum.length == 10) {
// $.ajax({
//       url: "<?php echo base_url('staff/addStaff'); ?>",
//       method: "POST",
//       data: {
          
//           fullname:$('#fullname').val(),
//           emailid:$('#emailid').val(),
//           password:$('#password').val(),
//           mobile:$('#mobile').val(),
//           ccode:$('#ccode').val(),
//           country:$('.countries').val(),
//           state:$('.states').val(),
//             city:$('.cities').val(),
            
//       },
//       success:function(res){
//           alert(res);
//         // $('#addStaffModal').modal('toggle'); 
//         // $('#add-staff-form')[0].reset();
//         $('#tb').html(res);
//       }
//   });}
// else {
//     $('#error').html('<span class="text-danger">Enter 10 digit mobile number</span>');
//     return false;
// }
  
// });


$("#firstname").on("keyup", function(){
   var text = $("#firstname").val();
   if(text.includes("bhai")){
     $("#firstname").val().replace("Phone", "");
    }
 });
function editStaff(id)
{
  $.ajax({
      url: "<?= base_url('staff/editStaff'); ?>",
      method: "POST",
      data: {
          id:id
      },
      success:function(res){
        $('#editStaffModal').html(res); 
        $('#editStaffModal').modal('toggle'); 
      }
  });
};
function deleteStaff(id)
{
  if (confirm('Are you sure?') == true) {
    $.ajax({
        url: "<?= base_url('staff/deleteStaff'); ?>",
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