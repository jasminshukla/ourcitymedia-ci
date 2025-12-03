        <div class="page-body">
          <div class="container-fluid">
            <div class="page-title">
              <div class="row">
                <div class="col-6">
                  <h3>Terms and Condition</h3>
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
                    <h5>Terms and Condition</h5>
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
        <div class="modal fade modal-bookmark" id="editsiteModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Edit Terms</h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <form class="form-bookmark" id="edit-site-form">
                  <div class="row g-2">
                    <div class="mt-0 col-md-12">
                      <p id="error"></p>
                    </div>
                    <div class="mb-3 mt-0 col-md-12">
                      <label for="bm-title">Terms</label>
                      <textarea class="form-control" name="condition"  id="editor2" rows="10"></textarea>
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
  $('#editsiteModal').modal({
           backdrop: 'static',
           keyboard: false
    })
  $.ajax({
      url: "<?= base_url('site/viewsite'); ?>",
      method: "POST",
      data: '',
      success:function(res){
          $('#tb').html(res);
      }
  });
});
function editSite(id)
{
  $.ajax({
      url: "<?= base_url('site/editSite'); ?>",
      method: "POST",
      data: {
          id:id
      },
      dataType: 'json',
      success:function(res){
        $('#e_id').val(res.id);
        UpdateEditor.setData(''+res.terms+'');
      }
  });
};

$("#edit-site-form").submit(function(e){
     e.preventDefault();
     disableButton();
    var formData = new FormData(this);
    formData.append('condition', UpdateEditor.getData());
     $.ajax({
         url: "<?php echo base_url('site/updateSite'); ?>",
         method: "POST",
         data:  formData,
         cache: false,
         contentType: false,
         processData: false,
         success:function(res){
          enableButton();
          $('#editsiteModal').modal('toggle'); 
          $('#tb').html(res);
         }
     });
   });
</script>