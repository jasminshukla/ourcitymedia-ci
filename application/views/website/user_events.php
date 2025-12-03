<div class="about-author-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="about-author-content">
                    <h3 class="text-center">Registered Events</h3>
                        <div class="archive-content">
                            <div class="row">
                                <?php foreach($list as $val){ ?>
                                <div class="col-lg-6 col-md-6">
                                    <div class="archive-items membership-col">
                                        <div class="section-title">
                                            <h4><?= $val['event_title']; ?>
                                            <span class="title<?= $val['id']; ?>" style="font-size:15px"></span>
                                            <img src="<?= base_url('assets/uploads/'.$val['qr_file'].'') ?>" alt="">
                                            </h4>
                                        </div>
                                        <h4><?= $val['event_type'].'/ <span class="text-md">Quantity - '.$val['qty'].'</span>'; ?></h4> 
                                        <!-- <p><?= $val['package_description']; ?></p>  -->
                                        <div class="text-right mt-5">
                                        
                                      
                                        </div>
                                    </div>
                                </div>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
