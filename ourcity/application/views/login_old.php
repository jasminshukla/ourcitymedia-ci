
<html>
  <head>
    <!-- Latest compiled and minified CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@3.3.7/dist/css/bootstrap.min.css" integrity="sha384-BVYiiSIFeK1dGmJRAkycuHAHRg32OmUcww7on3RYdg4Va+PmSTsz/K68vbdEjh4u" crossorigin="anonymous">

    <!-- Optional theme -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@3.3.7/dist/css/bootstrap-theme.min.css" integrity="sha384-rHyoN1iRsVXV4nD0JutlnGaslCJuC7uwjduW9SVrLvRYooPp2bWYgmgJQIXwl/Sp" crossorigin="anonymous">

  </head>
  <body>
      <div class="container">
        <div class="row" style="margin-top: 142px;">
          <div class="col-md-12">
              <div class="alert alert-danger icons-alert" style="margin-bottom: 0px; display: none;" id="error">
                  <button type="button" class="close" data-dismiss="alert" aria-label="Close" style="margin-top: 9px;">
                    <i class="icofont icofont-close-line-circled"></i>
                  </button>
                  <p style="font-weight: bold; margin: 9px 0;" id="error-message">
                  </p>
              </div>

              <div class="alert alert-success icons-alert" style="margin-bottom: 0px; display: none;" id="success">
                  <button type="button" class="close" data-dismiss="alert" aria-label="Close" style="margin-top: 9px;">
                    <i class="icofont icofont-close-line-circled"></i>
                  </button>
                  <p style="font-weight: bold; margin: 9px 0;">
                      Login Successfull...
                  </p>
              </div>
              
          </div>
          <div class="col-md-3">
          </div>
          <div class="col-md-6">
            <h3 class="text-center">Admin Login</h3>
            <form  method="post" id="login">
              <div class="form-outline mb-4">
                <label class="form-label" for="form2Example1">Email address</label>
                <input type="email" id="email" class="form-control" />
              </div><br>
              <div class="form-outline mb-4">
                <label class="form-label" for="form2Example2">Password</label>
                <input type="password" id="pass" class="form-control" />
              </div><br>
              <button type="submit" class="btn btn-primary btn-md btn-block waves-effect waves-light text-center m-b-20" style="font-size: 18px" id="sign-in-button">
                  <span id="sign-in">Sign in</span>
                  <span id="sign-in-loader" style="display: none;">
                      <i class="fa fa-circle-o-notch fa-spin"></i> Checking...
                  </span>
              </button>

            </form>
          </div>
          <div class="col-md-3">
          </div>
        </div>
      </div>
  </body>
  </html>


  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

<script>
$('#login').submit(function(event) {
  event.preventDefault();
    var email = $('#email').val();
    var pass = $('#pass').val();
    $.ajax({
      type: "POST",
      url : "welcome/admin_login",
      dataType: "JSON",
      data : "email="+email+"&pass="+pass,
      cache : false,
      beforeSend: function() {
        $("#sign-in").hide();
        $("#sign-in-loader").show();
        $("#sign-in-button").attr("disabled",true);       
    }, 
      success: function(res)
      {
        if(res[0] == '0')
        {
            $("#error").hide();
            $("#success").show();
            $("#sign-in-loader").html('<i class="fa fa-circle-o-notch fa-spin"></i> Redirecting...');
            setTimeout(function(){
                window.location = "detail";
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
      }
    });
});
</script>
