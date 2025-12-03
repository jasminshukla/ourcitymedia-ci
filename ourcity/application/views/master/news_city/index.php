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
                    <button class="btn btn-success rounded " type="button" data-bs-toggle="modal" data-bs-target="#addNewsCityModal" data-bs-original-title="Add <?= $title; ?>"><i class="fa fa-plus"></i> Add <?= $title; ?></button>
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
        <div class="modal fade modal-bookmark" id="addNewsCityModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add <?= $title; ?></h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <form class="form-bookmark" id="add-news-city-form">
                  <div class="row g-2">
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Name</label>
                      <input class="form-control" name="name" id="name" type="text" required="">
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Icon(120x120)</label>
                      <input class="form-control" name="icon" id="icon" type="file" required="">
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Facebook URL</label>
                      <input class="form-control" name="facebook_url" type="text">
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Insta URL</label>
                      <input class="form-control" name="insta_url" type="text">
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Phone1</label>
                      <input class="form-control" name="phone1" type="number">
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Phone2</label>
                      <input class="form-control" name="phone2" type="number">
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Email1</label>
                      <input class="form-control" name="email1" type="email">
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Email2</label>
                      <input class="form-control" name="email2" type="email">
                    </div>
                    <div class="mb-3 mt-0 col-md-12">
                      <label for="bm-title">Address</label>
                      <textarea class="form-control" name="address"></textarea>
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
        <div class="modal fade modal-bookmark" id="editNewsCityModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Edit News City</h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
              <form class="form-bookmark" id="edit-news-city-form">
                <div class="row g-2">
                  <div class="mb-3 mt-0 col-md-6">
                    <label for="bm-title">Name</label>
                    <input class="form-control" name="name" id="e_name" type="text" required="">
                  </div>
                  <div class="mb-3 mt-0 col-md-6">
                    <label for="bm-title">Icon(120x120)</label>
                    <input class="form-control" name="icon" id="e_icon" type="file">
                    <img id="imageview" height="50" style="display:none;">
                  </div>
                  <div class="mb-3 mt-0 col-md-6">
                    <label for="bm-title">Facebook URL</label>
                    <input class="form-control" name="facebook_url" id="e_facebook_url" type="text">
                  </div>
                  <div class="mb-3 mt-0 col-md-6">
                    <label for="bm-title">Insta URL</label>
                    <input class="form-control" name="insta_url" id="e_insta_url" type="text">
                  </div>
                  <div class="mb-3 mt-0 col-md-6">
                    <label for="bm-title">Phone1</label>
                    <input class="form-control" name="phone1" id="e_phone1" type="number">
                  </div>
                  <div class="mb-3 mt-0 col-md-6">
                    <label for="bm-title">Phone2</label>
                    <input class="form-control" name="phone2" id="e_phone2" type="number">
                  </div>
                  <div class="mb-3 mt-0 col-md-6">
                    <label for="bm-title">Email1</label>
                    <input class="form-control" name="email1" id="e_email1" type="email">
                  </div>
                  <div class="mb-3 mt-0 col-md-6">
                    <label for="bm-title">Email2</label>
                    <input class="form-control" name="email2" id="e_email2" type="email">
                  </div>
                  <div class="mb-3 mt-0 col-md-12">
                    <label for="bm-title">Address</label>
                    <textarea class="form-control" name="address" id="e_address"></textarea>
                  </div>
                  <div class="mb-3 mt-0 col-md-12">
                    <label for="bm-title">Description</label>
                    <textarea class="form-control" name="description" id="editor2"></textarea>
                  </div>
                </div>
                <input type="hidden" name="id" id="eid">
                <button class="btn btn-secondary" type="submit">Update</button>
                <button class="btn btn-primary" type="button" data-bs-dismiss="modal">Cancel</button>
              </form>
              </div>
            </div>
          </div>
        </div>

<script>
$(document).ready(function(){
  $('#addNewsCityModal').modal({
           backdrop: 'static',
           keyboard: false
    })
    $('#editNewsCityModal').modal({
           backdrop: 'static',
           keyboard: false
    })
  $.ajax({
      url: "<?= base_url('master/viewNewsCity'); ?>",
      method: "POST",
      data: '',
      success:function(res){
          $('#tb').html(res);
      }
  });
});
$("#add-news-city-form").submit(function(e){
  e.preventDefault();
  disableButton();
  var formData = new FormData(this);
  formData.append('description', ClassicEditor.getData());
  $.ajax({
      url: "<?php echo base_url('master/addNewsCity'); ?>",
      method: "POST",
      data:  formData,
      cache: false,
      contentType: false,
      processData: false,
      success:function(res){
        enableButton();
        $('#addNewsCityModal').modal('toggle'); 
        $('#add-news-city-form')[0].reset();
        $('#tb').html(res);
      }
  });
});
function editNewsCity(id)
{
  $.ajax({
      url: "<?php echo base_url('master/editNewsCity'); ?>",
      method: "POST",
      data: {
          id:id
      },
      dataType: 'json',
      success:function(res){
        $("#eid").val(res.eid);
      $("#e_name").val(res.name);
      $("#e_facebook_url").val(res.facebook_url);
      $("#e_insta_url").val(res.insta_url);
      $("#e_phone1").val(res.phone1);
      $("#e_phone2").val(res.phone2);
      $("#e_email1").val(res.email1);
      $("#e_email2").val(res.email2);
      $("#e_address").val(res.address);
      UpdateEditor.setData(''+res.description+'');
      $("#imageview").css('display','block');
      $("#imageview").attr("src", ""+res.icon+"");
      $("#e_icon").val(res.icon);
      }
  });
};
$("#edit-news-city-form").submit(function(e){
  e.preventDefault();
  disableButton();var formData = new FormData(this);
  formData.append('description', UpdateEditor.getData());
  $.ajax({
      url: "<?php echo base_url('master/updateNewsCity'); ?>",
      method: "POST",
      data:  formData,
      cache: false,
      contentType: false,
      processData: false,
      success:function(res){
        enableButton();
        $('#editNewsCityModal').modal('toggle'); 
        $('#tb').html(res);
      }
  });
});
function deleteNewsCity(id)
{
  if (confirm('Are you sure?') == true) {
    $.ajax({
        url: "<?php echo base_url('master/deleteNewsCity'); ?>",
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