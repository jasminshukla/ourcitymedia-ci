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
                    <button class="btn btn-success rounded add-btn" type="button" data-bs-toggle="modal" data-bs-target="#addAdvertisementModal" data-bs-original-title="Add <?= $title; ?>"><i class="fa fa-plus"></i> Add <?= $title; ?></button>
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
        <div class="modal fade modal-bookmark" id="addAdvertisementModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add <?= $title; ?></h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <form class="form-bookmark" id="add-advertisement-form">
                  <div class="row g-2">
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Advertisement Slot</label>
                      <select name="slot_id" class="form-control" required>
                        <option value="">Select</option>
                        <?php foreach($slots as $slot){ ?>
                        <option value="<?= $slot['id'] ?>"><?= $slot['slot_name']; ?></option>
                        <?php } ?>
                      </select>  
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Advertiser</label>
                      <select name="advertiser_id" class="form-control" required>
                        <option value="">Select</option>
                        <?php foreach($advertisers as $advertiser){ ?>
                        <option value="<?= $advertiser['id'] ?>"><?= $advertiser['name']; ?></option>
                        <?php } ?>
                      </select>  
                    </div>
                    <div class="mb-3 mt-0 col-md-12">
                      <label for="bm-title">Banner (350x170)</label>
                      <input class="form-control" name="banner" id="banner" type="file" required="">
                    </div>
                    <div class="mb-3 mt-0 col-md-12">
                      <label for="bm-title">Link</label>
                      <input class="form-control" name="link" id="link" type="text" required="">
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Start Date</label>
                      <input class="form-control" name="startdate" id="startdate" type="date">
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">End Date</label>
                      <input class="form-control" name="enddate" id="enddate" type="date">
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
        <div class="modal fade modal-bookmark" id="editAdvertisementModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        </div>

<input type="hidden" class="banner-flag" value="1">
<script>
$(document).ready(function(){
  $('#addAdvertisementModal').modal({
           backdrop: 'static',
           keyboard: false
    })
  $.ajax({
      url: "<?= base_url('advertisement/viewAdvertisement'); ?>",
      method: "POST",
      data: '',
      success:function(res){
          $('#tb').html(res);
      }
  });
});
$("#add-advertisement-form").submit(function(e){
  e.preventDefault();
  disableButton();
  // if($('.banner-flag').val() == '1'){
  //   toastr.error('Image dimension should be 350x170');
  //   return false;
  // }
  var formData = new FormData(this);
  formData.append('description', ClassicEditor.getData());
  $.ajax({
      url: "<?php echo base_url('advertisement/addAdvertisement'); ?>",
      method: "POST",
      data:  formData,
      cache: false,
      contentType: false,
      processData: false,
      success:function(res){
        enableButton();
        $('#addAdvertisementModal').modal('toggle'); 
        $('#add-advertisement-form')[0].reset();
        $('#tb').html(res);
      }
  });
});
function editAdvertisement(id)
{
  $.ajax({
      url: "<?php echo base_url('advertisement/editAdvertisement'); ?>",
      method: "POST",
      data: {
          id:id
      },
      success:function(res){
        $('#editAdvertisementModal').html(res); 
        $('#editAdvertisementModal').modal('toggle'); 
        // $('.e-banner-flag').val('0');
      }
  });
};
// var _URL = window.URL || window.webkitURL;
// $("#banner").change(function (e) {
//     var file, img;
//     if ((file = this.files[0])) {
//         img = new Image();
//         var objectUrl = _URL.createObjectURL(file);
//         img.onload = function () {
//             if(this.width!==350 || this.height!==170 )
//             {
//               // $('.banner-flag').val('1');
//               toastr.error('Image dimension should be 350x170');
//               _URL.revokeObjectURL(objectUrl);
//             }
//             else{
//               // $('.banner-flag').val('0');
//             }
//         };
//         img.src = objectUrl;
//     }

// });
</script>