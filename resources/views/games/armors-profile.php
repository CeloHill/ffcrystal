<section class="sec-principal corpo-conteudo" itemscope itemtype="http://schema.org/Review">

    <div class="container">
        <div class="row">
            <section class="col-md-8 col-principal">
                <h3 class="margin-neutro">
                    <?=$profile['name']?>
                    <span class="subtitulo">Equipamento de <?=$game['title']?> </span>
                </h3>
                <div class="row">
                    <div class="col-md-3" style="text-align: center;">
                        <?php if(isset($profile['url_image'])){?>
                            <img src="<?=$profile['url_image']?>" class="img-block-profile" alt="<?=$profile['title']?>">
                        <?php }else{?>
                            <div class="no-image">
                                <i class="bi bi-file-image"></i>
                                <span class="no-image-text">Sem imagem</span>
                            </div>
                        <?php }?>

                    </div>
                    <div class="col-md-9 text-format">
                        
                        <?=(!empty($profile['description'])) ? $profile['description'] . '<hr>':'';?>
                        
                        <div class="bloco-lat-conteudo info-table" id="sinopse-game">
                            <div class="line">
                                <div class="header">Preço</div>
                                <div class="info"><?=$profile['price'] . ' ' . $config['currency'];?></div>
                            </div>
                            <div class="line">
                                <div class="header">Defesa</div>
                                <div class="info"><?=$profile['defense']?></div>
                            </div>
                            <?php if(!empty($profile['defense_percent'])){?>
                            <div class="line">
                                <div class="header">Defesa%</div>
                                <div class="info"><?=$profile['defense_percent']?>%</div>
                            </div>
                            <?php } if(!empty($profile['magic_defense'])){?>
                            <div class="line">
                                <div class="header">Defesa Mágica</div>
                                <div class="info"><?=$profile['magic_defense']?></div>
                            </div>
                            <?php } if(!empty($profile['magic_defense_percent'])){?>
                            <div class="line">
                                <div class="header">Defesa Mágica%</div>
                                <div class="info"><?=$profile['magic_defense_percent']?></div>
                            </div>
                            <?php } if(!empty($profile['magics_evade'])){?>
                            <div class="line">
                                <div class="header">Evasão Mágica</div>
                                <div class="info"><?=$profile['magics_evade']?></div>
                            </div>
                            <?php } if(!empty($profile['evade'])){?>
                            <div class="line">
                                <div class="header">Evasão</div>
                                <div class="info"><?=$profile['evade']?></div>
                            </div>
                            <?php } if(!empty($profile['magic'])){?>
                            <div class="line">
                                <div class="header">Magia</div>
                                <div class="info"><?=$profile['magic']?></div>
                            </div>
                            <?php } if(!empty($profile['strength'])){?>
                            <div class="line">
                                <div class="header">Força</div>
                                <div class="info"><?=$profile['strength']?></div>
                            </div>
                            <?php } if(!empty($profile['speed'])){?>
                            <div class="line">
                                <div class="header">Velocidade</div>
                                <div class="info"><?=$profile['speed']?></div>
                            </div>
                            <?php } if(!empty($profile['spirit'])){?>
                            <div class="line">
                                <div class="header">Espírito</div>
                                <div class="info"><?=$profile['spirit']?></div>
                            </div>
                            <?php } if(!empty($profile['elemental_boost'])){?>
                            <div class="line">
                                <div class="header">Elemento aumentado</div>
                                <div class="info"><?=$this->TextToLink($profile['elemental_boost'], $game['url'])?></div>
                            </div>
                            <?php } if(!empty($profile['elemental_halved'])){?>
                            <div class="line">
                                <div class="header">Elemento reduzido</div>
                                <div class="info"><?=$this->TextToLink($profile['elemental_halved'], $game['url'])?></div>
                            </div>
                            <?php } if(!empty($profile['elemental_nullify'])){?>
                            <div class="line">
                                <div class="header">Elemento anulado</div>
                                <div class="info"><?=$this->TextToLink($profile['elemental_nullify'], $game['url'])?></div>
                            </div>
                            <?php } if(!empty($profile['elemental_absorved'])){?>
                            <div class="line">
                                <div class="header">Elemento absorvido</div>
                                <div class="info"><?=$this->TextToLink($profile['elemental_absorved'], $game['url'])?></div>
                            </div>
                            <?php } if(!empty($profile['effect'])){?>
                            <div class="line">
                                <div class="header">Efeito</div>
                                <div class="info"><?=$this->TextToLink($profile['effect'], $game['url'])?></div>
                            </div>
                            <?php } if(!empty($profile['growth'])){?>
                            <div class="line">
                                <div class="header">Crescimento</div>
                                <div class="info"><?=$profile['growth']?></div>
                            </div>
                            <?php } if(count($profile['magics_list']) > 0){?>
                            <div class="line">
                                <div class="header"><?=$config['magics_name']?></div>
                                <div class="info">
                                    <?php
                                        $str_itens = '';
                                        foreach($profile['magics_list'] as $item){

                                            $str_itens .= '<a href="' . $this->getSite('url') . 'games/' . $game['url'] . '/magias/' . $this->url_slug($item['title']) . '/' . $item['id'] . '/">';
                                            if(isset($item['url_icon'])){
                                                $str_itens .= '<img class="icone-skill" data-bs-toggle="tooltip" data-bs-placement="top"  data-bs-html="true" title="<b class=titulo >' . $item['category'] . ':</b> ' . $item['title'] . '" alt="'. $item['title'] . '" src="' . $item['url_icon'] . '">';
                                            }
                                            $str_itens .= $item['title'] . '</a>, ';

                                        }
                                        
                                        echo substr($str_itens, 0, -2);
                                    ?>
                                </div>
                            </div>
                            <?php }if(!empty($profile['materia_slots'])){?>
                            <div class="line">
                                <div class="header">Materia Slots</div>
                                <div class="info">
                                    <?php
                                        $_materias = explode(',', $profile['materia_slots']);
                                        foreach($_materias as $slot){
                                            echo '<img alt="Materia" src="' . $this->getSite('url') . 'resources/images/lista-materia-' . $slot . '.png" style="margin-right:3px;float: left;margin-top: 2px;">';
                                        }
                                    ?>
                                </div>
                            </div>
                            <?php }if(!empty($profile['acquire']) || count($profile['find_locations']) > 0){?>
                            <div class="line">
                                <div class="header">Como adquirir</div>
                                <div class="info">
                                    <?php
                                        $str_locais = '';
                                        foreach($profile['find_locations'] as $location){
                                            $str_locais .= '<a href="' . $this->getSite('url') . 'games/' . $game['url'] . '/locais/' . $this->url_slug($location['title']) . '/' . $location['id'] . '/" data-crystal-id="' . $location['id'] . '" data-crystal-type="local">' . $location['title'] . '</a>, ';
                                        }
                                        echo substr($str_locais, 0, -2);
                                    ?>
                                    <div class="note"><?=$profile['acquire']?></div>
                                </div>
                            </div>
                            <?php } if(!empty($profile['purchase_note']) || count($profile['buy_locations']) > 0){?>
                            <div class="line">
                                <div class="header">Onde comprar</div>
                                <div class="info">
                                    <?php
                                        $str_locais = '';
                                        foreach($profile['buy_locations'] as $location){
                                            $str_locais .= '<a href="' . $this->getSite('url') . 'games/' . $game['url'] . '/locais/' . $this->url_slug($location['title']) . '/' . $location['id'] . '/" data-crystal-id="' . $location['id'] . '" data-crystal-type="local">' . $location['title'] . '</a>, ';
                                        }
                                        echo substr($str_locais, 0, -2);
                                    ?>
                                    <div class="note"><?=$profile['purchase_note']?></div>
                                </div>
                            </div>
                            <?php }?>
                        </div>
                    </div>
                </div>
            </section>
            <aside class="col-lg-4">
                <section class="bloco-lateral menu-inside">
                    <?php if(count($profile['compatibility_list'])){ ?>
                    <h3>
                        Compatibilidade
                        <span class="subtitulo">Personagens que podem usar esta arma.</span>
                    </h3>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="compabilidade-box">
                                <?php foreach($profile['compatibility_list'] as $miniatura){?>
                                    <span class="bloco-menu-personagem">
                                        <a href="<?=$miniatura['url_char']?>" title="<?=$miniatura['name']?>">
                                            <img src="<?=$miniatura['url_avatar']?>" width="84" data-bs-toggle="tooltip" data-bs-placement="bottom" title="<?=$miniatura['name']?>" alt="<?=$miniatura['name']?>">
                                        </a>
                                    </span>
                                <?php }?>                        
                            </div>
                        </div>
                    </div>
                    <?php } if(count($profile['starters_list'])){ ?>
                    <h3>
                        Equipados
                        <span class="subtitulo">Personagens que iniciam com este acessório.</span>
                    </h3>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="compabilidade-box">
                                <?php foreach($profile['starters_list'] as $miniatura){?>
                                    <span class="bloco-menu-personagem">
                                        <a href="<?=$miniatura['url_char']?>" title="<?=$miniatura['name']?>">
                                            <img src="<?=$miniatura['url_avatar']?>" width="84" data-bs-toggle="tooltip" data-bs-placement="bottom" title="<?=$miniatura['name']?>" alt="<?=$miniatura['name']?>">
                                        </a>
                                    </span>
                                <?php }?>                        
                            </div>
                        </div>
                    </div>                    
                    <?php } if(!empty($profile['enemy_drop'])){?>
                    <h3>
                        Dropado por
                        <span class="subtitulo">Arma dropada por inimigos.</span>
                    </h3>
                    <div class="row">
                        <div class="col-md-12">
                            <?php
                                $str_itens = '';
                                foreach($profile['enemy_drop'] as $item){
                                    $cssClass = '';

                                    if($item['games_enemies_types_id'] == 2){
                                        $cssClass = 'boss';
                                    }
                                        
                                    $str_itens .= '<a href="' . $this->getSite('url') . 'games/' . $game['url'] . '/inimigos/' . $this->url_slug($item['name']) . '/' . $item['id'] . '/" data-type="' . $cssClass . '">' . $item['name'] . '</a>, ';
                                }
                                echo substr($str_itens, 0, -2);
                            ?>
                        </div>
                    </div>
                    <?php }if(!empty($profile['steal_from'])){?>
                    <h3>
                        Roube de
                        <span class="subtitulo">Roube dos inimigos.</span>
                    </h3>
                    <div class="row">
                        <div class="col-md-12">
                        <?php
                                $str_itens = '';
                                foreach($profile['steal_from'] as $item){
                                    $cssClass = '';

                                    if($item['games_enemies_types_id'] == 2){
                                        $cssClass = 'boss';
                                    }
                                        
                                    $str_itens .= '<a href="' . $this->getSite('url') . 'games/' . $game['url'] . '/inimigos/' . $this->url_slug($item['name']) . '/' . $item['id'] . '/" data-type="' . $cssClass . '">' . $item['name'] . '</a>, ';
                                }
                                echo substr($str_itens, 0, -2);
                            ?>
                        </div>
                    </div>
                    <?php }if(!empty($profile['morph_from'])){?>
                    <h3>
                        Morph de
                        <span class="subtitulo">Morfe inimigos nesta arma.</span>
                    </h3>
                    <div class="row">
                        <div class="col-md-12">
                        <?php
                                $str_itens = '';
                                foreach($profile['morph_from'] as $item){
                                    $cssClass = '';

                                    if($item['games_enemies_types_id'] == 2){
                                        $cssClass = 'boss';
                                    }
                                        
                                    $str_itens .= '<a href="' . $this->getSite('url') . 'games/' . $game['url'] . '/inimigos/' . $this->url_slug($item['name']) . '/' . $item['id'] . '/" data-type="' . $cssClass . '">' . $item['name'] . '</a>, ';
                                }
                                echo substr($str_itens, 0, -2);
                            ?>
                        </div>
                    </div>
                    <?php }?>
                </section> 
            </aside>
        </div>
    </div>
</section>
<script>
    docReady(function() {
        //setup before functions

    });  


</script>
