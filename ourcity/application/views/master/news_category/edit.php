<div class="modal-dialog modal-lg" role="document">
  <div class="modal-content">
    <div class="modal-header">
      <h5 class="modal-title" id="exampleModalLabel">Edit News Category</h5>
      <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
    </div>
    <div class="modal-body">
      <form class="form-bookmark" id="edit-news-category-form">
        <div class="row g-2">
          <div class="mb-3 mt-0 col-md-6">
            <label for="bm-title">Name</label>
            <input class="form-control" name="name" type="text" value="<?= $data['name'] ?>" required="">
          </div>
          <div class="mb-3 mt-0 col-md-6">
            <label for="bm-title">Icon (350x70)</label>
            <input class="form-control" name="icon" id="e_icon" type="file" value="<?= $data['icon'] ?>">
            <?php if(!empty($data['icon'])) { ?>
                <img src="<?= base_url('assets/uploads/'.$data['icon'].'');?>" alt="<?= $data['icon']; ?>" height="50">
            <?php } ?> 
          </div>
        </div>
        <input type="hidden" name="id" value="<?= $data['id']; ?>">
        <button class="btn btn-secondary" type="submit">Save</button>
        <button class="btn btn-primary" type="button" data-bs-dismiss="modal">Cancel</button>
      </form>
    </div>
  </div>
</div>
<input type="hidden" class="e-icon-flag" value="1">
<script>
  $("#edit-news-category-form").submit(function(e){
  e.preventDefault();
  disableButton();
  if($('.e-icon-flag').val() == '1'){
    toastr.error('Image dimension should be 350x70');
    return false;
  }
  $.ajax({
      url: "<?php echo base_url('master/updateNewsCategory'); ?>",
      method: "POST",
      data:  new FormData(this),
      cache: false,
      contentType: false,
      processData: false,
      success:function(res){
        enableButton();
        $('#editNewsCategoryModal').modal('toggle'); 
        $('#tb').html(res);
      }
  });
});
$("#e_icon").change(function (e) {
    var file, img;
    if ((file = this.files[0])) {
        img = new Image();
        var objectUrl = _URL.createObjectURL(file);
        img.onload = function () {
            if(this.width!==350 || this.height!==70 )
            {
              $('.e-icon-flag').val('1');
              toastr.error('Image dimension should be 350x70');
              _URL.revokeObjectURL(objectUrl);
            }
            else{
                    $('.e-icon-flag').val('0');
            }
        };
        img.src = objectUrl;
    }

});
$('#editNewsCategoryModal').modal({
           backdrop: 'static',
           keyboard: false
    })
</script>