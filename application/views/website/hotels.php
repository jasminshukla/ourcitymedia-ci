<script type="text/javascript" src="<?= base_url('instascan.min.js'); ?>"></script>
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
        <img src="<?= base_url('website_assets/images/banner/hotels.jpg'); ?>" class="bg-img img-fluid blur-up lazyload" onerror="this.src='<?= base_url('website_assets/images/banner/hotels.jpg'); ?>'" alt="">
        <div class="breadcrumb-content">
            <div>
                <h2><?= $title; ?></h2>
                <nav aria-label="breadcrumb" class="theme-breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= base_url(); ?>">Home</a></li>
                        <li class="breadcrumb-item active"><a href="<?= base_url(); ?>"><?= $title; ?></a></li>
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
                                <?php foreach($cities as $city){ 
                                    $city_data = $this->model->getRowData('cities',['id'=>$city]);
                                    if($city_data){
                                    ?>
                                <li data-filter=".<?= $city_data['id']; ?>"><?= $city_data['name']; ?></li>
                                <?php }} ?>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-12 ratio3_2">
                <a href="javascript:void(0)" class="mobile-filter border-top-0">
                    <h5></h5>
                    <img src="../assets/images/icon/adjust.png" class="img-fluid blur-up lazyload" alt="">
                </a>
                <div class="product-wrapper-grid special-section grid-box">
                    <div class="row  content grid">
                        <!--free coupons-->
                        <div class="col-xl-3 col-lg-4 col-sm-6 popular grid-item wow fadeInUp" data-class="popular">
                            <div class="special-box p-0">
                                <div class="special-img">
                                    <a href="<?= base_url('coupons/free') ?>">
                                        <img src="<?= base_url('website_assets/images/free_coupon.png'); ?>" class="img-fluid blur-up lazyload bg-img" alt="" onerror="this.src='<?= base_url('website_assets/images/free_coupon.png'); ?>'">
                                    </a>
                                    <div class="top-icon">
                                        <a href="#" class="" data-bs-toggle="tooltip" data-placement="top" title=""
                                            data-original-title="Add to Wishlist">
                                            <i class="fa fa-unlock"></i>
                                        </a>
                                    </div>
                                </div>
                                <div class="special-content">
                                    <a href="<?= base_url('coupons/free') ?>">
                                        <h5>Free Coupons</h5>
                                    </a>
                                    <ul>
                                        <li></li><br>
                                        <li></li>
                                    </ul>
                                    <div class="product-overlay" href="<?= base_url('coupons/free') ?>">
                                        <a href="<?= base_url('coupons/free') ?>" class="btn btn-rounded btn-sm color2 mt-4 text-sm">View Coupons</a>
                                    </div>  
                                </div>
                            </div>
                        </div>
                         <!--Unlocked coupons-->
                        <?php foreach($hotels as $hotel){
                            // if($this->session->userdata('user_id')){
                                $is_expired = checkSubscriptionExpirationByVendor($this->session->userdata('user_id'),$hotel['id']);
                                if($is_expired == 'expired'){
                                    $clickAction = 'href="'.base_url('coupons/'.$hotel['id'].'').'"';
                                }else{
                                    $clickAction = 'href="'.base_url('coupons/'.$hotel['id'].'').'"';
                                }
                                // check coupon plan is active or not
                                $hotel_plan_status = '';
                                $hotelSubscriptionData = $this->model->getRowData('subscription',['user_id'=>$this->session->userdata('user_id'),'vendor_id'=>$hotel['id']]);
                                
                                if($hotelSubscriptionData){
                                    $hotel_plan_id = $hotelSubscriptionData['plan_id'];
                                    $hotel_plan_status = $this->model->getRowData('subscription_plans',['id'=>$hotel_plan_id])['is_disable'];
                                }
                            // }else{
                            //     $is_expired = 'expired';
                            //     $clickAction = 'href="javascript:void(0)" onclick="loginAlert()"';
                            // }
                            if($is_expired == 'active'){
                            ?>
                            <div class="col-xl-3 col-lg-4 col-sm-6 <?= $hotel['city']; ?> popular grid-item wow fadeInUp" data-class="popular">
                                <div class="special-box p-0">
                                    <div class="special-img">
                                        <a <?= $clickAction; ?>>
                                            <img src="<?= base_url('assets/uploads/'.$hotel['icon'].''); ?>" class="img-fluid blur-up lazyload bg-img" alt="" onerror="this.src='<?= base_url('website_assets/images/banner/hotels.jpg'); ?>'">
                                        </a>
                                        <div class="top-icon">
                                            <a href="#" class="" data-bs-toggle="tooltip" data-placement="top" title=""
                                                data-original-title="Add to Wishlist">
                                                <?php if($hotel_plan_status == 0 && $hotel_plan_status !==''){ ?>
                                                    <?php if($is_expired == 'expired'){ ?>
                                                    <i class="fa fa-lock"></i>
                                                    <?php } else{ ?>
                                                        <i class="fa fa-unlock"></i>
                                                    <?php }?>
                                                <?php }else{ ?>
                                                    <a href="javascript:void(0)" onclick="subscriptionPlanBlockAlert()">
                                                        <i class="fa fa-ban text-danger"></i>
                                                    </a>
                                                <?php } ?>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="special-content">
                                        <a <?= $clickAction; ?>>
                                            <h5><?= $hotel['name']; ?></h5>
                                        </a>
                                        <ul>
                                            <li>
                                                <i class="fa fa-map-marker"></i> <?= $hotel['address']; ?>
                                            </li><br>
                                            <?php if($this->session->userdata('user_id')){ ?>
                                            <li><i class="fa fa-phone"></i> <?= $hotel['contact_mobile']; ?></li>
                                            <?php } ?>
                                        </ul>
                                        <div class="product-overlay">
                                            <a <?= $clickAction; ?> href="javascript:void(0)" class="btn btn-rounded btn-sm color2 mt-4 text-sm">View Coupons</a>
                                        </div>  
                                    </div>
                                </div>
                            </div>
                        <?php }} ?>
                        <!--Locked coupons-->
                        <?php foreach($hotels as $hotel){
                            // if($this->session->userdata('user_id')){
                                $is_expired = checkSubscriptionExpirationByVendor($this->session->userdata('user_id'),$hotel['id']);
                                
                                if($is_expired == 'expired'){
                                    $clickAction = 'href="'.base_url('coupons/'.$hotel['id'].'').'"';
                                }else{
                                    $clickAction = 'href="'.base_url('coupons/'.$hotel['id'].'').'"';
                                }
                            // }else{
                            //     $is_expired = 'expired';
                            //     $clickAction = 'href="javascript:void(0)" onclick="loginAlert()"';
                            // }
                            if($is_expired == 'expired'){
                            ?>
                            <div class="col-xl-3 col-lg-4 col-sm-6 <?= $hotel['city']; ?> popular grid-item wow fadeInUp" data-class="popular">
                                <div class="special-box p-0">
                                    <div class="special-img">
                                        <a <?= $clickAction; ?>>
                                            <img src="<?= base_url('assets/uploads/'.$hotel['icon'].''); ?>" class="img-fluid blur-up lazyload bg-img" alt="" onerror="this.src='<?= base_url('website_assets/images/banner/hotels.jpg'); ?>'">
                                        </a>
                                        <div class="top-icon">
                                            <a href="#" class="" data-bs-toggle="tooltip" data-placement="top" title=""
                                                data-original-title="Add to Wishlist">
                                                <?php if($is_expired == 'expired'){ ?>
                                                    <i class="fa fa-lock"></i>
                                                <?php } else{ ?>
                                                    <i class="fa fa-unlock"></i>
                                                <?php }?>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="special-content">
                                        <a <?= $clickAction; ?>>
                                            <h5><?= $hotel['name']; ?></h5>
                                        </a>
                                        <ul>
                                            <li>
                                                <i class="fa fa-map-marker"></i> <?= $hotel['address']; ?>
                                            </li><br>
                                            <?php if($this->session->userdata('user_id')){ ?>
                                            <li><i class="fa fa-phone"></i> <?= $hotel['contact_mobile']; ?></li>
                                            <?php } ?>
                                        </ul>
                                        <div class="product-overlay" href="<?= base_url('subscribe/'.$hotel['id'].'') ?>">
                                            <a href="<?= base_url('subscribe/'.$hotel['id'].'') ?>" class="btn btn-rounded btn-sm color2 mt-4 text-sm">Buy</a>
                                        </div>  
                                    </div>
                                </div>
                            </div>
                        <?php }} ?>
                    </div>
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
              var email_result = content.split('Vendor email - ')[1];
              if(typeof(email_result)  === "undefined"){
                    toastr.error('Invalid QR');
                    return false;
              }
              $('.content').html(content);
              var email_index = email_result.indexOf(" | Vendor mobile -");
              var email_substring = email_result.substr(0, email_index);
              var vendor_email = email_substring;
               $.ajax({
                    url: "<?php echo base_url('website/redeemCoupon'); ?>",
                    method: "POST",
                    data: {          
                        coupon_id:coupon_id,
                        vendor_email:vendor_email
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
    function redeemExpired(){
        Swal.fire({
            position: 'center',
            icon: 'error',
            title: 'Redeem limit is over',
            showConfirmButton: false,
            timer: 2500
            })
    }
    function subscribeAlert(){
        Swal.fire({
            position: 'center',
            icon: 'error',
            title: 'Please subscribe unlock the coupons',
            showConfirmButton: false,
            timer: 2500
            })
    }
    
</script>