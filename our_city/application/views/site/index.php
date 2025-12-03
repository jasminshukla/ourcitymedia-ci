        <div class="page-body">
          <div class="container-fluid">
            <div class="page-title">
              <div class="row">
                <div class="col-6">
                  <h3>Terms and Condition</h3>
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
                    <h5>Terms and Condition</h5>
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
        <div class="modal fade modal-bookmark" id="editsiteModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        </div>
<script>
$(document).ready(function(){
  $.ajax({
      url: "<?= base_url('site/viewsite'); ?>",
      method: "POST",
      data: '',
      success:function(res){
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

</script>