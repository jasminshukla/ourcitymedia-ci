    <!--====== CONTACT PART START ======-->
    <section class="contact-area pb-90 pt-50">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <h3 class="text-center">Profile</h3>
                    <div class="contact-box div-center">
                    <form class="form-bookmark" id="profile-form">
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
                      <input class="form-control" id="emailid" type="email" required="" value="<?= $data['emailid']; ?>" name="emailid" >
                    </div>
                    <?php 
                        if($data['mobile'] !== '')
                        {
                          $mob = explode('+91', $data['mobile']);
                          // $ccode = $mob[0];
                          $contact2 = $mob[1];
                        }else{
                          $mob = '';
                          // $ccode = '';
                          $contact2 = '';
                        }
                          ?>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Mobile</label>
                      <input class="form-control" id="mobile" type="number" required="" value="<?= $contact2; ?>" name="mobile" readonly>
                    </div>
                     <div class="mb-3 mt-0 col-md-12">
                      <label for="bm-title">Address</label>
                      <textarea class="form-control" id="address" type="text" name="address"><?= $data['address']; ?></textarea>
                    </div>
                    <div class="mb-3 mt-0 col-md-4">
                      <label for="bm-title">Country</label>
                      <select name="country" class="form-control" id="country" onchange="fetch_state(this.value)">
                          <option value="">Select Country</option>
                          <?php foreach($countries as $country){ ?>
                            <option value="<?= $country['id']; ?>" <?= ($data['country'] == $country['id']) ? "selected" : "" ?>><?= $country['name']; ?></option>
                          <?php } ?>
                      </select>                   
                    </div>
                    <div class="mb-3 mt-0 col-md-4">
                      <label for="bm-title">State</label>
                      <select name="state" class="state form-control" id="state" onchange="fetch_city(this.value)">
                        <option value="">Select State</option>
                        <?php foreach($states as $state){ ?>
                            <option value="<?= $state['id']; ?>" <?= ($data['state'] == $state['id']) ? "selected" : "" ?>><?= $state['name']; ?></option>
                        <?php } ?>
                      </select>                    
                    </div>
                    <div class="mb-3 mt-0 col-md-4">
                      <label for="bm-title">City</label>
                      <select name="city" class="city form-control" id="city">
                        <option value="">Select City</option>
                        <?php foreach($all_cities as $city){ ?>
                            <option value="<?= $city['id']; ?>" <?= ($data['city'] == $city['id']) ? "selected" : "" ?>><?= $city['name']; ?></option>
                        <?php } ?>  
                      </select>                 
                    </div>
                     <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Pincode</label>
                      <input class="form-control" id="pincode" name="pincode" type="text" pattern="^[1-9][0-9]{5}$" title="minimum 6 digits are allowed" maxlength="6" value="<?= $data['pincode']; ?>">
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Profile Pic</label>
                      <input class="form-control" id="pic" name="pic" type="file">
                      <img src ="<?= base_url('assets/uploads/'.$data['profile_pic'].''); ?>" height="50" >
                    </div>
  
  </div>
  
  <input type="hidden" id="api_key" name="api_key" value="<?= get_setting()['api_key']; ?>">
      <input type="hidden" id="e_id" name="id" value="<?= $data['id']; ?>">
       <input type="hidden" id="con" name="con" value="<?= $data['country']; ?>">
        <input type="hidden" id="cid" name="cid" value="<?= $data['city']; ?>">
         <input type="hidden" id="sid" name="sid" value="<?= $data['state']; ?>">
      <button class="btn btn-secondary" type="submit">Update</button>
    </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!--====== CONTACT PART ENDS ======-->

    <script>
$('#profile-form').submit(function(event) {
  event.preventDefault();
    $.ajax({
      type: "POST",
      url : "<?= base_url('api/common/updateProfile');?>",
      dataType: "JSON",
      data:  new FormData(this),
      cache: false,
      contentType: false,
      processData: false,
      beforeSend: function() {
        $("#profile").hide();
        $("#profile-loader").show();
        $("#profile-button").attr("disabled",true);       
    }, 
      success: function(res)
      {
        if(res.return)
        {
          Swal.fire({
            position: 'center',
            icon: 'success',
            title: res.msg,
            showConfirmButton: false,
            timer: 2500
            })
            setTimeout(function() {
                location.reload();
            }, 3000);
            // $(".error").hide();
            // $(".success").show();
            // $(".success").html('<strong>'+res.msg+'</strong>');
            // $("#profile-loader").html('<i class="fa fa-circle-o-notch fa-spin"></i> Updating...');
            // $("#profile").show();
            // $("#profile-loader").hide();
            // $("#profile-button").removeAttr("disabled"); 
           
        }
        else
        {
            $(".error").html('<strong>'+res.msg+'</strong>');
            $(".error").show();
            $(".success").hide();
            $("#profile").show();
            $("#profile-loader").hide();
            $("#profile-button").removeAttr("disabled"); 
        }
      },
      error: function (jqXHR, exception) {
        var msg = '';
        if (jqXHR.status === 0) {
            msg = 'Not connect.\n Verify Network.';
        } else if (jqXHR.status == 404) {
            msg = 'Requested page not found. [404]';
        } else if (jqXHR.status == 500) {
            msg = 'Internal Server Error [500].';
        } else if (exception === 'parsererror') {
            msg = 'Requested JSON parse failed.';
        } else if (exception === 'timeout') {
            msg = 'Time out error.';
        } else if (exception === 'abort') {
            msg = 'Ajax request aborted.';
        } else {
            msg = 'Uncaught Error.\n' + jqXHR.responseText;
        }
        $(".error").html('<strong>'+msg+'</strong>');
            $(".error").show();
            $("#profile").show();
            $("#profile-loader").hide();
            $("#profile-button").removeAttr("disabled"); 
    },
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
