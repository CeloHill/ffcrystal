<section class="sec-principal corpo-conteudo">
    <div class="container">
        <div class="row">
            <section class="col-md-8 col-principal">
                <?php if($reviewOficial['total'] > 0){?>
                <h3 class="margin-neutro">
                    Review Oficial
                    <span class="subtitulo">Nossa opinião final sobre <?=$game['title']?>.</span>
                </h3>
                <div class="row">
                    <div class="game-lista">
                        <div class="game-block">
                            <figure class="icone-game-titulo">
                                <img src="<?=$reviewOficial['lista']['iconUrl']?>" alt="<?=$reviewOficial['lista']['title']?>">
                            </figure>
                            <div class="info">
                                <div class="block-info-game">
                                    <h4><a href="<?=$this->getSite('url') . 'games/' . $reviewOficial['lista']['url'] . '/analise/'?>"><?=$reviewOficial['lista']['rTitle']?></a></h4>
                                    <div class="game">
                                        <a href="<?=$this->getSite('url') . 'games/' . $reviewOficial['lista']['url'] . '/'?>"><?=$reviewOficial['lista']['title']?></a>
                                    </div>
                                </div>
                                <div class="descricao">
                                    <?=$reviewOficial['lista']['description']?>
                                </div>
                            </div>
                            <?php if(isset($reviewOficial['lista']['score'])){?>
                                <div class="nota-analise big circulo" data-score="<?php $s = explode(',', $reviewOficial['lista']['score']); echo implode('.', $s)?>">
                                </div>    
                            <?php }?>
                        </div>
                    </div>
                </div>
                <?php }?>
                <h3 class="margin-neutro">
                    Updates
                    <span class="subtitulo">Últimas atualizações no guia de <?=$game['title']?>.</span>
                </h3>
                <div class="row">
                    <div class="col-md-12">
                        <?php if(isset($game['percent'])) {?>
                            <div class="guide-development-icons">
                                <?php if(isset($game['guide']['characters']) && $game['guide']['characters'] > 0){?>
                                <span data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Personagens">
                                    <span class="game-icon game-icon-character"></span><?=$game['guide']['characters']?>
                                </span>
                                <?php } if(isset($game['guide']['enemies']) && $game['guide']['enemies'] > 0){?>
                                <span data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Inimigos">
                                    <span class="game-icon game-icon-gargoyle"></span><?=$game['guide']['enemies']?>
                                </span>
                                <?php } if(isset($game['guide']['armors']) && $game['guide']['armors'] > 0){?>
                                <span data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Equipamentos">
                                    <span class="game-icon game-icon-chest-armor"></span><?=$game['guide']['armors']?>
                                </span>
                                <?php } if(isset($game['guide']['skills']) && $game['guide']['skills'] > 0){?>
                                <span data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Habilidades">
                                    <span class="game-icon game-icon-skills"></span><?=$game['guide']['skills']?>
                                </span>
                                <?php } if(isset($game['guide']['weapons']) && $game['guide']['weapons'] > 0){?>
                                <span data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Armas">
                                    <span class="game-icon game-icon-sword-wound"></span><?=$game['guide']['weapons']?>
                                </span>
                                <?php } if(isset($game['guide']['accessories']) && $game['guide']['accessories'] > 0){?>
                                <span data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Acessórios">
                                    <span class="game-icon game-icon-ring"></span><?=$game['guide']['accessories']?>
                                </span>
                                <?php } if(isset($game['guide']['magics']) && $game['guide']['magics'] > 0){?>
                                <span data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Magias">
                                    <span class="game-icon game-icon-magic-palm"></span><?=$game['guide']['magics']?>
                                </span>
                                <?php } if(isset($game['guide']['summons']) && $game['guide']['summons'] > 0){?>
                                <span data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Summons">
                                    <span class="game-icon game-icon-black-hole-bolas"></span><?=$game['guide']['summons']?>
                                </span>
                                <?php } if(isset($game['guide']['items']) && $game['guide']['items'] > 0){?>
                                <span data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Ítens">
                                    <span class="game-icon game-icon-drink-me"></span><?=$game['guide']['items']?>
                                </span>
                                <?php } if(isset($game['guide']['locations']) && $game['guide']['locations'] > 0){?>
                                <span data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Locais">
                                    <span class="game-icon game-icon-position-marker"></span><?=$game['guide']['locations']?>
                                </span>
                                <?php } if(isset($game['guide']['jobs']) && $game['guide']['jobs'] > 0){?>
                                <span data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Jobs">
                                    <span class="game-icon game-icon-pointy-hat"></span><?=$game['guide']['jobs']?>
                                </span>
                                <?php } if(isset($game['guide']['pages']) && $game['guide']['pages'] > 0){?>
                                <span data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Páginas de Guia">
                                    <span class="game-icon game-icon-book-cover"></span><?=$game['guide']['pages']?>
                                </span>
                                <?php } ?>
                            </div>
                            <div class="guide-progress-holder">
                                <!-- <div>Progresso do guia</div> -->
                                <div class="barra-block" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Progresso do guia em <?=$game['percent']?>%">
                                    <div class="barra-in" style="width: <?=$game['percent']?>%;"></div>
                                </div>
                            </div>
                        <?php }?>     
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12 lista-update-block">
                        <div class="container-updates-lista" id="updateList">
                            <div class="box-table-loader"><div class="loader"></div></div>
                        </div>
                        <div class="paginacao-bloco">
                            <div class="total"><i class="bi bi-border-style"></i> <span class="num-total"></span></div>
                            <span id="paginacao-mostrar"></span>
                        </div>
                    </div>
                </div>
                <?php if(isset($game['usersReviews']['lista']) && count($game['usersReviews']['lista']) > 0){?>
                <h3 class="margin-neutro">
                    Análise dos usuários
                    <span class="subtitulo">Pensamentos e análises da nossa comunidade sobre <?=$game['title']?>.</span>
                </h3>
                <div class="row">
                    <div class="col-md-12">
                        <?php foreach($game['usersReviews']['lista'] as $review)?>
                        <div class="user-review-box">
                            <figure>
                                <img src="<?=$review['avatar']?>" id="avatar-corpo">
                            </figure>
                            <div class="review-text"><?=(strlen(strip_tags($review['review'])) > 250 ? substr(strip_tags($review['review']),0,250)."..." : strip_tags($review['review']))?></div>
                        </div>

                    </div>
                </div>
            <?php } if($game['menu']['Artigos']['show']){?>
                <h3 class="margin-neutro">
                    Artigos
                    <span class="subtitulo">Notícias e artigos especiais relacionados.</span>
                </h3>
                <div class="row">
                    <div class="col-md-12">
                        <div class="container-noticias-principal">
                            <?=$corpoListaNews?>
                        </div>
                    </div>
                </div>
                <?php }if($counter['characters'] > 0){?>
                <h3>
                    Personagens
                    <span class="subtitulo">Conheça todos os personagens de <?=$game['title']?></span>
                </h3>
                <div class="row">
                    <div class="col-md-12">
                        <div class="bloco-folder-img" style="background-image: url('<?=(isset($folder['img_characters']) ? $folder['img_characters'] : '')?>');">
                            <div class="folder-bloco-info">
                                <div class="back-info"><?=$counter['characters']?></div>
                                <div class="hover-block">
                                    <a href="<?=$this->getSite('url') . 'games/' . $game['url']?>/personagens/">
                                        <div class="hover-header">
                                            <div class="num"><?=$counter['characters']?></div>
                                            <div class="text">
                                                Personagens
                                                <span class="subtext"><?=(isset($folder['characters_text_3']) ? $folder['characters_text_3'] : '')?></span>
                                            </div>
                                        </div>
                                    </a>
                                    <div class="hover-content">
                                        <?php foreach($miniaturas as $miniatura){?>
                                            <span class="bloco-menu-personagem">
                                                <a href="<?=$miniatura['url_char']?>" title="<?=$miniatura['name']?>">
                                                    <img src="<?=$miniatura['img_principal']?>" width="84" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="<?=$miniatura['name']?>" alt="<?=$miniatura['name']?>">
                                                </a>
                                            </span>
                                        <?php }?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php }if($counter['enemies'] > 0){?>
                <h3>
                    Inimigos
                    <span class="subtitulo">Conheça os inimigos que você enfrentará em  <?=$game['title']?></span>
                </h3>
                <div class="row">
                    <div class="col-md-12">
                        <div class="bloco-folder-img v2" style="background-image: url('<?=$folder['img_enemies']?>');">
                            <div class="folder-bloco-info">
                                <div class="back-info"><?=$counter['enemies']?></div>
                                <div class="hover-block">
                                    <a href="<?=$this->getSite('url') . 'games/' . $game['url']?>/inimigos/">
                                        <div class="hover-header">
                                            <div class="num"><?=$counter['enemies']?></div>
                                            <div class="text">
                                                Inimigos
                                                <span class="subtext"><?=$folder['enemies_text_3']?></span>
                                            </div>
                                        </div>
                                    </a>
                                    <div class="hover-content">
                                        <?php foreach($inimigos['list'] as $miniatura){?>
                                            <span class="bloco-menu-personagem inimigo">
                                                <a href="<?=$miniatura['link']?>" title="<?=$miniatura['name']?>">
                                                    <img src="<?=$miniatura['url_image']?>" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="<?=$miniatura['name']?>" alt="<?=$miniatura['name']?>">
                                                </a>
                                            </span>
                                        <?php }?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php }if($counter['libraries'] > 0){?>
                <h3>
                    Galerias
                    <span class="subtitulo">Imagens, Artworks e Logos</span>
                </h3>
                <div class="row">
                    <div class="col-md-12">
                        <div class="bloco-folder-img v2" style="background-image: url('<?=(!empty($folder['img_library'])) ? $folder['img_library'] : ''?>');">
                            <div class="folder-bloco-info gallery">
                                <div class="back-info"><?=$counter['libraries']?></div>
                                <div class="hover-block">
                                    <a href="<?=$this->getSite('url') . 'games/' . $game['url']?>/galerias/">
                                        <div class="hover-header">
                                            <div class="num"><?=$counter['libraries']?></div>
                                            <div class="text">
                                                Imagens
                                                <span class="subtext">Artes, Screenshots e logos</span>
                                            </div>
                                        </div>
                                    </a>
                                    <div class="hover-content ">
                                        <div class="CrystalGallery" itemscope itemtype="http://schema.org/ImageGallery">
                                            <?php foreach($galerias as $imagem){?>
                                                <figure class="col-4" itemprop="associatedMedia" itemscope itemtype="http://schema.org/ImageObject">
                                                    <a href="<?=$imagem['url']?>"  rel="shadowbox" itemprop="contentUrl" data-size="600x400">
                                                        <img src="<?=$this->miniatura($imagem['id'], 250, 140);?>" itemprop="thumbnail" alt="<?=$imagem['description']?>" />
                                                    </a>
                                                    <figcaption itemprop="caption description"><?=$imagem['description']?></figcaption>
                                                </figure>
                                            <?php }?>
                                        </div>                                        
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php }if(count($timeline) > 0){?>
                <h3>
                    Timeline
                    <span class="subtitulo">Linha do tempo de <?=$game['title']?></span>
                </h3>
                <div class="row">
                    <div class="col-md-12">
                        <div id="timeline">
                            <ul id="dates">
                                <?php foreach($timeline as $key => $tDate){?>
                                <li>
                                    <a href="#<?=$tDate['id']?>" data-index="<?=$key?>">
                                        <span class="data"><?=$tDate['date']?></span> 
                                        <span class="ano"><?=$tDate['year']?></span> 
                                    </a>
                                </li>
                                <?php }?>
                            </ul>
                            <ul id="issues">
                                <?php foreach($timeline as $key => $tBody){?>
                                <li id="<?=$tBody['id']?>" data-index="<?=$key?>">
                                    <?php if(!empty($tBody['img'])){?>
                                    <div class="box-block">
                                        <span class="game-box"><a href="<?=$tBody['img']?>" rel="shadowbox"><img alt="<?=$game['title']?>" src="<?=$tBody['img']?>" /></a></span>
                                    </div>
                                    <?php }?>
                                    <h3>
                                        <?=$tBody['title']?>
                                        <div class="data-ext"><span class="hover"><?=$tBody['time_ext']?><br> <?=$tBody['time_ago']?></span></div>
                                    </h3>
                                    <p><?=$tBody['body']?></p>
                                </li>
                                <?php }?>
                            </ul>
                        </div>
                    </div>
                </div>
                <?php }?>
            </section>
            <aside class="col-lg-4">

                <!-- <div class="gc-countdown">
                    <div id="getting-started">
                        <div>Contagem Regressiva do Lançamento</div>
                        
                    </div>
                    <script>
                        docReady(function() {
                            $("#clock").countdown("2020/09/29", function(event) {
                                $(this).html('' + 
                                    event.strftime('%D Dias %H:%M:%S')
                                );
                            });
                        });
                    </script>                        
                </div> -->
                <?php  if(!isset($game['launch']) || !$game['launch']){?>
                <section class="bloco-lateral text-format">
                    <h3>
                        Sua nota
                        <span class="subtitulo">Dê uma nova para este game!</span>
                    </h3>
                    <div class="row">
                        <div class="col-md">
                            <div class="star-block">
                                <div class="star-block-flex">
                                    <i class="bi bi-star" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="1" data-rate="1"></i>
                                    <i class="bi bi-star" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="2" data-rate="2"></i>
                                    <i class="bi bi-star" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="3" data-rate="3"></i>
                                    <i class="bi bi-star" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="4" data-rate="4"></i>
                                    <i class="bi bi-star" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="5" data-rate="5"></i>
                                    <i class="bi bi-star" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="6" data-rate="6"></i>
                                    <i class="bi bi-star" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="7" data-rate="7"></i>
                                    <i class="bi bi-star" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="8" data-rate="8"></i>
                                    <i class="bi bi-star" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="9" data-rate="9"></i>
                                    <i class="bi bi-star" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="10" data-rate="10"></i>
                                    <span class="userGradeFromRate"><span id="userGradeFromRate">0</span></span>
                                </div>
                                <div class="users-who-rated">
                                    <?php foreach($usersWhoRated as $user_r){?>
                                    <a href="<?=$this->getSite('url') . 'membros/' . $user_r['username'] . '/'?>" >
                                        <img src="<?=(!empty($user_r['avatar']) ? $user_r['avatar'] : $this->getSite('url') . 'resources/images/no-image.png')?>" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="<?='@' . $user_r['username'] . ': ' . $user_r['rate']?>" data-rate="<?='@' . $user_r['username'] . ': ' . $user_r['rate']?>">
                                    </a>
                                    <?php }?>
                                </div>
                                <?php if(empty($userRate['review'])){?>
                                <span class="write-review-button" id="writeButton">Escreva sua análise</span>
                                <div class="review-box">
                                    <div class="review-error"></div>
                                    <textarea oninput="auto_grow(this)" maxlength="5000" id="reviewContent"></textarea>
                                    <span class="max-char"><span class="total-chars" id="counterSpan">0 de 5000</span> caracteres</span>
                                    <span class="write-review-button enviar">Enviar</span>
                                    <span class="write-review-button cancelar" id="cancelWriteButton">Cancelar</span>
                                </div>
                                <div class="grade-alert">
                                    É necessário estar logado para dar nota ou escrever uma análise.
                                </div>
                                <?php }else{?>
                                <div class="user-review-box">
                                    <figure>
                                        <img src="<?=$_SESSION['avatar']?>" id="avatar-corpo">
                                    </figure>
                                    <div class="review-text"><?=(strlen(strip_tags($userRate['review'])) > 150 ? substr(strip_tags($userRate['review']),0,150)."..." : strip_tags($userRate['review']))?></div>
                                </div>
                                <?php }?>
                            </div>
                        </div>
                    </div>  
                </section>
                <?php }?>
                <section class="bloco-lateral text-format">
                    <h3>
                        Apresentação
                        <span class="subtitulo">Conheça um pouco sobre o game</span>
                    </h3>
                    <div class="row">
                        <div class="col-md">
                            <div class="bloco-lat-conteudo" style="padding-bottom: 0;">
                                <div class="box-sinopse">
                                    <?php if($game['poster'] > 0){?>
                                        <a href="<?=$this->getSite('url') . 'games/' . $game['url']?>/boxes/"><img alt="<?=$game['title']?>" src="<?=$this->miniatura($game['poster'], 200, 280)?>"></a>
                                    <?php }else{ ?>
                                        <a href="<?=$this->getSite('url') . 'games/' . $game['url']?>/boxes/"><img alt="<?=$game['title']?>" src="<?=(isset($boxes[0])) ? $boxes[0]['boxes']:''?>"></a>
                                    <?php } ?>
                                </div>
                                <?=$game['sinopse']?>
                                <?php if(count($game['parents']) > 0){?>
                                
                                    <div class="reproducao">
                                        <div class="tipo"><?=$game['type']?> de</div>
                                        <div class="game">
                                            <?php 
                                                $_parents = ''; 
                                                foreach($game['parents'] as $parent){
                                                    $_parents .= '<a href="' . $this->getSite('url') . 'games/' . $parent['url'] . '/' . '">' . $parent['title'] . '</a>, ';
                                                }
                                                echo substr($_parents, 0, -2);
                                            ?>
                                        </div>
                                    </div>
                                </a>
                                <?php } ?>
                                <div class="crystal-info">
                                    <i class="bi bi-trophy-fill"></i> Rank: <b><?=$game['rank'];?>º</b>
                                    <div class="icon-column">
                                        <figure class="icone-game-titulo">
                                            <?php if(!empty($game['iconUrl'])){?>
                                            <img alt="<?=$game['title']?>" src="<?=$game['iconUrl']?>">
                                            <?php }?>
                                        </figure>
                                        <div class="user-list <?=($game['lists']['favoritos'] == 0) ? 'no-users':''?>" data-bs-toggle="tooltip" data-bs-placement="left" data-bs-title="<?=($game['lists']['favoritos'] == 0) ? 'Nenhum usuário adicionou este game na lista de favoritos ainda.':$game['lists']['favoritos'] . ' usuários tem este game como favorito.'?>">
                                            <i class="bi bi-heart-fill"></i>
                                        </div>
                                        <div class="user-list <?=($game['lists']['desejo'] == 0) ? 'no-users':''?>" data-bs-toggle="tooltip" data-bs-placement="left" data-bs-title="<?=($game['lists']['desejo'] == 0) ? 'Nenhum usuário adicionou este game na lista de desejos ainda.':$game['lists']['desejo'] . ' usuários desejam ter esse game.'?>">
                                            <i class="bi bi-gift-fill"></i>
                                        </div>
                                        <div class="user-list <?=($game['lists']['finalizei'] == 0) ? 'no-users':''?>" data-bs-toggle="tooltip" data-bs-placement="left" data-bs-title="<?=($game['lists']['finalizei'] == 0) ? 'Nenhum usuário adicionou este game na lista de finalizados ainda.':$game['lists']['finalizei'] . ' usuários finalizaram este game.'?>">
                                            <i class="bi bi-flag-fill"></i>
                                        </div>
                                        <div class="user-list <?=($game['lists']['tenho'] == 0) ? 'no-users':''?>" data-bs-toggle="tooltip" data-bs-placement="left" data-bs-title="<?=($game['lists']['tenho'] == 0) ? 'Nenhum usuário adicionou este game na coleção ainda.':$game['lists']['tenho'] . ' usuários possuem este na game na coleção.'?>">
                                            <i class="bi bi-collection-fill"></i>
                                        </div>
                                    </div>                                    
                                </div>
                                <?php if(isset($game['languages'])){?>
                                <div class="crystal-info" style="margin-top: 0;">
                                    <div class="languages">
                                        <div class="lang-line">
                                            <div class="language header">
                                                Idioma
                                            </div>
                                            <div class="lang-icon header">
                                                Legendas
                                            </div>
                                            <div class="lang-icon header">
                                                Vozes
                                            </div>
                                        </div>
                                        <?php foreach($game['languages'] as $key => $language){?>
                                        <div class="lang-line">
                                            <div class="language">
                                                <?=$key?>
                                            </div>
                                            <div class="lang-icon">
                                                <?php if($language['subtitle']){?><i class="bi bi-check2-circle"></i> <?php }?>
                                            </div>
                                            <div class="lang-icon">
                                                <?php if($language['voice']){?><i class="bi bi-check2-circle"></i><?php }?>
                                            </div>
                                        </div>
                                        <?php } if(count($game['languages']) > 2){ ?>
                                            <div class="language-warning">
                                                É possível que alguns idiomas não estejam disponíveis para algumas plataformas.
                                            </div>
                                        <?php }?>
                                    </div>
                                </div>
                                <?php } if(!empty($game['trophies_platinum']) || !empty($game['trophies_bronze']) || !empty($game['trophies_silver']) || !empty($game['trophies_gold'])){?>
                                <div class="crystal-info" style="margin-top: 0;">
                                    <div class="disponivel">
                                        Troféus:
                                    </div>
                                    <div class="trophies">
                                        <div class="bloco-trofeu"><img alt="Bronze" src="https://www.ffcrystal.com/resources/images/psn-trophies/Bronze.png"><?=$game['trophies_bronze']?></div>
                                        <div class="bloco-trofeu"><img alt="Prata" src="https://www.ffcrystal.com/resources/images/psn-trophies/Prata.png"><?=$game['trophies_silver']?></div>
                                        <div class="bloco-trofeu"><img alt="Ouro" src="https://www.ffcrystal.com/resources/images/psn-trophies/Ouro.png"><?=$game['trophies_gold']?></div>
                                        <div class="bloco-trofeu"><img alt="Platina" src="https://www.ffcrystal.com/resources/images/psn-trophies/Platina.png"><?=$game['trophies_platinum']?></div>
                                    </div>
                                </div>
                                <?php }if(!empty($game['min_hours']) || !empty($game['max_hours']) || !empty($game['completion_hours'])){?>
                                <div class="crystal-info" style="margin-top: 0;">
                                    <div class="row">
                                        <div class="col-md-6 col">
                                            <div class="disponivel">
                                                Tempo de jogo:
                                            </div>
                                            <div class="hours">
                                                Entre <b><?=$game['min_hours']?></b> e <b><?=$game['max_hours']?></b> horas.
                                            </div>
                                        </div>
                                        <?php if(!empty($game['completion_hours']) && $game['completion_hours'] > 0){?>
                                        <div class="col-md-6 col">
                                            <div class="disponivel">
                                                Tempo para completar:
                                            </div>
                                            <div class="hours">
                                                Próximo de <b><?=$game['completion_hours']?></b> horas.
                                            </div>
                                        </div>
                                        <?php }?>  
                                    </div>                                        
                                </div>
                                <?php } if(!empty($game['psn']) || !empty($game['xbox_live']) || !empty($game['nintendo']) || !empty($game['steam']) || !empty($game['epic']) || !empty($game['android']) || !empty($game['apple_iphone']) || !empty($game['apple_ipad'])){?>
                                <div class="crystal-info" style="margin-top: 0;">
                                    <div class="disponivel">
                                        Disponível digitalmente em:
                                    </div>
                                    <div class="stores">
                                        <?php if(!empty($game['psn'])){?>
                                        <a target="_blank" href="<?=$game['psn']?>"><i class="bi bi-playstation" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Disponível na PSN"></i></a>
                                        <?php } if(!empty($game['xbox_live'])){?>
                                        <a target="_blank" href="<?=$game['xbox_live']?>"><i class="bi bi-xbox" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Disponível na Xbox Live"></i></a>
                                        <?php } if(!empty($game['nintendo'])){?>
                                        <a target="_blank" href="<?=$game['nintendo']?>"><i class="bi bi-nintendo-switch" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Disponível na Nintendo Store"></i></a>
                                        <?php } if(!empty($game['steam'])){?>
                                        <a target="_blank" href="<?=$game['steam']?>"><i class="bi bi-steam" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Disponível na Steam"></i></a>
                                        <?php } if(!empty($game['epic'])){?>
                                        <a target="_blank" href="<?=$game['epic']?>"><i class="bi bi-shop-window" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Disponível na Epic Store"></i></a>
                                        <?php } if(!empty($game['android'])){?>
                                        <a target="_blank" href="<?=$game['android']?>"><i class="bi bi-google-play" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Disponível no Google Play"></i></a>
                                        <?php } if(!empty($game['apple_iphone'])){?>
                                        <a target="_blank" href="<?=$game['apple_iphone']?>">
                                            <i class="bi bi-apple" style="margin-right:0" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Disponível no Apple Store para iPhone"></i> 
                                            <span class="tag-name">iPhone</span>
                                        </a>
                                        <?php } if(!empty($game['apple_ipad'])){?>
                                        <a target="_blank" href="<?=$game['apple_ipad']?>">
                                            <i class="bi bi-apple" style="margin-right:0" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Disponível no Apple Store para iPad"></i> 
                                            <span class="tag-name">iPad</span>
                                        </a>
                                        <?php }?>
                                    </div>
                                </div>
                                <?php } if(!empty($price)){?>
                                <div class="crystal-info" style="margin-top: 0;">
                                    <div class="disponivel">
                                        Preços:
                                    </div>
                                    <div class="stores-prices">
                                        <?php foreach($price as $k => $prc){?>
                                        <div class="linha">
                                            <?php if($k == 'steam'){$link = $game['steam'];?>
                                                <div class="store"><i class="bi bi-steam" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Steam"></i> Steam</div>
                                            <?php }elseif($k == 'psn'){$link = $game['psn'];?>
                                                <div class="store"><i class="bi bi-playstation" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="PlayStation Network"></i> PSN</div>
                                            <?php }elseif($k == 'iphone'){$link = $game['apple_iphone'];?>
                                                <div class="store"><i class="bi bi-apple" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="App Store para iPhone & iPad"></i> App Store</div>
                                            <?php }elseif($k == 'nintendo'){$link = $game['nintendo'];?>
                                                <div class="store"><i class="bi bi-nintendo-switch" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Nintendo eShop"></i> Nintendo eShop</div>
                                            <?php } if($prc['initial'] == $prc['final']){?>
                                            <div class="price"><?=$prc['final_formatted']?><a target="_blank" href="<?=$link?>" class="open-link"><i class="bi bi-box-arrow-up-right"></i></a></div>
                                            <?php }else{?>
                                            <div class="price">
                                                <span class="initial"><?=$prc['initial_formatted']?></span>
                                                <span class="promo"><?=$prc['final_formatted']?></span>
                                                <?php if($prc['discount_percent'] != 0) {?><span class="discount" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="<?=$game['title']?> está com desconto de <?=$prc['discount_percent']?>%.">-<?=$prc['discount_percent']?>%</span><?php }?>
                                                <a target="_blank" href="<?=$link?>" class="open-link"><i class="bi bi-box-arrow-up-right"></i></a>
                                            </div>
                                            <?php }?>
                                        </div>
                                        <?php }?>
                                    </div>
                                </div>
                                <?php }?>
                            </div>
                            <?php if(count($child['lista']) > 0 && ($child['lista'][0]['games_types_id'] == 6 || $child['lista'][0]['games_types_id'] == 5 || $child['lista'][0]['games_types_id'] == 8 )){?>
                            <div class="child-game-know">
                                Conheça <?php echo (($child['lista'][0]['games_types_id'] == 6) ? 'o Remake':''); echo (($child['lista'][0]['games_types_id'] == 5) ? 'o Remaster':''); echo (($child['lista'][0]['games_types_id'] == 8) ? 'o Relançamento':'');?>
                                <!-- <i class="bi bi-caret-down-fill icone-child"></i> -->
                            </div>
                            <div class="child-game">
                                <a href="<?=$this->getSite('url') . 'games/' . $child['lista'][0]['url'] . '/'?>"><img alt="<?=$game['title']?>" src="<?=$child['lista'][0]['logo']?>"></a>
                            </div>
                            <?php }?>
                            <div class="banner-lateral" style="border-top: 0;">
                                <div class="box" id="crystal-banner-lateral">
                                    <i class="bi bi-disc faster-spin"></i>
                                </div>
                            </div>
                        </div>
                    </div>  
                </section>
                <section class="bloco-lateral text-format">
                    <h3>
                        Informações
                        <span class="subtitulo">Desenvolvedores, publicadores, estilo e consoles</span>
                    </h3>
                    <div class="row">
                        <div class="col-md">
                            
                            <div class="bloco-lat-conteudo info-table divisor-top">
                                <div class="line">
                                    <div class="header">Desenvolvedores</div>
                                    <div class="info">
                                        <?php foreach($produtores as $key => $produtor){?>
                                            <a href="<?=$this->getSite('url') . 'games/desenvolvedor/' . $produtor['id'] . '/'?>"><?=$produtor['title']?></a><?php if((count($produtores) - 1) > $key){echo ', ';}?>
                                        <?php }?>
                                    </div>
                                </div>
                                <div class="line">
                                    <div class="header">Publicadores</div>
                                    <div class="info">
                                        <?php foreach($publishers as $key => $publisher){?>
                                            <a href="<?=$this->getSite('url') . 'games/publicador/' . $publisher['id'] . '/'?>"><?=$publisher['title']?></a><?php if((count($publishers) - 1) > $key){echo ', ';}?>
                                        <?php }?>
                                    </div>
                                </div>
                                <div class="line">
                                    <div class="header">Plataformas</div>
                                    <div class="info" style="text-transform:uppercase">
                                        <?php foreach($plataformas as $key => $plataforma){?>
                                            <a href="<?=$this->getSite('url') . 'games/plataforma/' . $plataforma['id'] . '/'?>"><?=$plataforma['short_title']?></a><?php if((count($plataformas) - 1) > $key){echo ', ';}?>
                                        <?php }?>

                                    </div>
                                </div>
                                <?php if($game['games_series_id'] > 0){?>
                                <div class="line">
                                    <div class="header">Série</div>
                                    <div class="info">
                                        <a href="<?=$this->getSite('url') . 'games/serie/' . $game['games_series_id'] . '/'?>"><?=$game['serie']?></a>
                                    </div>
                                </div>
                                <?php }?>
                                <div class="line">
                                    <div class="header">Categorias</div>
                                    <div class="info">
                                        <?php foreach($categories as $key => $category){?>
                                            <a href="<?=$this->getSite('url') . 'games/categoria/' . $category['id'] . '/'?>"><?=$category['title']?></a><?php if((count($categories) - 1) > $key){echo ', ';}?>
                                        <?php }?>

                                    </div>
                                </div>
                                <div class="line" style="border-bottom: 0;">
                                    <div class="header">Lançamentos</div>
                                    <div class="info">
                                        <div class="regions">
                                        <?php $c=0; foreach($newOrderRelease as $key => $region){$c++;?>
                                            <span data-region="<?=$key?>" class="region <?=($c===1 ? 'selected' : '')?>"><?=$key?></span>
                                        <?php }?>
                                        </div>
                                        <?php $c=0; foreach($newOrderRelease as $key => $regions){$c++;?>
                                            <div class="regions_list <?=$key?> <?=($c===1 ? 'selected' : '')?>">
                                                <?php foreach($regions as $date){?>
                                                    <div class="subline">
                                                        <span class="date-info">
                                                            <div class="date-block"><?=$date['release_date']?></div>
                                                            <div class="information">
                                                                <div class="plataform">
                                                                    <?php 
                                                                        $plats = $gamesModel->getReleaseDatesConsoles($date['id']); 
                                                                        $_plat_count = 1; 
                                                                        foreach($plats as $plat){ 
                                                                            echo '<b>' . strtoupper($plat['short_title']) . '</b>';  
                                                                            if(count($plats) > $_plat_count) {
                                                                                echo ', ';
                                                                            } 
                                                                            $_plat_count++;
                                                                        }
                                                                    ?>
                                                                </div>
                                                                <div class="companies">
                                                                <?php 
                                                                    $comps = $gamesModel->getReleaseDatesPublishers($date['id']); 
                                                                    $_pub_count = 1; 
                                                                    foreach($comps as $comp){ 
                                                                        echo $comp['title']; 
                                                                        if(count($comps) > $_pub_count) {
                                                                            echo ', ';
                                                                        } 
                                                                        $_pub_count++;
                                                                    }
                                                                ?>
                                                                </div>
                                                            </div>
                                                        </span>
                                                    </div>
                                                <?php }?>
                                            </div>
                                        <?php }?>
                                    </div>
                                </div>
                            </div>                
                        </div>
                    </div>  
                </section>
            </aside>
        </div>
    </div>
