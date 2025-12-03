        <div class="page-body">
          <div class="container-fluid">
            <div class="page-title">
              <div class="row">
                <div class="col-6">
                  <h3>Payment</h3>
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
                    <h5>Payment</h5>
                  </div>
                  <div class="col-sm-6 text-right">
                    <button class="btn btn-success rounded add-btn" type="button" onclick="addPayment()"><i class="fa fa-plus"></i> Add Payment</button>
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
        <div class="modal fade modal-bookmark" id="addPaymentModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add Payment</h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <form class="form-bookmark" id="add-payment-form">
                  <div class="row g-2">
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Orders <span class="text-danger">*</span></label>
                      <select name="order_id" class="form-control" id="order_id" required="" onchange="fetchUserDetailsByOrderId(this.value)">
                          <option value="">Select</option>
                          <?php foreach($orders as $order){ ?>
                            <option value="<?= $order['id']; ?>" <?php if(isset($subscription_id)){if($subscription_id == $order['id']){echo "selected";}} ?>><?= $order['order_id']; ?></option>
                          <?php } ?>
                      </select>                    
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Received by (Staff) <span class="text-danger">*</span></label>
                      <select name="staff_id" class="form-control" id="staff_id" required="">
                          <option value="">Select</option>
                          <?php foreach($staffs as $staff){ ?>
                            <option value="<?= $staff['id']; ?>"><?= $staff['fullname']; ?></option>
                          <?php } ?>
                      </select>                      
                    </div>
                    <div class="mb-3 mt-0 col-md-12 user_details">
                      
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Amount <span class="text-danger">*</span></label>
                      <input class="form-control" id="amount" type="number" required="">
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Payment Mode <span class="text-danger">*</span></label>
                      <select name="payment_mode" class="form-control" id="payment_mode" required="">
                          <option value="">Select</option>
                          <option value='Cash'>Cash</option>
                          <option value='Online'>Online</option>
                      </select>                    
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
        <div class="modal fade modal-bookmark" id="editPaymentModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Edit Payment</h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
              <form class="form-bookmark" id="edit-payment-form">
                  <div class="row g-2">
                  <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Orders <span class="text-danger">*</span></label>
                      <select name="order_id" class="form-control" id="e_order_id" onchange="fetchUserDetailsByOrderId(<?= $order['id']; ?>)" required="">
                          <option value="">Select</option>
                          <?php foreach($orders as $order){ ?>
                            <option value="<?= $order['id']; ?>"><?= $order['order_id']; ?></option>
                          <?php } ?>
                      </select>                    
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Received by (Staff) <span class="text-danger">*</span></label>
                      <select name="staff_id" class="form-control" id="e_staff_id" required="">
                          <option value="">Select</option>
                          <?php foreach($staffs as $staff){ ?>
                            <option value="<?= $staff['id']; ?>"><?= $staff['fullname']; ?></option>
                          <?php } ?>
                      </select>                      
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Amount <span class="text-danger">*</span></label>
                      <input class="form-control" id="e_amount" type="number" required="">
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Payment Mode <span class="text-danger">*</span></label>
                      <select name="payment_mode" class="form-control" id="e_payment_mode" required="">
                          <option value="">Select</option>
                          <option value='Cash'>Cash</option>
                          <option value='Online'>Online</option>
                      </select>                    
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
        <input id="add_flag" value="<?php if(isset($add_flag)){echo $add_flag;} ?>">
<script>
  function addPayment()
  {
    $('#addPaymentModal').modal('toggle'); 
    $('#add-payment-form')[0].reset();
    $('.user_details').hide();
  }
$(document).ready(function(){
  if($('#add_flag').val() == '1')
  {
    $('#addPaymentModal').modal('toggle'); 
    fetchUserDetailsByOrderId('<?php if(isset($subscription_id)){echo $subscription_id;} ?>');
  }
  $('#addPaymentModal').modal({
          backdrop: 'static',
          keyboard: false
  })
  $('#editPaymentModal').modal({
          backdrop: 'static',
          keyboard: false
  })
  $.ajax({
      url: "<?= base_url('payment/viewPayment'); ?>",
      method: "POST",
      data: '',
      success:function(res){
          $('#tb').html(res);
      }
  });
});

$("#add-payment-form").submit(function(e){
  e.preventDefault();
  disableButton();
  if(typeof($('#reward_points').val()) === 'undefined' || $('#reward_points').val() === ''){
    var reward_points = 0;
  }else{
    var reward_points = $('#reward_points').val();
  }
  $.ajax({
      url: "<?php echo base_url('payment/addPayment'); ?>",
      method: "POST",
      data: {
        order_id:$('#order_id').val(),
        staff_id:$('#staff_id').val(),
        amount:$('#amount').val(),
        payment_mode:$('#payment_mode').val(),
        reward_points:reward_points,
      },
      dataType: 'json',
      success:function(res){
        enableButton();
        if(res.return)
        {
          $('#addPaymentModal').modal('toggle'); 
          $('#add-payment-form')[0].reset();
          $("#tb").load("<?= base_url('payment/viewPayment/') ?>")
          toastr.success(res.msg);
        }
        else
        {
          toastr.error(res.msg);
        }
      }
  });
});
function editPayment(id)
{
  $.ajax({
      url: "<?= base_url('payment/editPayment'); ?>",
      method: "POST",
      data: {
          id:id
      },
      dataType: 'json',
      success:function(res){
          fetchUserDetailsByOrderId(res.order_id);
          $("#e_id").val(res.id);
          $("#e_order_id option[value='"+res.order_id+"']").attr("selected", "selected");
          $("#e_staff_id option[value='"+res.staff_id+"']").attr("selected", "selected");
          $("#e_amount").val(res.amount);
          $("#e_payment_mode option[value='"+res.payment_mode+"']").attr("selected", "selected");
      }
  });
};
$("#edit-payment-form").submit(function(e){
  e.preventDefault();
  disableButton();
  $.ajax({
      url: "<?php echo base_url('payment/updatePayment'); ?>",
      method: "POST",
      data: {
        id:$('#e_id').val(),
        order_id:$('#e_order_id').val(),
        staff_id:$('#e_staff_id').val(),
        amount:$('#e_amount').val(),
        payment_mode:$('#e_payment_mode').val(),
      },
      dataType: 'json',
      success:function(res){
        enableButton();
        if(res.return)
        {
          $('#editPaymentModal').modal('toggle'); 
          $('#tb').load("<?= base_url('payment/viewPayment/') ?>");
          toastr.success(res.msg);
        }
        else
        {
          toastr.error(res.msg);
        }
      }
  });
});
function fetchUserDetailsByOrderId(order_id){
  $.ajax({
      url: "<?= base_url('website/fetchUserDetailsByOrderId'); ?>",
      method: "POST",
      data: {
        order_id: order_id,
      },
      success: function(data) {
        $('.user_details').show();
        $(".user_details").html(data);
        $("#amount").val($('#plan_amount').val());

      },
    });
}
</script>