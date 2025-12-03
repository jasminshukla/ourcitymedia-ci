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
                    <button class="btn btn-success rounded add-btn" type="button" data-bs-toggle="modal" data-bs-target="#addCouponModal" data-bs-original-title="Add <?= $title; ?>"><i class="fa fa-plus"></i> Add <?= $title; ?></button>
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
        <div class="modal fade modal-bookmark" id="addCouponModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add <?= $title; ?></h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <form class="form-bookmark" id="add-coupon-form">
                  <div class="row g-2">
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Coupon Vendors</label>
                      <select name="vendor_id" class="form-control" required>
                        <option value="">Select</option>
                        <?php foreach($vendors as $vendor){ ?>
                        <option value="<?= $vendor['id'] ?>"><?= $vendor['name']; ?></option>
                        <?php } ?>
                      </select>  
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Coupon Code</label>
                      <input class="form-control" name="coupon_code" id="coupon_code" type="text" 
                      value="<?= "OCP".substr(str_shuffle(str_repeat('0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ',6)),0,6); ?>" readonly
                      >
                    </div>
                    <div class="mb-3 mt-0 col-md-12">
                      <label for="bm-title">Banner</label>
                      <input class="form-control" name="banner" id="banner" type="file" >
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Start Date</label>
                      <input class="form-control" name="startdate" id="startdate" type="date" >
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">End Date</label>
                      <input class="form-control" name="enddate" id="enddate" type="date" >
                    </div>
                    <div class="mb-3 mt-0 col-md-12">
                      <label for="bm-title">Description</label>
                      <textarea class="form-control" name="description" id="editor"></textarea>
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
        <div class="modal fade modal-bookmark" id="editCouponModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Edit Coupon</h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <form class="form-bookmark" id="edit-coupon-form">
                  <div class="row g-2">
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Coupon Vendors</label>
                      <select id="e_vendor_id" name="vendor_id" class="form-control" required>
                        <option value="">Select</option>
                        <?php foreach($vendors as $vendor){ ?>
                        <option value="<?= $vendor['id'] ?>"><?= $vendor['name']; ?></option>
                        <?php } ?>
                      </select>  
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Coupon Code</label>
                      <input class="form-control" name="coupon_code" id="e_coupon_code" type="text" required="" readonly>
                    </div>
                    <div class="mb-3 mt-0 col-md-12">
                      <label for="bm-title">Banner</label>
                      <input class="form-control" name="banner" id="e_banner" type="file" >
                      <img id="bannerview" height="70" style="display:none;margin-top:20px">
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Start Date</label>
                      <input class="form-control" name="startdate" id="e_startdate" type="date" required="">
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">End Date</label>
                      <input class="form-control" name="enddate" id="e_enddate" type="date" required="">
                    </div>
                    <div class="mb-3 mt-0 col-md-12">
                      <label for="bm-title">Description</label>
                      <textarea class="form-control" name="description" id="editor2"></textarea>
                    </div>
                  </div>
                  <input type="hidden" name="id" id="eid">
                  <button class="btn btn-secondary" type="submit">Update</button>
                  <button class="btn btn-primary" type="button" data-bs-dismiss="modal">Cancel</button>
                </form>
              </div>
            </div>
          </div>
        </div>

<script>
$(document).ready(function(){
  $('#addCouponModal').modal({
           backdrop: 'static',
           keyboard: false
    })
    $('#editCouponModal').modal({
           backdrop: 'static',
           keyboard: false
    })
  $.ajax({
      url: "<?= base_url('coupon/viewCoupon'); ?>",
      method: "POST",
      data: '',
      success:function(res){
          $('#tb').html(res);
      }
  });
});
$("#add-coupon-form").submit(function(e){
  e.preventDefault();
  disableButton();
  var formData = new FormData(this);
  formData.append('description', ClassicEditor.getData());
  $.ajax({
      url: "<?php echo base_url('coupon/addCoupon'); ?>",
      method: "POST",
      data:  formData,
      cache: false,
      contentType: false,
      processData: false,
      success:function(res){
        enableButton();
        $('#addCouponModal').modal('toggle'); 
        $('#add-coupon-form')[0].reset();
        $('#tb').html(res);
      }
  });
});
function editCoupon(id)
{
  $.ajax({
      url: "<?php echo base_url('coupon/editCoupon'); ?>",
      method: "POST",
      data: {
          id:id
      },
      dataType: 'json',
      success:function(res){
        $("#eid").val(res.eid);
        $("#e_vendor_id option[value='"+res.vendor_id+"']").attr("selected", "selected");
        $("#e_coupon_code").val(res.coupon_code);
        $("#e_startdate").val(res.startdate);
        $("#e_enddate").val(res.enddate);
        UpdateEditor.setData(''+res.description+'');
         $("#bannerview").css('display','block');
         $("#bannerview").attr("src", ""+res.banner+"");
         $("#bannerview").val(res.banner);
      }
  });
};
$("#edit-coupon-form").submit(function(e){
  e.preventDefault();
  disableButton();
  var formData = new FormData(this);
  formData.append('description', UpdateEditor.getData());
  $.ajax({
      url: "<?php echo base_url('coupon/updateCoupon'); ?>",
      method: "POST",
      data:  formData,
      cache: false,
      contentType: false,
      processData: false,
      success:function(res){
        enableButton();
        $('#editCouponModal').modal('toggle'); 
        $('#tb').html(res);
      }
  });
});

</script>