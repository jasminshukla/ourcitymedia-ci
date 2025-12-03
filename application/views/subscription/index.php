        <div class="page-body">
          <div class="container-fluid">
            <div class="page-title">
              <div class="row">
                <div class="col-6">
                  <h3>Subscription/Order Management</h3>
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
                    <h5>Subscription/Order Management</h5>
                  </div>
                  <div class="col-sm-6 text-right">
                    <button class="btn btn-success rounded add-btn" type="button" onclick="addSubscription()"><i class="fa fa-plus"></i> Add Subscription</button>
                  </div>
                  <?php if($this->session->userdata('usertype') !== 'vendor'){  ?>
                  <div class="col-sm-4 mt-3">
                    <div class="mb-3 row">
                      <label class="col-sm-3 col-form-label">Vendor</label>
                      <div class="col-sm-9">
                        <select id="vendor" class="form-control" onchange="applyFilter()">
                          <option value="">Select</option>
                          <?php foreach($vendors as $vendor){ ?>
                              <option value="<?= $vendor['id']; ?>" 
                              <?php if($this->session->userdata('usertype') == 'vendor'){ echo ($this->session->userdata('id') == $vendor['id']) ? "selected" : "";} ?>
                              ><?= $vendor['name']; ?></option>
                          <?php } ?>
                        </select>
                      </div>
                    </div>
                  </div>
                  <?php } ?>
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
        <div class="modal fade modal-bookmark" id="addSubscriptionModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add Subscription</h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <form class="form-bookmark" id="add-subscription-form">
                  <div class="row g-2">                    
                    <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title">Vendor <span class="text-danger">*</span></label>
                        <select name="vendor_id" class="form-control" id="vendor_id" onchange="fetch_plan(this.value)"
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
                      <label for="bm-title">Subscription Plan <span class="text-danger">*</span></label>
                      <select name="plan_id" class="form-control plan" id="plan_id" required="">
                          
                      </select>                    
                    </div>
                    <div class="mb-3 mt-0 col-md-4">
                      <label for="bm-title">Users <span class="text-danger">*</span></label>
                      <select name="user_id" class="form-control" id="user_id" required="">
                          <option value="">Select</option>
                          <?php foreach($users as $user){ ?>
                            <option value="<?= $user['id']; ?>"><?= $user['fullname']; ?></option>
                          <?php } ?>
                      </select>                    
                    </div>
                    <div class="mb-3 mt-0 col-md-4">
                      <label for="bm-title">Staff <span class="text-danger">*</span></label>
                      <select name="staff_id" class="form-control" id="staff_id" required="">
                          <option value="">Select</option>
                          <?php foreach($staffs as $staff){ ?>
                            <option value="<?= $staff['id']; ?>"><?= $staff['fullname']; ?></option>
                          <?php } ?>
                      </select>                    
                    </div>
                    <div class="mb-3 mt-0 col-md-4">
                      <label for="bm-title">Oder ID <span class="text-danger">*</span></label>
                      <input class="form-control" type="text" id="order_id"
                      value="<?= $orderId ?>" readonly
                      required="">
                    </div>
                    <div class="mb-3 mt-0 col-md-12">
                      <label for="bm-title">Comments</label>
                      <textarea class="form-control" id="comments"></textarea>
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
        <div class="modal fade modal-bookmark" id="editSubscriptionModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Edit Subscription</h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
              <form class="form-bookmark" id="edit-subscription-form">
                  <div class="row g-2">                    
                    <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title">Vendor <span class="text-danger">*</span></label>
                        <select name="vendor_id" class="form-control" id="e_vendor_id" onchange="fetch_plan(this.value)"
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
                      <label for="bm-title">Subscription Plan <span class="text-danger">*</span></label>
                      <select name="plan_id" class="form-control plan" id="e_plan_id" required="">
                          <option value="">Select</option>
                          <?php foreach($plans as $plan){ ?>
                            <option value="<?= $plan['id']; ?>"><?= $plan['name'].' ('.$plan['duration'].')'; ?></option>
                          <?php } ?>
                      </select>                    
                    </div>
                  <div class="mb-3 mt-0 col-md-4">
                      <label for="bm-title">Users <span class="text-danger">*</span></label>
                      <select name="user_id" class="form-control" id="e_user_id" required="">
                          <option value="">Select</option>
                          <?php foreach($users as $user){ ?>
                            <option value="<?= $user['id']; ?>"><?= $user['fullname']; ?></option>
                          <?php } ?>
                      </select>                    
                    </div>
                    <div class="mb-3 mt-0 col-md-4">
                      <label for="bm-title">Staff <span class="text-danger">*</span></label>
                      <select name="staff_id" class="form-control" id="e_staff_id" required="">
                          <option value="">Select</option>
                          <?php foreach($staffs as $staff){ ?>
                            <option value="<?= $staff['id']; ?>"><?= $staff['fullname']; ?></option>
                          <?php } ?>
                      </select>                    
                    </div>
                    <div class="mb-3 mt-0 col-md-4">
                      <label for="bm-title">Oder ID <span class="text-danger">*</span></label>
                      <input class="form-control" type="text" id="e_order_id" readonly required="">
                    </div>
                    <div class="mb-3 mt-0 col-md-12">
                      <label for="bm-title">Comments</label>
                      <textarea class="form-control" id="e_comments"></textarea>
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
  function addSubscription()
  {
    $('#addSubscriptionModal').modal('toggle'); 
    $('#add-subscription-form')[0].reset();
  }
