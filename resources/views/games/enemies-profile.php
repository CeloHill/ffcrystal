<section class="sec-principal corpo-conteudo">
    <div class="container">
        <div class="row">
            <section class="col-md-8 col-principal">
                <h3 class="margin-neutro">
                    <?=$profile['name']?>
                    <span class="subtitulo">Inimigo em <?=$game['title']?> </span>
                </h3>
                <div class="row">
                    <div class="col-md-3" style="text-align: center;">
                        <?php if(isset($profile['url_image'])){?>
                            <img src="<?=$profile['url_image']?>" class="img-block-profile" alt="<?=$profile['name']?>">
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
                            <?php if(!empty($profile['level']) || !empty($profile['exp'])){?>
                            <div class="line row">
                                <div class="col-md-6" style="text-align: center;">
                                    <div class="header">Level</div>
                                    <div class="info"><?=$profile['level'];?></div>
                                </div>
                                <div class="col-md-6" style="text-align: center;">
                                    <div class="header">Exp</div>
                                    <div class="info"><?=$profile['exp'];?></div>
                                </div>
                            </div>
                            <?php } if(!empty($profile['ap']) || !empty($profile['gil'])){?>
                            <div class="line row">
                                <div class="col-md-6" style="text-align: center;">
                                    <div class="header">AP</div>
                                    <div class="info"><?=$profile['ap'];?></div>
                                </div>
                                <div class="col-md-6" style="text-align: center;">
                                    <div class="header">Gil</div>
                                    <div class="info"><?=$profile['gil'];?></div>
                                </div>
                            </div>
                            <?php } if(!empty($profile['hp']) || !empty($profile['mp'])){?>
                            <div class="line row">
                                <div class="col-md-6" style="text-align: center;">
                                    <div class="header">HP</div>
                                    <div class="info"><?=$profile['hp'];?></div>
                                </div>
                                <div class="col-md-6" style="text-align: center;">
                                    <div class="header">MP</div>
                                    <div class="info"><?=$profile['mp'];?></div>
                                </div>
                            </div>
                            <?php } if(!empty($profile['dexterity']) || !empty($profile['luck'])){?>
                            <div class="line row">
                                <div class="col-md-6" style="text-align: center;">
                                    <div class="header">Destreza</div>
                                    <div class="info"><?=$profile['dexterity'];?></div>
                                </div>
                                <div class="col-md-6" style="text-align: center;">
                                    <div class="header">Sorte</div>
                                    <div class="info"><?=$profile['luck'];?></div>
                                </div>
                            </div>
                            <?php } if(!empty($profile['attack']) || !empty($profile['magic_attack'])){?>
                            <div class="line row">
                                <div class="col-md-6" style="text-align: center;">
                                    <div class="header">Ataque</div>
                                    <div class="info"><?=$profile['attack'];?></div>
                                </div>
                                <div class="col-md-6" style="text-align: center;">
                                    <div class="header">Ataque Mágico</div>
                                    <div class="info"><?=$profile['magic_attack'];?></div>
                                </div>
                            </div>
                            <?php } if(!empty($profile['defense']) || !empty($profile['magic_defense'])){?>
                            <div class="line row">
                                <div class="col-md-6" style="text-align: center;">
                                    <div class="header">Defesa</div>
                                    <div class="info"><?=$profile['defense'];?></div>
                                </div>
                                <div class="col-md-6" style="text-align: center;">
                                    <div class="header">Defesa Mágica</div>
                                    <div class="info"><?=$profile['magic_defense'];?></div>
                                </div>
                            </div>
                            <?php } if(!empty($profile['percentual_defense'])){?>
                            <div class="line">
                                <div class="header">Defesa%</div>
                                <div class="info"><?=$profile['percentual_defense']?></div>
                            </div>
                            <?php } if(!empty($profile['attacks'])){?>
                            <div class="line">
                                <div class="header">Ataques</div>
                                <div class="info"><?=$profile['attacks']?></div>
                            </div>
                            <?php } if(!empty($profile['vulnerable'])){?>
                            <div class="line">
                                <div class="header">Vulnerabilidades</div>
                                <div class="info"><?=$profile['vulnerable']?></div>
                            </div>
                            <?php } if(!empty($profile['imune'])){?>
                            <div class="line">
                                <div class="header">Imune</div>
                                <div class="info"><?=$profile['imune']?></div>
                            </div>
                            <?php } if(!empty($profile['block'])){?>
                            <div class="line">
                                <div class="header">Bloqueio</div>
                                <div class="info"><?=$profile['block']?></div>
                            </div>
                            <?php } if(!empty($profile['absorbs'])){?>
                            <div class="line">
                                <div class="header">Absorção</div>
                                <div class="info"><?=$profile['absorbs']?></div>
                            </div>
                            <?php } if(!empty($profile['resist'])){?>
                            <div class="line">
                                <div class="header">Resistência</div>
                                <div class="info"><?=$profile['resist']?></div>
                            </div>
                            <?php }if(!empty($profile['defense_percent'])){?>
                            <div class="line">
                                <div class="header">Defesa%</div>
                                <div class="info"><?=$profile['defense_percent']?>%</div>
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
                            <?php } if(isset($profile['magics_list']) && count($profile['magics_list']) > 0){?>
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
                            <?php }if(count($profile['find_locations']) > 0){?>
                            <div class="line">
                                <div class="header">Onde Encontrar</div>
                                <div class="info">
                                    <?php
                                        $str_locais = '';
                                        foreach($profile['find_locations'] as $location){
                                            $str_locais .= '<a href="' . $this->getSite('url') . 'games/' . $game['url'] . '/locais/' . $this->url_slug($location['title']) . '/' . $location['id'] . '/" data-crystal-id="' . $location['id'] . '" data-crystal-type="local">' . $location['title'] . '</a>, ';
                                        }
                                        echo substr($str_locais, 0, -2);
                                    ?>
                                </div>
                            </div>
                            <?php } if(isset($profile['buy_locations']) && (!empty($profile['purchase_note']) || count($profile['buy_locations']) > 0)){?>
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
                    <?php if(!empty($profile['itens_drop'])){?>
                    <h3>
                        Drops
                        <span class="subtitulo">Itens dropados pelo inimigo.</span>
                    </h3>
                    <div class="row">
                        <div class="col-md-12">
                            <?php
                                $str_itens = '';
                                foreach($profile['itens_drop'] as $key => $lists){
                                    $cssClass = '';
                                    foreach($lists as $item){
                                        $str_itens .= '<a data-type="' . $key . '" href="' . $item['url'] . '">' . $item['title'] . '</a>, ';
                                    }
                                }
                                echo substr($str_itens, 0, -2);
                            ?>
                        </div>
                    </div>
                    <?php }if(!empty($profile['itens_steal'])){?>
                    <h3>
                        Roube 
                        <span class="subtitulo">Itens que podem ser roubados do inimigo.</span>
                    </h3>
                    <div class="row">
                        <div class="col-md-12">
                        <?php
                                $str_itens = '';
                                foreach($profile['itens_steal'] as $key => $lists){
                                    $cssClass = '';
                                    foreach($lists as $item){
                                        $str_itens .= '<a data-type="' . $key . '" href="' . $item['url'] . '">' . $item['title'] . '</a>, ';
                                    }
                                }
                                echo substr($str_itens, 0, -2);
                            ?>
                        </div>
                    </div>
                    <?php }if(!empty($profile['itens_morph'])){?>
                    <h3>
                        Morph
                        <span class="subtitulo">Morfe o inimigo em item.</span>
                    </h3>
                    <div class="row">
                        <div class="col-md-12">
                        <?php
                                $str_itens = '';
                                foreach($profile['itens_morph'] as $key => $lists){
                                    $cssClass = '';
                                    foreach($lists as $item){
                                        $str_itens .= '<a data-type="' . $key . '" href="' . $item['url'] . '">' . $item['title'] . '</a>, ';
                                    }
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
