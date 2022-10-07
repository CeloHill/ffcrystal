<section class="sec-principal corpo-conteudo">
    <div class="container">
        <div class="row">
            <section class="col-md-8 col-principal">
                <h3 class="margin-neutro">
                    <?= $profile['name'] ?>
                    <span class="subtitulo"></span>
                </h3>
                <div class="row">
                    <div class="col-md-12 text-format">
                        <img alt="<?= $profile['name'] ?>" class="float-right summon-profile" src="<?= $profile['img_profile_url'] ?>">
                        <?= $profile['description'] ?>
                        <?php foreach ($specialSkills as $sskill) { ?>
                            <div class="subtitulo-materia"><?= $sskill['title'] ?> (Habilidade especial)</div>
                            <?= $sskill['description'] ?>
                        <?php } ?>
                        <div class="subtitulo-materia">Onde Encontrar / Como obter</div>
                        <?= $profile['acquire'] ?>
                    </div>
                </div>
                <?php if (count($status) > 0) { ?>
                    <h3>
                        Level e Status
                        <span class="subtitulo">Status separados por <?=(empty($profile['level_label'])) ? 'Level' : $profile['level_label'] ?> de <?= $profile['name'] ?>.</span>
                    </h3>
                    <?php foreach ($status as $key =>$stat) { ?>
                    <div class="row" style="padding-left: 10px; padding-right:10px">
                            <div class="col-lg" style="padding: 0;">
                                <div class="container proto-table">
                                    <div class="bloco-tr row">
                                        <div class="bloco-td destaque col-lg">
                                            <?php if($key == 0) {?><div class="header"><?=(empty($profile['level_label'])) ? 'Level' : $profile['level_label'] ?></div><?php }?>
                                            <div class="conteudo <?=($key > 0) ? 'no-header' : ''?>">
                                                <?= $stat['level'] ?>
                                            </div>
                                        </div>
                                        <?php if(!empty($stat['hp'])){  ?>
                                        <div class="bloco-td col-lg">
                                            <?php if($key == 0) {?><div class="header">HP</div><?php }?>
                                            <div class="conteudo <?=($key > 0) ? 'no-header' : ''?>">
                                                <?= $stat['hp'] ?>
                                            </div>
                                        </div>
                                        <?php } if(!empty($stat['mp'])){?>
                                        <div class="bloco-td col-lg">
                                        <?php if($key == 0) {?><div class="header">MP</div><?php }?>
                                            <div class="conteudo <?=($key > 0) ? 'no-header' : ''?>">
                                                <?= $stat['mp'] ?>
                                            </div>
                                        </div>
                                        <?php } if(!empty($stat['str'])){?>
                                        <div class="bloco-td col-lg">
                                        <?php if($key == 0) {?><div class="header">Str</div><?php }?>
                                            <div class="conteudo <?=($key > 0) ? 'no-header' : ''?>">
                                                <?= $stat['str'] ?>
                                            </div>
                                        </div>
                                        <?php } if(!empty($stat['defense'])){?>
                                        <div class="bloco-td col-lg">
                                        <?php if($key == 0) {?><div class="header">Def</div><?php }?>
                                            <div class="conteudo <?=($key > 0) ? 'no-header' : ''?>">
                                                <?= $stat['defense'] ?>
                                            </div>
                                        </div>
                                        <?php } if(!empty($stat['magic'])){?>
                                        <div class="bloco-td col-lg">
                                        <?php if($key == 0) {?><div class="header">Mag</div><?php }?>
                                            <div class="conteudo <?=($key > 0) ? 'no-header' : ''?>">
                                                <?= $stat['magic'] ?>
                                            </div>
                                        </div>
                                        <?php } if(!empty($stat['magic_defense'])){?>
                                        <div class="bloco-td col-lg">
                                        <?php if($key == 0) {?><div class="header">Mag Def</div><?php }?>
                                            <div class="conteudo <?=($key > 0) ? 'no-header' : ''?>">
                                                <?= $stat['magic_defense'] ?>
                                            </div>
                                        </div>
                                        <?php } if(!empty($stat['agility'])){?>
                                        <div class="bloco-td col-lg">
                                        <?php if($key == 0) {?><div class="header">Agl</div><?php }?>
                                            <div class="conteudo <?=($key > 0) ? 'no-header' : ''?>">
                                                <?= $stat['agility'] ?>
                                            </div>
                                        </div>
                                        <?php } if(!empty($stat['luck'])){?>
                                        <div class="bloco-td col-lg">
                                        <?php if($key == 0) {?><div class="header">Lck</div><?php }?>
                                            <div class="conteudo <?=($key > 0) ? 'no-header' : ''?>">
                                                <?= $stat['luck'] ?>
                                            </div>
                                        </div>
                                        <?php } if(!empty($stat['evasion'])){?>
                                        <div class="bloco-td col-lg">
                                        <?php if($key == 0) {?><div class="header">Evd</div><?php }?>
                                            <div class="conteudo <?=($key > 0) ? 'no-header' : ''?>">
                                                <?= $stat['evasion'] ?>
                                            </div>
                                        </div>
                                        <?php } if(!empty($stat['accuracy'])){?>
                                        <div class="bloco-td col-lg">
                                        <?php if($key == 0) {?><div class="header">Acc</div><?php }?>
                                            <div class="conteudo <?=($key > 0) ? 'no-header' : ''?>">
                                                <?= $stat['accuracy'] ?>
                                            </div>
                                        </div>
                                        <?php }?>
                                    </div>
                                </div>
                            </div>
                        
                    </div>
                    <?php } ?>
                <?php }
                if (count($personagens) > 0) { ?>
                    <h3>
                        Compatibilidade de Summons
                        <span class="subtitulo">Nível de compatibilidade com personagens. Ordenado do mais compatível para o menos compatível.</span>
                    </h3>
                    <div class="row">
                        <div class="col-md-12 lista-galerias">
                            <div class="row">
                                <?php $c = 1;
                                foreach ($personagens as $personagem) { ?>
                                    <div class="col-lg col-md-3 col-3 compatibilidade-personagem">
                                        <div class="avatar">
                                            <a href="<?= $personagem['url'] ?>" title="<?= $personagem['name'] ?>">
                                                <img alt="<?= $personagem['name'] ?>" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="<?= $personagem['name'] ?>" src="<?= $personagem['img_mini_url'] ?>">
                                            </a>
                                        </div>
                                        <div class="bloco-barra-compatibilidade">
                                            <span data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="<b class='titulo'>Compatibilidade: </b><?= $personagem['compatibility'] ?>/1000" data-bs-html="true" class="barra-compabilidade">
                                                <span style="width: <?= ($personagem['compatibility'] / 10) ?>%"></span>
                                            </span>
                                        </div>
                                    </div>
                                <?php } ?>

                            </div>
                        </div>
                    </div>
                <?php }
                if (count($powers) > 0) { ?>
                    <h3>
                        Os mais poderosos
                        <span class="subtitulo">Saiba onde <?= $profile['name'] ?> se encontra na lista dos mais poderosos.</span>
                    </h3>
                    <div class="row">
                        <div class="col-md-12 lista-galerias">
                            <div class="row">
                                <?php $c = 1;
                                foreach ($powers as $power) { ?>
                                    <div class="col-12 os-mais-poderosos <?=(($power['id'] == $profile['id']) ? 'destaque' : '')?>">
                                        <div class="number">
                                            <?=$c?>º
                                        </div>
                                        <div class="avatar">
                                            <a href="<?= $power['url'] ?>" title="<?= $power['name'] ?>">
                                                <img alt="<?= $power['name'] ?>" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="<?= $power['name'] ?>" src="<?= $power['img_mini_url'] ?>">
                                            </a>
                                        </div>
                                        <div class="bar-holder">
                                            <div class="bloco-barra-compatibilidade">
                                                <span data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="<b class='titulo'>Poder Normal: </b><?= (round($power['power'] * 100 / $power['max'], 1)) ?>% / 100% <?php if(!empty($power['boost'])){?><br> <b class='titulo-red'>Boost Máx.: </b><?= round(((($power['power'] * 100) / $power['max'])*(explode('%', $power['boost'])[0]/100)), 1) ?>% / 100% <?php }?>" data-bs-html="true" class="barra-compabilidade">
                                                    <span style="width: <?= (($power['power'] * 100) / $power['max']) ?>%"></span>
                                                    <?php if(!empty($power['boost'])){ ?>
                                                    <span class="boost-power" style="width: <?= ((($power['power'] * 100) / $power['max'])*(explode('%', $power['boost'])[0]/100)) ?>%"></span>
                                                    <?php }?>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                <?php $c++;} ?>

                            </div>
                        </div>
                    </div>
                <?php }
                if (count($skills) > 0) { ?>
                    <h3>
                        Habilidades
                        <span class="subtitulo">Lista de habilidades do summon.</span>
                    </h3>
                    <div class="container proto-table">
                        <?php $c = 0;
                        foreach ($skills as $skill) { ?>
                            <div class="bloco-tr row primeira-linha">
                                <div class="bloco-td col titulo-principal">
                                    <?php if ($c == 0) { ?><div class="header ">Habilidade</div><?php } ?>
                                    <div class="conteudo titulo-principal <?php if ($c > 0) { ?>no-header<?php } ?>">
                                        <div class="conteudo-segundo">
                                            <a href="<?= $skill['url'] ?>"><?= $skill['title'] ?></a>
                                            <br>
                                            <span class="descricao"><?= $skill['description'] ?></span>
                                        </div>
                                    </div>
                                </div>
                                <?php if($profile['show_ap_skills_list']){?>
                                <div class="bloco-td col-lg-2">
                                    <?php if ($c == 0) { ?><div class="header">AP</div><?php } ?>
                                    <div class="conteudo <?php if ($c > 0) { ?>no-header<?php } ?>">
                                        <?= $skill['ap'] ?>
                                    </div>
                                </div>
                                <?php }?>
                            </div>
                        <?php $c++;
                        } ?>
                    </div>
                <?php } ?>
            </section>
            <aside class="col-lg-4">
                <section class="bloco-lateral text-format">
                    <h3>
                        Menu de Summons
                        <span class="subtitulo">Selecione um summon</span>
                    </h3>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="bloco-menu-personagens <?php if ($config['qtd_characters_per_line'] == 4) {
                                                                    echo 'x4';
                                                                } ?>">
                                <?php foreach ($menuLista as $miniatura) { ?>
                                    <span class="bloco-menu-personagem <?php if ($profile['id'] == $miniatura['id']) {
                                                                            echo 'selecionado';
                                                                        } ?>">
                                        <a href="<?= $miniatura['url'] ?>" title="<?= $miniatura['name'] ?>">
                                            <img src="<?= $miniatura['img_mini_url'] ?>" width="84" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="<?= $miniatura['name'] ?>" alt="<?= $miniatura['name'] ?>">
                                        </a>
                                    </span>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                    <?php if(!empty($profile['boost']) || !empty($profile['animation_time']) || !empty($profile['ap']) || !empty($profile['mp_original']) || !empty($profile['mp_relearned']) || !empty($itens) || !empty($armors) || !empty($weapons)){?>
                    <h3>
                        Informações & Status
                        <span class="subtitulo">Informações e status de <?= $profile['name'] ?>.</span>
                    </h3>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="container proto-table">
                                <div class="row">
                                    <div class="col-md-12">
                                        <?php $flagHeader = false; if(!empty($profile['ap']) || !empty($profile['mp_original']) || !empty($profile['mp_relearned'])){ ?>
                                        <div class="bloco-tr row primeira-linha">
                                            <?php if(!empty($profile['ap'])){ ?>
                                                <div class="bloco-td col ">
                                                    <div class="header">
                                                        AP 
                                                    </div>
                                                    <div class="conteudo ">
                                                        <?=$profile['ap']?> AP
                                                    </div>
                                                </div>
                                            <?php } if(!empty($profile['mp_original'])){ ?>
                                                <div class="bloco-td col">
                                                    <div class="header">
                                                        MP <?=(!empty($profile['mp_relearned']) ? 'Original' : '')?>
                                                    </div>
                                                    <div class="conteudo ">
                                                        <?=$profile['mp_original']?> MP
                                                    </div>
                                                </div>
                                            <?php } if(!empty($profile['mp_relearned'])){ ?>
                                                <div class="bloco-td col">
                                                    <div class="header">
                                                        MP 
                                                    </div>
                                                    <div class="conteudo ">
                                                        <?=$profile['mp_relearned']?> MP
                                                    </div>
                                                </div>
                                            <?php } ?>
                                        </div>
                                        <?php $flagHeader = true; } if(!empty($profile['boost']) || !empty($profile['animation_time'])){ ?>
                                        <div class="bloco-tr row <?php if(!$flagHeader){ echo 'primeira-linha'; }?>">
                                            <?php if(!empty($profile['boost'])){ ?>
                                                <div class="bloco-td col ">
                                                    <div class="header">
                                                        Boost de até
                                                    </div>
                                                    <div class="conteudo ">
                                                        <?=$profile['boost']?>
                                                    </div>
                                                </div>
                                            <?php } if(!empty($profile['animation_time'])){ ?>
                                                <div class="bloco-td col  ">
                                                    <div class="header">
                                                        Tempo de animação (seg.)
                                                    </div>
                                                    <div class="conteudo ">
                                                        <?=$profile['animation_time']?> segundos
                                                    </div>
                                                </div>
                                            <?php } ?>
                                        </div>
                                        <?php $flagHeader = true; } if(!empty($itens)){ ?>
                                        <div class="bloco-tr row  <?php if(!$flagHeader){ echo 'primeira-linha'; }?>">
                                            <div class="bloco-td col-md-12 col-12 ">
                                                <div class="header">
                                                    Ítens Necessários
                                                </div>
                                                <div class="conteudo ">
                                                    <?php $html = ''; foreach($itens as $item){
                                                        $html .= '<a href="' . $this->getSite('url') . 'games/' . $game['url'] . '/itens/' . $this->url_slug($item['title']) . '/' . $item['id'] . '/">' . $item['title'] . '</a>, ';
                                                    }
                                                    echo substr($html, 0, -2);
                                                    ?>
                                                </div>
                                            </div>
                                        </div>
                                        <?php $flagHeader = true; } if(!empty($weapons)){ ?>
                                        <div class="bloco-tr row <?php if(!$flagHeader){ echo 'primeira-linha'; }?> ">
                                            <div class="bloco-td col-md-12 col-12 ">
                                                <div class="header">
                                                    Armas Necessárias
                                                </div>
                                                <div class="conteudo ">
                                                    <?php $html = ''; foreach($weapons as $item){
                                                        $html .= '<a href="' . $this->getSite('url') . 'games/' . $game['url'] . '/armas/' . $this->url_slug($item['title']) . '/' . $item['id'] . '/">' . $item['title'] . '</a>, ';
                                                    }
                                                    echo substr($html, 0, -2);
                                                    ?>
                                                </div>
                                            </div>
                                        </div>
                                        <?php $flagHeader = true; } if(!empty($armors)){ ?>
                                        <div class="bloco-tr row <?php if(!$flagHeader){ echo 'primeira-linha'; }?> ">
                                            <div class="bloco-td col-md-12 col-12 ">
                                                <div class="header">
                                                    Equipamentos Necessários
                                                </div>
                                                <div class="conteudo ">
                                                    <?php $html = ''; foreach($armors as $item){
                                                        $html .= '<a href="' . $this->getSite('url') . 'games/' . $game['url'] . '/equipamentos/' . $this->url_slug($item['name']) . '/' . $item['id'] . '/">' . $item['name'] . '</a>, ';
                                                    }
                                                    echo substr($html, 0, -2);
                                                    ?>
                                                </div>
                                            </div>
                                        </div>
                                        <?php }?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php } if($dc !== null) {
                        foreach ($dc as $content) { ?>
                        <h3>
                            <?= $content['title'] ?>
                            <span class="subtitulo"><?= $content['subtitle'] ?></span>
                        </h3>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="bloco-conteudo-dinamico">
                                    <?= $this->TextToImage($content['content']) ?>
                                </div>
                            </div>
                        </div>
                    <?php }} ?>
                </section>
            </aside>
        </div>
    </div>
