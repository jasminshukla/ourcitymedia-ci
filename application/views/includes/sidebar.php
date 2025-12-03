
        <!-- Page Sidebar Start-->
        <div class="sidebar-wrapper">
          <div>
            <div class="logo-wrapper">
              <a href="index.html">
              <img class="img-fluid for-light" src="<?= base_url('assets/images/logo/logo.jpg');?>" alt="" style="height: 40px;">
              <img class="img-fluid for-dark" src="<?= base_url('assets/images/logo/logo.jpg');?>" alt=""></a>
              <div class="back-btn"><i class="fa fa-angle-left"></i></div>
              <!-- <div class="toggle-sidebar"><i class="status_toggle middle sidebar-toggle" data-feather="grid"> </i></div> -->
            </div>
            <!-- <div class="logo-icon-wrapper"><a href="index.html"><img class="img-fluid" src="../assets/images/logo/logo-icon.png" alt=""></a></div> -->
            <nav class="sidebar-main">
              <div class="left-arrow" id="left-arrow"><i data-feather="arrow-left"></i></div>
              <div id="sidebar-menu">
                <ul class="sidebar-links" id="simple-bar">
                  <li class="back-btn"><a href="index.html">
                    <!-- <img class="img-fluid" src="../assets/images/logo/logo-icon.png" alt=""> -->
                  </a>
                    <div class="mobile-back text-end"><span>Back</span><i class="fa fa-angle-right ps-2" aria-hidden="true"></i></div>
                  </li>
                  <li class="sidebar-list"><a class="sidebar-link sidebar-title link-nav" href="<?= base_url('dashboard'); ?>"><i data-feather="list"> </i><span>Dashboard</span></a></li>
                  <?php if($this->session->userdata('usertype') !== 'author'){ ?>
                  <?php if($this->session->userdata('usertype') == 'admin'){ ?>
                                    <li class="sidebar-list"><a class="sidebar-link sidebar-title link-nav" href="<?= base_url('staff'); ?>"><i data-feather="user"></i><span class="">Staff</span></a>

                  <li class="sidebar-list"><a class="sidebar-link sidebar-title link-nav" href="<?= base_url('user'); ?>"><i data-feather="user"></i><span class="">User</span></a>
                  
                  <li class="sidebar-list"><a class="sidebar-link sidebar-title" href="#"><i data-feather="airplay"></i><span class="">Masters</span></a>
                    <ul class="sidebar-submenu">
                      <li><a href="<?= base_url('news-category'); ?>">News category</a></li>
                      <li><a href="<?= base_url('news-language'); ?>">News language</a></li>
                      <li><a href="<?= base_url('news-city'); ?>">News city</a></li>
                      <li><a href="<?= base_url('news-reaction'); ?>">News reaction</a></li>
                      <li><a href="<?= base_url('event-category'); ?>">Event category</a></li>
                      <li><a href="<?= base_url('author'); ?>">Author</a></li>
                    </ul>
                  </li>
                  <?php } ?>
                   <li class="sidebar-list"><a class="sidebar-link sidebar-title link-nav" href="<?= base_url('manage-membership'); ?>"><i data-feather="list"> </i><span>Membership</span></a></li>
                    <?php } ?> <!--end author condition-->
                  <li class="sidebar-list"><a class="sidebar-link sidebar-title link-nav" href="<?= base_url('news'); ?>"><i data-feather="list"> </i><span>News</span></a></li>
                  <li class="sidebar-list"><a class="sidebar-link sidebar-title link-nav" href="<?= base_url('imported-news'); ?>"><i data-feather="list"> </i><span>Imported News</span></a></li>
                  <li class="sidebar-list"><a class="sidebar-link sidebar-title link-nav" href="<?= base_url('manage-article'); ?>"><i data-feather="list"> </i><span>Manage Article</span></a></li>
                  <?php if($this->session->userdata('usertype') !== 'author'){ ?>
                  <li class="sidebar-list"><a class="sidebar-link sidebar-title" href="#"><i data-feather="airplay"></i><span class="">Events</span></a>
                    <ul class="sidebar-submenu">
                      <li><a href="<?= base_url('event-organizer'); ?>">Event Organizer</a></li>
                       <li><a href="<?= base_url('events'); ?>">Events</a></li> 
                       <li><a href="<?= base_url('scan-event'); ?>">Scan Event</a></li> 
                       <li><a href="<?= base_url('event-attendee'); ?>">Event Attendee</a></li> 
                    </ul>
                  </li>
                  <li class="sidebar-list"><a class="sidebar-link sidebar-title" href="#"><i data-feather="airplay"></i><span class="">Coupon</span></a>
                    <ul class="sidebar-submenu">
                      <li><a href="<?= base_url('coupon-vendor'); ?>">Coupon Vendor</a></li>
                      <li><a href="<?= base_url('coupons'); ?>">Coupons</a></li>
                    </ul>
                  </li>
                  <li class="sidebar-list"><a class="sidebar-link sidebar-title link-nav" href="<?= base_url('advertiser'); ?>"><i data-feather="list"> </i><span>Advertiser</span></a></li>
                  <li class="sidebar-list"><a class="sidebar-link sidebar-title" href="#"><i data-feather="airplay"></i><span class="">Advertisement</span></a>
                    <ul class="sidebar-submenu">
                      <li><a href="<?= base_url('advertisement-slot'); ?>">Advertisement Slot</a></li>
                      <li><a href="<?= base_url('advertisement'); ?>">Advertisement</a></li>
                      
                 
                    </ul>
                  </li>
                  <?php if($this->session->userdata('usertype') == 'admin'){ ?>
                   <li class="sidebar-list"><a class="sidebar-link sidebar-title" href="#"><i data-feather="layout"></i><span class="">Site Page</span></a>
                    <ul class="sidebar-submenu">
                      <li><a href="<?= base_url('manage-terms-condition'); ?>">Terms and Condition</a></li>
                      <li><a href="<?= base_url('manage-privacy-policy'); ?>">Privacy and Policy</a></li>
                      <li><a href="<?= base_url('contactus'); ?>">Contact US</a></li>
                    </ul>
                  </li>
                  <li class="sidebar-list"><a class="sidebar-link " href="<?= base_url('user-account-delete-reason'); ?>"><i data-feather="flag"></i><span class="">User Account Delete Reason</span></a></li>
                  <li class="sidebar-list"><a class="sidebar-link " href="<?= base_url('author-account-delete-reason'); ?>"><i data-feather="flag"></i><span class="">Author Account Delete Reason</span></a></li>
                   <li class="sidebar-list"><a class="sidebar-link " href="<?= base_url('reporting'); ?>"><i data-feather="flag"></i><span class="">Reporting</span></a></li>
                   <?php } ?>
                   <li class="sidebar-list"><a class="sidebar-link " href="<?= base_url('event-payment'); ?>"><i data-feather="flag"></i><span class="">Event Payment</span></a></li>
                   <li class="sidebar-list"><a class="sidebar-link " href="<?= base_url('settings'); ?>"><i data-feather="flag"></i><span class="">Settings</span></a></li>
                   
                   <?php } ?> <!--End author condition-->
                   <?php if($this->session->userdata('usertype') == 'author'){ ?>
                   <li class="sidebar-list"><a class="sidebar-link " href="javascript:void(0)" onclick="deleteAuthorAccountConfirmation();"><i data-feather="flag"></i><span class="">Delete Account</span></a></li>
                   <?php } ?>
                </ul>
              </div>
              <div class="right-arrow" id="right-arrow"><i data-feather="arrow-right"></i></div>
            </nav>
          </div>
        </div>
        <!-- Page Sidebar Ends-->
        <!-- Modal -->
<div class="modal fade modal-bookmark" id="authorAccountDeleteReasonModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
        <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Reason</h5>
        <button class="fa fa-times" type="button" data-bs-dismiss="modal" aria-label="Close" onclick="closeAccountDeleteModal();"></button>
        </div>
        <div class="modal-body">
        <form class="form-bookmark" id="delete-author-account-form">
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