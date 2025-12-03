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
                  <div class="col-sm-6 text-right">
                    <button class="btn btn-success rounded add-btn" type="button" onclick="addAdvertiser()"><i class="fa fa-plus"></i> Add <?= $title; ?></button>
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
        <div class="modal fade modal-bookmark" id="addAdvertiserModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add <?= $title; ?></h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <form class="form-bookmark" id="add-advertiser-form">
                  <div class="row g-2">
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Name</label>
                      <input class="form-control" id="name" type="text" required="">
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Email</label>
                      <input class="form-control" id="email" type="email" required="">
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Country Code</label>
                        <select class="form-control select2" name="ccode"  id="ccode" required>
                            <option value="">Select</option>
                            <?php foreach (getCountryWithPhoneCode() as $ccodekey => $ccodevalue): ?>
                                <option data-atr="<?= $ccodevalue['code'].' +'.$ccodevalue['phone']?>" data-ctr="<?= $ccodevalue['name'].' (+'.$ccodevalue['phone'].')' ?>" value="<?= $ccodevalue['phone'] ?>"><?= $ccodevalue['name'].' (+'.$ccodevalue['phone'].')' ?></option>
                            <?php endforeach ?>   
                        </select>
                      </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Mobile</label>
                      <input name="mobile"  id="mobile" class="form-control" type="number" placeholder="Mobile number" required>
                    </div>
                    <div class="mb-3 mt-0 col-md-12">
                      <label>Address</label>
                      <textarea class="form-control" id="address" required=""></textarea>
                    </div>
                    <div class="mb-3 mt-0 col-md-12">
                      <label for="bm-title">Pincode</label>
                      <input class="form-control" id="pincode" type="text" pattern="^[1-9][0-9]{5}$" title="minimum 6 digits are allowed" maxlength="6" >
                    </div>
                    <div class="mb-3 mt-0 col-md-4">
                      <label for="bm-title">Country</label>
                      <select name="country" class="form-control" id="country" onchange="fetch_state(this.value)">
                          <option value="">Select Country</option>
                          <?php foreach($countries as $country){ ?>
                            <option value="<?= $country['id']; ?>"><?= $country['name']; ?></option>
                          <?php } ?>
                      </select>                   
                    </div>
                    <div class="mb-3 mt-0 col-md-4">
                      <label for="bm-title">State</label>
                      <select name="state" class="state form-control" id="state" onchange="fetch_city(this.value)">
                      </select>                    
                    </div>
                    <div class="mb-3 mt-0 col-md-4">
                      <label for="bm-title">City</label>
                      <select name="city" class="city form-control" id="city">
                      </select>                 
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Company Name</label>
                      <input class="form-control" id="company_name" type="text">
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">GST No.</label>
                      <input class="form-control" id="gst_no" type="number">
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
        <div class="modal fade modal-bookmark" id="editAdvertiserModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        </div>

<script>
    function addAdvertiser()
  {
    $('#addAdvertiserModal').modal('toggle'); 
    $('#add-advertiser-form')[0].reset();
    $('#city').find('option:not(:first)').remove();
    $('#state').find('option:not(:first)').remove();
  }
$(document).ready(function(){
  $('#addAdvertiserModal').modal({
           backdrop: 'static',
           keyboard: false
    })
  $.ajax({
      url: "<?= base_url('advertiser/viewAdvertiser'); ?>",
      method: "POST",
      data: '',
      success:function(res){
          $('#tb').html(res);
      }
  });
});
$("#add-advertiser-form").submit(function(e){
  e.preventDefault();
  disableButton();
  $.ajax({
      url: "<?php echo base_url('advertiser/addAdvertiser'); ?>",
      method: "POST",
      data: {
          name:$('#name').val(),
          email:$('#email').val(),
          mobile: '+'+$('#ccode').val()+' '+$('#mobile').val(),
          address:$('#address').val(),
          pincode:$('#pincode').val(),
          city:$('#city').val(),
          state:$('#state').val(),
          country:$('#country').val(),
          company_name:$('#company_name').val(),
          gst_no:$('#gst_no').val(),
      },
      success:function(res){
        enableButton();
        $('#addAdvertiserModal').modal('toggle'); 
        $('#add-advertiser-form')[0].reset();
        $('#tb').html(res);
      }
  });  
});
function editAdvertiser(id)
{
  $.ajax({
      url: "<?= base_url('advertiser/editAdvertiser'); ?>",
      method: "POST",
      data: {
          id:id
      },
      success:function(res){
        $('#editAdvertiserModal').html(res); 
        $('#editAdvertiserModal').modal('toggle'); 
      }
  });
};
function fetch_state(country_id,state_id) {
    $.ajax({
      url: "<?= base_url('dashboard/fetch_state'); ?>",
      method: "POST",
      data: {
        country_id: country_id,
        state_id: state_id
      },
      success: function(data) {
        if(state_id == null)
        {
          $(".state").html(data);
        }
        else
        {
          $("#e_state").html(data);
        }
      },
    });
  }
  function fetch_city(state_id,city_id) {
    $.ajax({
      url: "<?= base_url('dashboard/fetch_city'); ?>",
      method: "POST",
      data: {
        state_id: state_id,
        city_id: city_id
      },
      success: function(data) {
        if(city_id == null)
        {
          $(".city").html(data);
        }
        else
        {
          $("#e_city").html(data);
        }
      },
    });
  }


</script>