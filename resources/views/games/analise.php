<script src="<?=$this->getSite('url')?>resources/js/components/forms/comment/form-comment.js<?php if($_SERVER['HTTP_HOST'] == 'localhost'){echo '?v=' . rand(0, 999999);}else{echo '?v=' . CGV; }?>"></script>
    <section class="sec-principal corpo-conteudo" itemscope itemtype="http://schema.org/Review">
        <meta itemprop="image" content="<?php if($artigo['featured_img'] > 0){echo $this->miniatura($artigo['featured_img'], 1920, 600);}?>" />
        <meta itemprop="url" content="<?=$this->getSite('url') . '/games/' . $game['url'] . '/analise/'?>" />
        <span itemprop="itemReviewed" itemscope itemtype="https://schema.org/Game" >
            <meta itemprop="name" content="<?=$game['title']?>" />
            <meta itemprop="url" content="<?=$this->getSite('url') . '/games/' . $game['url'] . '/'?>" />
        </span>
        <div class="container">
            <div class="row">
                <section class="col-lg-8 col-principal analise artigo-corpo">
                    <header>
                        <h3 class="margin-neutro titulo-artigo" itemprop="headline">
                            <?=$artigo['title']?>
                        </h3>
                        <div class="descricao-artigo" itemprop="description">
                            <?=$artigo['description']?>
                        </div>
                        <div class="autor-artigo">
                            <div class="autor-artigo-in">
                                <div class="em">Publicado em <?=$this->dateFormat($artigo['created_at'])?> (<?=$this->timeElapsed($artigo['created_at'])?>)</div>
                                <div class="tempo">Tempo de leitura estimado em <b><?=$this->displayReadTime($artigo['review'])?></b></div>
                            </div>
                            <div class="author-time">
                                <div class="por">Por </div>
                                <a class="bloco-usuario" href="<?=$this->getSite('url') . 'membros/' . $artigo['username'].'/'?>" itemprop="author" itemscope itemtype="https://schema.org/Person">
                                    <figure class="usuario-avatar">
                                        <img src="<?=(!empty($artigo['avatar']) ? $artigo['avatar'] : $this->getSite('url') . 'resources/images/no-image.png')?>" data-bs-toggle="tooltip" data-bs-placement="top" alt="<?=$artigo['username']?>" data-bs-title="<?=$artigo['username']?>">
                                    </figure>
                                    <div class="block-user-info">
                                        <span itemprop="name" class="name">
                                            <span class="f-name"><?=$artigo['name']?></span>
                                            <i class="bi bi-patch-check-fill icon-verified" data-bs-toggle="tooltip" data-bs-placement="top" alt="Usuário verificado" data-bs-title="Usuário verificado" ></i>
                                        </span>
                                        <div class="username">@<?=$artigo['username']?></div>
                                    </div>
                                </a> 
                            </div>
                            <div class="compartilhar-noticia">
                                <!-- <i class="{NOTICIA_CURTIR_CSS} fa-heart" data-noticia="{NOTICIA_ID}"></i> -->
                                <a class="shareFacebook" title="Compartilhar no Facebook" href="https://www.facebook.com/sharer/sharer.php?u=<?="http://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]"?>" target="_blank"><i class="bi bi-facebook"></i></a>
                                <a class="shareTwitter" title="Compartilhar no Twitter" href="http://twitter.com/share?text=Análise de <?=$game['title']?>: <?=$artigo['title']?>&url=<?="http://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]"?>&hashtags=<?=$this->processKeysAsHashtags($this->getSite('keywords'))?>" target="_blank"><i class="bi bi-twitter"></i></a>
                                <?php if($this->getSite('mobile')){?>
                                    <a class="shareWhatsapp" title="Compartilhar no WhatsApp" href="whatsapp://send?text=Dá uma olhada nesse artigo: *<?=$artigo['title']?>* <?="http://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]"?>" target="_blank"><i class="bi bi-whatsapp"></i></a>
                                <?php }else{?>
                                    <a class="shareWhatsapp" title="Compartilhar no WhatsApp" href="https://web.whatsapp.com:/send?text=Dá uma olhada nesse artigo: *<?=$artigo['title']?>* <?="http://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]"?>" target="_blank"><i class="bi bi-whatsapp"></i></a>
                                <?php }?>
                            </div>
                        </div>
                    </header>
                    <div class="container-noticias-principal texto">
                        <?=$artigo['review']?>
                        <div class="conclusao-texto">
                            <span class="col-titulo"><span class="bloco-titulo-inside">Conclusão</span></span>
                            <?=$artigo['conclusion']?>
                        </div>
                    </div>
                    <div class="bloco-nota" itemprop="reviewRating" itemscope itemtype="https://schema.org/Rating">
                        <meta itemprop="ratingValue" content="<?=$artigo['score']?>" />
                        <meta itemprop="bestRating" content="10" />
                        <div class="nota">
                            <?=$artigo['score']?>
                        </div>
                        <div class="conclusao">
                            <div class="pontos">
                                <div class="coluna">
                                    <span class="col-titulo">Pontos positivos</span>
                                    <ul>
                                        <li>
                                            <?php $pp = explode(PHP_EOL, $artigo['good']); echo implode('</li><li>', $pp);?>
                                        </li>
                                    </ul>
                                </div>
                                <div class="coluna">
                                    <span class="col-titulo">Pontos negativos</span>
                                    <ul>
                                        <li>
                                            <?php $pn = explode(PHP_EOL, $artigo['bad']); echo implode('</li><li>', $pn);?>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>  
                    </div>
                    <div class="box-comments">
                        <h3>
                            Comentários
                            <span class="subtitulo">Pensamentos da nossa comunidade sobre o artigo.</span>
                        </h3>
                        <div class="row">
                            <div class="col-md-12">
                                <div id="crystalCommentForm">
                                    <crystal-comment-form site_url="<?=$this->getSite('url')?>" :user_id="'<?=(isset($_SESSION['users_id']) ? $_SESSION['users_id'] : '')?>'" :user_avatar="'<?=(isset($_SESSION['avatar']) ? $_SESSION['avatar'] : '')?>'" table="games_reviews" :fk="'<?=$artigo['id']?>'"></crystal-comment-form>
                                </div>
                            </div>
                        </div>
                    </div>                    
                </section>
                <aside class="col-lg-4">
                    <section class="bloco-lateral menu-inside">
                        <?php if($game['internet_score'] !== false){?>
                        <h3>
                            <div class="nota-analise circulo" data-thick="3" data-size="50" data-color="#3c495a" data-score="<?php $s = explode(',', $game['internet_score']); $s = implode('.', $s); echo round($s, 1);?>"></div>
                            Críticos
                            <span class="subtitulo">Análises de outros críticos na internet.</span>
                        </h3>
                        <div class="row">
                            <div class="col-md">
                                <?php foreach($criticas as $critica){?>
                                    <a href="<?=$critica['url']?>" target="_blank">
                                        <article class="bloco-lateral-gr review-critica">
                                            <span class="score"><?=$critica['score']?></span>
                                            <?=$critica['site']?>
                                            <div class="description"><?=$critica['description']?></div>
                                        </article>
                                    </a>
                                <?php }?>
                            </div>
                        </div>
                        <?php }?>
                        <div class="banner-lateral" style="border-top: 0;">
                            <div class="box" id="crystal-banner-lateral">
                                <i class="bi bi-disc faster-spin"></i>
                            </div>
                        </div>
                    </section>
                </aside>
            </div>
        </div>    
    </section>
<script>
    docReady(function() {
        var commentForm = new Vue({
            el: '#crystalCommentForm'
        });

        var type2 = cj('.group-image .type-2').all();
        if(type2 !== undefined){
            type2.forEach(function(elem, index){
                var mainImg = cj(elem).find('.main-image img');
                var mainImgLink = cj(elem).find('.main-image a');
                var box = cj(elem).find('.box-image');
                console.log('entrou')
                cj(box).on('click', function(){
                    var img = cj(this).attr('data-url');
                    var number = cj(cj(this).find('.counter')).text();
                    cj(mainImg).attr('src', img);
                    cj(mainImgLink).attr('href', img);
                    cj(cj(elem).find('.secundary-images .box-image')).removeClass('selected');
                    cj(this).addClass('selected');
                    cj(cj(elem).find('.main-image .counter')).text(number);
                    cj(cj(elem).find('.label')).removeClass('selected');
                    cj(cj(elem).find('.label-' + number)).addClass('selected');
                    console.log('teste', cj(elem).find('.label-' + number));
                })
            });
        }
    });
</script>