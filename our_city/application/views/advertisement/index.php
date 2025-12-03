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
                    <button class="btn btn-success rounded " type="button" data-bs-toggle="modal" data-bs-target="#addAdvertisementModal" data-bs-original-title="Add <?= $title; ?>"><i class="fa fa-plus"></i> Add <?= $title; ?></button>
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
        <div class="modal fade modal-bookmark" id="addAdvertisementModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add <?= $title; ?></h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <form class="form-bookmark" id="add-advertisement-form">
                  <div class="row g-2">
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Advertisement Slot</label>
                      <select name="slot_id" class="form-control" required>
                        <option value="">Select</option>
                        <?php foreach($slots as $slot){ ?>
                        <option value="<?= $slot['id'] ?>"><?= $slot['slot_name']; ?></option>
                        <?php } ?>
                      </select>  
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Advertiser</label>
                      <select name="advertiser_id" class="form-control" required>
                        <option value="">Select</option>
                        <?php foreach($advertisers as $advertiser){ ?>
                        <option value="<?= $advertiser['id'] ?>"><?= $advertiser['name']; ?></option>
                        <?php } ?>
                      </select>  
                    </div>
                    <div class="mb-3 mt-0 col-md-12">
                      <label for="bm-title">Banner</label>
                      <input class="form-control" name="banner" id="banner" type="file" required="">
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Start Date</label>
                      <input class="form-control" name="startdate" id="startdate" type="date" required="">
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">End Date</label>
                      <input class="form-control" name="enddate" id="enddate" type="date" required="">
                    </div>
                    <div class="mb-3 mt-0 col-md-12">
                      <label for="bm-title">Description</label>
                      <textarea class="form-control" id="editor"></textarea>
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
        <div class="modal fade modal-bookmark" id="editAdvertisementModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        </div>

<script>
$(document).ready(function(){
  $.ajax({
      url: "<?= base_url('advertisement/viewAdvertisement'); ?>",
      method: "POST",
      data: '',
      success:function(res){
          $('#tb').html(res);
      }
  });
});
$("#add-advertisement-form").submit(function(e){
  e.preventDefault();
  var formData = new FormData(this);
  formData.append('description', ClassicEditor.getData());
  $.ajax({
      url: "<?php echo base_url('advertisement/addAdvertisement'); ?>",
      method: "POST",
      data:  formData,
      cache: false,
      contentType: false,
      processData: false,
      success:function(res){
        $('#addAdvertisementModal').modal('toggle'); 
        $('#add-advertisement-form')[0].reset();
        $('#tb').html(res);
      }
  });
});
function editAdvertisement(id)
{
  $.ajax({
      url: "<?php echo base_url('advertisement/editAdvertisement'); ?>",
      method: "POST",
      data: {
          id:id
      },
      success:function(res){
        $('#editAdvertisementModal').html(res); 
        $('#editAdvertisementModal').modal('toggle'); 
      }
  });
};
function deleteAdvertisement(id)
{
  if (confirm('Are you sure?') == true) {
    $.ajax({
        url: "<?php echo base_url('advertisement/deleteAdvertisement'); ?>",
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