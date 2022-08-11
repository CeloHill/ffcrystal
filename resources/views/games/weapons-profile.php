<section class="sec-principal corpo-conteudo">
    <div class="container">
        <div class="row">
            <section class="col-md-8 col-principal">
                <h3 class="margin-neutro">
                    <?=$profile['title']?>
                    <span class="subtitulo">Arma de <?=$game['title']?> </span>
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
                        <?=$profile['profile']?>
                        
                        <div class="bloco-lat-conteudo info-table" id="sinopse-game">
                            <div class="line">
                                <div class="header">Preço</div>
                                <div class="info"><?=$profile['price'] . ' ' . $config['currency'];?></div>
                            </div>
                            <div class="line">
                                <div class="header">Ataque</div>
                                <div class="info"><?=$profile['attack']?></div>
                            </div>
                            <?php if(!empty($profile['attack_percent'])){?>
                            <div class="line">
                                <div class="header">Ataque%</div>
                                <div class="info"><?=$profile['attack_percent']?>%</div>
                            </div>
                            <?php } if(!empty($profile['growth'])){?>
                            <div class="line">
                                <div class="header">Crescimento</div>
                                <div class="info"><?=$profile['growth']?></div>
                            </div>
                            <?php } if(!empty($profile['status_bonus'])){?>
                            <div class="line">
                                <div class="header">Status extra</div>
                                <div class="info"><?=$profile['status_bonus']?></div>
                            </div>
                            <?php } if(!empty($profile['add_status'])){?>
                            <div class="line">
                                <div class="header">Status de ataque</div>
                                <div class="info"><?=$profile['add_status']?></div>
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
                                                $str_itens .= '<img class="icone-skill" data-bs-toggle="tooltip" data-bs-placement="top"  data-bs-html="true" data-bs-title="<b class=titulo >' . $item['category'] . ':</b> ' . $item['title'] . '" src="' . $item['url_icon'] . '">';
                                            }
                                            $str_itens .= $item['title'] . '</a>, ';

                                        }
                                        
                                        echo substr($str_itens, 0, -2);
                                    ?>
                                </div>
                            </div>
                            <?php } if(count($profile['itens_required']) > 0){?>
                            <div class="line">
                                <div class="header">Itens Necessários</div>
                                <div class="info">
                                    <?php
                                        $str_locais = '';
                                        foreach($profile['itens_required'] as $location){
                                            $str_locais .= '<a href="' . $this->getSite('url') . 'games/' . $game['url'] . '/itens/' . $this->url_slug($location['title']) . '/' . $location['id'] . '/">' . $location['title'] . '</a>, ';
                                        }
                                        echo substr($str_locais, 0, -2);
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
                                            echo '<img alt="Materia Slots" src="' . $this->getSite('url') . 'resources/images/lista-materia-' . $slot . '.png" style="margin-right:3px;float: left;margin-top: 2px;">';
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
                                            $str_locais .= '<a href="' . $this->getSite('url') . 'games/' . $game['url'] . '/locais/' . $this->url_slug($location['title']) . '/' . $location['id'] . '" data-crystal-id="' . $location['id'] . '" data-crystal-type="local">' . $location['title'] . '</a>, ';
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
                    <h3>
                        Compatibilidade
                        <span class="subtitulo">Personagens que podem usar esta arma.</span>
                    </h3>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="compabilidade-box">
                                <?php foreach($compatibilidade as $miniatura){?>
                                    <span class="bloco-menu-personagem">
                                        <a href="<?=$miniatura['url_char']?>" title="<?=$miniatura['name']?>">
                                            <img src="<?=$miniatura['img_mini_url']?>" width="84" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="<?=$miniatura['name']?>" alt="<?=$miniatura['name']?>">
                                        </a>
                                    </span>
                                <?php }?>                        
                            </div>
                        </div>
                    </div>
                    <?php if(!empty($profile['enemy_drop'])){?>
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
                                        
                                    $str_itens .= '<a href="' . $this->getSite('url') . 'games/' . $game['url'] . '/inimigos/' . $this->url_slug($item['name']) . '/' . $item['id'] . '" data-type="' . $cssClass . '">' . $item['name'] . '</a>, ';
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
                                        
                                    $str_itens .= '<a href="' . $this->getSite('url') . 'games/' . $game['url'] . '/inimigos/' . $this->url_slug($item['name']) . '/' . $item['id'] . '" data-type="' . $cssClass . '">' . $item['name'] . '</a>, ';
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
                                        
                                    $str_itens .= '<a href="' . $this->getSite('url') . 'games/' . $game['url'] . '/inimigos/' . $this->url_slug($item['name']) . '/' . $item['id'] . '" data-type="' . $cssClass . '">' . $item['name'] . '</a>, ';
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
