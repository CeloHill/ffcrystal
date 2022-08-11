<section class="sec-principal corpo-conteudo">
    <div class="container">
        <div class="row">
            <section class="col-md-8 col-principal">
            <?php if($game['menu']['Artigos']['show']){?>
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
                                                        <img src="<?=$this->miniatura($imagem['id']);?>" itemprop="thumbnail" alt="<?=$imagem['description']?>" />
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

                <section class="bloco-lateral text-format">
                    <h3>
                        Sinopse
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
                                        <div class="tipo"><?=$game['type']?></div>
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
                            </div>
                            <?php if(count($child['lista']) > 0 && ($child['lista'][0]['games_types_id'] == 6 || $child['lista'][0]['games_types_id'] == 5 || $child['lista'][0]['games_types_id'] == 8 )){?>
                            <div class="child-game-know">
                                Conheça <?php echo (($child['lista'][0]['games_types_id'] == 6) ? 'o Remake':''); echo (($child['lista'][0]['games_types_id'] == 5) ? 'o Remaster':''); echo (($child['lista'][0]['games_types_id'] == 8) ? 'o Relançamento':'');?>
                                <i class="bi bi-caret-down-fill icone-child"></i>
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
                                <?php if($game['games_series_id'] > 1){?>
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
                                <div class="line">
                                    <div class="header">Lançamentos</div>
                                    <div class="info">
                                        <?php foreach($releaseDates as $key => $date){?>
                                            <div class="subline">
                                                <span class="region" data-bs-toggle="tooltip" data-bs-placement="left" data-bs-title="<?=$date['region']?>"><?=$date['abreviation']?></span>
                                                <span class="date-info">
                                                    <?=$date['release_date']?>
                                                    <div class="information">
                                                        <?php 
                                                            $plats = $gamesModel->getReleaseDatesConsoles($date['id']); 
                                                            $_plat_count = 1; 
                                                            foreach($plats as $plat){ 
                                                                echo strtoupper($plat['short_title']);  
                                                                if(count($plats) > $_plat_count) {
                                                                    echo ', ';
                                                                } 
                                                                $_plat_count++;
                                                            }
                                                        ?>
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
    docReady(function() {
        tooltipUp();
        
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
    });  


</script>