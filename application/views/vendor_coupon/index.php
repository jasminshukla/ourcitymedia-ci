        <div class="page-body">
          <div class="container-fluid">
            <div class="page-title">
              <div class="row">
                <div class="col-6">
                  <h3>Coupon</h3>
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
                    <h5>Coupon</h5>
                  </div>
                  <div class="col-sm-6 text-right">
                    <button class="btn btn-success rounded add-btn" type="button" onclick="addVendorCoupon()"><i class="fa fa-plus"></i> Add Coupon</button>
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
                  <div class="col-sm-4 mt-3">
                    <div class="mb-3 row">
                      <label class="col-sm-3 col-form-label">Status</label>
                      <div class="col-sm-9">
                      <select id="status" class="form-control" onchange="applyFilter()">
                        <option value="">Select</option>
                        <option value="0">Pending</option>
                        <option value="1">Approved</option>
                      </select>
                      </div>
                    </div>
                  </div>
                  <div class="col-sm-4 mt-3">
                    <div class="mb-3 row">
                      <label class="col-sm-3 col-form-label">Type</label>
                      <div class="col-sm-9">
                      <select id="type" class="form-control" onchange="applyFilter()">
                        <option value="">Select</option>
                        <option value="Paid">Paid</option>
                        <option value="Free">Free</option>
                      </select>
                      </div>
                    </div>
                  </div>
                  <div class="col-sm-4 mt-3">
                    <button class="btn btn-danger" onclick="resetFilter()">Reset Filter</button>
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
        <div class="modal fade modal-bookmark" id="addVendorCouponModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add Coupon</h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <form class="form-bookmark" id="add-vendor-coupon-form">
                  <div class="row g-2">
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Coupon Type <span class="text-danger">*</span></label>
                      <select name="coupon_type" class="form-control" onchange="handleCouponType(this.value)" required>
                        <option value="">Select</option>
                        <option value="Free">Free</option>
                        <option value="Paid">Paid</option>
                      </select>  
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title">Vendor <span class="text-danger">*</span></label>
                        <select name="vendor_id" class="form-control" id="vendor_id"
                        <?php if($this->session->userdata('usertype') == 'vendor'){ echo 'disabled';} ?>
                        required onchange="fetch_vendor_branch(this.value)">
                            <option value="">Select</option>
                            <?php foreach($vendors as $vendor){ ?>
                              <option value="<?= $vendor['id']; ?>" 
                              <?php if($this->session->userdata('usertype') == 'vendor'){ echo ($this->session->userdata('id') == $vendor['id']) ? "selected" : "";} ?>
                              ><?= $vendor['name']; ?></option>
                            <?php } ?>
                        </select>                     
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Vendor Branch</label>
                      <select name="vendor_branch_id" class="vendor_branch form-control" id="vendor_branch_id">
                      </select>                    
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Subscription Plan <span class="text-danger">*</span></label>
                      <select name="plan_id" class="plan form-control" id="plan_id" required>
                      </select>                    
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Coupon Category <span class="text-danger">*</span></label>
                      <select name="coupon_category_id" class="form-control" required>
                        <option value="">Select</option>
                        <?php foreach($categories as $category){ ?>
                        <option value="<?= $category['id'] ?>"><?= $category['name']; ?></option>
                        <?php } ?>
                      </select>  
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Coupon title <span class="text-danger">*</span></label>
                      <input class="form-control" id="title" type="text" name="title" required>
                    </div>   
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Icon</label>
                      <input class="form-control" name="icon" id="icon" type="file">
                    </div>                 
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Redeem limit <span class="text-danger">*</span></label>
                      <input class="form-control" name="redeem_limit" id="redeem_limit" type="number" min="1" required>
                    </div>
                    <div class="mb-3 mt-0 col-md-12">
                      <label for="bm-title">Loyality points</label>
                      <input class="form-control" name="loyality_point" id="loyality_point" type="number" min="1">
                    </div>
                    <div class="mb-3 mt-0 col-md-4">
                      <label for="bm-title">Actual revenue</label>
                      <input class="form-control" name="actual_revenue" id="actual_revenue" type="number" min="1" oninput="calculatePercentage('add')">
                    </div>
                    <div class="mb-3 mt-0 col-md-4">
                      <label for="bm-title">Estimated revenue</label>
                      <input class="form-control" name="estimated_revenue" id="estimated_revenue" type="number" min="1" oninput="calculatePercentage('add')">
                    </div>
                    <div class="mb-3 mt-0 col-md-4">
                      <label for="bm-title">Off Percentage</label>
                      <input class="form-control" name="off_percentage" id="off_percentage" type="number">
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Priority</label>
                      <select name="priority" class="form-control">
                        <option value="">Select</option>
                        <option value="today_special">Today Special</option>
                        <option value="bestseller">Bestseller</option>
                      </select>  
                    </div>
                    <div class="mb-3 mt-0 col-md-12">
                      <label class="col col-form-label">Available days <span class="text-danger">*</span></label>
                      <div class="col-lg-12">
                        <div class="element-type grp-btns checkbox-group required" data-bs-toggle="buttons">
                          <label class="btn btn-light">
                            <input type="checkbox" name="available_days" id="available_days" value="Monday" required> Monday
                          </label>
                          <label class="btn btn-light">
                            <input type="checkbox" name="available_days" id="available_days" value="Tuesday" required> Tuesday
                          </label>
                          <label class="btn btn-light">
                            <input type="checkbox" name="available_days" id="available_days" value="Wednesday" required> Wednesday
                          </label>
                          <label class="btn btn-light">
                            <input type="checkbox" name="available_days" id="available_days" value="Thursday" required> Thursday
                          </label>
                          <label class="btn btn-light">
                            <input type="checkbox" name="available_days" id="available_days" value="Friday" required> Friday
                          </label>
                          <label class="btn btn-light">
                            <input type="checkbox" name="available_days" id="available_days" value="Saturday" required> Saturday
                          </label>
                          <label class="btn btn-light">
                            <input type="checkbox" name="available_days" id="available_days" value="Sunday" required> Sunday
                          </label>
                        </div>
                      </div>
                    </div>
                    <!-- <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Coupon code</label>
                      <input class="form-control" id="coupon_code" type="text" name="coupon_code" value="<?= "VCP".substr(str_shuffle(str_repeat('0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ',6)),0,6); ?>" readonly>
                    </div> -->
                    <div class="mb-3 mt-0 col-md-12">
                      <label for="bm-title">Description</label>
                      <textarea class="form-control" id="editor"></textarea>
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
        <div class="modal fade modal-bookmark" id="editVendorCouponModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Edit Coupon</h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
              <form class="form-bookmark" id="edit-vendor-coupon-form">
                  <div class="row g-2">
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Coupon Type <span class="text-danger">*</span></label>
                      <select name="coupon_type" id="e_coupon_type" class="form-control" onchange="handleEditCouponType(this.value)" required>
                        <option value="">Select</option>
                        <option value="Free">Free</option>
                        <option value="Paid">Paid</option>
                      </select>  
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Vendor <span class="text-danger">*</span></label>
                        <select name="vendor_id" class="form-control" id="e_vendor_id"
                        <?php if($this->session->userdata('usertype') == 'vendor'){ echo 'disabled';} ?>
                        required onchange="fetch_vendor_branch(this.value)">
                            <option value="">Select</option>
                            <?php foreach($vendors as $vendor){ ?>
                              <option value="<?= $vendor['id']; ?>" ><?= $vendor['name']; ?></option>
                            <?php } ?>
                        </select>                     
                    </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title">Vendor Branch</label>
                        <select name="e_vendor_branch_id" class="vendor_branch form-control" id="e_vendor_branch_id">
                        </select>                    
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title">Subscription Plan <span class="text-danger">*</span></label>
                        <select name="plan_id" class="plan form-control" id="e_plan_id" required>
                        </select>                    
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title">Coupon Category <span class="text-danger">*</span></label>
                        <select name="coupon_category_id" id="e_coupon_category_id" class="form-control" required>
                          <option value="">Select</option>
                          <?php foreach($categories as $category){ ?>
                          <option value="<?= $category['id'] ?>"><?= $category['name']; ?></option>
                          <?php } ?>
                        </select>  
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title">Coupon title <span class="text-danger">*</span></label>
                        <input class="form-control" id="e_title" type="text" name="title" required>
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title">Icon</label>
                        <input class="form-control" name="icon" id="e_icon" type="file" >
                        <img id="iconview" height="70" style="display:none;margin-top:20px">
                      </div>
                      <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title">Redeem limit <span class="text-danger">*</span></label>
                        <input class="form-control" name="redeem_limit" id="e_redeem_limit" type="number" min="1" required >
                      </div>
                      <div class="mb-3 mt-0 col-md-12">
                        <label for="bm-title">Loyality points</label>
                        <input class="form-control" name="loyality_point" id="e_loyality_point" type="number" min="1">
                      </div>
                      <div class="mb-3 mt-0 col-md-4">
                        <label for="bm-title">Actual revenue</label>
                        <input class="form-control" name="actual_revenue" id="e_actual_revenue" type="number" min="1" oninput="calculatePercentage('edit')">
                      </div>
                      <div class="mb-3 mt-0 col-md-4">
                        <label for="bm-title">Estimated revenue</label>
                        <input class="form-control" name="estimated_revenue" id="e_estimated_revenue" type="number" min="1" oninput="calculatePercentage('edit')">
                      </div>
                      <div class="mb-3 mt-0 col-md-4">
                        <label for="bm-title">Off Percentage</label>
                        <input class="form-control" name="off_percentage" id="e_off_percentage" type="number">
                      </div>
                      
                      <!-- <div class="mb-3 mt-0 col-md-6">
                        <label for="bm-title">Coupon code</label>
                        <input class="form-control" id="e_coupon_code" type="text" name="coupon_code" value="<?= "VCP".substr(str_shuffle(str_repeat('0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ',6)),0,6); ?>" readonly>
                      </div> -->
                      <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Priority</label>
                      <select name="priority" id="e_priority" class="form-control">
                        <option value="">Select</option>
                        <option value="today_special">Today Special</option>
                        <option value="bestseller">Bestseller</option>
                      </select>  
                    </div>
                      <div class="mb-3 mt-0 col-md-12">
                      <label class="col col-form-label">Available days <span class="text-danger">*</span></label>
                      <div class="col-lg-12">
                        <div class="element-type grp-btns checkbox-group required" data-bs-toggle="buttons">
                          <label class="btn btn-light">
                            <input type="checkbox" name="available_days" id="e_available_days" value="Monday"> Monday
                          </label>
                          <label class="btn btn-light">
                            <input type="checkbox" name="available_days" id="e_available_days" value="Tuesday"> Tuesday
                          </label>
                          <label class="btn btn-light">
                            <input type="checkbox" name="available_days" id="e_available_days" value="Wednesday"> Wednesday
                          </label>
                          <label class="btn btn-light">
                            <input type="checkbox" name="available_days" id="e_available_days" value="Thursday"> Thursday
                          </label>
                          <label class="btn btn-light">
                            <input type="checkbox" name="available_days" id="e_available_days" value="Friday"> Friday
                          </label>
                          <label class="btn btn-light">
                            <input type="checkbox" name="available_days" id="e_available_days" value="Saturday"> Saturday
                          </label>
                          <label class="btn btn-light">
                            <input type="checkbox" name="available_days" id="e_available_days" value="Sunday"> Sunday
                          </label>
                        </div>
                      </div>
                    </div>
                      <div class="mb-3 mt-0 col-md-12">
                        <label for="bm-title">Description</label>
                        <textarea class="form-control" id="editor2"></textarea>
                      </div>
                  </div>
                  <input type="hidden" name="id" id="e_id">
                  <button class="btn btn-secondary" type="submit">Update</button>
                  <button class="btn btn-primary" type="button" data-bs-dismiss="modal">Cancel</button>
              </form>
              </div>
            </div>
          </div>
        </div>
        <input type="hidden" value="<?php if($this->session->userdata('usertype') == 'vendor'){echo $this->session->userdata('id');} ?>" id="logged_vendor_id">
