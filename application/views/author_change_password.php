        <div class="page-body">
          <div class="container-fluid">
            <div class="page-title">
              <div class="row">
                <div class="col-6">
                  <h3>Change Password</h3>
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
                    <h5>Change Password</h5>
                  </div>
                  
                 </div>
                  </div>
                  <div class="card-body">
                      
             <div class="container">
                  <p style="font-weight: bold; margin: 9px 0;color:red" id="error-message"></p>
                   <form class="theme-form" method="post" id="changepassform">
  <div class="row">
    <div class="form-group col-sm">
                    <label for="exampleInputEmail1">Current Password</label>
                    <input type="password" class="form-control" name="currentPassword" id="currentpass" placeholder="Current Password" required="">
                  </div><br>
                  <div class="form-group col-sm">
                    <label for="exampleInputPassword1">New Password</label>
                    <input type="password" class="form-control" name="password" id="pass" placeholder="New Password" required="">

                  </div><br>
                  <div class="form-group col-sm">
                    <label for="exampleInputPassword1">Confirm New Password</label>
                    
                    <input type="password" class="form-control" id="cpass" name="cpassword" placeholder="Confirm new Password" required="">
                  </div>
  </div>
</div>
 <div class="card-footer">
    <div class="form-group col-sm">
 <button type="submit" class="btn btn-primary btn-block" style="font-size: 18px,align-items: right;" id="change_pass_button">Submit</button>
                </div>  
                </div>
              </form>
              
                   
                  
                   
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-- Container-fluid Ends-->
        </div>
       
<script>
    $("#changepassform").submit(function(event) {
  event.preventDefault();
    var currentpass = $('#currentpass').val();
    var pass = $('#pass').val();
     var cpass = $('#cpass').val();
    $.ajax({
      type: "POST",
      url : "<?= base_url('author_auth/change_pass_check');?>",
      dataType: "JSON",
      data : "currentpass="+currentpass+"&pass="+pass+"&cpass="+cpass,
      cache : false,
      beforeSend: function() {
        $("#sign-in").hide();
        $("#sign-in-loader").show();
        $("#change_pass_button").attr("disabled",true);       
    }, 
      success: function(res)
      {
        
        if(res == 'Change password Successfull...')
        {
            $("#error-message").html(res);
            $("#error-message").show();
             $("#error-message").css('color', 'green');
            $("#change_pass_button").removeAttr("disabled"); 
            $('#currentpass').val("");
            $('#pass').val("");
            $('#cpass').val("");
        }
        else
        {
            $("#error-message").html(res);
            $("#error-message").show();
             $("#error-message").css('color', 'red');
            $("#change_pass_button").removeAttr("disabled"); 
        }
      }
    });
});
</script>