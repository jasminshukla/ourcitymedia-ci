<style>
  .ck-editor__editable_inline {
    min-height: 150px;
}
</style>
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
                    <form class="form-bookmark" id="send-mail-form">
                      <div class="row">
                        <div class="mb-3 mt-0 col-md-12">
                          <label for="bm-title">Subject</label>
                          <input type="text" class="form-control" name="subject" required>
                        </div>
                        <div class="mb-3 mt-0 col-md-12">
                          <label for="bm-title">Message</label>
                          <textarea class="form-control" name="message" id="editor"></textarea>
                        </div>
                        <div class="mb-3 mt-0 col-md-12">
                          <label for="bm-title">To</label>
                          <select class="form-control" name="to" onchange="handleMail(this.value)" required>
                            <option value="">Select</option>
                            <option value="subscribed">Subscribed users</option>
                            <option value="all">All users</option>
                            <option value="custom">Custom</option>
                          </select>
                        </div>
                        <div class="mb-3 mt-0 col-md-12 email-div" style="display:none">
                          <label for="bm-title">Enter emails</label>
                          <textarea class="form-control" name="to_emails" id="to_emails" placeholder="abc@gmail.com,xyz@gmail.com"></textarea>
                        </div>
                      </div>
                      <button class="btn btn-secondary send-submit-btn" type="submit">Preview</button>
                    </form>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-- Container-fluid Ends-->
        </div>
        <!-- Booking Modal -->
        <div class="modal fade modal-bookmark" id="previewModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
          
        </div>
<script>
 function handleMail(type){
    if(type == 'custom'){
      $('.email-div').show();
         $('#to_emails').attr('required');
    }else{
      $('.email-div').hide();
      $('#to_emails').removeAttr('required');
    }
 }
 $("#send-mail-form").submit(function(e){
  e.preventDefault();
  disableButton();
  var formData = new FormData(this);
  formData.append('message', ClassicEditor.getData());
  $.ajax({
      url: "<?php echo base_url('mail/previewMail'); ?>",
      method: "POST",
      data:  formData,
      cache: false,
      contentType: false,
      processData: false,
      success:function(res){
        enableButton();
          $('#previewModal').html(res); 
          $('#previewModal').modal('toggle');
      }
  });
 })
 function sendSms(){
  toastr.error('Mail service not available');
 }
</script>