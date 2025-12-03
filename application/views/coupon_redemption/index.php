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
                  <div class="col-sm-4 mt-3">
                    <div class="mb-3 row">
                      <label class="col-sm-3 col-form-label">From date</label>
                      <div class="col-sm-9">
                        <input id="from_date" class="form-control digits" type="date" onchange="applyFilter()" max="<?= date("Y-m-d"); ?>">
                      </div>
                    </div>
                  </div>
                  <div class="col-sm-4 mt-3">
                    <div class="mb-3 row">
                      <label class="col-sm-3 col-form-label">To date</label>
                      <div class="col-sm-9">
                        <input id="to_date" class="form-control digits" type="date" onchange="applyFilter()" max="<?= date("Y-m-d"); ?>">
                      </div>
                    </div>
                  </div>
                  <div class="col-sm-4 mt-3">
                    <button class="btn btn-danger" onclick="resetFilter()">Reset Filter</button>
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
        <div class="modal fade modal-bookmark" id="redeemCouponModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Redeem Coupon</h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
              <form class="form-bookmark" id="redeem-coupon-form">
                  <div class="row g-2">
                      <div class="mb-3 mt-0 col-md-12">
                        <label for="bm-title">Redeem Code</label>
                        <input class="form-control" id="redeem_code" type="text" placeholder="Enter Redeem Code" required="">
                      </div>
                  </div>
                  <input type="hidden" id="redeem_coupon_id">
                  <button class="btn btn-secondary" type="submit">Redeem</button>
                  <button class="btn btn-primary" type="button" data-bs-dismiss="modal">Cancel</button>
              </form>
              </div>
            </div>
          </div>
        </div>
<script>
$(document).ready(function(){  
    $('#redeemCouponModal').modal({
           backdrop: 'static',
           keyboard: false
    })
    applyFilter();
  // $('#tb').load('<?= base_url('vendor_c/viewCouponRedemption'); ?>');
});
function redeemCoupon(redeem_coupon_id){
  
  $('#redeemCouponModal').modal('toggle'); 
  $('#redeem_code').val(''); 
  $('#redeem_coupon_id').val(redeem_coupon_id); 
}
$("#redeem-coupon-form").submit(function(e){
  e.preventDefault();
  disableButton();
  $.ajax({
      url: "<?php echo base_url('vendor_c/redeemCoupon'); ?>",
      method: "POST",
      data: {
        redeem_coupon_id: $('#redeem_coupon_id').val(),    
        redeem_code: $('#redeem_code').val(),        
      },
      dataType:'json',
      success:function(res){
        enableButton();
        if(res.return)
        {
          $('#redeemCouponModal').modal('toggle'); 
          $('#redeem_code').val('');
          applyFilter();
          // $('#tb').load('<?= base_url('vendor_c/viewCouponRedemption'); ?>');
          toastr.success(res.msg);
        }
        else
        {
          toastr.error(res.msg);
        }
        
      }
  });
})
function applyFilter() {
    $.ajax({
      url: "<?= base_url('vendor_c/viewCouponRedemption'); ?>",
      method: "POST",
      data: {
        vendor: $('#vendor').val(),
        from_date: $('#from_date').val(),
        to_date: $('#to_date').val(),
      },
      success: function(data) {
        $('#tb').html(data);
      },
    });
  }
  function resetFilter() {
    $('#vendor').val('');
    $.ajax({
      url: "<?= base_url('vendor_c/viewCouponRedemption'); ?>",
      method: "POST",
      data: {
        vendor: '',from_date: '',to_date: '',
      },
      success: function(data) {
        $('#tb').html(data);
        $('#from_date').val('');
        $('#to_date').val('');
      },
    });
  }
</script>