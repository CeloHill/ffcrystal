<?php foreach($lista['lista'] as $item){
    $plataformas = $games->getConsoles($item['id']); ?>
    <div class="game-block-fm">
        <a class="game-logo-mobile" itemprop="url" href="<?=$this->getSite('url') . 'games/' . $item['url'] . '/'?>" title="<?=$item['title']?>">
            <figure>
                <img alt="<?=$item['title']?>" itemprop="image" src="<?=$item['logo']?>">
            </figure>
        </a>
        <div class="game-block" itemscope itemtype="https://schema.org/VideoGame">
            <div class="icon-column">
                <figure class="icone-game-titulo">
                    <?php if(!empty($item['iconUrl'])){?>
                    <img alt="<?=$item['title']?>" src="<?=$item['iconUrl']?>">
                    <?php }?>
                </figure>
                <div class="user-list <?=($item['lists']['favoritos'] == 0) ? 'no-users':''?>" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-title="<?=($item['lists']['favoritos'] == 0) ? 'Nenhum usuário adicionou este game na lista de favoritos ainda.':$item['lists']['favoritos'] . ' usuários tem este game como favorito.'?>">
                    <i class="bi bi-heart-fill"></i>
                </div>
                <div class="user-list <?=($item['lists']['desejo'] == 0) ? 'no-users':''?>" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-title="<?=($item['lists']['desejo'] == 0) ? 'Nenhum usuário adicionou este game na lista de desejos ainda.':$item['lists']['desejo'] . ' usuários desejam ter esse game.'?>">
                    <i class="bi bi-gift-fill"></i>
                </div>
                <div class="user-list <?=($item['lists']['finalizei'] == 0) ? 'no-users':''?>" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-title="<?=($item['lists']['finalizei'] == 0) ? 'Nenhum usuário adicionou este game na lista de finalizados ainda.':$item['lists']['finalizei'] . ' usuários finalizaram este game.'?>">
                    <i class="bi bi-flag-fill"></i>
                </div>
                <div class="user-list <?=($item['lists']['tenho'] == 0) ? 'no-users':''?>" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-title="<?=($item['lists']['tenho'] == 0) ? 'Nenhum usuário adicionou este game na coleção ainda.':$item['lists']['tenho'] . ' usuários possuem este na game na coleção.'?>">
                    <i class="bi bi-collection-fill"></i>
                </div>
            </div>
            <?php if(defined('ORDERBY') && (ORDERBY == 'views' || ORDERBY == 'ranking')){?>
            <div class="ranking">
                <?=$item['rank'] . 'º '?>
            </div>
            <?php }?>
            <div class="info">
                <h4>
                    <?php if($item['games_types_id'] == 2){?>
                        <div class="type-block"><span class="game-type" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Este não é um game original, mas sim uma DLC do original">DLC / Addon</span></div>
                    <?php }elseif($item['games_types_id'] == 3){?>
                        <div class="type-block"><span class="game-type" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Este não é um game, é uma expansão do original">Expansão</span></div>
                    <?php }elseif($item['games_types_id'] == 4){?>
                        <div class="type-block"><span class="game-type" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Este não é um game, mas sim uma edição especial com vários outros games.">Bundle</span></div>
                    <?php }elseif($item['games_types_id'] == 5){?>
                        <div class="type-block"><span class="game-type" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Este game foi remasterizado. Pode ter recebido novos gráficos, músicas e até mesmo novas áreas">Remaster</span></div>
                    <?php }elseif($item['games_types_id'] == 6){?>
                        <div class="type-block"><span class="game-type" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Este game é um remake do seu original, tornando-se algo completamente novo.">Remake</span></div>
                    <?php }elseif($item['games_types_id'] == 7){?>
                        <div class="type-block"><span class="game-type" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Este não é um game é uma coletânea contendo mais de um game.">Coleção</span></div>
                    <?php }?>
                    <a href="<?=$this->getSite('url') . 'games/' . $item['url'] . '/'?>" itemprop="name"><?=$item['title']?></a>
                </h4>
                <div class="plataforma">
                    <?php $_JSON_plataforma = ''; foreach($plataformas as $key => $plataforma){$_JSON_plataforma .= $plataforma['title'] . ', ';?>
                        <a href="<?=$this->getSite('url') . 'games/plataforma/' . $plataforma['id'] . '/'?>" itemprop="gamePlatform"><?=$plataforma['short_title']?></a><?php if((count($plataformas) - 1) > $key){echo ', ';}?>
                    <?php }?>
                </div>
                <?php if(!empty($item['serie'])){?>
                    <div class="category-holder"><a href="<?=$this->getSite('url') . 'games/serie/' . $item['games_series_id'] . '/'?>"><span class="game-serie"><?=$item['serie']?></span></a></div>
                <?php }?>
                <div class="descricao">
                    <div  itemprop="description"><?php if(isset($item['scor'])){?>
                        <div  itemscope itemtype="https://schema.org/AggregateRating" itemprop="aggregateRating" class="nota-analise circulo" data-score="<?=$item['scor']?>">
                            <span class="numero">
                                <span class="nota_final_valor" itemprop="ratingValue"></span>
                            </span>
                        </div>
                    <?php }?>
                    </div>    
                    <div class="descricao-box"><p><?=(strlen(strip_tags($item['sinopse'])) > 230 ? substr(strip_tags($item['sinopse']),0,230)."..." : strip_tags($item['sinopse']))?></p></div>
                    <?php if(isset($item['percent'])) {?>
                    <div class="guide-development-icons">
                        <?php if(isset($item['guide']['characters']) && $item['guide']['characters'] > 0){?>
                        <span data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Personagens">
                            <span class="game-icon game-icon-character"></span><?=$item['guide']['characters']?>
                        </span>
                        <?php } if(isset($item['guide']['enemies']) && $item['guide']['enemies'] > 0){?>
                        <span data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Inimigos">
                            <span class="game-icon game-icon-gargoyle"></span><?=$item['guide']['enemies']?>
                        </span>
                        <?php } if(isset($item['guide']['armors']) && $item['guide']['armors'] > 0){?>
                        <span data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Equipamentos">
                            <span class="game-icon game-icon-chest-armor"></span><?=$item['guide']['armors']?>
                        </span>
                        <?php } if(isset($item['guide']['skills']) && $item['guide']['skills'] > 0){?>
                        <span data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Habilidades">
                            <span class="game-icon game-icon-skills"></span><?=$item['guide']['skills']?>
                        </span>
                        <?php } if(isset($item['guide']['weapons']) && $item['guide']['weapons'] > 0){?>
                        <span data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Armas">
                            <span class="game-icon game-icon-sword-wound"></span><?=$item['guide']['weapons']?>
                        </span>
                        <?php } if(isset($item['guide']['accessories']) && $item['guide']['accessories'] > 0){?>
                        <span data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Acessórios">
                            <span class="game-icon game-icon-ring"></span><?=$item['guide']['accessories']?>
                        </span>
                        <?php } if(isset($item['guide']['magics']) && $item['guide']['magics'] > 0){?>
                        <span data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Magias">
                            <span class="game-icon game-icon-magic-palm"></span><?=$item['guide']['magics']?>
                        </span>
                        <?php } if(isset($item['guide']['summons']) && $item['guide']['summons'] > 0){?>
                        <span data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Summons">
                            <span class="game-icon game-icon-black-hole-bolas"></span><?=$item['guide']['summons']?>
                        </span>
                        <?php } if(isset($item['guide']['items']) && $item['guide']['items'] > 0){?>
                        <span data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Ítens">
                            <span class="game-icon game-icon-drink-me"></span><?=$item['guide']['items']?>
                        </span>
                        <?php } if(isset($item['guide']['locations']) && $item['guide']['locations'] > 0){?>
                        <span data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Locais">
                            <span class="game-icon game-icon-position-marker"></span><?=$item['guide']['locations']?>
                        </span>
                        <?php } if(isset($item['guide']['jobs']) && $item['guide']['jobs'] > 0){?>
                        <span data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Jobs">
                            <span class="game-icon game-icon-pointy-hat"></span><?=$item['guide']['jobs']?>
                        </span>
                        <?php } if(isset($item['guide']['pages']) && $item['guide']['pages'] > 0){?>
                        <span data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Páginas de Guia">
                            <span class="game-icon game-icon-book-cover"></span><?=$item['guide']['pages']?>
                        </span>
                        <?php } ?>
                    </div>
                    <div class="guide-progress-holder">
                        <!-- <div>Progresso do guia</div> -->
                        <div class="barra-block" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Progresso do guia em <?=$item['percent']?>%">
                            <div class="barra-in" style="width: <?=$item['percent']?>%;"></div>
                        </div>
                    </div>

                    <?php }?>
                </div>
            </div>
            <a class="game-logo" itemprop="url" href="<?=$this->getSite('url') . 'games/' . $item['url'] . '/'?>" title="<?=$item['title']?>">
                <figure>
                    <img alt="<?=$item['title']?>" itemprop="image" src="<?=$item['logo']?>">
                </figure>
            </a>

        </div>
    </div>

<?php } ?>