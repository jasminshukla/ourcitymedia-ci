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
                            <th scope="col">Order</th>
                            <td>
                            <a target="_blank" href="<?= base_url('subscription-detail/'.$data['order_id'].'') ?>">
                              #<?= $data['order_id']; ?>
                            </a>
                            </td>
                          </tr>
                           <tr>
                            <th scope="col">Staff</th>
                            <td><?= $data['staff_name']; ?></td>
                          </tr>
                          <tr>
                            <th scope="col">Amount</th>
                            <td><?= $data['amount']; ?></td>
                          </tr>
                          <tr>
                            <th scope="col">Payment Mode</th>
                            <td><?= $data['payment_mode']; ?></td>
                          </tr>
                          <tr>
                            <th scope="col">Disabled</th>
                            <td><?= ($data['is_disable'] == '1') ? "Yes" : "No";?></td>
                          </tr>
                          <tr>
                            <th scope="col">Created</th>
                            <td><?= date('d-m-Y',strtotime($data['created']));?></td>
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

