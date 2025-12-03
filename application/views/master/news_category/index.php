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
                    <button class="btn btn-success rounded " type="button" data-bs-toggle="modal" data-bs-target="#addNewsCategoryModal" data-bs-original-title="Add <?= $title; ?>"><i class="fa fa-plus"></i> Add <?= $title; ?></button>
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
        <div class="modal fade modal-bookmark" id="addNewsCategoryModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add <?= $title; ?></h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <form class="form-bookmark" id="add-news-category-form">
                  <div class="row g-2">
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Name</label>
                      <input class="form-control" name="name" id="name" type="text" required="">
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Icon (350x70)</label>
                      <input class="form-control" name="icon" id="icon" type="file" required="">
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
        <div class="modal fade modal-bookmark" id="editNewsCategoryModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        </div>
<input type="hidden" class="icon-flag" value="1">
<script>
$(document).ready(function(){
  $('#addNewsCategoryModal').modal({
           backdrop: 'static',
           keyboard: false
    })
  $.ajax({
      url: "<?= base_url('master/viewNewsCategory'); ?>",
      method: "POST",
      data: '',
      success:function(res){
          $('#tb').html(res);
      }
  });
});
$("#add-news-category-form").submit(function(e){
  e.preventDefault();
  disableButton();
  // if($('.icon-flag').val() == '1'){
  //   toastr.error('Image dimension should be 350x70');
  //   return false;
  // }
  $.ajax({
      url: "<?php echo base_url('master/addNewsCategory'); ?>",
      method: "POST",
      data:  new FormData(this),
      cache: false,
      contentType: false,
      processData: false,
      success:function(res){
        enableButton();
        $('#addNewsCategoryModal').modal('toggle'); 
        $('#add-news-category-form')[0].reset();
        $('#tb').html(res);
      }
  });
});
function editNewsCategory(id)
{
  $.ajax({
      url: "<?php echo base_url('master/editNewsCategory'); ?>",
      method: "POST",
      data: {
          id:id
      },
      success:function(res){
        $('#editNewsCategoryModal').html(res); 
        $('#editNewsCategoryModal').modal('toggle'); 
        $('.e-icon-flag').val('0');
      }
  });
};
function deleteNewsCategory(id)
{
  if (confirm('Are you sure?') == true) {
    $.ajax({
        url: "<?php echo base_url('master/deleteNewsCategory'); ?>",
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
// var _URL = window.URL || window.webkitURL;
// $("#icon").change(function (e) {
//     var file, img;
//     if ((file = this.files[0])) {
//         img = new Image();
//         var objectUrl = _URL.createObjectURL(file);
//         img.onload = function () {
//             if(this.width!==350 || this.height!==70 )
//             {
//               $('.icon-flag').val('1');
//               toastr.error('Image dimension should be 350x70');
//               _URL.revokeObjectURL(objectUrl);
//             }
//             else{
//                     $('.icon-flag').val('0');
//             }
//         };
//         img.src = objectUrl;
//     }

// });

</script>