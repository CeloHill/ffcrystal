<script src="<?=$this->getSite('url')?>resources/js/components/forms/comment/form-comment.js<?php if($_SERVER['HTTP_HOST'] == 'localhost'){echo '?v=' . rand(0, 999999);}else{echo '?v=' . CGV; }?>"></script>
<section class="sec-principal corpo-conteudo">
    <div class="container">
        <div class="row">
            <section class="col-md-8 col-principal artigo-corpo">
                <header>
                    <h3 class="margin-neutro titulo-artigo" itemprop="headline">
                        <?=$page['name']?>
                    </h3>
                    <div class="descricao-artigo" itemprop="description">
                        <?=$page['description']?>
                    </div>
                    <div class="autor-artigo">
                        <div class="compartilhar-noticia">
                            <!-- <i class="{NOTICIA_CURTIR_CSS} fa-heart" data-noticia="{NOTICIA_ID}"></i> -->
                            <a class="shareFacebook" title="Compartilhar no Facebook" href="https://www.facebook.com/sharer/sharer.php?u=<?="http://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]"?>" target="_blank"><i class="bi bi-facebook"></i></a>
                            <a class="shareTwitter" title="Compartilhar no Twitter" href="http://twitter.com/share?text=Análise de <?=$game['title']?>: <?=$page['name']?>&url=<?="http://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]"?>&hashtags=<?=$this->processKeysAsHashtags($this->getSite('keywords'))?>" target="_blank"><i class="bi bi-twitter"></i></a>
                            <?php if($this->getSite('mobile')){?>
                                <a class="shareWhatsapp" title="Compartilhar no WhatsApp" href="whatsapp://send?text=Dá uma olhada nesse artigo: *<?=$page['name']?>* <?="http://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]"?>" target="_blank"><i class="bi bi-whatsapp"></i></a>
                            <?php }else{?>
                                <a class="shareWhatsapp" title="Compartilhar no WhatsApp" href="https://web.whatsapp.com:/send?text=Dá uma olhada nesse artigo: *<?=$page['name']?>* <?="http://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]"?>" target="_blank"><i class="bi bi-whatsapp"></i></a>
                            <?php }?>
                        </div>
                    </div>
                </header>
                <div class="row">
                    <div class="col-md-12 tag-to-crystal-box">
                        <div class="container-noticias-principal texto">
                            <?=$this->htmlEditor($page['body'], $game['url'])?>
                        </div>
                        <div class="nav-guide">
                            <?php if($page['prev_id'] > 0){?><a href="<?=$this->getSite('url') . 'games/' . $game['url'] . '/detonado/' .  $this->url_slug($page['prev_name']) . '/' . $page['prev_id'] . '/' ?>"><div class="left"><i class="bi bi-chevron-left icon-set"></i><?=$page['prev_name']?></div></a><?php }?>
                            <?php if($page['next_id'] > 0){?><a href="<?=$this->getSite('url') . 'games/' . $game['url'] . '/detonado/' .  $this->url_slug($page['next_name']) . '/' . $page['next_id'] . '/' ?>"><div class="right"><?=$page['next_name']?><i class="bi bi-chevron-right icon-set"></i></div></a><?php }?>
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
                                <crystal-comment-form site_url="<?=$this->getSite('url')?>" :user_id="'<?=(isset($_SESSION['users_id']) ? $_SESSION['users_id'] : '')?>'" :user_avatar="'<?=(isset($_SESSION['avatar']) ? $_SESSION['avatar'] : '')?>'" table="games_guides_pages" :fk="'<?=$page['id']?>'"></crystal-comment-form>
                            </div>
                        </div>
                    </div>
                </div>   
            </section>
            <aside class="col-lg-4">
                <section class="bloco-lateral menu-inside">
                    <h3>
                        Sumário
                        <span class="subtitulo">Páginas do detonado</span>
                    </h3>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="bloco-conteudo-dinamico menu-contexto">
                                <?php $_aux = ''; $i = 0; foreach($menu as $_menu){
                                    if($_aux != $_menu['chapter']){
                                        if($i > 0){?>
                                        </div>
                                    </div>
                                    <?php }?>
                                    <div class="filtro-block">
                                        <div class="grupo" data-lista="lista-<?=$_menu['id']?>">
                                            <span class="order"><?=explode('.',$_menu['order'])[0]?></span>
                                            <?=$_menu['chapter']?> 
                                            <i class="bi bi-chevron-down icone"></i>
                                        </div>
                                        <div class="lista-slide <?php echo ($i == 0 && !isset($guideId) ? 'open' : ''); echo (isset($guideId) && $guideId == $_menu['id'] ? 'open' : ''); ?>" id="lista-<?=$_menu['id']?>">
                                        <?php 
                                    }?>
                                            <a href="<?=$this->getSite('url') . 'games/' . $game['url'] . '/detonado/' . $this->url_slug($_menu['name']) . '/' . $_menu['id'] . '/'?>">
                                                <div class="optGrupo <?php echo ($i == 0 && !isset($guideId) ? 'selecionado' : ''); echo (isset($guideId) && $guideId == $_menu['id'] ? 'selecionado' : ''); ?>">
                                                    <span class="order"><?=$_menu['order']?></span>
                                                    <?=$_menu['name']?>
                                                    <!-- <i class="bi bi-circle icone"></i> -->
                                                    <!-- <i class="bi bi-check2-circle icone-checked"></i> -->
                                                    <!-- <span class="total"></span> -->
                                                </div>
                                            </a>
                                        <?php $_aux = $_menu['chapter']; $i++;}?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>                    
                </section>                    
                <?php foreach($dc as $content){?>
                <section class="bloco-lateral">
                    <h3>
                        <?=$content['title']?>
                        <span class="subtitulo"><?=$content['subtitle']?></span>
                    </h3>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="bloco-conteudo-dinamico  text-format">
                                <?=$content['content']?>
                            </div>
                        </div>
                    </div>
                </section>                       
                <?php } if(count($buy) > 0){?>  
                <section class="bloco-lateral menu-inside">
                    <h3>
                        Equipamentos e itens
                        <span class="subtitulo">Locais com coisas para você reabastecer</span>
                    </h3>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="bloco-conteudo-dinamico menu-contexto menu-mapa">
                                <?php $c = 0;foreach($buy as $key => $local){$c++;?>
                                    <div data-crystal-select="<?=$c?>" title="<?=$key?>" class="bloco-menu">
                                        <div class="interno">
                                            <span class="menu-lateral-icone game-icon"><i class="bi bi-geo-alt-fill"></i></span>
                                            <span class="menu-lateral-texto"><?=$key?></span>
                                            <span class="menu-lateral-total"><i class="bi bi-chevron-down"></i></span>
                                        </div>
                                    </div>
                                    <?php if(isset($local['weapons'])){?>
                                        <div class="bloco-submenu weapons-store"  data-crystal-submenu="<?=$c?>">
                                            <div class="categoria-titulo">
                                                Loja de Armas 
                                                <span class="texto-lateral">Preço</span>
                                                <span class="icone-lateral">
                                                    <i class="bi bi-chevron-down"></i>
                                                </span>
                                            </div>
                                            <div class="bloco-holder">
                                                <?php foreach($local['weapons'] as $weapon){?>
                                                    <div class="bloco-linha">
                                                        <a href="<?=$this->getSite('url') . 'games/' . $game['url'] . '/armas/' . $this->url_slug($weapon['title']) . '/' . $weapon['url_id'] . '/'; ?>">
                                                            <img alt="<?=$weapon['title']?>" class="icone" src="<?=$weapon['icone']?>">
                                                            <?=$weapon['title']?>
                                                            <span class="price-label">
                                                                <?php
                                                                    if($config['currency_symbol_position'] == 1){
                                                                        echo $config['currency'] . ' '; 
                                                                    }
                                                                    echo $weapon['price']; 
                                                                    if($config['currency_symbol_position'] == 2){
                                                                        echo  ' ' . $config['currency']; 
                                                                    }          
                                                                ?>                                                  
                                                            </span>
                                                        </a>
                                                    </div>
                                                <?php }?>
                                            </div>
                                        </div>
                                    <?php }?>
                                    <?php if(isset($local['armors'])){?>
                                        <div class="bloco-submenu armors-store"  data-crystal-submenu="<?=$c?>">
                                            <div class="categoria-titulo">
                                                Loja de Equipamentos
                                                <span class="texto-lateral">Preço</span>
                                                <span class="icone-lateral">
                                                    <i class="bi bi-chevron-down"></i>
                                                </span>
                                            </div>
                                            <div class="bloco-holder">
                                                <?php foreach($local['armors'] as $armor){?>
                                                    <div class="bloco-linha">
                                                        <a href="<?=$this->getSite('url') . 'games/' . $game['url'] . '/equipamentos/' . $this->url_slug($armor['title']) . '/' . $armor['url_id'] . '/'; ?>">
                                                            <img alt="<?=$armor['title']?>" class="icone" src="<?=(empty($armor['icone']) ? $armor['icone2'] : $armor['icone'])?>">
                                                            <?=$armor['title']?>
                                                            <span class="price-label">
                                                                <?php
                                                                    if($config['currency_symbol_position'] == 1){
                                                                        echo $config['currency'] . ' '; 
                                                                    }
                                                                    echo $armor['price']; 
                                                                    if($config['currency_symbol_position'] == 2){
                                                                        echo  ' ' . $config['currency']; 
                                                                    }          
                                                                ?>                                                  
                                                            </span>
                                                        </a>
                                                    </div>
                                                <?php }?>
                                            </div>
                                        </div>
                                    <?php }?>
                                    <?php if(isset($local['items'])){?>
                                        <div class="bloco-submenu itens-store"  data-crystal-submenu="<?=$c?>">
                                            <div class="categoria-titulo">
                                                Loja de Itens
                                                <span class="texto-lateral">Preço</span>
                                                <span class="icone-lateral">
                                                    <i class="bi bi-chevron-down"></i>
                                                </span>
                                            </div>
                                            <div class="bloco-holder">
                                                <?php foreach($local['items'] as $item){?>
                                                    <div class="bloco-linha">
                                                        <a href="<?=$this->getSite('url') . 'games/' . $game['url'] . '/itens/' . $this->url_slug($item['title']) . '/' . $item['url_id'] . '/'; ?>">
                                                            <img alt="<?=$item['title']?>" class="icone" src="<?=(empty($item['icone']) ? $item['icone2'] : $item['icone'])?>">
                                                            <?=$item['title']?>
                                                            <span class="price-label">
                                                                <?php
                                                                    if($config['currency_symbol_position'] == 1){
                                                                        echo $config['currency'] . ' '; 
                                                                    }
                                                                    echo $item['price']; 
                                                                    if($config['currency_symbol_position'] == 2){
                                                                        echo  ' ' . $config['currency']; 
                                                                    }          
                                                                ?>                                                  
                                                            </span>
                                                        </a>
                                                    </div>
                                                <?php }?>
                                            </div>
                                        </div>
                                    <?php }?>
                                    <?php if(isset($local['magics'])){?>
                                        <div class="bloco-submenu itens-store"  data-crystal-submenu="<?=$c?>">
                                            <div class="categoria-titulo">
                                                Loja de <?=$config['magics_name']?>
                                                <span class="texto-lateral">Preço</span>
                                                <span class="icone-lateral">
                                                    <i class="bi bi-chevron-down"></i>
                                                </span>
                                            </div>
                                            <div class="bloco-holder">
                                                <?php foreach($local['magics'] as $item){?>
                                                    <div class="bloco-linha">
                                                        <a href="<?=$this->getSite('url') . 'games/' . $game['url'] . '/magias/' . $this->url_slug($item['title']) . '/' . $item['url_id'] . '/'; ?>">
                                                            <img  alt="<?=$item['title']?>" class="icone" src="<?=$item['icone']?>">
                                                            <?=$item['title']?>
                                                            <span class="price-label">
                                                                <?php
                                                                    if($config['currency_symbol_position'] == 1){
                                                                        echo $config['currency'] . ' '; 
                                                                    }
                                                                    echo $item['price']; 
                                                                    if($config['currency_symbol_position'] == 2){
                                                                        echo  ' ' . $config['currency']; 
                                                                    }          
                                                                ?>                                                  
                                                            </span>
                                                        </a>
                                                    </div>
                                                <?php }?>
                                            </div>
                                        </div>
                                    <?php }?>
                                    <?php if(isset($local['items_find']) || isset($local['weapons_find']) || isset($local['armors_find'])){?>
                                        <div class="bloco-submenu tesouros"  data-crystal-submenu="<?=$local['id']?>">
                                            <div class="categoria-titulo">
                                                Tesouros
                                            </div>
                                            <div class="bloco-holder">
                                                <?php if(isset($local['items_find'])){?>
                                                    <div class="categoria-subtitulo">
                                                        Item
                                                    </div>
                                                    <?php foreach($local['items_find'] as $item){?>
                                                    <div class="bloco-linha">
                                                        <a href="#">
                                                            <img  alt="<?=$item['title']?>" class="icone" src="<?=$item['icone']?>">
                                                            <?=$item['title']?>
                                                        </a>
                                                    </div>
                                                <?php }}?>
                                                <?php if(isset($local['weapons_find'])){?>
                                                    <div class="categoria-subtitulo">
                                                        Arma
                                                    </div>
                                                    <?php foreach($local['weapons_find'] as $item){?>
                                                    <div class="bloco-linha">
                                                        <a href="#">
                                                            <img alt="<?=$item['title']?>" class="icone" src="<?=$item['icone']?>">
                                                            <?=$item['title']?>
                                                        </a>
                                                    </div>
                                                <?php }}?>     
                                                <?php if(isset($local['armors_find'])){?>
                                                    <div class="categoria-subtitulo">
                                                        Equipamentos
                                                    </div>
                                                    <?php foreach($local['armors_find'] as $item){?>
                                                    <div class="bloco-linha">
                                                        <a href="#">
                                                            <img alt="<?=$item['title']?>" class="icone" src="<?=$item['icone']?>">
                                                            <?=$item['title']?>
                                                        </a>
                                                    </div>
                                                <?php }}?>                               
                                            </div>
                                        </div>
                                    <?php }?>
                                <?php }?>
                            </div>
                        </div>
                    </div>                    
                </section>  
                <?php } if(count($enemies)){?>      
                <section class="bloco-lateral menu-inside">
                    <h3>
                        Inimigos 
                        <span class="subtitulo">Inimigos que você pode esbarrar nessa área</span>
                    </h3>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="bloco-conteudo-dinamico menu-contexto menu-guide-inimigos row">
                                <?php
                                    foreach($enemies as $local){
                                        foreach($local as $enemy){?>
                                            <div class="enemy col-md-6">
                                                <a href="<?=$this->getSite('url') . 'games/' . $game['url'] . '/inimigos/' . $this->url_slug($enemy['name']) . '/' . $enemy['id'] . '/'; ?>">
                                                    <div class="img">
                                                        <img alt="<?=$enemy['name']?>" src="<?=$enemy['image_url']?>">
                                                    </div>
                                                    <div class="name">
                                                        <?=$enemy['name'] ?>
                                                    </div>
                                                </a>
                                            </div>
                                        <?php }
                                    }
                                ?>
                            </div>
                        </div>
                    </div>                    
                </section>  
                <?php } ?>
            </aside>
        </div>
    </div>
