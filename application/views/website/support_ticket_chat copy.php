<style>
    .dashboard-section .faq-content {
    min-height: unset !important;
}
.admin-badge{
    font-size: 10px;
    background: blue;
    padding: 2px;
    color: #fff;
    border-radius: 7px;
}
.user-badge{
    font-size: 10px;
    background: green;
    padding: 2px;
    color: #fff;
    border-radius: 7px;
}
</style>

<!-- breadcrumb start -->
<section class="breadcrumb-section pt-0">
        <img src="<?= base_url('website_assets/images/website/support_chat.png');?>" class="bg-img img-fluid blur-up lazyload" alt="">
        <div class="breadcrumb-content">
            <div>
                <h2><?= $title; ?></h2>
                <nav aria-label="breadcrumb" class="theme-breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= base_url(); ?>">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page"><?= $title; ?></li>
                    </ol>
                </nav>
            </div>
        </div>
    </section>
    <!-- breadcrumb end -->


    <!-- section start-->
    <section class="small-section dashboard-section bg-inner" data-sticky_parent>   
        <div class="container">
            <div class="row">
                <div class="col-lg-12 mb-5">
                    <div class="product_img_scroll" data-sticky_column>
                        <div class="faq-content tab-content" id="top-tabContent">
                            <h4><?= $ticket['subject']; ?></h4>
                            <p class="text-dark"><strong>Created at -</strong> <?= date('D, d M Y',strtotime($ticket['created']));?></p>
                            <p class="text-dark"><strong>Problem -</strong> <?= $ticket['problem']; ?></p>
                            <p class="text-dark"><strong>Category -</strong> <?= $ticket['category']; ?></p>
                            <p class="text-dark"><strong>Ticket ID -</strong> <span class="text-primary">#<?= $ticket['ticket_id']; ?></span></p>
                            <p class="text-dark"><strong class="text-dark">Status -</strong> 
                                <?php if($ticket['status'] == '1'){ echo '<span class="text-primary">Open</span>';} else if($ticket['status'] == '0'){ echo '<span class="text-danger">Closed</span>';} else if($ticket['status'] == '2'){ echo '<span class="text-success">In progress</span>';} ?>
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-12">
                    <div class="product_img_scroll" data-sticky_column>
                        <div class="faq-content tab-content" id="top-tabContent">
                            <h4>Conversation</h4><hr>
                            <?php if(!empty($chats)){ ?>
                            <div class="conversation">
                                <?php foreach($chats as $chat){ ?>
                                <div class="row mt-3">
                                    <div class="col-md-1">
                                        <img src="<?= base_url('website_assets/images/website/avatar.png'); ?>" class="img-fluid blur-up lazyloaded" style="height:34px;">
                                    </div>
                                    <div class="col-md-11">
                                        <?php if($chat['usertype'] == 'user'){ ?>
                                            <span style="font-weight: bold;font-size: 15px;"><?= $chat['fullname']; ?></span>
                                            <span class="user-badge">you</span>
                                        <?php }else{ ?>
                                            <span style="font-weight: bold;font-size: 15px;">Admin</span>
                                            <span class="admin-badge">admin</span>
                                        <?php } ?>
                                        <p><?= date('D d,M Y',strtotime($chat['created']));?></p>
                                        <p class="text-dark"><?= $chat['message']; ?></p>
                                        
                                    </div>
                                    
                                </div>
                                <hr>
                                <?php } ?>
                                <?php if($ticket['status'] == '2'){ ?>
                                <a href="javascript:void(0)" class="btn btn-primary" onclick="replyChat()">Reply</a>
                                <?php } ?>
                            </div>
                            <?php }else{ ?>
                                <h5 class="text-dark text-center">Please wait for the response</h5>
                            <?php } ?>
                           
                        </div>
                    </div
                </div>
            </div>
        </div>
    </section>
    <!-- section end-->
    <!-- Modal -->
    <div class="modal fade modal-bookmark" id="replyModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Reply</h5>
            <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
            <form class="form-bookmark" id="reply-form">
                <div class="row g-2">
                <div class="mb-3 mt-0 col-md-12">
                    <label for="bm-title">Message</label>
                    <textarea class="form-control" id="message" name="message" required></textarea>
                </div>
                </div>
                <button class="btn btn-primary" type="submit">Send</button>
            </form>
            </div>
        </div>
        </div>
    </div>
<script>
    function replyChat(){
        $('#replyModal').modal('toggle'); 
        $('#reply-form')[0].reset();
    }
    $("#reply-form").submit(function(e){
        e.preventDefault();
        $('button[type=submit]').attr('disabled', 'disabled');
        $('button[type=submit]').html('<i class="fa fa-circle-o-notch fa-spin"></i> Sending...');
        $.ajax({
            url: "<?php echo base_url('website/replyChat'); ?>",
            method: "POST",
            data: {
                message:$('#message').val(),
                ticket_id:'<?= $ticket_id; ?>',                    
            },
            dataType:'json',
            success:function(res){
                $('button[type=submit]').removeAttr('disabled');
                $('button[type=submit]').html('Send');
                if(res.return)
                {
                    Swal.fire({
                    position: 'center',
                    icon: 'success',
                    title: res.msg,
                    showConfirmButton: false,
                    timer: 2500
                    })
                    setTimeout(function() {
                        location.reload();
                    }, 3000);
                }
                else
                {
                    Swal.fire({
                    position: 'center',
                    icon: 'error',
                    title: res.msg,
                    showConfirmButton: false,
                    timer: 2500
                    })
                    setTimeout(function() {
                        location.reload();
                    }, 3000);
                }
            }
        });
    })
</script>
