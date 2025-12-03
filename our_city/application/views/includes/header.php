<?php 
$is_logged_in = $this->session->userdata('logged_in');
if(!isset($is_logged_in) || $is_logged_in!==TRUE)
{
    redirect(base_url());
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Cuba admin is super flexible, powerful, clean &amp; modern responsive bootstrap 5 admin template with unlimited possibilities.">
    <meta name="keywords" content="admin template, Cuba admin template, dashboard template, flat admin template, responsive admin template, web app">
    <meta name="author" content="pixelstrap">
    <link rel="icon" href="<?= base_url('assets/images/favicon.png');?>" type="image/x-icon">
    <link rel="shortcut icon" href="<?= base_url('assets/images/favicon.png');?>" type="image/x-icon">
    <title><?= 'Our City | '.$title; ?></title>
    <!-- Google font-->
    <link href="https://fonts.googleapis.com/css?family=Rubik:400,400i,500,500i,700,700i&amp;display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,300i,400,400i,500,500i,700,700i,900&amp;display=swap" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="<?= base_url('assets/css/font-awesome.css');?>">
    <!-- ico-font-->
    <link rel="stylesheet" type="text/css" href="<?= base_url('assets/css/vendors/icofont.css');?>">
    <!-- Themify icon-->
    <link rel="stylesheet" type="text/css" href="<?= base_url('assets/css/vendors/themify.css');?>">
    <!-- Flag icon-->
    <link rel="stylesheet" type="text/css" href="<?= base_url('assets/css/vendors/flag-icon.css');?>">
    <!-- Feather icon-->
    <link rel="stylesheet" type="text/css" href="<?= base_url('assets/css/vendors/feather-icon.css');?>">
    <!-- Plugins css start-->
    <link rel="stylesheet" type="text/css" href="<?= base_url('assets/css/vendors/scrollbar.css');?>">
    <link rel="stylesheet" type="text/css" href="<?= base_url('assets/css/vendors/animate.css');?>">
    <link rel="stylesheet" type="text/css" href="<?= base_url('assets/css/vendors/chartist.css');?>">
    <link rel="stylesheet" type="text/css" href="<?= base_url('assets/css/vendors/owlcarousel.css');?>">
    <link rel="stylesheet" type="text/css" href="<?= base_url('assets/css/vendors/prism.css');?>">
    <style>
        .feather {
            margin-left:-15px;
        }
    </style>
    <!-- Plugins css Ends-->
    <!-- Bootstrap css-->
    <link rel="stylesheet" type="text/css" href="<?= base_url('assets/css/vendors/bootstrap.css');?>">
    <!-- App css-->
    <link rel="stylesheet" type="text/css" href="<?= base_url('assets/css/style.css');?>">
    <link rel="stylesheet" type="text/css" href="<?= base_url('assets/css/custom.css');?>">
    
    <link rel="stylesheet" type="text/css" href="<?= base_url('assets/css/vendors/datatables.css');?>">
    <link id="color" rel="stylesheet" href="<?= base_url('assets/css/color-1.css');?>" media="screen">
    <!-- Responsive css-->
    <link rel="stylesheet" type="text/css" href="<?= base_url('assets/css/responsive.css');?>">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <!-- <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css"> -->
   </head>
  <body>
    <?php $user_detail = $this->model->getRowData('users',['id'=>$this->session->userdata('id')]); ?>
    <!-- loader starts-->
    <div class="loader-wrapper">
      <div class="loader-index"><span></span></div>
      <svg>
        <defs></defs>
        <filter id="goo">
          <fegaussianblur in="SourceGraphic" stddeviation="11" result="blur"></fegaussianblur>
          <fecolormatrix in="blur" values="1 0 0 0 0  0 1 0 0 0  0 0 1 0 0  0 0 0 19 -9" result="goo"> </fecolormatrix>
        </filter>
      </svg>
    </div>
    <!-- loader ends-->
    <!-- tap on top starts-->
    <div class="tap-top"><i data-feather="chevrons-up"></i></div>
    <!-- tap on tap ends-->
    <!-- page-wrapper Start-->
    <div class="page-wrapper compact-wrapper" id="pageWrapper">
      <!-- Page Header Start-->
      <div class="page-header">
        <div class="header-wrapper row m-0">
          <form class="form-inline search-full col" action="#">
            <div class="form-group w-100">
              <div class="Typeahead Typeahead--twitterUsers">
                <div class="u-posRelative">
                  <input class="demo-input Typeahead-input form-control-plaintext w-100" type="text" placeholder="Search Cuba .." name="q" title="" autofocus>
                  <div class="spinner-border Typeahead-spinner" role="status"><span class="sr-only">Loading...</span></div><i class="close-search" data-feather="x"></i>
                </div>
                <div class="Typeahead-menu"></div>
              </div>
            </div>
          </form>
          <div class="header-logo-wrapper col-auto p-0">
            <!-- <div class="logo-wrapper"><a href="index.html"><img class="img-fluid" src="<?= base_url('assets/images/logo/logo.jpg');?>" alt=""></a></div> -->
            <div class="toggle-sidebar"><i class="status_toggle middle sidebar-toggle" data-feather="align-center"></i></div>
          </div>
          <div class="left-header col horizontal-wrapper ps-0">
            <ul class="horizontal-menu">
              
            </ul>
          </div>
          <div class="nav-right col-8 pull-right right-header p-0">
            <ul class="nav-menus">
              <li>                         <span class="header-search"><i data-feather="search"></i></span></li>
              <?php if($this->session->userdata('usertype') == 'staff'){ ?>
              <li class="onhover-dropdown">
                <div class="notification-box"><i data-feather="bell"> </i><span class="badge rounded-pill badge-secondary"><?= $this->model->countData('notifications',[]); ?> </span></div>
                <div class="onhover-show-div notification-dropdown">
                  <h6 class="f-18 mb-0 dropdown-title">Notifications                               </h6>
                  <ul>
                    <?php foreach($notifications as $notification){ ?>
                    <li class="b-l-primary border-4">
                      <p><?= $notification['title']; ?> <span class="font-danger"><?= date('d M Y',strtotime($notification['created']));?></span></p>
                      <span style="font-size: 11px;">Incidunt ex exercit </span>
                    </li>
                    <?php } ?>
                    <li><a class="f-w-700" href="<?= base_url('notification'); ?>">Check all</a></li>
                  </ul>
                </div>
              </li>
              <?php } ?>
              <li>
                <div class="mode"><i class="fa fa-moon-o"></i></div>
              </li>
              <li class="maximize"><a class="text-dark" href="#!" onclick="javascript:toggleFullScreen()"><i data-feather="maximize"></i></a></li>
              <li class="profile-nav onhover-dropdown p-0 me-0">
                <div class="media profile-media" style="margin-right:41px;"><img class="b-r-10" src="../assets/images/dashboard/profile.jpg" alt="">
                  <div class="media-body"><span><?= $user_detail['firstname'];  ?></span>
                    <p class="mb-0 font-roboto"><?= ucfirst($this->session->userdata('usertype')); ?> <i class="middle fa fa-angle-down"></i></p>
                  </div>
                </div>
                <ul class="profile-dropdown onhover-show-div" style="width:140px">
                  <li><a href="<?= base_url('change-password'); ?>"><i data-feather="eye"></i><span>Change Password </span></a></li>
                  <!-- <li><a href="#"><i data-feather="mail"></i><span>Inbox</span></a></li>
                  <li><a href="#"><i data-feather="file-text"></i><span>Taskboard</span></a></li>
                  <li><a href="#"><i data-feather="settings"></i><span>Settings</span></a></li> -->
                  <?php if($this->session->userdata('logged_in')){ ?>
                  <li><a href="<?= base_url('logout'); ?>"><i data-feather="power"> </i><span>Log out</span></a></li>
                  <?php } else{ ?>
                    <li><a href="#"><i data-feather="log-in"> </i><span>Log in</span></a></li>
                  <?php } ?>
                </ul>
              </li>
            </ul>
          </div>
          <script class="result-template" type="text/x-handlebars-template">
            <div class="ProfileCard u-cf">                        
            <div class="ProfileCard-avatar"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-airplay m-0"><path d="M5 17H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2h-1"></path><polygon points="12 15 17 21 7 21 12 15"></polygon></svg></div>
            <div class="ProfileCard-details">
            <div class="ProfileCard-realName">{{name}}</div>
            </div>
            </div>
          </script>
          <script class="empty-template" type="text/x-handlebars-template"><div class="EmptyMessage">Your search turned up 0 results. This most likely means the backend is down, yikes!</div></script>
        </div>
      </div>
      <!-- Page Header Ends                              -->
      <!-- Page Body Start-->
      <div class="page-body-wrapper">