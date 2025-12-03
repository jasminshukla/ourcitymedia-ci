<div class="modal-dialog modal-lg" role="document">
  <div class="modal-content">
    <div class="modal-header">
      <h5 class="modal-title" id="exampleModalLabel">Edit Event Organizer</h5>
      <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
    </div>
    <div class="modal-body">
    <form class="form-bookmark" id="edit-event-organizer-form">
      <div class="row g-2">
        <div class="mb-3 mt-0 col-md-6">
          <label for="bm-title">Name</label>
          <input class="form-control" id="e_name" type="text" value="<?= $data['name']; ?>" required="">
        </div>
        <div class="mb-3 mt-0 col-md-6">
          <label for="bm-title">Detail</label>
          <input class="form-control" id="e_detail" type="text" value="<?= $data['detail']; ?>" required="">
        </div>
        <div class="mb-3 mt-0 col-md-12">
          <label for="bm-title">Company name</label>
          <input class="form-control" id="e_company_name" type="text" value="<?= $data['company_name']; ?>" required="">
        </div>
        <div class="mb-3 mt-0 col-md-12">
          <label>Company address</label>
          <textarea class="form-control" id="e_company_address" required=""><?= $data['company_address']; ?></textarea>
        </div>
        <div class="mb-3 mt-0 col-md-6">
          <?php 
            $mob = explode(' ', $data['mobile']);
            $ccode = $mob[0];
            $contact = $mob[1];
            ?>
          <label for="bm-title">Country Code</label>
            <select class="form-control select2" name="e_ccode"  id="e_ccode" required>
                <option value="">Select</option>
                <?php foreach (getCountryWithPhoneCode() as $ccodekey => $ccodevalue): ?>
                    <option data-atr="<?= $ccodevalue['code'].' +'.$ccodevalue['phone']?>" data-ctr="<?= $ccodevalue['name'].' (+'.$ccodevalue['phone'].')' ?>" value="<?= $ccodevalue['phone'] ?>"  <?php if($ccodevalue['phone'] == $ccode){ echo "selected"; } ?>  ><?= $ccodevalue['name'].' (+'.$ccodevalue['phone'].')' ?></option>
                <?php endforeach ?>   
            </select>
        </div>
        <div class="mb-3 mt-0 col-md-6">
          <label for="bm-title">Mobile</label>
          <input name="mobile"  id="e_mobile" class="form-control" type="text" pattern="[1-9]{1}[0-9]{9}" title="Enter 10 digit mobile number" placeholder="Mobile number" value="<?= $contact; ?>" required>
        </div>
        <div class="mb-3 mt-0 col-md-6">
          <label for="bm-title">Email</label>
          <input class="form-control" id="e_email" type="email" value="<?= $data['email']; ?>">
        </div>
        <div class="mb-3 mt-0 col-md-6">
          <label for="bm-title">GST</label>
          <input class="form-control" id="e_gst" type="number" value="<?= $data['gst']; ?>">
        </div>
      
      </div>
      <input id="e_id" type="hidden" value="<?= $data['id']; ?>">
      <button class="btn btn-secondary" type="submit">Save</button>
      <button class="btn btn-primary" type="button" data-bs-dismiss="modal">Cancel</button>
    </form>
    </div>
  </div>
</div>
<script>
  $("#edit-event-organizer-form").submit(function(e){
  e.preventDefault();
  disableButton();
  $.ajax({
      url: "<?php echo base_url('events/updateEventOrganizer'); ?>",
      method: "POST",
      data: {
        name:$('#e_name').val(),
        detail:$('#e_detail').val(),
        company_name:$('#e_company_name').val(),
        company_address:$('#e_company_address').val(),
        mobile:'+'+$('#e_ccode').val()+' '+$('#e_mobile').val(),
        email:$('#e_email').val(),
        gst:$('#e_gst').val(),
        id:$('#e_id').val(),
      },
      success:function(res){
        enableButton();
        $('#editEventOrganizerModal').modal('toggle'); 
        $('#tb').html(res);
      }
  });
});
$('#editEventOrganizerModal').modal({
           backdrop: 'static',
           keyboard: false
    })
</script>