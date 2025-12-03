<div class="modal-dialog modal-lg" role="document">
  <div class="modal-content">
    <div class="modal-header">
      <h5 class="modal-title" id="exampleModalLabel">Edit Notification</h5>
      <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
    </div>
    <div class="modal-body">
      <form class="form-bookmark" id="edit-notification-form">
        <div class="row g-2">
          <div class="mb-3 mt-0 col-md-12">
            <label for="bm-title">Title</label>
            <input class="form-control" id="e_title" type="text" required="" value="<?= $data['title']; ?>">
          </div>
          <div class="mb-3 mt-0 col-md-12">
            <label>Description</label>
            <textarea class="form-control" id="editor"><?= $data['description']; ?></textarea>
          </div>
        </div>
        <input id="id" type="hidden" value="<?= $data['id']; ?>">
        <button class="btn btn-secondary submit-btn" type="submit">Save</button>
        <button class="btn btn-primary" type="button" data-bs-dismiss="modal">Cancel</button>
      </form>
    </div>
  </div>
</div>
<script>
  $("#edit-notification-form").submit(function(e){
  e.preventDefault();
  $(".submit-btn").attr("disabled",true);       
  $(".submit-btn").html('<i class="fa fa-circle-o-notch fa-spin"></i> Saving...');
  $.ajax({
      url: "<?php echo base_url('notification/updateNotification'); ?>",
      method: "POST",
      data: {
          title:$('#e_title').val(),
          description:UpdateEditor.getData(),
          id:$('#id').val(),
      },
      success:function(res){
        $(".submit-btn").attr("disabled",false);       
        $(".submit-btn").html('Save');
        $('#editNotificationModal').modal('toggle'); 
        $('#tb').html(res);
        toastr.success("Updated Successfully");
      }
  });
});
$('#editNotificationModal').modal({
           backdrop: 'static',
           keyboard: false
    });
</script>