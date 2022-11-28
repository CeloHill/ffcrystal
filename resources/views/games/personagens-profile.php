<section class="sec-principal corpo-conteudo">
    <div class="container">
        <div class="row">
            <section class="col-md-8 col-principal">
                <h3 class="margin-neutro">
                    <?=$personagem['name']?>
                    <span class="info-block">
                        <span class="char-type"><?=$personagem['char_type']?></span>
                        <span class="designer">Character Design by <?=$personagem['designer']?></span>
                    </span>
                </h3>
                <div class="row">
                    <div class="col-md-12 text-format">
                        <img alt="<?=$personagem['name']?>" class="float-left" src="<?=(isset($personagem['img_principal_url']) ? $personagem['img_principal_url'] : '')?>">
                        <?php if(!empty($personagem['quote'])){?><div class="quote">"<?=$personagem['quote']?>" <div style="font-size: 18px;">- <?=$personagem['name']?></div></div><?php }?>
                        <?=$personagem['biography']?>
                    </div>
                    <div class="col-md-12">
                        <div class="proto-table container">
                            <div class="bloco-tr row">
                                <?php if(!empty($personagem['games_system_jobs_id'])){?>
                                <div class="bloco-td col-md-4">
                                    <div class="header">Job Inicial</div>
                                    <div class="conteudo"><a href="<?=$this->getSite('url') . 'games/' . $game['url'] . '/jobs/' . $this->url_slug($personagem['cJob']) . '/' . $personagem['games_system_jobs_id'] . '/'?>"><?=$personagem['cJob']?></a></div>
                                </div>
                                <?php }?>
                                <?php if(!empty($personagem['games_characters_jobs_id'])){?>
                                <div class="bloco-td col-md-4">
                                    <div class="header">Profissão</div>
                                    <div class="conteudo"><?=$personagem['job']?></div>
                                </div>
                                <?php }?>
                                <?php if(!empty($personagem['age'])){?>
                                <div class="bloco-td col-md-4">
                                    <div class="header">Idade</div>
                                    <div class="conteudo"><?=$personagem['age']?> anos</div>
                                </div>
                                <?php }?>
                                <?php if(!empty($personagem['birthdate'])){?>
                                <div class="bloco-td col-md-4">
                                    <div class="header">Nascimento</div>
                                    <div class="conteudo"><?=$personagem['birthdate']?></div>
                                </div>
                                <?php }?>
                                <?php if(!empty($personagem['games_weapons_categories_id'])){?>
                                <div class="bloco-td col-md-4">
                                    <div class="header">Armas</div>
                                    <div class="conteudo"><?=$personagem['weapon_type']?></div>
                                </div>
                                <?php }?>
                                <?php if(!empty($personagem['blood'])){?>
                                <div class="bloco-td col-md-4">
                                    <div class="header">Tipo Sanguíneo</div>
                                    <div class="conteudo"><?=$personagem['blood']?></div>
                                </div>
                                <?php }?>
                                <?php if(!empty($personagem['height'])){?>
                                <div class="bloco-td col-md-4">
                                    <div class="header">Altura</div>
                                    <div class="conteudo"><?=($personagem['height'] / 100)?>m</div>
                                </div>
                                <?php }?>
                                <?php if(!empty($personagem['weight'])){?>
                                <div class="bloco-td col-md-4">
                                    <div class="header">Peso</div>
                                    <div class="conteudo"><?=$personagem['weight']?>kg</div>
                                </div>
                                <?php }?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php if(count($portraits) > 0 || count($sprites) > 0){?>
                <h3>
                    Sprites e ícones
                    <span class="subtitulo">Sprites e ícones in-game de <?=$personagem['name']?>.</span>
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
                <?php } if(count($miniaturas) > 0 && $personagem['height'] > 0){?>
                <h3>
                    Comparação de Altura
                    <span class="subtitulo">Altura de <?=$personagem['name']?></span>
                </h3>
                <div class="row">
                    <div class="col-md-12">
                        <div class="altura-comparar">
                            <div class="char char-principal" style="height:<?=$personagem['height']*2?>px">
                                <span class="metros"><?=($personagem['height'] / 100)?>m</span>
                                <img class="silhouette" src="<?=$this->getSite('url')?>resources/images/sample-si-principal.png" data-bs-toggle="tooltip" data-bs-placement="top" alt="<?=$personagem['name']?>" data-bs-title="<?=$personagem['name']?>">
                                <img class="avatar-char" alt="<?=$personagem['name']?>" src="<?=(isset($personagem['img_mini_url'])) ? $personagem['img_mini_url'] : '' ?>" width="84">
                            </div>
                            <div class="lista-chars glider" id="lista-chars">
                                <?php foreach($miniaturas as $miniatura){ if($personagem['id'] !== $miniatura['id'] && $miniatura['height'] > 0){?>
                                    <div class="glider-el">
                                        <div class="char" style="height:<?=$miniatura['height']*2?>px"  width="84" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="<?=$miniatura['name']?>">
                                            <span class="metros"><?=($miniatura['height'] / 100)?>m</span>
                                            <img class="silhouette" alt="<?=$personagem['name']?>" src="<?=$this->getSite('url')?>resources/images/sample-si.png">
                                            <img class="avatar-char" alt="<?=$personagem['name']?>" src="<?=$miniatura['img_principal']?>">
                                        </div>
                                    </div>
                                <?php }}?>
                            </div>
                            <div class="lines" style="height:50px">
                                <span class="metros">0,25m</span>
                            </div>
                            <div class="lines" style="height:100px">
                                <span class="metros">0,50m</span>
                            </div>
                            <div class="lines" style="height:150px">
                                <span class="metros">0,75m</span>
                            </div>
                            <div class="lines" style="height:200px">
                                <span class="metros">1,00m</span>
                            </div>
                            <div class="lines" style="height:250px">
                                <span class="metros">1,25m</span>
                            </div>
                            <div class="lines" style="height:300px">
                                <span class="metros">1,50m</span>
                            </div>
                            <div class="lines" style="height:350px">
                                <span class="metros">1,75m</span>
                            </div>
                            <div class="lines" style="height:400px">
                                <span class="metros">2,00m</span>
                            </div>
                            <div class="lines" style="height:450px">
                                <span class="metros">2,25m</span>
                            </div>
                        </div>
                    </div>
                </div>
                <?php }if(count($summons) > 0){?>
                <h3>
                    Compatibilidade de Summons
                    <span class="subtitulo">Compatibilidade de <?=$personagem['name']?> com os summons</span>
                </h3>
                <div class="row">
                    <div class="col-md-12 lista-galerias">
                        <div class="row">
                            <?php $c=1; foreach($summons as $summon){?>
                            <div class="col compatibilidade-personagem">
                                <div class="avatar">
                                    <a href="<?=$summon['url']?>" title="<?=$summon['name']?>">
                                        <img alt="<?=$summon['name']?>" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="<?=$summon['name']?>" src="<?=$summon['img_mini_full_url']?>">
                                    </a>
                                </div>
                                <div class="bloco-barra-compatibilidade">
                                    <span data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="<b class='titulo'>Compatibilidade: </b><?=$summon['compatibility']?>/1000" data-bs-html="true" class="barra-compabilidade">
                                        <span style="width: <?=($summon['compatibility']/10)?>%"></span>
                                    </span>
                                </div>
                            </div>
                            <?php if($c == 8){?>
                                <div class="w-100"></div>                
                            <?php }$c++;}?>                   
                            
                        </div>                        
                    </div>
                </div>
                <?php }if(count($weapons) > 0){?>
                <h3>
                    Armas
                    <span class="subtitulo">Armas de <?=$personagem['name']?></span>
                </h3>
                <div class="row">
                    <div class="col-md-12">
                        <?php foreach($weapons as $weapon){?>
                            <div class="container proto-table">
                                <?=$this->damnTable($weapon, $config, 'json_weapons_list', $game['url']); ?>
                            </div>
                            <div class="divisor-line"></div>
                        <?php }?>
                    </div>
                </div>
                <?php }if(count($imagens) > 0){?>
                <h3>
                    Galeria de Imagens
                    <span class="subtitulo"><i>Imagens relacionadas a <?=$personagem['name']?></i></span>
                </h3>
                <div class="row">
                    <div class="col-md-12 lista-galerias">
                        <div class="row">
                            <?php foreach($imagens as $imagem){?>
                                <figure class="col-lg-4 col-6">
                                    <a title="Galeria Image" href="<?=$imagem['img_url_full']?>" rel="shadowbox" id="<?=$imagem['id']?>">
                                        <img src="<?=$this->miniatura($imagem['id'], 250, 140);?>" alt="<?=$imagem['description']?>">
                                        <?php if(!empty($imagem['description'])){?>
                                            <figcaption><?=$imagem['description']?></figcaption>
                                        <?php }?>
                                    </a>
                                </figure>                         
                            <?php }?>
                        </div>
                    </div>
                </div>
                <?php }?>
            </section>
            <aside class="col-lg-4 col-12">
                <section class="bloco-lateral text-format">
                    <h3>
                        Menu de Personagens
                        <span class="subtitulo">Selecione um personagem</span>
                    </h3>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="bloco-menu-personagens <?php if($config['qtd_characters_per_line'] == 99){
                                    echo 'xUnlimited';
                                }elseif($config['qtd_characters_per_line'] == 1){
                                    echo 'x1';
                                }elseif($config['qtd_characters_per_line'] == 2){
                                    echo 'x2';
                                }elseif($config['qtd_characters_per_line'] == 3){
                                    echo 'x3';
                                }elseif($config['qtd_characters_per_line'] == 4){
                                    echo 'x4';
                                }?>">
                                <?php foreach($miniaturas as $miniatura){?>
                                    <span class="bloco-menu-personagem <?php if($personagem['id'] == $miniatura['id']){echo 'selecionado';} ?>">
                                        <a href="<?=$miniatura['url_char']?>" title="<?=$miniatura['name']?>">
                                            <img src="<?=$miniatura['img_principal']?>" width="84" data-bs-toggle="tooltip" data-bs-placement="bottom" data-min-game1="<?=$miniatura['gId']?>" data-min-game="<?=$miniatura['games_id']?>" alt="<?=($miniatura['games_id'] == $game['id']) ? $miniatura['name'] : $miniatura['name'] . ' (' . $miniatura['game'] . ')' ?>" data-bs-title="<?=($miniatura['games_id'] == $game['id']) ? $miniatura['name'] : $miniatura['name'] . ' (' . $miniatura['game'] . ')' ?>">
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
                    <?php } if(count($skills) > 0){?>  
                    <h3>
                        <?=$config['skills_name']?>
                        <span class="subtitulo"><?=$config['skills_name']?> de <?=$personagem['name']?></span>
                    </h3>
                    <div class="row">
                        <div class="col-md-12">
                            <?php $c=0; foreach($skills as $skill){ $c++;?>
                            <div class="bloco-menu-habilidades">
                                <div class="titulo">
                                    <div class="titulo_nome"><?=$skill['title']?></div>
                                    <?php if($skill['ap'] > 0){?><div class="titulo_ap"><?=$skill['ap']?> AP</div><?php }?>
                                    <?php if($skill['atb_cost'] > 0){?><div class="titulo_ap"><?=$skill['atb_cost']?> ATB</div><?php }?>
                                    <?php if($skill['mp'] > 0){?><div class="titulo_mp"><?=$skill['mp']?> MP</div><?php }?>
                                    </div>
                                <div class="subtitulo">
                                    <?php if($skill['subtitle'] > 0){?><div class="subtitulo_nome"><?=$skill['subtitle']?></div><?php }?>
                                    <?php if($skill['stagger_rate'] > 0){?><div class="subtitulo_nome"><b>Stagger:</b> <?=$skill['stagger_rate']?></div><?php }?>
                                    <?php if($skill['stagger_rate_pressure'] > 0){?><div class="subtitulo_nome"><b>Pressão:</b> <?=$skill['stagger_rate_pressure']?></div><?php }?>
                                    <?php if($skill['atb_regain'] > 0){?><div class="subtitulo_nome"><?=$skill['atb_regain']?> ATB Recuperado</div><?php }?>
                                </div>
                                <?php if($skill['interrupt_strength'] > 0 || $skill['interrupt_defense'] > 0) {?>
                                <div class="subtitulo color2">
                                    <?php if($skill['interrupt_strength'] > 0) {?>
                                    <div class="subtitulo_nome"><b>Força Interrupta: </b> <?=$skill['interrupt_strength']?></div>
                                    <?php } if($skill['interrupt_defense'] > 0) {?>
                                    <div class="subtitulo_nome"><b>Defesa Interrupta: </b> <?=$skill['interrupt_defense']?></div>
                                    <?php } if($skill['power'] > 0) {?>
                                    <div class="subtitulo_nome"><b>Poder: </b> <?=$skill['power']?></div>
                                    <?php } ?>
                                </div>
                                <?php } if($skill['video'] > 0 || $skill['video_remaster'] > 0){                                    
                                    $_url = $this->FileInfo($skill['video']);
                                    $_video_url = $this->getSite('url_api') . $_url['folder'] . $_url['title'];
                                ?>
                                <div class="video-block">
                                    <div class="clickPlay" id="bloco_habilidade_<?=$skill['id']?>" onclick="playVideo('#habilidade_<?=$skill['id']?>', this)">
                                        <span class="timer" aria-label="timer">00:00</span>
                                        <div class="barra-timer"><span></span></div>
                                        <div class="comandos">
                                            <i class="bi bi-play-fill"></i>
                                            <i class="bi bi-pause-fill"></i>
                                        </div>
                                    </div>
                                    <video width="100%" muted autoplay id="habilidade_<?=$skill['id']?>">
                                        <source src="<?=$_video_url?>" type="video/mp4">
                                        Your browser does not support the video tag.
                                    </video>
                                </div>
                                <?php }?>
                                <?php if(empty($_video_url)){?>
                                <a title="Galeria Image" href="<?=$skill['img_principal']?>" rel="shadowbox" id="<?=$skill['id']?>">
                                    <img class="img-main-skills" src="<?=$skill['img_principal']?>">
                                </a>
                                <?php }?>
                                <div class="descricao">
                                    <?=$this->TextToImage($this->TextToLink($skill['description'], $game['url']))?>
                                    <?php if(!empty($skill['acquire'])){?>
                                    <div class="obter">
                                        <span class="bold">Como obter: </span><?=$this->TextToLink($skill['acquire'], $game['url'])?></p>
                                    </div>
                                    <?php }?>
                                </div>
                            </div>
                            <?php }?>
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
        if(document.querySelector('.glider') !== null){
            new Glider(document.querySelector('.glider'), {
                slidesToShow: 5,
                slidesToScroll: 5,
                draggable: true,
                dots: '.dots',
                arrows: {
                    prev: '.glider-prev',
                    next: '.glider-next'
                }
            }); 
        }
       
    });  

    document.addEventListener('DOMContentLoaded', function() {
        const ele = document.getElementById('lista-chars');
        if(ele !== undefined && ele !== null){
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
        }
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
