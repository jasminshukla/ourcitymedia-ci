<!doctype html>
<html lang="en">

<head>
<style>
    .post-form-box .input-box select {
    height: 60px;
}
</style>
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
                        <!-- <h3 class="title">Sign Up</h3> -->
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
                            Logged in Successfully...
                        </p>
                    </div>
                    <div class="post-form-box">
                        <div class="col-md-12 mb-2">
                            <span class="text-success success" style="display:none;"></span>
                            <span class="text-danger error" style="display:none;"></span>
                        </div>
                        <div id="mobile-form">
                            <div class="row">
                                <div class="col-lg-4">
                                    <div class="input-box">
                                        <select class="form-control" name="country_code" id="country_code" required>
                                            <option value="">country code</option>
                                            <?php foreach (getCountryWithPhoneCode() as $ccodekey => $ccodevalue): ?>
                                                <option data-atr="<?= $ccodevalue['code'].' +'.$ccodevalue['phone']?>" data-ctr="<?= $ccodevalue['name'].' (+'.$ccodevalue['phone'].')' ?>" value="<?= $ccodevalue['phone'] ?>" <?= ($ccodevalue['phone'] == '91'?'selected':'') ?>><?= $ccodevalue['name'].' (+'.$ccodevalue['phone'].')' ?></option>
                                            <?php endforeach ?> 
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-8">
                                    <div class="input-box">
                                        <input type="text" class="form-control" pattern="[1-9]{1}[0-9]{9}" title="Enter 10 digit mobile number" id="mobile" placeholder="Enter Mobile Number">
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="input-box">
                                        <button class="btn btn-primary btn-block w-100" type="button" id="mobile-btn">Get OTP</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div id="otp-form" style="display:none">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="input-box">
                                        <input type="text" pattern="[1-9]{1}[0-9]{9}" title="Enter 10 digit mobile number" id="otp_mobile" readonly>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="input-box">
                                        <input type="number" id="otp" placeholder="Enter OTP">
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="input-box">
                                        <button class="btn btn-primary btn-block w-100" type="button" id="otp-btn">Verify</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div id="user-detail-form" style="display:none">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="input-box">
                                        <input type="text" id="fullname" placeholder="Full name" required>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="input-box">
                                        <input type="text" id="email" placeholder="Email address">
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="input-box">
                                        <input type="text" pattern="[1-9]{1}[0-9]{9}" title="Enter 10 digit mobile number" id="user_mobile" placeholder="Mobile Number" readonly>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="input-box">
                                    <button type="button" class="btn btn-primary btn-block w-100" style="font-size: 18px" id="register-btn">
                                        <span id="sign-up">Sign up</span>
                                        <span id="sign-up-loader" style="display: none;">
                                            <i class="fa fa-circle-o-notch fa-spin"></i> Loading...
                                        </span>
                                    </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<input type="hidden" id="event_id" value="<?php if(isset($event_id)){echo $event_id;} ?>">
<input type="hidden" id="event_title" value="<?php if(isset($event_title)){echo $event_title;} ?>">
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
//generate OTP
$("#mobile-btn").click(function(e){
    e.preventDefault();
    $.ajax({
        url: "<?= base_url('api/login/generateOtp');?>",
        type: 'post',
        data: {mobile:'+'+$('#country_code').val()+$('#mobile').val()},
        dataType: 'json',
        beforeSend: function() {
                    $("#mobile-btn").attr("disabled", true);
                    $("#mobile-btn").html("Generating...");
                }, 
        success: function(res) {
                    if(res.return == true){
                        $(".error").hide();
                        $('#mobile-btn').removeAttr("disabled");
                        $('#mobile-btn').html("Get otp");
                        
                        $('#otp-btn').html("Verify");
                        $('#otp_mobile').val($('#country_code').val()+$('#mobile').val());
                        $("#mobile-form").slideUp();
                        $("#otp-form").fadeIn();
                    }else{
                        $('#mobile-btn').removeAttr("disabled");
                        $('#mobile-btn').html("Get otp");
                        
                        $(".error").show();
                        $(".error").html('<i class="fas fa-times text-danger"></i>&nbsp;'+res.msg);
                    }          
                },
        error: function (response) {
            
            $(".error").show();
            $(".error").html('<i class="fas fa-times text-danger"></i>&nbsp;Something went wrong!!');
            $('#mobile-btn').removeAttr("disabled");
            $('#mobile-btn').html("Verify");
                }
    });
});
//Verify otp
$("#otp-btn").click(function(e){
    e.preventDefault();
    $.ajax({
        url: "<?= base_url('api/login/verifyOtp');?>",
        type: 'post',
        data: {mobile:'+'+$('#country_code').val()+$('#mobile').val(),otp:$('#otp').val()},
        dataType: 'json',
        beforeSend: function() {
                    $("#otp-btn").attr("disabled", true);
                    $("#otp-btn").html("Verifying...");
                }, 
        success: function(res) {
                    if(res.return == true){   
                        if(res.is_exist == 'no')
                        {
                            $(".error").hide();                         
                            $("#otp-form").slideUp();
                            $("#user-detail-form").fadeIn();
                            $("#user_mobile").val($('#country_code').val()+$('#mobile').val());
                        }
                        else
                        {
                            UserLogin();
                        }
                    }else{
                        $('#otp-btn').removeAttr("disabled");
                        $('#otp-btn').html("Verify");
                        
                        $(".error").show();
                        $(".error").html('<i class="fas fa-times text-danger"></i>&nbsp;'+res.msg);
                    }          
                },
        error: function (response) {
            $(".error").show();
            $(".error").html('<i class="fas fa-times text-danger"></i>&nbsp;Something went wrong!!');
            $('#otp-btn').removeAttr("disabled");
            $('#otp-btn').html("Verify");
                }
    });
});
$("#register-btn").click(function(e){
                
    var fullname = $('#fullname').val();
    var email = $('#email').val();
    var mobile = '+'+$('#user_mobile').val();
    $.ajax({
      type: "POST",
      url : "<?= base_url('api/login/submitRegister');?>",
      dataType: "JSON",
      data : {
          'fullname':fullname,
          'email':email,
          'mobile':mobile,
      },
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
                var event_id = $('#event_id').val();
                var event_title = $('#event_title').val();
                if(event_id){
                    window.location = "<?= base_url('event-detail/'); ?>"+event_id;
                }else{
                    window.location = "<?= base_url(); ?>";
                }
                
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
function UserLogin()
{
    var mobile = '+'+$('#country_code').val()+$('#mobile').val();
    $.ajax({
      type: "POST",
      url : "<?= base_url('api/login/UserLogin');?>",
      dataType: "JSON",
    //   data : "mobile="+mobile,
      data : {
        'mobile':mobile
      },
      cache : false,
      beforeSend: function() {
        $("#otp-button").attr("disabled",true);    
        $("#otp-button").html('Loading..');      
    }, 
      success: function(res)
      {
        if(res.return)
        {
            $("#error").hide();
            $("#success").show();
            $("#otp-button").html('<i class="fa fa-circle-o-notch fa-spin"></i> Redirecting...');
            setTimeout(function(){
                var event_id = $('#event_id').val();
                var event_title = $('#event_title').val();
                if(event_id){
                    window.location = "<?= base_url('event-detail/'); ?>"+event_id;
                }else{
                    window.location = "<?= base_url(); ?>";
                }
            },2000);
        }
        else
        {
            $("#error-message").html(res.msg);
            $("#error").show();
            $("#success").hide();
            $("#otp-button").removeAttr("disabled"); 
            $("#otp-button").html('Verify');      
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
};
</script>
</body>

</html>
