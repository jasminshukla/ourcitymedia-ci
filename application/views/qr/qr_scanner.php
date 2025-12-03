<script type="text/javascript" src="<?= base_url('instascan.min.js'); ?>"></script>
<div class="page-body">
          <div class="container-fluid">
            <div class="page-title">
              <div class="row">
                <div class="col-6">
                  <h3><?= $title; ?></h3>
                </div>
                <div class="col-6">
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
                 </div>
                  </div>
                  <div class="card-body">
                    <div class="row">
                      <div class="col-md-6">
                        <video id="preview" style="width:100%;"></video>
                      </div>
                      <div class="col-md-6">
                        <p class="content"></p>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-- Container-fluid Ends-->
        </div>
        <script type="text/javascript">
            let scanner = new Instascan.Scanner({ video: document.getElementById('preview') });
            scanner.addListener('scan', function (content) {
              handleScannedData(content);              
            });
            Instascan.Camera.getCameras().then(function (cameras) {
              if (cameras.length > 0) {
                scanner.start(cameras[1]);
              } else {
                alert('No cameras found.');
              }
            }).catch(function (e) {
              console.error(e);
            });
            function handleScannedData(content){
              var event_name = content.split('Event name - ')[1];
              if(typeof(event_name)  === "undefined"){
                    toastr.error('Invalid QR');
                    return false;
              }
              $('.content').html(content);
              var event_index = event_name.indexOf(" | User name -");
              var event_substring = event_name.substr(0, event_index);
              var event_title = event_substring;
              //user mobile
              var mobile = content.split('User mobile - ')[1];
              var user_index = mobile.indexOf(" | Type -");
              var user_substring = mobile.substr(0, user_index);
              var user_mobile = user_substring;
              //event type
              var type = content.split('Type - ')[1];
              var type_index = type.indexOf(" | Quantity -");
              var type_substring = type.substr(0, type_index);
              var event_type = type_substring;

              var event_id = content.split('Event id - ')[1];


             
              $.ajax({
                  url: "<?= base_url('events/handleScannedData'); ?>",
                  method: "POST",
                  data: {
                    event_title:event_title,
                    event_id:event_id,
                    user_mobile:user_mobile,
                    event_type:event_type,
                  },
                  dataType:'json',
                  success:function(res){
                    if(res.return)
                    {
                      toastr.success(res.msg);
                    }
                    else
                    {
                      toastr.error(res.msg);
                    }
                  }
              });
            }
        </script>