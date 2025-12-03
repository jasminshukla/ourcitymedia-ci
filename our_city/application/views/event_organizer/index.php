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
                    <button class="btn btn-success rounded " type="button" data-bs-toggle="modal" data-bs-target="#addEventOrganizerModal" data-bs-original-title="Add <?= $title; ?>"><i class="fa fa-plus"></i> Add <?= $title; ?></button>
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
        <div class="modal fade modal-bookmark" id="addEventOrganizerModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add <?= $title; ?></h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <form class="form-bookmark" id="add-event-organizer-form">
                  <div class="row g-2">
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Name</label>
                      <input class="form-control" id="name" type="text" required="">
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Detail</label>
                      <input class="form-control" id="detail" type="text" required="">
                    </div>
                    <div class="mb-3 mt-0 col-md-12">
                      <label for="bm-title">Company name</label>
                      <input class="form-control" id="company_name" type="text" required="">
                    </div>
                    <div class="mb-3 mt-0 col-md-12">
                      <label>Company address</label>
                      <textarea class="form-control" id="company_address" required=""></textarea>
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Country Code</label>
                        <select class="form-control select2" name="ccode"  id="ccode" required>
                            <option value="">Select</option>
                            <?php foreach (getCountryWithPhoneCode() as $ccodekey => $ccodevalue): ?>
                                <option data-atr="<?= $ccodevalue['code'].' +'.$ccodevalue['phone']?>" data-ctr="<?= $ccodevalue['name'].' (+'.$ccodevalue['phone'].')' ?>" value="<?= $ccodevalue['phone'] ?>"><?= $ccodevalue['name'].' (+'.$ccodevalue['phone'].')' ?></option>
                            <?php endforeach ?>   
                        </select>
                      </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Mobile</label>
                      <input name="mobile"  id="mobile" class="form-control" type="number" pattern="[1-9]{1}[0-9]{9}" title="Enter 10 digit mobile number" placeholder="Mobile number" required>
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Email</label>
                      <input class="form-control" id="email" type="email" >
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">GST</label>
                      <input class="form-control" id="gst" type="number" >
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
        <div class="modal fade modal-bookmark" id="editEventOrganizerModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        </div>

<script>
$(document).ready(function(){
  $.ajax({
      url: "<?= base_url('events/viewEventOrganizer'); ?>",
      method: "POST",
      data: '',
      success:function(res){
          $('#tb').html(res);
      }
  });
});
$("#add-event-organizer-form").submit(function(e){
  e.preventDefault();
  $.ajax({
      url: "<?php echo base_url('events/addEventOrganizer'); ?>",
      method: "POST",
      data: {
          name:$('#name').val(),
          detail:$('#detail').val(),
          company_name:$('#company_name').val(),
          company_address:$('#company_address').val(),
          mobile:'+'+$('#ccode').val()+' '+$('#mobile').val(),
          email:$('#email').val(),
          gst:$('#gst').val(),
      },
      success:function(res){
        $('#addEventOrganizerModal').modal('toggle'); 
        $('#add-event-organizer-form')[0].reset();
        $('#tb').html(res);
      }
  });
});
function editEventOrganizer(id)
{
  $.ajax({
      url: "<?= base_url('events/editEventOrganizer'); ?>",
      method: "POST",
      data: {
          id:id
      },
      success:function(res){
        $('#editEventOrganizerModal').html(res); 
        $('#editEventOrganizerModal').modal('toggle'); 
      }
  });
};
function deleteEventOrganizer(id)
{
  if (confirm('Are you sure?') == true) {
    $.ajax({
        url: "<?= base_url('events/deleteEventOrganizer'); ?>",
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
function disableEventOrganizer(id)
{
  if (confirm('Are you sure?') == true) {
    $.ajax({
        url: "<?= base_url('events/disableEventOrganizer'); ?>",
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
function enableEventOrganizer(id)
{
  if (confirm('Are you sure?') == true) {
    $.ajax({
        url: "<?= base_url('events/enableEventOrganizer'); ?>",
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