<!DOCTYPE html>
<html lang="en">
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Cuba admin is super flexible, powerful, clean &amp; modern responsive bootstrap 5 admin template with unlimited possibilities.">
    <meta name="keywords" content="admin template, Cuba admin template, dashboard template, flat admin template, responsive admin template, web app">
    <meta name="author" content="pixelstrap">
    <link rel="icon" href="../assets/images/favicon.png" type="image/x-icon">
    <link rel="shortcut icon" href="../assets/images/favicon.png" type="image/x-icon">
    <title>Our City | Login</title>
    <!-- Google font-->
    <link href="https://fonts.googleapis.com/css?family=Rubik:400,400i,500,500i,700,700i&amp;display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,300i,400,400i,500,500i,700,700i,900&amp;display=swap" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="<?= base_url('assets/css/font-awesome.css'); ?>">
    <!-- ico-font-->
    <link rel="stylesheet" type="text/css" href="<?= base_url('assets/css/vendors/icofont.css'); ?>">
    <!-- Themify icon-->
    <link rel="stylesheet" type="text/css" href="<?= base_url('assets/css/vendors/themify.css'); ?>">
    <!-- Flag icon-->
    <link rel="stylesheet" type="text/css" href="<?= base_url('assets/css/vendors/flag-icon.css'); ?>">
    <!-- Feather icon-->
    <link rel="stylesheet" type="text/css" href="<?= base_url('assets/css/vendors/feather-icon.css'); ?>">
    <!-- Plugins css start-->
    <!-- Plugins css Ends-->
    <!-- Bootstrap css-->
    <link rel="stylesheet" type="text/css" href="<?= base_url('assets/css/vendors/bootstrap.css'); ?>">
    <!-- App css-->
    <link rel="stylesheet" type="text/css" href="<?= base_url('assets/css/style.css'); ?>">
    <link id="color" rel="stylesheet" href="<?= base_url('assets/css/color-1.css'); ?>" media="screen">
    <!-- Responsive css-->
    <link rel="stylesheet" type="text/css" href="<?= base_url('assets/css/responsive.css'); ?>">
  </head>
  <body>
    <!-- login page start-->
    <div class="container-fluid p-0">
      <div class="row m-0">
        <div class="col-12 p-0">    
          <div class="login-card">
            <div>
              <div>
                <a class="logo" href="<?= base_url(); ?>"><img class="img-fluid for-light" src="<?= base_url('assets/images/logo/logo.jpg'); ?>" alt="looginpage" style="height: 40px;"><img class="img-fluid for-dark" src="<?= base_url('assets/images/logo/logo.jpg');?>" alt="looginpage" style="height: 40px;"></a>
              </div>
              <!--error-->
              <div class="alert alert-danger icons-alert" style="margin-bottom: 0px; display: none;" id="error">
                  <p style="font-weight: bold; margin: 9px 0;" id="error-message"></p>
              </div>
              <!--success-->
              <div class="alert alert-success icons-alert" style="margin-bottom: 0px; display: none; " id="success">
                  <p style="font-weight: bold; margin: 9px 0;">
                      Login Successfull...
                  </p>
              </div>
              <div class="login-main"> 
                <form class="theme-form" id="login">
                  <h4>Login in to account</h4>
                  <p>Enter your email & password to login</p>
                  <div class="form-group">
                    <label class="col-form-label">Email Address</label>
                    <input class="form-control" type="email" required="" id="email">
                  </div>
                  <div class="form-group">
                    <label class="col-form-label">Password</label>
                    <div class="form-input position-relative">
                      <input class="form-control" type="password" name="login[password]" required="" id="pass">
                      <div class="show-hide"><span class="show">                         </span></div>
                    </div>
                  </div>
                  <div class="form-group mb-0">
                    <div class="text-end mt-3">
                      <button type="submit" class="btn btn-primary btn-block w-100" style="font-size: 18px" id="sign-in-button">
                          <span id="sign-in">Sign in</span>
                          <span id="sign-in-loader" style="display: none;">
                              <i class="fa fa-circle-o-notch fa-spin"></i> Checking...
                          </span>
                      </button>
                    </div>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- latest jquery-->
      <script src="<?= base_url('assets/js/jquery-3.5.1.min.js'); ?>"></script>
      <!-- Bootstrap js-->
      <script src="<?= base_url('assets/js/bootstrap/bootstrap.bundle.min.js'); ?>"></script>
      <!-- feather icon js-->
      <script src="<?= base_url('assets/js/icons/feather-icon/feather.min.js'); ?>"></script>
      <script src="<?= base_url('assets/js/icons/feather-icon/feather-icon.js'); ?>"></script>
      <!-- scrollbar js-->
      <!-- Sidebar jquery-->
      <script src="<?= base_url('assets/js/config.js'); ?>"></script>
      <!-- Plugins JS start-->
      <!-- Plugins JS Ends-->
      <!-- Theme js-->
      <script src="<?= base_url('assets/js/script.js'); ?>"></script>
      <!-- login js-->
      <!-- Plugin used-->
      <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

<script>
$('#login').submit(function(event) {
  event.preventDefault();
    var email = $('#email').val();
    var pass = $('#pass').val();
    // $("#sign-in").hide();
    //     $("#sign-in-loader").show();
    //     $("#sign-in-button").attr("disabled",true);   
    $.ajax({
      type: "POST",
      url : "<?= base_url('Auth/login');?>",
      dataType: "JSON",
      data : "email="+email+"&pass="+pass,
      cache : false,
    //   beforeSend: function() {
    //     $("#sign-in").hide();
    //     $("#sign-in-loader").show();
    //     $("#sign-in-button").attr("disabled",true);       
    // }, 
      success: function(res)
      {
        if(res[0] == '0')
        {
            $("#error").hide();
            $("#success").show();
            $("#sign-in-loader").html('<i class="fa fa-circle-o-notch fa-spin"></i> Redirecting...');
            setTimeout(function(){
                window.location = "dashboard";
            },2000);
        }
        else
        {
            $("#error-message").html(res[1]);
            $("#error").show();
            $("#success").hide();
            $("#sign-in").show();
            $("#sign-in-loader").hide();
            $("#sign-in-button").removeAttr("disabled"); 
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
        $("#error-message").html(msg);
            $("#error").show();
    },
    });
});
</script>

    </div>
  </body>
</html>