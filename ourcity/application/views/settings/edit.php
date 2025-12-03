<div class="modal-dialog modal-lg" role="document">
  <div class="modal-content">
    <div class="modal-header">
      <h5 class="modal-title" id="exampleModalLabel">Edit News City</h5>
      <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
    </div>
    <div class="modal-body">
      <form class="form-bookmark" id="edit-news-city-form">
        <div class="row g-2">
          <div class="mb-3 mt-0 col-md-6">
            <label for="bm-title">Name</label>
            <input class="form-control" name="name" type="text" value="<?= $data['name'] ?>" required="">
          </div>
          <div class="mb-3 mt-0 col-md-6">
            <label for="bm-title">Icon</label>
            <input class="form-control" name="icon" type="file" value="<?= $data['icon'] ?>">
            <?php if(!empty($data['icon'])) { ?>
                <img src="<?= base_url('assets/uploads/'.$data['icon'].'');?>" alt="<?= $data['icon']; ?>" height="50">
            <?php } ?> 
          </div>
          <div class="mb-3 mt-0 col-md-12">
            <label for="bm-title">Description</label>
            <textarea class="form-control" name="description"><?= $data['description']; ?></textarea>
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
  $("#edit-news-city-form").submit(function(e){
  e.preventDefault();
  disableButton();
  $.ajax({
      url: "<?php echo base_url('master/updateNewsCity'); ?>",
      method: "POST",
      data:  new FormData(this),
      cache: false,
      contentType: false,
      processData: false,
      success:function(res){
        $('#editNewsCityModal').modal('toggle'); 
        $('#tb').html(res);
      }
  });
});
</script>