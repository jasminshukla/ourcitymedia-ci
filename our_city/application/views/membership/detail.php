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
                         
                            <th scope="col">Package name</th>
                            <td><?= $data['package_name']; ?></td>
                          </tr>
                           <tr>
                            <th scope="col">Package price</th>
                            <td><?= $data['package_price']; ?></td>
                          </tr>
                          <tr>
                          
                          <tr>
                            <th scope="col">Package duration</th>
                            <td><?= $data['duration']; ?></td>
                          </tr>
                          <tr>
                            <th scope="col">Package description</th>
                            <td><?= $data['package_description']; ?></td>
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

