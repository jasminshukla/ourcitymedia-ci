<div class="modal-dialog modal-lg" role="document">
  <div class="modal-content">
    <div class="modal-header">
      <h5 class="modal-title" id="exampleModalLabel">Edit News</h5>
      <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
    </div>
    <div class="modal-body">
    <form class="form-bookmark" id="edit-news-form">
                  <div class="row g-2">
                    <div class="mt-0 col-md-12">
                      <p id="error"></p>
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Category</label>
                      <select name="category_id" class="form-control">
                        <option value="">Select</option>
                        <?php foreach($categories as $category){ ?>
                        <option value="<?= $category['id']; ?>" <?= ($data['category_id'] == $category['id']) ? "selected" : ""; ?>><?= $category['name']; ?></option>
                        <?php } ?>
                      </select>
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Language</label>
                      <select name="language_id" class="form-control">
                        <option value="">Select</option>
                        <?php foreach($languages as $language){ ?>
                        <option value="<?= $language['id']; ?>" <?= ($data['language_id'] == $language['id']) ? "selected" : ""; ?>><?= $language['name']; ?></option>
                        <?php } ?>
                      </select>
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">City</label>
                      <select name="city_id" class="form-control" required>
                        <option value="">Select</option>
                        <?php foreach($cities as $city){ ?>
                        <option value="<?= $city['id']; ?>" <?= ($data['city_id'] == $city['id']) ? "selected" : ""; ?>><?= $city['name']; ?></option>
                        <?php } ?>
                      </select>
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Date</label>
                      <input name="date" type="date" class="form-control" value="<?= $data['date']; ?>" required>
                    </div>
                    <div class="mb-3 mt-0 col-md-12">
                      <label for="bm-title">Image</label>
                      <input class="form-control" name="media" type="file" value="<?= $data['media_url'] ?>">
                      <?php if(!empty($data['media_url'])) { ?>
                          <img src="<?= base_url('assets/uploads/'.$data['media_url'].'');?>" alt="<?= $data['media_url']; ?>" height="50">
                      <?php } ?> 
                    </div>
                    <div class="mb-3 mt-0 col-md-12">
                      <label for="bm-title">Title</label>
                      <textarea class="form-control" name="title" required=""><?= $data['title']; ?></textarea>
                    </div>
                    <div class="mb-3 mt-0 col-md-12">
                      <label for="bm-title">Description</label>
                      <textarea class="form-control" name="description"><?= $data['description']; ?></textarea>
                    </div>
                  </div>
                  <input class="form-control" name="id" type="hidden" value="<?= $data['id']; ?>">
                  <button class="btn btn-secondary" type="submit">Save</button>
                  <button class="btn btn-primary" type="button" data-bs-dismiss="modal">Cancel</button>
                </form>
    </div>
  </div>
</div>
<script>
  $("#edit-news-form").submit(function(e){
  e.preventDefault();
  disableButton();
  $.ajax({
      url: "<?php echo base_url('news/updateNews'); ?>",
      method: "POST",
      data:  new FormData(this),
      cache: false,
      contentType: false,
      processData: false,
      success:function(res){
        $('#editNewsModal').modal('toggle'); 
        $('#tb').html(res);
      }
  });
});
</script>