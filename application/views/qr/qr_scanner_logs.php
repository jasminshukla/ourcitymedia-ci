<script type="text/javascript" src="<?= base_url('instascan.min.js'); ?>"></script>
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
                      </div>
                      <?php if($this->session->userdata('usertype') == 'admin'){ ?>
                        <div class="mb-3 mt-3 col-md-6">
                          <label for="bm-title">Organizer</label>
                          <select name="organizer_id" id="organizer_id" class="form-control" onchange="fetch_event2(this.value)" required>
                            <option value="">Select</option>
                            <?php foreach($organizers as $organizer){ ?>
                            <option value="<?= $organizer['id'] ?>"><?= $organizer['fullname']; ?></option>
                            <?php } ?>
                          </select>  
                        </div>
                        <div class="mb-3 mt-3 col-md-6">
                          <label for="bm-title">Event</label>
                          <select name="event_id" id="event_id" class="filter-event form-control" onchange="viewQrScannerLogs()" required>
                          </select>  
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
 <script>
  $(document).ready(function(){
    $('#tb').load('<?= base_url('qr/viewQrScannerLogs') ?>');
});
function fetch_event2(organizer_id) {
    $.ajax({
      url: "<?= base_url('dashboard/fetch_event'); ?>",
      method: "POST",
      data: {
        organizer_id: organizer_id
      },
      success: function(data) {
        $(".filter-event").html(data);
      },
    });
  }
function viewQrScannerLogs(){
  $("#tb").html('<div class="text-center"><img src="loader.gif"></div>');
  $.ajax({
      url: "<?= base_url('qr/viewQrScannerLogs'); ?>",
      method: "POST",
      data: {
        organizer_id:$('#organizer_id').val(),
        event_id:$('#event_id').val(),
      },
      success:function(res){
          $('#tb').html(res);
      }
  });
}
 </script>