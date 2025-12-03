
<style>
    .breadcrumb-section .breadcrumb-content .breadcrumb .breadcrumb-item {
        color: #000 !important;
    }
        .breadcrumb-section .breadcrumb-content .breadcrumb .breadcrumb-item + .breadcrumb-item:before {
        color: #000 !important;
    }
    .breadcrumb-section .breadcrumb-content .breadcrumb .breadcrumb-item a {
        color: #000 !important;
    }
    .breadcrumb-section .breadcrumb-content h2 {
        color: #000 !important;
    }
</style>
    <!-- breadcrumb start -->
    <section class="breadcrumb-section pt-0">
        <img src="<?= base_url('assets/uploads/'.$vendor['banner'].''); ?>" class="bg-img img-fluid blur-up lazyload" onerror="this.src='<?= base_url('website_assets/images/banner/hotels.jpg'); ?>'" alt="">
        <div class="breadcrumb-content">
            <div>
                <h2><?= $title; ?></h2>
                <nav aria-label="breadcrumb" class="theme-breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= base_url(); ?>">Home</a></li>
                        <li class="breadcrumb-item"><a href="<?= base_url(); ?>"><?= $title; ?></a></li>
                        <li class="breadcrumb-item active" aria-current="page"><?= $vendor['name']; ?></li>
                    </ol>
                </nav>
            </div>
        </div>
        <div class="title-breadcrumb">Dazzling Deals</div>
    </section>
    <!-- breadcrumb end -->

