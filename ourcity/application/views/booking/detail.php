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
                            <th scope="col">Email</th>
                            <td><?= $data['email']; ?></td>
                          </tr>
                          <tr>
                            <th scope="col">Booking Form Fillup by</th>
                            <td><?= $data['firstname'].' '.$data['lastname']; ?></td>
                          </tr>
                          <tr>
                            <th scope="col">Project Name</th>
                            <td><?= $data['project_name']; ?></td>
                          </tr>
                          <tr>
                            <th scope="col">Type of property</th>
                            <td><?= $data['property_name']; ?></td>
                          </tr>
                          <tr>
                            <th scope="col">Unit type</th>
                            <td><?= $data['unit_name']; ?></td>
                          </tr>
                          <tr>
                            <th scope="col">Unit No.</th>
                            <td><?= $data['unit_no']; ?></td>
                          </tr>
                          <tr>
                            <th scope="col">Inquiry Date</th>
                            <td><?= $data['inquiry_date']; ?></td>
                          </tr>
                          <tr>
                            <th scope="col">Booking Date</th>
                            <td><?= $data['booking_date']; ?></td>
                          </tr>
                          <tr>
                            <th scope="col">Surname</th>
                            <td><?= $data['surname']; ?></td>
                          </tr>
                          <tr>
                            <th scope="col">Customer Name</th>
                            <td><?= $data['customer_name']; ?></td>
                          </tr>
                          <tr>
                            <th scope="col">Mobile Number</th>
                            <td><?= $data['customer_mobile1']; ?></td>
                          </tr>
                          <tr>
                            <th scope="col">2nd Contact Number</th>
                            <td><?= $data['customer_mobile2']; ?></td>
                          </tr>
                          <tr>
                            <th scope="col">Email ID</th>
                            <td><?= $data['customer_email']; ?></td>
                          </tr>
                          <tr>
                            <th scope="col">Birthdate</th>
                            <td><?= date('d-m-Y',strtotime($data['customer_dob']));?></td>
                          </tr>
                          <tr>
                            <th scope="col">2nd Person Name</th>
                            <td><?= $data['person_name']; ?></td>
                          </tr>
                          <tr>
                            <th scope="col">2nd Person Mobile Number</th>
                            <td><?= $data['person_mobile']; ?></td>
                          </tr>
                          <tr>
                            <th scope="col">Birthdate (2nd Person)</th>
                            <td><?= date('d-m-Y',strtotime($data['person_dob']));?></td>
                          </tr>
                          <tr>
                            <th scope="col">Anniversary Date</th>
                            <td><?= date('d-m-Y',strtotime($data['anniversary_date']));?></td>
                          </tr>
                          <tr>
                            <th scope="col">Remark</th>
                            <td><?= $data['remark']; ?></td>
                          </tr>
                          <tr>
                            <th scope="col">Referred By</th>
                            <td><?= $data['referred_by']; ?></td>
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

