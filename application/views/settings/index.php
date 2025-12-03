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
     
         </div>
       </div>
        </div>
        <div class="card-body">
        <form class="form-bookmark" id="edit-settings-form">
        <div class="row g-2">
          <div class="mb-3 mt-0 col-md-12">
            <label for="bm-title">Icon(1024x542)</label>
            <input class="form-control" name="icon" id="icon" type="file">
            <?php if(!empty($data['icon'])){ ?>
              <img height="50" src="<?= base_url('assets/uploads/'.$data['icon'].'') ?>">
             <?php } ?>
          </div>
          <div class="mb-3 mt-0 col-md-6">
            <label for="bm-title">Phone1</label>
            <input class="form-control" name="phone1" type="number" value="<?= $data['phone1']; ?>">
          </div>
          <div class="mb-3 mt-0 col-md-6">
            <label for="bm-title">Phone2</label>
            <input class="form-control" name="phone2" type="number" value="<?= $data['phone2']; ?>">
          </div>
          <div class="mb-3 mt-0 col-md-6">
            <label for="bm-title">Email1</label>
            <input class="form-control" name="email1" type="email" value="<?= $data['email1']; ?>">
          </div>
          <div class="mb-3 mt-0 col-md-6">
            <label for="bm-title">Email2</label>
            <input class="form-control" name="email2" type="email" value="<?= $data['email2']; ?>">
          </div>
          <div class="mb-3 mt-0 col-md-6">
            <label for="bm-title">Title</label>
            <input class="form-control" name="title" type="text" value="<?= $data['title']; ?>">
          </div>
          <div class="mb-3 mt-0 col-md-6">
            <label for="bm-title">Keyword</label>
            <input class="form-control" name="keyword" type="text" value="<?= $data['keyword']; ?>">
          </div>
          <div class="mb-3 mt-0 col-md-12">
            <label for="bm-title">Address</label>
            <textarea class="form-control" name="address"><?= $data['address']; ?></textarea>
          </div>
        </div>
        <button class="btn btn-primary" type="submit">Update</button>
      </form>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- Container-fluid Ends-->
</div>

<script>

$("#edit-settings-form").submit(function(e){
  e.preventDefault();
  disableButton();
  var formData = new FormData(this);
    $.ajax({
      url: "<?php echo base_url('settings/updateSettings'); ?>",
      method: "POST",
      data:  formData,
      cache: false,
      contentType: false,
      processData: false,
      success:function(res){
        location.reload();
      }
    });
});


</script>