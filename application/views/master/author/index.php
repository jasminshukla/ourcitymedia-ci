        <div class="page-body">
          <div class="container-fluid">
            <div class="page-title">
              <div class="row">
                <div class="col-6">
                  <h3><?= $title; ?></h3>
                </div>
                <!-- <div class="col-6">
                  <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.html">                                       <i data-feather="home"></i></a></li>
                    <li class="breadcrumb-item">Dashboard</li>
                    <li class="breadcrumb-item active">Bootstrap Border Table</li>
                  </ol>
                </div> -->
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
                    <button class="btn btn-success rounded " type="button" data-bs-toggle="modal" data-bs-target="#addModal" data-bs-original-title="Add <?= $title; ?>"><i class="fa fa-plus"></i> Add <?= $title; ?></button>
                    <button id="delete_all" class="btn btn-danger btn-rounded"><i class="fa fa-trash"></i> Delete Selected</button>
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
        <div class="modal fade modal-bookmark" id="addModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add <?= $title; ?></h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <form class="form-bookmark" id="add-form">
                  <div class="row g-2">
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Email Id</label>
                      <input class="form-control" name="email" id="email" type="email" required>
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Password</label>
                      <input class="form-control" name="password" id="password" type="password" required>
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Name</label>
                      <input class="form-control" name="name" id="name" type="text" required="">
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Icon(350x70)</label>
                      <input class="form-control" name="icon" id="icon" type="file">
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Insta Url</label>
                      <input class="form-control" name="insta_url" id="insta_url" type="text">
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Facebook Url</label>
                      <input class="form-control" name="fb_url" id="fb_url" type="text">
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Twitter Url</label>
                      <input class="form-control" name="twitter_url" id="twitter_url" type="text">
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Youtube Url</label>
                      <input class="form-control" name="youtube_url" id="youtube_url" type="text">
                    </div>
                  </div>
                  <button class="btn btn-secondary" type="submit">Save</button>
                  <button class="btn btn-primary" type="button" data-bs-dismiss="modal">Cancel</button>
                </form>
              </div>
            </div>
          </div>
        </div>
<!-- Modal -->
<div class="modal fade modal-bookmark" id="changePasswordModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Change Password</h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <form class="form-bookmark" id="change-password-form">
                  <div class="row g-2">
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">New Password</label>
                      <input class="form-control" id="new_password" type="password" required="">
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Confirm Password</label>
                      <input class="form-control" id="confirm_password" type="password" required="">
                    </div>
                    <input type="hidden" id="author_id">
                  </div>
                  <button class="btn btn-secondary submit-btn" type="submit">Save</button>
                  <button class="btn btn-primary cancel-btn" type="button">Cancel</button>
                </form>
              </div>
            </div>
          </div>
        </div>
        <!-- Modal -->
        <div class="modal fade modal-bookmark" id="editModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        </div>

<script>
$(document).ready(function(){
  $('#addModal').modal({
           backdrop: 'static',
           keyboard: false
    })
  $.ajax({
      url: "<?= base_url('master/viewAuthor'); ?>",
      method: "POST",
      data: '',
      success:function(res){
          $('#tb').html(res);
      }
  });
});
$("#add-form").submit(function(e){
  e.preventDefault();
  disableButton();
  $.ajax({
      url: "<?php echo base_url('master/addAuthor'); ?>",
      method: "POST",
      data:  new FormData(this),
      dataType: 'json',
      cache: false,
      contentType: false,
      processData: false,
      success:function(res){
        if(res.return){
          enableButton();
          $('#addModal').modal('toggle'); 
          $('#add-form')[0].reset();
          $('#tb').load("<?= base_url('master/viewAuhtor'); ?>");
        }else{
          enableButton();
          toastr.error(res.msg);
        }
      }
  });
});
function editAuthor(id)
{
  $.ajax({
      url: "<?php echo base_url('master/editAuthor'); ?>",
      method: "POST",
      data: {
          id:id
      },
      success:function(res){
        $('#editModal').html(res); 
        $('#editModal').modal('toggle'); 
      }
  });
};
function changePassword(id)
{
  $('#changePasswordModal').modal('toggle'); 
  $('#author_id').val(id); 
};
$("#change-password-form").submit(function(e){
  e.preventDefault();
  disableButton();
  if($('#new_password').val() !== $('#confirm_password').val()){
    toastr.error("New Password and confirm password does not match");
    enableButton();
    return false;
  }
  $.ajax({
      url: "<?php echo base_url('master/changeAuthorPassword'); ?>",
      method: "POST",
      data: {
          id:$('#author_id').val(),
          password:$('#new_password').val()
      },
      success:function(res){
        enableButton();
        $('#changePasswordModal').modal('toggle'); 
        $('#change-password-form')[0].reset();
        $('#tb').html(res);
        toastr.success("Password Changed Successfully");
      }
  });
});
</script>