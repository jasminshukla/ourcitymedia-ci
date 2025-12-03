<div class="modal-dialog modal-lg" role="document">
  <div class="modal-content">
    <div class="modal-header">
      <h5 class="modal-title" id="exampleModalLabel">Edit Project</h5>
      <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
    </div>
    <div class="modal-body">
      <form class="form-bookmark" id="edit-booking-form">
        <div class="row g-2">
          <div class="mb-3 mt-0 col-md-6">
            <label for="bm-title">Email <span class="text-danger">*</span></label>
            <input class="form-control" id="e_email" type="email" required="" value="<?= $data['email']; ?>">
          </div>
          <div class="mb-3 mt-0 col-md-6">
            <label for="bm-title">Booking Form Fillup by <span class="text-danger">*</span></label>
            <select id="e_user_id" class="form-control" required <?php if($this->session->userdata('usertype') == 'staff'){ echo 'disabled';} ?>>
              <option value="">Select</option>
              <?php foreach($staff as $s){ ?>
                <option value="<?= $s['id'];?>" <?= ($data['user_id'] == $s['id']) ? "selected" : ""; ?>><?= $s['firstname'].' '.$s['lastname']; ?></option>
              <?php } ?>
            </select>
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
            <label for="bm-title">Type of property <span class="text-danger">*</span></label>
            <select id="e_property_type_id" class="form-control" required>
              <option value="">Select</option>
              <?php foreach($properties as $property){ ?>
                <option value="<?= $property['id'];?>" <?= ($data['property_type_id'] == $property['id']) ? "selected" : ""; ?>><?= $property['name']; ?></option>
              <?php } ?>
            </select>
          </div>
          <div class="mb-3 mt-0 col-md-6">
            <label for="bm-title">Unit type</label>
            <select id="e_unit_type_id" class="form-control">
              <option value="">Select</option>
              <?php foreach($units as $unit){ ?>
                <option value="<?= $unit['id'];?>" <?= ($data['unit_type_id'] == $unit['id']) ? "selected" : ""; ?>><?= $unit['name']; ?></option>
              <?php } ?>
            </select>
          </div>
          <div class="mb-3 mt-0 col-md-6">
            <label for="bm-title">Unit No. <span class="text-danger">*</span></label>
            <input class="form-control" id="e_unit_no" type="number" required="" value="<?= $data['unit_no']; ?>">
          </div>
          <div class="mb-3 mt-0 col-md-6">
            <label for="bm-title">Inquiry Date</label>
            <input class="form-control" id="e_inquiry_date" type="date" value="<?= $data['inquiry_date']; ?>" max="<?= date("Y-m-d"); ?>">
          </div>
          <div class="mb-3 mt-0 col-md-6">
            <label for="bm-title">Booking Date <span class="text-danger">*</span></label>
            <input class="form-control" id="e_booking_date" type="date" required="" value="<?= $data['booking_date']; ?>" max="<?= date("Y-m-d"); ?>">
          </div>
          <div class="mb-3 mt-0 col-md-12">
            <label for="bm-title">Surname <span class="text-danger">*</span></label>
            <input class="form-control" id="e_surname" type="text" required="" value="<?= $data['surname']; ?>">
          </div>
          <div class="mt-0 col-md-12">
            <p id="cerror"></p>
          </div>
          <div class="mb-3 mt-0 col-md-12">
            <label for="bm-title">Customer Name <span class="text-danger">*</span> (Please don't write "Kumar" "Singh" "Sing" "Sinh" "Ben" "Bhai")</label>
            <input class="form-control" id="e_customer_name" type="text" required="" value="<?= $data['customer_name']; ?>">
          </div>
          <div class="mb-3 mt-0 col-md-12">
            <label for="bm-title">Mobile Number <span class="text-danger">*</span> (Please enter 10 Digit contact number, use 2nd contact for other contry number)</label>
            <input class="form-control" id="e_customer_mobile1" type="text" required="" value="<?= $data['customer_mobile1']; ?>">
          </div>
          <div class="mb-3 mt-0 col-md-12">
            <label for="bm-title">2nd Contact Number (Write only Non-Indian number or landline number)</label>
            <input class="form-control" id="e_customer_mobile2" type="text" value="<?= $data['customer_mobile2']; ?>">
          </div>
          <div class="mb-3 mt-0 col-md-6">
            <label>Email ID</label>
            <input class="form-control" id="e_customer_email" type="email" value="<?= $data['customer_email']; ?>">
          </div>
          <div class="mb-3 mt-0 col-md-6">
            <label>Birthdate <span class="text-danger">*</span></label>
            <input class="form-control" id="e_customer_dob" type="date" required value="<?= $data['customer_dob']; ?>" max="<?= date("Y-m-d"); ?>">
          </div>
          <div class="mt-0 col-md-12">
            <p id="perror"></p>
          </div>
          <div class="mb-3 mt-0 col-md-6">
            <label for="bm-title">2nd Person Name</label>
            <input class="form-control" id="e_person_name" type="text" value="<?= $data['person_name']; ?>">
          </div>
          <div class="mb-3 mt-0 col-md-6">
            <label for="bm-title">2nd Person Mobile Number</label>
            <input class="form-control" id="e_person_mobile" type="number" value="<?= $data['person_mobile']; ?>">
          </div>
          <div class="mb-3 mt-0 col-md-12">
            <label for="bm-title">Birthdate (2nd Person)</label>
            <input class="form-control" id="e_person_dob" type="date" value="<?= $data['person_dob']; ?>" max="<?= date("Y-m-d"); ?>">
          </div>
          <div class="mb-3 mt-0 col-md-6">
            <label>Anniversary Date</label>
            <input class="form-control" id="e_anniversary_date" type="date" value="<?= $data['anniversary_date']; ?>" max="<?= date("Y-m-d"); ?>">
          </div>
          <div class="mb-3 mt-0 col-md-6">
            <label>Remark</label>
            <input class="form-control" id="e_remark" type="text" value="<?= $data['remark']; ?>">
          </div>
          <div class="mb-3 mt-0 col-md-12">
            <label>Referred By (If booking done via referral by other site then enter name of site and person name)</label>
            <input class="form-control" id="e_referred_by" type="text" value="<?= $data['referred_by']; ?>">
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
  $("#edit-booking-form").submit(function(e){
  e.preventDefault();
  disableButton();
  if ($('#customer_name').val().indexOf("bhai") >= 0 || $('#customer_name').val().indexOf("ben") >= 0){
    $('#customer_name').focus();
    $('#cerror').html('<span class="text-danger">"bhai" and "ben" words are restricted!!</span>');
    return false;
  }
  else if ($('#person_name').val().indexOf("bhai") >= 0 || $('#person_name').val().indexOf("ben") >= 0){
    $('#person_name').focus();
    $('#perror').html('<span class="text-danger">"bhai" and "ben" words are restricted!!</span>');
    return false;
  }
  $.ajax({
      url: "<?php echo base_url('booking/updateBooking'); ?>",
      method: "POST",
      data: {
        user_id:$('#e_user_id').val(),
        project_id:$('#e_project_id').val(),
        property_type_id:$('#e_property_type_id').val(),
        unit_type_id:$('#e_unit_type_id').val(),
        unit_no:$('#e_unit_no').val(),
        inquiry_date:$('#e_inquiry_date').val(),
        booking_date:$('#e_booking_date').val(),
        email:$('#e_email').val(),
        surname:$('#e_surname').val(),
        customer_name:$('#e_customer_name').val(),
        customer_mobile1:$('#e_customer_mobile1').val(),
        customer_mobile2:$('#e_customer_mobile2').val(),
        customer_email:$('#e_customer_email').val(),
        customer_dob:$('#e_customer_dob').val(),
        person_name:$('#e_person_name').val(),
        person_mobile:$('#e_person_mobile').val(),
        person_dob:$('#e_person_dob').val(),
        anniversary_date:$('#e_anniversary_date').val(),
        remark:$('#e_remark').val(),
        referred_by:$('#e_referred_by').val(),
        id:$('#e_id').val(),
      },
      success:function(res){
        $('#editBookingModal').modal('toggle'); 
        $('#tb').html(res);
      }
  });
});
</script>