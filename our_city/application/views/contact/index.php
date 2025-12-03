        <div class="page-body">
          <div class="container-fluid">
            <div class="page-title">
              <div class="row">
                <div class="col-6">
                  <h3>Contact US</h3>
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
                    <h5>Contact US</h5>
                    <iframe width="560" height="315" src="https://www.youtube.com/embed/zqHUMF9syFA" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                  </div>
                  <!--<div class="col-sm-6 text-right">-->
                  <!--  <button class="btn btn-success rounded " type="button" data-bs-toggle="modal" data-bs-target="#addsiteModal" data-bs-original-title="Add site"><i class="fa fa-plus"></i> Add site</button>-->
                  <!--  <button id="delete_all" class="btn btn-danger btn-rounded"><i class="fa fa-trash"></i> Delete Selected</button>-->
                  <!-- </div>-->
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


<script>
$(document).ready(function(){
  $.ajax({
      url: "<?= base_url('Site/viewcontact'); ?>",
      method: "POST",
      data: '',
      success:function(res){
          $('#tb').html(res);
      }
  });
});
$("#add-site-form").submit(function(e){
  e.preventDefault();

  $.ajax({
      url: "<?php echo base_url('site/addcontactus'); ?>",
      method: "POST",
      data:  new FormData(this),
      cache: false,
      contentType: false,
      processData: false,
      success:function(res){
        $('#addsiteModal').modal('toggle'); 
        $('#add-site-form')[0].reset();
        $('#tb').html(res);
      }
  });
});
function editSite(id)
{
  $.ajax({
      url: "<?= base_url('site/editSite'); ?>",
      method: "POST",
      data: {
          id:id
      },
      success:function(res){
        $('#editsiteModal').html(res); 
        $('#editsiteModal').modal('toggle'); 
      }
  });
};
function deletesite(id)
{
  if (confirm('Are you sure?') == true) {
    $.ajax({
        url: "<?= base_url('site/deletesite'); ?>",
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