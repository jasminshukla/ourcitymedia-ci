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
                  <div class="col-sm-6 mt-3">
                    <div class="mb-3 row">
                      <label class="col-sm-3 col-form-label">Date range</label>
                      <div class="col-sm-9">
                      <select id="date_range" class="form-control" onchange="handleDateRange()">
                        <option value="">Select</option>
                        <option value="Today">Today</option>
                        <option value="Yesterday">Yesterday</option>
                        <option value="Last 7 Days">Last 7 Days</option>
                        <option value="Last 30 Days">Last 30 Days</option>
                        <option value="This Month">This Month</option>
                        <!-- <option value="Last Month">Last Month</option> -->
                        <option value="Custom Range">Custom Range</option>
                      </select>
                      </div>
                    </div>
                  </div>
                  <div class="col-sm-6 mt-3">
                    <div class="mb-3 row">
                      <label class="col-sm-3 col-form-label">From Date</label>
                      <div class="col-sm-9">
                        <input id="from_date" class="form-control digits" type="date" onchange="viewReporting()" max="<?= date("Y-m-d"); ?>">
                      </div>
                    </div>
                  </div>
                  <div class="col-sm-6 mt-3">
                    <div class="mb-3 row">
                      <label class="col-sm-3 col-form-label">To Date</label>
                      <div class="col-sm-9">
                        <input id="to_date" class="form-control digits" type="date" onchange="viewReporting()" max="<?= date("Y-m-d"); ?>">
                      </div>
                    </div>
                  </div>
                  <div class="col-sm-6 mt-3">
                    <div class="mb-3 row">
                      <label class="col-sm-3 col-form-label">Type</label>
                      <div class="col-sm-9">
                      <select id="type" class="form-control" onchange="viewReporting()">
                        <option value="">Select</option>
                        <option value="subscription">Subscription</option>
                        <?php if($this->session->userdata('staff_type') !== 'Sales'){ ?>
                        <option value="user">User</option>
                        <option value="payment">Payment</option>
                        <option value="vendor_list">Vendor List</option>
                        <option value="staff_wise_order">Staff Wise Order</option>
                        <option value="vendor_wise_redemption">Vendor Wise Redemption</option>
                        <option value="user_wise_redemption">User Wise Redemption</option>
                        <option value="user_subscription_expiry">User wise subscription expiry</option>
                        <option value="subscription_expiry_tobe">subscription expiry tobe</option>
                        <option value="support_ticket">Support ticket</option>
                        <?php } ?>
                      </select>
                      </div>
                    </div>
                  </div>
                  <div class="col-sm-6 mt-3 vendor-div" style="display:none">
                    <div class="mb-3 row">
                      <label class="col-sm-3 col-form-label">Vendor</label>
                      <div class="col-sm-9">
                        <select id="vendor" class="form-control" onchange="viewReporting()">
                          <option value="">Select</option>
                          <?php foreach($vendors as $vendor){ ?>
                              <option value="<?= $vendor['id']; ?>" 
                              <?php if($this->session->userdata('usertype') == 'vendor'){ echo ($this->session->userdata('id') == $vendor['id']) ? "selected" : "";} ?>
                              ><?= $vendor['name']; ?></option>
                          <?php } ?>
                        </select>
                      </div>
                    </div>
                  </div>
                  <div class="col-sm-6 mt-3 staff-div" style="display:none">
                    <div class="mb-3 row">
                      <label class="col-sm-3 col-form-label">Staff</label>
                      <div class="col-sm-9">
                        <select id="staff" class="form-control" onchange="viewReporting()">
                          <option value="">Select</option>
                          <?php foreach($staffs as $staff){ ?>
                              <option value="<?= $staff['id']; ?>"><?= $staff['fullname']; ?></option>
                          <?php } ?>
                        </select>
                      </div>
                    </div>
                  </div>
                  <div class="col-sm-6 mt-3 user-div" style="display:none">
                    <div class="mb-3 row">
                      <label class="col-sm-3 col-form-label">User</label>
                      <div class="col-sm-9">
                        <select id="user" class="form-control" onchange="viewReporting()">
                          <option value="">Select</option>
                          <?php foreach($users as $user){ ?>
                              <option value="<?= $user['id']; ?>"><?= $user['fullname']; ?></option>
                          <?php } ?>
                        </select>
                      </div>
                    </div>
                  </div>
                  <div class="col-sm-6 mt-3 support-ticket-div" style="display:none">
                    <div class="mb-3 row">
                      <label class="col-sm-3 col-form-label">Status</label>
                      <div class="col-sm-9">
                        <select id="status" class="form-control" onchange="viewReporting()">
                          <option value="">Select</option>
                          <option value="1">open</option>
                          <option value="0">close</option>
                          <option value="2">progress</option>
                          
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
<!-- Modal -->
<div class="modal fade modal-bookmark" id="vendorPlanModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Plans</h5>
        <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body vendor-plans">
      
      </div>
    </div>
  </div>
