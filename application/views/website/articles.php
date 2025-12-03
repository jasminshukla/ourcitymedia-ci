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
                            <h3 class="title"><?= $author['name']; ?></h3>
                        </div>
                        <div class="row">
                        <?php foreach($articles as $article){
                            ?>
                            <div class="col-lg-4">
                                <div class="trending-news-item aa">
                                    <div class="trending-news-thumb">
                                            <a href="<?= base_url('article-detail/'.$article['id'].'') ?>" target="blank">
                                                <img src="<?= IMGS_URL.'assets/uploads/'.$article['icon'].''; ?>" alt="trending">
                                                
                                            </a>
                                        <div class="icon">
                                            <a href="javascript:void(0)" onclick="shareArticle('<?= base_url('article-detail/'.$article['id'].'') ?>','<?= $article['title']; ?>')">
                                            <img src="<?= base_url('website_assets/images/icons/share.png') ?>" alt="" style="height: 16px;width: 15px;">
                                            </a>
                                        </div>
                                    </div>
                                    <div class="trending-news-content">
                                        <div class="post-meta">
                                            <div class="meta-categories">
                                                <a href="#"><?= strtoupper($author['name']); ?></a>
                                            </div>
                                            <div class="meta-date">
                                                <span><?= date('M d, Y',strtotime($article['created']));?></span>
                                            </div>
                                        </div>
                                        <a href="<?= base_url('article-detail/'.$article['id'].'') ?>">
                                            
                                            <?php if(strlen($article['title']) > 100){ ?>
                                                <h3 class="title" style="min-height: 85px;"><?= mb_substr($article['title'],0,100,'utf-8');?>...</h3>
                                            <?php } else{ ?>
                                                <h3 class="title" style="min-height: 85px;"><?= $article['title'];?></h3>
                                            <?php } ?>

                                            <?php if(strlen($article['description']) > 190){ ?>
                                                <div style="min-height: 190px;text-align: justify;">
                                                    <?= mb_substr(strip_tags($article['description']),0,190,'utf-8');?>
                                                ...<a class="text-blue read-more-btn" href="<?= base_url('article-detail/'.$article['id'].'') ?>">Read More</a>
                                                </div>
                                            <?php } else{ ?>
                                                <span><?= $article['description'];?></span>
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
     function shareArticle(link,title){
		Swal.fire({
		title: 'Share',
        html:
        '<div class="share-i">'+
        '<a class="i-share-btn i-whatsapp" data-title="WhatsApp" href="https://wa.me/?text='+title+' '+link+'" target="_blank"><img class="social-icon" src="<?= base_url('website_assets/images/icons/whatsapp.png') ?>"></a>'+
        '<a class="i-share-btn i-facebook" data-title="Facebook" href="https://www.facebook.com/sharer/sharer.php?u='+title+' '+link+'" target="_blank"><img class="social-icon" src="<?= base_url('website_assets/images/icons/facebook.png') ?>"></a>'+
        '<a class="i-share-btn i-snapchat" data-title="Mail" href="mailto:?Subject=Check this article&Body= '+title+' '+link+'" target="_blank"><img class="social-icon" src="<?= base_url('website_assets/images/icons/gmail.png') ?>"></a>'+
        '<a class="i-share-btn i-snapchat" data-title="Twitter" href="http://twitter.com/share?url='+title+' '+link+'" target="_blank"><img class="social-icon" src="<?= base_url('website_assets/images/icons/twitter.png') ?>"></i></a>'+
        '<a class="i-share-btn i-telegram" data-title="Telegram" href="http://t.me/share/url?url='+title+' '+link+'" target="_blank"><img class="social-icon" src="<?= base_url('website_assets/images/icons/telegram.png') ?>"></a>'+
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