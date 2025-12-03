        <div class="page-body">
          <div class="container-fluid">
            <div class="page-title">
              <div class="row">
                <div class="col-6">
                  <h3><?= $title; ?></h3>
                </div>
                <!-- <div class="col-6">
                  <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.html">                                       <i data-feather="home"></i></a></li>
                    <li class="breadcrumb-item">Dashboard</li>
                    <li class="breadcrumb-item active">Bootstrap Border Table</li>
                  </ol>
                </div> -->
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
                    <button class="btn btn-success rounded " type="button" data-bs-toggle="modal" data-bs-target="#addCouponModal" data-bs-original-title="Add <?= $title; ?>"><i class="fa fa-plus"></i> Add <?= $title; ?></button>
                    <button id="delete_all" class="btn btn-danger btn-rounded"><i class="fa fa-trash"></i> Delete Selected</button>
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
                      <select name="vendor_id" class="form-control" >
                        <option value="">Select</option>
                        <?php foreach($vendors as $vendor){ ?>
                        <option value="<?= $vendor['id'] ?>"><?= $vendor['name']; ?></option>
                        <?php } ?>
                      </select>  
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Coupon Code</label>
                      <input class="form-control" name="coupon_code" id="coupon_code" type="text" >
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
                      <textarea class="form-control" name="description"></textarea>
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
        </div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.0/jquery.validate.js"></script>  

  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.0/additional-methods.min.js"></script>


<script>
//add coupon 
if ($("#add-coupon-form").length > 0) {
    $("#add-coupon-form").validate({
      
    rules: {
      vendor_id: {
        required: true,
        maxlength: 50
      },
      coupon_code:{
           required: true,
      },
        banner: {
        required: true,
        maxlength: 50
      },
      startdate:{
           required: true,
      },
        enddate: {
        required: true,
        maxlength: 50
      },
      description:{
           required: true,
      },
       
    },
   
    messages: {
        
      vendor_id: {
        required: "Please enter Vendor",
      },
      coupon_code: {
        required: "Please select Coupon code",
      },
      banner: {
        required: "Please enter Banner",
      },
      startdate: {
        required: "Please select Startdate",
      },
      enddate: {
        required: "Please enter Enddate",
      },
      description: {
        required: "Please select Description",
      },
    },
    submitHandler: function(form) {
    
     e.preventDefault();
  $.ajax({
      url: "<?php echo base_url('coupon/addCoupon'); ?>",
      method: "POST",
      data:  new FormData(this),
      cache: false,
      contentType: false,
      processData: false,
      success:function(res){
        $('#addCouponModal').modal('toggle'); 
        $('#add-coupon-form')[0].reset();
        $('#tb').html(res);
      }
  });
    }
  })
}



$(document).ready(function(){
  $.ajax({
      url: "<?= base_url('coupon/viewCoupon'); ?>",
      method: "POST",
      data: '',
      success:function(res){
          $('#tb').html(res);
      }
  });
});
// $("#add-coupon-form").submit(function(e){
//   e.preventDefault();
//   $.ajax({
//       url: "<?php echo base_url('coupon/addCoupon'); ?>",
//       method: "POST",
//       data:  new FormData(this),
//       cache: false,
//       contentType: false,
//       processData: false,
//       success:function(res){
//         $('#addCouponModal').modal('toggle'); 
//         $('#add-coupon-form')[0].reset();
//         $('#tb').html(res);
//       }
//   });
// });
function editCoupon(id)
{
  $.ajax({
      url: "<?php echo base_url('coupon/editCoupon'); ?>",
      method: "POST",
      data: {
          id:id
      },
      success:function(res){
        $('#editCouponModal').html(res); 
        $('#editCouponModal').modal('toggle'); 
      }
  });
};
function deleteCoupon(id)
{
  if (confirm('Are you sure?') == true) {
    $.ajax({
        url: "<?php echo base_url('coupon/deleteCoupon'); ?>",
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