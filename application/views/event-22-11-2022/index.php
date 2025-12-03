        <div class="page-body">
          <div class="container-fluid">
            <div class="page-title">
              <div class="row">
                <div class="col-6">
                  <h3>Events</h3>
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
                    <h5>Events</h5>
                  </div>
                  <div class="col-sm-6 text-right">
                    <button class="btn btn-success rounded " type="button" data-bs-toggle="modal" data-bs-target="#addEventModal" data-bs-original-title="Add Event"><i class="fa fa-plus"></i> Add Event</button>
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
        <div class="modal fade modal-bookmark" id="addEventModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add Event</h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <form class="form-bookmark" id="add-event-form">
                  <div class="row g-2">
                    <div class="mt-0 col-md-12">
                      <p id="error"></p>
                    </div>
                    <div class="mb-3 mt-0 col-md-12">

                      <label for="bm-title">Category</label>
             

    <div class="form-group">
      <select multiple placeholder="Choose skills" data-allow-clear="1">
          
                       <?php foreach($categories as $category){ ?>
                       <option value="<?= $category['id']; ?>"><?= $category['name']; ?></option>
                      <?php } ?>
      </select>
   
</div>

                      <!--<select name="category_id[]" multiple="multiple" class="form-control">-->
                      <!--  <option value="">Select</option>-->
                      <!--  <?php foreach($categories as $category){ ?>-->
                      <!--  <option value="<?= $category['id']; ?>"><?= $category['name']; ?></option>-->
                      <!--  <?php } ?>-->
                      <!--</select>-->
                    </div>
                    <div class="mb-3 mt-0 col-md-12">
                      <label for="bm-title">Language</label>
                      <select name="language_id" class="form-control">
                        <option value="">Select</option>
                        <?php foreach($languages as $language){ ?>
                        <option value="<?= $language['id']; ?>"><?= $language['name']; ?></option>
                        <?php } ?>
                      </select>
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">City</label>
                      <select name="city_id" class="form-control">
                        <option value="">Select</option>
                        <?php foreach($cities as $city){ ?>
                        <option value="<?= $city['id']; ?>"><?= $city['name']; ?></option>
                        <?php } ?>
                      </select>
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Title</label>
                      <input class="form-control" name="title" type="text" required="">
                    </div>
                    <div class="mb-3 mt-0 col-md-12">
                      <label for="bm-title">Image</label>
                      <input class="form-control" name="media" type="file" required="">
                    </div>
                    <div class="mb-3 mt-0 col-md-12">
                      <label for="bm-title">Description</label>
                      <textarea class="form-control" name="description"></textarea>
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
        <div class="modal fade modal-bookmark" id="editEventModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        </div>
       
           <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6-rc.0/css/select2.min.css" rel="stylesheet" />

  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
  <!-- select2 -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6-rc.0/css/select2.min.css" rel="stylesheet" />

  <!-- select2-bootstrap4-theme -->
  <link href="https://raw.githack.com/ttskch/select2-bootstrap4-theme/master/dist/select2-bootstrap4.css" rel="stylesheet"> <!-- for live demo page -->
  <link href="select2-bootstrap4.css" rel="stylesheet">
  <!-- for local development env -->

                      <div class="form-group">
      <select multiple placeholder="Choose skills" data-allow-clear="1">
          
                       <?php foreach($categories as $category){ ?>
                       <option value="<?= $category['id']; ?>"><?= $category['name']; ?></option>
                      <?php } ?>
      </select>
   
</div>
<script src="http://ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/2.9.2/umd/popper.min.js" integrity="sha512-2rNj2KJ+D8s1ceNasTIex6z4HWyOnEYLVC3FigGOmyQCZc2eBXKgOxQmo3oKLHyfcj53uz4QMsRCWNbLd32Q1g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@3.4.1/dist/js/bootstrap.min.js" integrity="sha384-aJ21OjlMXNL5UyIl/XNwTMqvzeRMZH2w8c5cRVpzpU8Y5bApTppSuUkhZXN0VxHd" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.8/js/select2.min.js" defer></script>
 
<script>
$(function () {
  $('select').each(function () {
    $(this).select2({
      theme: 'bootstrap4',
      width: 'style',
      placeholder: $(this).attr('placeholder'),
      allowClear: Boolean($(this).data('allow-clear')),
    });
  });
});

$(document).ready(function(){
  $.ajax({
      url: "<?= base_url('events/viewEvent'); ?>",
      method: "POST",
      data: '',
      success:function(res){
          $('#tb').html(res);
      }
  });
});
$("#add-event-form").submit(function(e){
  e.preventDefault();
  disableButton();

  $.ajax({
      url: "<?php echo base_url('events/addEvent'); ?>",
      method: "POST",
      data:  new FormData(this),
      cache: false,
      contentType: false,
      processData: false,
      success:function(res){
        $('#addEventModal').modal('toggle'); 
        $('#add-event-form')[0].reset();
        $('#tb').html(res);
      }
  });
});
function editEvent(id)
{
  $.ajax({
      url: "<?= base_url('events/editEvent'); ?>",
      method: "POST",
      data: {
          id:id
      },
      success:function(res){
        $('#editEventModal').html(res); 
        $('#editEventModal').modal('toggle'); 
      }
  });
};
function deleteEvent(id)
{
  if (confirm('Are you sure?') == true) {
    $.ajax({
        url: "<?= base_url('events/deleteEvent'); ?>",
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