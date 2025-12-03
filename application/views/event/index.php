<div class="page-body">
          <div class="container-fluid">
            <div class="page-title">
              <div class="row">
                <div class="col-6">
                  <h3>Events</h3>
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
                    <h5>Events</h5>
                  </div>
                  <div class="col-sm-6 text-right">
                    <button class="btn btn-success rounded add-btn" type="button" onclick="addEvent()"><i class="fa fa-plus"></i> Add Event</button>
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
                    <div class="mb-3 mt-0 col-md-6">


            		      <label for="foo_select" >Category</label><br>
                      <select class="js-example-placeholder-multiple col-sm-12" name="category_id[]" multiple="multiple" required>
                          <?php foreach($categories as $category){ ?>
                          <option value="<?= $category['id']; ?>"><?= $category['name']; ?></option>
                          <?php } ?>
                      </select>
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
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
                      <label for="bm-title">Media type</label>
                      <select name="media_type" class="form-control" id="mediatype" onchange="mediaType();">
                        <option value="">Select</option>
                        <option value="image">Image</option>
                      <option value="video">Video</option>
                      </select>
                      <br>
                      <span class="image-size" style="display:none">(700x500)</span>
                      <input class="form-control" name="media_url" type="file" required="" id="imagefile">
                      <input class="form-control" name="media_url" type="text" required="" id="videofile">
                    </div>
                    <div class="mb-3 mt-0 col-md-12">
                      <label for="bm-title">Address</label>
                      <textarea class="form-control" name="address" id="address"></textarea>
                    </div>
                    <div class="mb-3 mt-0 col-md-12">
                      <label for="bm-title">Description</label>
                      <textarea class="form-control" id="editor"></textarea>
                    </div>
                    <div class="mb-3 mt-0 col-md-12">
                      <label class="col col-form-label">Is paid</label>
                      <div class="col-lg-12">
                        <div class="element-type grp-btns" data-bs-toggle="buttons">
                          <label class="btn btn-light">
                            <input type="radio" name="is_paid" value="Yes" onclick="paidHandle()" required> Yes
                          </label>
                          <label class="btn btn-light">
                            <input type="radio" name="is_paid" onclick="paidHandle()" value="No"> No
                          </label>
                        </div>
                      </div>
                    </div>
                    <div class="mb-3 mt-0 col-md-12" style="display:none" id="amount">
                      <label for="bm-title">Amount</label>
                      <input class="form-control" name="amount" type="hidden" required="">
                    </div>
                  </div>
                  <button class="btn btn-secondary" type="submit">Save</button>
                  <button class="btn btn-primary" type="button" data-bs-dismiss="modal">Cancel</button>
                </form>
                
              </div>
            </div>
          </div>
       
        </div>

         <!-- Edit Modal -->
         <div class="modal fade modal-bookmark" id="editEventModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-lg" role="document">
              
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Edit Event</h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <form class="form-bookmark" id="edit-event-form">
                            <div class="row g-2">
                              <div class="mb-3 mt-0 col-md-6">
                                  <label for="foo_select" >Category</label><br>
                                  <select class="js-example-placeholder-multiple col-sm-12" name="e_category_id[]" id="e_category_id" multiple="multiple" required>
                                      <?php foreach($categories as $category){ ?>
                                      <option value="<?= $category['id']; ?>"><?= $category['name']; ?></option>
                                      <?php } ?>
                                  </select>
                              </div>
                              <div class="mb-3 mt-0 col-md-6">
                                <label for="bm-title">Language</label>
                                <select name="e_language_id" class="form-control" id="language_id">
                                  <option value="">Select</option>
                                  <?php foreach($languages as $language){ ?>
                                  <option value="<?= $language['id']; ?>"><?= $language['name']; ?></option>
                                  <?php } ?>
                                </select>
                              </div>
                              <div class="mb-3 mt-0 col-md-6">
                                <label for="bm-title">City</label>
                                <select name="e_city_id" class="form-control" id="city_id">
                                  <option value="">Select</option>
                                  <?php foreach($cities as $city){ ?>
                                  <option value="<?= $city['id']; ?>"><?= $city['name']; ?></option>
                                  <?php } ?>
                                </select>
                              </div>
                              <div class="mb-3 mt-0 col-md-6">
                                <label for="bm-title">Title</label>
                                <input class="form-control" name="e_title" type="text" id="etitle" required="" >
                              </div>
                              <div class="mb-3 mt-0 col-md-12">
                                  <label for="bm-title">Media type</label>
                                <select name="e_media_type" class="form-control" id="e_mediatype" onchange="mediaType();">
                                  <option value="">Select</option>
                                  <option value="image">Image</option>
                                <option value="video">Video</option>
                                </select>
                                <br>
                                <span class="e-image-size" style="display:none">(700x500)</span>
                                <input class="form-control" name="e_media_url" type="file" id="e_imagefile">
                                <img id="imageview" height="70" style="display:none;margin-top:20px">
                                
                                <input class="form-control" name="e_media_url" type="text" required="" id="e_videofile">
                              </div>
                              <div class="mb-3 mt-0 col-md-12">
                                <label for="bm-title">Address</label>
                                <textarea class="form-control" name="address" id="e_address"></textarea>
                              </div>
                              <div class="mb-3 mt-0 col-md-12">
                                <label for="bm-title">Description</label>
                                <textarea class="form-control editor" name="e_description" id="editor2" ></textarea>
                              </div>
                              <div class="mb-3 mt-0 col-md-12">
                                <label class="col col-form-label">Is paid</label>
                                <div class="col-lg-12">
                                  <div class="element-type grp-btns" data-bs-toggle="buttons">
                                    <label class="btn btn-light">
                                      <input type="radio" name="e_is_paid" value="Yes" onclick="e_paidHandle()" required> Yes
                                    </label>
                                    <label class="btn btn-light">
                                      <input type="radio" name="e_is_paid" onclick="e_paidHandle()" value="No"> No
                                    </label>
                                  </div>
                                </div>
                              </div>
                              <div class="mb-3 mt-0 col-md-12" style="display:none" id="e_amount">
                                <label for="bm-title">Amount</label>
                                <input class="form-control" name="e_amount" type="hidden" required="">
                              </div>
                            </div>
                            <input class="form-control" name="id" id="eid" type="hidden" >
                            <button class="btn btn-secondary" type="submit">Save</button>
                            <button class="btn btn-primary" type="button" data-bs-dismiss="modal">Cancel</button>
                          </form>
              </div>
            </div>
          </div>
        </div>
        <!-- End Edit Modal -->

        <!-- Type Modal -->
        <div class="modal fade modal-bookmark" id="eventTypeModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            
          <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add Event Type</h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <form class="form-bookmark" id="add-event-type-form">
                  <div class="row g-2">
                    <div class="mt-0 col-md-12">
                      <p id="error"></p>
                    </div>
                    
                    <div class="mb-3 mt-0 col-md-4">
                      <label for="bm-title">Type</label>
                      <input class="form-control" name="type" id="type" type="text" required="">
                    </div>
                    <div class="mb-3 mt-0 col-md-4">
                      <label for="bm-title">Amount</label>
                      <input class="form-control" name="amount" id="amount" type="text" required="">
                    </div>
                    <input class="form-control" name="event_type_id" id="event_type_id" type="hidden">
                    <div class="mb-3 mt-0 col-md-4 mt-3">
                      <button class="btn btn-secondary" type="submit">Add</button>  
                    </div>
                  </div>
                  
                  <div class="row g-2">
                    <div class="mb-3 mt-0 col-md-12" id="event_type_tb">
                    
                    </div>
                  </div>
                </form>
                
              </div>
            </div>
          </div>
       
        </div>
 
