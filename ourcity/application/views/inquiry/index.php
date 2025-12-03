<div class="page-body">
          <div class="container-fluid">
            <div class="page-title">
              <div class="row">
                <div class="col-6">
                  <h3><?= $title; ?></h3>
                </div>
                <!-- <div class="col-6">
                  <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.html">                                       <i data-feather="home"></i></a></li>
                    <li class="breadcrumb-item">Dashboard</li>
                    <li class="breadcrumb-item active">Bootstrap Border Table</li>
                  </ol>
                </div> -->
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
                  <div class="col-sm-6 text-right">
                    <button class="btn btn-success rounded " type="button" data-bs-toggle="modal" data-bs-target="#addInquiryModal" data-bs-original-title="Add <?= $title; ?>"><i class="fa fa-plus"></i> Add <?= $title; ?></button>
                    <?php if($this->session->userdata('usertype') == 'admin'){ ?>
                    <button id="delete_all" class="btn btn-danger btn-rounded"><i class="fa fa-trash"></i> Delete Selected</button>
                    <?php } ?>
                  </div>
                 </div>
                  </div>
                  <div class="card-body">
                    <div class="table-responsive" id="tb">
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-- Container-fluid Ends-->
        </div>
        <!-- Modal -->
        <div class="modal fade modal-bookmark" id="addInquiryModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add <?= $title; ?></h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <form class="form-bookmark" id="add-inquiry-form">
                  <div class="row g-2">
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Name</label>
                      <input class="form-control" id="name" type="text" required="">
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Project <span class="text-danger">*</span></label>
                      <select id="project_id" class="form-control" required>
                        <option value="">Select</option>
                        <?php foreach($projects as $proj){ ?>
                          <option value="<?= $proj['id'];?>"><?= $proj['name']; ?></option>
                        <?php } ?>
                      </select>
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label>Residential Address</label>
                      <textarea class="form-control" id="residential_address" required=""></textarea>
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label>Company/Work/Office Address</label>
                      <textarea class="form-control" id="work_address" required=""></textarea>
                    </div>
                    <div class="mb-3 mt-0 col-md-12">
                      <label for="bm-title">Pincode</label>
                      <input class="form-control" id="pincode" type="text" >
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                    <label for="bm-title">Country Code</label>
                        <select class="form-control select2" name="ccode"  id="ccode" required>
                            <option value="">Country Code</option>
                            <?php foreach (getCountryWithPhoneCode() as $ccodekey => $ccodevalue): ?>
                                <option data-atr="<?= $ccodevalue['code'].' +'.$ccodevalue['phone']?>" data-ctr="<?= $ccodevalue['name'].' (+'.$ccodevalue['phone'].')' ?>" value="<?= $ccodevalue['phone'] ?>" <?php if($ccodevalue['phone'] == '1'){echo 'selected';} ?>><?= $ccodevalue['name'].' (+'.$ccodevalue['phone'].')' ?></option>
                            <?php endforeach ?>   
                        </select>
                      </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Contact</label>
                      <input name="contact"  id="contact" class="form-control" type="number" pattern="[1-9]{1}[0-9]{9}" title="Enter 10 digit mobile number" placeholder="Mobile number" required>
                    </div>
                    
                    <div class="mb-3 mt-0 col-md-12">
                      <label for="bm-title">Email</label>
                      <input class="form-control" id="email" type="email" required="">
                    </div>
                    <div class="mb-3 mt-0 col-md-12">
                      <label class="col col-form-label">Employment</label>
                      <div class="col-lg-12">
                        <div class="element-type grp-btns" data-bs-toggle="buttons">
                          <label class="btn btn-light">
                            <input type="radio" name="employment" value="job"> JOB
                          </label>
                          <label class="btn btn-light">
                            <input type="radio" name="employment" value="business"> Business
                          </label>
                          <label class="btn btn-light">
                            <input type="radio" name="employment" value="retired"> Retired
                          </label>
                          <label class="btn btn-light">
                            <input type="radio" name="employment" value="nri"> NRI
                          </label>
                          <label class="btn btn-light">
                            <input type="radio" name="employment" value="other"> Other
                          </label>
                        </div>
                      </div>
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Designation</label>
                      <input class="form-control" id="designation" type="text">
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Department</label>
                      <input class="form-control" id="department" type="text">
                    </div>
                    <div class="mb-3 mt-0 col-md-12">
                      <label class="col col-form-label">Property type</label>
                      <div class="col-lg-12">
                        <div class="element-type grp-btns" data-bs-toggle="buttons">
                          <label class="btn btn-light">
                            <input type="radio" name="property_type" value="bungalow"> Bungalow
                          </label>
                          <label class="btn btn-light">
                            <input type="radio" name="property_type" value="flat"> Flat
                          </label>
                          <label class="btn btn-light">
                            <input type="radio" name="property_type" value="duplex"> Duplex
                          </label>
                          <label class="btn btn-light">
                            <input type="radio" name="property_type" value="shop"> Shop
                          </label>
                          <label class="btn btn-light">
                            <input type="radio" name="property_type" value="office"> Office
                          </label>
                        </div>
                      </div>
                    </div>
                    <div class="mb-3 mt-0 col-md-12">
                      <label class="col col-form-label">Requirement</label>
                      <div class="col-lg-12">
                        <div class="element-type grp-btns" data-bs-toggle="buttons">
                          <label class="btn btn-light">
                            <input type="radio" name="requirement" value="1"> 1 BHK
                          </label>
                          <label class="btn btn-light">
                            <input type="radio" name="requirement" value="2"> 2 BHK
                          </label>
                          <label class="btn btn-light">
                            <input type="radio" name="requirement" value="3"> 3 BHK
                          </label>
                          <label class="btn btn-light">
                            <input type="radio" name="requirement" value="4"> 4 BHK
                          </label>
                          <label class="btn btn-light">
                            <input type="radio" name="requirement" value="5"> 5 BHK
                          </label>
                          <label class="btn btn-light">
                            <input type="radio" name="requirement" value="6"> 6 BHK
                          </label>
                        </div>
                      </div>
                    </div>
                    <div class="mb-3 mt-0 col-md-12">
                      <label class="form-label">Space Requirement</label>
                      <div class="input-group">
                        <input class="form-control" id="space_requirement" type="text"><span class="input-group-text">SQ. FT.</span>
                      </div>
                    </div>
                    <div class="mb-3 mt-0 col-md-12">
                      <label class="col col-form-label">Budget(In Lakhs)</label>
                      <div class="col-lg-12">
                        <div class="element-type grp-btns" data-bs-toggle="buttons">
                          <label class="btn btn-light">
                            <input type="radio" name="budget" value="10 to 20"> 10 to 20
                          </label>
                          <label class="btn btn-light">
                            <input type="radio" name="budget" value="21 to 35"> 21 to 35
                          </label>
                          <label class="btn btn-light">
                            <input type="radio" name="budget" value="36 to 50"> 36 to 50
                          </label>
                          <label class="btn btn-light">
                            <input type="radio" name="budget" value="51 to 70"> 51 to 70
                          </label>
                          <label class="btn btn-light">
                            <input type="radio" name="budget" value="70 to 90"> 70 to 90
                          </label>
                          <label class="btn btn-light">
                            <input type="radio" name="budget" value="91 above"> 91 & above
                          </label>
                        </div>
                      </div>
                    </div>
                    <div class="mb-3 mt-0 col-md-12">
                      <label class="col col-form-label">Utility Purpose</label>
                      <div class="col-lg-12">
                        <div class="element-type grp-btns" data-bs-toggle="buttons">
                          <label class="btn btn-light">
                            <input type="radio" name="utility_purpose" value="Personal">Personal
                          </label>
                          <label class="btn btn-light">
                            <input type="radio" name="utility_purpose" value="Office"> Office
                          </label>
                          <label class="btn btn-light">
                            <input type="radio" name="utility_purpose" value="Investment"> Investment
                          </label>
                        </div>
                      </div>
                    </div>
                    <div class="mb-3 mt-0 col-md-12">
                      <label class="col col-form-label">Do you wish to go for home loan?</label>
                      <div class="col-lg-12">
                        <div class="element-type grp-btns" data-bs-toggle="buttons">
                          <label class="btn btn-light">
                            <input type="radio" name="wish_home_loan" value="Yes">Yes
                          </label>
                          <label class="btn btn-light">
                            <input type="radio" name="wish_home_loan" value="No"> No
                          </label>
                        </div>
                      </div>
                    </div>
                    <div class="mb-3 mt-0 col-md-12">
                      <label class="col col-form-label">Source of Loan?</label>
                      <div class="col-lg-12">
                        <div class="element-type grp-btns" data-bs-toggle="buttons">
                          <label class="btn btn-light">
                            <input type="radio" name="source_of_loan" value="Nationalize">Nationalize
                          </label>
                          <label class="btn btn-light">
                            <input type="radio" name="source_of_loan" value="Private"> Private
                          </label>
                          <label class="btn btn-light">
                            <input type="radio" name="source_of_loan" value="NBFC"> NBFC
                          </label>
                        </div>
                      </div>
                    </div>
                    <div class="mb-3 mt-0 col-md-12">
                      <label class="col col-form-label">How did you come to know about us?</label>
                      <div class="col-lg-12">
                        <div class="element-type grp-btns" data-bs-toggle="buttons">
                          <label class="btn btn-light">
                            <input type="radio" name="reference" value="Newspaper">Newspaper
                          </label>
                          <label class="btn btn-light">
                            <input type="radio" name="reference" value="Hoarding"> Hoarding
                          </label>
                          <label class="btn btn-light">
                            <input type="radio" name="reference" value="Road Kiosk"> Road Kiosk
                          </label>
                          <label class="btn btn-light">
                            <input type="radio" name="reference" value="Passing By"> Passing By
                          </label>
                          <label class="btn btn-light">
                            <input type="radio" name="reference" value="Website"> Website
                          </label>
                          <label class="btn btn-light">
                            <input type="radio" name="reference" value="SMS/Email"> SMS/Email
                          </label>
                          <label class="btn btn-light">
                            <input type="radio" name="reference" value="Expo"> Expo
                          </label>
                          <label class="btn btn-light">
                            <input type="radio" name="reference" value="Social Media"> Social Media
                          </label>
                          <label class="btn btn-light">
                            <input type="radio" name="reference" value="Friends/Relatives"> Friends & Relatives
                          </label>
                          <label class="btn btn-light">
                            <input type="radio" name="reference" value="Agency/Broker"> Agency/Broker
                          </label>
                          <label class="btn btn-light">
                            <input type="radio" name="reference" value="TV/Cabel"> TV/Cabel
                          </label>
                          <label class="btn btn-light">
                            <input type="radio" name="reference" value="Other Site Reference"> Other Site Reference
                          </label>

                        </div>
                      </div>
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Name & No. of Friends/Relatives/Agency/Broker</label>
                      <input class="form-control" id="broker_detail" type="text">
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Date</label>
                      <input class="form-control" id="date" type="date" max="<?= date("Y-m-d"); ?>">
                    </div>
                  </div>
                  <button class="btn btn-secondary" type="submit">Save</button>
                  <button class="btn btn-primary" type="button" data-bs-dismiss="modal">Cancel</button>
                </form>
              </div>
            </div>
          </div>
        </div>

        <!-- Modal -->
        <div class="modal fade modal-bookmark" id="editInquiryModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        </div>

