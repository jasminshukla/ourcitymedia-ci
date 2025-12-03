<style>
    .trending-news-item .trending-news-thumb .icon a {
    height: 33px;
    width: 33px;
    background: #ededed;}
    .social-icon{
        height: 28px;
    }
    .share-i a{
        padding: 0px 0px 0px 19px;
    }
</style>
    <!--====== ALL POST PART START ======-->

    <section class="all-post-area pt-55">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-12">
                    <div class="post-entertainment">
                        <div class="section-title">
                            <h3 class="title"><?= $category['name']; ?></h3>
                        </div>
                        <div class="row">
                        <?php foreach($all_news as $news){
                            if($news['media_type'] == 'image'){
                                $url = base_url('news-detail/'.$news['id'].'');
                                $error_url = "";
                            }else{
                                $url = $news['video_url'];
                                $error_url = "this.src='".base_url('website_assets/images/video.png')."'";
                            }
                            ?>
                            <div class="col-lg-4">
                                <div class="trending-news-item">
                                    <div class="trending-news-thumb">
                                        <a href="<?= $url; ?>" target="blank">
                                            <!-- <img src="<?= base_url('assets/uploads/'.$news['media_url'].''); ?>" alt="trending" onerror="<?= $error_url; ?>"> -->
                                        </a>
                                        <?php if($news['media_type'] == 'image'){ ?>
                                            <a href="<?= base_url('news-detail/'.$news['id'].'') ?>" target="blank">
                                                <img src="<?= base_url('assets/uploads/'.$news['media_url'].''); ?>" alt="trending">
                                            </a>
                                        <?php } else{?>
                                            <a href="<?= $news['video_url'] ?>" target="blank">
                                                <img src="<?= base_url('assets/uploads/'.$news['media_url'].''); ?>" alt="trending" onerror="this.src='<?= base_url('website_assets/images/video.png'); ?>'">
                                                <div class="overlay">
                                                    <a href="<?= $news['video_url'] ?>" class="myicon" title="Click here" target="blank">
                                                        <i class="fa fa-video"></i>
                                                    </a>
                                                </div>
                                            </a>
                                            <!-- <iframe width="400" height="250" src="<?= $news['media_url']; ?>" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe> -->
                                        <?php } ?>
                                        <div class="icon">
                                            <a href="javascript:void(0)" onclick="shareNews('<?= base_url('news-detail/'.$news['id'].'') ?>')">
                                            <img src="<?= base_url('website_assets/images/icons/share.png') ?>" alt="" style="height: 16px;width: 15px;">
                                            </a>
                                        </div>
                                    </div>
                                    <div class="trending-news-content">
                                        <div class="post-meta">
                                            <div class="meta-categories">
                                                <a href="#"><?= strtoupper($news['category_name']); ?></a>
                                            </div>
                                            <div class="meta-date">
                                                <span><?= date('M m, Y',strtotime($news['created']));?></span>
                                            </div>
                                        </div>
                                        <a href="<?= base_url('news-detail/'.$news['id'].'') ?>">
                                            <h3 class="title"><?= $news['title'];?></h3>
                                            <?php if(strlen($news['description'] > 200)){ ?>
                                                <p class="text"><?= substr($news['description'],0,200);?>...<a class="text-blue" href="<?= base_url('news-detail/'.$news['id'].'') ?>">Read More</p></a>
                                            <?php } else{ ?>
                                                <p class="text"><?= $news['description'];?></p>
                                            <?php } ?>
                                        </a>
                                    </div>
                                </div>
                            </div>
                           
                        <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!--====== ALL POST PART ENDS ======-->
<script>
     function shareNews(link){
		Swal.fire({
		title: 'Share',
        html:
        '<div class="share-i">'+
        '<a class="i-share-btn i-whatsapp" data-title="WhatsApp" href="https://wa.me/?text='+link+'" target="_blank"><img class="social-icon" src="<?= base_url('website_assets/images/icons/whatsapp.png') ?>"></a>'+
        '<a class="i-share-btn i-facebook" data-title="Facebook" href="https://www.facebook.com/sharer/sharer.php?u='+link+'" target="_blank"><img class="social-icon" src="<?= base_url('website_assets/images/icons/facebook.png') ?>"></a>'+
        '<a class="i-share-btn i-snapchat" data-title="Mail" href="mailto:?Subject=Check this news&Body= '+link+'" target="_blank"><img class="social-icon" src="<?= base_url('website_assets/images/icons/gmail.png') ?>"></a>'+
        '<a class="i-share-btn i-snapchat" data-title="Twitter" href="http://twitter.com/share?url='+link+'" target="_blank"><img class="social-icon" src="<?= base_url('website_assets/images/icons/twitter.png') ?>"></i></a>'+
        '<a class="i-share-btn i-telegram" data-title="Telegram" href="http://t.me/share/url?url='+link+'" target="_blank"><img class="social-icon" src="<?= base_url('website_assets/images/icons/telegram.png') ?>"></a>'+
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
	}
</script>