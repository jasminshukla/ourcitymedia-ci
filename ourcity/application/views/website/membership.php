<div class="about-author-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="about-author-content">
                    <h3 class="text-center">Membership</h3>
                        <div class="archive-content">
                <h6 class="error" style="display:none;color:red"></h6>
                <h6 class="success" style="display:none;color:green"></h6>
                            <div class="row">
                                <?php foreach($memberships as $membership){ ?>
                                <div class="col-lg-6 col-md-6">
                                    <div class="archive-items membership-col membership-div<?= $membership['id']; ?>">
                                        <div class="section-title">
                                            <h4><?= $membership['package_name']; ?>
                                            <span class="title<?= $membership['id']; ?>" style="font-size:15px"></span>
                                            <span class="expired-on<?= $membership['id']; ?>" style="font-size:15px"></span>
                                            </h4>
                                        </div>
                                        <h4><i class="fas fa-rupee-sign"></i><?= $membership['package_price'].'/ <span class="text-md">'.$membership['duration'].'</span>'; ?></h4> 
                                        <p><?= $membership['package_description']; ?></p> 
                                        <div class="text-right mt-5">
                                        
                                        <button class="btn btn-primary btn-sm upgradeMemBtn<?= $membership['id']; ?>" onclick="payMembership(<?= $membership['id']; ?>,<?= $membership['package_price']; ?>)">Upgrade</button>
                                        </div>
                                    </div>
                                </div>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
<input type="hidden" value="<?= $user['fullname']; ?>" id="fullname">
<input type="hidden" value="<?= $user['emailid']; ?>" id="emailid">
<input type="hidden" value="<?= $user['mobile']; ?>" id="mobile">
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <script>
    $(document).ready(function(){
        checkCurrentMembership();
       
    });
    function checkCurrentMembership()
    {
        $.ajax({
            type: "POST",
            url : "<?= base_url('Website/checkCurrentMembership');?>",
            dataType: "JSON",
            data : '',
            cache : false,
            success: function(res)
            {
                if(res.return)
                {
                    if(res.package_id == '2')
                    { 
                        $(".upgradeMemBtn"+1).hide(); 
                        $(".title1").hide();   
                        $(".expired-on1").hide();   
                        $(".membership-div1").css("background-color", "#fff");
                    }
                    $(".upgradeMemBtn"+res.package_id).hide();  
                    $(".title"+res.package_id).html('(Current Membership)');   
                    $(".expired-on"+res.package_id).html('Will expire on- '+res.expired_on);   
                    $(".membership-div"+res.package_id).css("background-color", "#fce6de");
                }
            },
        });
    }
function upgradeMembership(id){
    $.ajax({
      type: "POST",
      url : "<?= base_url('Website/upgradeMembership');?>",
      dataType: "JSON",
      data : {
        id:id
      },
      cache : false,
        beforeSend: function() {
        $(".upgradeMemBtn"+id).attr("disabled",true);       
        }, 
      success: function(res)
      {
        if(res.return)
        {
            checkCurrentMembership();
            $(".error").hide();
            $(".success").show();
            $(".success").html('<strong>'+res.msg+'</strong>');
            $(".upgradeMemBtn"+id).removeAttr("disabled"); 
            $(".upgradeMemBtn"+id).hide(); 
           
        }
        else
        {
            $(".error").html('<strong>'+res.msg+'</strong>');
            $(".error").show();
            $(".success").hide();
            $(".upgradeMemBtn"+id).removeAttr("disabled"); 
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
};
function payMembership(id,price){
    var options = {
        "key": "rzp_test_9nUr0k2kwjLrhZ", // Enter the Key ID generated from the Dashboard
        "amount": price*100, // Amount is in currency subunits. Default currency is INR. Hence, 50000 refers to 50000 paise
        "currency": "INR",
        "name": "Our City",
        "description": "Membership payments",
        "image": "<?= base_url('website_assets/img/logo.jpg');?>",
        "handler": function (){
            upgradeMembership(id)
       },
        "modal": {
            "ondismiss": function(){
                window.location = "membership";
            }
        },
        "prefill": {
            "name": $('#fullname').val(),
            "email": $('#emailid').val(),
            "contact": $('#mobile').val()
        },
        "notes": {
            "address": "Razorpay Corporate Office"
        },
        "theme": {
            "color": "#3399cc"
        }
    };
    var rzp1 = new Razorpay(options);
    rzp1.on('payment.failed', function (response){
            $(".error").html(response.error.description);
            $(".error").show();
            // // alert(response.error.description);
            // // alert(response.error.source);
            // // alert(response.error.step);
            // // alert(response.error.reason);
            // // alert(response.error.metadata.order_id);
            // // alert(response.error.metadata.payment_id);
    });
                rzp1.open();
};
</script>