<script>
$(document).ready(function(){
  $.ajax({
      url: "<?= base_url('inquiry/viewInquiry'); ?>",
      method: "POST",
      data: '',
      success:function(res){
          $('#tb').html(res);
      }
  });
});
$("#add-inquiry-form").submit(function(e){
  e.preventDefault();
  disableButton();
  $.ajax({
      url: "<?php echo base_url('inquiry/addInquiry'); ?>",
      method: "POST",
      data: {
          name:$('#name').val(),
          project_id:$('#project_id').val(),
          residential_address:$('#residential_address').val(),
          pincode:$('#pincode').val(),
          work_address:$('#work_address').val(),
           ccode:$('#ccode').val(),
          contact:$('#contact').val(),
          email:$('#email').val(),
          employment:$("input[name='employment']:checked").val(),
          designation:$('#designation').val(),
          department:$('#department').val(),
          property_type:$("input[name='property_type']:checked").val(),
          requirement:$("input[name='requirement']:checked").val(),
          space_requirement:$('#space_requirement').val(),
          budget:$("input[name='budget']:checked").val(),
          utility_purpose:$("input[name='utility_purpose']:checked").val(),
          wish_home_loan:$("input[name='wish_home_loan']:checked").val(),
          source_of_loan:$("input[name='source_of_loan']:checked").val(),
          reference	:$("input[name='reference']:checked").val(),
          broker_detail:$('#broker_detail').val(),
          date:$('#date').val(),
      },
      success:function(res){
        $('#addInquiryModal').modal('toggle'); 
        $('#add-inquiry-form')[0].reset();
        $('#tb').html(res);
      }
  });
});
function editInquiry(id)
{
  $.ajax({
      url: "<?= base_url('inquiry/editInquiry'); ?>",
      method: "POST",
      data: {
          name:$('#name').val(),
          residential_address:$('#residential_address').val(),
          pincode:$('#pincode').val(),
          work_address:$('#work_address').val(),
          contact:$('#contact').val(),
          email:$('#email').val(),
          employment:$("input[name='employment']:checked").val(),
          designation:$('#designation').val(),
          property_type:$("input[name='property_type']:checked").val(),
          requirement:$("input[name='requirement']:checked").val(),
          space_requirement:$('#space_requirement').val(),
          budget:$("input[name='budget']:checked").val(),
          utility_purpose:$("input[name='utility_purpose']:checked").val(),
          wish_home_loan:$("input[name='wish_home_loan']:checked").val(),
          source_of_loan:$("input[name='source_of_loan']:checked").val(),
          reference	:$("input[name='reference']:checked").val(),
          broker_detail:$('#broker_detail').val(),
          date:$('#date').val(),
          id:id
      },
      success:function(res){
        $('#editInquiryModal').html(res); 
        $('#editInquiryModal').modal('toggle'); 
      }
  });
};
function deleteInquiry(id)
{
  if (confirm('Are you sure?') == true) {
    $.ajax({
        url: "<?= base_url('inquiry/deleteInquiry'); ?>",
        method: "POST",
        data: {
            id:id
        },
        success:function(res){
          $('#tb').html(res);
        }
    });
  }
};



</script>