<style>
    .plans{
        text-align: center;
        border: 1px solid #d6d4d4;
        padding: 15px;
                    
    }
</style>


    <!-- home section start -->
    <section class="home_section restaurant-home-section p-0">
        <div class="home">
            <img src="<?= base_url('website_assets/images/slider/1.png');?>" class="img-fluid blur-up lazyload bg-img" alt="">
            <div class="container">
                <div class="row">
                    <div class="col-md-6 ">
                        <div class="smoke-effect">
                            <canvas id="canvas"></canvas>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="home-content food_content">
                            <div class="shadow-none">
                                <h4>2023 Special</h4>
                                <h1>bite me !</h1>
                                <div class="book-table section-b-space p-0 single-table">
                                    <div class="table-form">
                                        <form>
                                            <div class="row w-100">
                                                <div class="form-group col p-0">
                                                    <span class="text-danger" id="error" style="display:none;">Please enter mobile number!!</span>
                                                    <input type="number" id="mobile" class="form-control" placeholder="Mobile number" 
                                                    <?php if($this->session->userdata('user_id')){
                                                        $userData = $this->model->getRowData('user',['id'=>$this->session->userdata('user_id')]);
                                                        $userMobile = $userData['mobile'];
                                                        echo "readonly";
                                                        ?>
                                                        value="<?= $userMobile; ?>"
                                                    <?php } ?>
                                                    >
                                                    <!-- <img src="<?= base_url('website_assets/images/icon/user.png'); ?>" class="img-fluid blur-up lazyload" alt=""> -->
                                                </div>
                                            </div>
                                            <a href="#" class="btn btn-rounded color1" onclick="subscriptionModal()">Subscribe</a>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- home section end -->


    <!-- category start -->
    <section class="top-category margin-cls radius-cls">
        <div class="category-4 no-arrow">
            <?php foreach($vendors as $vendor){
                // if($this->session->userdata('user_id')){
                    $is_expired = checkSubscriptionExpirationByVendor($this->session->userdata('user_id'),$vendor['id']);
                    // if($is_expired == 'expired'){
                    //     $clickAction = 'onclick="subscribeAlert()"';
                    // }else{
                        $clickAction = 'href="'.base_url('coupons/'.$vendor['id'].'').'"';
                    // }
                // }else{
                //     $is_expired = 'expired';
                //     $clickAction = 'href="javascript:void(0)" onclick="loginAlert()"';
                // }
                ?>
            <div>
                <div class="top_box">
                    <div class="img-part">
                        <a <?= $clickAction; ?>><img src="<?= base_url('assets/uploads/'.$vendor['icon'].'');?>" class="img-fluid blur-up lazyload"
                                alt="" onerror="this.src='<?= base_url('website_assets/images/banner/hotels.jpg'); ?>'" style="height: 148px;width: 148px;"></a>
                    </div>
                    <div class="right-content">
                        <div>
                            <h5><?= $vendor['name']; ?> 
                            <?php if($is_expired == 'expired'){ ?>
                            <i class="fa fa-lock"></i>
                            <?php } else{ ?>
                                <i class="fa fa-unlock"></i>
                            <?php }?>
                            </h5>
                            <p><i class="fa fa-map-marker"></i> <?= $vendor['location'];?></p>
                            <p><i class="fa fa-phone"></i> <?= $vendor['contact_mobile'];?></p>
                            <h6></h6>
                        </div>
                    </div>
                </div>
            </div>
            <?php } ?>
        </div>
    </section>
    <!-- category end -->


    <!-- about section start -->
    <section class="about_section section-b-space">
        <div class="container">
            <div class="title-3 rounded">
                <span class="title-label">history of</span>
                <h2>our restaurant<span>restaurant</span></h2>
            </div>
            <div class="row">
                <div class="col-lg-6">
                    <div class="about_img">
                        <div class="side-effect"><span></span></div>
                        <img src="<?= base_url('website_assets/images/restaurant/about.jpg');?>" class="img-fluid blur-up lazyload" alt="">
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="about_content">
                        <div>
                            <h5>special couple <span>dinner</span> offer.....</h5>
                            <h2>my restaurant</h2>
                            <p>Lorem Ipsum is the simply dummy text of is the printing and type setting industry. Lorem
                                Ipsum has been the of industry the standard dum my text ever since the 1500s, Lorem
                                Ipsum has been the.....</p>
                            <div class="about_bottom">
                                <a href="#" class="btn btn-rounded color1">read more</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- about section end -->

    <!-- today special section start -->
    <?php if(count($today_special) >0){?>
    <section class="category-section section-b-space ratio3_2">
        <div class="container">
            <div class="title-3 rounded">
                <span class="title-label">best</span>
                <h2>Today's<span>special</span></h2>
            </div>
            <div class="row">
                <div class="col">
                    <div class="slide-3 no-arrow">
                    <?php foreach($today_special as $today){
                        $redeem_left = '';
                            if($this->session->userdata('user_logged_in')){
                                $userData = $this->model->getRowData('user',['id'=>$this->session->userdata('user_id')]);
                                $countCouponRedeemed = $this->model->countData('coupon_redemption',['user_id'=>$userData['id'],'coupon_id'=>$today['id'],'is_redeem'=>1]);
                                $redeem_left = $today['redeem_limit'] - $countCouponRedeemed.' ';
                            }
                        if($this->session->userdata('user_logged_in')){
                            $userData = $this->model->getRowData('user',['id'=>$this->session->userdata('user_id')]);
                            $available = 'no';if($today['available_days']){
                                if (str_contains($today['available_days'], date ('l'))) { 
                                    $available = 'yes';
                                }
                            }                            
                            if($available == 'yes'){
                                $is_expired = checkSubscriptionExpirationByVendor($userData['id'],$today['vendor_id'],$today['plan_id'],$today['coupon_type']);
                                $countCouponRedeemed = $this->model->countData('coupon_redemption',['user_id'=>$userData['id'],'coupon_id'=>$today['id'],'is_redeem'=>1]);
                                if($countCouponRedeemed >= $today['redeem_limit']){
                                    $redeemStatus = 'out';
                                }else{
                                    $redeemStatus = 'in';
                                }
                                if($redeemStatus == 'in'){
                                    if($is_expired !== 'expired' && $is_expired !== '' ){
                                        $today_href = 'onclick="redeemCoupon('.$today['id'].','.$today['vendor_id'].')"';
                                    }else{
                                        $today_href = 'onclick="subscribeAlert()"';
                                    }
                                    
                                }else{
                                    $today_href = 'onclick="redeemExpired()"';
                                }
                                
                            }else{
                                $today_href = 'onclick="notAvaibleAlert()"';
                            }

                            
                        }else{
                            $today_href = 'onclick="loginAlert()"';
                        }
                        ?>
                        <a href="javascript:void()" onclick="fetchCouponDetail(<?= $today['id']; ?>,'<?= $today['title']; ?>')">
                            <div class="category-box">
                                <div class="side-effect"></div>
                                <div>
                                    <img src="<?= base_url('assets/uploads/'.$today['icon'].'');?>" alt="" class="img-fluid blur-up lazyload bg-img" onerror="this.src='<?=base_url('website_assets/images/default/category_banner.jpeg')?>'">
                                    <div class="overlay"></div>
                                </div>
                                <div class="top-bar">
                                    <?php if($today['coupon_type'] == 'Paid'){ ?>
                                        <span class="offer" style="background: red;"><?= $today['coupon_type']; ?></span>
                                    <?php }else{ ?>
                                        <span class="offer"><?= $today['coupon_type']; ?></span>
                                    <?php } ?>
                                    
                                    <h5><del>₹<?= $today['actual_revenue']; ?></del> ₹<?= $today['estimated_revenue']; ?></h5>
                                </div>
                                <div class="bottom-bar">
                                    <div class="top">
                                        <h5><?= $today['title']; ?></h5>
                                        
                                        <button class="btn btn-sm btn-primary">Redeem</button>
                                    </div>
                                    <!-- <a href="javascript:void(0)" onclick="couponDetails('<?= $today['available_days'] ?>')">Click for details</a> -->
                                    <p>Code- <?= $today['coupon_code']; ?> | Redeem Limit- <?= $redeem_left.' '.$today['redeem_limit']; ?> | Loyality Point- <?= $today['loyality_point']; ?> | From- <?= $today['vendor_name']; ?> <br> Available on- <?= str_replace(['day', 'nes','rs','ur'],"",$today['available_days']); ?></p>
                                      
                                </div>
                            </div>
                        </a>
                    <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <?php } ?>
    <!-- today special section end-->
<!-- bestsellers section start -->
<?php if(count($bestsellers) >0){?>
    <section class="category-section section-b-space ratio3_2">
        <div class="container">
            <div class="title-3 rounded">
                <span class="title-label">best</span>
                <h2>Bestsellers<span>special</span></h2>
            </div>
            <div class="row">
                <div class="col">
                    <div class="slide-3 no-arrow">
                        <?php foreach($bestsellers as $bestseller){
                            $redeem_left = '';
                            if($this->session->userdata('user_logged_in')){
                                $userData = $this->model->getRowData('user',['id'=>$this->session->userdata('user_id')]);
                                $available = 'no';if($bestseller['available_days']){
                                    if (str_contains($bestseller['available_days'], date ('l'))) { 
                                        $available = 'yes';
                                    }
                                $countCouponRedeemed = $this->model->countData('coupon_redemption',['user_id'=>$userData['id'],'coupon_id'=>$bestseller['id'],'is_redeem'=>1]);
                                $redeem_left = $bestseller['redeem_limit'] - $countCouponRedeemed.' out of';
                                }                            
                                if($available == 'yes'){
                                    $is_expired = checkSubscriptionExpirationByVendor($userData['id'],$bestseller['vendor_id'],$bestseller['plan_id'],$bestseller['coupon_type']);
                                    $countCouponRedeemed = $this->model->countData('coupon_redemption',['user_id'=>$userData['id'],'coupon_id'=>$bestseller['id'],'is_redeem'=>1]);
                                    if($countCouponRedeemed >= $bestseller['redeem_limit']){
                                        $redeemStatus = 'out';
                                    }else{
                                        $redeemStatus = 'in';
                                    }
                                    if($redeemStatus == 'in'){
                                        if($is_expired !== 'expired' && $is_expired !== '' ){
                                            $bestseller_href = 'onclick="redeemCoupon('.$bestseller['id'].','.$bestseller['vendor_id'].')"';
                                        }else{
                                            $bestseller_href = 'onclick="subscribeAlert()"';
                                        }
                                        
                                    }else{
                                        $bestseller_href = 'onclick="redeemExpired()"';
                                    }
                                    
                                }else{
                                    $bestseller_href = 'onclick="notAvaibleAlert()"';
                                }

                                
                            }else{
                                $bestseller_href = 'onclick="loginAlert()"';
                            }
                            ?>
                            <a href="javascript:void()" <?= $bestseller_href; ?>>
                                <div class="category-box">
                                    <div class="side-effect"></div>
                                    <div>
                                        <img src="<?= base_url('assets/uploads/'.$bestseller['icon'].'');?>" alt="" class="img-fluid blur-up lazyload bg-img" onerror="this.src='<?=base_url('website_assets/images/default/category_banner.jpeg')?>'">
                                        <div class="overlay"></div>
                                    </div>
                                    <div class="top-bar">
                                        <?php if($bestseller['coupon_type'] == 'Paid'){ ?>
                                            <span class="offer" style="background: red;"><?= $bestseller['coupon_type']; ?></span>
                                        <?php }else{ ?>
                                            <span class="offer"><?= $bestseller['coupon_type']; ?></span>
                                        <?php } ?>
                                        
                                        <h5><del>₹<?= $bestseller['actual_revenue']; ?></del> ₹<?= $bestseller['estimated_revenue']; ?></h5>
                                    </div>
                                    <div class="bottom-bar">
                                        <div class="top">
                                            <h5><?= $bestseller['title']; ?></h5>
                                            
                                            <button class="btn btn-sm btn-primary">Redeem</button>
                                        </div>
                                        <!-- <a href="javascript:void(0)" onclick="couponDetails('<?= $bestseller['available_days'] ?>')">Click for details</a> -->
                                        <p>Code- <?= $bestseller['coupon_code']; ?> | Redeem Limit- <?= $redeem_left.' '.$bestseller['redeem_limit']; ?> | Loyality Point- <?= $bestseller['loyality_point']; ?> | From- <?= $bestseller['vendor_name']; ?> <br> Available on- <?= str_replace(['day', 'nes','rs','ur'],"",$bestseller['available_days']); ?></p>
                                        
                                    </div>
                                </div>
                            </a>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <?php } ?>
    <!-- bestsellers section end-->

    <!-- filter section start -->
    <section class="filter-section section-b-space">
        <div class="container">
            <div class="row">
                <div class="col">
                    <div class="top-section">
                        <div class="title">
                            <h2>breakfast</h2>
                            <h6>Special customized your breakfast</h6>
                        </div>
                        <div class="coupon">
                            <h6>coupon code: FGR4568</h6>
                        </div>
                        <div class="filters filter-button-group">
                            <div class="filter-btn">
                                <h6> filter <i class="fas fa-sort-down"></i></h6>
                            </div>
                            <ul class="filter-content">
                                <li class="active" data-filter="*">All</li>
                                <li data-filter=".maxican">maxican</li>
                                <li data-filter=".indian">indian</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row content grid">
                <div class="col-lg-2 col-md-4 col-6  maxican grid-item">
                    <div class="img-part">
                        <img src="<?= base_url('website_assets/images/restaurant/filter/1.jpg');?>" alt="">
                        <a href="#" class="up-btn">
                            <i class="fas fa-arrow-up"></i>
                        </a>
                    </div>
                    <div class="filter-detail">
                        <h6>fresh chips</h6>
                        <div class="rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="far fa-star"></i>
                        </div>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 col-6  indian  grid-item">
                    <div class="img-part">
                        <img src="<?= base_url('website_assets/images/restaurant/filter/2.jpg');?>" alt="">
                        <a href="#" class="up-btn">
                            <i class="fas fa-arrow-up"></i>
                        </a>
                    </div>
                    <div class="filter-detail">
                        <h6>franky</h6>
                        <div class="rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="far fa-star"></i>
                        </div>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 col-6  maxican grid-item">
                    <div class="img-part">
                        <img alt="" src="<?= base_url('website_assets/images/restaurant/filter/3.jpg');?>">
                        <a href="#" class="up-btn">
                            <i class="fas fa-arrow-up"></i>
                        </a>
                    </div>
                    <div class="filter-detail">
                        <h6>crispy pizza</h6>
                        <div class="rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="far fa-star"></i>
                        </div>
                    </div>
                </div>
                <div class=" col-lg-2 col-md-4 col-6  maxican grid-item">
                    <div class="img-part">
                        <img src="<?= base_url('website_assets/images/restaurant/filter/4.jpg');?>" alt="">
                        <a href="#" class="up-btn">
                            <i class="fas fa-arrow-up"></i>
                        </a>
                    </div>
                    <div class="filter-detail">
                        <h6>pasta</h6>
                        <div class="rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="far fa-star"></i>
                        </div>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 col-6  indian grid-item">
                    <div class="img-part">
                        <img src="<?= base_url('website_assets/images/restaurant/filter/5.jpg');?>" alt="">
                        <a href="#" class="up-btn">
                            <i class="fas fa-arrow-up"></i>
                        </a>
                    </div>
                    <div class="filter-detail">
                        <h6>panner</h6>
                        <div class="rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="far fa-star"></i>
                        </div>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 col-6  indian grid-item">
                    <div class="img-part">
                        <img src="<?= base_url('website_assets/images/restaurant/filter/6.jpg');?>" alt="">
                        <a href="#" class="up-btn">
                            <i class="fas fa-arrow-up"></i>
                        </a>
                    </div>
                    <div class="filter-detail">
                        <h6>dhosa</h6>
                        <div class="rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="far fa-star"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- filter section end -->


    <!-- service section start -->
    <section class="section-b-space animated-section">
        <div class="animation-section">
            <div class="cross po-1"></div>
            <div class="cross po-2"></div>
            <div class="cross po-3"></div>
            <div class="round po-4"></div>
            <div class="round po-5"></div>
            <div class="round r-2 po-6"></div>
            <div class="round r-2 po-7"></div>
            <div class="round r-y po-8"></div>
            <div class="round r-y po-9"></div>
            <div class="square po-10"></div>
            <div class="square po-11"></div>
            <div class="square s-2 po-12"></div>
        </div>
        <!-- <div class="container">
            <div class="title-3 rounded">
                <span class="title-label">text</span>
                <h2>awesome service<span>Service</span></h2>
            </div>
            <div class="row service_section">
                <div class="col-lg-4 col-6">
                    <div class="service-wrap wow zoomIn">
                        <div>
                            <div class="service-icon">
                                <img src="<?= base_url('website_assets/images/hotel/icon/food.png');?>" class="img-fluid blur-up lazyload"
                                    alt="">
                            </div>
                            <h5>awesome food</h5>
                            <p>Lorem Ipsum is the simply dummy text of is the printing and type setting of...</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-6">
                    <div class="service-wrap wow zoomIn">
                        <div>
                            <div class="service-icon">
                                <img src="<?= base_url('website_assets/images/hotel/icon/make-up.png');?>" class="img-fluid blur-up lazyload"
                                    alt="">
                            </div>
                            <h5>beauty & health</h5>
                            <p>Lorem Ipsum is the simply dummy text of is the printing and type setting of...</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-6">
                    <div class="service-wrap wow zoomIn">
                        <div>
                            <div class="service-icon">
                                <img src="<?= base_url('website_assets/images/hotel/icon/fireplace.png');?>" class="img-fluid blur-up lazyload"
                                    alt="">
                            </div>
                            <h5>conference room</h5>
                            <p>Lorem Ipsum is the simply dummy text of is the printing and type setting of...</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-6">
                    <div class="service-wrap wow zoomIn">
                        <div>
                            <div class="service-icon">
                                <img src="<?= base_url('website_assets/images/hotel/icon/flipper.png');?>" class="img-fluid blur-up lazyload"
                                    alt="">
                            </div>
                            <h5>swimming pool</h5>
                            <p>Lorem Ipsum is the simply dummy text of is the printing and type setting of...</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-6">
                    <div class="service-wrap wow zoomIn">
                        <div>
                            <div class="service-icon">
                                <img src="<?= base_url('website_assets/images/hotel/icon/playground.png');?>" class="img-fluid blur-up lazyload"
                                    alt="">
                            </div>
                            <h5>play ground</h5>
                            <p>Lorem Ipsum is the simply dummy text of is the printing and type setting of...</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-6">
                    <div class="service-wrap wow zoomIn">
                        <div>
                            <div class="service-icon">
                                <img src="<?= base_url('website_assets/images/hotel/icon/tree.png');?>" class="img-fluid blur-up lazyload"
                                    alt="">
                            </div>
                            <h5>beautiful garden</h5>
                            <p>Lorem Ipsum is the simply dummy text of is the printing and type setting of...</p>
                        </div>
                    </div>
                </div>
            </div>
        </div> -->
    </section>
    <!-- service section end -->


    <!-- banner section start -->
    <!-- <section class="food-banner">
        <div class="container">
            <div class="row">
                <div class="offset-lg-5 col-lg-7 offset-md-2 col-md-8">
                    <div class="food-content">
                        <h3>2019 Special</h3>
                        <h2>happy hours <span>40% off</span></h2>
                        <div class="strip-cls">
                            <img src="<?= base_url('website_assets/images/restaurant/strip.png');?>" alt="" class="img-fluid blur-up lazyload">
                            <div class="timer">
                                <ul>
                                    <li><span id="days"></span>days</li>
                                    <li><span id="hours"></span>Hour</li>
                                    <li><span id="minutes"></span>min</li>
                                    <li><span id="seconds"></span>sec</li>
                                </ul>
                            </div>
                        </div>
                        <div class="buttons">
                            <a href="#" class="btn btn-rounded btn-sm color1">order now</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section> -->
    <!-- banne section end -->


    <!-- banner section start -->
    <!-- <section class="discount-banner">
        <div class="container">
            <div class="row">
                <div class="offset-lg-4 col-lg-5">
                    <div class="banner-content">
                        <h4>Enjoy with Family and Friends</h4>
                        <h2>25% discount</h2>
                        <div class="coupon">
                            <h5>for family parties! coupon 015</h5>
                        </div>
                        <p>make a reservation</p>
                        <div class="rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="far fa-star"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section> -->
    <!-- banner section end -->


    <!-- menu section start -->
    <!-- <section class="menu-section section-b-space">
        <div class="container">
            <div class="title-3 rounded">
                <span class="title-label">menu</span>
                <h2>what hot today<span>what hot</span></h2>
            </div>
            <div class="row">
                <div class="col">
                    <div class="slide-3 no-arrow">
                        <div>
                            <div class="menu-box">
                                <div class="top-bar">
                                    <div class="overlay"></div>
                                    <img src="<?= base_url('website_assets/images/restaurant/dishes/4.jpg');?>"
                                        class="img-fluid blur-up lazyload" alt="">
                                    <h2>breakfast</h2>
                                    <div class="decorate">breakfast</div>
                                </div>
                                <div class="bottom-bar">
                                    <div class="menu-bar">
                                        <a href="#"><img src="<?= base_url('website_assets/images/restaurant/menu/2.jpg');?>"
                                                class="img-fluid blur-up lazyload" alt=""></a>
                                        <div class="content">
                                            <a href="#">
                                                <h5>Maxican beans chilis</h5>
                                            </a>
                                            <div class="rating">
                                                <span>4.8</span>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="far fa-star"></i>
                                            </div>
                                            <h6><del>$250</del> $200 <label>famous</label></h6>
                                        </div>
                                    </div>
                                    <div class="menu-bar">
                                        <a href="#"><img src="<?= base_url('website_assets/images/restaurant/menu/3.jpg');?>"
                                                class="img-fluid blur-up lazyload" alt=""></a>
                                        <div class="content">
                                            <a href="#">
                                                <h5>Maxican beans chilis</h5>
                                            </a>
                                            <div class="rating">
                                                <span>4.8</span>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="far fa-star"></i>
                                            </div>
                                            <h6><del>$250</del> $200 </h6>
                                        </div>
                                    </div>
                                    <div class="menu-bar">
                                        <a href="#"> <img src="<?= base_url('website_assets/images/restaurant/menu/4.jpg');?>"
                                                class="img-fluid blur-up lazyload" alt=""></a>
                                        <div class="content">
                                            <a href="#">
                                                <h5>Maxican beans chilis</h5>
                                            </a>
                                            <div class="rating">
                                                <span>4.8</span>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="far fa-star"></i>
                                            </div>
                                            <h6><del>$250</del> $200 <label class="red">-16%</label></h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div>
                            <div class="menu-box">
                                <div class="top-bar">
                                    <div class="overlay"></div>
                                    <a href="#"><img src="<?= base_url('website_assets/images/restaurant/dishes/5.jpg');?>"
                                            class="img-fluid blur-up lazyload" alt=""></a>
                                    <h2>lunch</h2>
                                    <div class="decorate">lunch</div>
                                </div>
                                <div class="bottom-bar">
                                    <div class="menu-bar">
                                        <a href="#"><img src="<?= base_url('website_assets/images/restaurant/menu/1.jpg');?>"
                                                class="img-fluid blur-up lazyload" alt=""></a>
                                        <div class="content">
                                            <a href="#">
                                                <h5>indian beans chilis</h5>
                                            </a>
                                            <div class="rating">
                                                <span>4.8</span>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="far fa-star"></i>
                                            </div>
                                            <h6><del>$250</del> $200 <label class="red">-25%</label></h6>
                                        </div>
                                    </div>
                                    <div class="menu-bar">
                                        <a href="#"><img src="<?= base_url('website_assets/images/restaurant/menu/5.jpg');?>"
                                                class="img-fluid blur-up lazyload" alt=""></a>
                                        <div class="content">
                                            <a href="#">
                                                <h5>Indian beans chilis</h5>
                                            </a>
                                            <div class="rating">
                                                <span>4.8</span>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="far fa-star"></i>
                                            </div>
                                            <h6><del>$250</del> $200 </h6>
                                        </div>
                                    </div>
                                    <div class="menu-bar">
                                        <a href="#"><img src="<?= base_url('website_assets/images/restaurant/menu/6.jpg');?>"
                                                class="img-fluid blur-up lazyload" alt=""></a>
                                        <div class="content">
                                            <a href="#">
                                                <h5>Indian beans chilis</h5>
                                            </a>
                                            <div class="rating">
                                                <span>4.8</span>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="far fa-star"></i>
                                            </div>
                                            <h6><del>$250</del> $200</h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div>
                            <div class="menu-box">
                                <div class="top-bar">
                                    <div class="overlay"></div>
                                    <a href="#"><img src="<?= base_url('website_assets/images/restaurant/dishes/6.jpg');?>"
                                            class="img-fluid blur-up lazyload" alt=""></a>
                                    <h2>dinner</h2>
                                    <div class="decorate">dinner</div>
                                </div>
                                <div class="bottom-bar">
                                    <div class="menu-bar">
                                        <a href="#"><img src="<?= base_url('website_assets/images/restaurant/menu/7.jpg');?>"
                                                class="img-fluid blur-up lazyload" alt=""></a>
                                        <div class="content">
                                            <a href="#">
                                                <h5>Italy beans chilis</h5>
                                            </a>
                                            <div class="rating">
                                                <span>4.8</span>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="far fa-star"></i>
                                            </div>
                                            <h6><del>$250</del> $200</h6>
                                        </div>
                                    </div>
                                    <div class="menu-bar">
                                        <a href="#"><img src="<?= base_url('website_assets/images/restaurant/menu/8.jpg');?>"
                                                class="img-fluid blur-up lazyload" alt=""></a>
                                        <div class="content">
                                            <a href="#">
                                                <h5>Italy beans chilis</h5>
                                            </a>
                                            <div class="rating">
                                                <span>4.8</span>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="far fa-star"></i>
                                            </div>
                                            <h6><del>$250</del> $200 <label class="red">-25%</label></h6>
                                        </div>
                                    </div>
                                    <div class="menu-bar">
                                        <a href="#"><img src="<?= base_url('website_assets/images/restaurant/menu/9.jpg');?>"
                                                class="img-fluid blur-up lazyload" alt=""></a>
                                        <div class="content">
                                            <a href="#">
                                                <h5>Italy beans chilis</h5>
                                            </a>
                                            <div class="rating">
                                                <span>4.8</span>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="far fa-star"></i>
                                            </div>
                                            <h6><del>$250</del> $200 <label>famous</label></h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div>
                            <div class="menu-box">
                                <div class="top-bar">
                                    <div class="overlay"></div>
                                    <a href="#"><img src="<?= base_url('website_assets/images/restaurant/dishes/5.jpg');?>"
                                            class="img-fluid blur-up lazyload" alt=""></a>
                                    <h2>lunch</h2>
                                    <div class="decorate">lunch</div>
                                </div>
                                <div class="bottom-bar">
                                    <div class="menu-bar">
                                        <a href="#"><img src="<?= base_url('website_assets/images/restaurant/menu/1.jpg');?>"
                                                class="img-fluid blur-up lazyload" alt=""></a>
                                        <div class="content">
                                            <a href="#">
                                                <h5>Maxican beans chilis</h5>
                                            </a>
                                            <div class="rating">
                                                <span>4.8</span>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="far fa-star"></i>
                                            </div>
                                            <h6><del>$250</del> $200 <label class="red">-25%</label></h6>
                                        </div>
                                    </div>
                                    <div class="menu-bar">
                                        <a href="#"><img src="<?= base_url('website_assets/images/restaurant/menu/5.jpg');?>"
                                                class="img-fluid blur-up lazyload" alt=""></a>
                                        <div class="content">
                                            <a href="#">
                                                <h5>Maxican beans chilis</h5>
                                            </a>
                                            <div class="rating">
                                                <span>4.8</span>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="far fa-star"></i>
                                            </div>
                                            <h6><del>$250</del> $200 </h6>
                                        </div>
                                    </div>
                                    <div class="menu-bar">
                                        <a href="#"><img src="<?= base_url('website_assets/images/restaurant/menu/6.jpg');?>"
                                                class="img-fluid blur-up lazyload" alt=""></a>
                                        <div class="content">
                                            <a href="#">
                                                <h5>Maxican beans chilis</h5>
                                            </a>
                                            <div class="rating">
                                                <span>4.8</span>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="far fa-star"></i>
                                            </div>
                                            <h6><del>$250</del> $200</h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section> -->
    <!-- menu section end -->


    <!-- book table section start -->
    <!-- <section class="book-table section-b-space">
        <div class="container">
            <div class="row">
                <div class="col">
                    <div class="title-3 rounded white-title">
                        <span class="title-label">table</span>
                        <h2>book table<span>booked</span></h2>
                    </div>
                    <div class="table-form">
                        <form>
                            <div class="row w-100">
                                <div class="form-group col p-0">
                                    <input type="text" class="form-control" placeholder="Table no.">
                                    <img src="<?= base_url('website_assets/images/icon/table-no.png');?>" class="img-fluid blur-up lazyload"
                                        alt="">
                                </div>
                                <div class="col p-0">
                                    <input placeholder="Date" id="datepicker" />
                                </div>
                                <div class="form-group col p-0">
                                    <input type="text" class="form-control" id="exampleFormControlInput1"
                                        placeholder="Person">
                                    <img src="<?= base_url('website_assets/images/icon/user.png');?>" class="img-fluid blur-up lazyload" alt="">
                                </div>
                            </div>
                            <a href="#" class="btn btn-rounded color1">book table</a>
                        </form>
                    </div>
                    <h3 class="detail">Don't wait for tasty food !!</h3>
                </div>
            </div>
        </div>
    </section> -->
    <!-- book table section end -->


    <!-- testimonial section start -->
    <!-- <section class="testimonial-section  animated-section">
        <div class="animation-section">
            <div class="cross po-2"></div>
            <div class="round po-5"></div>
            <div class="round r-2 po-6"></div>
            <div class="round r-2 po-7"></div>
            <div class="round r-y po-8"></div>
            <div class="square po-10"></div>
            <div class="square s-2 po-12"></div>
        </div>
        <div class="container ">
            <div class="title-3 rounded">
                <span class="title-label">our</span>
                <h2>our happy customer<span>customer</span></h2>
            </div>
            <div class="slide-1">
                <div>
                    <div class="row">
                        <div class="col-xl-8 offset-xl-2">
                            <div class="testimonial">
                                <div class="left-part">
                                    <img src="<?= base_url('website_assets/images/avtar/1.jpg');?>" class="img-fluid blur-up lazyload" alt="">
                                    <div class="design">
                                        <i class="fas fa-comments"></i>
                                        <i class="fas fa-comments light"></i>
                                    </div>
                                </div>
                                <div class="right-part">
                                    <p>
                                        "When you innovate, you make mistakes.It is best to admit them quickly, & get on
                                        with improving your other innovations."
                                    </p>
                                    <div class="detail">
                                        <div class="rating">
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="far fa-star"></i>
                                        </div>
                                        <h6>lara denal</h6>
                                    </div>
                                </div>
                                <div class="quote-icon">
                                    <i class="fas fa-quote-right"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div>
                    <div class="row">
                        <div class="col-xl-8 offset-xl-2">
                            <div class="testimonial">
                                <div class="left-part">
                                    <img src="<?= base_url('website_assets/images/avtar/2.jpg');?>" class="img-fluid blur-up lazyload" alt="">
                                    <div class="design">
                                        <i class="fas fa-comments"></i>
                                        <i class="fas fa-comments light"></i>
                                    </div>
                                </div>
                                <div class="right-part">
                                    <p>
                                        "When you innovate, you make mistakes.It is best to admit them quickly, & get on
                                        with improving your other innovations."
                                    </p>
                                    <div class="detail">
                                        <div class="rating">
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="far fa-star"></i>
                                        </div>
                                        <h6>denal lara</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div>
                    <div class="row">
                        <div class="col-xl-8 offset-xl-2">
                            <div class="testimonial">
                                <div class="left-part">
                                    <img src="<?= base_url('website_assets/images/avtar/3.jpg');?>" class="img-fluid blur-up lazyload" alt="">
                                    <div class="design">
                                        <i class="fas fa-comments"></i>
                                        <i class="fas fa-comments light"></i>
                                    </div>
                                </div>
                                <div class="right-part">
                                    <p>
                                        "When you innovate, you make mistakes.It is best to admit them quickly, & get on
                                        with improving your other innovations."
                                    </p>
                                    <div class="detail">
                                        <div class="rating">
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="far fa-star"></i>
                                        </div>
                                        <h6>denal lara</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section> -->
    <!-- testimonial section end -->


    <!-- instagram section start -->
    <!-- <section class="pt-0">
        <div class="container-fluid ratio_square instgram-slider">
            <div class="row">
                <div class="col p-0">
                    <div class="slide-6 no-arrow ">
                        <div>
                            <a href="#">
                                <div class="instagram-box">
                                    <img src="<?= base_url('website_assets/images/instagram/1.jpg');?>" alt=""
                                        class="img-fluid blur-up lazyload bg-img">
                                    <div class="overlay">
                                        <i class="fab fa-instagram"></i>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div>
                            <a href="#">
                                <div class="instagram-box">
                                    <img src="<?= base_url('website_assets/images/instagram/2.jpg');?>" alt=""
                                        class="img-fluid blur-up lazyload bg-img">
                                    <div class="overlay">
                                        <i class="fab fa-instagram"></i>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div>
                            <a href="#">
                                <div class="instagram-box">
                                    <img src="<?= base_url('website_assets/images/instagram/3.jpg');?>" alt=""
                                        class="img-fluid blur-up lazyload bg-img">
                                    <div class="overlay">
                                        <i class="fab fa-instagram"></i>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div>
                            <a href="#">
                                <div class="instagram-box">
                                    <img src="<?= base_url('website_assets/images/instagram/4.jpg');?>" alt=""
                                        class="img-fluid blur-up lazyload bg-img">
                                    <div class="overlay">
                                        <i class="fab fa-instagram"></i>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div>
                            <a href="#">
                                <div class="instagram-box">
                                    <img src="<?= base_url('website_assets/images/instagram/5.jpg');?>" alt=""
                                        class="img-fluid blur-up lazyload bg-img">
                                    <div class="overlay">
                                        <i class="fab fa-instagram"></i>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div>
                            <a href="#">
                                <div class="instagram-box">
                                    <img src="<?= base_url('website_assets/images/instagram/6.jpg');?>" alt=""
                                        class="img-fluid blur-up lazyload bg-img">
                                    <div class="overlay">
                                        <i class="fab fa-instagram"></i>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div>
                            <a href="#">
                                <div class="instagram-box">
                                    <img src="<?= base_url('website_assets/images/instagram/3.jpg');?>" alt=""
                                        class="img-fluid blur-up lazyload bg-img">
                                    <div class="overlay">
                                        <i class="fab fa-instagram"></i>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section> -->
    <!-- instagram section end -->

<!-- advertisement modal start -->
    <div class="modal fade edit-profile-modal" id="advertisementsModal" tabindex="-1" role="dialog"
        aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Advertisements</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <?php foreach($advertisements as $adv){
                            if(checkAdvertisementExpiration($adv['start_date'],$adv['expiry_date']) == 'active'){
                            ?>
                        <div class="col-md-12">
                            <img src="<?= base_url('assets/uploads/'.$adv['banner'].'') ?>" style="width: 100%;height: 80%;">
                        </div>
                        <?php }} ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
<!-- advertisement modal end -->

<!-- subscription modal start -->
    <div class="modal fade edit-profile-modal" id="subscriptionModal" tabindex="-1" role="dialog"
        aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Subscriptions</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="add-subscription-form">
                        <div class="row">
                            <div class="form-group col-md-6">
                                <input type="text" class="form-control" id="fullname" name="fullname" placeholder="Your Name" required="">
                            </div>
                            <div class="form-group col-md-6">
                                <select class="form-control" name="vendor_id" id="vendor_id" onchange="viewPlansByVendor()" required>
                                    <option value="">Select Hotel</option>
                                    <?php foreach($vendors as $vendor){ ?>
                                        <option value="<?= $vendor['id']; ?>"
                                        ><?= $vendor['name']; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                            <div id="plans-div" class="row">

                            </div>
                            <?php foreach($plans as $plan){ ?>
                            <!-- <div class="col-md-6 plans">
                                <input type="radio" name="plan_id" id="plan_id" value="<?= $plan['id']; ?>" onchange="inputPrice('<?= $plan['amount']; ?>')" required>
                                <input type="hidden" id="price">
                                <input type="hidden" id="loyality_price">
                                <h5><?= $plan['name'].' ('.$plan['duration'].')'; ?></h5>
                                <p>₹<?= $plan['amount']; ?></p>
                            </div> -->
                            <?php } ?>
                            <div class="mt-3 col-md-12 loyality-point-div" style="display:none">
                                <p class="loyality-point-val text-dark"></p>
                            </div>
                            <div class="col-md-12 ask-loyality-div" style="display:none">
                                <label for="bm-title">Do you want to use loyality points?</label><br>
                                <input type="radio" name="use_loyality_point" value="Yes"> Yes    
                                <input type="radio" name="use_loyality_point" value="No"> No                 
                            </div>
                            <div class="col-md-12 input-loyality-point" style="display:none">
                                <input type="number" name="loyality_point" id="loyality_point" class="form-control mt-3" placeholder="Enter loyality points" oninput="handlePrice()">
                            </div>
                        </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-rounded color1">Pay</button>
                </div>
                
                </form>
            </div>
        </div>
    </div>
    <input type="hidden" id="available_loyality_points" value="0">
<!-- subscription modal end -->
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
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
// $(document).ready(function(){
//     if('<?= get_setting()['advertisement']; ?>' == '1'){
//         $('#advertisementsModal').modal('toggle'); 
//     }
   
// });
function inputPrice(price){
    if($('#available_loyality_points').val() == '0'){
        $('.ask-loyality-div').hide(); 
    }else{
        $('.ask-loyality-div').show(); 
    }
    
    $('#price').val(price);
}
$("#add-subscription-form").submit(function(e){
  e.preventDefault();
  disablePayButton();
  if($('#is_plan_available').val() == 'no'){
    Swal.fire({
        position: 'center',
        icon: 'error',
        title: 'No plans are available for this hotel!!',
        showConfirmButton: false,
        timer: 2500
    })
    enablePayButton();
    return false;
  }
  $.ajax({
      url: "<?php echo base_url('website/checkSubscriptionExpired'); ?>",
      method: "POST",
      data: {
        vendor_id:$('#vendor_id').val(),
        plan_id:$('#plan_id').val(),
      },
      dataType: 'json',
      success:function(res){
        enablePayButton();
        if(res.return)
        {
            payNow();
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
        }
      }
  });

  
});
function subscriptionModal(){
    if($('#mobile').val() == ''){
        $('#error').show();
        return false;
    }
    $('#subscriptionModal').modal('toggle'); 
    $.ajax({
      url: "<?php echo base_url('website/checkUser'); ?>",
      method: "POST",
      data: {
         mobile:$('#mobile').val(),
            
      },
      dataType:'json',
      success:function(res){
        if(res.return)
        {
            // if(res.loyality_point == '0'){
            //     $('.ask-loyality-div').hide(); 
            // }
            $('#fullname').val(res.username);
            $('#available_loyality_points').val(res.loyality_point);
            $('.loyality-point-div').show(); 
            $('.loyality-point-val').html('Available Loyality Points - '+res.loyality_point); 
            
        }
        else
        {
            $('.loyality-point-div').hide(); 
            $('.loyality-point-val').html(''); 
        }
        
      }
    });
}
function payNow(){
    var id = $('input[name="plan_id"]:checked').val();
    if($("input[name='use_loyality_point']:checked").val() == 'Yes'){
        var price = $('#loyality_price').val();
    }else{
        var price = $('#price').val();
    }
   
    var options = {
        "key": "rzp_test_9nUr0k2kwjLrhZ", // Enter the Key ID generated from the Dashboard
        "amount": price*100, // Amount is in currency subunits. Default currency is INR. Hence, 50000 refers to 50000 paise
        "currency": "INR",
        "name": "Dazzling Deals",
        "description": "Subscription payments",
        "image": "<?= base_url('website_assets/images/logo/logo.png');?>",
        "handler": function (){
            addSubscription(id,price)
       },
        "modal": {
            "ondismiss": function(){
                window.location = "<?= base_url(); ?>";
            }
        },
        "prefill": {
            "name": $('#fullname').val(),
            // "email": $('#emailid').val(),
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
function addSubscription(plan_id,price){
    $.ajax({
      url: "<?php echo base_url('website/addSubscription'); ?>",
      method: "POST",
      data: {
        plan_id:plan_id,
        mobile:$('#mobile').val(),
        fullname:$('#fullname').val(),
        vendor_id:$('#vendor_id').val(),
        price:price,
        use_loyality_point:$('input[name="use_loyality_point"]:checked').val(),
        loyality_point:$('#loyality_point').val(),
      },
      dataType: 'json',
      success:function(res){
        if(res.return)
        {
            if(res.logged == 'yes'){
                Swal.fire({
                position: 'center',
                icon: 'success',
                title: res.msg,
                showConfirmButton: false,
                timer: 2500
                })
                setTimeout(function() {
                    location.reload();
                }, 3000);
            }else if(res.logged == 'no'){
                Swal.fire({
                    text : res.msg,
                    icon: 'info',
                    confirmButtonColor: 'rgba(0, 0, 0, 0.7)',
                    confirmButtonText: 'Login',
                    showCloseButton: true,
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = '<?= base_url('user-login/'); ?>';
                    }else{
                        location.reload();
                    }
                    
                })
            }
            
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
                location.reload();
            }, 3000);
        }
      }
  });
}
$('input[type=radio][name=use_loyality_point]').change(function() {
    if (this.value == 'Yes') {
        $('.input-loyality-point').show();
        $("#loyality_point").attr({
            "max" : $('#available_loyality_points').val(),        
        });
    }
    else {
        $('.input-loyality-point').hide();
    }
});
function handlePrice(){
    var used_loyality_point = $('#loyality_point').val();
    var original_price = $('#price').val();
    var loyality_price = original_price - used_loyality_point;
    $('#loyality_price').val(loyality_price);
}
    function couponDetails(available_days){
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
    function redeemCoupon(coupon_id,vendor_id){
        Swal.fire({
                text : 'Are you sure?',
                icon: 'question',
                confirmButtonColor: 'rgba(0, 0, 0, 0.7)',
                confirmButtonText: 'Yes',
                showCancelButton: true,
                cancelButtonText: 'No',
            }).then((result) => {
                if (result.isConfirmed) {
                    submitCoupon(coupon_id,vendor_id);
                }else{
                    return false;
                }
                
            })

    }
    function submitCoupon(coupon_id,vendor_id)
    {
        $('#scannerModal').modal('toggle'); 
        let scanner = new Instascan.Scanner({ video: document.getElementById('preview') });
            scanner.addListener('scan', function (content) {
                handleScannedData(content,coupon_id,vendor_id)           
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
    function handleScannedData(content,coupon_id,vendor_id){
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
              var vendor_id_index = vendor_id_result.indexOf(" | Vendor mobile -");
              var vendor_id_substring = vendor_id_result.substr(0, vendor_id_index);
              var vendor_unique_id = vendor_id_substring;
               $.ajax({
                    url: "<?php echo base_url('website/redeemCoupon'); ?>",
                    method: "POST",
                    data: {          
                        coupon_id:coupon_id,
                        vendor_unique_id:vendor_unique_id,
                        vendor_id:vendor_id,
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
            function viewPlansByVendor(){
                var vendor_id = $('#vendor_id').val();
                $.ajax({
                    url: "<?= base_url('website/viewPlansByVendor'); ?>",
                    method: "POST",
                    data: {
                        vendor_id:vendor_id
                    },
                    dataType: 'json',
                    success:function(res){
                       if(res.return){
                        $('#plans-div').html(res.plans);
                       }
                    }
                });
            }
    function fetchCouponDetail(coupon_id,title){
        $.ajax({
            url: "<?php echo base_url('website/fetchCouponDetail'); ?>",
            method: "POST",
            data:  {
                'coupon_id':coupon_id
            },
            success:function(data){
                displayCouponDetail(data,title);
            }
        });
	}
    function displayCouponDetail(data,title){
		Swal.fire({
		title: title,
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