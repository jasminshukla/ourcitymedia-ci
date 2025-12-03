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