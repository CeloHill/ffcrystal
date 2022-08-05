<?php foreach($lista['lista'] as $item){
    $plataformas = $games->getConsoles($item['id']); ?>
    <div class="game-block-fm">
        <a class="game-logo-mobile" itemprop="url" href="<?=$this->getSite('url') . 'games/' . $item['url'] . '/'?>" title="<?=$item['title']?>">
            <figure>
                <img alt="<?=$item['title']?>" itemprop="image" src="<?=$item['logo']?>">
            </figure>
        </a>
        <div class="game-block" itemscope itemtype="https://schema.org/VideoGame">
            <figure class="icone-game-titulo">
                <?php if(!empty($item['iconUrl'])){?>
                <img alt="<?=$item['title']?>" src="<?=$item['iconUrl']?>">
                <?php }?>
            </figure>
            <div class="info">
                <h4>
                    <?php if($item['games_types_id'] == 2){?>
                        <div class="type-block"><span class="game-type" data-bs-toggle="tooltip" data-bs-placement="top" title="Este não é um game original, mas sim uma DLC do original">DLC / Addon</span></div>
                    <?php }elseif($item['games_types_id'] == 3){?>
                        <div class="type-block"><span class="game-type" data-bs-toggle="tooltip" data-bs-placement="top"title="Este não é um game, é uma expansão do original">Expansão</span></div>
                    <?php }elseif($item['games_types_id'] == 4){?>
                        <div class="type-block"><span class="game-type" data-bs-toggle="tooltip" data-bs-placement="top" title="Este não é um game, mas sim uma edição especial com vários outros games.">Bundle</span></div>
                    <?php }elseif($item['games_types_id'] == 5){?>
                        <div class="type-block"><span class="game-type" data-bs-toggle="tooltip" data-bs-placement="top" title="Este game foi remasterizado. Pode ter recebido novos gráficos, músicas e até mesmo novas áreas">Remaster</span></div>
                    <?php }elseif($item['games_types_id'] == 6){?>
                        <div class="type-block"><span class="game-type" data-bs-toggle="tooltip" data-bs-placement="top" title="Este game é um remake do seu original, tornando-se algo completamente novo.">Remake</span></div>
                    <?php }elseif($item['games_types_id'] == 7){?>
                        <div class="type-block"><span class="game-type" data-bs-toggle="tooltip" data-bs-placement="top" title="Este não é um game é uma coletânea contendo mais de um game.">Coleção</span></div>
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
                        <div  itemscope itemtype="https://schema.org/AggregateRating" itemprop="aggregateRating" class="nota-analise circulo" data-score="<?php $s = explode('.', $item['scor']); echo implode('', $s)?>">
                            <span class="numero">
                                <span class="nota_final_valor" itemprop="ratingValue"></span>
                            </span>
                        </div>
                    <?php }?>
                    </div>    
                    <div class="descricao-box"><p><?=(strlen(strip_tags($item['sinopse'])) > 230 ? substr(strip_tags($item['sinopse']),0,230)."..." : strip_tags($item['sinopse']))?></p></div>
                    <?php if(isset($item['percent'])) {?>
                    <div class="guide-progress-holder">
                        <!-- <div>Progresso do guia</div> -->
                        <div class="barra-block" data-bs-toggle="tooltip" data-bs-placement="top" title="Progresso do guia em <?=$item['percent']?>%">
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