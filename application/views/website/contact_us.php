
    <!--====== CONTACT INFO PART START ======-->

    <div class="contact-info-area pt-70 pb-90">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-4 col-md-6">
                    <div class="contact-info-item mt-30">
                        <h3 class="title">Headquarters</h3>
                        <span><i class="fas fa-map-marker-alt"></i> LOCATION:</span>
                        <ul>
                            <li><?= $address; ?></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="contact-info-item mt-30">
                        <h3 class="title">Let’s talk</h3>
                        <span><i class="fas fa-phone"></i> CALL NOW:</span>
                        <ul>
                            <li><?= $phone1; ?></li>
                            <li><?= $phone2; ?></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="contact-info-item mt-30">
                        <h3 class="title">Let’s chat</h3>
                        <span><i class="fas fa-envelope"></i> EMAIL:</span>
                        <ul>
                            <li><?= $email1; ?></li>
                            <li><?= $email2; ?></li>
                        </ul>
                    </div>
                </div>
            </div>
            
        </div>
    </div>


    <!--====== CONTACT INFO PART ENDS ======-->

    <!--====== CONTACT PART START ======-->

    <section class="contact-area pb-90">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="contact-box">
                        <form id="contact-form">
                            <h3 class="title">Let’s connect together! <br> Fill out the form.</h3>
                            <div class="row">
                                <div class="col-md-12 mb-2">
                                    <span class="text-success success" style="display:none;"></span>
                                    <span class="text-danger error" style="display:none;"></span>
                                </div>
                                <div class="col-md-6">
                                    <div class="input-box">
                                        <input type="text" id="name" placeholder="Full name">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="input-box">
                                        <input type="text" id="subject" placeholder="Subject">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="input-box">
                                        <input type="email" id="email" placeholder="Email address">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="input-box">
                                        <input type="text" pattern="[1-9]{1}[0-9]{9}" title="Enter 10 digit mobile number" id="phone" placeholder="Phone number">
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="input-box">
                                        <textarea id="comment" cols="30" rows="10" placeholder="Tell us about your message…"></textarea>
                                        <button type="submit" class="btn btn-primary btn-block w-100" style="font-size: 18px" id="contact-button">
                                            <span id="contact">Sign in</span>
                                            <span id="contact-loader" style="display: none;">
                                                <i class="fa fa-circle-o-notch fa-spin"></i> Loading...
                                            </span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="map-area">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d9198.688804852873!2d90.4003856461435!3d23.80073745243844!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e0!3m2!1sen!2sbd!4v1605153382124!5m2!1sen!2sbd" width="600" height="450" style="border:0;" allowfullscreen="" aria-hidden="false" tabindex="0"></iframe>
                            <!-- <iframe src = "https://maps.google.com/maps?q=long,lat&hl=es;z=14&amp;output=embed" width="600" height="450" style="border:0;" allowfullscreen="" aria-hidden="false" tabindex="0"></iframe> -->
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!--====== CONTACT PART ENDS ======-->

    <script>
$('#contact-form').submit(function(event) {
  event.preventDefault();
    $.ajax({
      type: "POST",
      url : "<?= base_url('Website/submit_contact');?>",
      dataType: "JSON",
      data : {
        name:$('#name').val(),
        subject:$('#subject').val(),
        email:$('#email').val(),
        phone:$('#phone').val(),
        comment:$('#comment').val(),
      },
      cache : false,
      beforeSend: function() {
        $("#contact").hide();
        $("#contact-loader").show();
        $("#contact-button").attr("disabled",true);       
    }, 
      success: function(res)
      {
        if(res.return)
        {
            $(".error").hide();
            $(".success").show();
            $(".success").html('<strong>'+res.msg+'</strong>');
            $("#contact-loader").html('<i class="fa fa-circle-o-notch fa-spin"></i> Loading...');
            $("#contact").show();
            $("#contact-loader").hide();
            $("#contact-button").removeAttr("disabled"); 
            $('#contact-form')[0].reset();
           
        }
        else
        {
            $(".error").html('<strong>'+res.msg+'</strong>');
            $(".error").show();
            $(".success").hide();
            $("#contact").show();
            $("#contact-loader").hide();
            $("#contact-button").removeAttr("disabled"); 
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
            $("#contact").show();
            $("#contact-loader").hide();
            $("#contact-button").removeAttr("disabled"); 
    },
    });
});
</script>
