<!doctype html>
<html lang="en">

<head>

    <!--====== Required meta tags ======-->
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!--====== Title ======-->
    <title>Our City - <?= $title; ?></title>

    <!--====== Favicon Icon ======-->
    <link rel="shortcut icon" href="<?= base_url('website_assets/img/logo.jpg');?>" type="image/png">

    <!--====== Bootstrap css ======-->
    <link rel="stylesheet" href="<?= base_url('website_assets/css/bootstrap.min.css');?>">

    <!--====== Fontawesome css ======-->
    <link rel="stylesheet" href="<?= base_url('website_assets/css/font-awesome.min.css');?>">

    <!--====== Magnific Popup css ======-->
    <link rel="stylesheet" href="<?= base_url('website_assets/css/magnific-popup.css');?>">

    <!--====== nice select css ======-->
    <link rel="stylesheet" href="<?= base_url('website_assets/css/nice-select.css');?>">

    <!--====== Slick css ======-->
    <link rel="stylesheet" href="<?= base_url('website_assets/css/slick.css');?>">

    <!--====== stellarnav css ======-->
    <link rel="stylesheet" href="<?= base_url('website_assets/css/stellarnav.css');?>">

    <!--====== Default css ======-->
    <link rel="stylesheet" href="<?= base_url('website_assets/css/default.css');?>">

    <!--====== Style css ======-->
    <link rel="stylesheet" href="<?= base_url('website_assets/css/style.css');?>">


</head>

<body class="home-1-bg">

    <!--====== PRELOADER PART START ======-->
    <div class="preloader">
        <div>
            <div class="nb-spinner"></div>
        </div>
    </div>
    <!--====== PRELOADER PART ENDS ======-->
    
    <!--====== POST FORM PART START ======-->

    <div class="post-form-area">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6" style="border: 1px solid #c3c3c3;">
                    <div class="section-title text-center">
                        <h3 class="title">Sign Up</h3>
                    </div>
                    <div class="col-lg-12 mb-5 text-center">
                        <div class="logo">
                            <a href="<?= base_url(); ?>">
                                <img src="<?= base_url('website_assets/img/logo.jpg');?>" alt="" style="height: 70px;">
                            </a>
                        </div>
                    </div>
                    <!--error-->
                    <div class="alert alert-danger icons-alert mb-3" style="margin-bottom: 0px; display: none;" id="error">
                        <p style="font-weight: bold; margin: 9px 0;" id="error-message"></p>
                    </div>
                    <!--success-->
                    <div class="alert alert-success icons-alert mb-3" style="margin-bottom: 0px; display: none; " id="success">
                        <p style="font-weight: bold; margin: 9px 0;">
                            Registered Successfully...
                        </p>
                    </div>
                    <div class="post-form-box">
                        <form id="register">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="input-box">
                                        <input type="text" id="fullname" placeholder="Full name" required>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="input-box">
                                        <input type="text" id="email" placeholder="Email address" required>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="input-box">
                                        <input type="text" pattern="[1-9]{1}[0-9]{9}" title="Enter 10 digit mobile number" id="mobile" placeholder="Mobile Number">
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="input-box">
                                        <input type="password" id="password" placeholder="Password" required>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <a href="<?= base_url('login'); ?>"><p class="text-right">Already have account? Sign in</p></a>
                                </div>
                                <div class="col-lg-12">
                                    <div class="input-box">
                                    <button type="submit" class="btn btn-primary btn-block w-100" style="font-size: 18px" id="sign-up-button">
                                        <span id="sign-up">Sign up</span>
                                        <span id="sign-up-loader" style="display: none;">
                                            <i class="fa fa-circle-o-notch fa-spin"></i> Loading...
                                        </span>
                                    </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!--====== POST FORM PART ENDS ======-->
    
   


    <!--====== jquery js ======-->
    <script src="<?= base_url('website_assets/js/vendor/modernizr-3.6.0.min.js');?>"></script>
    <script src="<?= base_url('website_assets/js/vendor/jquery-1.12.4.min.js');?>"></script>


    <!--====== Bootstrap js ======-->
    <script src="<?= base_url('website_assets/js/bootstrap.min.js');?>"></script>
    <script src="<?= base_url('website_assets/js/popper.min.js');?>"></script>

    <!--====== Slick js ======-->
    <script src="<?= base_url('website_assets/js/slick.min.js');?>"></script>

    <!--====== nice select js ======-->
    <script src="<?= base_url('website_assets/js/jquery.nice-select.min.js');?>"></script>

    <!--====== stellarnav js ======-->
    <script src="<?= base_url('website_assets/js/stellarnav.min.js');?>"></script>

    <!--====== circle progress js ======-->
    <script src="<?= base_url('website_assets/js/circle-progress.min.js');?>"></script>

    <!--====== Magnific Popup js ======-->
    <script src="<?= base_url('website_assets/js/jquery.magnific-popup.min.js');?>"></script>

    <!--====== Main js ======-->
    <script src="<?= base_url('website_assets/js/main.js');?>"></script>
    <script>
$('#register').submit(function(event) {
  event.preventDefault();
    var fullname = $('#fullname').val();
    var email = $('#email').val();
    var mobile = $('#mobile').val();
    var password = $('#password').val();
    $.ajax({
      type: "POST",
      url : "<?= base_url('Website/submit_register');?>",
      dataType: "JSON",
      data : "fullname="+fullname+"&email="+email+"&mobile="+mobile+"&password="+password,
      cache : false,
      beforeSend: function() {
        $("#sign-up").hide();
        $("#sign-up-loader").show();
        $("#sign-up-button").attr("disabled",true);       
    }, 
      success: function(res)
      {
        if(res.return)
        {
            $("#error").hide();
            $("#success").show();
            $("#sign-up-loader").html('<i class="fa fa-circle-o-notch fa-spin"></i> Redirecting...');
            setTimeout(function(){
                window.location = "login";
            },2000);
        }
        else
        {
            $("#error-message").html(res.msg);
            $("#error").show();
            $("#success").hide();
            $("#sign-up").show();
            $("#sign-up-loader").hide();
            $("#sign-up-button").removeAttr("disabled"); 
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
</body>

</html>