<script>
  function addEvent()
  {
      $("#addEventModal").on("shown.bs.modal", function () { 
        $(".js-example-placeholder-multiple").select2({
          dropdownParent: $('#addEventModal'),
          placeholder: "Select Category"
                });
    }).modal('show');
  }
  function mediaType()
  {
    if($('#mediatype').val() == "image"){
         $("#imagefile").css('display','block');
         $(".image-size").css('display','block');
         $("#videofile").css('display','none');
         $('#videofile').removeAttr('required');
         $('#imagefile').attr('required');
    }else if($('#mediatype').val() == "video"){
          $("#videofile").css('display','block');
         $("#imagefile").css('display','none');
         $(".image-size").css('display','none');
         $('#imagefile').removeAttr('required');
         $('#videofile').attr('required');
    }else {
          $("#videofile").css('display','none');
         $("#imagefile").css('display','none');
         $(".image-size").css('display','none');
         $('#imagefile').removeAttr('required');
         $('#videofile').removeAttr('required');
    }
    if($('#e_mediatype').val() == "image"){
         $("#e_imagefile").css('display','block');
         $(".e-image-size").css('display','block');
         $("#e_videofile").css('display','none');
         $('#e_videofile').removeAttr('required');
         $('#e_imagefile').attr('required');
         $("#imageview").css('display','block');
    }else{
          $("#e_videofile").css('display','block');
         $("#e_imagefile").css('display','none');
         $(".e-image-size").css('display','none');
         $('#e_imagefile').removeAttr('required');
         $('#e_videofile').attr('required');
         $("#imageview").css('display','none');
    }
  }