<!-- section start -->
<section class="xs-section bg-inner">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="filter-panel">
                    <div class="left-filter">
                        <div class="respon-filter-btn">
                            <h6> filter <i class="fas fa-sort-down"></i></h6>
                            <span class="according-menu"></span>
                        </div>
                        <div class="filters respon-filter-content filter-button-group">
                            <ul>
                                <li class="active" data-filter="*">All</li>
                                <?php foreach($categories as $category){ 
                                    $cat_data = $this->model->getRowData('coupon_category',['id'=>$category]);
                                    ?>
                                <li data-filter=".<?= $cat_data['id']; ?>"><?= $cat_data['name']; ?></li>
                                <?php } ?>
                            </ul>
                        </div>
                        <?php if(empty($coupons)){ ?>
                        <h4 class="text-center mt-5">No coupons found</h4>
                        <?php } ?>
                    </div>
                </div>
            </div>
            <div class="col-lg-12 ratio3_2">
                <div class="product-wrapper-grid special-section grid-box">
                    <div class="row  content grid">
                    <?php foreach($coupons as $coupon){ 
                        if($this->session->userdata('user_logged_in')){
                            $userData = $this->model->getRowData('user',['id'=>$this->session->userdata('user_id')]);
                            $countCouponRedeemed = $this->model->countData('coupon_redemption',['user_id'=>$userData['id'],'coupon_id'=>$coupon['id'],'is_redeem'=>1]);
                            $redeem_left = $coupon['redeem_limit'] - $countCouponRedeemed;
                            $is_expired = checkSubscriptionExpirationByVendorPlan($this->session->userdata('user_id'),$coupon['vendor_id'],$coupon['plan_id']);
                            
                        }
                        // else{
                        //     $is_expired = 'expired';
                        // }
                        ?>
                        <div class="col-xl-3 col-lg-4 col-sm-6 <?= $coupon['coupon_category_id']; ?> grid-item wow fadeInUp" data-class="popular">
                            <div class="special-box p-0">
                                <div class="special-img">
                                    <!-- <a href="javascript:void(0)"> -->
                                        <img src="<?= base_url('assets/uploads/'.$coupon['icon'].'');?>"
                                            class="img-fluid blur-up lazyload bg-img" alt="" onerror="this.src='<?=base_url('website_assets/images/default/category_banner.jpeg')?>'">
                                    <!-- </a> -->
                                    <div class="top-icon">
                                        <a href="#" class="" data-bs-toggle="tooltip" data-placement="top" title=""
                                            data-original-title="Add to Wishlist">
                                            <?php if(!$this->session->userdata('user_logged_in')){ ?>
                                                <i class="fa fa-lock"></i>
                                            <?php } else if($is_expired == 'expired'){ ?>
                                                <i class="fa fa-lock"></i>
                                            <?php } else{
                                                $planStatus = $this->model->getRowData('subscription_plans',['id'=>$coupon['plan_id']])['is_disable'];
                                                if($planStatus == 0){ echo '<i class="fa fa-unlock"></i>'; }else {
                                                    echo '<a href="javascript:void(0)" onclick="subscriptionPlanBlockAlert()"><i class="fa fa-ban text-danger"></i></a>';
                                                }
                                                ?>
                                                
                                            <?php }?>
                                        </a>
                                    </div>
                                </div>
                                <div class="special-content restaurant-detail">
                                    <a href="javascript:void(0)">
                                        <h5><?= $coupon['title']; ?>
                                    
                                        <!-- <i class="text-primary" style="font-size: 13px;float: right;"><?= intval($coupon['off_percentage']); ?>%off</i> -->
                                        </h5>
                                    </a>
                                    
                                    <div class="product-overlay">
                                        <a href="javascript:void(0)" onclick="fetchCouponDetail(<?= $coupon['id']; ?>)" class="btn btn-rounded btn-sm color2 mt-4 text-sm">Detail</a>
                                    </div>  
                                    <!-- <p class="text-dark" style="font-weight: bold;">
                                                <del class="text-danger" style="float: right;font-size: 13px;">₹<?= $coupon['actual_revenue']; ?></del>
                                                <span style="float: right;">₹<?= $coupon['estimated_revenue']; ?></span>&nbsp;&nbsp;
                                            </span>
                                    <ul>
                                        <li>Code- <?= $coupon['coupon_code']; ?></li>
                                        <?php if($this->session->userdata('user_logged_in')){ ?>
                                            <li>Redeem Limit- <?= $redeem_left.' out of '.$coupon['redeem_limit']; ?></li>
                                        <?php }else{ ?>
                                            <li>Redeem Limit- <?= $coupon['redeem_limit']; ?></li>
                                        <?php } ?>
                                        <?php if($coupon['loyality_point']!==NULL && $coupon['loyality_point']!=='' && $coupon['loyality_point']!==0){ ?>
                                        <li>Loyality point- <?= $coupon['loyality_point']; ?></li>
                                        <?php } ?>
                                        <li><a href="javascript:void(0)" onclick="displayAvailability('<?= $coupon['available_days'] ?>')"> Check availability</a></li>
                                        <?php if($coupon['description']){ ?>
                                            <li><a href="javascript:void(0)" onclick="displayDescription('<?= $coupon['description'] ?>')"> Description</a></li>
                                        <?php } ?>
                                    </ul> -->
                                    
                                    <?php
                                    if($this->session->userdata('user_logged_in')){
                                        $userData = $this->model->getRowData('user',['id'=>$this->session->userdata('user_id')]);
                                        // $available = 'no';if($coupon['available_days']){
                                        //     if (str_contains($coupon['available_days'], date ('l'))) { 
                                        //         $available = 'yes';
                                        //     }
                                        // }
                                        
                                        // $is_expired = checkSubscriptionExpiration($userData['subscription_expired_on'],$userData['order_id']);
                                        // if($available == 'yes'){
                                            $is_expired = checkSubscriptionExpirationByVendorPlan($userData['id'],$this->uri->segment(2),$coupon['plan_id']);
                                            
                                            if($countCouponRedeemed >= $coupon['redeem_limit']){
                                                $redeemStatus = 'out';
                                            }else{
                                                $redeemStatus = 'in';
                                            }

                                            //check this coupon is accepted by vendor or not
                                        

                                            if($redeemStatus == 'in'){
                                            if($is_expired !== 'expired' && $is_expired !== '' ){
                                                $planStatus = $this->model->getRowData('subscription_plans',['id'=>$coupon['plan_id']])['is_disable'];
                                                if($planStatus == 0){
                                                ?>
                                                    <!-- <div class="product-overlay">
                                                        <a href="#" onclick="redeemCoupon(<?= $coupon['id']; ?>)" class="btn btn-rounded btn-sm color2 mt-4 text-sm">Redeem</a>
                                                    </div> -->
                                                <?php } else{ ?>
                                                    <!-- <div class="product-overlay">
                                                        <a href="javascript:void(0)" onclick="subscriptionPlanBlockAlert()" class="btn btn-rounded btn-sm color2 mt-4 text-sm">Redeem</a>
                                                    </div> -->
                                                <?php } ?>
                                            
                                            <?php    }else{ ?>
                                                <!-- <div class="product-overlay">
                                                    <a href="#" onclick="subscribeAlert()" class="btn btn-rounded btn-sm color2 mt-4 text-sm">Redeem</a>
                                                </div> -->
                                            <?php }}else{ ?>
                                                <!-- <div class="product-overlay">
                                                    <a href="#" onclick="redeemExpired()" class="btn btn-rounded btn-sm color2 mt-4 text-sm">Redeem</a>
                                                </div> -->
                                            <?php }   ?> 
                                            <?php /*} else{ /*else of availability*/  ?>
                                                <!-- <div class="product-overlay">
                                                    <a href="#" onclick="notAvaibleAlert()" class="btn btn-rounded btn-sm color2 mt-4 text-sm">Redeem</a>
                                                </div> -->
                                    <?php /*} */ ?> 
                                    <?php } else{ ?>
                                        <!-- <div class="product-overlay">
                                        <a href="#" onclick="loginAlert()" class="btn btn-rounded btn-sm color2 mt-4 text-sm">Redeem</a>
                                        </div> -->
                                    <?php } ?>
                                </div>
                                <?php if($coupon['coupon_type'] == 'Free'){ ?>
                                    <div class="label-offer" style="background-color: #2d8200 !important;"><?= $coupon['coupon_type']; ?></div>
                                <?php }else{ ?>
                                    <div class="label-offer"><?= $coupon['coupon_type']; ?></div>
                                <?php } ?>
                                
                            </div>
                        </div>
                    <?php } ?>
                    </div>
            </div>
        </div>
    </div>
