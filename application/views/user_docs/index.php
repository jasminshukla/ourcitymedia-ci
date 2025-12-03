        <div class="page-body">
          <div class="container-fluid">
            <div class="page-title">
              <div class="row">
                <div class="col-6">
                  <h3>User Documents</h3>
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
                    <h5>User Documents</h5>
                  </div>
                  <div class="col-sm-6 text-right">
                    <button class="btn btn-success rounded add-btn" type="button" data-bs-toggle="modal" data-bs-target="#addDocumentModal" data-bs-original-title="Add Document"><i class="fa fa-plus"></i> Add Document</button>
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
        </div>
        <!-- Modal -->
        <div class="modal fade modal-bookmark" id="addDocumentModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add Document</h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <form class="form-bookmark" id="add-document-form">
                  <div class="row g-2">
                    <div class="mt-0 col-md-12">
                      <p id="error"></p>
                    </div>
                    <div class="mb-3 mt-0 col-md-12">
                      <label for="bm-title">Users <span class="text-danger">*</span></label>
                      <select name="user_id" id="add_uid" class="form-control" required>
                        <option value="">Select</option>
                        <?php foreach($users as $user){ ?>
                        <option value="<?= $user['id'] ?>"><?= $user['fullname']; ?></option>
                        <?php } ?>
                      </select>  
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Document1 <span class="text-danger">*</span></label>
                      <input class="form-control" name="document1" type="file" required="">
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Document2 <span class="text-danger">*</span></label>
                      <input class="form-control" name="document2" type="file" required="">
                    </div>
                  </div>
                  <button class="btn btn-secondary" type="submit">Add</button>
                  <button class="btn btn-primary" data-bs-dismiss="modal" type="button">Cancel</button>
                </form>
              </div>
            </div>
          </div>
        </div>

        <!-- Modal -->
        <div class="modal fade modal-bookmark" id="editDocumentModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Edit Document</h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
              <form class="form-bookmark" id="edit-document-form">
                  <div class="row g-2">
                    <div class="mt-0 col-md-12">
                      <p id="error"></p>
                    </div>
                    <div class="mb-3 mt-0 col-md-12">
                      <label for="bm-title">Users <span class="text-danger">*</span></label>
                      <select name="user_id" id="user_id" class="form-control" required>
                        <option value="">Select</option>
                        <?php foreach($users as $user){ ?>
                        <option value="<?= $user['id'] ?>"><?= $user['fullname']; ?></option>
                        <?php } ?>
                      </select>  
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Document1 <span class="text-danger">*</span></label>
                      <input class="form-control" name="document1" id="document1" type="file">
                      <img id="document1_image" height="70" style="display:none;margin-top:20px">
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Document2 <span class="text-danger">*</span></label>
                      <input class="form-control" name="document2" id="document2" type="file" >
                      <img id="document2_image" height="70" style="display:none;margin-top:20px">
                    </div>
                  </div>
                  <input type="hidden" id="e_id" name="id">
                  <button class="btn btn-secondary" type="submit">Update</button>
                  <button class="btn btn-primary" data-bs-dismiss="modal" type="button">Cancel</button>
                </form>
              </div>
            </div>
          </div>
        </div>
        <input type="text" id="uid" name="uid" value="<?= $this->uri->segment(2); ?>">
<script>
$(document).ready(function(){
  $('#addDocumentModal').modal({
           backdrop: 'static',
           keyboard: false
    })
    $('#editDocumentModal').modal({
           backdrop: 'static',
           keyboard: false
    })
  if($('#uid').val() !== '')
  {
    var uid = $('#uid').val();
    $('#addDocumentModal').modal('toggle'); 
    $("#add_uid option[value='"+uid+"']").attr("selected", "selected");
  }
  $.ajax({
      url: "<?= base_url('user/viewDocument'); ?>",
      method: "POST",
      data: '',
      success:function(res){
          $('#tb').html(res);
      }
  });
});
$("#add-document-form").submit(function(e){
  e.preventDefault();
  disableButton();
  $.ajax({
      url: "<?php echo base_url('user/addDocument'); ?>",
      method: "POST",
      data:  new FormData(this),
      cache: false,
      contentType: false,
      processData: false,
      dataType: 'json',
      success:function(res){
        enableButton();
        if(res.return)
        {
          $('#addDocumentModal').modal('toggle'); 
          $('#add-document-form')[0].reset();
          $("#tb").load("<?= base_url('user/viewDocument/') ?>")
          toastr.success(res.msg);
        }
        else
        {
          toastr.error(res.msg);
        }
      }
  });
});
function editDocument(id)
{
  $.ajax({
      url: "<?= base_url('user/editDocument'); ?>",
      method: "POST",
      data: {
          id:id
      },
      dataType: 'json',
      success:function(res){
          $("#e_id").val(res.id);
          
          $("#user_id option[value='"+res.user_id+"']").attr("selected", "selected");
          $("#document1_image").css('display','block');
          $("#document1_image").attr("src", ""+res.document1+"");
          
          $("#document2_image").css('display','block');
          $("#document2_image").attr("src", ""+res.document2+"");
      }
  });
};
$("#edit-document-form").submit(function(e){
  e.preventDefault();
  disableButton();
  $.ajax({
      url: "<?php echo base_url('user/updateDocument'); ?>",
      method: "POST",
      data:  new FormData(this),
      cache: false,
      contentType: false,
      processData: false,
      dataType: 'json',
      success:function(res){
        enableButton();
        if(res.return)
        {
          $('#editDocumentModal').modal('toggle'); 
          $("#tb").load("<?= base_url('user/viewDocument/') ?>")
          toastr.success(res.msg);
        }
        else
        {
          toastr.error(res.msg);
        }
      }
  });
});
</script>