$(document).ready(function(){
  $('#addEventModal').modal({
           backdrop: 'static',
           keyboard: false
    })
      $("#imagefile").css('display','none');
    $("#videofile").css('display','none');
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

  var formData = new FormData(this);
  formData.append('description', ClassicEditor.getData());
  $.ajax({
      url: "<?php echo base_url('events/addEvent'); ?>",
      method: "POST",
      data:  formData,
      cache: false,
      contentType: false,
      processData: false,
      success:function(res){
        enableButton();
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
      dataType: 'json',
      success:function(res){
        $("#editEventModal").on("shown.bs.modal", function () { 
              $(".js-example-placeholder-multiple").select2({
                dropdownParent: $('#editEventModal'),
                placeholder: "Select Category"
                      });
          }).modal('show');
          
        var categoryArr = [];
        var cids = res.category.split(",");
        for (var i in cids){
          categoryArr.push(cids[i]); 
        }
        $('#e_category_id').val(categoryArr).trigger('change');
      $("#eid").val(res.eid);
      $(".ck-editor__editable").val(res.description);
      $("#etitle").val(res.title);
      $("#e_address").val(res.address);
      $("#city_id option[value='"+res.city+"']").attr("selected", "selected");
      $("#language_id option[value='"+res.language+"']").attr("selected", "selected");
      $("#e_mediatype option[value='"+res.media_type+"']").attr("selected", "selected");
      $("input[name=e_is_paid][value="+res.is_paid+"]").prop('checked', true);
      $("input[name=e_amount]").val(res.amount);
      
      if(res.is_paid == "Yes")
      {
        $("input[type='e_amount']").remove();
        $("input[name=e_amount]").prop('type', 'number');
        $('#e_amount').show();
      }
      else
      {
        $("input[name=e_amount]").prop('type', 'hidden');
        $('#e_amount').hide();
      }
      if(res.media_type == "image"){
         $("#e_imagefile").css('display','block');
         $(".e-image-size").css('display','block');
         $("#imageview").css('display','block');
         $("#imageview").attr("src", ""+res.media+"");
         $("#imageview").val(res.media);
         $("#e_videofile").css('display','none');
         $('#e_videofile').removeAttr('required');
         $('#e_imagefile').attr('required');
         $("#e_videofile").val('');
    }else{
          $("#e_videofile").css('display','block');
         $("#e_imagefile").css('display','none');
         $(".e-image-size").css('display','none');
         $('#e_imagefile').removeAttr('required');
         $('#e_videofile').attr('required');
         $("#e_videofile").val(res.media);
         $("#imageview").css('display','none');
         $("#imageview").attr("src", "");
         $("#imageview").val('');
    }
      UpdateEditor.setData(''+res.description+'');
      }
  });
};
$("#edit-event-form").submit(function(e){
  e.preventDefault();
  disableButton();
  var formData = new FormData(this);
  formData.append('description', UpdateEditor.getData());
  $.ajax({
      url: "<?php echo base_url('events/updateEvent'); ?>",
      method: "POST",
      data:  formData,
      cache: false,
      contentType: false,
      processData: false,
      success:function(res){
        enableButton();
        $('#editEventModal').modal('toggle'); 
        $('#tb').html(res);
      }
  });
});
function paidHandle()
{
  var val = $("input[name='is_paid']:checked").val();
  if(val == 'Yes')
  {
    $("input[name=amount]").prop('type', 'number');
    $('#amount').show();
  }
  else
  {
    $("input[name=amount]").prop('type', 'hidden');
    $('#amount').hide();
  }
};
function e_paidHandle()
{
  var val = $("input[name='e_is_paid']:checked").val();
  if(val == 'Yes')
  {
    $('#e_amount').show();
    $("input[name=e_amount]").prop('type', 'number');
  }
  else
  {
    $('#e_amount').hide();
    $("input[name=e_amount]").prop('type', 'hidden');
  }
};
function addType(id)
{
  $('#eventTypeModal').modal('toggle'); 
  $('#event_type_id').val(id); 
  viewEventType(id);
  
};
function viewEventType(id){
  $.ajax({
      url: "<?= base_url('events/viewEventType'); ?>",
      method: "POST",
      data: {
        event_id:id
      },
      success:function(res){
        $('#event_type_tb').html(res);
      }
  });
}
$("#add-event-type-form").submit(function(e){
  e.preventDefault();
  disableButton();
  var formData = new FormData(this);
  $.ajax({
      url: "<?php echo base_url('events/addEventType'); ?>",
      method: "POST",
      data:  formData,
      cache: false,
      contentType: false,
      processData: false,
      success:function(res){
        enableButton();
        $('#add-event-type-form')[0].reset();
        $('#event_type_tb').html(res);
          toastr.success('Added successfully');
      }
  });
});
function deleteEventType(id){
  if (confirm('Are you sure?') == true) {
    $.ajax({
        url: "<?php echo base_url('events/deleteEventType'); ?>",
        method: "POST",
        data:  {
          event_type_id:id
        },
        success:function(res){
          enableButton();
          $('#add-event-type-form')[0].reset();
          $('#event_type_tb').html(res);
          toastr.success('Deleted successfully');
        }
    });
  }
}
</script>