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
                            <th scope="col">Name</th>
                            <td><?= $data['name']; ?></td>
                          </tr>
                           <tr>
                            <th scope="col">Email</th>
                            <td><?= $data['email']; ?></td>
                          </tr>
                          <tr>
                            <th scope="col">Contact Name</th>
                            <td><?= $data['contact_name']; ?></td>
                          </tr>
                          <tr>
                            <th scope="col">Contact Mobile</th>
                            <td><?= $data['contact_mobile']; ?></td>
                          </tr>
                          <tr>
                            <th scope="col">QR Code</th>
                            <td><img src="<?= base_url('assets/uploads/'.$data['qr_file'].''); ?>" alt="qrcode"></td>
                          </tr>
                          <tr>
                            <th scope="col">Country</th>
                            <td><?= $data['country_name']; ?></td>
                          </tr>
                          <tr>
                            <th scope="col">State</th>
                            <td><?= $data['state_name']; ?></td>
                          </tr>
                          <tr>
                            <th scope="col">City</th>
                            <td><?= $data['city_name'];?></td>
                          </tr>
                          <tr>
                            <th scope="col">Address</th>
                            <td><?= $data['address']; ?></td>
                          </tr>  
                          <tr>
                            <th scope="col">Location</th>
                            <td><?= $data['location']; ?></td>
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

