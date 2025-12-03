   <div class="page-body">
          <div class="container-fluid">
            <div class="page-title">
              <div class="row">
                <div class="col-6">
                  <h3><?= $title; ?></h3>
                </div>
              </div>
            </div>
          </div>
          <!-- Container-fluid starts-->
          <div class="container-fluid">
            <div class="row">
              <div class="col-sm-12">
                <div class="card">
                  <div class="card-header">
                    <div class="row">
                      <div class="col-sm-6">
                        <h5><?= $title; ?></h5>
                      </div>
                    </div>
                  </div>
                  <div class="card-body">
                    <div class="table-responsive" id="tb">
                      <table class="table table-bordered">
                        <thead>
                          <tr>
                            <th scope="col">Order Id</th>
                            <td><?= $data['order_id']; ?></td>
                          </tr>
                          <tr>
                            <th scope="col">User</th>
                            <td><?= $data['user_name']; ?></td>
                          </tr>
                           <tr>
                            <th scope="col">Plan</th>
                            <td><?= $data['plan_name']; ?></td>
                          </tr>
                          <tr>
                            <th scope="col">Staff</th>
                            <td><?= $data['staff_name']; ?></td>
                          </tr>
                          <tr>
                            <th scope="col">Vendor</th>
                            <td><?= $data['vendor_name']; ?></td>
                          </tr>
                          <tr>
                            <th scope="col">Datetime</th>
                            <td><?= date('d-m-Y h:i a',strtotime($data['datetime']));?></td>
                          </tr>
                          <tr>
                            <th scope="col">Comments</th>
                            <td><?= $data['comments']; ?></td>
                          </tr>
                          <tr>
                            <th scope="col">Expiry Date</th>
                            <td><?= date('d-m-Y',strtotime($data['expiry_date']));?></td>
                          </tr>
                          <?php
                          $is_expired = isExpired($data['expiry_date']);
                          ?>
                          <tr>
                            <th scope="col">Expired</th>
                            <td><?= ($is_expired == 'expired' || $is_expired == '') ? "Yes" : "No";?></td>
                          </tr>
                          <tr>
                            <th scope="col">Disabled</th>
                            <td><?= ($data['is_disable'] == '1') ? "Yes" : "No";?></td>
                          </tr>
                          <tr>
                            <th scope="col">Created</th>
                            <td><?= date('d-m-Y',strtotime($data['datetime']));?></td>
                          </tr>
                        </thead>
                      </table>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-- Container-fluid Ends-->
        </div>

