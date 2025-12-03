        <div class="page-body">
          <div class="container-fluid">
            <div class="page-title">
              <div class="row">
                <div class="col-6">
                  <h3><?= $title; ?></h3>
                </div>
                <div class="col-6">
                  <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= base_url('dashboard'); ?>"><i data-feather="home"></i></a></li>
                    <li class="breadcrumb-item">Dashboard</li>
                    <li class="breadcrumb-item active">Our City</li>
                  </ol>
                </div>
              </div>
            </div>
          </div>
          <!-- Container-fluid starts-->
          <div class="container-fluid">
            <div class="row size-column">
              <div class="col-xl-7 box-col-12 xl-100">
                <div class="row dash-chart">
                <div class="col-xl-6 box-col-6 col-lg-12 col-md-6">
                    <div class="card o-hidden">
                      <div class="card-body">
                        <div class="ecommerce-widgets media">
                          <div class="media-body">
                            <p class="f-w-500 font-roboto">Total news</p>
                            <h4 class="f-w-500 mb-0 f-20"><span class="counter"><?= $total_news; ?></span></h4>
                          </div>
                          <div class="ecommerce-box light-bg-primary"><i class="fa fa-tasks" aria-hidden="true"></i></div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <!-- <div class="col-xl-6 box-col-6 col-lg-12 col-md-6">
                    <div class="card o-hidden">
                      <div class="card-body">
                        <div class="ecommerce-widgets media">
                          <div class="media-body">
                            <p class="f-w-500 font-roboto">Number of staff</p>
                            <h4 class="f-w-500 mb-0 f-20"><span class="counter"><?= $total_staff; ?></span></h4>
                          </div>
                          <div class="ecommerce-box light-bg-primary"><i class="fa fa-user" aria-hidden="true"></i></div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="col-xl-6 box-col-6 col-lg-12 col-md-6">
                    <div class="card o-hidden">
                      <div class="card-body">
                        <div class="ecommerce-widgets media">
                          <div class="media-body">
                            <p class="f-w-500 font-roboto">Number of inquiry</p>
                            <h4 class="f-w-500 mb-0 f-20"><span class="counter"><?= $total_inquiry; ?></span></h4>
                          </div>
                          <div class="ecommerce-box light-bg-primary"><i class="fa fa-question" aria-hidden="true"></i></div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="col-xl-6 box-col-6 col-lg-12 col-md-6">
                    <div class="card o-hidden">
                      <div class="card-body">
                        <div class="ecommerce-widgets media">
                          <div class="media-body">
                            <p class="f-w-500 font-roboto">Number of booking</p>
                            <h4 class="f-w-500 mb-0 f-20"><span class="counter"><?= $total_bookings; ?></span></h4>
                          </div>
                          <div class="ecommerce-box light-bg-primary"><i class="fa fa-ticket" aria-hidden="true"></i></div>
                        </div>
                      </div>
                    </div>
                  </div> -->
                </div>
              </div>
            </div>
          </div>
          <!-- Container-fluid Ends-->
        </div>
        