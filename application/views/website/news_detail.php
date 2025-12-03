<style>
    .social-icon{
        height: 28px;
    }
    .share-i a{
        padding: 0px 0px 0px 19px;
    }
    .icon {
    position: absolute;
    left: 20px;
    top: 15px;
}
.icon a {
    height: 33px;
    width: 33px;
    background: #ededed;
    color: #fff;
    line-height: 30px;
    display: inline-block;
    font-size: 14px;
    text-align: center;
    border-radius: 50%;
}
.fab{
    font-size: 25px !important;
    padding-left: 10px !important;
    padding-right: 10px !important;
}
.fa-facebook{
    color:blue !important;
}.fa-instagram{
    color:#d62976  !important;
}.fa-twitter{
    color:#00acee !important;
}.fa-youtube{
    color:red !important;
}
</style>
<?php 
if($news['language_id'] == '2'){  //english
    $title = strtolower(preg_replace('/[^a-zA-Z0-9_.]/', '-', $news['title']));
}else{
    $title = urldecode($news['title']);
}

?>
    <!--====== POST LAYOUT 1 PART START ======-->
    <section class="post-layout-1-area pb-80">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="post-layout-top-content">
                        <div class="post-categories d-flex justify-content-between align-content-center">
                            <div class="categories-item">
                                <span><?= strtoupper($news['category_name']).' / <a href="'.base_url('author-news/'.$news['author_id'].'').'">'.strtoupper($news['author_name']).'</a>'; ?></span>
                            </div>
                        </div>
                        <div class="post-content">
                            <h3 class="title"><?= $news['title']; ?></h3>
                        </div>
                        <div class="post-text pt-20">
                            <div class="row pt-10">
                                <div class="col-lg-6">
                                    <div class="post-thumb">
                                        
                                        <?php if($news['media_type'] == 'image'){ ?>
                                            <a href="<?= base_url('news-detail/'.$news['id'].'') ?>" target="blank">
                                                <img src="<?= base_url('assets/uploads/'.$news['media_url'].''); ?>" alt="trending" style="height:100%;width:100%">
                                                
                                            </a>
                                        <?php } else{?>
                                            <a href="<?= $news['video_url'] ?>" target="blank">
                                                <img src="<?= base_url('assets/uploads/'.$news['media_url'].''); ?>" alt="trending" onerror="this.src='<?= base_url('website_assets/images/video.png'); ?>'" style="height:100%;width:100%">
                                                <div class="overlay">
                                                    <a href="<?= $news['video_url'] ?>" class="myicon" title="Click here" target="blank" style="top: 50% !important;">
                                                        <i class="fa fa-video"></i>
                                                    </a>
                                                </div>
                                            </a>
                                            <!-- <iframe width="400" height="250" src="<?= $news['media_url']; ?>" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe> -->
                                        <?php } ?>
                                        <div class="icon">
                                            <a href="javascript:void(0)" class="share-prod-shop">
                                            <img src="<?= base_url('website_assets/images/icons/share.png') ?>" alt="" style="height: 16px;width: 15px;">
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    
                                    <div class="text" style="text-align: justify;">
                                        <p><?= $news['description']; ?></p>
                                    </div>
                                    <div class="text" style="text-align: justify;">
                                        <p><strong>Author-</strong><?= $news['author_name']; ?></p>
                                        <?php if($news['insta_url']){ ?>
                                        <a href="<?= $news['insta_url']; ?>" target="_blank"><i class="fab fa-instagram"></i></a>
                                        <?php } if($news['fb_url']){?>
                                        <a href="<?= $news['fb_url']; ?>" target="_blank"><i class="fab fa-facebook"></i></a>
                                        <?php } if($news['twitter_url']){?>
                                        <a href="<?= $news['twitter_url']; ?>" target="_blank"><i class="fab fa-twitter"></i></a>
                                        <?php } if($news['youtube_url']){?>
                                        <a href="<?= $news['youtube_url']; ?>" target="_blank"><i class="fab fa-youtube"></i></a>
                                        <?php }?>
                                    </div>
                                    <?php  $is_expired="";
                                        if($this->session->userdata('user_logged_in'))
                                        {
                                            $userData = $this->model->getRowData('user',['id'=>$this->session->userdata('user_id')]);
                                            $is_expired = checkSubscriptionExpiration($userData['package_expired_on']);
                                        }
                                        if($is_expired == 'expired' || $is_expired == '')
                                        {
                                            if(!empty( $advertisement)){
                                    ?>
                                    <div class="post_gallery_items">
                                        <div class="section-title d-flex justify-content-between align-items-center ">
                                            <h6>Advertisement</h6>
                                        </div>
                                        <div class="gallery_item gallery_item-style-2">
                                            <div class="gallery_item_thumb">
                                            <a href="<?= $advertisement['link']; ?>" target="_blank">
                                                <img src="<?= base_url('assets/uploads/'.$advertisement['banner'].'') ?>" alt="advertisement" style="height: 75px;">
                                            </a>
                                            </div>
                                        </div>
                                    </div>
                                    
                                <?php }} ?>
                                </div>
                                <div class="col-lg-6">
                                <!-- <button class="share-prod-shop btn Create-a service-btn-bk scheduleBtn"><i class="bi bi-share-fill"></i> Share</button> -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php
$shopLink = base_url('news-detail/'.$news['id'].'');
?>

    <!--====== POST LAYOUT 1 PART ENDS ======-->
    <script>
 $('.share-prod-shop').on('click', function(){
		Swal.fire({
		title: 'Share',
        html:
        '<div class="share-i">'+
        '<a class="i-share-btn i-whatsapp" data-title="WhatsApp" href="https://wa.me/?text=<?php echo $shopLink;?>" target="_blank"><img class="social-icon" src="<?= base_url('website_assets/images/icons/whatsapp.png') ?>"></a>'+
        '<a class="i-share-btn i-facebook" data-title="Facebook" href="https://www.facebook.com/sharer/sharer.php?u=<?php echo $shopLink; ?>" target="_blank"><img class="social-icon" src="<?= base_url('website_assets/images/icons/facebook.png') ?>"></a>'+
        '<a class="i-share-btn i-snapchat" data-title="Mail" href="mailto:?Subject=Check this news&Body= <?php echo $shopLink; ?>" target="_blank"><img class="social-icon" src="<?= base_url('website_assets/images/icons/gmail.png') ?>"></a>'+
        '<a class="i-share-btn i-snapchat" data-title="Twitter" href="http://twitter.com/share?url=<?php echo $shopLink; ?>" target="_blank"><img class="social-icon" src="<?= base_url('website_assets/images/icons/twitter.png') ?>"></i></a>'+
        '<a class="i-share-btn i-telegram" data-title="Telegram" href="http://t.me/share/url?url=<?php echo $shopLink; ?>" target="_blank"><img class="social-icon" src="<?= base_url('website_assets/images/icons/telegram.png') ?>"></a>'+
        '</div>',
        showCloseButton: true,
        showConfirmButton: false,
		showClass: {
		popup: 'animate__animated animate__fadeInDown'
		},
		hideClass: {
		popup: 'animate__animated animate__fadeOutUp'
		}
		})
	})
</script>