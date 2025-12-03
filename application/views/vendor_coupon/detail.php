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
                            <th scope="col">Vendor name</th>
                            <td><?= $data['vendor_name']; ?></td>
                          </tr>
                          <tr>
                            <th scope="col">Plan</th>
                            <td><?= $data['plan_name']; ?></td>
                          </tr>
                          <tr>
                            <th scope="col">Vendor branch</th>
                            <td><?= $data['vendor_branch_name']; ?></td>
                          </tr>
                          <tr>
                            <th scope="col">Coupon category</th>
                            <td><?= $data['category_name']; ?></td>
                          </tr>
                          <tr>
                            <th scope="col">Coupon type</th>
                            <td><?= $data['coupon_type']; ?></td>
                          </tr>
                          <tr>
                            <th scope="col">Coupon title</th>
                            <td><?= $data['title']; ?></td>
                          </tr>
                          <tr>
                            <th scope="col">Coupon code</th>
                            <td><?= $data['coupon_code']; ?></td>
                          </tr>
                          <tr>
                            <th scope="col">Coupon description</th>
                            <td><?= $data['description']; ?></td>
                          </tr>    
                          <tr>
                            <th scope="col">Approved</th>
                            <td><?= ($data['is_approve'] == '1')?'Yes':'No'; ?></td>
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