$(document).ready(function(){
  $('#addSubscriptionModal').modal({
           backdrop: 'static',
           keyboard: false
    })
    $('#editSubscriptionModal').modal({
           backdrop: 'static',
           keyboard: false
    })
  $.ajax({
      url: "<?= base_url('subscription/viewSubscription'); ?>",
      method: "POST",
      data: '',
      success:function(res){
          $('#tb').html(res);
      }
  });
});

$("#add-subscription-form").submit(function(e){
  e.preventDefault();
  disableButton();
  $.ajax({
      url: "<?php echo base_url('Subscription/addSubscription'); ?>",
      method: "POST",
      data: {
        vendor_id:$('#vendor_id').val(),
        order_id:$('#order_id').val(),
        user_id:$('#user_id').val(),
        plan_id:$('#plan_id').val(),
        staff_id:$('#staff_id').val(),
        comments:$('#comments').val(),
      },
      dataType: 'json',
      success:function(res){
        enableButton();
        if(res.return)
        {
          $('#addSubscriptionModal').modal('toggle'); 
          $('#add-subscription-form')[0].reset();
          $("#tb").load("<?= base_url('subscription/viewSubscription/') ?>");
          $('#order_id').val(res.order_id);
          toastr.success(res.msg);
        }
        else
        {
          toastr.error(res.msg);
        }
      }
  });
});
function editSubscription(id)
{
  $.ajax({
      url: "<?= base_url('subscription/editSubscription'); ?>",
      method: "POST",
      data: {
          id:id
      },
      dataType: 'json',
      success:function(res){
          $("#e_id").val(res.id);
          $("#e_order_id").val(res.order_id);
          $("#e_user_id option[value='"+res.user_id+"']").attr("selected", "selected");
          $("#e_plan_id option[value='"+res.plan_id+"']").attr("selected", "selected");
          $("#e_staff_id option[value='"+res.staff_id+"']").attr("selected", "selected");
          $("#e_vendor_id option[value='"+res.vendor_id+"']").attr("selected", "selected");
          $("#e_comments").val(res.comments);
      }
  });
};
$("#edit-subscription-form").submit(function(e){
  e.preventDefault();
  disableButton();
  $.ajax({
      url: "<?php echo base_url('subscription/updateSubscription'); ?>",
      method: "POST",
      data: {
        id:$('#e_id').val(),
        vendor_id:$('#e_vendor_id').val(),
        order_id:$('#e_order_id').val(),
        user_id:$('#e_user_id').val(),
        plan_id:$('#e_plan_id').val(),
        staff_id:$('#e_staff_id').val(),
        comments:$('#e_comments').val(),
      },
      dataType: 'json',
      success:function(res){
        enableButton();
        if(res.return)
        {
          $('#editSubscriptionModal').modal('toggle'); 
          $('#tb').load("<?= base_url('subscription/viewSubscription/') ?>");
          toastr.success(res.msg);
        }
        else
        {
          toastr.error(res.msg);
        }
      }
  });
});
function fetch_plan(vendor_id,plan_id) {
    $.ajax({
      url: "<?= base_url('dashboard/fetch_plan'); ?>",
      method: "POST",
      data: {
        vendor_id: vendor_id,
        plan_id: plan_id
      },
      success: function(data) {
        if(plan_id == null)
        {
          $(".plan").html(data);
        }
        else
        {
          $("#e_plan_id").html(data);
        }
      },
    });
  }
  function applyFilter() {
    $.ajax({
      url: "<?= base_url('subscription/viewSubscription'); ?>",
      method: "POST",
      data: {
        vendor: $('#vendor').val(),
      },
      success: function(data) {
        $('#tb').html(data);
      },
    });
  }
</script>