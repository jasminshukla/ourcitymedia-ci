<?php  $is_expired="";
if($this->session->userdata('user_logged_in'))
{
    $userData = $this->model->getRowData('user',['id'=>$this->session->userdata('user_id')]);
    $is_expired = checkSubscriptionExpiration($userData['package_expired_on']);
    
} ?>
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
    <!--====== SINGLE PLAY POST PART START ======-->
    <?php if(!empty($slider_news)){ ?>
    <section class="single-play-post-area mt-20">
        <div class="container custom-container">
            <div class="single-play-box">
                <div class="row single-play-post-slider">
                    <?php if(count($slider_news) == 1){$col_class = 'col-lg-12';}else{$col_class = 'col-lg-6';} foreach($slider_news as $news){
                        if($news['language_id'] == '2'){  //english
                            $title = strtolower(preg_replace('/[^a-zA-Z0-9_.]/', '-', $news['title']));
                        }else{
                            $title = urldecode($news['title']);
                        }
                        ?>
                    <div class="<?= $col_class; ?>">
                        <div class="single-play-post-item">
                            <?php if($news['media_type'] == 'image'){ ?>
                                <a href="<?= base_url('news-detail/'.$news['id'].'') ?>" target="blank">
                                    <img src="<?= IMGS_URL.'assets/uploads/'.$news['media_url'].''; ?>" alt="trending">
                                    
                                </a>
                            <?php } else{?>
                                <a href="<?= $news['video_url'] ?>" target="blank">
                                    <img src="<?= IMGS_URL.'assets/uploads/'.$news['media_url'].''; ?>" alt="trending" onerror="this.src='<?= base_url('website_assets/images/video.png'); ?>'">
                                </a>
                                <!-- <iframe width="500" height="355" src="<?= $news['media_url']; ?>" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe> -->
                            <?php } ?>
                            <div class="single-play-post-content">
                                <div class="post-meta">
                                    <div class="meta-categories">
                                        <a href="#"><?= strtoupper($news['category_name']).' / '.strtoupper($news['city_name']).' / <a href="'.base_url('author-news/'.$news['author_id'].'').'">'.strtoupper($news['author_name']).'</a>'; ?></a>
                                    </div>
                                    <div class="meta-date">
                                        <span><?= date('d-m',strtotime($news['created']));?></span>
                                    </div>
                                </div>
                                <h3 class="title"><a href="<?= base_url('news-detail/'.$news['id'].'') ?>"><?= ucfirst($news['title']); ?></a></h3>
                            </div>
                            
                        </div>
                    </div>
                    <?php if($is_expired == 'expired' || $is_expired == ''){
                    if(!empty($slider_advertisement)){
                    ?>
                        <div class="<?= $col_class; ?>">
                    <a href="<?= $slider_advertisement['link']; ?>" target="_blank">
                            <div class="single-play-post-item">
                                <img src="<?= IMGS_URL.'assets/uploads/'.$slider_advertisement['banner'].'' ?>" alt="trending" style="height: 365px;">
                            </div>
                    </a>
                        </div>
                    <?php }} ?>
                    <?php } ?>
                    
                    
                </div>
            </div>
        </div>
    </section>
    <?php } ?>
    <!--====== SINGLE PLAY POST PART ENDS ======-->

    <!--====== VIDEO NEWS PART START ======-->

    <section class="video-news-area">
        <div class="container custom-container">
            
        </div>
    </section>

    <!--====== VIDEO NEWS PART ENDS ======-->
    
    <!--====== Breaking PART START ======-->
    <?php if(count($breaking_news) >=4){ ?>
    <section class="feature-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section-title">
                        <h3 class="title heading">Breaking news</h3>
                    </div>
                </div>
            </div>
            <div class="row feature-post-slider">
                <?php foreach($breaking_news as $breaking){
                    $category = $this->model->getRowData('news_category',['id'=>$breaking['category_id']])['name'];
                    if($breaking['city_id']){
                        $city = $this->model->getRowData('news_city',['id'=>$breaking['city_id']])['name'];
                    }else{
                        $city = '';
                    }
                    if($breaking['language_id'] == '2'){  //english
                        $title = strtolower(preg_replace('/[^a-zA-Z0-9_.]/', '-', $breaking['title']));
                    }else{
                        $title = urldecode($breaking['title']);
                    }
                    
                    ?>
                <div class="col-lg-3">
                    <div class="feature-post">
                        <div class="feature-post-thumb">
                            <?php if($breaking['media_type'] == 'image'){ ?>
                                <a href="<?= base_url('news-detail/'.$breaking['id'].'') ?>" target="blank">
                                    <img src="<?= IMGS_URL.'assets/uploads/'.$breaking['media_url'].''; ?>" alt="trending">
                                    
                                </a>
                            <?php } else{?>
                                <!-- <a href="<?= $breaking['video_url'] ?>" target="blank"> -->
                                    <img src="<?= IMGS_URL.'assets/uploads/'.$breaking['media_url'].''; ?>" alt="trending" onerror="this.src='<?= base_url('website_assets/images/video.png'); ?>'" class="image">
                                    <div class="overlay">
                                        <a href="<?= $breaking['video_url'] ?>" class="myicon" title="Click here" target="blank">
                                            <i class="fa fa-video"></i>
                                        </a>
                                    </div>
                                <!-- </a> -->
                            <?php } ?>
                        </div>
                        <div class="feature-post-content">
                            <div class="post-meta">
                                <div class="meta-categories">
                                    <a href="#"><?= ucfirst($category).' / '.ucfirst($city); ?></a>
                                </div>
                                <div class="meta-date">
                                    <span><?= date('d-m',strtotime($breaking['created']));?></span>
                                </div>
                            </div>
                            <h4 class="title"><a href="<?= base_url('news-detail/'.$breaking['id'].'') ?>"><?= mb_substr($breaking['title'],0,50,'utf-8');?><?php if(strlen($breaking['title']>55)){echo '...';} ?></a></h4>
                        </div>
                    </div>
                </div>
                <?php } ?>
            </div>
        </div>
    </section>
    <?php } ?>

    <!--====== Events PART START ======-->
    <?php if(count($latest_events) >=4){ ?>
    <section class="feature-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section-title">
                        <h3 class="title heading">Latest Events</h3>
                    </div>
                </div>
            </div>
            <div class="row feature-post-slider">
                <?php foreach($latest_events as $events){
                    $category = $this->model->getRowData('event_category',['id'=>$events['category_id']])['name'];
                    if($events['city_id']){
                        $city = $this->model->getRowData('news_city',['id'=>$events['city_id']])['name'];
                    }else{
                        $city = '';
                    }
                    if($events['language_id'] == '2'){  //english
                        $title = strtolower(preg_replace('/[^a-zA-Z0-9_.]/', '-', $events['title']));
                    }else{
                        $title = urldecode($events['title']);
                    }
                    
                    ?>
                <div class="col-lg-3">
                    <div class="feature-post">
                        <div class="feature-post-thumb">
                            <?php if($events['media_type'] == 'image'){ ?>
                                <a href="<?= base_url('event-detail/'.$events['id'].'') ?>" target="blank">
                                    <img src="<?= IMGS_URL.'assets/uploads/'.$events['media_url'].''; ?>" alt="trending">
                                    
                                </a>
                            <?php } else{?>
                                <!-- <a href="<?= $events['video_url'] ?>" target="blank"> -->
                                    <img src="<?= IMGS_URL.'assets/uploads/'.$events['media_url'].''; ?>" alt="trending" onerror="this.src='<?= base_url('website_assets/images/video.png'); ?>'" class="image">
                                    <div class="overlay">
                                        <a href="<?= $events['video_url'] ?>" class="myicon" title="Click here" target="blank">
                                            <i class="fa fa-video"></i>
                                        </a>
                                    </div>
                                <!-- </a> -->
                            <?php } ?>
                        </div>
                        <div class="feature-post-content">
                            <div class="post-meta">
                                <div class="meta-categories">
                                    <a href="#"><?= ucfirst($category).' / '.ucfirst($city); ?></a>
                                </div>
                                <div class="meta-date">
                                    <span><?= date('d-m',strtotime($events['created']));?></span>
                                </div>
                            </div>
                            <h4 class="title"><a href="<?= base_url('event-detail/'.$events['id'].'') ?>"><?= mb_substr($events['title'],0,50,'utf-8');?><?php if(strlen($events['title']>55)){echo '...';} ?></a></h4>
                        </div>
                    </div>
                </div>
                <?php } ?>
            </div>
        </div>
    </section>
    <?php } ?>

    <!--====== Breaking PART ENDS ======-->

    <?php if(isset($random_news['title'])){ ?>
    <!-- <section class="all-post-area pt-55 scroll-news">
        <div class="container custom-container">
        <marquee class="li" direction=left><?= $random_news['title']; ?></marquee>
        </div>
    </section> -->
    <?php } ?>
    <?php if(!empty($random_news)){
        ?>
    <section class="all-post-area pt-55 scroll-news">
        <div class="container custom-container">
        <marquee class="li" direction=left>
        <?php foreach($random_news as $random){ 
            
            if($random['language_id'] == '2'){  //english
                $title = strtolower(preg_replace('/[^a-zA-Z0-9_.]/', '-', $random['title']));
            }else{
                // $title = urldecode($random['title']);
                $title = urldecode(preg_replace('@[^\x{0900}-\x{097F}]@u', '-', $random['title']));
            }
            ?>    
        <?= '<a class="text-light" href="'.base_url('news-detail/'.$random['id'].'').'"><b>'.$random['city_name'].' - </b>'.$random['title'].'</a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'; ?>
        <?php } ?>
        </marquee>
        </div>
    </section>
    <?php } ?>
    <!--====== ALL POST PART START ======-->

    <section class="all-post-area pt-55 home-all-post">
        <div class="container">
            <?php if(!empty($all_news)){ ?>
            <div class="row justify-content-center">
                <div class="col-lg-8 top-news">
                    <div class="post-entertainment">
                        <div class="section-title">
                            <h3 class="title heading">Top News</h3>
                        </div>
                        <div class="row allNews">
                        <?php $c=1; foreach($all_news as $news){$c++;
                            if($is_expired == 'expired' || $is_expired == ''){
                            if(!empty($news_advertisement)){
                            
                            if ($c % 2 == 0 && $c >=2) {

                            if($news['language_id'] == '2'){  //english
                                $title = strtolower(preg_replace('/[^a-zA-Z0-9_.]/', '-', $news['title']));
                            }else{
                                $title = urldecode($news['title']);
                            }
                            ?>
                            <div class="col-lg-12">
                                <div class="trending-news-item aa">
                                    <div class="trending-news-thumb">
                                            <a href="<?= $news_advertisement['link']; ?>" target="blank">
                                                <img src="<?= IMGS_URL.'assets/uploads/'.$news_advertisement['banner'].'' ?>" alt="trending">
                                                
                                            </a>
                                    </div>
                                </div>
                            </div>
                            <?php } }} ?>
                            <div class="col-lg-6">
                                <div class="trending-news-item aa">
                                    <div class="trending-news-thumb">
                                        <?php if($news['media_type'] == 'image'){ ?>
                                            <a href="<?= base_url('news-detail/'.$news['id'].'') ?>" target="blank">
                                                <img src="<?= IMGS_URL.'assets/uploads/'.$news['media_url'].''; ?>" alt="trending">
                                                
                                            </a>
                                        <?php } else{?>
                                            <!-- <a href="<?= $news['video_url'] ?>" target="blank"> -->
                                                <img src="<?= IMGS_URL.'assets/uploads/'.$news['media_url'].''; ?>" alt="trending" onerror="this.src='<?= base_url('website_assets/images/video.png'); ?>'" class="image">
                                                <div class="overlay">
                                                    <a href="<?= $news['video_url'] ?>" class="myicon" title="Click here" target="blank">
                                                        <i class="fa fa-video"></i>
                                                    </a>
                                                </div>
                                            <!-- </a> -->
                                            <!-- <iframe width="400" height="250" src="<?= $news['media_url']; ?>" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe> -->
                                        <?php } ?>
                                        <div class="icon">
                                            <a href="javascript:void(0)" onclick="shareNews('<?= base_url('news-detail/'.$news['id'].'') ?>','<?= $news['title']; ?>')">
                                            <img src="<?= base_url('website_assets/images/icons/share.png') ?>" alt="" style="height: 16px;width: 15px;">
                                            </a>
                                        </div>
                                    </div>
                                    <div class="trending-news-content">
                                        <div class="post-meta">
                                            <div class="meta-categories">
                                                <a href="#"><?= strtoupper($news['category_name']).' / '.strtoupper($news['city_name']).' / <a href="'.base_url('author-news/'.$news['author_id'].'').'">'.strtoupper($news['author_name']).'</a>'; ?></a>
                                            </div>
                                            <div class="meta-date">
                                                <span><?= date('M d, Y',strtotime($news['created']));?></span>
                                            </div>
                                        </div>
                                        <a href="<?= base_url('news-detail/'.$news['id'].'') ?>">
                                            
                                            <?php if(strlen($news['title']) > 100){ ?>
                                                <h3 class="title" style="min-height: 85px;"><?= mb_substr($news['title'],0,100,'utf-8');?>...</h3>
                                            <?php } else{ ?>
                                                <h3 class="title" style="min-height: 85px;"><?= $news['title'];?></h3>
                                            <?php } ?>

                                            <?php if(strlen($news['description']) > 190){ ?>
                                                <div style="min-height: 190px;text-align: justify;">
                                                    <?= mb_substr(strip_tags($news['description']),0,190,'utf-8');?>
                                                ...<a class="text-blue read-more-btn" href="<?= base_url('news-detail/'.$news['id'].'') ?>">Read More</a>
                                                </div>
                                            <?php } else{ ?>
                                                <span><?= $news['description'];?></span>
                                            <?php } ?>
                                        </a>
                                    </div>
                                </div>
                            </div>
                           
                        <?php } 
                        
                         // show page number with link   
                        ?>
                        </div>
                        <nav aria-label="Page navigation example">
                            <ul class="pagination">
                            <li class="page-item"><a class="page-link show_more_link" href="javascript:void(0)" onclick="showMoreNews()">Show more</a></li>
                                <?php /*for($page_number = 1; $page_number<= $total_pages; $page_number++) {*/
                                    if($page_number == 1){
                                    ?>
                                <!-- <li class="page-item"><a class="page-link" href="<?= base_url().'?page=2' ?>">Show more</a></li> -->
                                <!-- <li class="page-item"><a class="page-link" href="javascript:void(0)" onclick="showMoreNews()">Show more</a></li> -->
                                <?php } else if($page_number == 2){ ?>
                                    <li class="page-item"><a class="page-link" href="<?= base_url().'?page=1' ?>">Show less</a></li>
                                <?php }/*}*/ ?>
                               
                            </ul>
                        </nav>
                    </div>
                </div>
                <div class="col-lg-4">
                <?php if(count($articles) > 0){  ?>
                    <div class="row">
                    <div class="col-md-6">
                        <h3 class="title heading">Our Articles</h3>
                    </div>
                    <div class="col-md-6">
                        <form method="POST" action="<?= base_url(); ?>">
                            <select class="form-control" name="article_language" id="article_language">
                                <option value="">All</option>
                                <?php foreach($article_languages as $a_lang){
                                    $language = $this->model->getRowData('news_language',['id'=>$a_lang])

                                    ?>
                                <option value="<?= $language['id']; ?>" <?php if(isset($article_language) && $article_language!==null){
                                    if($language['id'] == $article_language){echo "selected";}
                                } ?>><?= $language['name']; ?></option>
                                <?php } ?>
                            </select>
                            <input type="submit" style="display:none">
                        </form>
                    </div>
                </div>
                <div class="trending-news-post-items">
                    <?php $i=1; foreach($articles as $article){
                                    $city = $this->model->getRowData('news_city',['id'=>$article['city_id']]);
                                    $author = $this->model->getRowData('author',['id'=>$article['author_id']]);
                                    ?>
                    <div class="gallery_item">
                        <div class="gallery_item_thumb">
                            <img src="<?= IMGS_URL.'assets/uploads/'.$article['icon'].'' ?>" alt="gallery" height="77" width="100">
                            <!-- <div class="icon"><i class="fas fa-bolt"></i></div> -->
                        </div>
                        <div class="gallery_item_content">
                            <div class="post-meta">
                                <?php if(isset($city['name'])){ ?>
                                <div class="meta-categories">
                                    <a href="#">Our <?= $city['name']; ?></a>
                                </div>
                                <?php } ?>
                               
                                <div class="meta-date">
                                    <span><?= date('M d, Y',strtotime($article['created']));?></span>
                                </div>
                            </div>
                            <div class="post-meta">
                                <div class="meta-categories">
                                    <?php if(isset($author['name'])){ ?>
                                    <a href="<?= base_url('author-news/'.$author['id'].'') ?>"><?= $author['name']; ?></a>
                                <?php } ?>
                                </div>
                            </div>
                            <a href="<?= base_url('article-detail/'.$article['id'].'') ?>">
                                <?php if(strlen($article['title']) > 100){ ?>
                                    <h3 class="title" style="text-align: justify;"><?= mb_substr($article['title'],0,100,'utf-8');?>...</h3>
                                <?php } else{ ?>
                                    <h3 class="title" style="text-align: justify;"><?= $article['title'];?></h3>
                                <?php } ?>

                                <?php if(strlen($article['description']) > 50){ ?>
                                    <?= mb_substr($article['description'],0,50,'utf-8');?>
                                    ...<a class="text-blue" href="<?= base_url('article-detail/'.$article['id'].'') ?>">Read More</a>
                                <?php } else{ ?>
                                    <?= $article['description'];?>
                                <?php } ?>
                            </a>
                            <!-- <h4 class="title"><a href="javascript:void(0)"><?= $article['title'] ?></a></h4>
                            <p><?= $article['description'] ?></p> -->
                        </div>
                    </div>
                    <?php } ?>
                </div>
                <?php } ?>
                    <!--Articles-->
                    <!-- <div class="all-post-sidebar dashed-border-left pl-20"> -->
                        
                        <?php if(count($articles) > 0){  ?>
                        <!-- <div class="most-share-post">
                            
                            <div class="section-title">
                                <div class="row">
                                    <div class="col-md-6">
                                        <h3 class="title heading">Our Articles</h3>
                                    </div>
                                    <div class="col-md-6">
                                        <form method="POST" action="<?= base_url(); ?>">
                                            <select class="form-control" name="article_language" id="article_language">
                                                <option value="">All</option>
                                                <?php foreach($article_languages as $a_lang){
                                                    $language = $this->model->getRowData('news_language',['id'=>$a_lang])

                                                    ?>
                                                <option value="<?= $language['id']; ?>" <?php if(isset($article_language) && $article_language!==null){
                                                    if($language['id'] == $article_language){echo "selected";}
                                                } ?>><?= $language['name']; ?></option>
                                                <?php } ?>
                                            </select>
                                            <input type="submit" style="display:none">
                                        </form>
                                    </div>
                                </div>
                                
                            </div>
                        </div>                         -->
                        <?php } ?>
                        <!-- <div class="trending-sidebar-slider">
                            <div class="most-share-post-items">
                                <?php $i=1; foreach($articles as $article){
                                    $city = $this->model->getRowData('news_city',['id'=>$article['city_id']]);
                                    ?>
                                <div class="most-share-post-item dashed-border-bottom">
                                    <div class="post-meta">
                                        <div class="meta-categories">
                                            <a href="javascript:void(0)">Our <?= $city['name']; ?></a>
                                        </div>
                                        <div class="meta-date">
                                            <span><?= date('M d, Y',strtotime($article['created']));?></span>
                                        </div>
                                    </div>
                                    <h3 class="title"><a href="javascript:void(0)"><?= $article['title'] ?></a></h3>
                                    <?= $article['description'] ?>
                                    <div class="count">
                                        <span><?= $i++; ?></span>
                                    </div>
                                </div>
                                <?php } ?>
                            </div>
                        </div> -->
                        <div class="Categories-post mt-40 dashed-border-bottom">
                            <div class="section-title d-flex justify-content-between align-items-center">
                                <h3 class="title heading">Categories</h3>
                                <!-- <a href="#">ALL SEE</a> -->
                            </div>
                            <div class="Categories-item">
                                <?php foreach($news_categories as $category){
                                    if(!$this->session->userdata('language') && !$this->session->userdata('city')){
                                        $cond = ['category_id'=>$category['id']];
                                    }
                                    if($this->session->userdata('city'))
                                    {         
                                        if($this->session->userdata('language')){
                                            $cond = ['city_id'=>$this->session->userdata('city'),'language_id'=>$this->session->userdata('language'),'category_id'=>$category['id']];
                                        }else{
                                            $cond = ['city_id'=>$this->session->userdata('city'),'category_id'=>$category['id']];
                                        }
                                    }
                                    if($this->session->userdata('language'))
                                    {
                                        if($this->session->userdata('city')){
                                            $cond = ['city_id'=>$this->session->userdata('city'),'language_id'=>$this->session->userdata('language'),'category_id'=>$category['id']];
                                        }else{
                                            $cond = ['language_id'=>$this->session->userdata('language'),'category_id'=>$category['id']];
                                        }
                                    }
                                    $countNewsByCategory = $this->model->countData('news',$cond);
                                    if($countNewsByCategory !== 0){
                                    ?>
                                <div class="item">
                                    <img src="<?= IMGS_URL.'assets/uploads/'.$category['icon']; ?>" alt="categories" style="height: 70px;">
                                    <div class="Categories-content">
                                        <a href="<?= base_url(strtolower(str_replace(" ","-","news/".$category['name']."/".$category['id'].""))); ?>">
                                            <span><?= $category['name']; ?></span>
                                            <img src="<?= base_url('website_assets/images/arrow.svg'); ?>" alt="">
                                        </a>
                                    </div>
                                </div>
                                <?php } } ?>
                            </div>
                        </div>
                 
                    </div>
                    
                </div>
                
            </div>
            <?php }else{ ?>
            <div class="row justify-content-center" style="min-height: 300px;">
                <div class="col-lg-12 text-center" style="margin-top: 76px;">
                    <h3>No news found</h3>
                    <a class="text-blue read-more-btn" href="<?= base_url(); ?>" onclick="removeCityLanguageSession()">Read news</a>
                </div>
            </div>
            <?php } ?>
        </div>
    </section>
        <!-- Modal -->
        <div class="modal fade modal-bookmark" id="recentNewsModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Recent News</h5>
                <button class="fa fa-times" type="button" data-bs-dismiss="modal" aria-label="Close" onclick="closeRecentNewsModal();"></button>
              </div>
              <div class="modal-body">
            <section class="all-post-area pt-55 latest-post">
            <div class="container">
            <?php if(!empty($latest_news)){
                if($latest_news['language_id'] == '2'){  //english
                    $title = strtolower(preg_replace('/[^a-zA-Z0-9_.]/', '-', $latest_news['title']));
                }else{
                    $title = urldecode($latest_news['title']);
                }
                ?>
            <div class="row justify-content-center">
                <div class="col-lg-6 top-news">
                    <div class="post-entertainment">
                        <div class="row">
                        <div class="col-lg-12">
                                <div class="trending-news-item">
                                    <div class="trending-news-thumb">
                                        <?php if($latest_news['media_type'] == 'image'){ ?>
                                            <a href="<?= base_url('news-detail/'.$latest_news['id'].'') ?>" target="blank">
                                                <img src="<?= IMGS_URL.'assets/uploads/'.$latest_news['media_url'].''; ?>" alt="trending"  height="350">
                                                
                                            </a>
                                        <?php } else{?>
                                            <a href="<?= $latest_news['video_url'] ?>" target="blank">
                                                <img src="<?= IMGS_URL.'assets/uploads/'.$latest_news['media_url'].''; ?>" alt="trending" onerror="this.src='<?= base_url('website_assets/images/video.png'); ?>'">
                                            </a>
                                        <?php } ?>
                                        <div class="icon">
                                            <a href="javascript:void(0)" onclick="shareNews('<?= base_url('news-detail/'.$latest_news['id'].'') ?>','<?= $news['title']; ?>')">
                                            <img src="<?= base_url('website_assets/images/icons/share.png') ?>" alt="" style="height: 16px;width: 15px;">
                                            </a>
                                        </div>
                                    </div>
                                    <div class="trending-news-content">
                                        <div class="post-meta">
                                            <div class="meta-categories">
                                            <?php if($latest_news['city_name']){ ?>
                                                <a href="<?= base_url('news-detail/'.$latest_news['id'].'') ?>">Our <?= $latest_news['city_name'].' / <a href="'.base_url('author-news/'.$latest_news['author_id'].'').'">'.strtoupper($latest_news['author_name']).'</a>'; ?></a>
                                                <?php }else{ ?>
                                                    <a href="<?= base_url('author-news/'.$latest_news['author_id'].'') ?>"><?= strtoupper($news['author_name']); ?></a>
                                                <?php } ?>
                                                <!-- <a href="#"><?= strtoupper($latest_news['category_name']); ?></a> -->
                                            </div>
                                            <div class="meta-date">
                                                <span><?= date('M d, Y',strtotime($latest_news['created']));?></span>
                                            </div>
                                        </div>
                                        <a href="<?= base_url('news-detail/'.$latest_news['id'].'') ?>">
                                            
                                            <?php if(strlen($latest_news['title']) > 100){ ?>
                                                <h3 class="title"><?= mb_substr($latest_news['title'],0,100,'utf-8');?>...</h3>
                                            <?php } else{ ?>
                                                <h3 class="title"><?= $latest_news['title'];?></h3>
                                                
                                            <?php } ?>

                                            <?php if(strlen($latest_news['description']) > 190){ ?>
                                                <!-- <?= mb_substr($latest_news['description'],0,190,'utf-8');?>
                                                ...<a class="text-blue read-more-btn" href="<?= base_url('news-detail/'.$latest_news['id'].'') ?>">Read More</a> -->
                                            <?php } else{ ?>
                                                <!-- <?= $latest_news['description'];?> -->
                                            <?php } ?>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                <?php if(count($latestNews) > 0){  ?>
                <div class="trending-news-post-items">
                    <?php $i=1; foreach($latestNews as $latest){
                        if($latest['id'] !== $latest_news['id']){
                            if($latest['language_id'] == '2'){  //english
                                $title = strtolower(preg_replace('/[^a-zA-Z0-9_.]/', '-', $latest['title']));
                            }else{
                                $title = urldecode($latest['title']);
                            }
                           
                                    ?>
                    <div class="gallery_item">
                        <div class="gallery_item_thumb">
                            <img src="<?= IMGS_URL.'assets/uploads/'.$latest['media_url'].''; ?>" alt="gallery" height="60">
                            <!-- <div class="icon"><i class="fas fa-bolt"></i></div> -->
                        </div>
                        <div class="gallery_item_content">
                            <div class="post-meta">
                                    <?php if($latest['city_name']){ ?>
                                <div class="meta-categories">
                                    <a href="<?= base_url('news-detail/'.$latest['id'].'') ?>">Our <?= $latest['city_name']; ?></a>
                                </div>
                                    <?php } ?>
                                <div class="meta-date">
                                    <span><?= date('M d, Y',strtotime($latest['created']));?></span>
                                </div>
                            </div>
                            <h4 class="title">
                                <!-- <a href="<?= base_url('news-detail/'.$latest['id'].'/'.$title.'') ?>"> -->
                                <a href="<?= base_url('news-detail/'.$latest['id'].'') ?>">
                                    <?= $latest['title'] ?>
                                </a>
                            </h4>
                            <!-- <p><?= $article['description'] ?></p> -->
                        </div>
                    </div>
                    <?php }} ?>
                </div>
                <?php } ?>

                        <!--Advertisement-->
                   
                    </div>
                    
                </div>
                
            </div>
            <?php }else{ ?>
            <div class="row justify-content-center" style="min-height: 300px;">
                <div class="col-lg-12 text-center" style="margin-top: 76px;">
                    <h3>No news found</h3>
                </div>
            </div>
            <?php } ?>
        </div>
        </section>
              </div>
            </div>
          </div>
        </div>
        <!-- Modal -->
       







    <!--====== ALL POST PART ENDS ======-->
    <script>
     function shareNews(link,title=''){
		Swal.fire({
		title: 'Share',
        html:
        '<div class="share-i">'+
        '<a class="i-share-btn i-whatsapp" data-title="WhatsApp" href="https://wa.me/?text='+title+' '+link+'" target="_blank"><img class="social-icon" src="<?= base_url('website_assets/images/icons/whatsapp.png') ?>"></a>'+
        '<a class="i-share-btn i-facebook" data-title="Facebook" href="https://www.facebook.com/sharer/sharer.php?u='+title+' '+link+'" target="_blank"><img class="social-icon" src="<?= base_url('website_assets/images/icons/facebook.png') ?>"></a>'+
        '<a class="i-share-btn i-snapchat" data-title="Mail" href="mailto:?Subject=Check this news&Body= '+title+' '+link+'" target="_blank"><img class="social-icon" src="<?= base_url('website_assets/images/icons/gmail.png') ?>"></a>'+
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
    $('#article_language').on('change', function() {
    var $form = $(this).closest('form');
    $form.find('input[type=submit]').click();
  });
  function closeRecentNewsModal(){
    $('#recentNewsModal').modal('toggle'); 
  }
  function closeAccountDeleteModal(){
    $('#accountDeleteReasonModal').modal('toggle'); 
  }
  function showMoreNews(){
    $.ajax({
        url: "<?= base_url('Website/showMoreNews'); ?>",
        method: "POST",
        data: {
            'page':'2'
        },
        success:function(res){
            $('.allNews').html(res);
            $('.show_more_link').remove();
        }
    });   
  }
//   $(function() {
//     // place your code
//  alert('page loaded');
// });
</script>