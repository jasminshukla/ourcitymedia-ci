
    <!--====== POST LAYOUT 1 PART START ======-->

    <section class="post-layout-1-area pb-80">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="post-layout-top-content">
                        <div class="post-categories d-flex justify-content-between align-content-center">
                            <div class="categories-item">
                                <span><?= strtoupper($event['category_name']); ?>   / <?php if($event['is_paid']== 'Yes'){ echo '<span class="text-danger">Paid </span>';}else{echo '<span class="text-success">Free</span>';} ?></span>
                            </div>
                        </div>
                        <div class="post-content">
                            <div class="row">
                                <div class="col-lg-12">
                                    <h3 class="title"><?= $event['title']; ?></h3>
                                    <p><?= $event['description']; ?></p>
                                </div>
                                
                            </div>
                        </div>
                        <div class="post-text">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="post-thumb">
                                        <img src="<?= base_url('assets/uploads/'.$event['media_url'].'');?>" style="width: 100%;">
                                    </div>
                                </div>
                                <div class="col-lg-12 mt-1">
                                    <?php if($event['address']){ ?>
                                    <p>Venue - <?= $event['address'];?></p>
                                    <?php } ?>
                                </div>
                                <div class="col-lg-12 mt-1">
                                    
                                    <div class="text">
                                    <?php if($countEvents == 0){ ?>
                                    
                                    <h6 class="error" style="display:none;color:red"></h6>
                                    <h6 class="success" style="display:none;color:green"></h6>
                                    <?php if($event['is_paid']== 'Yes'){ echo '<span class="text-dark" style="
    font-weight: bold;
    font-size: 20px;
"> ₹'.$event['amount'].' onwards </span>';} ?>
                                    <?php if($this->session->userdata('user_logged_in')){ ?>
                                    <button class="btn btn-primary registerBtn" style="float: right;" onclick="registerEvent();">Register for this event</button>
                                    <?php }else{ ?>
                                        <button class="btn btn-primary registerBtn" style="float: right;" onclick="loginAlert('<?= $event['id']; ?>');">Register for this event</button>
                                    <?php } ?>
                                    <?php } else{ ?>
                                            <button class="btn btn-primary" style="float: right;" disabled>Registered</button>
                                        
                                    <?php } ?>
                                </div>
                                    
                                    

                                </div>
                                


                                <?php  $is_expired="";
                                    if($this->session->userdata('user_logged_in'))
                                    {
                                        $userData = $this->model->getRowData('user',['id'=>$this->session->userdata('user_id')]);
                                        $is_expired = checkSubscriptionExpiration($userData['package_expired_on']);
                                        
                                    }
                                    if($is_expired == 'expired' || $is_expired == '')
                                        {
                                    ?>
                                    <div class="post_gallery_items">
                                        <div class="section-title d-flex justify-content-between align-items-center ">
                                            <h6>Advertisement</h6>
                                        </div>
                                        <div class="gallery_item gallery_item-style-2">
                                            <div class="gallery_item_thumb">
                                            <a href="<?= $advertisement['link']; ?>" target="_blank">
                                                <img src="<?= base_url('assets/uploads/'.$advertisement['banner'].'') ?>" alt="advertisement" style="height: 75px;">
                                            </a>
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
<input type="hidden" value="<?= $event['is_paid']; ?>" id="is_paid">
<input type="hidden" value="<?= $event['amount']; ?>" id="amount">
<input type="hidden" value="<?= $event['id']; ?>" id="id">
<input type="hidden" value="<?php if(isset($user['fullname'])){$user['fullname'];}; ?>" id="fullname">
<input type="hidden" value="<?php if(isset($user['emailid'])){$user['emailid'];}; ?>" id="emailid">
<input type="hidden" value="<?php if(isset($user['mobile'])){$user['mobile'];}; ?>" id="mobile">
    </section>

    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <!--====== POST LAYOUT 1 PART ENDS ======-->
<script>
    function registerEvent()
    {
        if($('#is_paid').val() == 'Yes')
        {
            payEvent();
        }
        else
        {
            handleEvent();
        }
    }
    function payEvent(){
        var price = $('#amount').val();
    var options = {
        "key": "rzp_test_9nUr0k2kwjLrhZ", // Enter the Key ID generated from the Dashboard
        "amount": price*100, // Amount is in currency subunits. Default currency is INR. Hence, 50000 refers to 50000 paise
        "currency": "INR",
        "name": "Our City",
        "description": "Event payments",
        "image": "<?= base_url('website_assets/img/logo.jpg');?>",
        "handler": function (){
            handleEvent()
       },
        "modal": {
            "ondismiss": function(){
                location.reload();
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
function handleEvent(){
    $.ajax({
      type: "POST",
      url : "<?= base_url('Website/handleEvent');?>",
      dataType: "JSON",
      data : {
        id:$('#id').val(),
        is_paid:$('#is_paid').val(),
        amount:$('#amount').val(),
      },
      cache : false,
        beforeSend: function() {
        $(".registerBtn").attr("disabled",true);       
        }, 
      success: function(res)
      {
        if(res.return)
        {
            $(".error").hide();
            $(".success").show();
            $(".success").html('<strong>'+res.msg+'</strong>');
            $(".registerBtn").removeAttr("disabled"); 
            $(".registerBtn").remove(); 
           
        }
        else
        {
            // $(".error").html('<strong>'+res.msg+'</strong>');
            // $(".error").show();
            // $(".success").hide();
            // $(".upgradeMemBtn"+id).removeAttr("disabled"); 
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
    },
    });
};
function loginAlert(event_id){
        Swal.fire({
            text : 'Please login first',
            icon: 'info',
            confirmButtonColor: 'rgba(0, 0, 0, 0.7)',
            confirmButtonText: 'Login',
            showCloseButton: true,
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = '<?= base_url('register/'); ?>'+event_id;
            }else{
                return false;
            }
            
        })
    }
</script>