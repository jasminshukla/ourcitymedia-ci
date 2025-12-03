        <div class="page-body">
          <div class="container-fluid">
            <div class="page-title">
              <div class="row">
                <div class="col-6">
                  <h3>Notifications</h3>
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
                        <h5>Notifications</h5>
                      </div>
                      <?php if($this->session->userdata('usertype') == 'admin'){ ?>
                      <div class="col-sm-6 text-right">
                        <button class="btn btn-success rounded " type="button" data-bs-toggle="modal" data-bs-target="#addNotificationModal" data-bs-original-title="Add notification"><i class="fa fa-plus"></i> Add Notification</button>
                      </div>
                      <?php } ?>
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
        <div class="modal fade modal-bookmark" id="addNotificationModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add Notification</h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <form class="form-bookmark" id="add-notification-form">
                  <div class="row g-2">
                    <div class="mb-3 mt-0 col-md-12">
                      <label for="bm-title">Title</label>
                      <input class="form-control" id="title" type="text" required="">
                    </div>
                    <div class="mb-3 mt-0 col-md-12">
                      <label>Description</label>
                      <textarea class="form-control" id="description" required=""></textarea>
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
        <div class="modal fade modal-bookmark" id="editNotificationModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        </div>

<script>
$(document).ready(function(){
  $.ajax({
      url: "<?= base_url('notification/viewNotification'); ?>",
      method: "POST",
      data: '',
      success:function(res){
          $('#tb').html(res);
      }
  });
});
$("#add-notification-form").submit(function(e){
  e.preventDefault();
  disableButton();
  $.ajax({
      url: "<?php echo base_url('notification/addNotification'); ?>",
      method: "POST",
      data: {
          title:$('#title').val(),
          description:$('#description').val()
      },
      success:function(res){
        $('#addNotificationModal').modal('toggle'); 
        $('#add-notification-form')[0].reset();
        $('#tb').html(res);
      }
  });
});
function editNotification(id)
{
  $.ajax({
      url: "<?php echo base_url('notification/editNotification'); ?>",
      method: "POST",
      data: {
          id:id
      },
      success:function(res){
        $('#editNotificationModal').html(res); 
        $('#editNotificationModal').modal('toggle'); 
      }
  });
};
function deleteNotification(id)
{
  if (confirm('Are you sure?') == true) {
    $.ajax({
        url: "<?php echo base_url('notification/deleteNotification'); ?>",
        method: "POST",
        data: {
            id:id
        },
        success:function(res){
          $('#tb').html(res);
        }
    });
  }
};

</script>