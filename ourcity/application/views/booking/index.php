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
          <button class="btn btn-success rounded " type="button" data-bs-toggle="modal" data-bs-target="#addBookingModal" data-bs-original-title="Add <?= $title; ?>"><i class="fa fa-plus"></i> Add <?= $title; ?></button>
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
<div class="modal fade modal-bookmark" id="addBookingModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
<div class="modal-dialog modal-lg" role="document">
  <div class="modal-content">
    <div class="modal-header">
      <h5 class="modal-title" id="exampleModalLabel">Add <?= $title; ?></h5>
      <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
    </div>
    <div class="modal-body">
      <form class="form-bookmark" id="add-booking-form">
        <div class="row g-2">
          <div class="mb-3 mt-0 col-md-6">
            <label for="bm-title">Email <span class="text-danger">*</span></label>
            <input class="form-control" id="email" type="email" required="">
          </div>
          <div class="mb-3 mt-0 col-md-6">
            <label for="bm-title">Booking Form Fillup by <span class="text-danger">*</span></label>
            <select id="user_id" class="form-control" required <?php if($this->session->userdata('usertype') == 'staff'){ echo 'disabled';} ?>>
              <option value="">Select</option>
              <?php foreach($staff as $s){ ?>
                <option value="<?= $s['id'];?>" <?php if($this->session->userdata('usertype') == 'staff'){ echo ($this->session->userdata('id') == $s['id']) ? "selected" : "";} ?>><?= $s['firstname'].' '.$s['lastname']; ?></option>
              <?php } ?>
            </select>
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
            <label for="bm-title">Type of property <span class="text-danger">*</span></label>
            <select id="property_type_id" class="form-control" required>
              <option value="">Select</option>
              <?php foreach($properties as $property){ ?>
                <option value="<?= $property['id'];?>"><?= $property['name']; ?></option>
              <?php } ?>
            </select>
          </div>
          <div class="mb-3 mt-0 col-md-6">
            <label for="bm-title">Unit type</label>
            <select id="unit_type_id" class="form-control">
              <option value="">Select</option>
              <?php foreach($units as $unit){ ?>
                <option value="<?= $unit['id'];?>"><?= $unit['name']; ?></option>
              <?php } ?>
            </select>
          </div>
          <div class="mb-3 mt-0 col-md-6">
            <label for="bm-title">Unit No. <span class="text-danger">*</span></label>
            <input class="form-control" id="unit_no" type="number" required="">
          </div>
          <div class="mb-3 mt-0 col-md-6">
            <label for="bm-title">Inquiry Date</label>
            <input class="form-control" id="inquiry_date" type="date" max="<?= date("Y-m-d"); ?>">
          </div>
          <div class="mb-3 mt-0 col-md-6">
            <label for="bm-title">Booking Date <span class="text-danger">*</span></label>
            <input class="form-control" id="booking_date" type="date" required="" max="<?= date("Y-m-d"); ?>">
          </div>
          <div class="mb-3 mt-0 col-md-12">
            <label for="bm-title">Surname <span class="text-danger">*</span></label>
            <input class="form-control" id="surname" type="text" required="">
          </div>
          <div class="mt-0 col-md-12 cerror_div" style="display:none">
            <p id="cerror"></p>
          </div>
          <div class="mb-3 mt-0 col-md-12">
            <label for="bm-title">Customer Name <span class="text-danger">*</span> (Please don't write "Kumar" "Singh" "Sing" "Sinh" "Ben" "Bhai")</label>
            <input class="form-control" id="customer_name" type="text" required="">
          </div>
          <div class="mb-3 mt-0 col-md-6">
            <label for="bm-title">Country Code <span class="text-danger">*</span></br></label>
           
            <select class="form-control select1" name="ccode1"  id="ccode1" required style="margin-top: 21px;">
                            <option value="">Country Code</option>
                            <?php foreach (getCountryWithPhoneCode() as $ccodekey => $ccodevalue): ?>
                                <option data-atr="<?= $ccodevalue['code'].' +'.$ccodevalue['phone']?>" data-ctr="<?= $ccodevalue['name'].' (+'.$ccodevalue['phone'].')' ?>" value="<?= $ccodevalue['phone'] ?>" <?php if($ccodevalue['phone'] == '1'){echo 'selected';} ?>><?= $ccodevalue['name'].' (+'.$ccodevalue['phone'].')' ?></option>
                            <?php endforeach ?>   
                        </select>
                        
          </div>
          <div class="mb-3 mt-0 col-md-6">
            <label for="bm-title">Mobile Number <span class="text-danger">*</span> (Please enter 10 Digit contact number, use 2nd contact for other contry number)</label>
            <input class="form-control" id="customer_mobile1" type="text" required="">
          </div>
           <div class="mb-3 mt-0 col-md-6">
            <label for="bm-title">Country Code</label>
           
            <select class="form-control select2" name="ccode2"  id="ccode2" required style="margin-top: 21px;>
                            <option value="">Country Code</option>
                            <?php foreach (getCountryWithPhoneCode() as $ccodekey => $ccodevalue): ?>
                                <option data-atr="<?= $ccodevalue['code'].' +'.$ccodevalue['phone']?>" data-ctr="<?= $ccodevalue['name'].' (+'.$ccodevalue['phone'].')' ?>" value="<?= $ccodevalue['phone'] ?>" <?php if($ccodevalue['phone'] == '1'){echo 'selected';} ?>><?= $ccodevalue['name'].' (+'.$ccodevalue['phone'].')' ?></option>
                            <?php endforeach ?>   
                        </select>
                        
          </div>
          <div class="mb-3 mt-0 col-md-6">
            <label for="bm-title">2nd Contact Number (Write only Non-Indian number or landline number)</label>
            <input class="form-control" id="customer_mobile2" type="text">
          </div>
          <div class="mb-3 mt-0 col-md-6">
            <label>Email ID</label>
            <input class="form-control" id="customer_email" type="email">
          </div>
          <div class="mb-3 mt-0 col-md-6">
            <label>Birthdate <span class="text-danger">*</span></label>
            <input class="form-control" id="customer_dob" type="date" required max="<?= date("Y-m-d"); ?>">
          </div>
          <div class="mt-0 col-md-12 perror_div" style="display:none">
            <p id="perror"></p>
          </div>
          <div class="mb-3 mt-0 col-md-6">
            <label for="bm-title">2nd Person Name</label>
            <input class="form-control" id="person_name" type="text">
          </div>
          <div class="mb-3 mt-0 col-md-6">
            <label for="bm-title">2nd Person Mobile Number</label>
            <input class="form-control" id="person_mobile" type="number">
          </div>
          <div class="mb-3 mt-0 col-md-12">
            <label for="bm-title">Birthdate (2nd Person)</label>
            <input class="form-control" id="person_dob" type="date" max="<?= date("Y-m-d"); ?>">
          </div>
          <div class="mb-3 mt-0 col-md-6">
            <label>Anniversary Date</label>
            <input class="form-control" id="anniversary_date" type="date" max="<?= date("Y-m-d"); ?>">
          </div>
          <div class="mb-3 mt-0 col-md-6">
            <label>Remark</label>
            <input class="form-control" id="remark" type="text">
          </div>
          <div class="mb-3 mt-0 col-md-12">
            <label>Referred By (If booking done via referral by other site then enter name of site and person name)</label>
            <input class="form-control" id="referred_by" type="text">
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
<div class="modal fade modal-bookmark" id="editBookingModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
</div>

<script>
$(document).ready(function(){
$.ajax({
url: "<?= base_url('booking/viewBooking'); ?>",
method: "POST",
data: '',
success:function(res){
$('#tb').html(res);
}
});
});
$("#add-booking-form").submit(function(e){
e.preventDefault();
if ($('#customer_name').val().indexOf("bhai") >= 0 || $('#customer_name').val().indexOf("ben") >= 0){
    $('#customer_name').focus();
    $('.cerror_div').show();
    $('#cerror').html('<span class="text-danger">"bhai" and "ben" words are restricted!!</span>');
    return false;
}
else if ($('#person_name').val().indexOf("bhai") >= 0 || $('#person_name').val().indexOf("ben") >= 0){
  $('#person_name').focus();
  $('.perror_div').show();
  $('#perror').html('<span class="text-danger">"bhai" and "ben" words are restricted!!</span>');
  return false;
}
$.ajax({
url: "<?php echo base_url('booking/addBooking'); ?>",
method: "POST",
data: {
  user_id:$('#user_id').val(),
  project_id:$('#project_id').val(),
  property_type_id:$('#property_type_id').val(),
  unit_type_id:$('#unit_type_id').val(),
  unit_no:$('#unit_no').val(),
  inquiry_date:$('#inquiry_date').val(),
  booking_date:$('#booking_date').val(),
  email:$('#email').val(),
  surname:$('#surname').val(),
  customer_name:$('#customer_name').val(),
  ccode1:$('#ccode1').val(),
  customer_mobile1:$('#customer_mobile1').val(),
  ccode2:$('#ccode2').val(),
  customer_mobile2:$('#customer_mobile2').val(),
  customer_email:$('#customer_email').val(),
  customer_dob:$('#customer_dob').val(),
  person_name:$('#person_name').val(),
  person_mobile:$('#person_mobile').val(),
  person_dob:$('#person_dob').val(),
  anniversary_date:$('#anniversary_date').val(),
  remark:$('#remark').val(),
  referred_by:$('#referred_by').val(),
},
success:function(res){
$('#addBookingModal').modal('toggle'); 
$('#add-booking-form')[0].reset();
$('#tb').html(res);
}
});
});
function editBooking(id)
{
$.ajax({
url: "<?= base_url('booking/editBooking'); ?>",
method: "POST",
data: {
id:id
},
success:function(res){
$('#editBookingModal').html(res); 
$('#editBookingModal').modal('toggle'); 
}
});
};
function deleteBooking(id)
{
if (confirm('Are you sure?') == true) {
$.ajax({
url: "<?= base_url('booking/deleteBooking'); ?>",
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