</div>
<script>
function viewReporting()
{
  if($('#type').val() == 'subscription'){
    $('.vendor-div').show();
    $('.staff-div').show();
    var vendor = $('#vendor').val();
    var staff = $('#staff').val();
  }else{
    $('.vendor-div').hide();
    $('.staff-div').hide();
    var vendor = '';
    var staff = '';
  }
  if($('#type').val() == 'user_wise_redemption' || $('#type').val() == 'user_subscription_expiry'){
    $('.user-div').show();
    var user = $('#user').val();
  }else{
    $('.user-div').hide();
    var user = '';
  }
  if($('#type').val() == 'support_ticket'){
    $('.support-ticket-div').show();
    var status = $('#status').val();
  }else{
    $('.support-ticket-div').hide();
    var status = '';
  }
  if(document.getElementById('date_range').value == '')
  {
      toastr.error('Please Select Date Range');
      document.getElementById('date_range').focus();
      $('#type').prop('value','');
      return false;
  }
  else if(document.getElementById('from_date').value == 0)
  {
      toastr.error('Please Select From Date');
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
  
  $.ajax({
      url: "<?= base_url('report/viewReport'); ?>",
      method: "POST",
      data: {
        from_date:$('#from_date').val(),
        to_date:$('#to_date').val(),
        type:$('#type').val(),
        vendor:vendor,
        staff:staff,
        user:user,
        status:status,
      },
      success:function(res){
          $('#tb').html(res);
      }
  });
};

function handleDateRange()
{
  if($('#date_range').val()!=='Custom Range')
  {
    $("#from_date").attr("disabled", true);
    $("#to_date").attr("disabled", true);
  }
  else
  {
    $("#from_date").attr("disabled", false);
    $("#to_date").attr("disabled", false);
    $("#from_date").val('');
    $("#to_date").val('');
  }
  
  var val = $('#date_range').val();
  var today = new Date();
  var todayy = new Date();
  var yesterday = new Date(today);
  var last7 = new Date(today);
  var last30 = new Date(today);

  yesterday.setDate(today.getDate() - 1);
  last7.setDate(today.getDate() - 7);
  last30.setDate(today.getDate() - 30);

  var tdd = String(today.getDate()).padStart(2, '0');
  var tmm = String(today.getMonth() + 1).padStart(2, '0'); //January is 0!
  var tyyyy = today.getFullYear();

  var ydd = String(yesterday.getDate()).padStart(2, '0');
  var ymm = String(yesterday.getMonth() + 1).padStart(2, '0'); //January is 0!
  var yyyyy = yesterday.getFullYear();
  //last 7 
  var last7dd = String(last7.getDate()).padStart(2, '0');
  var last7mm = String(last7.getMonth() + 1).padStart(2, '0'); //January is 0!
  var last7yyyy = last7.getFullYear();
  //last 30 
  var last30dd = String(last30.getDate()).padStart(2, '0');
  var last30mm = String(last30.getMonth() + 1).padStart(2, '0'); //January is 0!
  var last30yyyy = last30.getFullYear();



  today = tyyyy + '-' + tmm + '-' + tdd;
  yesterday = yyyyy + '-' + ymm + '-' + ydd;
  last7 = last7yyyy + '-' + last7mm + '-' + last7dd;
  last30 = last30yyyy + '-' + last30mm + '-' + last30dd;
  thisMonthFrom = tyyyy + '-' + tmm + '-01';
  todayMonth = '"'+tmm+'"';
  thisMonthTo = tyyyy + '-' + tmm + '-' + getDaysInMonth(todayMonth,tyyyy);
  //last month
  // if(tmm == '01'){lastMonth = 12;}else{lastMonth = tmm-1;}
  lastMonth = tmm-1;
  
  lastMonthFrom = tyyyy + '-' + lastMonth + '-01';
  lastMonthTo = tyyyy + '-' + lastMonth + '-' + getDaysInMonth(lastMonth,tyyyy);
  if(val == 'Today')
  {
    $('#from_date').val(today);
    $('#to_date').val(today);
  }
  else if(val == 'Yesterday')
  {
    $('#from_date').val(yesterday);
    $('#to_date').val(yesterday);
  }
  else if(val == 'Last 7 Days')
  {
    $('#from_date').val(last7);
    $('#to_date').val(today);
  }
  else if(val == 'Last 30 Days')
  {
    $('#from_date').val(last30);
    $('#to_date').val(today);
  }
  else if(val == 'This Month')
  {
    $('#from_date').val(thisMonthFrom);
    $('#to_date').val(thisMonthTo);
  }
  // else if(val == 'Last Month')
  // {
  //   $('#from_date').val(lastMonthFrom);
  //   $('#to_date').val(lastMonthTo);
  // }
  viewReporting();
};
function getDaysInMonth(m, y) {
    return m===2 ? y & 3 || !(y%25) && y & 15 ? 28 : 29 : 30 + (m+(m>>3)&1);
}
function vendorPlanDetail(vendor_id){
  $.ajax({
      url: "<?= base_url('report/vendorPlanDetail'); ?>",
      method: "POST",
      data: {
        vendor_id:vendor_id,
      },
      success:function(res){
          $('.vendor-plans').html(res);
      }
  });
}
</script>