
    <!--====== POST LAYOUT 1 PART START ======-->

    <section class="post-layout-1-area pb-80">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="post-layout-top-content">
                        <div class="post-categories d-flex justify-content-between align-content-center">
                            <div class="categories-item">
                            </div>
                        </div>
                        <div class="post-content">
                            <div class="row">
                                <!-- <div class="col-lg-12">
                                    <div class="post-thumb">
                                        <img style="width:100%" src="<?= base_url('assets/uploads/'.$article['icon'].'');?>" >
                                    </div>
                                </div> -->
                                <div class="col-lg-12">
                                    <h3 class="title"><?= $article['title']; ?></h3>
                                    <span><?= $article['author_name'].' / '.$article['city_name']; ?></span>
                                    <div class="post-thumb">
                                        <img  class="img-fluid img-thumbnail" src="<?= base_url('assets/uploads/'.$article['icon'].'');?>" >
                                    </div>
                                    <div style="text-align:justify"><?= $article['description']; ?></div>
                                </div>
                                
                            </div>
                        </div>
                        <!-- <div class="post-text">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="post-thumb">
                                        <img src="<?= base_url('assets/uploads/'.$article['icon'].'');?>" >
                                    </div>
                                </div>
                            </div>
                        </div> -->
                    </div>
                </div>
            </div>
        </div>
    </section>
