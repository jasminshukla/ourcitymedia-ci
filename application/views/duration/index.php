        <div class="page-body">
          <div class="container-fluid">
            <div class="page-title">
              <div class="row">
                <div class="col-6">
                  <h3><?= $title; ?></h3>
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
                    <button class="btn btn-success rounded add-btn" type="button" onclick="addDuration()"><i class="fa fa-plus"></i> Add <?= $title; ?></button>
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
        <div class="modal fade modal-bookmark" id="addDurationModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add Duration</h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <form class="form-bookmark" id="add-duration-form">
                  <div class="row g-2">
                    <div class="mb-3 mt-0 col-md-12">
                      <label for="bm-title">Duration <span class="text-danger">*</span></label>
                      <input class="form-control" id="name" type="text" required="">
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
        <div class="modal fade modal-bookmark" id="editDurationModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Edit Duration</h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
              <form class="form-bookmark" id="edit-duration-form">
                  <div class="row g-2">
                    <div class="mb-3 mt-0 col-md-12">
                      <label for="bm-title">Duration <span class="text-danger">*</span></label>
                      <input class="form-control" id="e_name" type="text" required="" placeholder="Enter duration">
                    </div>
                    <input type="hidden" id="e_id">
                    <button class="btn btn-secondary" type="submit">Update</button>
                    <button class="btn btn-primary" data-bs-dismiss="modal" type="button">Cancel</button>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>

<script>
  function addDuration()
  {
    $('#addDurationModal').modal('toggle'); 
    $('#add-duration-form')[0].reset();
  }
$(document).ready(function(){
  $('#addDurationModal').modal({
           backdrop: 'static',
           keyboard: false
    })
    $('#editDurationModal').modal({
           backdrop: 'static',
           keyboard: false
    })
  $.ajax({
      url: "<?= base_url('subscription/viewDuration'); ?>",
      method: "POST",
      data: '',
      success:function(res){
          $('#tb').html(res);
      }
  });
});

$("#add-duration-form").submit(function(e){
  e.preventDefault();
  disableButton();
  $.ajax({
      url: "<?php echo base_url('subscription/addDuration'); ?>",
      method: "POST",
      data: {
        name:$('#name').val(),
      },
      dataType: 'json',
      success:function(res){
        enableButton();
        if(res.return)
        {
          $('#addDurationModal').modal('toggle'); 
          $('#add-duration-form')[0].reset();
          $("#tb").load("<?= base_url('subscription/viewDuration/') ?>")
          toastr.success(res.msg);
        }
        else
        {
          toastr.error(res.msg);
        }
      }
  });
});
function editDuration(id)
{
  $.ajax({
      url: "<?= base_url('subscription/editDuration'); ?>",
      method: "POST",
      data: {
          id:id
      },
      dataType: 'json',
      success:function(res){
          $("#e_id").val(res.id);
          $("#e_name").val(res.name);
      }
  });
};
$("#edit-duration-form").submit(function(e){
  e.preventDefault();
  disableButton();
  $.ajax({
      url: "<?php echo base_url('subscription/updateDuration'); ?>",
      method: "POST",
      data: {
        id:$('#e_id').val(),
        name:$('#e_name').val(),
      },
      dataType: 'json',
      success:function(res){
        enableButton();
        if(res.return)
        {
          $('#editDurationModal').modal('toggle'); 
          $('#tb').load("<?= base_url('subscription/viewDuration/') ?>");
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