<?php 

    $userDetail = $this->model->getRowData('user',['id'=>$this->session->userdata('user_id')]);
    // $is_expired = checkSubscriptionExpiration($userDetail['subscription_expired_on'],$userDetail['order_id']);
    // if($is_expired == 'expired' || $is_expired == ''){
    //     $subscribed = "no";
    //     $expire_date = '';
    // }else{
    //     $subscribed = "yes";
    //     $expire_date = $userDetail['subscription_expired_on'];
    // }
    $total_savings = 0; foreach($transactions as $tran){
        $total_savings+= $tran['user_savings'];
    }
?>

<!-- breadcrumb start -->
    <section class="breadcrumb-section pt-0">
        <img src="<?= base_url('website_assets/images/banner/dashboard.png');?>" class="bg-img img-fluid blur-up lazyload" alt="">
        <div class="breadcrumb-content">
            <div>
                <h2>Profile</h2>
                <nav aria-label="breadcrumb" class="theme-breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= base_url(); ?>">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">profile</li>
                    </ol>
                </nav>
            </div>
        </div>
    </section>
    <!-- breadcrumb end -->


    <!-- section start-->
    <section class="small-section dashboard-section bg-inner" data-sticky_parent>
        <div class="container">
            <div class="row">
                <div class="col-lg-3">
                    <div class="pro_sticky_info" data-sticky_column>
                        <div class="dashboard-sidebar">
                            <div class="profile-top">
                                <div class="profile-image">
                                    <img src="<?= base_url('website_assets/images/website/avatar.png') ?>" class="img-fluid blur-up lazyload" alt="">
                                </div>
                                <div class="profile-detail">
                                    <h5><?= $user['fullname']; ?></h5>
                                    <h6><?= $user['mobile']; ?></h6>
                                    <h6><?= $user['emailid']; ?></h6>
                                </div>
                            </div>
                            <div class="faq-tab">
                                <ul class="nav nav-tabs my-profile-tab" id="top-tab" role="tablist">
                                    <li class="nav-item"><a data-bs-toggle="tab" class="nav-link active"
                                            href="#dashboard">dashboard</a></li>
                                    <li class="nav-item"><a data-bs-toggle="tab" class="nav-link"
                                            href="#profile" id="btnProfile">profile</a></li>
                                    <li class="nav-item"><a data-bs-toggle="tab" class="nav-link"
                                            href="#subscription" id="btnSubscription">Active Subscriptions</a></li>
                                    <li class="nav-item"><a data-bs-toggle="tab" class="nav-link"
                                    href="#expired_subscription" id="btnExpiredSubscription">Expired Subscriptions</a></li>
                                    <li class="nav-item"><a data-bs-toggle="tab" class="nav-link"
                                            href="#transactions">Transactions</a></li>
                                    <li class="nav-item"><a data-bs-toggle="tab" class="nav-link" href="#support-ticket" id="btnSupportTicket">Support ticket</a></li>
                                    <li class="nav-item"><a data-bs-toggle="tab" class="nav-link" href="#notifications" id="btnNotifications" onclick="createUserNotificationSession()">Notifications 
                                    <?php if($this->session->userdata('user_notification_seen') !== true){ ?>
                                        <span class="text-red"><?= count($notifications); ?></span>
                                    <?php } ?>
                                    </a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-9">
                    <div class="product_img_scroll" data-sticky_column>
                        <div class="faq-content tab-content" id="top-tabContent">
                            <div class="tab-pane fade show active" id="dashboard">
                                <div class="dashboard-main">
                                    <div class="dashboard-intro">
                                        <h5>welcome! <span><?= $user['fullname']; ?></span></h5>
                                        <p>Thankyou! for choosing Dazzling Deals
                                        </p>
                                        <!-- <div class="complete-profile">
                                            <div class="row">
                                                <div class="col-xl-12">
                                                    <?php if($subscribed == 'yes'){ ?>
                                                        <div class="complete-box">
                                                            <i class="far fa-check-square"></i>
                                                            <h6>Subscribed</h6>
                                                        </div>
                                                    <?php }else{ ?>
                                                        <div class="complete-box not-complete">
                                                            <i class="far fa-window-close"></i>           
                                                            <h6>Subscribed</h6>
                                                        </div>
                                                    <?php } ?>
                                                </div>
                                            </div>
                                        </div> -->
                                    </div>
                                    <div class="counter-section">
                                        <div class="row">
                                            <div class="col-xl-4 col-sm-4">
                                                <div class="counter-box">
                                                    <img src="<?= base_url('website_assets/images/website/transaction.png') ?>"
                                                        class="img-fluid blur-up lazyload" alt="">
                                                    <h3><?= $total_transaction; ?></h3>
                                                    <h5>Transactions</h5>
                                                </div>
                                            </div>
                                            <div class="col-xl-4 col-sm-4">
                                                <div class="counter-box">
                                                    <img src="<?= base_url('website_assets/images/website/loyality_points.png') ?>"
                                                        class="img-fluid blur-up lazyload" alt="">
                                                    <h3><?= $userDetail['reward_point']; ?></h3>
                                                    <h5>Loyality Points</h5>
                                                </div>
                                            </div>
                                            <div class="col-xl-4 col-sm-4">
                                                <div class="counter-box">
                                                    <img src="<?= base_url('website_assets/images/website/savings.png') ?>"
                                                        class="img-fluid blur-up lazyload" alt="">
                                                    <h3><?= $total_savings; ?></h3>
                                                    <h5>Total Savings</h5>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="dashboard-info">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div id="chart">
                                                    <div class="detail-left">
                                                        <ul>
                                                            <li><span class="completed"></span> Paid</li>
                                                            <li><span class="upcoming"></span> Free</li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="activity-box">
                                                    <h6>recent transactions</h6>
                                                    <ul>
                                                        <?php foreach($latest_transactions as $transaction){
                                                            if($transaction['coupon_type'] == 'Free')
                                                            {
                                                                $class='';
                                                            }else{
                                                                $class='class="blue-line"';
                                                                }
                                                             ?>
                                                        <li <?= $class; ?>>
                                                            <i class="fas fa-arrow-right"></i>
                                                            <?= $transaction['title']; ?>
                                                            <span><?= date('d-m-Y',strtotime($transaction['created']));?></span>
                                                        </li>
                                                        <?php } ?>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="profile">
                                <div class="dashboard-box">
                                    <div class="dashboard-title">
                                        <h4>profile</h4>
                                        <span data-bs-toggle="modal" data-bs-target="#edit-profile" onclick="editProfile()">edit</span>
                                    </div>
                                    <div class="dashboard-detail">
                                        <ul>
                                            <li>
                                                <div class="details">
                                                    <div class="left">
                                                        <h6>name</h6>
                                                    </div>
                                                    <div class="right">
                                                        <h6><?= $user['fullname']; ?></h6>
                                                    </div>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="details">
                                                    <div class="left">
                                                        <h6>Email</h6>
                                                    </div>
                                                    <div class="right">
                                                        <h6><?= $user['emailid']; ?></h6>
                                                    </div>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="details">
                                                    <div class="left">
                                                        <h6>phone</h6>
                                                    </div>
                                                    <div class="right">
                                                        <h6><?= $user['mobile']; ?></h6>
                                                    </div>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="details">
                                                    <div class="left">
                                                        <h6>address</h6>
                                                    </div>
                                                    <div class="right">
                                                        <h6><?= $user['address']; ?></h6>
                                                    </div>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="details">
                                                    <div class="left">
                                                        <h6>pincode</h6>
                                                    </div>
                                                    <div class="right">
                                                        <h6><?= $user['pincode']; ?></h6>
                                                    </div>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="subscription">
                                <div class="dashboard-box">
                                    <div class="dashboard-title">
                                        <h4>Active Subscriptions</h4>
                                    </div>
                                    <?php if(!empty($active_subscriptions)){ ?>
                                    <div class="dashboard-detail">
                                        <div class="booking-box">
                                            <div class="date-box">
                                                <span class="month">Subscribed On</span>
                                            </div>
                                            <div class="date-box">
                                                <span class="month">Expiry Date</span>
                                            </div>
                                            <div class="date-box">
                                                <span class="month">Plan name</span>
                                            </div>
                                            <div class="date-box">
                                                <span class="month">Duration</span>
                                            </div>
                                            <div class="date-box">
                                                <span class="month">Amount</span>
                                            </div>
                                            <div class="date-box">
                                                <span class="month">Vendor</span>
                                            </div>
                                            <div class="date-box">
                                                <span class="month">Invoice</span>
                                            </div>
                                        </div>
                                    </div>
                                    <?php foreach($active_subscriptions as $subscriptions){ ?>
                                    <div class="dashboard-detail">
                                        <div class="booking-box">
                                            <div class="date-box">
                                                <span class="month"><?= date('d-m-Y',strtotime($subscriptions['created']));?></span>
                                            </div>
                                            <div class="date-box">
                                                <span class="month"><?= date('d-m-Y',strtotime($subscriptions['expiry_date']));?></span>
                                            </div>
                                            <div class="date-box">
                                                <span class="month"><?= $subscriptions['plan_name'];?></span>
                                            </div>
                                            <div class="date-box">
                                                <span class="month"><?= $subscriptions['duration'];?></span>
                                            </div>
                                            <div class="date-box">
                                                <span class="month">₹<?= $subscriptions['plan_amount'];?></span>
                                            </div>
                                            <div class="date-box">
                                                <span class="month"><?= $subscriptions['vendor_name'];?></span>
                                            </div>
                                            <div class="date-box">
                                                <span class="month">
                                                    <a href="<?= base_url('invoice/'.$subscriptions['id'].''); ?>" title="Invoice<?= $subscriptions['plan_status'] ?>" target="_blank"><i class="fa fa-file"></i></a>
                                                    <?php if($subscriptions['plan_status'] == '1'){ ?>
                                                        <a href="javascript:void(0)" title="Your Subscription is blocked for some reason. Please contact to our support chat" target="_blank"><i class="fa fa-ban text-danger" style="float: right;"></i></a>
                                                        
                                                <?php } ?>
                                                </span>
                                                
                                            </div>
                                            
                                            
                                        </div>
                                    </div>
                                    <?php } ?>
                                    <?php }else{ ?>
                                        <div class="dashboard-detail">
                                            <h4>No data found</h4>
                                        </div>
                                    <?php } ?>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="expired_subscription">
                                <div class="dashboard-box">
                                    <div class="dashboard-title">
                                        <h4>Expired Subscriptions</h4>
                                    </div>
                                    <?php if(!empty($expired_subscriptions)){ ?>
                                    <div class="dashboard-detail">
                                        <div class="booking-box">
                                            <div class="date-box">
                                                <span class="month">Subscribed On</span>
                                            </div>
                                            <div class="date-box">
                                                <span class="month">Expiry Date</span>
                                            </div>
                                            <div class="date-box">
                                                <span class="month">Plan name</span>
                                            </div>
                                            <div class="date-box">
                                                <span class="month">Duration</span>
                                            </div>
                                            <div class="date-box">
                                                <span class="month">Amount</span>
                                            </div>
                                            <div class="date-box">
                                                <span class="month">Vendor</span>
                                            </div>
                                            <div class="date-box">
                                                <span class="month">Invoice</span>
                                            </div>
                                            <div class="date-box">
                                                <span class="month">Action</span>
                                            </div>
                                            
                                        </div>
                                    </div>
                                    <?php foreach($expired_subscriptions as $subscriptions){ ?>
                                    <div class="dashboard-detail">
                                        <div class="booking-box">
                                            <div class="date-box">
                                                <span class="month"><?= date('d-m-Y',strtotime($subscriptions['created']));?></span>
                                            </div>
                                            <div class="date-box">
                                                <span class="month"><?= date('d-m-Y',strtotime($subscriptions['expiry_date']));?></span>
                                            </div>
                                            <div class="date-box">
                                                <span class="month"><?= $subscriptions['plan_name'];?></span>
                                            </div>
                                            <div class="date-box">
                                                <span class="month"><?= $subscriptions['duration'];?></span>
                                            </div>
                                            <div class="date-box">
                                                <span class="month">₹<?= $subscriptions['plan_amount'];?></span>
                                            </div>
                                            <div class="date-box">
                                                <span class="month"><?= $subscriptions['vendor_name'];?></span>
                                            </div>
                                            <div class="date-box">
                                                <span class="month">
                                                    <a href="<?= base_url('invoice/'.$subscriptions['id'].''); ?>" title="Invoice<?= $subscriptions['plan_status'] ?>" target="_blank"><i class="fa fa-file"></i></a>
                                                    <?php if($subscriptions['plan_status'] == '1'){ ?>
                                                        <a href="javascript:void(0)" title="Your Subscription is blocked for some reason. Please contact to our support chat" target="_blank"><i class="fa fa-ban text-danger" style="float: right;"></i></a>
                                                        
                                                <?php } ?>
                                                </span>
                                                
                                            </div>
                                            <div class="date-box">
                                                <span class="month">
                                                    <a href="javscript:void(0)" onclick="renew('<?= $subscriptions['id']; ?>')" class="btn btn-primary btn-sm">Renew</a>
                                                </span>
                                            </div>
                                            
                                        </div>
                                    </div>
                                    <?php } ?>
                                    <?php }else{ ?>
                                        <div class="dashboard-detail">
                                            <h4>No data found</h4>
                                        </div>
                                    <?php } ?>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="transactions">
                                <div class="dashboard-box">
                                    <div class="dashboard-title">
                                        <h4>Transactions</h4>
                                    </div>
                                    <?php if(!empty($transactions)){ ?>
                                    <?php foreach($transactions as $transaction){ ?>
                                    <div class="dashboard-detail">
                                        <div class="booking-box">
                                            <div class="date-box">
                                                <span class="day"><?= date('Y',strtotime($transaction['created']));?></span>
                                                <span class="date"><?= date('d',strtotime($transaction['created']));?></span>
                                                <span class="month"><?= date('M',strtotime($transaction['created']));?></span>
                                            </div>
                                            <div class="detail-middle">
                                                <div class="media">
                                                    <div class="media-body">
                                                        <h6 class="media-heading"><?= $transaction['title']; ?></h6>
                                                    </div>
                                                    <div class="media-body">
                                                        <h6 class="media-heading">Coupon Code: <?= $transaction['coupon_code']; ?></h6>
                                                        <p>time: <span><?= date('h:i a',strtotime($transaction['created']));?></span></p>
                                                    </div>
                                                    <div class="media-body">
                                                        <h6 class="media-heading">Saving: <?= $transaction['user_savings']; ?></h6>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="detail-last">
                                                <?php if($transaction['coupon_type'] == 'Free'){ ?>
                                                <span class="badge bg-info"><?= $transaction['coupon_type']; ?></span>
                                                <?php }else{ ?>
                                                    <span class="badge bg-danger"><?= $transaction['coupon_type']; ?></span>
                                                <?php } ?>
                                            </div>
                                        </div>
                                    </div>
                                    <?php } ?>
                                    <?php }else{ ?>
                                        <div class="dashboard-detail">
                                            <h4>No data found</h4>
                                        </div>
                                    <?php } ?>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="support-ticket">
                                <div class="dashboard-box">
                                    <div class="dashboard-title">
                                        <h4>Support Ticket</h4>
                                    </div>
                                    <div class="dashboard-detail">
                                        <div class="row card-payment">
                                            <?php foreach($support_tickets as $ticket){ ?>
                                            <div class="col-xl-4 col-sm-6">
                                                <div class="payment-card master">
                                                    <div class="card-details">
                                                        <div class="card-number">
                                                            <h3><?= $ticket['subject']; ?></h3>
                                                        </div>
                                                        <div class="valid-detail">
                                                            <div class="date">
                                                                <h3><?= date('d M,Y',strtotime($ticket['created']));?></h3>
                                                                <h3>Category-<?= $ticket['category'] ?></h3>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="edit-card">
                                                        <a href="<?= base_url('support-ticket-chat/'.$ticket['id'].''); ?>"><i class="far fa-eye"></i>
                                                        view</a>
                                                    </div>
                                                </div>
                                                <div class="edit-card-mobile">
                                                    <a href="javascript:void(0)"><i class="far fa-eye"></i>
                                                        view</a>
                                                </div>
                                            </div>
                                            <?php } ?>
                                            <div class="col-xl-4 col-sm-6">
                                                <div class="payment-card add-card">
                                                    <div data-bs-toggle="modal" data-bs-target="#add-card"
                                                        class="card-details">
                                                        <div>
                                                            <i class="fas fa-plus"></i>
                                                            <h5>add support ticket</h5>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="notifications">
                                <div class="dashboard-main">
                                    <h5>Notifications</h5>
                                    <?php if(!empty($notifications)){ ?>
                                    <?php foreach($notifications as $notification){ ?>
                                    <div class="dashboard-intro">
                                        <h5><?= $notification['title']; ?></h5>
                                        <p><?= $notification['description']; ?></p>
                                    </div>
                                    <?php } ?>
                                    <?php }else{ ?>
                                        <div class="dashboard-detail">
                                            <h4>No data found</h4>
                                        </div>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- section end-->
<!-- add card modal start -->
    <div class="modal fade edit-profile-modal" id="add-card" tabindex="-1" role="dialog"
        aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">add support ticket</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="add-support-ticket-form">
                    <div class="modal-body">
                            <div class="form-group">
                                <label>Subject</label>
                                <input type="text" class="form-control" id="subject" name="subject" required>
                            </div>
                            <div class="form-group">
                                <label>category</label>
                                <select id="category" name="category" class="form-control" required>
                                    <option value="">Select</option>
                                    <option value="hotel">hotel</option>
                                    <option value="website">website</option>
                                    <option value="sales">sales</option>
                                    <option value="technical">technical</option>
                                    <option value="others">others</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Define problem</label>
                                <textarea class="form-control" id="problem" name="problem" required></textarea>
                            </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-solid">add</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- add support ticket modal start -->
    <div class="modal fade edit-profile-modal" id="add-card" tabindex="-1" role="dialog"
        aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">add support ticket</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form>
                        <div class="form-group">
                            <label for="a-month">card type</label>
                            <select id="a-month" class="form-control">
                                <option selected>add new card...</option>
                                <option>credit card</option>
                                <option>debit card</option>
                                <option>debit card with ATM pin</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="a-na">name on card</label>
                            <input type="text" class="form-control" id="a-na">
                        </div>
                        <div class="form-group">
                            <label for="a-n">card number</label>
                            <input type="text" class="form-control" id="a-n">
                        </div>
                        <div class="row">
                            <div class="form-group col-md-8">
                                <label for="a-e">expiry date</label>
                                <input type="text" class="form-control" id="a-e">
                            </div>
                            <div class="form-group col-md-4">
                                <label for="a-c">cvv</label>
                                <input type="password" maxlength="3" class="form-control" id="a-c">
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-solid">add card</button>
                </div>
            </div>
        </div>
    </div>
<!-- edit profile modal start -->
    <div class="modal fade edit-profile-modal" id="edit-profile" tabindex="-1" role="dialog"
        aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Edit Profile</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                <form id="profile-form" class="form-validate">
                    <div class="row">
                        <div class="form-group col-md-6">
                            <label for="username">Fullname</label>
                            <input type="text" class="form-control" name="fullname" id="fullname" placeholder="Enter username" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="email">Email address</label>
                            <input type="email" class="form-control" name="email" id="email" placeholder="Enter your email" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-md-6">
                            <label for="telephone">Mobile</label>
                            <input class="form-control" type="number" name="mobile" id="mobile" placeholder="Enter your Telephone number" required readonly>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="pincode">Pincode</label>
                            <!-- <input class="form-control" type="number" name="pincode" id="pincode" placeholder="Enter your Pincode"> -->
                            <input class="form-control" id="pincode" name="pincode" type="text" pattern="^[1-9][0-9]{5}$" title="minimum 6 digits are allowed" maxlength="6" placeholder="Enter your Pincode">
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-md-4">
                            <label for="country">Country</label>
                            <select name="country" id="country" class="form-select" onchange="fetch_state(this.value)">
                            <option value="">Select Country</option>
                            <?php foreach($countries as $country){ ?>
                            <option value="<?= $country['id']; ?>"><?= $country['name']; ?></option>
                            <?php } ?>
                            </select>
                        </div>
                        <div class="form-group col-md-4">
                            <label for="state">State</label>
                            <select name="state" id="state" class="form-select state" onchange="fetch_city(this.value)">
                            </select>
                        </div>
                        <div class="form-group col-md-4">
                            <label for="city">City</label>
                            <select name="city" id="city" class="form-select city">
                            </select>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="city">Document1</label>
                            <input type="file" class="form-control" name="document1" id="document1">
                            <img id="document1_image" height="70" style="margin-top:20px">
                        </div>
                        <div class="form-group col-md-6">
                            <label for="city">Document2</label>
                            <input type="file" class="form-control" name="document2" id="document2">
                            <img id="document2_image" height="70" style="margin-top:20px">
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-md-12">
                            <label for="address">Address</label>
                            <textarea class="form-control" name="address" id="address"></textarea>
                        </div>
                    </div>
                
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-solid">Submit</button>
                </div>
                </form>
            </div>
        </div>
    </div>
<!-- edit profile modal start -->
    <script>
    function editProfile(){
        $.ajax({
            url: "<?= base_url('website/editProfile'); ?>",
            method: "POST",
            dataType: 'json',
            data: '',
            success:function(res){
                fetch_state(res.country,res.state);
                fetch_city(res.state,res.city);
                $("#fullname").val(res.fullname);
                $("#email").val(res.email);
                $("#mobile").val(res.mobile);
                $("#pincode").val(res.pincode);
                $("#address").val(res.address);
                $("#country option[value='"+res.country+"']").attr("selected", "selected");
                $("#document1_image").attr("src", ""+res.document1+"");
                $("#document2_image").attr("src", ""+res.document2+"");
            }
        });
    }
    function fetch_state(country_id,state_id) {
    $.ajax({
      url: "<?= base_url('website/fetch_state'); ?>",
      method: "POST",
      data: {
        country_id: country_id,
        state_id: state_id
      },
      success: function(data) {
        if(state_id == null)
        {
          $(".state").html(data);
        }
        else
        {
          $("#state").html(data);
        }
      },
    });
  }
  function fetch_city(state_id,city_id) {
    $.ajax({
      url: "<?= base_url('website/fetch_city'); ?>",
      method: "POST",
      data: {
        state_id: state_id,
        city_id: city_id
      },
      success: function(data) {
        if(city_id == null)
        {
          $(".city").html(data);
        }
        else
        {
          $("#city").html(data);
        }
      },
    });
  }
  $("#profile-form").submit(function(e){
  e.preventDefault();
  disableButton();
  $.ajax({
      url: "<?= base_url('website/updateProfile'); ?>",
      method: "POST",
      data:  new FormData(this),
      cache: false,
      contentType: false,
      processData: false,
      dataType:'json',
      success:function(res){
        enableButton();
        if(res.return)
        {
            Swal.fire({
            position: 'center',
            icon: 'success',
            title: res.msg,
            showConfirmButton: false,
            timer: 2500
            })
            setTimeout(function() {
                window.location.href = '<?= base_url('user-profile#profile'); ?>';
                location.reload();
            }, 3000);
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
});
$("#add-support-ticket-form").submit(function(e){
  e.preventDefault();
  disableButton();
  var formData = new FormData(this);
  $.ajax({
      url: "<?php echo base_url('website/addSupportTicket'); ?>",
      method: "POST",
      data:  formData,
      cache: false,
      contentType: false,
      processData: false,
      dataType:'json',
      success:function(res){
        if(res.return)
        {
            Swal.fire({
            position: 'center',
            icon: 'success',
            title: res.msg,
            showConfirmButton: false,
            timer: 2500
            })
            setTimeout(function() {
                window.location.href = '<?= base_url('user-profile#support-ticket'); ?>';
                location.reload();
            }, 3000);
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
});
if (location.href.indexOf("#") != -1) {
        $('.my-profile-tab li a').removeClass('active');
        $('#top-tabContent div').removeClass('show active');
        var hash = window.location.hash;
        if (hash == '#support-ticket') {
            $('#support-ticket').addClass('show active');
            $('#btnSupportTicket').addClass('active');
        }
        if (hash == '#profile') {
            $('#profile').addClass('show active');
            $('#btnProfile').addClass('active');
        }
        if (hash == '#notifications') {
            $('#notifications').addClass('show active');
            $('#btnNotifications').addClass('active');
        }
    }
    function renewSubscription(subscription_id){
    $.ajax({
        url: "<?php echo base_url('Website/renewSubscription'); ?>",
        method: "POST",
        data: {
          subscription_id:subscription_id,
        },
        dataType: 'json',
        success:function(res){
          if(res.return)
          {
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
}
function renew(subscription_id){
    
  if (confirm('Are you sure?') == true) {
    $.ajax({
        url: "<?php echo base_url('Website/fetchPlanPrice'); ?>",
        method: "POST",
        data: {
          subscription_id:subscription_id,
        },
        dataType: 'json',
        success:function(res){
          if(res.return)
          {
            payNow(res.amount,subscription_id,res.fullname,res.mobile)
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
            // setTimeout(function() {
            //     location.reload();
            // }, 3000);
          }
        }
    });
  }
    
};
function payNow(price,subscription_id,fullname,mobile){
    var id = subscription_id;
   
    var options = {
        "key": "rzp_test_9nUr0k2kwjLrhZ", // Enter the Key ID generated from the Dashboard
        "amount": price*100, // Amount is in currency subunits. Default currency is INR. Hence, 50000 refers to 50000 paise
        "currency": "INR",
        "name": "Dazzling Deals",
        "description": "Renew Subscription payments",
        "image": "<?= base_url('website_assets/images/logo/logo.png');?>",
        "handler": function (){
            renewSubscription(id)
       },
        "modal": {
            "ondismiss": function(){
                window.location = "<?= base_url(); ?>";
            }
        },
        "prefill": {
            "name": fullname,
            // "email": $('#emailid').val(),
            "contact": mobile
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
}
</script>