<div class="modal-dialog modal-lg" role="document">
  <div class="modal-content">
    <div class="modal-header">
      <h5 class="modal-title" id="exampleModalLabel">Edit Advertisement</h5>
      <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
    </div>
    <div class="modal-body">
      <form class="form-bookmark" id="edit-advertisement-form">
        <div class="row g-2">
          <div class="mb-3 mt-0 col-md-6">
            <label for="bm-title">Advertisement Slot</label>
            <select name="slot_id" class="form-control" required>
              <option value="">Select</option>
              <?php foreach($slots as $slot){ ?>
              <option value="<?= $slot['id'] ?>" <?= ($data['slot_id'] == $slot['id']) ? "selected" : ""; ?>><?= $slot['slot_name']; ?></option>
              <?php } ?>
            </select>  
          </div>
          <div class="mb-3 mt-0 col-md-6">
            <label for="bm-title">Advertiser</label>
            <select name="advertiser_id" class="form-control" required>
              <option value="">Select</option>
              <?php foreach($advertisers as $advertiser){ ?>
              <option value="<?= $advertiser['id'] ?>" <?= ($data['advertiser_id'] == $advertiser['id']) ? "selected" : ""; ?>><?= $advertiser['name']; ?></option>
              <?php } ?>
            </select>  
          </div>
          <div class="mb-3 mt-0 col-md-12">
            <label for="bm-title">Banner</label>
            <input class="form-control" name="banner" id="banner" type="file" value="<?= $data['banner']; ?>">
            <?php if(!empty($data['banner'])) { ?>
                <img src="<?= base_url('assets/uploads/'.$data['banner'].'');?>" alt="<?= $data['banner']; ?>" height="50">
            <?php } ?> 
          </div>
          <div class="mb-3 mt-0 col-md-6">
            <label for="bm-title">Start Date</label>
            <input class="form-control" name="startdate" id="startdate" type="date" value="<?= $data['startdate']; ?>" required="">
          </div>
          <div class="mb-3 mt-0 col-md-6">
            <label for="bm-title">End Date</label>
            <input class="form-control" name="enddate" id="enddate" type="date" value="<?= $data['enddate']; ?>" required="">
          </div>
          <div class="mb-3 mt-0 col-md-12">
            <label for="bm-title">Description</label>
            <textarea class="form-control" name="description"><?= $data['description']; ?></textarea>
          </div>
        </div>
        <input class="form-control" name="id" id="id" type="hidden" value="<?= $data['id']; ?>">
        <button class="btn btn-secondary" type="submit">Save</button>
        <button class="btn btn-primary" type="button" data-bs-dismiss="modal">Cancel</button>
      </form>
    </div>
  </div>
</div>
<script>
  $("#edit-advertisement-form").submit(function(e){
  e.preventDefault();
  $.ajax({
      url: "<?php echo base_url('advertisement/updateAdvertisement'); ?>",
      method: "POST",
      data:  new FormData(this),
      cache: false,
      contentType: false,
      processData: false,
      success:function(res){
        $('#editAdvertisementModal').modal('toggle'); 
        $('#tb').html(res);
      }
  });
});
</script>