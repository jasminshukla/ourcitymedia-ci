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
                  <div class="col-sm-5 mt-3">
                    <div class="mb-3 row">
                      <label class="col-sm-3 col-form-label">From Date</label>
                      <div class="col-sm-9">
                        <input id="from_date" class="form-control digits" type="date" onchange="viewReporting()">
                      </div>
                    </div>
                  </div>
                  <div class="col-sm-4 mt-3">
                    <div class="mb-3 row">
                      <label class="col-sm-3 col-form-label">To Date</label>
                      <div class="col-sm-9">
                        <input id="to_date" class="form-control digits" type="date" onchange="viewReporting()">
                      </div>
                    </div>
                  </div>
                  <div class="col-sm-3 mt-3">
                    <div class="mb-3 row">
                      <label class="col-sm-3 col-form-label">Type</label>
                      <div class="col-sm-9">
                      <select id="type" class="form-control" onchange="viewReporting()">
                        <option value="">Select</option>
                        <option value="event">Event</option>
                        <option value="news">News</option>
                        <option value="attendee">Event Attendee</option>
                      </select>
                      </div>
                    </div>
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

<script>
function viewReporting()
{
  $("#tb").html('<div class="text-center"><img src="loader.gif"></div>');
  if(document.getElementById('from_date').value == 0)
  {
      alert('Please Select From Date');
      document.getElementById('from_date').focus();
      $('#type').prop('value','');
      return false;
  }
  else if($("#to_date").val()!=='')
  {
    if($("#from_date").val() > $("#to_date").val())
    {
      toastr.error('From date should be less than to date');
      $('#type').prop('value','');
      // $('#to_date').prop('value',0);
      return false;
    }
    // else
    // {
    //   toastr.error('Please Select To Date');
    //   document.getElementById('to_date').focus();
    //   $('#type').prop('value','');
    //   return false;
    // }
  }
  // else if($("#from_date").val() > $("#to_date").val())
  // {
  //     alert('From date should be less than to date');
  //     $('#type').prop('value','');
  //     $('#to_date').prop('value',0);
  //     return false;
  // }
  $.ajax({
      url: "<?= base_url('reporting/viewReporting'); ?>",
      method: "POST",
      data: {
        from_date:$('#from_date').val(),
        to_date:$('#to_date').val(),
        type:$('#type').val(),
      },
      success:function(res){
          $('#tb').html(res);
      }
  });
};

</script>