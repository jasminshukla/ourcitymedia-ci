
<!doctype html>
<html lang="en">

<head>

    <!--====== Required meta tags ======-->
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="description" content="<?= get_setting()['keyword']; ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!--====== Title ======-->
    <title><?= get_setting()['title']; ?> - <?= $title; ?></title>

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

    <!--====== Custom css ======-->
    <link rel="stylesheet" href="<?= base_url('website_assets/css/custom.css');?>">
    <link href="<?= base_url('assets/plugins/jq-toast/jquery.toast.css') ?>" rel="stylesheet" />


    <!-- latest jquery-->
    <script src="<?= base_url('assets/js/jquery-3.5.1.min.js');?>"></script>
    
</head>

<body class="home-1-bg">

    <!--====== PRELOADER PART START ======-->
    <div class="preloader">
        <div>
            <div class="nb-spinner"></div>
        </div>
    </div>
    <!--====== PRELOADER PART ENDS ======-->
    
    <!--====== HEADER PART START ======-->
     
    <header class="header-area">
        <div class="header-topbar">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-8">
                        <?php if(!empty($breaking_news)){ ?>
                        <div class="topbar-trending">
                            <span>Breaking News</span>
                            <div class="trending-slider">
                                <?php foreach($breaking_news as $breaking){
                                    if($breaking['language_id'] == '2'){  //english
                                        $title = strtolower(preg_replace('/[^a-zA-Z0-9_.]/', '-', $breaking['title']));
                                    }else{
                                        $title = urldecode($breaking['title']);
                                    }
                                    ?>
                                <div class="trending-item">
                                    <a href="<?= base_url('news-detail/'.$breaking['id'].'') ?>"><p><?= ucfirst($breaking['title']); ?> </p></a>
                                </div>
                                <?php } ?>
                            </div>
                        </div>
                        <?php } ?>
                    </div>
                    <div class="col-lg-4">
                        <div class="topbar-social d-flex align-items-center">
                            <p><?= date('D, M  d, Y'); ?></p>| &nbsp;&nbsp;&nbsp;
                            <p><i class="fa fa-language"></i> <?= $language; ?></p>
                            <p><i class="fa fa-language"></i> <?= $city; ?></p>
                            <div class="social">
                                <ul>
                                    <?php if($facebook_url !== '' && $facebook_url !== NULL){ ?>
                                    <li><a href="<?= $facebook_url; ?>" target="_blank"><i class="fab fa-facebook-f"></i></a></li>
                                    <?php } if($insta_url !== '' && $insta_url !== NULL){ ?>
                                    <li><a href="<?= $insta_url; ?>" target="_blank"><i class="fab fa-instagram"></i></a></li>
                                    <?php } ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="header-centerbar">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-4">
                        <div class="logo">
                            <a href="<?= base_url(); ?>">
                                <img src="<?= base_url($logo);?>" alt="" style="height: 57px;">
                               
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-8 col-sm-3 col-3">
                        <div class="header-menu">
                            <div class="stellarnav">
                                <ul>
                                    <li><a href="<?= base_url(); ?>">Home</a></li>
                                    <li><a href="">Cities</a>
                                        <ul>
                                            <?php if($this->session->userdata('city')){ ?>
                                                <li><a href="javascript:void(0)" onclick="removeCitySession()">All</a></li>
                                            <?php } ?>
                                            <?php foreach($cities as $city){ ?>
                                                <li><a href="javascript:void(0)" onclick="setCitySession(<?= $city['id']; ?>)"><?= $city['name']; ?></a></li>
                                            <?php } ?>   
                                           
                                        </ul>
                                    </li>
                                    <li><a href="">Categories</a>
                                        <ul>
                                            <?php foreach($news_categories as $category){
                                                if(!$this->session->userdata('language') && !$this->session->userdata('city')){
                                                    $cond = ['category_id'=>$category['id'],'is_hidden'=>0];
                                                }
                                                if($this->session->userdata('city'))
                                                {         
                                                    if($this->session->userdata('language')){
                                                        $cond = ['city_id'=>$this->session->userdata('city'),'language_id'=>$this->session->userdata('language'),'category_id'=>$category['id'],'is_hidden'=>0];
                                                    }else{
                                                        $cond = ['city_id'=>$this->session->userdata('city'),'category_id'=>$category['id'],'is_hidden'=>0];
                                                    }
                                                }
                                                if($this->session->userdata('language'))
                                                {
                                                    if($this->session->userdata('city')){
                                                        $cond = ['city_id'=>$this->session->userdata('city'),'language_id'=>$this->session->userdata('language'),'category_id'=>$category['id'],'is_hidden'=>0];
                                                    }else{
                                                        $cond = ['language_id'=>$this->session->userdata('language'),'category_id'=>$category['id'],'is_hidden'=>0];
                                                    }
                                                }
                                                $countNewsByCategory = $this->model->countData('news',$cond);
                                                if($countNewsByCategory !== 0){
                                                ?>
                                                <li><a href="<?= base_url(strtolower(str_replace(" ","-","news/".$category['name']."/".$category['id'].""))); ?>"><?= $category['name']; ?></a></li>
                                            <?php }} ?>
                                        </ul>
                                    </li>
                                    <li><a href="">Events</a>
                                        <ul>
                                            <?php foreach($event_categories as $event){
                                                if(!$this->session->userdata('language') && !$this->session->userdata('city')){
                                                    $event_cond = ['category_id'=>$event['id']];
                                                }
                                                if($this->session->userdata('city'))
                                                {         
                                                    if($this->session->userdata('language')){
                                                        $event_cond = ['city_id'=>$this->session->userdata('city'),'language_id'=>$this->session->userdata('language'),'category_id'=>$event['id']];
                                                    }else{
                                                        $event_cond = ['city_id'=>$this->session->userdata('city'),'category_id'=>$event['id']];
                                                    }
                                                }
                                                if($this->session->userdata('language'))
                                                {
                                                    if($this->session->userdata('city')){
                                                        $event_cond = ['city_id'=>$this->session->userdata('city'),'language_id'=>$this->session->userdata('language'),'category_id'=>$event['id']];
                                                    }else{
                                                        $event_cond = ['language_id'=>$this->session->userdata('language'),'category_id'=>$event['id']];
                                                    }
                                                }
                                                $countEventByCategory = $this->model->countData('events',$event_cond);
                                                if($countEventByCategory !== 0){
                                                ?>
                                                <li><a href="<?= base_url(strtolower(str_replace(" ","-","events/".$event['name']."/".$event['id'].""))); ?>"><?= $event['name']; ?></a></li>
                                            <?php }} ?>
                                        </ul>
                                    </li>
                                    <li><a href="">Author</a>
                                        <ul>
                                            <?php foreach($authors as $author){
                                                $countNewsByAuthor = $this->model->countData('news',['author_id'=>$author['id']]);
                                                if($countNewsByAuthor >= 1){
                                                ?>
                                                <li><a href="<?= base_url(strtolower(str_replace(" ","-","articles/".$author['name']."/".$author['id'].""))); ?>"><?= $author['name']; ?></a></li>
                                            <?php }} ?>
                                        </ul>
                                    </li>
                                    <li><a href="">Languages</a>
                                        <ul>
                                            <?php if($this->session->userdata('language')){ ?>
                                                <li><a href="javascript:void(0)" onclick="removeLanguageSession()">All</a></li>
                                            <?php } ?>
                                            <?php foreach($languages as $language){
                                                if(!$this->session->userdata('language') && !$this->session->userdata('city')){
                                                    $lang_cond = ['language_id'=>$language['id']];
                                                }
                                                if($this->session->userdata('city'))
                                                {         
                                                    $lang_cond = ['city_id'=>$this->session->userdata('city'),'language_id'=>$language['id']];
                                                }
                                                if($this->session->userdata('language'))
                                                {
                                                    if($this->session->userdata('city')){
                                                        $lang_cond = ['city_id'=>$this->session->userdata('city'),'language_id'=>$language['id']];
                                                    }else{
                                                        $lang_cond = ['language_id'=>$language['id']];
                                                    }
                                                }
                                                $countNewsByLanguage = $this->model->countData('news',$lang_cond);
                                                if($countNewsByLanguage !== 0){
        
                                                ?>
                                                <li><a href="javascript:void(0)" onclick="setLanguageSession(<?= $language['id']; ?>)"><?= $language['name']; ?></a></li>
                                            <?php }} ?>
                                        </ul>
                                    </li>
                                    <!-- <li><a href="<?= base_url('contact-us'); ?>">Contact us</a></li> -->
                                    <?php if($this->session->userdata('user_logged_in')){
                                        $userDetail = $this->model->getRowData('user',['id'=>$this->session->userdata('user_id')]);
                                        ?>
                                    <li><a href=""><?= $userDetail['fullname']; ?></a>
                                        <ul>
                                            <li><a href="<?= base_url('user-profile'); ?>">Profile</a></li>
                                            <li><a href="<?= base_url('user-events'); ?>">Registered Events</a></li>
                                            <li><a href="<?= base_url('membership'); ?>">Membership</a></li>
                                            <li><a href="javascript:void(0)" onclick="logoutConfirmation();">Logout</a></li>
                                            <li><a href="javascript:void(0)" onclick="deleteAccountConfirmation();">Delete Account</a></li>
                                        </ul>
                                    </li>
                                    <?php } else{ ?>
                                        <li><a href="<?= base_url('register'); ?>">Login</a></li>
                                    <?php } ?>
                                </ul>
                            </div><!-- .stellarnav -->
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </header>

<!-- Modal -->
<div class="modal fade modal-bookmark" id="accountDeleteReasonModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
        <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Reason</h5>
        <button class="fa fa-times" type="button" data-bs-dismiss="modal" aria-label="Close" onclick="closeAccountDeleteModal();"></button>
        </div>
        <div class="modal-body">
        <form class="form-bookmark" id="delete-account-form">
            <div class="row g-2">
            <div class="mb-3 mt-0 col-md-12">
                <label for="bm-title">Reason</label>
                <textarea class="form-control" id="reason" name="reason" placeholder="please enter the reason of deleting the account" required></textarea>
            </div>
            </div>
            <button class="btn btn-secondary" type="submit">Submit</button>
            <button class="btn btn-primary" type="button" data-bs-dismiss="modal">Cancel</button>
        </form>
        </div>
    </div>
    </div>
</div>
<!-- Modal -->
    <!--====== HEADER PART ENDS ======-->