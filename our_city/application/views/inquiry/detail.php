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
                            <th scope="col">Project</th>
                            <td><?= $data['project_name']; ?></td>
                          </tr>
                          <tr>
                            <th scope="col">Residential Address</th>
                            <td><?= $data['residential_address']; ?></td>
                          </tr>
                          <tr>
                            <th scope="col">Company/Work/Office Address</th>
                            <td><?= $data['work_address']; ?></td>
                          </tr>
                          <tr>
                            <th scope="col">Contact</th>
                            <td><?= $data['contact']; ?></td>
                          </tr>
                          <tr>
                            <th scope="col">Email</th>
                            <td><?= $data['email']; ?></td>
                          </tr>
                          <tr>
                            <th scope="col">Employment</th>
                            <td><?= $data['employment']; ?></td>
                          </tr>
                          <tr>
                            <th scope="col">Designation</th>
                            <td><?= $data['designation']; ?></td>
                          </tr>
                          <tr>
                            <th scope="col">Property type</th>
                            <td><?= $data['property_type']; ?></td>
                          </tr>
                          <tr>
                            <th scope="col">Requirement</th>
                            <td><?= $data['requirement']; ?></td>
                          </tr>
                          <tr>
                            <th scope="col">Space Requirement</th>
                            <td><?= $data['space_requirement'].' SQ. FT.'; ?></td>
                          </tr>
                          <tr>
                            <th scope="col">Budget(In Lakhs)</th>
                            <td><?= $data['budget']; ?></td>
                          </tr>
                          <tr>
                            <th scope="col">Utility Purpose</th>
                            <td><?= $data['utility_purpose']; ?></td>
                          </tr>
                          <tr>
                            <th scope="col">Do you wish to go for home loan?</th>
                            <td><?= $data['wish_home_loan']; ?></td>
                          </tr>
                          <tr>
                            <th scope="col">Source of Loan</th>
                            <td><?= $data['source_of_loan']; ?></td>
                          </tr>
                          <tr>
                            <th scope="col">How did you come to know about us?</th>
                            <td><?= $data['reference']; ?></td>
                          </tr>
                          <tr>
                            <th scope="col">Name & No. of Friends/Relatives/Agency/Broker</th>
                            <td><?= $data['broker_detail']; ?></td>
                          </tr>
                          <tr>
                            <th scope="col">Date</th>
                            <td><?= date('d-m-Y',strtotime($data['date']));?></td>
                          </tr>
                          <tr>
                            <th scope="col">Status</th>
                            <td><?= ($data['status'] == '1') ? "Active" : "Inactive"; ?></td>
                          </tr>
                          <tr>
                            <th scope="col">Suspended</th>
                            <td><?= ($data['is_suspended'] == '1') ? "Yes" : "No"; ?></td>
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

