<section class="sec-principal corpo-conteudo">
    <div class="container">
        <div class="row">
            <section class="col-md-8 col-principal">
                <h3 class="margin-neutro">
                    <?=$local['title']?>
                    <span class="subtitulo">Local em <?=$game['title']?></span>
                </h3>
                <div class="row">
                    <div class="col-md-12 text-format">
                        <?php if(!empty($local['img_list_url'])){?>
                        <img alt="<?=$local['title']?>" class="float-right" src="<?=$local['img_list_url']?>">
                        <?php }?>
                        <?=(!empty($local['body']) ? $local['body'] : '<section class="crystal-form">
                                    <div class="alerta info">
                                        Ainda não temos informações suficientes sobre este local.
                                        <i class="bi bi-info-circle alerta-icone"></i>
                                    </div>
                                </section>')?>
                        <?php if(!empty($local['division'])){?>
                        <div>
                            <?=$local['title']?> é separado por <i><?=$local['division']?>.</i>
                        </div>
                        <?php }?>
                    </div>
                </div>
                <?php if(count($itens['list']) > 0){?>
                <h3>
                    Inimigos presentes em <?=$local['title']?>
                    <span class="subtitulo"><?=$local['title']?> - <?=$game['title']?></span>
                </h3>
                <div class="row">
                    <div class="col-md-12">
                        <div id="damnList">
                            <?php foreach($itens['list'] as $item){?>
                            <div class="container proto-table">
                                <?=$this->damnTable($item, $config, 'json_list', $game['url']); ?>
                            </div>
                            <div class="divisor-line"></div>
                            <?php }?>
                        </div>
                    </div>
                </div>
                <?php }?>
            </section>
            <aside class="col-lg-4 col-12">
                <?php foreach($dc as $content){?>
                    <section class="bloco-lateral text-format">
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
                    </section>
                <?php }if(count($buy) > 0){?>  
                <section class="bloco-lateral menu-inside">
                    <h3>
                        Equipamentos e itens
                        <span class="subtitulo">Locais com coisas para você reabastecer</span>
                    </h3>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="bloco-conteudo-dinamico menu-contexto menu-mapa">
                                <?php ?>
                                    <div data-crystal-select="1" title="" class="bloco-menu selecionado">
                                        <div class="interno">
                                            <span class="menu-lateral-icone game-icon"><i class="bi bi-geo-alt-fill"></i></span>
                                            <span class="menu-lateral-texto">Lojas & Tesouros</span>
                                            <span class="menu-lateral-total"><i class="bi bi-chevron-down"></i></span>
                                        </div>
                                    </div>
                                    <?php $c = 0;foreach($buy as $key => $local){$c++; if($key == 'weapons'){ ?>
                                        <div class="bloco-submenu weapons-store open"  data-crystal-submenu="1">
                                            <div class="categoria-titulo">
                                                Loja de Armas 
                                                <span class="texto-lateral">Preço</span>
                                                <span class="icone-lateral">
                                                    <i class="bi bi-chevron-down"></i>
                                                </span>
                                            </div>
                                            <div class="bloco-holder <?=($c==1 ? 'open':'')?>">
                                                <?php foreach($local as $weapon){?>
                                                    <div class="bloco-linha">
                                                        <a href="<?=$this->getSite('url') . 'games/' . $game['url'] . '/armas/' . $this->url_slug($weapon['title']) . '/' . $weapon['url_id'] . '/'; ?>">
                                                            <?php if(!empty($weapon['icone'])) {?><img alt="<?=$weapon['title']?>" class="icone" src="<?=$weapon['icone']?>"><?php }?>
                                                            <?=$weapon['title']?>
                                                            <span class="price-label">
                                                                <?php
                                                                    if($config['currency_symbol_position'] == 1){
                                                                        echo $config['currency'] . ' '; 
                                                                    }
                                                                    echo $weapon['price']; 
                                                                    if($config['currency_symbol_position'] == 2){
                                                                        echo  ' ' . $config['currency']; 
                                                                    }          
                                                                ?>                                                  
                                                            </span>
                                                        </a>
                                                    </div>
                                                <?php }?>
                                            </div>
                                        </div>
                                    <?php }?>
                                    <?php if($key == 'armors'){?>
                                        <div class="bloco-submenu armors-store open"  data-crystal-submenu="1">
                                            <div class="categoria-titulo">
                                                Loja de Equipamentos
                                                <span class="texto-lateral">Preço</span>
                                                <span class="icone-lateral">
                                                    <i class="bi bi-chevron-down"></i>
                                                </span>
                                            </div>
                                            <div class="bloco-holder <?=($c==1 ? 'open':'')?>">
                                                <?php foreach($local as $armor){?>
                                                    <div class="bloco-linha">
                                                        <a href="<?=$this->getSite('url') . 'games/' . $game['url'] . '/equipamentos/' . $this->url_slug($armor['title']) . '/' . $armor['url_id'] . '/'; ?>">
                                                            <?php if(!empty($armor['icone'])) {?><img alt="<?=$armor['title']?>" class="icone" src="<?=(empty($armor['icone']) ? $armor['icone2'] : $armor['icone'])?>"><?php }?>
                                                            <?=$armor['title']?>
                                                            <span class="price-label">
                                                                <?php
                                                                    if($config['currency_symbol_position'] == 1){
                                                                        echo $config['currency'] . ' '; 
                                                                    }
                                                                    echo $armor['price']; 
                                                                    if($config['currency_symbol_position'] == 2){
                                                                        echo  ' ' . $config['currency']; 
                                                                    }          
                                                                ?>                                                  
                                                            </span>
                                                        </a>
                                                    </div>
                                                <?php }?>
                                            </div>
                                        </div>
                                    <?php }?>
                                    <?php if($key == 'items'){?>
                                        <div class="bloco-submenu itens-store open"  data-crystal-submenu="1">
                                            <div class="categoria-titulo">
                                                Loja de Itens
                                                <span class="texto-lateral">Preço</span>
                                                <span class="icone-lateral">
                                                    <i class="bi bi-chevron-down"></i>
                                                </span>
                                            </div>
                                            <div class="bloco-holder <?=($c==1 ? 'open':'')?>">
                                                <?php foreach($local as $item){?>
                                                    <div class="bloco-linha">
                                                        <a href="<?=$this->getSite('url') . 'games/' . $game['url'] . '/itens/' . $this->url_slug($item['title']) . '/' . $item['url_id'] . '/'; ?>">
                                                            <?php if(!empty($item['icone']) || empty($item['icone2'])) {?><img alt="<?=$item['title']?>" class="icone" src="<?=(empty($item['icone']) ? $item['icone2'] : $item['icone'])?>"><?php }?>
                                                            <?=$item['title']?>
                                                            <span class="price-label">
                                                                <?php
                                                                    if($config['currency_symbol_position'] == 1){
                                                                        echo $config['currency'] . ' '; 
                                                                    }
                                                                    echo $item['price']; 
                                                                    if($config['currency_symbol_position'] == 2){
                                                                        echo  ' ' . $config['currency']; 
                                                                    }          
                                                                ?>                                                  
                                                            </span>
                                                        </a>
                                                    </div>
                                                <?php }?>
                                            </div>
                                        </div>
                                    <?php }?>
                                    <?php if($key == 'magics'){?>
                                        <div class="bloco-submenu itens-store open"  data-crystal-submenu="1">
                                            <div class="categoria-titulo">
                                                Loja de <?=$config['magics_name']?>
                                                <span class="texto-lateral">Preço</span>
                                                <span class="icone-lateral">
                                                    <i class="bi bi-chevron-down"></i>
                                                </span>
                                            </div>
                                            <div class="bloco-holder <?=($c==1 ? 'open':'')?>">
                                                <?php foreach($local as $item){?>
                                                    <div class="bloco-linha">
                                                        <a href="<?=$this->getSite('url') . 'games/' . $game['url'] . '/magias/' . $this->url_slug($item['title']) . '/' . $item['url_id'] . '/'; ?>">
                                                            <?php if(!empty($item['icone'])) {?><img alt="<?=$item['title']?>" class="icone" src="<?=$item['icone']?>"><?php }?>
                                                            <?=$item['title']?>
                                                            <span class="price-label">
                                                                <?php
                                                                    if($config['currency_symbol_position'] == 1){
                                                                        echo $config['currency'] . ' '; 
                                                                    }
                                                                    echo $item['price']; 
                                                                    if($config['currency_symbol_position'] == 2){
                                                                        echo  ' ' . $config['currency']; 
                                                                    }          
                                                                ?>                                                  
                                                            </span>
                                                        </a>
                                                    </div>
                                                <?php }?>
                                            </div>
                                        </div>
                                    <?php }?>
                                    <?php if($key == 'treasures'){?>
                                        <div class="bloco-submenu tesouros open"  data-crystal-submenu="1">
                                            <div class="categoria-titulo">
                                                Tesouros
                                            </div>
                                            <div class="bloco-holder  open">
                                                <?php if(isset($local['items'])){?>
                                                    <div class="categoria-subtitulo">
                                                        Item
                                                    </div>
                                                    <?php foreach($local['items'] as $item){?>
                                                    <div class="bloco-linha">
                                                        <a href="<?=$this->getSite('url') . 'games/' . $game['url'] . '/itens/' . $this->url_slug($item['title']) . '/' . $item['url_id'] . '/'; ?>">
                                                            <?php if(!empty($item['icone']) || !empty($item['icone2'])) {?><img alt="<?=$item['title']?>" class="icone" src="<?=(empty($item['icone']) ? $item['icone2'] : $item['icone'])?>"><?php }?>
                                                            <?=$item['title']?>
                                                        </a>
                                                    </div>
                                                <?php }}?>
                                                <?php if(isset($local['weapons'])){?>
                                                    <div class="categoria-subtitulo">
                                                        Arma
                                                    </div>
                                                    <?php foreach($local['weapons'] as $item){?>
                                                    <div class="bloco-linha">
                                                        <a href="<?=$this->getSite('url') . 'games/' . $game['url'] . '/armas/' . $this->url_slug($item['title']) . '/' . $item['url_id'] . '/'; ?>">
                                                            <?php if(!empty($item['icone'])) {?><img alt="<?=$item['title']?>" class="icone" src="<?=$item['icone']?>"><?php }?>
                                                            <?=$item['title']?>
                                                        </a>
                                                    </div>
                                                <?php }}?>     
                                                <?php if(isset($local['armors'])){?>
                                                    <div class="categoria-subtitulo">
                                                        Equipamentos
                                                    </div>
                                                    <?php foreach($local['armors'] as $item){?>
                                                    <div class="bloco-linha">
                                                        <a href="<?=$this->getSite('url') . 'games/' . $game['url'] . '/equipamentos/' . $this->url_slug($item['title']) . '/' . $item['url_id'] . '/'; ?>">
                                                            <?php if(!empty($item['icone'])) {?><img alt="<?=$item['title']?>" class="icone" src="<?=$item['icone']?>"><?php }?>
                                                            <?=$item['title']?>
                                                        </a>
                                                    </div>
                                                <?php }}?>                               
                                                <?php if(isset($local['magics'])){?>
                                                    <div class="categoria-subtitulo">
                                                        <?=$config['magics_name']?>
                                                    </div>
                                                    <?php foreach($local['magics'] as $item){?>
                                                    <div class="bloco-linha">
                                                        <a href="<?=$this->getSite('url') . 'games/' . $game['url'] . '/magias/' . $this->url_slug($item['title']) . '/' . $item['url_id'] . '/'; ?>">
                                                            <?php if(!empty($item['icone'])) {?><img alt="<?=$item['title']?>" class="icone" src="<?=$item['icone']?>"><?php }?>
                                                            <?=$item['title']?>
                                                        </a>
                                                    </div>
                                                <?php }}?>                               
                                            </div>
                                        </div>
                                    <?php }?>
                                <?php }?>
                            </div>
                        </div>
                    </div>                    
                </section>  
                <?php }?> 
            </aside>
        </div>
    </div>
</section>
<script>
    docReady(function() {  
        // $('video').each(function(index, item){
        //     $(item).on('canplaythrough', function(){
        //         // console.log(this.currentTime);
        //         var timer        = $('#bloco_' + $(this).attr('id') + ' .timer');
        //         var timerBar     = $('#bloco_' + $(this).attr('id') + ' .barra-timer span');
        //         var timerWrapper = document.querySelector('.barra-timer');
        //         this.addEventListener('timeupdate', function(){
        //             let minutes = Math.floor(this.currentTime / 60);
        //             let seconds = Math.floor(this.currentTime - minutes * 60);
        //             let minuteValue;
        //             let secondValue;

        //             if (minutes < 10) {
        //                 minuteValue = '0' + minutes;
        //             } else {
        //                 minuteValue = minutes;
        //             }

        //             if (seconds < 10) {
        //                 secondValue = '0' + seconds;
        //             } else {
        //                 secondValue = seconds;
        //             }

        //             let mediaTime = minuteValue + ':' + secondValue;
        //             $(timer).html(mediaTime);
                    
        //             let barLength = timerWrapper.clientWidth * (this.currentTime/this.duration);
        //             // console.log('barLength', barLength);
        //             $(timerBar).width(barLength + 'px');
        //         });
        //     }).on('ended', function(){
        //         $('#bloco_' + $(this).attr('id')).addClass('on');
        //     })
        // });

        $('.menu-contexto .bloco-submenu').on('click', function(){
            if($(this).find('.bloco-holder').hasClass('open')){
                $(this).find('.bloco-holder').removeClass('open');
                $(this).find('.categoria-titulo').removeClass('open');
            }else{
                $(this).find('.bloco-holder').addClass('open');
                $(this).find('.categoria-titulo').addClass('open');
            }
        });

        $('.menu-contexto .bloco-menu').on('click', function(){
            if($(this).hasClass('selecionado')){
                $(this).removeClass('selecionado');
                $(this).find('.bloco-submenu').removeClass('open');
                $(this).find('.bloco-holder').removeClass('open');
                $(this).find('.categoria-titulo').removeClass('open');
                $('[data-crystal-submenu]').each(function(index, item){
                    $(this).removeClass('open')
                });  
            }else{
                $('.bloco-submenu').removeClass('open');
                $('.bloco-holder').removeClass('open');
                $('.categoria-titulo').removeClass('open');
                $('[data-crystal-select]').each(function(index, item){
                    $(this).removeClass('selecionado')
                });                    
                $('[data-crystal-submenu]').each(function(index, item){
                    $(this).removeClass('open')
                });                    
                $(this).addClass('selecionado');
                $("[data-crystal-submenu='" + $(this).attr('data-crystal-select') + "']").addClass('open');
            }
        });

        $('[data-lista]').on('click', function(){
            if($('#' + $(this).attr('data-lista')).hasClass('open')){
                $('#' + $(this).attr('data-lista')).removeClass('open');
            }else{
                $('#' + $(this).attr('data-lista')).addClass('open');
            }
        });

        $('.menu-contexto .filtro-block .optGrupo.selecionado').parents('.lista-slide').addClass('open');        
       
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
