<?php foreach($lista['lista'] as $news){?>
    <article class="bloco-noticia col-md-<?=($newsPerLine == 4 ? 3 : 4)?>" itemscope="" itemtype="http://schema.org/NewsArticle">
        <a itemprop="mainEntityOfPage" href="<?=$this->getSite('url') . 'noticias/' . $this->url_slug($news['title']) . '/' . $news['id'] . '/'?>" title="<?=str_replace('"', "'", $news['title']);?>">
            <meta itemprop="datePublished" content="<?=gmdate("Y-m-d\TH:i:s\Z", strtotime($news['created_at']));?>">
            <meta itemprop="dateModified" content="<?=gmdate("Y-m-d\TH:i:s\Z", strtotime($news['updated_at']));?>">
            <span itemprop="publisher" itemscope="" itemtype="https://schema.org/Organization">
                <meta itemprop="name" content="Save Crystal">
                <span itemprop="logo" itemscope="" itemtype="http://schema.org/ImageObject" content="<?=$this->miniatura($news['img_small'], 230, 120)?>">
                    <meta itemprop="url" content="<?=$this->miniatura($news['img_small'], 460, 240)?>">
                </span>
            </span>
            <meta itemprop="headline" content="<?=str_replace('"', "'", $news['title']);?>">
            <figure>
                <img itemprop="image lazy" src="<?=$this->miniatura($news['img_small'], 460, 240)?>" alt="<?=str_replace('"', "'", $news['title']);?>">
                <?php if($news['special'] > 0){?>
                <span class="especial">Matéria Especial</span>
                <?php }?>
            </figure>
            <section class="info">
                <h3 itemprop="name">
                    <?php if(!empty($news['spoilers'])){?>
                    <div class="alerta-spoiler">
                        <div class="hover-spoiler">
                            <div class="bloco-icone">
                                <i class="bi bi-exclamation-octagon-fill"></i>       
                            </div>
                            <div class="bloco-texto">
                                Esta matéria possui spoilers de <b><?=$news['spoilers']?></b>.
                            </div>
                        </div>
                        <i class="bi bi-exclamation-octagon-fill"></i>
                    </div><?php }?><?=$news['title']?></h3>
                <div class="descricao" itemprop="description"><?=$news['description']?></div>
                <div class="data">
                    <span style="display: none;" itemprop="author" itemscope itemtype="https://schema.org/Person">
                        <i class="bi bi-person"></i><span itemprop="name"><?=$news['name']?></span>
                    </span>
                    <span>
                        <i class="bi bi-clock-history"></i><?=$this->timeElapsed($news['created_at'])?>
                    </span>
                    <span>
                        <i class="bi bi-chat-dots"></i><?=$news['comentarios']?> 
                    </span>
                </div>
            </section>
        </a>
    </article>
<?php }?>