</section>
<script>
    docReady(function() {
        $('video').each(function(index, item) {
            $(item).on('canplaythrough', function() {
                // console.log(this.currentTime);
                var timer = $('#bloco_' + $(this).attr('id') + ' .timer');
                var timerBar = $('#bloco_' + $(this).attr('id') + ' .barra-timer span');
                var timerWrapper = document.querySelector('.barra-timer');
                this.addEventListener('timeupdate', function() {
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

                    let barLength = timerWrapper.clientWidth * (this.currentTime / this.duration);
                    // console.log('barLength', barLength);
                    $(timerBar).width(barLength + 'px');
                });
            }).on('ended', function() {
                $('#bloco_' + $(this).attr('id')).addClass('on');
            })
        });

        // new Glider(document.querySelector('.glider'), {
        //     slidesToShow: 5,
        //     slidesToScroll: 5,
        //     draggable: true,
        //     dots: '.dots',
        //     arrows: {
        //         prev: '.glider-prev',
        //         next: '.glider-next'
        //     }
        // }); 

    });

    document.addEventListener('DOMContentLoaded', function() {
        const ele = document.getElementById('lista-chars');
        ele.style.cursor = 'grab';

        let pos = {
            top: 0,
            left: 0,
            x: 0,
            y: 0
        };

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

    function playVideo(id, bloco) {

        var media = document.querySelector(id);

        if (media.paused) {
            media.play();
            $(bloco).removeClass('on');
        } else if (media.stop) {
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