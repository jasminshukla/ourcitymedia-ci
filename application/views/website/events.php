<style>
    .trending-news-item .trending-news-thumb .icon a {
    height: 40px;
    width: 40px;
    font-size: 15px;
    line-height: 39px;
    }
    .all-post-area {
    padding-bottom: unset !important;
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
                        <?php foreach($all_events as $events){
                           if($events['is_paid']== 'Yes'){ $is_paid = 'Paid';
                           $style='style="background:#FF5555 !important;"';
                           }else{$is_paid = 'Free';
                            $style='style="background:green !important;"';
                           } ?>
                            
                            <div class="col-lg-4">
                                <div class="trending-news-item">
                                    <div class="trending-news-thumb">
                                    <?php if($events['media_type'] == 'image'){ ?>
                                        <img src="<?= base_url('assets/uploads/'.$events['media_url'].''); ?>" alt="trending">
                                        <?php } else{?>
                                            <iframe width="400" height="250" src="<?= $events['media_url']; ?>" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                                        <?php } ?>
                                        <div class="icon">
                                            <a href="#" <?=  $style; ?>>
                                            <?= $is_paid; ?>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="trending-news-content">
                                        <div class="post-meta">
                                            <div class="meta-categories">
                                                <a href="#"><?= strtoupper($events['category_name']); ?></a>
                                            </div>
                                            <div class="meta-date">
                                                <span><?= date('M m, Y',strtotime($events['created']));?></span>
                                            </div>
                                        </div>
                                        <?php
                                        if($events['language_id'] == '2'){  //english
                                            $title = strtolower(preg_replace('/[^a-zA-Z0-9_.]/', '-', $events['title']));
                                        }else{
                                            $title = urldecode($events['title']);
                                        }
                                        ?>
                                        <a href="<?= base_url('event-detail/'.$events['id']) ?>">
                                            <span class="title"><?= $events['title'];?></span>
                                            <a style="float:right" href="<?= base_url('event-detail/'.$events['id'].'') ?>" class="btn btn-info btn-sm">View</a>
                                            <p class="text"><?= $events['description'];?></p>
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
