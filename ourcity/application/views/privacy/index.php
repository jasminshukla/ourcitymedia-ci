        <div class="page-body">
          <div class="container-fluid">
            <div class="page-title">
              <div class="row">
                <div class="col-6">
                  <h3>Privacy And Policy</h3>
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
                    <h5>Privacy And Policy</h5>
                  </div>
                 </div>
                  </div>
                  <div class="card-body">
                    <div class="table-responsive" id="tb">
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-- Container-fluid Ends-->
        </div>


  <!-- Modal -->
        <div class="modal fade modal-bookmark" id="editprivacyModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Edit Privacy</h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <form class="form-bookmark" id="edit-privacy-form">
                  <div class="row g-2">
                    <div class="mt-0 col-md-12">
                      <p id="error"></p>
                    </div>
                    <div class="mb-3 mt-0 col-md-12">
                      <label for="bm-title">Privacy</label>
                      <textarea class="form-control" name="privacy"  id="editor2" rows="10"></textarea>
                    </div>
                  </div>
                        <input type="hidden" id="e_id" name="id">

                  <button class="btn btn-secondary" type="submit">Save</button>
                  <button class="btn btn-primary" type="button" data-bs-dismiss="modal">Cancel</button>
                </form>
              </div>
            </div>
          </div>
        </div>
<script>
$(document).ready(function(){
  $('#editprivacyModal').modal({
           backdrop: 'static',
           keyboard: false
    })
  $.ajax({
      url: "<?= base_url('site/viewPrivacy'); ?>",
      method: "POST",
      data: '',
      success:function(res){
          $('#tb').html(res);
      }
  });
});
function editPrivacy(id)
{
  $.ajax({
      url: "<?= base_url('site/editPrivacy'); ?>",
      method: "POST",
      data: {
          id:id
      },
      dataType: 'json',
      success:function(res){
        $('#e_id').val(res.id);
        UpdateEditor.setData(''+res.privacy+'');
      }
  });
};

$("#edit-privacy-form").submit(function(e){
     e.preventDefault();
     disableButton();
    var formData = new FormData(this);
    formData.append('privacy', UpdateEditor.getData());
     $.ajax({
         url: "<?php echo base_url('site/updatePrivacy'); ?>",
         method: "POST",
         data:  formData,
         cache: false,
         contentType: false,
         processData: false,
         success:function(res){
          enableButton();
          $('#editprivacyModal').modal('toggle'); 
        $('#tb').html(res);
         }
     });
   });

</script>