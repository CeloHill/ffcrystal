    <script src="<?=$this->getSite('url')?>resources/js/components/forms/comment/form-comment.js<?php if($_SERVER['HTTP_HOST'] == 'localhost'){echo '?v=' . rand(0, 999999);}else{echo '?v=' . CGV; }?>"></script>
    <section class="sec-principal corpo-conteudo" itemscope itemtype="http://schema.org/NewsArticle">
        <meta itemprop="datePublished" content="<?=gmdate("Y-m-d\TH:i:s\Z", strtotime($artigo['created_at']));?>" />
        <meta itemprop="dateModified" content="<?=gmdate("Y-m-d\TH:i:s\Z", strtotime($artigo['updated_at']));?>" />
        <span itemprop="publisher"  itemscope itemtype="https://schema.org/Organization">
            <meta itemprop="name" content="Final Fantasy Crystal" />  
            <span itemprop="logo" itemscope itemtype="http://schema.org/ImageObject">  
                <meta itemprop="url" content="<?=$this->getSite('url')?>resources/images/logo.png">
            </span>
        </span>
        <meta itemprop="image" content="<?php if($artigo['img_feature'] > 0){echo $this->miniatura($artigo['img_feature'], 1920, 600);}else{echo $this->miniatura($artigo['img_small'], 230, 120);} ?>" />        
        <meta itemprop="mainEntityOfPage" content="<?=$this->getSite('url') . 'noticias/' . $this->url_slug($artigo['title']) . '/' . $artigo['id'] . '/'?>" />     
        <div class="container">
            <div class="row">
                <section class="col-lg-8 col-principal artigo-corpo tag-to-crystal-box">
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
                                <div class="tempo">Tempo de leitura estimado em <b><?=$this->displayReadTime($artigo['body'])?></b></div>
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
                                            <?php if($artigo['system_users_id'] > 0){?><i class="bi bi-patch-check-fill icon-verified" data-bs-toggle="tooltip" data-bs-placement="top" alt="Usuário verificado" data-bs-title="Usuário verificado"></i><?php }?>
                                        </span>
                                        <div class="username">@<?=$artigo['username']?></div>
                                    </div>
                                </a> 
                            </div>
                            <div class="compartilhar-noticia">
                                <!-- <i class="{NOTICIA_CURTIR_CSS} fa-heart" data-noticia="{NOTICIA_ID}"></i> -->
                                <a class="shareFacebook" title="Compartilhar no Facebook" href="https://www.facebook.com/sharer/sharer.php?u=<?="http://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]"?>" target="_blank"><i class="bi bi-facebook"></i></a>
                                <a class="shareTwitter" title="Compartilhar no Twitter" href="http://twitter.com/share?text=<?=$artigo['title']?>&url=<?="http://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]"?>&hashtags=<?=$this->processKeysAsHashtags($this->getSite('keywords'))?>" target="_blank"><i class="bi bi-twitter"></i></a>
                                <?php if($this->getSite('mobile')){?>
                                    <a class="shareWhatsapp" title="Compartilhar no WhatsApp" href="whatsapp://send?text=Dá uma olhada nesse artigo: *<?=$artigo['title']?>* <?="http://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]"?>" target="_blank"><i class="bi bi-whatsapp"></i></a>
                                <?php }else{?>
                                    <a class="shareWhatsapp" title="Compartilhar no WhatsApp" href="https://web.whatsapp.com:/send?text=Dá uma olhada nesse artigo: *<?=$artigo['title']?>* <?="http://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]"?>" target="_blank"><i class="bi bi-whatsapp"></i></a>
                                <?php }?>
                            </div>
                        </div>
                    </header>
                    <div class="container-noticias-principal texto ">
                        <?php if(!empty($artigo['spoilers'])){?>
                            <div class="has-spoilers">Este artigo possui spoilers de <b><?=$artigo['spoilers']?></b>. Siga com cautela ou procure uma matéria sem aviso de spoilers.</div>
                        <?php }?>
                        <?=$this->htmlEditor($artigo['body'])?>
                    </div>
                    <div class="container-extras">
                        <div class="fonte col-6"><?php if(!empty($artigo['source_name'])){?>via <a href="<?=$artigo['source_url']?>" target="_blank"><?=$artigo['source_name']?></a><?php }?></div>
                        <div class="fonte col-6">
                            <span class="reaction-box" data-area="news" data-id="<?=$artigo['id']?>">
                                <span class="reacoes">
                                    <div class="block-inside">
                                        <span class="opt">
                                            <img src="<?=$this->getSite('url') . 'resources/images/reactions/thumbs-up.png'?>" data-reaction="1" data-id="<?=$artigo['id']?>" data-area="news" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Curtir" alt="Curtir">
                                        </span>
                                        <span class="opt">
                                            <img src="<?=$this->getSite('url') . 'resources/images/reactions/red-heart.png'?>" data-reaction="2" data-id="<?=$artigo['id']?>" data-area="news" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Amei" alt="Amei">
                                        </span>
                                        <span class="opt">
                                            <img src="<?=$this->getSite('url') . 'resources/images/reactions/astonished-face.png'?>" data-reaction="3" data-id="<?=$artigo['id']?>" data-area="news" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Espantado" alt="Espantado">
                                        </span>
                                        <span class="opt">
                                            <img src="<?=$this->getSite('url') . 'resources/images/reactions/crying-face.png'?>" data-reaction="4" data-id="<?=$artigo['id']?>" data-area="news" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Triste" alt="Triste">
                                        </span>
                                        <span class="opt">
                                            <img src="<?=$this->getSite('url') . 'resources/images/reactions/face-with-monocle.png'?>" data-reaction="5" data-id="<?=$artigo['id']?>" data-area="news" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Pensativo" alt="Pensativo">
                                        </span>
                                        <span class="opt">
                                            <img src="<?=$this->getSite('url') . 'resources/images/reactions/pouting-face.png'?>" data-reaction="6" data-id="<?=$artigo['id']?>" data-area="news" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Irritado" alt="Irritado">
                                        </span>
                                        <span class="opt remove" data-reaction="remove" data-id="<?=$artigo['id']?>" data-area="news">
                                            <i class="bi bi-x"></i>
                                        </span>
                                    </div>
                                </span>
                                <span class="icon-react">
                                    <span class="selected-reaction">
                                        <img id="selected-reaction-img" alt="Reagir" src="<?=$this->getSite('url') . 'resources/images/reactions/thumbs-up.png'?>">
                                    </span>
                                    <span class="no-selected-reaction">
                                        <i class="bi bi-emoji-smile"></i>
                                        <i class="bi bi-plus icone-add"></i>
                                    </span>
                                </span>
                                <span class="react-total" data-total="<?=$artigo['reactTotal']?>" style="<?=($artigo['reactTotal'] > 0) ? 'display:block':'display:none' ?>">
                                    <span class="reacoes-counter">
                                        <div class="block-inside">
                                            <span class="opt" data-votes="<?=$reactions_list['reaction1']?>" data-vote-reaction="1">
                                                <img src="<?=$this->getSite('url') . 'resources/images/reactions/thumbs-up.png'?>" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Curtir" alt="Curtir">
                                                <span class="counter"><?=$reactions_list['reaction1']?></span>
                                            </span>
                                            <span class="opt" data-votes="<?=$reactions_list['reaction2']?>" data-vote-reaction="2">
                                                <img src="<?=$this->getSite('url') . 'resources/images/reactions/red-heart.png'?>" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Amei" alt="Amei">
                                                <span class="counter"><?=$reactions_list['reaction2']?></span>
                                            </span>
                                            <span class="opt" data-votes="<?=$reactions_list['reaction3']?>" data-vote-reaction="3">
                                                <img src="<?=$this->getSite('url') . 'resources/images/reactions/astonished-face.png'?>" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Espantado" alt="Espantado">
                                                <span class="counter"><?=$reactions_list['reaction3']?></span>
                                            </span>
                                            <span class="opt" data-votes="<?=$reactions_list['reaction4']?>" data-vote-reaction="4">
                                                <img src="<?=$this->getSite('url') . 'resources/images/reactions/crying-face.png'?>" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Triste" alt="Triste">
                                                <span class="counter"><?=$reactions_list['reaction4']?></span>
                                            </span>
                                            <span class="opt" data-votes="<?=$reactions_list['reaction5']?>" data-vote-reaction="5">
                                                <img src="<?=$this->getSite('url') . 'resources/images/reactions/face-with-monocle.png'?>" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Pensativo" alt="Pensativo">
                                                <span class="counter"><?=$reactions_list['reaction5']?></span>
                                            </span>
                                            <span class="opt" data-votes="<?=$reactions_list['reaction6']?>" data-vote-reaction="6">
                                                <img src="<?=$this->getSite('url') . 'resources/images/reactions/pouting-face.png'?>" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Irritado" alt="Irritado">
                                                <span class="counter"><?=$reactions_list['reaction6']?></span>
                                            </span>
                                        </div>
                                    </span>
    
                                    <?=$artigo['reactTotal']?>
                                </span>
                            </span>
                        </div>
                    </div>
                    <div class="container-extras">
                        <div class="fonte tags col-lg-12"><?php 
                            $e = explode(',', $artigo['tags']); 
                            foreach($e as $k => $tag){
                                $e[$k] = '<span class="tag">' . trim($tag) . '</span>';
                            }
                            echo implode('', $e); ?>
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
                                    <crystal-comment-form site_url="<?=$this->getSite('url')?>" :user_id="'<?=(isset($_SESSION['users_id']) ? $_SESSION['users_id'] : '')?>'" :user_avatar="'<?=(isset($_SESSION['avatar']) ? $_SESSION['avatar'] : '')?>'" table="news" :fk="'<?=$artigo['id']?>'"></crystal-comment-form>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
                <aside class="col-lg-4">
                    <section class="bloco-lateral menu-inside">
                        <h3>
                            Games Relacionados
                            <span class="subtitulo">Games relacionados neste artigo.</span>
                        </h3>
                        <div class="row">
                            <div class="col-md">
                                <?php foreach($gr as $game){?>
                                <article class="bloco-lateral-gr"> 
                                    <a title="<?=$game['title']?>" href="<?=$this->getSite('url') . 'games/' . $game['url'] . '/'?>"> 
                                        <figure class="icone-game-titulo">
                                            <img alt="<?=$game['title']?>" src="<?=$game['iconUrl']?>">
                                        </figure> 
                                        <?=$game['title']?>
                                    </a>
                                </article>
                                <?php }?>
                            </div>
                        </div>
                    </section>       
                    <section class="bloco-lateral menu-inside">
                        <h3>
                            Últimos Artigos
                            <span class="subtitulo">os artigos mais recentes publicados.</span>
                        </h3>
                        <div class="row">
                            <div class="col-md">
                                <?=$ultArtigo['html']?>
                            </div>
                        </div>
                    </section>       
                </aside>
            </div>
        </div>    
    </section>
    <template>
        <div id="crystalShareBox">
            <span id="shareBox">
                <i class="bi bi-chat-dots"></i>
            </span>
        </div>
    </template>
    <script>
        // document.addEventListener('mousedown', crystalBoxMouseDown);
        document.addEventListener('mouseup', crystalBoxMouseUp);
        document.addEventListener('scroll', crystalBoxRemove);
        // document.addEventListener('click', crystalBoxRemove);
       
        function crystalBoxRemove() {
            document.getSelection().removeAllRanges();
            var shareBox = document.querySelector('#crystalShareBox');
            if (shareBox !== null)
                shareBox.remove();
        }

        function crystalBoxMouseUp() {
            var sel  = document.getSelection(),
                txt  = sel.toString();
            if(sel.anchorNode !== null){
                temp = document.importNode(document.querySelector('template').content, true);
                range = sel.getRangeAt(0);

                if (txt.trim() !== "" && (range.startContainer.parentElement.parentElement.classList.contains('texto') || range.startContainer.parentElement.parentElement.parentElement.classList.contains('texto'))) {
                    document.body.appendChild(temp);
                    var rec        = sel.getRangeAt(0).getBoundingClientRect(),
                        crystalBox = document.querySelector('#crystalShareBox'),
                        shareBox   = document.querySelector('#shareBox');
                        crystalBox.style.top = `calc(${rec.top}px - 50px)`;
                        crystalBox.style.left = `calc(${rec.left}px + calc(${rec.width}px / 2) - ${crystalBox.offsetWidth/2}px)`;
                        crystalBox.style.display = 'block';
                        shareBox['shareTxt'] = txt;
                    <?php if(!isset($_SESSION['users_id'])){?>
                        shareBox.addEventListener('click', function(){
                            cj('#shareBox').on('click', function(){
                                cj('.topo_site .login .registro-login.login').click();
                                // cj("html, body").animate({ scrollTop: 0 }, 500);
                            });
                        }, true);
                    <?php }else{?>                
                    shareBox.addEventListener('click', onClickQuoteComment, true);
                    <?php }?>
                }
            }
        }

        function onClickQuoteComment() {
            document.querySelector('.crystal-form .campo textarea').innerHTML = '';
            document.querySelector('.crystal-form .campo textarea').innerHTML = '[citar]' + this.shareTxt + '[/citar] \r\n';
            document.querySelector('.crystal-form .campo textarea').focus();
            document.getSelection().removeAllRanges();
            crystalBoxRemove();
        }    

        
        
        docReady(function() {

            //code for group-image
            var lista = cj('.artigo-corpo .texto .group-image .type-2').all();
            if(lista !== undefined){
                lista.forEach(function(elem, index){
                    var mainImg = cj(elem).find('.main-image img');
                    var mainImgLink = cj(elem).find('.main-image a');
                    var boxes = cj(elem).find('.box-image');
                    cj(boxes).on('click', function(){
                        var img = cj(this).attr('data-url');
                        var number = cj(this).find('.counter')[0];
                        cj(mainImg).attr('src', img);
                        cj(mainImgLink).attr('href', img);
                        var find = cj(elem).find('.secundary-images .box-image');
                        var secondaryImg = cj(elem).find('.secundary-images .box-image');
                        secondaryImg.forEach(function(elemImg){
                            cj(elemImg).removeClass('selected');
                        });
                        cj(this).addClass('selected');
                        cj(cj(elem).find('.main-image .counter')[0]).text(cj(number).text()); 
                        var labels = cj(elem).find('.label');
                        labels.forEach(function(label){
                            cj(label).removeClass('selected');
                        })
                        cj(cj(elem).find('.label-' + cj(number).text())[0]).addClass('selected');
                        console.log('number', number, cj(elem).find('.main-image .counter'));
                    })
                });
            }

            
            var commentForm = new Vue({
                el: '#crystalCommentForm'
            });
            cj('.bt-apagar-comentario').on('click', function(){
                var self   = this;
                var parents = cj(this).parent('.comentario');
                var id = cj(parents).attr('data-comentario');
                console.log(id, parents, 'roal');
                var find = cj(parents).find('.bt-apagar-comentario-await');
                cj(this).hide();
                cj(find).show();

                const info = fetch(site_url() + 'crystal/comment/' + id + '/', {
                    method:'DELETE'
                }).then((response) => response.json())
                .then((info) => {
                    return info;
                });
                
                const build = async () => {
                    const _json = await info;
                    if(_json.success){
                        var removeComment = cj(self).parent('[data-comentario="' + id + '"]');
                        cj(removeComment).remove();
                        cj(find).hide();
                    }
                };
                
                build();
            });
            
        });

    </script>