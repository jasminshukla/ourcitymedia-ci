        <div class="page-body">
          <div class="container-fluid">
            <div class="page-title">
              <div class="row">
                <div class="col-6">
                  <h3>Subscription Plans</h3>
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
                    <h5>Subscription Plans</h5>
                  </div>
                  <div class="col-sm-6 text-right">
                    <button class="btn btn-success rounded add-btn" type="button" onclick="addSubscriptionPlan()"><i class="fa fa-plus"></i> Add Subscription Plan</button>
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
        </div>
        <!-- Modal -->
        <div class="modal fade modal-bookmark" id="addSubscriptionPlanModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add Subscription Plan</h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <form class="form-bookmark" id="add-subscription-plan-form">
                  <div class="row g-2">
                    <div class="mt-0 col-md-12">
                      <p id="error"></p>
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Plan Name <span class="text-danger">*</span></label>
                      <input class="form-control" id="name" type="text" required="">
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title">Vendor <span class="text-danger">*</span></label>
                        <select name="vendor_id" class="form-control" id="vendor_id"
                        <?php if($this->session->userdata('usertype') == 'vendor'){ echo 'disabled';} ?>
                        required>
                            <option value="">Select</option>
                            <?php foreach($vendors as $vendor){ ?>
                              <option value="<?= $vendor['id']; ?>" 
                              <?php if($this->session->userdata('usertype') == 'vendor'){ echo ($this->session->userdata('id') == $vendor['id']) ? "selected" : "";} ?>
                              ><?= $vendor['name']; ?></option>
                            <?php } ?>
                        </select>                     
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Duration <span class="text-danger">*</span></label>
                      <select name="duration" class="form-control" id="duration" required="">
                          <option value="">Select</option>
                            <?php foreach($durations as $duration){ ?>
                              <option value="<?= $duration['name']; ?>"><?= $duration['name']; ?></option>
                            <?php } ?>
                      </select>                    
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Amount <span class="text-danger">*</span></label>
                      <input class="form-control" id="amount" type="number" required="">
                    </div>
                    <div class="mb-3 mt-0 col-md-12">
                      <label for="bm-title">Description</label>
                      <textarea class="form-control" id="description"></textarea>
                    </div>
                  </div>
                  <button class="btn btn-secondary" type="submit">Add</button>
                  <button class="btn btn-primary" data-bs-dismiss="modal" type="button">Cancel</button>
                </form>
              </div>
            </div>
          </div>
        </div>

        <!-- Modal -->
        <div class="modal fade modal-bookmark" id="editSubscriptionPlanModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Edit Subscription Plan</h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
              <form class="form-bookmark" id="edit-subscription-plan-form">
                  <div class="row g-2">
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Plan Name <span class="text-danger">*</span></label>
                      <input class="form-control" id="e_name" type="text" required="">
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Vendor <span class="text-danger">*</span></label>
                        <select name="vendor_id" class="form-control" id="e_vendor_id"
                        <?php if($this->session->userdata('usertype') == 'vendor'){ echo 'disabled';} ?>
                        required>
                            <option value="">Select</option>
                            <?php foreach($vendors as $vendor){ ?>
                              <option value="<?= $vendor['id']; ?>" ><?= $vendor['name']; ?></option>
                            <?php } ?>
                        </select>                     
                      </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Duration <span class="text-danger">*</span></label>
                      <select name="duration" class="form-control" id="e_duration" required="">
                          <option value="">Select</option>
                          <?php foreach($durations as $duration){ ?>
                              <option value="<?= $duration['name']; ?>"><?= $duration['name']; ?></option>
                          <?php } ?>
                      </select>                    
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Amount <span class="text-danger">*</span></label>
                      <input class="form-control" id="e_amount" type="number" required="">
                    </div>
                    <div class="mb-3 mt-0 col-md-12">
                      <label for="bm-title">Description</label>
                      <textarea class="form-control" id="e_description"></textarea>
                    </div>
                   
                  </div>
                  <input type="hidden" id="e_id">
                  <button class="btn btn-secondary" type="submit">Update</button>
                  <button class="btn btn-primary" data-bs-dismiss="modal" type="button">Cancel</button>
                </form>
              </div>
            </div>
          </div>
        </div>

<script>
  function addSubscriptionPlan()
  {
    $('#addSubscriptionPlanModal').modal('toggle'); 
    $('#add-subscription-plan-form')[0].reset();
  }
$(document).ready(function(){
  $('#addSubscriptionPlanModal').modal({
           backdrop: 'static',
           keyboard: false
    })
    $('#editSubscriptionPlanModal').modal({
           backdrop: 'static',
           keyboard: false
    })
  $.ajax({
      url: "<?= base_url('subscription/viewSubscriptionPlan'); ?>",
      method: "POST",
      data: '',
      success:function(res){
          $('#tb').html(res);
      }
  });
});

$("#add-subscription-plan-form").submit(function(e){
  e.preventDefault();
  disableButton();
  $.ajax({
      url: "<?php echo base_url('Subscription/addSubscriptionPlan'); ?>",
      method: "POST",
      data: {
        vendor_id:$('#vendor_id').val(),
        name:$('#name').val(),
        duration:$('#duration').val(),
        amount:$('#amount').val(),
        description:$('#description').val(),
      },
      dataType: 'json',
      success:function(res){
        enableButton();
        if(res.return)
        {
          $('#addSubscriptionPlanModal').modal('toggle'); 
          $('#add-subscription-plan-form')[0].reset();
          $("#tb").load("<?= base_url('subscription/viewSubscriptionPlan/') ?>")
          toastr.success(res.msg);
        }
        else
        {
          toastr.error(res.msg);
        }
      }
  });
});
function editSubscriptionPlan(id)
{
  $.ajax({
      url: "<?= base_url('subscription/editSubscriptionPlan'); ?>",
      method: "POST",
      data: {
          id:id
      },
      dataType: 'json',
      success:function(res){
          $("#e_id").val(res.id);
          $('#e_vendor_id option[value="'+res.vendor_id+'"]').prop('selected', true);
          $("#e_name").val(res.name);
          $("#e_duration").val(res.duration);
          $("#e_amount").val(res.amount);
          $("#e_description").val(res.description);
      }
  });
};
$("#edit-subscription-plan-form").submit(function(e){
  e.preventDefault();
  disableButton();
  $.ajax({
      url: "<?php echo base_url('subscription/updateSubscriptionPlan'); ?>",
      method: "POST",
      data: {
        id:$('#e_id').val(),
        vendor_id:$('#e_vendor_id').val(),
        name:$('#e_name').val(),
        duration:$('#e_duration').val(),
        amount:$('#e_amount').val(),
        description:$('#e_description').val(),
      },
      dataType: 'json',
      success:function(res){
        enableButton();
        if(res.return)
        {
          $('#editSubscriptionPlanModal').modal('toggle'); 
          $('#tb').load("<?= base_url('subscription/viewSubscriptionPlan/') ?>");
          toastr.success(res.msg);
        }
        else
        {
          toastr.error(res.msg);
        }
      }
  });
});
</script>