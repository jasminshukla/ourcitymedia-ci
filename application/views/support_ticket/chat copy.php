<style>
  @media only screen and (max-width: 1366px){
    .chat-right-aside {
        flex: unset !important;
        max-width: unset !important;
        overflow: hidden;
    }
  }
    
</style>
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
      <div class="col call-chat-body">
        <div class="card">
          
          <div class="card-body p-0">
            <div class="row chat-box">
              <!-- Chat right side start-->
              <div class="col pe-0 chat-right-aside">
                <!-- chat start-->
                <div class="chat">
                  <!-- chat-header start-->
                  <div class="chat-header clearfix">
                    <div class="about">
                      <div class="name">Problem - <?= $ticket['problem']; ?></div>
                    </div>
                  </div>
                  <!-- chat-header end-->
                  <div class="chat-history chat-msg-box custom-scrollbar">
                    <?php if(!empty($list)){ ?>
                    <ul id="msg-div">
                      <?php foreach($list as $val){
                        if($val['usertype'] == 'admin'){
                        ?>
                      <li>
                        <div class="message my-message text-right">
                          <p><?= date('d-m-Y / h:i a',strtotime($val['created']));?></p>
                          <p>You: <?= $val['message']; ?></p>
                        </div>
                      </li>
                      <?php } else{ ?>
                      <li class="clearfix">
                        <div class="message other-message pull-right">
                          <p><?= date('d-m-Y / h:i a',strtotime($val['created']));?></p>
                          <p><?= $val['message']; ?></p>
                        </div>
                      </li>
                      <?php }} ?>
                    </ul>
                    <?php }else{ ?>
                      <h6 class="text-dark text-center">Please change the status from open to progress to start the chat</h6>
                    <?php } ?>
                  </div>
                  <!-- chat end-->
                  <?php if($ticket['status'] == '2'){ ?>
                  <div class="chat-message clearfix">
                    <div class="row">
                      <div class="col-xl-12 d-flex">
                        <div class="smiley-box bg-primary">
                          <div class="picker"><img src="<?= base_url('assets/images/smiley.png');?>" alt=""></div>
                        </div>
                        <div class="input-group text-box">
                          <input class="form-control input-txt-bx" id="message" type="text" name="message" placeholder="Type a message......" data-bs-original-title="" title="">
                          <button class="input-group-text btn btn-primary generate-btn" type="button" data-bs-original-title="" title="" onclick="sendMessage()">SEND</button>
                        </div>
                      </div>
                    </div>
                  </div>
                  <?php } ?>
                  <!-- Chat right side ends-->
                </div>
              </div>
              
            </div>
          </div>
        </div>
      </div>
      
      <div class="col call-chat-sidebar col-sm-12">
        <div class="card">
          <div class="card-body chat-body">
            <div class="chat-box">
              <!-- Chat left side Start-->
              <div class="chat-left-aside">
                <div class="media">
                  <div class="about">
                    <div class="name f-w-600">Ticket information</div>
                    <hr class="mt-2">
                    <div class="row mt-3">
                      <div class="col-md-7"><p>Ticket ID: </p></div>
                      <div class="col-md-5"><p>#<?= $ticket['ticket_id']; ?></p></div>
                      <hr class="mt-2">
                      <div class="col-md-7"><p>Category: </p></div>
                      <div class="col-md-5">
                        <p><?= $ticket['category']; ?></p>                        
                        <a href="javascript:void(0)"onclick="editCategory()"><i class="fa fa-edit"></i></a>
                      </div>
                      <hr class="mt-2">
                      <div class="col-md-7"><p>Open at: </p></div>
                      <div class="col-md-5"><p><?= date('d M Y',strtotime($ticket['created']));?></p></div>
                      <hr class="mt-2">
                      <div class="col-md-7"><p>Status: </p></div>
                      <div class="col-md-5"><p>
                      <?php if($ticket['status'] == '1'){ echo 'Open';} else if($ticket['status'] == '0'){ echo 'Close';} else if($ticket['status'] == '2'){ echo 'In progress';} ?>
                      <a href="javascript:void(0)"onclick="editStatus()"><i class="fa fa-edit"></i></a>
                      </p></div>
                    </div>
                  </div>
                </div>
              </div>
              <!-- Chat left side Ends-->
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
  <!-- Container-fluid Ends-->
