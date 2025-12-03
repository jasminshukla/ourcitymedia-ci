<div class="modal-dialog modal-lg" role="document">
  <div class="modal-content">
    <div class="modal-header">
      <h5 class="modal-title" id="exampleModalLabel">Edit News Language</h5>
      <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
    </div>
    <div class="modal-body">
      <form class="form-bookmark" id="edit-news-language-form">
        <div class="row g-2">
          <div class="mb-3 mt-0 col-md-4">
            <label for="bm-title">Name</label>
            <input class="form-control" name="name" type="text" value="<?= $data['name'] ?>" required="">
          </div>
          <div class="mb-3 mt-0 col-md-4">
            <label for="bm-title">Short name</label>
            <input class="form-control" name="shortname" id="shortname" type="text" value="<?= $data['shortname'] ?>">
          </div>
          <div class="mb-3 mt-0 col-md-4">
            <label for="bm-title">Icon(120x120)</label>
            <input class="form-control" name="icon" type="file" value="<?= $data['icon'] ?>">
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
<script>
  $("#edit-news-language-form").submit(function(e){
  e.preventDefault();
  disableButton();
  $.ajax({
      url: "<?php echo base_url('master/updateNewsLanguage'); ?>",
      method: "POST",
      data:  new FormData(this),
      cache: false,
      contentType: false,
      processData: false,
      success:function(res){
        enableButton();
        $('#editNewsLanguageModal').modal('toggle'); 
        $('#tb').html(res);
      }
  });
});
$('#editNewsLanguageModal').modal({
           backdrop: 'static',
           keyboard: false
    })
</script>