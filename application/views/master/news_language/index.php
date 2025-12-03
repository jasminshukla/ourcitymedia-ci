
<script>
  $(document).ready(function() {
    $(".needs-validation").validate({
        rules: {
            name:"required",    
        },
        // messages: {
        //     name: "Name is required",
        // }
        
    }); 
});
</script>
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
                    <button class="btn btn-success rounded " type="button" data-bs-toggle="modal" data-bs-target="#addNewsLanguageModal" data-bs-original-title="Add <?= $title; ?>"><i class="fa fa-plus"></i> Add <?= $title; ?></button>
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
        <div class="modal fade modal-bookmark" id="addNewsLanguageModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add <?= $title; ?></h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <form class="form-bookmark needs-validation" id="add-news-language-form">
                  <div class="row g-2">
                    <div class="mb-3 mt-0 col-md-4">
                      <label for="bm-title">Name</label>
                      <input class="form-control" name="name" id="name" type="text">
                    </div>
                    <div class="mb-3 mt-0 col-md-4">
                      <label for="bm-title">Short name</label>
                      <input class="form-control" name="shortname" id="shortname" type="text">
                    </div>
                    <div class="mb-3 mt-0 col-md-4">
                      <label for="bm-title">Icon(120x120)</label>
                      <input class="form-control" name="icon" id="icon" type="file">
                    </div>
                  </div>
                  <button class="btn btn-secondary" type="submit">Add</button>
                  <button class="btn btn-primary" type="button" data-bs-dismiss="modal">Cancel</button>
                </form>
              </div>
            </div>
          </div>
        </div>

        <!-- Modal -->
        <div class="modal fade modal-bookmark" id="editNewsLanguageModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        </div>

<script>
$(document).ready(function(){
  $('#addNewsLanguageModal').modal({
           backdrop: 'static',
           keyboard: false
    })
  $.ajax({
      url: "<?= base_url('master/viewNewsLanguage'); ?>",
      method: "POST",
      data: '',
      success:function(res){
          $('#tb').html(res);
      }
  });
});
$("#add-news-language-form").submit(function(e){
  e.preventDefault();
  disableButton();
  $.ajax({
      url: "<?php echo base_url('master/addNewsLanguage'); ?>",
      method: "POST",
      data:  new FormData(this),
      cache: false,
      contentType: false,
      processData: false,
      success:function(res){
        enableButton();
        $('#addNewsLanguageModal').modal('toggle'); 
        $('#add-news-language-form')[0].reset();
        $('#tb').html(res);
      }
  });
});
function editNewsLanguage(id)
{
  $.ajax({
      url: "<?php echo base_url('master/editNewsLanguage'); ?>",
      method: "POST",
      data: {
          id:id
      },
      success:function(res){
        $('#editNewsLanguageModal').html(res); 
        $('#editNewsLanguageModal').modal('toggle'); 
      }
  });
};
function deleteNewsLanguage(id)
{
  if (confirm('Are you sure?') == true) {
    $.ajax({
        url: "<?php echo base_url('master/deleteNewsLanguage'); ?>",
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