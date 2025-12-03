<div class="modal-dialog modal-lg" role="document">
  <div class="modal-content">
    <div class="modal-header">
      <h5 class="modal-title" id="exampleModalLabel">Edit Event Category</h5>
      <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
    </div>
    <div class="modal-body">
      <form class="form-bookmark" id="edit-form">
        <div class="row g-2">
          <div class="mb-3 mt-0 col-md-6">
            <label for="bm-title">Name</label>
            <input class="form-control" name="name" type="text" value="<?= $data['name'] ?>" required="">
          </div>
          <div class="mb-3 mt-0 col-md-6">
            <label for="bm-title">Email Id</label>
            <input class="form-control" name="email" id="email" type="email" value="<?= $data['email'] ?>" required>
          </div>
          <div class="mb-3 mt-0 col-md-6">
            <label for="bm-title">Icon(350x70)</label>
            <input class="form-control" name="icon" type="file" value="<?= $data['icon'] ?>">
            <?php if(!empty($data['icon'])) { ?>
                <img src="<?= base_url('assets/uploads/'.$data['icon'].'');?>" alt="<?= $data['icon']; ?>" height="50">
            <?php } ?> 
          </div>
          
          <div class="mb-3 mt-0 col-md-6">
            <label for="bm-title">Insta Url</label>
            <input class="form-control" name="insta_url" id="insta_url" type="text" value="<?= $data['insta_url'] ?>">
          </div>
          <div class="mb-3 mt-0 col-md-6">
            <label for="bm-title">Facebook Url</label>
            <input class="form-control" name="fb_url" id="fb_url" type="text" value="<?= $data['fb_url'] ?>">
          </div>
          <div class="mb-3 mt-0 col-md-6">
            <label for="bm-title">Twitter Url</label>
            <input class="form-control" name="twitter_url" id="twitter_url" type="text" value="<?= $data['twitter_url'] ?>">
          </div>
          <div class="mb-3 mt-0 col-md-6">
            <label for="bm-title">Youtube Url</label>
            <input class="form-control" name="youtube_url" id="youtube_url" type="text" value="<?= $data['youtube_url'] ?>">
          </div>
        </div>
        <input type="hidden" name="id" value="<?= $data['id']; ?>">
        <button class="btn btn-secondary" type="submit">Save</button>
        <button class="btn btn-primary" type="button" data-bs-dismiss="modal">Cancel</button>
      </form>
    </div>
  </div>
</div>
<script>
  $("#edit-form").submit(function(e){
  e.preventDefault();
  disableButton();
  $.ajax({
      url: "<?php echo base_url('master/updateAuthor'); ?>",
      method: "POST",
      data:  new FormData(this),
      dataType: 'json',
      cache: false,
      contentType: false,
      processData: false,
      success:function(res){
        if(res.return){
          toastr.success(res.msg);
          enableButton();
          $('#editModal').modal('toggle'); 
          $('#tb').load("<?= base_url('master/viewAuhtor'); ?>");
        }else{
          enableButton();
          toastr.error(res.msg);
        }
        
      }
  });
});
$('#editModal').modal({
           backdrop: 'static',
           keyboard: false
    })
</script>