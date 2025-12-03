        <div class="page-body">
          <div class="container-fluid">
            <div class="page-title">
              <div class="row">
                <div class="col-6">
                  <h3>Vendor Branch</h3>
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
                    <h5>Vendor Branch</h5>
                  </div>
                  <div class="col-sm-6 text-right">
                    <button class="btn btn-success rounded add-btn" type="button" onclick="addVendorBranch()"><i class="fa fa-plus"></i> Add Vendor Branch</button>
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
        <div class="modal fade modal-bookmark" id="addVendorBranchModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add Vendor Branch</h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <form class="form-bookmark" id="add-vendor-branch-form">
                  <div class="row g-2">
                    <div class="mb-3 mt-0 col-md-12">
                      <label for="bm-title">Vendor <span class="text-danger">*</span></label>
                        <select name="vendor_id" class="form-control" id="vendor_id"
                        <?php if($this->session->userdata('usertype') == 'vendor'){ echo 'disabled';} ?>
                        required
                        >
                            <option value="">Select</option>
                            <?php foreach($vendors as $vendor){ ?>
                              <option value="<?= $vendor['id']; ?>" 
                              <?php if($this->session->userdata('usertype') == 'vendor'){ echo ($this->session->userdata('id') == $vendor['id']) ? "selected" : "";} ?>
                              ><?= $vendor['name']; ?></option>
                            <?php } ?>
                        </select>                     
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Branch Name <span class="text-danger">*</span></label>
                      <input class="form-control" id="name" type="text" required="">
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Branch Pincode <span class="text-danger">*</span></label>
                      <input class="form-control" id="pincode" name="pincode" type="text" pattern="^[1-9][0-9]{5}$" title="minimum 6 digits are allowed" maxlength="6">
                    </div>
                    <div class="mb-3 mt-0 col-md-4">
                      <label for="bm-title">Branch Country <span class="text-danger">*</span></label>
                      <select name="country" class="form-control" id="country" onchange="fetch_state(this.value)" required>
                          <option value="">Select Country</option>
                          <?php foreach($countries as $country){ ?>
                            <option value="<?= $country['id']; ?>" required><?= $country['name']; ?></option>
                          <?php } ?>
                      </select>                   
                    </div>
                    <div class="mb-3 mt-0 col-md-4">
                      <label for="bm-title">Branch State <span class="text-danger">*</span></label>
                      <select name="state" class="state form-control" id="state" onchange="fetch_city(this.value)" required>
                      </select>                    
                    </div>
                    <div class="mb-3 mt-0 col-md-4">
                      <label for="bm-title">Branch City <span class="text-danger">*</span></label>
                      <select name="city" class="city form-control" id="city" required>
                      </select>                 
                    </div>
                    <div class="mb-3 mt-0 col-md-12">
                      <label for="bm-title">Branch Address</label>
                      <textarea class="form-control" id="address" name="address"></textarea>
                    </div>
                    
                  </div>
                  <button class="btn btn-secondary" type="submit">Add</button>
                  <button class="btn btn-primary" type="button" data-bs-dismiss="modal">Cancel</button>
                </form>
              </div>
            </div>
          </div>
        </div>

        <!-- Modal -->
        <div class="modal fade modal-bookmark" id="editVendorBranchModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
  <div class="modal-content">
    <div class="modal-header">
      <h5 class="modal-title" id="exampleModalLabel">Edit Vendor Branch</h5>
      <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
    </div>
    <div class="modal-body">
      <form class="form-bookmark" id="edit-vendor-branch-form">
        <div class="row g-2">
            <div class="mb-3 mt-0 col-md-12">
              <label for="bm-title">Vendor <span class="text-danger">*</span></label>
                <select name="vendor_id" class="form-control" id="e_vendor_id"
                <?php if($this->session->userdata('usertype') == 'vendor'){ echo 'disabled';} ?>
                        required
                >
                    <option value="">Select</option>
                    <?php foreach($vendors as $vendor){ ?>
                      <option value="<?= $vendor['id']; ?>"><?= $vendor['name']; ?></option>
                    <?php } ?>
                </select>                     
            </div>
            <div class="mb-3 mt-0 col-md-6">
              <label for="bm-title">Branch Name <span class="text-danger">*</span></label>
              <input class="form-control" id="e_name" type="text" required="">
            </div>
            <div class="mb-3 mt-0 col-md-6">
              <label for="bm-title">Branch Pincode <span class="text-danger">*</span></label>
              <input class="form-control" id="e_pincode" name="pincode" type="text" pattern="^[1-9][0-9]{5}$" title="minimum 6 digits are allowed" maxlength="6">
            </div>
            <div class="mb-3 mt-0 col-md-4">
              <label for="bm-title">Branch Country <span class="text-danger">*</span></label>
                <select name="country" class="form-control" id="e_country" onchange="fetch_state(this.value)" required>
                    <option value="">Select Country</option>
                    <?php foreach($countries as $country){ ?>
                      <option value="<?= $country['id']; ?>" required><?= $country['name']; ?></option>
                    <?php } ?>
                </select>                     
            </div>
            <div class="mb-3 mt-0 col-md-4">
              <label for="bm-title">Branch State <span class="text-danger">*</span></label>
              <select name="state" class="state form-control" id="e_state" onchange="fetch_city(this.value)" required>
                  <option value="">Select State</option>
              </select>                    
            </div>
            <div class="mb-3 mt-0 col-md-4">
              <label for="bm-title">Branch City <span class="text-danger">*</span></label>
              <select name="city" class="city form-control" id="e_city" required>
                  <option value="">Select City</option>
              </select>                 
            </div>
            <div class="mb-3 mt-0 col-md-12">
              <label for="bm-title">Branch Address</label>
              <textarea class="form-control" id="e_address" name="address"></textarea>
            </div>
        </div>
        <input type="hidden" id="e_id">
        <button class="btn btn-secondary" type="submit">Update</button>
        <button class="btn btn-primary" type="button" data-bs-dismiss="modal">Cancel</button>
    </form>
    </div>
  </div>
