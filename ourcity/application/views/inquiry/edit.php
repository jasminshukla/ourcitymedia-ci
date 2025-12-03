<div class="modal-dialog modal-lg" role="document">
  <div class="modal-content">
    <div class="modal-header">
      <h5 class="modal-title" id="exampleModalLabel">Edit Project</h5>
      <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
    </div>
    <div class="modal-body">
      <form class="form-bookmark" id="edit-inquiry-form">
        <div class="row g-2">
          <div class="mb-3 mt-0 col-md-6">
            <label for="bm-title">Name</label>
            <input class="form-control" id="e_name" type="text" required="" value="<?= $data['name']; ?>">
          </div>
          <div class="mb-3 mt-0 col-md-6">
            <label for="bm-title">Project <span class="text-danger">*</span></label>
            <select id="e_project_id" class="form-control" required>
              <option value="">Select</option>
              <?php foreach($projects as $proj){ ?>
                <option value="<?= $proj['id'];?>" <?= ($data['project_id'] == $proj['id']) ? "selected" : ""; ?>><?= $proj['name']; ?></option>
              <?php } ?>
            </select>
          </div>
          <div class="mb-3 mt-0 col-md-6">
            <label>Residential Address</label>
            <textarea class="form-control" id="e_residential_address" required=""><?= $data['residential_address']; ?></textarea>
          </div>
          <div class="mb-3 mt-0 col-md-6">
            <label>Company/Work/Office Address</label>
            <textarea class="form-control" id="e_work_address" required=""><?= $data['work_address']; ?></textarea>
          </div>
          <div class="mb-3 mt-0 col-md-12">
                      <label for="bm-title">Pincode</label>
                      <input class="form-control" id="pincode" type="text" minlength="10" required="" value="<?= $data['pincode']; ?>">
                    </div>
         <div class="mb-3 mt-0 col-md-6">
             <?php 