<input type="hidden" class="icon-flag" value="1">
<input type="hidden" class="e-icon-flag" value="1">
<script>
function addVendorCoupon()
{
  if($('#logged_vendor_id').val()){
    fetch_vendor_branch($('#logged_vendor_id').val());
  }
  
  $('#addVendorCouponModal').modal('toggle'); 
  $('#add-vendor-coupon-form')[0].reset();
}
$(document).ready(function(){
  $('#addVendorCouponModal').modal({
           backdrop: 'static',
           keyboard: false
    })
    $('#editVendorCouponModal').modal({
           backdrop: 'static',
           keyboard: false
    })
    applyFilter();
  // $('#tb').load('<?= base_url('vendor_c/viewVendorCoupon'); ?>');
  $('input[id=available_days]').change(function() {
        checked = $("input[id=available_days]:checked").length;
        if(checked>0) {
          $('input[id=available_days]').removeAttr('required');
        } else {
          $('input[id=available_days]').attr('required', 'required');
        }
    });
    // $('input[id=e_available_days]').change(function() {
    //     checked = $("input[id=e_available_days]:checked").length;
    //   alert(checked);
    //     if(checked>0) {
    //       $('input[id=e_available_days]').removeAttr('required');
    //     } else {
    //       $('input[id=e_available_days]').attr('required', 'required');
    //     }
    // });
});
$("#add-vendor-coupon-form").submit(function(e){
  e.preventDefault();
  disableButton();
  if(parseInt($('#actual_revenue').val()) <= parseInt($('#estimated_revenue').val())){
        toastr.error('Actual revenue should be greater than estimated revenue');
        enableButton();
        return false;
  }
  var available_days = [];
  $('input[name="available_days"]:checked').each(function(i){
    available_days[i] = $(this).val();
  });
  // if($('.icon-flag').val() == '1'){
  //   toastr.error('Image dimension should be 435x300');
  //   return false;
  // }
  var formData = new FormData(this);
  formData.append('description', ClassicEditor.getData());
  formData.append('available_days', JSON.stringify(available_days));
  if($('#logged_vendor_id').val()){
    formData.append('vendor_id', $('#logged_vendor_id').val());
  }
  $.ajax({
      url: "<?php echo base_url('vendor_c/addVendorCoupon'); ?>",
      method: "POST",
      data:  formData,
      cache: false,
      contentType: false,
      processData: false,
      dataType:'json',
      success:function(res){
        enableButton();
        if(res.return)
        {
          $('#addVendorCouponModal').modal('toggle'); 
          $('#add-vendor-coupon-form')[0].reset();
          applyFilter();
          // $('#tb').load('<?= base_url('vendor_c/viewVendorCoupon'); ?>');
          toastr.success(res.msg);
        }
        else
        {
          toastr.error(res.msg);
        }
      }
  });
})
function editVendorCoupon(id)
{
  $.ajax({
      url: "<?= base_url('vendor_c/editVendorCoupon'); ?>",
      method: "POST",
        dataType: 'json',
      data: {
          id:id
      },
      success:function(res){
        if(res.available_days){
          var array = res.available_days.split(',');
          $.each(array, function(i, val){
            $('input[id="e_available_days"][value="' + val + '"]').prop("checked", true);
          });
        }
        
        $('.e-icon-flag').val('0');
          fetch_vendor_branch(res.vendor_id,res.vendor_branch_id,res.plan_id);
          $("#e_id").val(res.id);
          $('#e_vendor_id option[value="'+res.vendor_id+'"]').prop('selected', true);
          $('#e_coupon_category_id option[value="'+res.coupon_category_id+'"]').prop('selected', true);
          $('#e_coupon_type option[value="'+res.coupon_type+'"]').prop('selected', true);
          $("#e_title").val(res.title);
          // $("#e_coupon_code").val(res.coupon_code);
          $("#e_redeem_limit").val(res.redeem_limit);
          $("#e_loyality_point").val(res.loyality_point);
          $("#e_actual_revenue").val(res.actual_revenue);
          $("#e_estimated_revenue").val(res.estimated_revenue);
          $("#e_off_percentage").val(res.off_percentage);
          $('#e_priority option[value="'+res.priority+'"]').prop('selected', true);
          UpdateEditor.setData(''+res.description+'');
          $("#iconview").css('display','block');
          $("#iconview").attr("src", ""+res.icon+"");
          $("#iconview").val(res.icon);
          handleEditCouponType(res.coupon_type);
      }
  });
};
$("#edit-vendor-coupon-form").submit(function(e){
  e.preventDefault();
  disableButton();
  if(parseInt($('#e_actual_revenue').val()) <= parseInt($('#e_estimated_revenue').val())){
        toastr.error('Actual revenue should be greater than estimated revenue');
        enableButton();
        return false;
  }
  var available_days = [];
  $('input[name="available_days"]:checked').each(function(i){
    available_days[i] = $(this).val();
  });
  // if($('.e-icon-flag').val() == '1'){
  //   toastr.error('Image dimension should be 435x300');
  //   return false;
  // }
  var formData = new FormData(this);
  formData.append('description', UpdateEditor.getData());
  formData.append('available_days', JSON.stringify(available_days));
  $.ajax({
      url: "<?php echo base_url('vendor_c/updateVendorCoupon'); ?>",
      method: "POST",
      data:  formData,
      cache: false,
      contentType: false,
      processData: false,
      dataType:'json',
      success:function(res){
        enableButton();
        if(res.return)
        {
          $('#editVendorCouponModal').modal('toggle'); 
          applyFilter();
          // $('#tb').load('<?= base_url('vendor_c/viewVendorCoupon'); ?>');
          toastr.success(res.msg);
        }
        else
        {
          toastr.error(res.msg);
        }
      }
  });
})
function fetch_vendor_branch(vendor_id,branch_id,plan_id) {
  fetch_plan(vendor_id,plan_id);
    $.ajax({
      url: "<?= base_url('dashboard/fetch_vendor_branch'); ?>",
      method: "POST",
      data: {
        vendor_id: vendor_id,
        branch_id: branch_id
      },
      success: function(data) {
        if(branch_id == null)
        {
          $(".vendor_branch").html(data);
        }
        else
        {
          $("#e_vendor_branch_id").html(data);
        }
      },
    });
  }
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
//   var _URL = window.URL || window.webkitURL;
// $("#icon").change(function (e) {
//     var file, img;
//     if ((file = this.files[0])) {
//         img = new Image();
//         var objectUrl = _URL.createObjectURL(file);
//         img.onload = function () {
//             if(this.width!==435 || this.height!==300 )
//             {
//               $('.icon-flag').val('1');
//               toastr.error('Image dimension should be 435x300');
//               _URL.revokeObjectURL(objectUrl);
//             }
//             else{
//                     $('.icon-flag').val('0');
//             }
//         };
//         img.src = objectUrl;
//     }

