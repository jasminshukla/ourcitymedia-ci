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
                    <button class="btn btn-success rounded add-btn" type="button" data-bs-toggle="modal" data-bs-target="#addCouponCategoryModal" data-bs-original-title="Add <?= $title; ?>"><i class="fa fa-plus"></i> Add <?= $title; ?></button>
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
        <div class="modal fade modal-bookmark" id="addCouponCategoryModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add <?= $title; ?></h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <form class="form-bookmark" id="add-coupon-category-form">
                  <div class="row g-2">
                    <div class="mb-3 mt-0 col-md-12">
                      <label for="bm-title">Category Name <span class="text-danger">*</span></label>
                      <input class="form-control" name="name" id="name" type="text" required>
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Icon</label>
                      <input class="form-control" name="icon" id="icon" type="file">
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Banner</label>
                      <input class="form-control" name="banner" id="banner" type="file">
                    </div>
                    <div class="mb-3 mt-0 col-md-12">
                      <label for="bm-title">Description</label>
                      <textarea class="form-control" id="editor"></textarea>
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
        <div class="modal fade modal-bookmark" id="editCouponCategoryModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Edit Coupon Category</h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <form class="form-bookmark" id="edit-coupon-category-form">
                  <div class="row g-2">
                  <div class="mb-3 mt-0 col-md-12">
                      <label for="bm-title">Category Name <span class="text-danger">*</span></label>
                      <input class="form-control" name="name" id="e_name" type="text" required>
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Icon</label>
                      <input class="form-control" name="icon" id="e_icon" type="file" >
                      <img id="iconview" height="70" style="display:none;margin-top:20px">
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Banner</label>
                      <input class="form-control" name="banner" id="e_banner" type="file" >
                      <img id="bannerview" height="70" style="display:none;margin-top:20px">
                    </div>
                    <div class="mb-3 mt-0 col-md-12">
                      <label for="bm-title">Description</label>
                      <textarea class="form-control" id="editor2"></textarea>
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
<input type="hidden" class="icon-flag" value="1">
<input type="hidden" class="e-icon-flag" value="1">
<input type="hidden" class="banner-flag" value="1">
<input type="hidden" class="e-banner-flag" value="1">
<script>
$(document).ready(function(){
  $('#addCouponCategoryModal').modal({
           backdrop: 'static',
           keyboard: false
    })
    $('#editCouponCategoryModal').modal({
           backdrop: 'static',
           keyboard: false
    })
  $.ajax({
      url: "<?= base_url('vendor_c/viewCouponCategory'); ?>",
      method: "POST",
      data: '',
      success:function(res){
          $('#tb').html(res);
      }
  });
});
$("#add-coupon-category-form").submit(function(e){
  e.preventDefault();
  disableButton();
  // if($('.icon-flag').val() == '1'){
  //   toastr.error('Icon dimension should be 148x148');
  //   return false;
  // }
  // if($('.banner-flag').val() == '1'){
  //   toastr.error('Banner dimension should be 1920x500');
  //   return false;
  // }
  var formData = new FormData(this);
  formData.append('description', ClassicEditor.getData());
  $.ajax({
      url: "<?php echo base_url('vendor_c/addCouponCategory'); ?>",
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
          $('#addCouponCategoryModal').modal('toggle'); 
          $('#add-coupon-category-form')[0].reset();
          $('#tb').load('<?= base_url('vendor_c/viewCouponCategory'); ?>');
          toastr.success(res.msg);
        }
        else
        {
          toastr.error(res.msg);
        }
      }
  });
});
function editCouponCategory(id)
{
    $('.e-icon-flag').val('0');
    $('.e-banner-flag').val('0');
  $.ajax({
      url: "<?php echo base_url('vendor_c/editCouponCategory'); ?>",
      method: "POST",
      data: {
          id:id
      },
      dataType: 'json',
      success:function(res){
        $("#eid").val(res.eid);
        $("#e_name").val(res.name);
        UpdateEditor.setData(''+res.description+'');
         $("#iconview").css('display','block');
         $("#iconview").attr("src", ""+res.icon+"");
         $("#iconview").val(res.icon);

         $("#bannerview").css('display','block');
         $("#bannerview").attr("src", ""+res.banner+"");
         $("#bannerview").val(res.banner);
      }
  });
};
$("#edit-coupon-category-form").submit(function(e){
  e.preventDefault();
  disableButton();
  // if($('.e-icon-flag').val() == '1'){
  //   toastr.error('Icon dimension should be 148x148');
  //   return false;
  // }
  // if($('.e-banner-flag').val() == '1'){
  //   toastr.error('Banner dimension should be 1920x500');
  //   return false;
  // }
  var formData = new FormData(this);
  formData.append('description', UpdateEditor.getData());
  $.ajax({
      url: "<?php echo base_url('vendor_c/updateCouponCategory'); ?>",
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
          $('#editCouponCategoryModal').modal('toggle'); 
          $('#tb').load('<?= base_url('vendor_c/viewCouponCategory'); ?>');
          toastr.success(res.msg);
        }
        else
        {
          toastr.error(res.msg);
        }
      }
  });
});
// var _URL = window.URL || window.webkitURL;
// $("#icon").change(function (e) {
//     var file, img;
//     if ((file = this.files[0])) {
//         img = new Image();
//         var objectUrl = _URL.createObjectURL(file);
//         img.onload = function () {
//             if(this.width!==148 || this.height!==148 )
//             {
//               $('.icon-flag').val('1');
//               toastr.error('Image dimension should be 148x148');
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
//             if(this.width!==148 || this.height!==148 )
//             {
//               $('.e-icon-flag').val('1');
//               toastr.error('Image dimension should be 148x148');
//               _URL.revokeObjectURL(objectUrl);
//             }
//             else{
//                     $('.e-icon-flag').val('0');
//             }
//         };
//         img.src = objectUrl;
//     }

// });
//Banner
// $("#banner").change(function (e) {
//     var file, img;
//     if ((file = this.files[0])) {
//         img = new Image();
//         var objectUrl = _URL.createObjectURL(file);
//         img.onload = function () {
//             if(this.width!==1920 || this.height!==500 )
//             {
//               $('.banner-flag').val('1');
//               toastr.error('Banner dimension should be 1920x500');
//               _URL.revokeObjectURL(objectUrl);
//             }
//             else{
//                     $('.banner-flag').val('0');
//             }
//         };
//         img.src = objectUrl;
//     }

// });
// $("#e_banner").change(function (e) {
//     var file, img;
//     if ((file = this.files[0])) {
//         img = new Image();
//         var objectUrl = _URL.createObjectURL(file);
//         img.onload = function () {
//             if(this.width!==1920 || this.height!==500 )
//             {
//               $('.e-banner-flag').val('1');
//               toastr.error('Banner dimension should be 1920x500');
//               _URL.revokeObjectURL(objectUrl);
//             }
//             else{
//                     $('.e-banner-flag').val('0');
//             }
//         };
//         img.src = objectUrl;
//     }

// });
</script>