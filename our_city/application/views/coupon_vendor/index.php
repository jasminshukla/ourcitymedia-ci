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
                    <button class="btn btn-success rounded " type="button" data-bs-toggle="modal" data-bs-target="#addCouponVendorModal" data-bs-original-title="Add <?= $title; ?>"><i class="fa fa-plus"></i> Add <?= $title; ?></button>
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
        <div class="modal fade modal-bookmark" id="addCouponVendorModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add <?= $title; ?></h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <form class="form-bookmark" id="add-coupon-vendor-form">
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
                      <input name="mobile"  id="mobile" class="form-control" type="number" pattern="[1-9]{1}[0-9]{9}" title="Enter 10 digit mobile number" placeholder="Mobile number" required>
                    </div>
                    <div class="mb-3 mt-0 col-md-12">
                      <label>Address</label>
                      <textarea class="form-control" id="address" required=""></textarea>
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Pincode</label>
                      <input class="form-control" id="pincode" type="number" >
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Country <span class="text-danger">*</span></label>
                     <select name="country" class="countries form-control" id="countryId" name="countryId">
                        <option value="">Select Country</option>
                    </select>   
                    
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">State <span class="text-danger">*</span></label>
                    <select name="state" class="states form-control" id="stateId" name="stateId">
      <option value="">Select State</option>
  </select>   
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">City <span class="text-danger">*</span></label>
                    <select name="state" class="states form-control" id="stateId" name="stateId">
 <option value="">Select State</option>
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
        <div class="modal fade modal-bookmark" id="editCouponVendorModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        </div>

<script>
$(document).ready(function(){
  $.ajax({
      url: "<?= base_url('coupon/viewCouponVendor'); ?>",
      method: "POST",
      data: '',
      success:function(res){
          $('#tb').html(res);
      }
  });
});
$("#add-coupon-vendor-form").submit(function(e){
  e.preventDefault();
  $.ajax({
      url: "<?php echo base_url('coupon/addCouponVendor'); ?>",
      method: "POST",
      data: {
          name:$('#name').val(),
          email:$('#email').val(),
          mobile:$('#mobile').val(),
          ccode:$('#ccode').val(),
          address:$('#address').val(),
          pincode:$('#pincode').val(),
         country:$('.countries').val(),
           state:$('.states').val(),
            city:$('.cities').val(),
          company_name:$('#company_name').val(),
          gst_no:$('#gst_no').val(),
      },
      success:function(res){
        $('#addCouponVendorModal').modal('toggle'); 
        $('#add-coupon-vendor-form')[0].reset();
        $('#tb').html(res);
      }
  });
});
function editCouponVendor(id)
{
  $.ajax({
      url: "<?= base_url('coupon/editCouponVendor'); ?>",
      method: "POST",
      data: {
          id:id
      },
      success:function(res){
        $('#editCouponVendorModal').html(res); 
        $('#editCouponVendorModal').modal('toggle'); 
      }
  });
};
function deleteCouponVendor(id)
{
  if (confirm('Are you sure?') == true) {
    $.ajax({
        url: "<?= base_url('coupon/deleteCouponVendor'); ?>",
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