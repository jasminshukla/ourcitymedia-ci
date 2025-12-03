<div class="modal-dialog modal-lg" role="document">
  <div class="modal-content">
    <div class="modal-header">
      <h5 class="modal-title" id="exampleModalLabel">Edit Advertisement Slot</h5>
      <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
    </div>
    <div class="modal-body">
      <form class="form-bookmark" id="edit-advertisement-slot-form">
        <div class="row g-2">
          <div class="mb-3 mt-0 col-md-6">
            <label for="bm-title">Slot Name</label>
            <input class="form-control" id="e_slot_name" type="text" value="<?= $data['slot_name']; ?>" required="">
          </div>
          <div class="mb-3 mt-0 col-md-6">
            <label for="bm-title">Slot Place</label>
            <input class="form-control" id="e_slot_place" type="text" value="<?= $data['slot_place']; ?>" required="">
          </div>
          <div class="mb-3 mt-0 col-md-6">
            <label for="bm-title">No. of slot</label>
            <input class="form-control" id="e_no_of_slot" type="number" value="<?= $data['no_of_slot']; ?>" required="">
          </div>
          <div class="mb-3 mt-0 col-md-6">
            <label for="bm-title">Banner Size</label>
            <input class="form-control" id="e_banner_size" type="text" value="<?= $data['banner_size']; ?>" required="">
          </div>
        </div>
        <input type="hidden" id="id" value="<?= $data['id']; ?>">
        <button class="btn btn-secondary" type="submit">Save</button>
        <button class="btn btn-primary" type="button" data-bs-dismiss="modal">Cancel</button>
      </form>
    </div>
  </div>
</div>
<script>
  $("#edit-advertisement-slot-form").submit(function(e){
  e.preventDefault();
  disableButton();
  $.ajax({
      url: "<?php echo base_url('advertisement/updateAdvertisementSlot'); ?>",
      method: "POST",
      data: {
          slot_name:$('#e_slot_name').val(),
          slot_place:$('#e_slot_place').val(),
          no_of_slot:$('#e_no_of_slot').val(),
          banner_size:$('#e_banner_size').val(),
          id:$('#id').val(),
      },
      success:function(res){
        enableButton();
        $('#editAdvertisementSlotModal').modal('toggle'); 
        $('#tb').html(res);
      }
  });
});
$('#editAdvertisementSlotModal').modal({
           backdrop: 'static',
           keyboard: false
    })
</script>