</section>
<div id="crystalShareBox">
    <span id="shareBox">
        <i class="bi bi-chat-dots"></i>
    </span>
</div>
<script>
    

    docReady(function() {

        var commentForm = new Vue({
            el: '#crystalCommentForm'
        });
        
        cj('.menu-contexto .bloco-submenu').on('click', function(){
            var bloco    = cj(this).find('.bloco-holder')[0];
            var caTitulo = cj(this).find('.categoria-titulo')[0];

            if(cj(bloco).hasClass('open')){
                cj(bloco).removeClass('open');
                cj(caTitulo).removeClass('open');
            }else{
                cj(bloco).addClass('open');
                cj(caTitulo).addClass('open');
            }
        });

        cj('.menu-contexto .bloco-menu').on('click', function(){
            if(cj(this).hasClass('selecionado')){
                cj(this).removeClass('selecionado');
                var submenu  = cj(this).find('.bloco-submenu');
                var bloco    = cj(this).find('.bloco-holder');
                var caTitulo = cj(this).find('.categoria-titulo');
                var crystalSubmenu = cj('[data-crystal-submenu]').all();
                cj(submenu).removeClass('open');
                cj(bloco).removeClass('open');
                cj(caTitulo).removeClass('open');
                if(crystalSubmenu !== undefined){
                    crystalSubmenu.forEach(function(item, index){
                        cj(item).removeClass('open')
                    });  
                }
            }else{
                var crystalSelect = cj('[data-crystal-select]').all();
                var crystalSubmenu = cj('[data-crystal-submenu]').all();
                cj('.bloco-submenu').removeClass('open');
                cj('.bloco-holder').removeClass('open');
                cj('.categoria-titulo').removeClass('open');
                if(crystalSelect !== undefined){
                    crystalSelect.forEach(function(item, index){
                        cj(item).removeClass('selecionado')
                    });                 
                }
                if(crystalSubmenu !== undefined){   
                    crystalSubmenu.forEach(function(item, index){
                        cj(item).removeClass('open')
                    });     
                }               
                cj(this).addClass('selecionado');
                cj("[data-crystal-submenu='" + cj(this).attr('data-crystal-select') + "']").addClass('open');
            }
        });
        
        var type2 = cj('.artigo-corpo .texto .group-image .type-2').all();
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

        cj('[data-lista]').on('click', function(){
            if(cj('#' + cj(this).attr('data-lista')).hasClass('open')){
                cj('#' + cj(this).attr('data-lista')).removeClass('open');
            }else{
                cj('#' + cj(this).attr('data-lista')).addClass('open');
            }
        });

        var listaParents = cj('.optGrupo.selecionado').all();
        listaParents.forEach(function(element){
            cj(cj(element).parent('.lista-slide')).addClass('open');
        })
        cj(listaParents).addClass('open');
        
        var imgs = cj('.artigo-corpo .texto .group-image .type-2').all();
        
        if(imgs !== undefined){
            imgs.forEach(function(elem, index){
                var mainImg     = cj(elem).find('.main-image img');
                var mainImgLink = cj(elem).find('.main-image a');
                var boxImage    = cj(elem).find('.box-image')
                cj(boxImage).on('click', function(){
                    var img = cj(this).attr('data-url');
                    var number = cj(cj(this).find('.counter')[0]).text();
                    console.log('the number', number, cj(this).find('.counter'))
                    cj(mainImg).attr('src', img);
                    cj(mainImgLink).attr('href', img);
                    cj(cj(elem).find('.secundary-images .box-image')[0]).removeClass('selected');
                    cj(this).addClass('selected');
                    cj(cj(elem).find('.main-image .counter')[0]).text(number);
                    cj(cj(elem).find('.label')[0]).removeClass('selected');
                    cj(cj(elem).find('.label-' + number)[0]).addClass('selected');
                    console.log('teste', cj(elem).find('.label-' + number));
                })
            });
        }
    });  


</script>