// });
// $("#e_icon").change(function (e) {
//     var file, img;
//     if ((file = this.files[0])) {
//         img = new Image();
//         var objectUrl = _URL.createObjectURL(file);
//         img.onload = function () {
//             if(this.width!==435 || this.height!==300 )
//             {
//               $('.e-icon-flag').val('1');
//               toastr.error('Image dimension should be 435x300');
//               _URL.revokeObjectURL(objectUrl);
//             }
//             else{
//                     $('.e-icon-flag').val('0');
//             }
//         };
//         img.src = objectUrl;
//     }

// });
function handleCouponType(coupon_type){
  if(coupon_type == 'Free'){
    $('#loyality_point').prop('disabled', true);
    $('#plan_id').prop('disabled', true);
  }else{
    $('#loyality_point').prop('disabled', false);
    $('#plan_id').prop('disabled', false);
  }
}
function handleEditCouponType(coupon_type){
  if(coupon_type == 'Free'){
    $('#e_loyality_point').prop('disabled', true);
    $('#e_plan_id').prop('disabled', true);
  }else{
    $('#e_loyality_point').prop('disabled', false);
    $('#e_plan_id').prop('disabled', false);
  }
}
function calculatePercentage(action){
  if(action == 'add'){
    var actual_price = parseInt($('#actual_revenue').val());
    var discounted_price = parseInt($('#estimated_revenue').val());
    if(actual_price<=discounted_price){
      toastr.error('Actual revenue should greater than estimated revenue');
      return false;
    }
    var off_percentage = (discounted_price/actual_price)*100;
    $('#off_percentage').val(off_percentage.toFixed(2));
  }else if(action == 'edit'){
    var actual_price = parseInt($('#e_actual_revenue').val());
    var discounted_price = parseInt($('#e_estimated_revenue').val());
    if(actual_price<=discounted_price){
      toastr.error('Actual revenue should greater than estimated revenue');
      return false;
    }
    var off_percentage = (discounted_price/actual_price)*100;
    $('#e_off_percentage').val(parseInt(off_percentage).toFixed(2));
  }
    
}
function applyFilter() {
    $.ajax({
      url: "<?= base_url('vendor_c/viewVendorCoupon'); ?>",
      method: "POST",
      data: {
        vendor: $('#vendor').val(),
        status: $('#status').val(),
        type: $('#type').val(),
      },
      success: function(data) {
        $('#tb').html(data);
      },
    });
  }
  function resetFilter() {
    $('#vendor').val('');$('#status').val('');$('#type').val('');
    $.ajax({
      url: "<?= base_url('vendor_c/viewVendorCoupon'); ?>",
      method: "POST",
      data: {
        vendor: '',
        status: '',
        type: '',
      },
      success: function(data) {
        $('#tb').html(data);
      },
    });
  }
</script>