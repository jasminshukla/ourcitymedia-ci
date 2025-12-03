<div class="modal-dialog modal-lg" role="document">
  <div class="modal-content">
    <div class="modal-header">
      <h5 class="modal-title" id="exampleModalLabel">Edit Staff</h5>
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
                      <input class="form-control" id="efullname" type="text" name="fullname" value="<?= $data['fullname']; ?>" >
                    </div>
                        <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Country Code</label>
                        <select class="form-control select2" name="ccode"  id="e_ccode" >
                            <option value="">Select</option>
                            <?php foreach (getCountryWithPhoneCode() as $ccodekey => $ccodevalue): ?>
                                <option data-atr="<?= $ccodevalue['code'].' +'.$ccodevalue['phone']?>" data-ctr="<?= $ccodevalue['name'].' (+'.$ccodevalue['phone'].')' ?>" value="<?= $ccodevalue['phone'] ?>"  <?php if($ccodevalue['phone'] == $ccode){ echo "selected"; } ?>  ><?= $ccodevalue['name'].' (+'.$ccodevalue['phone'].')' ?></option>
                            <?php endforeach ?>   
                        </select>
                      </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Mobile</label>
                      <input name="mobile"  id="e_mobile" class="form-control" type="number" pattern="[1-9]{1}[0-9]{9}" title="Enter 10 digit mobile number" placeholder="Mobile number"  value="<?= $contact; ?>" >
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Email</label>
                      <input class="form-control" id="eemailid" name="email" type="email" value="<?= $data['emailid']; ?>" >
                    </div>
                   
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Password</label>
                      <input class="form-control" id="epassword" name="password" value="<?= $data['password']; ?>"  type="password" >
                    </div>
                      
                   <div class="mb-3 mt-0 col-md-12">
                      <label for="bm-title">Country</label>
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
  
  </div>
      <input type="hidden" id="e_id" value="<?= $data['id']; ?>">
       <input type="hidden" id="con" name="con" value="<?= $data['country']; ?>">
        <input type="hidden" id="cid" name="cid" value="<?= $data['city']; ?>">
         <input type="hidden" id="sid" name="sid" value="<?= $data['state']; ?>">
      <button class="btn btn-secondary" type="submit">Save</button>
      <button class="btn btn-primary" type="button" data-bs-dismiss="modal">Cancel</button>
    </form>
    </div>
  </div>
</div>


<script>
if ($("#edit-staff-form").length > 0) {
    $("#edit-staff-form").validate({
      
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
        email: {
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
    
 $.ajax({
      url: "<?php echo base_url('staff/updateStaff'); ?>",
      method: "POST",
      data: {
          fullname:$('#efullname').val(),
          emailid:$('#eemailid').val(),
          password:$('#epassword').val(),
          mobile:$('#emobile').val(),
          ccode:$('#e_ccode').val(),
          country:$('.countries').val(),
           state:$('.states').val(),
            city:$('.cities').val(),
        id:$('#e_id').val(),
      },
      success:function(res){
        $('#editStaffModal').modal('toggle'); 
        $('#tb').html(res);
      }
  });
  
    }
  });
}

</script>