</div>
        </div>

<script>
  function addVendorBranch()
  {
    $('#addVendorBranchModal').modal('toggle'); 
    $('#add-vendor-branch-form')[0].reset();
    $('#city').find('option:not(:first)').remove();
    $('#state').find('option:not(:first)').remove();
  }
$(document).ready(function(){
  $('#addVendorBranchModal').modal({
           backdrop: 'static',
           keyboard: false
    })
    $('#editVendorBranchModal').modal({
           backdrop: 'static',
           keyboard: false
    })
  $.ajax({
      url: "<?= base_url('vendor_c/viewVendorBranch'); ?>",
      method: "POST",
      data: '',
      success:function(res){
          $('#tb').html(res);
      }
  });
});


$("#add-vendor-branch-form").submit(function(e){
  e.preventDefault();
  disableButton();
  $.ajax({
      url: "<?= base_url('vendor_c/addVendorBranch'); ?>",
      method: "POST",
      data: {
          vendor_id:$('#vendor_id').val(),
          name:$('#name').val(),
         pincode:$('#pincode').val(),
         address:$('#address').val(),
         country	:$('#country').val(),
         state:$('#state').val(),
         city:$('#city').val(),
            
      },
      dataType:'json',
      success:function(res){
        enableButton();
        if(res.return)
        {
          $('#addVendorBranchModal').modal('toggle'); 
          $('#add-vendor-branch-form')[0].reset();
          $('#tb').load('<?= base_url('vendor_c/viewVendorBranch'); ?>');
          toastr.success(res.msg);
        }
        else
        {
          toastr.error(res.msg);
        }
      }
  });
})
function editVendorBranch(id)
{
  $.ajax({
      url: "<?= base_url('vendor_c/editVendorBranch'); ?>",
      method: "POST",
        dataType: 'json',
      data: {
          id:id
      },
      success:function(res){
          fetch_state(res.country,res.state);
          fetch_city(res.state,res.city);
          $("#e_id").val(res.id);
          $("#e_vendor_id option[value='"+res.vendor_id+"']").attr("selected", "selected");
          $("#e_name").val(res.name);
          $("#e_pincode").val(res.pincode);
          $("#e_address").val(res.address);
          $("#e_country option[value='"+res.country+"']").attr("selected", "selected");
      }
  });
};
$("#edit-vendor-branch-form").submit(function(e){
  e.preventDefault();
  disableButton();
  $.ajax({
      url: "<?php echo base_url('vendor_c/updateVendorBranch'); ?>",
      method: "POST",
      data: {
          vendor_id:$('#e_vendor_id').val(),
          name:$('#e_name').val(),
          country	:$('#e_country').val(),
          state:$('#e_state').val(),
          city:$('#e_city').val(),
          pincode:$('#e_pincode').val(),
          address:$('#e_address').val(),
          id:$('#e_id').val(),
      },
      dataType:'json',
      success:function(res){
        enableButton();
        if(res.return)
        {
          $('#editVendorBranchModal').modal('toggle'); 
          $('#tb').load('<?= base_url('vendor_c/viewVendorBranch'); ?>');
          toastr.success(res.msg);
        }
        else
        {
          toastr.error(res.msg);
        }
      }
  });
})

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