</section>
<script>
    var userScore = 0;
    <?php if(isset($_SESSION['users_id'])){?>
    function setRate(rate){
        userScore = rate;
        userRate = rate
        cj('#userGradeFromRate').html(rate)
        const info = fetch(crystalApi() + 'crystal/rate/', {
            method:'POST',
            body: JSON.stringify({'game': '<?=$game['id']?>', rate: rate}) 
        })
        .then((response) => response.json())
        .then((info) => {
            return info;
        });
    }
    <?php }?>
    function auto_grow(element) {
        element.style.height = "5px";
        element.style.height = (element.scrollHeight)+"px";
    }
    function getRate(rate){
        let stars = cj('.star-block-flex').find('i');
        cleanStars();
        cj('#userGradeFromRate').html(rate)
        stars.forEach((node) =>{
            let getRateNode = cj(node).attr('data-rate')
            if (parseInt(getRateNode) <= parseInt(rate)) {
                cj(node).removeClass('bi-star')
                cj(node).addClass('bi-star-fill')
                cj(node).addClass('full-' + rate)
            }
        })
    }
    function cleanStars(){
        let stars = cj('.star-block-flex').find('i');
        stars.forEach((node) =>{
            cj(node).addClass('bi-star')
            cj(node).removeClass('bi-star-fill')
            cj(node).removeClass('full-1')
            cj(node).removeClass('full-2')
            cj(node).removeClass('full-3')
            cj(node).removeClass('full-4')
            cj(node).removeClass('full-5')
            cj(node).removeClass('full-6')
            cj(node).removeClass('full-7')
            cj(node).removeClass('full-8')
            cj(node).removeClass('full-9')
            cj(node).removeClass('full-10')
        })
    }
    function notLoggedIn(){
        cj('.topo_site .login .registro-login.login').on('click');
        cj('.grade-alert').css({'display': 'block'})
    }
    function closeReviewError(){
        cj('.review-error').hide();
    }
    function sendReview(){
        //review-error
        var userRate = <?=(isset($userRate['rate']) ? $userRate['rate'] : 0)?>;
        if((userRate == 0 && userScore == 0)) {
            cj('.review-error').html('Selecione sua nota primeiro.' + '<i onclick="closeReviewError()" class="bi bi-x error-close-icon"></i>')
            cj('.review-error').show();
        } else if(cj('aside .bloco-lateral .review-box textarea').val().trim().length < 50){
            cj('.review-error').html('Necessário mínimo de 50 characteres.' + '<i onclick="closeReviewError()" class="bi bi-x error-close-icon"></i>')
            cj('.review-error').show();
        }else{
            const info = fetch(crystalApi() + 'crystal/context/review-game/', {
                method:'POST',
                body: JSON.stringify({'game': '<?=$game['id']?>', review: cj('aside .bloco-lateral .review-box textarea').val()}) 
            })
            .then((response) => response.json())
            .then((info) => {
                return info;
            });

            const build = async () => {
                const _json = await info;
                var html = '';
                if(_json.success){
                    cancelWriteReview();
                    cj('#writeButton').hide();
                }else{
                    console.log('erro no registro do review');
                }         
            };
            
            build();
        }
    }
    function writeReview(){
        var user = <?=(isset($_SESSION['users_id']) ? $_SESSION['users_id'] : 0)?>;
        console.log('log', user)
        if(user == 0){
            notLoggedIn()
        }else{
            cj('.users-who-rated').hide()
            cj('aside .bloco-lateral .review-box').addClass('open')
            cj('#writeButton').hide()
        }
    }
    function cancelWriteReview(){
        cj('.users-who-rated').show();
        cj('aside .bloco-lateral .review-box').removeClass('open');
        cj('#writeButton').show();
    }
    function getGameUpdates(page) {
        var params = {
            game: <?=$game['id']?>,
            page: page
        }
        const info = fetch(site_url() + 'crystal/context/getGameUpdates/', {
            method:'POST',
            body: JSON.stringify( params ) 
        })
        .then((response) => response.json())
        .then((info) => {
            return info;
        });

        const build = async () => {
            const _json = await info;
            var html = '';
            _json.lista.forEach(function(item) {
                html += `<div class="update-line">
                    <div class="update-holder">
                        <div class="titulo">
                            <div class="icone">` + ((item.img !== null && item.img !== 'null') ? `<img src="${item.img}">` : '') + `</div>
                            ${item.text}
                        </div>
                        <div class="data">
                            ${item.date}
                        </div>
                    </div>
                </div>`;
            })
            cj('#updateList').html(html);
            cj('#paginacao-mostrar').show();
            cj('.paginacao-bloco .total .num-total').html(_json.total + ' registros');
            paginacao.init({
                elemento: '#paginacao-mostrar', 
                qtdTotal:  _json.total, 
                selecionado: page,
                qtdNumeros: 5,
                link: false,
                qtdPorPagina:10,
                callBack: getGameUpdates
            });
            cj()
        };
        
        build();
        console.log('getGameUpdates', info)
    }

    function countTextArea(textearea, counterSpan){
        cj('#' + textearea).on('keyup', function() {
            var characterCount = cj(this).val().length,
                current = cj('#' + counterSpan),
                maximum = cj('#' + textearea).attr('maxlength');
                // theCount = $('#the-count');
            
            current.text(characterCount + ' de ' + maximum);
        });
    }

    let userRate = <?=(isset($userRate['rate']) ? $userRate['rate'] : 0)?>;
    docReady(function() {
        <?php if(empty($userRate['review'])){?>
        countTextArea('reviewContent', 'counterSpan')
        <?php }?>
        getRate(userRate)
        tooltipUp()
        getGameUpdates(1)
        cj('.write-review-button.enviar').on('click', function(){
            sendReview()
        })

        cj('#writeButton').on('click', function(){
            writeReview();
        });
        cj('#cancelWriteButton').on('click', function(){
            cancelWriteReview();
        });
        
        const stars = cj('.star-block-flex').find('i');
        console.log(stars);
        stars.forEach((rate) =>{
            cj(rate).on('click', function(){
                <?php if(isset($_SESSION['users_id'])){?>
                    setRate(cj(rate).attr('data-rate'));
                <?php }else{?>
                    notLoggedIn()
                <?php }?>
            })
            cj(rate).on('mouseenter', function(){
                let stars = cj('.star-block-flex').find('i');
                cleanStars();
                stars.forEach((node) =>{
                    let getRateNode = cj(node).attr('data-rate')
                    if (parseInt(getRateNode) <= parseInt(cj(rate).attr('data-rate'))) {
                        cj(node).removeClass('bi-star')
                        cj(node).addClass('bi-star-fill')
                        cj(node).addClass('full-' + cj(rate).attr('data-rate'))
                    }
                })
            })

            cj(rate).on('mouseleave', function(){
                getRate(userRate)
            })
        })

        <?php if(count($timeline) > 0){?>
        // timeline
        settings = {
            orientation:              'horizontal', // value: horizontal | vertical, default to horizontal
            containerDiv:             '#timeline',  // value: any HTML tag or #id, default to #timeline
            datesDiv:                 '#dates',     // value: any HTML tag or #id, default to #dates
            datesSelectedClass:       'selected',   // value: any class, default to selected
            datesSpeed:               'normal',     // value: integer between 100 and 1000 (recommended) or 'slow', 'normal' or 'fast'; default to normal
            issuesDiv:                '#issues',    // value: any HTML tag or #id, default to #issues
            issuesSelectedClass:      'selected',   // value: any class, default to selected
            issuesSpeed:              'fast',       // value: integer between 100 and 1000 (recommended) or 'slow', 'normal' or 'fast'; default to fast
            issuesTransparency:       0.2,          // value: integer between 0 and 1 (recommended), default to 0.2
            issuesTransparencySpeed:  500,          // value: integer between 100 and 1000 (recommended), default to 500 (normal)
            prevButton:               '#prev',      // value: any HTML tag or #id, default to #prev
            nextButton:               '#next',      // value: any HTML tag or #id, default to #next
            arrowKeys:                'false',      // value: true | false, default to false
            startAt:                  1,            // value: integer, default to 1 (first)
            autoPlay:                 'false',      // value: true | false, default to false
            autoPlayDirection:        'forward',    // value: forward | backward, default to forward
            autoPlayPause:            5000          // value: integer (1000 = 1 seg), default to 2000 (2segs)
        }
        var howManyDates    = cj(settings.datesDiv+' li').all().length;
        var howManyIssues   = cj(settings.issuesDiv+' li').all().length;
        var currentDate     = cj(settings.datesDiv).find('a.'+settings.datesSelectedClass);
        var currentIssue    = cj(settings.issuesDiv).find('li.'+settings.issuesSelectedClass);
        var widthContainer  = cj(settings.containerDiv).width();
        var heightContainer = cj(settings.containerDiv).height();
        var widthIssues     = cj(settings.issuesDiv).width();
        var heightIssues    = cj(settings.issuesDiv).height();
        var widthIssue      = cj(settings.issuesDiv+' li').width()[0];
        var heightIssue     = cj(settings.issuesDiv+' li').height();
        var widthDates      = cj(settings.datesDiv).width();
        var heightDates     = cj(settings.datesDiv).height();
        var widthDate       = cj(settings.datesDiv+' li').width()[0];
        var heightDate      = cj(settings.datesDiv+' li').height()[0];

        console.log(widthIssue, howManyIssues, 'begin')
        cj(settings.issuesDiv).width(widthIssue*howManyIssues);
        cj(settings.datesDiv).width(widthDate*howManyDates)
        cj(settings.datesDiv).css({'margin-left': (widthContainer/2-widthDate/2) + 'px'});

        
        var regions = cj('.line .info .regions .region').on('click', function(){
            var allRegions = cj('.line .info .regions .region').all();
            allRegions.forEach(function(item){
                cj(item).removeClass('selected')
            });
            cj(this).addClass('selected')
            var getRegion = cj(this).attr('data-region')
            var allRegionsBlock = cj('.regions_list').all();
            allRegionsBlock.forEach(function(item){
                cj(item).removeClass('selected')
            });
            cj('.' + getRegion).addClass('selected')
        });

        var defaultPositionDates = parseInt(cj(settings.datesDiv).css('marginLeft').substring(0,cj(settings.datesDiv).css('marginLeft').indexOf('px')));
        // console.log('defaultPositionDates', defaultPositionDates);
        cj(settings.datesDiv+' a').on('click', function(event){
            event.preventDefault();
            // first vars
            var whichIssue = cj(this).text();
            var currentIndex = parseInt(cj(this).attr('data-index'));

            // moving the elements
            console.log((-widthIssue*currentIndex), '(-widthIssue*currentIndex)');
            cj(settings.issuesDiv).css({'margin-left':(-widthIssue*currentIndex) + 'px'});
            // cj(settings.issuesDiv+' li').css({'opacity':settings.issuesTransparency})
            cj(settings.issuesDiv+' li').removeClass(settings.issuesSelectedClass);
            cj(settings.issuesDiv+' li[data-index="' + currentIndex + '"]').addClass(settings.issuesSelectedClass);

            cj(settings.datesDiv+' a').removeClass(settings.datesSelectedClass);
            cj(this).addClass(settings.datesSelectedClass);
            cj(settings.datesDiv).css({'margin-left': (defaultPositionDates-(widthDate*currentIndex)) + 'px'});
      });
      cj(cj(settings.datesDiv+' a').all()[0]).on('click');
      <?php } ?>
    });  


</script>