</div>
<!-- Status Modal -->
<div class="modal fade modal-bookmark" id="statusModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Update Status</h5>
        <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form class="form-bookmark" id="status-form">
          <div class="row g-2">
            <div class="mb-3 mt-0 col-md-12">
              <label for="bm-title">Status</label>
              <select name="status" class="form-control" id="status"  required>
                  <option value="">Select</option>
                  <option value="1" <?= ($ticket['status'] == '1')?'selected':''; ?>>Open</option>
                  <option value="2" <?= ($ticket['status'] == '2')?'selected':''; ?>>In progress</option>
                  <option value="0" <?= ($ticket['status'] == '0')?'selected':''; ?>>Close</option>
                  
              </select>                   
            </div>
          </div>
          <button class="btn btn-secondary" type="submit">Save</button>
          <button class="btn btn-primary" type="button" data-bs-dismiss="modal">Cancel</button>
        </form>
      </div>
    </div>
  </div>
</div>
<!-- Category Modal -->
<div class="modal fade modal-bookmark" id="categoryModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Update Category</h5>
        <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form class="form-bookmark" id="category-form">
          <div class="row g-2">
            <div class="mb-3 mt-0 col-md-12">
              <label for="bm-title">Category</label>
              <select name="category" class="form-control" id="category"  required>
                  <option value="">Select</option> 
                  <option value="hotel" <?= ($ticket['category'] == 'hotel')?'selected':''; ?>>hotel</option>
                  <option value="website" <?= ($ticket['category'] == 'website')?'selected':''; ?>>website</option>
                  <option value="sales" <?= ($ticket['category'] == 'sales')?'selected':''; ?>>sales</option>
                  <option value="technical" <?= ($ticket['category'] == 'technical')?'selected':''; ?>>technical</option>
                  <option value="others" <?= ($ticket['category'] == 'others')?'selected':''; ?>>others</option>               
              </select>                   
            </div>
          </div>
          <button class="btn btn-secondary" type="submit">Save</button>
          <button class="btn btn-primary" type="button" data-bs-dismiss="modal">Cancel</button>
        </form>
      </div>
    </div>
  </div>
</div>
    
<script>
function sendMessage()
{
  $(".generate-btn").attr("disabled",true);       
  $(".generate-btn").html('<i class="fa fa-circle-o-notch fa-spin"></i> Sending..');
  var message = $('#message').val();
  var user_msg_div = '<li><div class="message my-message text-right"><p>You: '+message+'</p></div></li>'
  $('#msg-div').append(user_msg_div);
    if(message != ''){
      
      $.ajax({
          type: "POST",
          url : "<?= base_url('support_ticket/sendMessage');?>",
          data : {
            'message':message,
            'ticket_id':'<?= $ticket_id; ?>',
          },
          dataType:'json',
          success: function(res)
          {
            if(res.return){
              $(".generate-btn").attr("disabled",false);       
              $(".generate-btn").html('Send');
              $('#message').val('');
              toastr.success(res.msg);
              setTimeout(function() {
                  location.reload();
              }, 2000);
            }
          },
      });
     
    }
}
function editStatus(){
  $('#statusModal').modal('toggle'); 
}
function editCategory(){
  $('#categoryModal').modal('toggle'); 
}
$("#status-form").submit(function(e){
  e.preventDefault();
  $.ajax({
      url: "<?php echo base_url('support_ticket/updateTicketInfo'); ?>",
      method: "POST",
      data: {
          status:$('#status').val(),
          ticket_id:'<?= $ticket_id; ?>',
          type:'status'            
      },
      dataType:'json',
      success:function(res){
        if(res.return)
        {
          toastr.success(res.msg);
          setTimeout(function() {
            location.reload();
          }, 2000);
          
        }
        else
        {
          toastr.error(res.msg);
        }
        
      }
  });
})
$("#category-form").submit(function(e){
  e.preventDefault();
  $.ajax({
      url: "<?php echo base_url('support_ticket/updateTicketInfo'); ?>",
      method: "POST",
      data: {
          category:$('#category').val(),
          ticket_id:'<?= $ticket_id; ?>',
          type:'category'            
      },
      dataType:'json',
      success:function(res){
        if(res.return)
        {
          toastr.success(res.msg);
          setTimeout(function() {
            location.reload();
          }, 2000);
          
        }
        else
        {
          toastr.error(res.msg);
        }
        
      }
  });
})
</script>