$mob = explode( ' ', $data['contact']);
$ccode = $mob[0];
$contact = $mob[1];

 ?>
                    <label for="bm-title">Country Code</label>
                        <select class="form-control select2" name="ccode"  id="ccode" required>
                            <option value="">Country Code</option>
                            <?php foreach (getCountryWithPhoneCode() as $ccodekey => $ccodevalue): ?>
                                <option data-atr="<?= $ccodevalue['code'].' +'.$ccodevalue['phone']?>" data-ctr="<?= $ccodevalue['name'].' (+'.$ccodevalue['phone'].')' ?>" value="<?= $ccodevalue['phone'] ?>"  <?php if($ccodevalue['phone'] == $ccode){ echo "selected"; } ?>  ><?= $ccodevalue['name'].' (+'.$ccodevalue['phone'].')' ?></option>
                            <?php endforeach ?>   
                        </select>
                      </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Contact</label>
                      <input class="form-control" id="contact" type="number"  value="<?= $contact; ?>" pattern="[1-9]{1}[0-9]{9}" title="Enter 10 digit mobile number">
                    </div>
                    <div class="mb-3 mt-0 col-md-12">
                      <label for="bm-title">Email</label>
                      <input class="form-control" id="email" type="email" required="" value="<?= $data['email']; ?>">
                    </div>
          <div class="mb-3 mt-0 col-md-12">
            <label class="col col-form-label">Employment</label>
            <div class="col-lg-12">
              <div class="element-type grp-btns" data-bs-toggle="buttons">
                <label class="btn btn-light">
                  <input type="radio" name="e_employment" value="job" <?= ($data['employment'] == 'job') ? "checked" : ""; ?>> JOB
                </label>
                <label class="btn btn-light">
                  <input type="radio" name="e_employment" value="business" <?= ($data['employment'] == 'business') ? "checked" : ""; ?>> Business
                </label>
                <label class="btn btn-light">
                  <input type="radio" name="e_employment" value="retired" <?= ($data['employment'] == 'retired') ? "checked" : ""; ?>> Retired
                </label>
                <label class="btn btn-light">
                  <input type="radio" name="e_employment" value="nri" <?= ($data['employment'] == 'nri') ? "checked" : ""; ?>> NRI
                </label>
                <label class="btn btn-light">
                  <input type="radio" name="e_employment" value="other" <?= ($data['employment'] == 'other') ? "checked" : ""; ?>> Other
                </label>
              </div>
            </div>
          </div>
          <div class="mb-3 mt-0 col-md-6">
            <label for="bm-title">Designation</label>
            <input class="form-control" id="e_designation" type="text" value="<?= $data['designation']; ?>">
          </div>
          <div class="mb-3 mt-0 col-md-6">
            <label for="bm-title">Department</label>
            <input class="form-control" id="e_department" type="text" value="<?= $data['department']; ?>">
          </div>
          <div class="mb-3 mt-0 col-md-12">
            <label class="col col-form-label">Property type</label>
            <div class="col-lg-12">
              <div class="element-type grp-btns" data-bs-toggle="buttons">
                <label class="btn btn-light">
                  <input type="radio" name="e_property_type" value="bungalow" <?= ($data['property_type'] == 'bungalow') ? "checked" : ""; ?>> Bungalow
                </label>
                <label class="btn btn-light">
                  <input type="radio" name="e_property_type" value="flat" <?= ($data['property_type'] == 'flat') ? "checked" : ""; ?>> Flat
                </label>
                <label class="btn btn-light">
                  <input type="radio" name="e_property_type" value="duplex" <?= ($data['property_type'] == 'duplex') ? "checked" : ""; ?>> Duplex
                </label>
                <label class="btn btn-light">
                  <input type="radio" name="e_property_type" value="shop" <?= ($data['property_type'] == 'shop') ? "checked" : ""; ?>> Shop
                </label>
                <label class="btn btn-light">
                  <input type="radio" name="e_property_type" value="office" <?= ($data['property_type'] == 'office') ? "checked" : ""; ?>> Office
                </label>
              </div>
            </div>
          </div>
          <div class="mb-3 mt-0 col-md-12">
            <label class="col col-form-label">Requirement</label>
            <div class="col-lg-12">
              <div class="element-type grp-btns" data-bs-toggle="buttons">
                <label class="btn btn-light">
                  <input type="radio" name="e_requirement" value="1" <?= ($data['requirement'] == '1') ? "checked" : ""; ?>> 1 BHK
                </label>
                <label class="btn btn-light">
                  <input type="radio" name="e_requirement" value="2" <?= ($data['requirement'] == '2') ? "checked" : ""; ?>> 2 BHK
                </label>
                <label class="btn btn-light">
                  <input type="radio" name="e_requirement" value="3" <?= ($data['requirement'] == '3') ? "checked" : ""; ?>> 3 BHK
                </label>
                <label class="btn btn-light">
                  <input type="radio" name="e_requirement" value="4" <?= ($data['requirement'] == '4') ? "checked" : ""; ?>> 4 BHK
                </label>
                <label class="btn btn-light">
                  <input type="radio" name="e_requirement" value="5" <?= ($data['requirement'] == '5') ? "checked" : ""; ?>> 5 BHK
                </label>
                <label class="btn btn-light">
                  <input type="radio" name="e_requirement" value="6" <?= ($data['requirement'] == '6') ? "checked" : ""; ?>> 6 BHK
                </label>
              </div>
            </div>
          </div>
          <div class="mb-3 mt-0 col-md-12">
            <label class="form-label">Space Requirement</label>
            <div class="input-group">
              <input class="form-control" id="e_space_requirement" type="text" value="<?= $data['space_requirement']; ?>"><span class="input-group-text">SQ. FT.</span>
            </div>
          </div>
          <div class="mb-3 mt-0 col-md-12">
            <label class="col col-form-label">Budget(In Lakhs)</label>
            <div class="col-lg-12">
              <div class="element-type grp-btns" data-bs-toggle="buttons">
                <label class="btn btn-light">
                  <input type="radio" name="e_budget" value="10 to 20" <?= ($data['budget'] == '10 to 20') ? "checked" : ""; ?>> 10 to 20
                </label>
                <label class="btn btn-light">
                  <input type="radio" name="e_budget" value="21 to 35" <?= ($data['budget'] == '21 to 35') ? "checked" : ""; ?>> 21 to 35
                </label>
                <label class="btn btn-light">
                  <input type="radio" name="e_budget" value="36 to 50" <?= ($data['budget'] == '36 to 50') ? "checked" : ""; ?>> 36 to 50
                </label>
                <label class="btn btn-light">
                  <input type="radio" name="e_budget" value="51 to 70" <?= ($data['budget'] == '51 to 70') ? "checked" : ""; ?>> 51 to 70
                </label>
                <label class="btn btn-light">
                  <input type="radio" name="e_budget" value="71 to 90" <?= ($data['budget'] == '71 to 90') ? "checked" : ""; ?>> 70 to 90
                </label>
                <label class="btn btn-light">
                  <input type="radio" name="e_budget" value="91 above" <?= ($data['budget'] == '91 above') ? "checked" : ""; ?>> 91 & above
                </label>
              </div>
            </div>
          </div>
          <div class="mb-3 mt-0 col-md-12">
            <label class="col col-form-label">Utility Purpose</label>
            <div class="col-lg-12">
              <div class="element-type grp-btns" data-bs-toggle="buttons">
                <label class="btn btn-light">
                  <input type="radio" name="e_utility_purpose" value="Personal" <?= ($data['utility_purpose'] == 'Personal') ? "checked" : ""; ?>>Personal
                </label>
                <label class="btn btn-light">
                  <input type="radio" name="e_utility_purpose" value="Office" <?= ($data['utility_purpose'] == 'Office') ? "checked" : ""; ?>> Office
                </label>
                <label class="btn btn-light">
                  <input type="radio" name="e_utility_purpose" value="Investment" <?= ($data['utility_purpose'] == 'Investment') ? "checked" : ""; ?>> Investment
                </label>
              </div>
            </div>
          </div>
          <div class="mb-3 mt-0 col-md-12">
            <label class="col col-form-label">Do you wish to go for home loan?</label>
            <div class="col-lg-12">
              <div class="element-type grp-btns" data-bs-toggle="buttons">
                <label class="btn btn-light">
                  <input type="radio" name="e_wish_home_loan" value="Yes" <?= ($data['wish_home_loan'] == 'Yes') ? "checked" : ""; ?>>Yes
                </label>
                <label class="btn btn-light">
                  <input type="radio" name="e_wish_home_loan" value="No" <?= ($data['wish_home_loan'] == 'No') ? "checked" : ""; ?>> No
                </label>
              </div>
            </div>
          </div>
          <div class="mb-3 mt-0 col-md-12">
            <label class="col col-form-label">Source of Loan?</label>
            <div class="col-lg-12">
              <div class="element-type grp-btns" data-bs-toggle="buttons">
                <label class="btn btn-light">
                  <input type="radio" name="e_source_of_loan" value="Nationalize" <?= ($data['source_of_loan'] == 'Nationalize') ? "checked" : ""; ?>>Nationalize
                </label>
                <label class="btn btn-light">
                  <input type="radio" name="e_source_of_loan" value="Private" <?= ($data['source_of_loan'] == 'Private') ? "checked" : ""; ?>> Private
                </label>
                <label class="btn btn-light">
                  <input type="radio" name="e_source_of_loan" value="NBFC" <?= ($data['source_of_loan'] == 'NBFC') ? "checked" : ""; ?>> NBFC
                </label>
              </div>
            </div>
          </div>
          <div class="mb-3 mt-0 col-md-12">
            <label class="col col-form-label">How did you come to know about us?</label>
            <div class="col-lg-12">
              <div class="element-type grp-btns" data-bs-toggle="buttons">
                <label class="btn btn-light">
                  <input type="radio" name="e_reference" value="Newspaper" <?= ($data['reference'] == 'Newspaper') ? "checked" : ""; ?>>Newspaper
                </label>
                <label class="btn btn-light">
                  <input type="radio" name="e_reference" value="Hoarding" <?= ($data['reference'] == 'Hoarding') ? "checked" : ""; ?>> Hoarding
                </label>
                <label class="btn btn-light">
                  <input type="radio" name="e_reference" value="Road Kiosk" <?= ($data['reference'] == 'Road Kiosk') ? "checked" : ""; ?>> Road Kiosk
                </label>
                <label class="btn btn-light">
                  <input type="radio" name="e_reference" value="Passing By" <?= ($data['reference'] == 'Passing By') ? "checked" : ""; ?>> Passing By
                </label>
                <label class="btn btn-light">
                  <input type="radio" name="e_reference" value="Website" <?= ($data['reference'] == 'Website') ? "checked" : ""; ?>> Website
                </label>
                <label class="btn btn-light">
                  <input type="radio" name="e_reference" value="SMS/Email" <?= ($data['reference'] == 'SMS/Email') ? "checked" : ""; ?>> SMS/Email
                </label>
                <label class="btn btn-light">
                  <input type="radio" name="e_reference" value="Expo" <?= ($data['reference'] == 'Expo') ? "checked" : ""; ?>> Expo
                </label>
                <label class="btn btn-light">
                  <input type="radio" name="e_reference" value="Social Media" <?= ($data['reference'] == 'Social Media') ? "checked" : ""; ?>> Social Media
                </label>
                <label class="btn btn-light">
                  <input type="radio" name="e_reference" value="Friends/Relatives" <?= ($data['reference'] == 'Friends/Relatives') ? "checked" : ""; ?>> Friends & Relatives
                </label>
                <label class="btn btn-light">
                  <input type="radio" name="e_reference" value="Agency/Broker" <?= ($data['reference'] == 'Agency/Broker') ? "checked" : ""; ?>> Agency/Broker
                </label>
                <label class="btn btn-light">
                  <input type="radio" name="e_reference" value="TV/Cabel" <?= ($data['reference'] == 'TV/Cabel') ? "checked" : ""; ?>> TV/Cabel
                </label>
                <label class="btn btn-light">
                  <input type="radio" name="e_reference" value="Other Site Reference" <?= ($data['reference'] == 'Other Site Reference') ? "checked" : ""; ?>> Other Site Reference
                </label>

              </div>
            </div>
          </div>
          <div class="mb-3 mt-0 col-md-6">
            <label for="bm-title">Name & No. of Friends/Relatives/Agency/Broker</label>
            <input class="form-control" id="e_broker_detail" type="text" value="<?= $data['broker_detail']; ?>">
          </div>
          <div class="mb-3 mt-0 col-md-6">
            <label for="bm-title">Date</label>
            <input class="form-control" id="e_date" type="date" value="<?= $data['date']; ?>" max="<?= date("Y-m-d"); ?>">
          </div>
        </div>
        <input type="hidden" id="e_id" value="<?= $data['id']; ?>">
        <button class="btn btn-secondary" type="submit">Save</button>
        <button class="btn btn-primary" type="button" data-bs-dismiss="modal">Cancel</button>
      </form>
    </div>
  </div>
