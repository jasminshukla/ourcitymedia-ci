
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
                                    <p style="text-align: justify;"><?= $event['description']; ?></p>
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
                                   
<?php if($event['is_paid']== 'Yes'){ ?>
<span class="text-dark" style="font-weight: bold;font-size: 20px;">
<?php foreach($event_types as $types){ ?>
    <p><?= $types['type'].'- ₹'. $types['amount'];?></p>
<?php } } ?>
</span>
                                    <?php if($this->session->userdata('user_logged_in')){ ?>
                                    <button class="btn btn-primary registerBtn" style="float: right;" onclick="registerEvent();">Register for this event</button>
                                    <?php }else{ 
                                        $event_title = strtolower(preg_replace('/[^a-zA-Z0-9_.]/', '-', $event['title']));
                                        ?>
                                        <button class="btn btn-primary registerBtn" style="float: right;" onclick="loginAlert('<?= $event['id']; ?>','<?= $event_title; ?>');">Register for this event</button>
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
<input type="hidden" id="amount">
<input type="hidden" value="<?= $event['id']; ?>" id="id">
<input type="hidden" value="<?php if(isset($user['fullname'])){echo $user['fullname'];}; ?>" id="fullname">
<input type="hidden" value="<?php if(isset($user['emailid'])){echo $user['emailid'];}; ?>" id="emailid">
<input type="hidden" value="<?php if(isset($user['mobile'])){echo $user['mobile'];}; ?>" id="mobile">
    </section>
        <!-- Modal -->
        <div class="modal fade modal-bookmark" id="registerEventModel" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel"><?= $event['title']; ?></h5>
                <button class="fa fa-times" type="button" data-bs-dismiss="modal" aria-label="Close" onclick="closeRegisterEventModal();"></button>
              </div>
              <div class="modal-body">
                    <div class="container">
                        <div class="row">
                            <div class="col-lg-12">
                                <?php foreach($event_types as $types){ ?>
                                <div class="form-check mt-2">
                                    <input class="form-check-input" type="checkbox" value="<?= $types['amount']; ?>" data-id="<?= $types['id']; ?>" data-name="<?= $types['type']; ?>" id="event_types" name="event_types" required>
                                    <label class="form-check-label" for="flexCheckDefault">
                                        <?= $types['type'].'- ₹'. $types['amount'];?>
                                        <input type="text" class="ml-2" name="qty" id="qty<?= $types['id']; ?>" required placeholder="Quantity" onkeyup="handleAmount()">
                                        <input type="hidden" class="ml-2" id="amount<?= $types['id']; ?>">
                                    </label>
                                </div>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-primary registerBtn" style="float: right;" onclick="payEvent();">Pay now</button>
                </div>
            </div>
          </div>
        </div>
        <!-- Modal -->
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <!--====== POST LAYOUT 1 PART ENDS ======-->
<script>
    function registerEvent()
    {
        if($('#is_paid').val() == 'Yes')
        {
            $('#registerEventModel').modal('toggle');
            // payEvent();
        }
        else
        {
            handleEvent();
        }
    }

    $('input[name="event_types"]:checked').each(function(i){
            var qty = $('#qty'+$(this).attr("data-id")+'').val();
            if(qty == null ||qty == undefined || qty == ""){
                alert("field is empty");
            }
        });
        // if($('input[name="qty"]').val() == null || $('input[name="qty"]').val() == undefined || $('input[name="qty"]').val() == "")
        // if (qty.length === 0) 
        // {
        //     alert("field is empty");
        // }
        
    function payEvent(){
        var qty = [];
        var qty_error = false;
        $('input[name="event_types"]:checked').each(function(i){
            qty[i] = $('#qty'+$(this).attr("data-id")+'').val();
            var q = $('#qty'+$(this).attr("data-id")+'').val();
            if(q == null ||q == undefined || q == "" || q == 0){
                qty_error = true;
            }
        });
        if (qty.length === 0) 
        {
            toastr.error("Please select atleast one event");
        }else if(qty_error == true){
            toastr.error("Please enter quantity");
        }
        else{
            var price = $('#amount').val();
            var options = {
            "key": "rzp_test_9nUr0k2kwjLrhZ", // Enter the Key ID generated from the Dashboard
            // "key": "rzp_live_XTeJlA4fREK4Iz", // Enter the Key ID generated from the Dashboard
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
    var event_types = [];
    var qty = [];
    var amount = [];
    $('input[name="event_types"]:checked').each(function(i){
        event_types[i] = $(this).attr("data-id");
        qty[i] = $('#qty'+$(this).attr("data-id")+'').val();
        amount[i] = $('#amount'+$(this).attr("data-id")+'').val();
    });
    $.ajax({
      type: "POST",
      url : "<?= base_url('Website/handleEvent');?>",
      dataType: "JSON",
      data : {
        id:$('#id').val(),
        event_types:JSON.stringify(event_types),
        quantities:JSON.stringify(qty),
        amounts:JSON.stringify(amount),
        is_paid:$('#is_paid').val(),
        amount:$('#amount').val(),
      },
      cache : false,
        // beforeSend: function() {
        // $(".registerBtn").attr("disabled",true);       
        // }, 
      success: function(res)
      {
        if(res.return)
        {
            $(".error").hide();
            $(".success").show();
            $(".success").html('<strong>'+res.msg+'</strong>');
            // $(".registerBtn").attr("disabled"); 
            $(".registerBtn").remove(); 
            $('#registerEventModel').modal('toggle');
           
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
function loginAlert(event_id,event_title){
        Swal.fire({
            text : 'Please login first',
            icon: 'info',
            confirmButtonColor: 'rgba(0, 0, 0, 0.7)',
            confirmButtonText: 'Login',
            showCloseButton: true,
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = '<?= base_url('register/'); ?>'+event_id+'/'+event_title;
            }else{
                return false;
            }
            
        })
    }
    function closeRegisterEventModal(){
    $('#registerEventModel').modal('toggle'); 
  }
    // checkbox validations

    var event = $('input[name="event_types"]');
    // var total = 0;

    // var event_types = [];
    // var event_amount = [];
    // var qty = [];
    event.change(function(){
        handleAmount();
    //     // var qty = $('#qty'+$(this).attr("data-id")+'').val();
    //     if ($(this).prop('checked')==true){ 
    //         total = parseInt(total) + parseInt(this.value);
    //     }else{
    //         total = parseInt(total) - parseInt(this.value);
    //     }
    //     $('#amount').val(total);
    // if($('input[name="event_types"]:checked').length>0) {
    //   event.removeAttr('required');
    // } else {
    //   event.attr('required', 'required');
    // }
});

function handleAmount(){
    var event_types = [];
    var event_amount = [];
    var qty = [];
    var total = 0;
    $('input[name="event_types"]:checked').each(function(i){
        event_types[i] = $(this).attr("data-id");
        event_amount[i] = $(this).val();
        qty[i] = $('#qty'+$(this).attr("data-id")+'').val();
    });
    for (let i = 0; i < event_types.length; ++i) {
        // alert(event_amount[i]*qty[i]);
        if(qty[i] == null || qty[i] == ''){
            var quantity = 1;
        }else{
            var quantity = qty[i];
        }
        total+= event_amount[i]*quantity;
        $('#amount'+event_types[i]+'').val(event_amount[i]*quantity);
    }
    $('#amount').val(total);

};
</script>