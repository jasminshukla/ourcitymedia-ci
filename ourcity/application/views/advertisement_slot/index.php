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
                    <button class="btn btn-success rounded add-btn" type="button" data-bs-toggle="modal" data-bs-target="#addAdvertisementSlotModal" data-bs-original-title="Add <?= $title; ?>"><i class="fa fa-plus"></i> Add <?= $title; ?></button>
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
        <div class="modal fade modal-bookmark" id="addAdvertisementSlotModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add <?= $title; ?></h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <form class="form-bookmark" id="add-advertisement-slot-form">
                  <div class="row g-2">
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Slot Name</label>
                      <input class="form-control" id="slot_name" type="text" required="">
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Slot Place</label>
                      <input class="form-control" id="slot_place" type="text" required="">
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">No. of slot</label>
                      <input class="form-control" id="no_of_slot" type="number" required="">
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Banner Size</label>
                      <input class="form-control" id="banner_size" type="text" required="">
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
        <div class="modal fade modal-bookmark" id="editAdvertisementSlotModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        </div>

<script>
$(document).ready(function(){
  $('#addAdvertisementSlotModal').modal({
           backdrop: 'static',
           keyboard: false
    })
  $.ajax({
      url: "<?= base_url('advertisement/viewAdvertisementSlot'); ?>",
      method: "POST",
      data: '',
      success:function(res){
          $('#tb').html(res);
      }
  });
});     

$("#add-advertisement-slot-form").submit(function(e){
  e.preventDefault();
  disableButton();
  $.ajax({
      url: "<?php echo base_url('advertisement/addAdvertisementSlot'); ?>",
      method: "POST",
      data: {
        slot_name:$('#slot_name').val(),
        slot_place:$('#slot_place').val(),
        no_of_slot:$('#no_of_slot').val(),
        banner_size:$('#banner_size').val(),
      },
      success:function(res){
        enableButton();
        $('#addAdvertisementSlotModal').modal('toggle'); 
        $('#add-advertisement-slot-form')[0].reset();
        $('#tb').html(res);
      }
  });
});
function editAdvertisementSlot(id)
{
  $.ajax({
      url: "<?= base_url('advertisement/editAdvertisementSlot'); ?>",
      method: "POST",
      data: {
          id:id
      },
      success:function(res){
        $('#editAdvertisementSlotModal').html(res); 
        $('#editAdvertisementSlotModal').modal('toggle'); 
      }
  });
};



</script>