</div>
<script>
  $("#edit-inquiry-form").submit(function(e){
  e.preventDefault();
  disableButton();
  $.ajax({
      url: "<?php echo base_url('inquiry/updateInquiry'); ?>",
      method: "POST",
      data: {
          name:$('#e_name').val(),
          project_id:$('#e_project_id').val(),
          user_id:$('#e_user_id').val(),
          residential_address:$('#e_residential_address').val(),
          pincode:$('#pincode').val(),
          work_address:$('#e_work_address').val(),
          ccode:$('#ccode').val(),
          contact:$('#e_contact').val(),
          email:$('#e_email').val(),
          employment:$("input[name='e_employment']:checked").val(),
          designation:$('#e_designation').val(),
          department:$('#e_department').val(),
          property_type:$("input[name='e_property_type']:checked").val(),
          requirement:$("input[name='e_requirement']:checked").val(),
          space_requirement:$('#e_space_requirement').val(),
          budget:$("input[name='e_budget']:checked").val(),
          utility_purpose:$("input[name='e_utility_purpose']:checked").val(),
          wish_home_loan:$("input[name='e_wish_home_loan']:checked").val(),
          source_of_loan:$("input[name='e_source_of_loan']:checked").val(),
          reference	:$("input[name='e_reference']:checked").val(),
          broker_detail:$('#e_broker_detail').val(),
          date:$('#e_date').val(),
          id:$('#e_id').val(),
      },
      success:function(res){
        $('#editInquiryModal').modal('toggle'); 
        $('#tb').html(res);
      }
  });
});
</script>