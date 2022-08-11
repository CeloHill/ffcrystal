<?php
    function cssLinhaComparacao($attrChar, $attrJob)
    {
        $retorno               = '';
        $values['Muito Baixo'] = 0;
        $values['Baixo']       = 1;
        $values['Médio']       = 2;
        $values['Alto']        = 3;
        $values['Muito Alto']  = 4;

        if($values[$attrChar] > $values[$attrJob]){
            $retorno = 'red';
        }

        if($values[$attrChar] < $values[$attrJob]){
            $retorno = 'green';
        }

        return $retorno;
    }
?>
<section class="sec-principal corpo-conteudo">
    <div class="container">
        <div class="row">
            <section class="col-md-8 col-principal">
                <h3 class="margin-neutro">
                    <?=$personagem['title']?>
                    <span class="subtitulo"><?=$personagem['description']?></span>
                </h3>
                <div class="row">
                    <div class="col-md-12 text-format">
                        <img alt="<?=$personagem['title']?>" class="float-left" style="max-width: 200px;" src="<?=(isset($personagem['img_principal_url']) ? $personagem['img_principal_url'] : '')?>">
                        <!-- <?php if(!empty($personagem['description'])){?><div class="quote">"<?=$personagem['description']?>"</div><?php }?> -->
                        <div class="tabela-atributos">
                            <div class="in-table-title">Atributos Essenciais</div>
                            <div class="tr">
                                <div class="td main"><i class="bi bi-question-circle" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Capacidade de movimentação do job em campo."></i>Move</div>
                                <div class="td"><?=$personagem['move_rate']?></div>
                            </div>
                            <div class="tr">
                                <div class="td main"><i class="bi bi-question-circle" data-bs-toggle="tooltip" data-bs-placement="top"  data-bs-title="Capacidade de pulo do job em campo."></i>Jump</div>
                                <div class="td"><?=$personagem['jump_rate']?></div>
                            </div>
                            <div class="tr">
                                <div class="td main"><i class="bi bi-question-circle" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Velocidade."></i>Speed</div>
                                <div class="td"><?=$personagem['speed']?></div>
                            </div>
                            <div class="tr">
                                <div class="td main"><i class="bi bi-question-circle" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Evasão de ataques físicos."></i>C-EV Physical</div>
                                <div class="td"><?=$personagem['physical_evasion_rate']?>%</div>
                            </div>
                            <div class="tr">
                                <div class="td main"><i class="bi bi-question-circle" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Evasão de ataques mágicos."></i>C-EV Magic</div>
                                <div class="td"><?=$personagem['magical_evasion_rate']?>%</div>
                            </div>
                            <div class="tr">
                                <div class="td main"><i class="bi bi-question-circle" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Hit Points: Vida do job."></i>HP</div>
                                <div class="td"><?=$personagem['base_HP']?></div>
                            </div>
                            <div class="tr">
                                <div class="td main"><i class="bi bi-question-circle" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Magic Points: Capacidade mágica."></i>MP</div>
                                <div class="td"><?=$personagem['base_MP']?></div>
                            </div>
                            <div class="tr">
                                <div class="td main"><i class="bi bi-question-circle" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Poder de ataque físico."></i>Physical AT</div>
                                <div class="td"><?=$personagem['base_attack']?></div>
                            </div>
                            <div class="tr">
                                <div class="td main"><i class="bi bi-question-circle" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Poder de ataque mágico."></i>Magic AT</div>
                                <div class="td"><?=$personagem['base_magic']?></div>
                            </div>
                            <div class="tr original">
                                <div class="td main"><i class="bi bi-question-circle" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="JP (Job Points) necessários para masterizar este job no game original (PlayStation)."></i>Masteriza com</div>
                                <div class="td"><?=$personagem['jp_master']?> JP</div>
                            </div>
                            <div class="tr remaster">
                                <div class="td main"><i class="bi bi-question-circle" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="JP (Job Points) necessários para masterizar este job no remaster (PlayStation Portable - PSP)."></i>Masteriza com</div>
                                <div class="td"><?=$personagem['jp_master']?> JP</div>
                            </div>
                        </div>
                        <?=$personagem['body']?>
                    </div>
                    <div class="col-md-12">
                        <div class="proto-table container">
                            <div class="bloco-tr row">
                                <?php if(count($weaponsCategories) > 0){?>
                                <div class="bloco-td col-md-4">
                                    <div class="header">Armas</div>
                                    <div class="conteudo">
                                        <?php 
                                            $c = 1;
                                            $total = count($weaponsCategories);
                                            foreach($weaponsCategories as $item){ 
                                                echo $item['title'];
                                                if($c < $total){
                                                    echo ', ';
                                                }
                                                $c++;
                                            }
                                        ?>
                                    </div>
                                </div>
                                <?php }?>
                                <?php if(count($gearsCategories) > 0){?>
                                <div class="bloco-td col-md-4">
                                    <div class="header">Equipamentos</div>
                                    <div class="conteudo">
                                        <?php 
                                            $c = 1;
                                            $total = count($gearsCategories);
                                            foreach($gearsCategories as $item){ 
                                                echo $item['title'];
                                                if($c < $total){
                                                    echo ', ';
                                                }
                                                $c++;
                                            }
                                        ?>   
                                    </div>
                                </div>
                                <?php }?>
                                <?php if(count($skillsCategories) > 0){?>
                                <div class="bloco-td col-md-4">
                                    <div class="header">Habilidades</div>
                                    <div class="conteudo">
                                        <?php 
                                            $c = 1;
                                            $total = count($skillsCategories);
                                            foreach($skillsCategories as $item){ 
                                                echo $item['name'];
                                                if($c < $total){
                                                    echo ', ';
                                                }
                                                $c++;
                                            }
                                        ?>                                       
                                    </div>
                                </div>
                                <?php }?>
                            </div>
                        </div>
                    </div>
                </div>
                <h3>
                    Comparação de Atributos Essenciais
                    <span class="subtitulo">Compare os Jobs de <?=$personagem['title']?>.</span>
                </h3>
                <div class="row">
                    <div class="col-md-12">
                        <div class="status-comparar">
                            <div class="tabela-atributos">
                                <span class="portraits">
                                    <?php $i=0; foreach($portraits as $port){
                                        if($i < 3){
                                            echo '<img src="' . $port['port'] . '" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="' . $port['description'] . '" alt="' . $port['description'] . '">';
                                        }
                                        $i++;
                                    }?>
                                </span>
                                <div class="in-table-title"><?=$personagem['title']?></div>
                                <div class="tr">
                                    <div class="td main"><i class="bi bi-question-circle" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Capacidade de movimentação do job em campo."></i>Move</div>
                                    <div class="td" style="text-align: right;"><?=$personagem['move_rate']?></div>
                                </div>
                                <div class="tr">
                                    <div class="td main"><i class="bi bi-question-circle" data-bs-toggle="tooltip" data-bs-placement="top"  data-bs-title="Capacidade de pulo do job em campo."></i>Jump</div>
                                    <div class="td" style="text-align: right;"><?=$personagem['jump_rate']?></div>
                                </div>
                                <div class="tr">
                                    <div class="td main"><i class="bi bi-question-circle" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Velocidade."></i>Speed</div>
                                    <div class="td" style="text-align: right;"><?=$personagem['speed']?></div>
                                </div>
                                <div class="tr">
                                    <div class="td main"><i class="bi bi-question-circle" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Evasão de ataques físicos."></i>C-EV Physical</div>
                                    <div class="td" style="text-align: right;"><?=$personagem['physical_evasion_rate']?>%</div>
                                </div>
                                <div class="tr">
                                    <div class="td main"><i class="bi bi-question-circle" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Evasão de ataques mágicos."></i>C-EV Magic</div>
                                    <div class="td" style="text-align: right;"><?=$personagem['magical_evasion_rate']?>%</div>
                                </div>
                                <div class="tr">
                                    <div class="td main"><i class="bi bi-question-circle" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Hit Points: Vida do job."></i>HP</div>
                                    <div class="td" style="text-align: right;"><?=$personagem['base_HP']?></div>
                                </div>
                                <div class="tr">
                                    <div class="td main"><i class="bi bi-question-circle" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Magic Points: Capacidade mágica."></i>MP</div>
                                    <div class="td" style="text-align: right;"><?=$personagem['base_MP']?></div>
                                </div>
                                <div class="tr">
                                    <div class="td main"><i class="bi bi-question-circle" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Poder de ataque físico."></i>Physical AT</div>
                                    <div class="td" style="text-align: right;"><?=$personagem['base_attack']?></div>
                                </div>
                                <div class="tr">
                                    <div class="td main"><i class="bi bi-question-circle" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Poder de ataque mágico."></i>Magic AT</div>
                                    <div class="td" style="text-align: right;"><?=$personagem['base_magic']?></div>
                                </div>
                                <div class="tr original">
                                    <div class="td main"><i class="bi bi-question-circle" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="JP (Job Points) necessários para masterizar este job no game original (PlayStation)."></i>Masteriza com</div>
                                    <div class="td" style="text-align: right;"><?=$personagem['jp_master']?> JP</div>
                                </div>
                                <div class="tr remaster">
                                    <div class="td main"><i class="bi bi-question-circle" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="JP (Job Points) necessários para masterizar este job no remaster (PlayStation Portable - PSP)."></i>Masteriza com</div>
                                    <div class="td" style="text-align: right;"><?=$personagem['jp_master_remake']?> JP</div>
                                </div>
                            </div>
                            <div class="lista-atributos glider" id="lista-chars">
                                <?php foreach($miniaturas as $miniatura){ if($personagem['games_system_jobs_id'] !== $miniatura['id']){?>
                                <div class="tabela-atributos">
                                    <span class="portraits">
                                        <img src="<?=$miniatura['img_principal']?>" alt="<?=$miniatura['title']?>" data-bs-toggle="tooltip" data-bs-placement="top" title="" data-bs-original-title="">
                                    </span>
                                    <div class="in-table-title"><?=$miniatura['title']?></div>
                                    <div class="tr">
                                        <div class="td <?=($personagem['move_rate'] > $miniatura['move_rate'] ? 'red' : '')?> <?=($personagem['move_rate'] < $miniatura['move_rate'] ? 'green' : '')?>"><?=(!empty($miniatura['move_rate'])) ? $miniatura['move_rate']:'<span class="no-data">Sem dados</span>'?><i class="bi bi-arrow-up icone-up" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Atributo superior ao do <?=$personagem['title']?>"></i><i class="bi bi-arrow-down icone-down" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Atributo inferior ao do <?=$personagem['title']?>"></i></div>
                                    </div>
                                    <div class="tr">
                                        <div class="td <?=($personagem['jump_rate'] > $miniatura['jump_rate'] ? 'red' : '')?> <?=($personagem['jump_rate'] < $miniatura['jump_rate'] ? 'green' : '')?>"><?=(!empty($miniatura['jump_rate'])) ? $miniatura['jump_rate']:'<span class="no-data">Sem dados</span>'?><i class="bi bi-arrow-up icone-up" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Atributo superior ao do <?=$personagem['title']?>"></i><i class="bi bi-arrow-down icone-down" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Atributo inferior ao do <?=$personagem['title']?>"></i></div>
                                    </div>
                                    <div class="tr">
                                        <div class="td <?=($personagem['speed'] > $miniatura['speed'] ? 'red' : '')?> <?=($personagem['speed'] < $miniatura['speed'] ? 'green' : '')?>"><?=(!empty($miniatura['speed'])) ? $miniatura['speed']:'<span class="no-data">Sem dados</span>'?><i class="bi bi-arrow-up icone-up" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Atributo superior ao do <?=$personagem['title']?>"></i><i class="bi bi-arrow-down icone-down" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Atributo inferior ao do <?=$personagem['title']?>"></i></div>
                                    </div>
                                    <div class="tr">
                                        <div class="td <?=($personagem['physical_evasion_rate'] > $miniatura['physical_evasion_rate'] ? 'red' : '')?> <?=($personagem['physical_evasion_rate'] < $miniatura['physical_evasion_rate'] ? 'green' : '')?>"><?=(!empty($miniatura['physical_evasion_rate']) || $miniatura['physical_evasion_rate'] == 0) ? $miniatura['physical_evasion_rate'] . '%':'<span class="no-data">Sem dados</span>'?><i class="bi bi-arrow-up icone-up" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Atributo superior ao do <?=$personagem['title']?>"></i><i class="bi bi-arrow-down icone-down" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Atributo inferior ao do <?=$personagem['title']?>"></i></div>
                                    </div>
                                    <div class="tr">
                                        <div class="td <?=($personagem['magical_evasion_rate'] > $miniatura['magical_evasion_rate'] ? 'red' : '')?> <?=($personagem['magical_evasion_rate'] < $miniatura['magical_evasion_rate'] ? 'green' : '')?>"><?=(!empty($miniatura['magical_evasion_rate']) || $miniatura['magical_evasion_rate'] == 0) ? $miniatura['magical_evasion_rate'] . '%':'<span class="no-data">Sem dados</span>'?><i class="bi bi-arrow-up icone-up" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Atributo superior ao do <?=$personagem['title']?>"></i><i class="bi bi-arrow-down icone-down" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Atributo inferior ao do <?=$personagem['title']?>"></i></div>
                                    </div>
                                    <div class="tr">
                                        <div class="td <?=cssLinhaComparacao($personagem['base_HP'], $miniatura['base_HP'])?>"><?=(!empty($miniatura['base_HP'])) ? $miniatura['base_HP']:'<span class="no-data">Sem dados</span>'?><i class="bi bi-arrow-up icone-up" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Atributo superior ao do <?=$personagem['title']?>"></i><i class="bi bi-arrow-down icone-down" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Atributo inferior ao do <?=$personagem['title']?>"></i></div>
                                    </div>
                                    <div class="tr">
                                        <div class="td <?=cssLinhaComparacao($personagem['base_MP'], $miniatura['base_MP'])?>"><?=(!empty($miniatura['base_MP'])) ? $miniatura['base_MP']:'<span class="no-data">Sem dados</span>'?><i class="bi bi-arrow-up icone-up" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Atributo superior ao do <?=$personagem['title']?>"></i><i class="bi bi-arrow-down icone-down" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Atributo inferior ao do <?=$personagem['title']?>"></i></div>
                                    </div>
                                    <div class="tr">
                                        <div class="td <?=cssLinhaComparacao($personagem['base_attack'], $miniatura['base_attack'])?>"><?=(!empty($miniatura['base_attack'])) ? $miniatura['base_attack']:'<span class="no-data">Sem dados</span>'?><i class="bi bi-arrow-up icone-up" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Atributo superior ao do <?=$personagem['title']?>"></i><i class="bi bi-arrow-down icone-down" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Atributo inferior ao do <?=$personagem['title']?>"></i></div>
                                    </div>
                                    <div class="tr">
                                        <div class="td <?=cssLinhaComparacao($personagem['base_magic'], $miniatura['base_magic'])?>"><?=(!empty($miniatura['base_magic'])) ? $miniatura['base_magic']:'<span class="no-data">Sem dados</span>'?><i class="bi bi-arrow-up icone-up" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Atributo superior ao do <?=$personagem['title']?>"></i><i class="bi bi-arrow-down icone-down" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Atributo inferior ao do <?=$personagem['title']?>"></i></div>
                                    </div>
                                    <div class="tr original">
                                        <div class="td"><?=(!empty($miniatura['jp_master'])) ? $miniatura['jp_master'] . ' JP':'<span class="no-data">Sem dados</span>'?></div>
                                    </div>
                                    <div class="tr remaster">
                                        <div class="td"><?=(!empty($miniatura['jp_master_remake'])) ? $miniatura['jp_master_remake'] . ' JP':'<span class="no-data">Sem dados</span>'?></div>
                                    </div>
                                </div>
                                <?php }}?>
                            </div>
                            
                        </div>
                    </div>
                </div>
                <?php if(count($portraits) > 0 || count($sprites) > 0){?>
                <h3>
                    Sprites e ícones
                    <span class="subtitulo">Sprites e ícones in-game de <?=$personagem['title']?>.</span>
                </h3>
                <div class="row">
                    <div class="col-md-12">
                        <?php if(!empty($portraits)){?>
                            <span class="portraits">
                                <?php foreach($portraits as $port){
                                    echo '<img src="' . $port['port'] . '" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="' . $port['description'] . '" alt="' . $port['description'] . '">';
                                }?>
                            </span>
                        <?php }?>

                        <?php if(!empty($sprites)){?>
                            <span class="portraits">
                                <?php foreach($sprites as $port){
                                    echo '<img src="' . $port['port'] . '" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="' . $port['description'] . '" alt="' . $port['description'] . '">';
                                }?>
                            </span>
                        <?php }?>
                    </div>
                </div>
                <?php }if(count($skillsCategories) > 0){
                    foreach($skillsCategories as $skill){
                            $_skills    = $skillsController->buildList($game['url'], $game['id'], $skill['id'] + 0, null, $personagem['games_system_jobs_id']);
                            $skills     = $_skills['skills'];

                            $_skills2    = $skillsController->buildList($game['url'], $game['id'], 'NOT IN (11,12,13)', null, $personagem['games_system_jobs_id']);
                            $skills2     = $_skills2['skills'];?>
                <h3>
                    <?=$skill['name']?>
                    <span class="subtitulo">Habilidade usada por <?=$personagem['title']?>.</span>
                </h3>
                <div class="row">
                    <div class="col-md-12">
                        <div id="damnList">
                            <?php 
                            if($skill['id'] != 11 && $skill['id'] != 12 && $skill['id'] != 13){
                                foreach($skills2['list'] as $skill){?>
                            <div class="container proto-table">
                                <?=$this->damnTable($skill, $config, 'json_skills_list', $game['url']); ?>
                            </div>
                            <div class="divisor-line"></div>
                            <?php }}else{?>
                            <?php foreach($skills['list'] as $skill){?>
                            <div class="container proto-table">
                                <?=$this->damnTable($skill, $config, 'json_skills_list', $game['url']); ?>
                            </div>
                            <div class="divisor-line"></div>
                            <?php }}?>
                        </div>
                    </div>
                </div>
                <?php }}?>
            </section>
            <aside class="col-lg-4 col-12">
                <section class="bloco-lateral text-format">
                    <h3>
                        Menu de Jobs
                        <span class="subtitulo">Selecione um job</span>
                    </h3>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="bloco-menu-personagens xUnlimited">
                                <?php foreach($miniaturas as $miniatura){?>
                                    <span class="bloco-menu-personagem <?php if($personagem['games_system_jobs_id'] == $miniatura['id']){echo 'selecionado';} ?>">
                                        <a href="<?=$miniatura['url_char']?>" title="<?=$miniatura['title']?>">
                                            <img src="<?=$miniatura['img_principal']?>" width="84" data-bs-toggle="tooltip" data-bs-placement="bottom" data-min-game="<?=$miniatura['games_id']?>" data-bs-title="<?=($miniatura['games_id'] == $game['id']) ? $miniatura['title'] : $miniatura['title'] . ' (' . $miniatura['game'] . ')' ?>" alt="<?=($miniatura['games_id'] == $game['id']) ? $miniatura['title'] : $miniatura['title'] . ' (' . $miniatura['game'] . ')' ?>">
                                        </a>
                                    </span>
                                <?php }?>
                            </div>
                        </div>
                    </div>
                    <?php foreach($dc as $content){?>
                        <h3>
                            <?=$content['title']?>
                            <span class="subtitulo"><?=$content['subtitle']?></span>
                        </h3>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="bloco-conteudo-dinamico">
                                    <?=$this->TextToImage($content['content'])?>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </section>   
            </aside>
        </div>
    </div>
</section>
<script>
    docReady(function() {  
        $('video').each(function(index, item){
            $(item).on('canplaythrough', function(){
                // console.log(this.currentTime);
                var timer        = $('#bloco_' + $(this).attr('id') + ' .timer');
                var timerBar     = $('#bloco_' + $(this).attr('id') + ' .barra-timer span');
                var timerWrapper = document.querySelector('.barra-timer');
                this.addEventListener('timeupdate', function(){
                    let minutes = Math.floor(this.currentTime / 60);
                    let seconds = Math.floor(this.currentTime - minutes * 60);
                    let minuteValue;
                    let secondValue;

                    if (minutes < 10) {
                        minuteValue = '0' + minutes;
                    } else {
                        minuteValue = minutes;
                    }

                    if (seconds < 10) {
                        secondValue = '0' + seconds;
                    } else {
                        secondValue = seconds;
                    }

                    let mediaTime = minuteValue + ':' + secondValue;
                    $(timer).html(mediaTime);
                    
                    let barLength = timerWrapper.clientWidth * (this.currentTime/this.duration);
                    // console.log('barLength', barLength);
                    $(timerBar).width(barLength + 'px');
                });
            }).on('ended', function(){
                $('#bloco_' + $(this).attr('id')).addClass('on');
            })
        });

        new Glider(document.querySelector('.glider'), {
            slidesToShow: 4,
            slidesToScroll: 5,
            draggable: true,
            dots: '.dots',
            arrows: {
                prev: '.glider-prev',
                next: '.glider-next'
            }
        }); 
       
    });  

    document.addEventListener('DOMContentLoaded', function() {
        const ele = document.getElementById('lista-chars');
        ele.style.cursor = 'grab';

        let pos = { top: 0, left: 0, x: 0, y: 0 };

        const mouseDownHandler = function(e) {
            ele.style.cursor = 'grabbing';
            ele.style.userSelect = 'none';

            pos = {
                left: ele.scrollLeft,
                top: ele.scrollTop,
                // Get the current mouse position
                x: e.clientX,
                y: e.clientY,
            };

            document.addEventListener('mousemove', mouseMoveHandler);
            document.addEventListener('mouseup', mouseUpHandler);
        };

        const mouseMoveHandler = function(e) {
            // How far the mouse has been moved
            const dx = e.clientX - pos.x;
            const dy = e.clientY - pos.y;

            // Scroll the element
            ele.scrollTop = pos.top - dy;
            ele.scrollLeft = pos.left - dx;
        };

        const mouseUpHandler = function() {
            ele.style.cursor = 'grab';
            ele.style.removeProperty('user-select');

            document.removeEventListener('mousemove', mouseMoveHandler);
            document.removeEventListener('mouseup', mouseUpHandler);
        };

        // Attach the handler
        ele.addEventListener('mousedown', mouseDownHandler);
    });

    function playVideo(id, bloco){

        var media    = document.querySelector(id);
        
        if(media.paused) {
            media.play();
            $(bloco).removeClass('on');
        } else if(media.stop) {
            $(bloco).addClass('on');
        } else {
            media.pause();
            $(bloco).addClass('on');
        }
    }
</script>
<script>

    // $(".js-range-slider").ionRangeSlider({
    //     min: 0,
    //     max: 10,
    //     from: {USUARIO_GAME_NOTA_JS},
    //     to: 10,
    //     grid: true,
    //     step: 1,
    //     hide_min_max:true,
    //     force_edges:true,
    //     disable:{REV_USU_BLOQUEIA},
    //     onStart: function(data){
    //         $(data.slider).addClass('slider-rev-cor-{USUARIO_GAME_NOTA_JS}');
    //     },
    //     onChange: function (data) {
    //         var $inp = $(this);
    //         $('#nota-slider').html( $('.js-range-slider').val() );

    //         $(data.slider).removeClass('slider-rev-cor-0').val();
    //         $(data.slider).removeClass('slider-rev-cor-1').val();
    //         $(data.slider).removeClass('slider-rev-cor-2').val();
    //         $(data.slider).removeClass('slider-rev-cor-3').val();
    //         $(data.slider).removeClass('slider-rev-cor-4').val();
    //         $(data.slider).removeClass('slider-rev-cor-5').val();
    //         $(data.slider).removeClass('slider-rev-cor-6').val();
    //         $(data.slider).removeClass('slider-rev-cor-7').val();
    //         $(data.slider).removeClass('slider-rev-cor-8').val();
    //         $(data.slider).removeClass('slider-rev-cor-9').val();
    //         $(data.slider).removeClass('slider-rev-cor-10').val();
    //         $(data.slider).addClass('slider-rev-cor-' + $('.js-range-slider').val());
    //     },
    //     onFinish: function (data) {
    //         $.ajax({
    //             type: 'POST',
    //             url: site_url() + 'controller/games/site_game_usuario_nota.php',
    //             data: 'game={GAME_ID}&nota=' + $('.js-range-slider').val(),
    //             dataType: 'json',
    //             success: function(retorno){
    //                 oNota = retorno;
    //             }
    //         });
    //     }
    // });
</script>