</section>
<!-- section End -->
<!-- scanner modal start -->
<div class="modal fade edit-profile-modal" id="scannerModal" tabindex="-1" role="dialog"
        aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Scan QR</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-3"></div>
                            <div class="col-md-6">
                                <video id="preview" style="width:100%;"></video>
                            </div>
                        <div class="col-md-3"></div>
                      <div class="col-md-12">
                        <p class="content"></p>
                      </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<!-- scanner modal end -->
<script>
    function redeemCoupon(coupon_id){
        Swal.fire({
                text : 'Are you sure?',
                icon: 'question',
                confirmButtonColor: 'rgba(0, 0, 0, 0.7)',
                confirmButtonText: 'Yes',
                showCancelButton: true,
                cancelButtonText: 'No',
            }).then((result) => {
                if (result.isConfirmed) {
                    submitCoupon(coupon_id);
                }else{
                    return false;
                }
                
            })

    }
    function submitCoupon(coupon_id)
    {
        $('#scannerModal').modal('toggle'); 
        let scanner = new Instascan.Scanner({ video: document.getElementById('preview') });
            scanner.addListener('scan', function (content) {
                handleScannedData(content,coupon_id)           
            });
            Instascan.Camera.getCameras().then(function (cameras) {
              if (cameras.length > 0) {
                scanner.start(cameras[0]);
              } else {
                alert('No cameras found.');
              }
            }).catch(function (e) {
              console.error(e);
            });
       
    }
    function handleScannedData(content,coupon_id){
            //   var email_result = content.split('Vendor email - ')[1];
            //   if(typeof(email_result)  === "undefined"){
            //         toastr.error('Invalid QR');
            //         return false;
            //   }
            //   $('.content').html(content);
            //   var email_index = email_result.indexOf(" | Vendor mobile -");
            //   var email_substring = email_result.substr(0, email_index);
            //   var vendor_email = email_substring;
            var vendor_id_result = content.split('Vendor id - ')[1];
              if(typeof(vendor_id_result)  === "undefined"){
                Swal.fire({
                position: 'center',
                icon: 'error',
                title: 'Invalid QR',
                showConfirmButton: false,
                timer: 2500
                })
                setTimeout(function() {
                    // location.reload();
                }, 3000);
                    return false;
              }
            //   $('.content').html(content);
              var vendor_id_index = vendor_id_result.indexOf(" | Vendor mobile -");
              var vendor_id_substring = vendor_id_result.substr(0, vendor_id_index);
              var vendor_unique_id = vendor_id_substring;
               $.ajax({
                    url: "<?php echo base_url('website/redeemCoupon'); ?>",
                    method: "POST",
                    data: {          
                        coupon_id:coupon_id,
                        // vendor_email:vendor_email,
                        vendor_id:'<?= $this->uri->segment(2); ?>',
                        vendor_unique_id:vendor_unique_id
                    },
                    dataType:'json',
                    success:function(res){
                        if(res.return)
                        {
                            Swal.fire({
                                text : res.msg,
                                icon: 'success',
                                confirmButtonColor: 'rgba(0, 0, 0, 0.7)',
                                confirmButtonText: 'Ok',
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    location.reload();
                                }else{
                                    return false;
                                }
                                
                            })
                        }
                        else
                        {
                            Swal.fire({
                            position: 'center',
                            icon: 'error',
                            title: res.msg,
                            showConfirmButton: false,
                            timer: 2500
                            })
                            setTimeout(function() {
                                // location.reload();
                            }, 3000);
                        }
                    }
                });
            }
 
    
    function displayAvailability(available_days){
        if(available_days){
            var text = '<div class="share-i">'+
        ''+available_days+''+
        '</div>';
        }else{
            var text = '<div class="share-i">'+
        'Not available'+
        '</div>'
        }
		Swal.fire({
		title: 'Available days',
        html:text,
        showCloseButton: true,
        showConfirmButton: false,
		showClass: {
		popup: 'animate__animated animate__fadeInDown'
		},
		hideClass: {
		popup: 'animate__animated animate__fadeOutUp'
		}
		})
	}
    function displayDescription(description){
        if(description){
            var text = '<div class="share-i">'+
        ''+description+''+
        '</div>';
        }
		Swal.fire({
            title: 'Description',
            html:text,
            showCloseButton: true,
            showConfirmButton: false,
            showClass: {
                popup: 'animate__animated animate__fadeInDown'
            },
            hideClass: {
                popup: 'animate__animated animate__fadeOutUp'
            }
		})
	}
    function fetchCouponDetail(coupon_id){
        $.ajax({
            url: "<?php echo base_url('website/fetchCouponDetail'); ?>",
            method: "POST",
            data:  {
                'coupon_id':coupon_id
            },
            success:function(data){
                displayCouponDetail(data);
            }
        });
        
	}
    function displayCouponDetail(data){
        // if(available_days){
        //     var text = '<div class="share-i">'+
        // ''+available_days+''+
        // '</div>';
        // }else{
        //     var text = '<div class="share-i">'+
        // 'Not available'+
        // '</div>'
        // }
		Swal.fire({
		title: 'Coupon detail',
        html:data,
        showCloseButton: true,
        showConfirmButton: false,
		showClass: {
		popup: 'animate__animated animate__fadeInDown'
		},
		hideClass: {
		popup: 'animate__animated animate__fadeOutUp'
		}
		})
    }
</script>