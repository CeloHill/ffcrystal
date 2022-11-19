    <article itemprop="itemListElement" itemscope itemtype="http://schema.org/NewsArticle">
        <div class="destaque-principal">
        <?php foreach($destaques['lista'] as $k => $destaque){?>
            <a style="<?php if($k == 0){ echo 'z-index: 1; height:100%'; } ?>" itemprop="mainEntityOfPage" data-id="<?=$k?>" href="<?=$destaque['link']?>" class="capa-link">
                <meta itemprop="datePublished" content="<?=gmdate("Y-m-d\TH:i:s\Z", strtotime($destaque['created_at']));?>" />
                <meta itemprop="dateModified" content="<?=gmdate("Y-m-d\TH:i:s\Z", strtotime($destaque['updated_at']));?>>" />
                <span itemprop="publisher"  itemscope itemtype="https://schema.org/Organization">
                    <meta itemprop="name" content="Save Crystal" />  
                    <span itemprop="logo" itemscope itemtype="http://schema.org/ImageObject" content="<?=$this->getSite('url') . 'resources/images/logo.png';?>">  
                        <meta itemprop="url"  content="<?=$this->getSite('url') . 'resources/images/logo.png';?>">
                    </span>
                </span>
                <meta itemprop="author" content="<?=$destaque['name']?>" />
                <meta itemprop="headline" content="<?=str_replace('"', "'", $destaque['title']);?>" />
                <meta itemprop="image" content="<?=$this->miniatura($destaque['img_small'], 230, 120)?>" />
                <section class="capa " style="background-image:url(<?=$this->miniatura($destaque['img_feature'], 1920, 600)?>)">
                    <div class="sombra">
                        <div class="container">
                            <div class="row">
                                <article class="col-xl-3 col-lg-5 col-md-6 conteudo">
                                    <?php if($destaque['special'] > 0){?>
                                    <span class="especial">Matéria Especial</span>
                                    <?php }?>
                                    <?php if($destaque['type'] == 'review'){?>
                                    <div><div class="nota-analise circulo" data-score="<?php $s = explode(',', $destaque['score']); echo implode('.', $s)?>"></div></div>
                                    <span class="especial">Review</span>
                                    <?php }?>
                                    <h2><?=$destaque['title']?></h2>
                                    <div class="texto-destaque-principal"><?=$destaque['description']?></div>
                                    <!-- <div class="botao-bloco">
                                        <span class="botao-gc-1">Navegar Pelo Guia</span>
                                    </div> -->
                                </article>
                            </div>
                        </div>
                    </div>
                </section>
            </a>
        <?php } ?>
        </div>
        <section class="menu-corpo principal  destaques-principal">
            <div class="inner-menu">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12">
                            <section class="menu-destaques">
                                <?php   foreach($destaques['lista'] as $k => $destaque){?>
                                <div class="bloco-destaque <?=($k == 0 ? 'selecionado' : '')?>" data-news="<?=$k?>">
                                    <div class="miniatura" style="background-image:url('<?=$this->miniatura($destaque['img_small'], 230, 120)?>')">
                                        <div class="shadow">
                                            <h4><?=$destaque['title']?></h4>
                                        </div>
                                    </div>
                                </div>
                                <?php }?>
                            </section>            
                        </div>
                    </div>
                </div>
            </div>
        </section>                                          
    </article>
    <section class="sec-principal corpo-conteudo lista-games-updates">
        <div class="container">
            <div class="row">
                <section class="col-12">
                    <header>
                        <h3 class="margin-neutro">
                            Últimos guias atualizados
                            <span class="subtitulo">Lista de guias recentemente atualizados</span>
                        </h3>
                    </header>
                    <div class="container-games-updated row">
                        <?php   foreach($updates['lista'] as $_game){ ?>
                        <div class="col-md-2 col-5">
                            <a href="<?=$this->getSite('url') . 'games/' . $_game['url'] . '/'?>">
                                <div class="box-profile">
                                    <div class="box-game" style="background-image:url('<?=($_game['poster'] > 0) ? $this->miniatura($_game['poster'], 200, 280) : ''?>')">
                                        <span></span>
                                        <?php if(isset($_game['percent'])){?>
                                            <img alt="<?=$_game['title']?>" class="emdesenvolvimento" src="<?=$this->getSite('url') ?>resources/images/emdesenvolvimento.png">
                                            <div class="devPercent"><?=$_game['percent']?>%</div>
                                        <?php }?>
                                    </div>
                                    <div class="title"><?=$_game['title']?></div>
                                </div>
                            </a>
                        </div>
                        <?php } ?>
                    </div>
                </section>
            </div>
        </div>
    </section>
    <section class="sec-principal corpo-conteudo">
        <div class="container">
            <div class="row">
                <section class="col-lg-8 col-md-12 col-principal lista-noticias">
                    <?php if(count($agendaGames) > 0){?>
                    <div class="row">
                        <div class="col-md-12">
                            <h1 style="margin-top: 20px;">
                                O dia de hoje na história dos games
                                <span class="subtitulo">A história dos games dia a dia.</span>
                            </h1>
                            <div class="row">
                                <div class="col-md">
                                    <div class="calendario">
                                    <?php
                                    $today = implode('/', explode('/', date('d/m'))); 
                                     
                                    foreach($agendaGames as $key => $day){ ?>
                                        <div class="day <?=($today == $key ? 'today' : '')?>">
                                            <div class="date"><?=$key?></div>
                                            <div class="message">
                                        <?php 
                                        $texto = '';
                                        if(isset($day['birthdays'])){
                                            $texto = '<div class="event"><i class="bi bi-balloon-heart"></i> Hoje é aniversário de ';
                                            if(count($day['birthdays']) == 1){
                                                $texto .= '<a href="' . $day['birthdays'][0]['char_url'] . '"><b>' . $day['birthdays'][0]['char'] . '</b> (' . $day['birthdays'][0]['game_title'] . ')</a>';
                                            }else{
                                                foreach($day['birthdays'] as $char){
                                                    $texto .= '<a href="' . $char['char_url'] . '"><b>' . $char['char'] . '</b> (' . $char['game_title'] . ')</a> e ';
                                                }
                                                $texto = substr($texto, 0, -3);
                                            }
                                            echo $texto . '.</div>';
                                        }elseif(isset($day['releases'])){

                                            foreach($day['releases'] as $game){
                                                $_local = $game['region'];
                                                $__local = '';
                                                foreach($_local as $key => $loc){
                                                    if($key == (count($_local)-2)){
                                                        $__local .= $loc['local'] . ' e ';
                                                    }else{
                                                        $__local .= $loc['local'] . ', ';
                                                    } 
                                                }
                                                $__local = substr($__local, 0, -2);
                                                $texto .= '<div class="event"> Há ' . $game['past_years'] . ' anos atrás foi lançado <a href="' . $game['game_url'] . '"><b>' . $game['game_title'] . '</b></a> ' . $__local .' para ' . $game['consoles'] . '. </div>';
                                            }

                                            echo $texto;
                                        }else{?>
                                            <div class="no-event">Sem eventos</div>
                                        <?php }
                                        ?>                                                
                                            </div>
                                        </div>
                                        <?php } ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php }?>
                    <div class="row">
                        <div class="col-md-6 first list-two-blocks">
                            <section class="lista-6">
                                <h3>
                                    Os mais jogados
                                    <span class="subtitulo">Games mais jogados pela nossa comunidade.</span>
                                </h3>
                                <div class="row">
                                    <div class="col-md">
                                        <?php $count = 1;  foreach($topNowPlaying as &$top){
                                            $usersWhoPlayed = $games->getUsersWhoPlayed($top['game_id']);?>
                                            <div class="top-games played">
                                                <div class="number"><?=($count == 1 ? '1.<!--<img src="' . $this->getSite("url") . 'resources/images/primeiro-lugar-2.gif">-->' : $count . '.')?></div>
                                                <div class="game-title">
                                                    <div class="game-title-block"><a href="<?=$this->getSite('url') . 'games/' . $top['url'] . '/'?>"><?=$top['title']?></a></div>
                                                </div>
                                                <div class="rate">
                                                    <div class="users-who-rated">
                                                        <?php foreach($usersWhoPlayed as $user_r){?>
                                                            <a href="<?=$this->getSite('url') . 'membros/' . $user_r['username'] . '/'?>" >
                                                                <img src="<?=(!empty($user_r['avatar']) ? $user_r['avatar'] : $this->getSite('url') . 'resources/images/no-image.png')?>" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="<?='@' . $user_r['username'] ?>">
                                                            </a>
                                                        <?php }?>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php $count++;} ?>
                                    </div>
                                </div>
                            </section>
                        </div>
                        <div class="col-md-6 list-two-blocks">
                            <section class="lista-6">
                                <h3>
                                    Os mais bem avaliados
                                    <span class="subtitulo">Games com as melhores avaliações pela nossa comunidade.</span>
                                </h3>
                                <div class="row">
                                    <div class="col-md">
                                        <?php $count = 1;  foreach($topWellRated as &$top){
                                            $usersWhoRated = $games->getUsersWhoRated($top['id'], 3);?>
                                            <div class="top-games">
                                                <div class="number"><?=($count == 1 ? '1.<!--<img src="' . $this->getSite("url") . 'resources/images/primeiro-lugar.gif">-->' : $count . '.')?></div>
                                                <div class="game-title">
                                                    <div class="game-title-block"><a href="<?=$this->getSite('url') . 'games/' . $top['url'] . '/'?>"><?=$top['title']?></a></div>
                                                </div>
                                                <div class="rate">
                                                    <div class="nota-analise circulo" data-score="<?php $s = explode(',', $top['media']); echo number_format(implode('.', $s), 1)?>"></div>
                                                    <div class="users-who-rated">
                                                        <?php foreach($usersWhoRated as $user_r){?>
                                                            <a href="<?=$this->getSite('url') . 'membros/' . $user_r['username'] . '/'?>" >
                                                                <img src="<?=(!empty($user_r['avatar']) ? $user_r['avatar'] : $this->getSite('url') . 'resources/images/no-image.png')?>" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="<?='@' . $user_r['username'] . ': ' . number_format($user_r['rate'], 1)?>" data-rate="<?='@' . $user_r['username'] . ': ' . number_format($user_r['rate'], 1)?>">
                                                            </a>
                                                        <?php }?>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php $count++;}?>
                                    </div>
                                </div>
                            </section>
                        </div>
                    </div>
                    <header>
                        <h1>
                            Últimos Artigos
                            <span class="subtitulo">Nossos artigos e notícias mais recentes.</span>
                        </h1>
                    </header>
                    <div class="container-noticias-principal">
                        <?=$principalNews?>
                    </div>
                </section>
                <aside class="col-lg-4">
                    <?php if(isset($promotions['lista'])){ ?>
                    <section class="bloco-lateral menu-inside">
                        <h3>
                            Games em Promoção!
                            <span class="subtitulo">Games com descontos em algumas plataformas</span>
                        </h3>
                        <div class="row">
                            <div class="col-md">
                                <div class="polls">
                                    <?php  foreach($promotions['lista'] as $game){?>
                                        <article class="bloco-lateral-gr"> 
                                            <a title="<?=$game['title']?>" href="<?=$this->getSite('url') . 'games/' . $game['url'] . '/'?>"> 
                                                <figure class="icone-game-titulo">
                                                    <img alt="<?=$game['title']?>" src="<?=$game['iconUrl']?>">
                                                </figure> 
                                                <?=$game['title']?>
                                                <!-- <span class="desconto"><?=$game['discount_percent']?></span> -->
                                            </a>
                                        </article>
                                    <?php }?>
                                    <a href="<?=$this->getSite('url') . 'games/precos/'?>" class="link-pricing">Todos os games em promoção</a>
                                </div>
                            </div>
                        </div>
                    </section>                    
                    <?php } if(isset($poll['question']['question'])){ ?>
                    <section class="bloco-lateral menu-inside">
                        <h3>
                            Enquete
                            <span class="subtitulo">Enquete Semanal</span>
                        </h3>
                        <div class="row">
                            <div class="col-md">
                                <div class="polls">
                                    <div class="block-poll active"><div class="loader"></div></div>
                                    <div class="title"><?=$poll['question']['question']?></div>
                                    <?php  foreach($poll['answers'] as $answer){?>
                                    <div class="answer" data-answer="<?=$answer['id']?>">
                                        <span class="checkbox"><i class="bi bi-check check-icon"></i></span>
                                        <span class="option-text">
                                            <?=$answer['text_option']?>
                                            <div class="barra-block">
                                                <div class="barra-in" id="progress-bar-<?=$answer['id']?>">

                                                </div>
                                            </div>
                                        </span>
                                        <span id="total-<?=$answer['id']?>" class="votes-total">
                                            <div class="loader"></div>
                                        </span>
                                    </div>
                                    <?php }?>
                                    <div class="total-all-answers">
                                        <div class="all-answers-text">Votos Totais</div> 
                                        <div class="all-answers-number"><div class="loader"></div></div>
                                    </div>
                                    <button id="button-vote" onclick="votar(<?=$poll['question']['id']?>)" class="vote">Votar</button>
                                    <span class="seePollResults">Ver Resultados</span>
                                    <button id="button-voted" class="voted">Você já votou</button>
                                </div>
                            </div>
                        </div>
                    </section>                    
                    <?php } if(count($lancamentos)){?>
                    <section class="bloco-lateral menu-inside">
                        <h3>
                            Próximos Lançamentos
                            <span class="subtitulo">Games que estão por vir</span>
                        </h3>
                        <div class="row">
                            <div class="col-md">
                                <?php  foreach($lancamentos as $k => &$game){?>
                                    <article class="bloco-lateral-lancamentos"> 
                                        <a title="<?=$game['title']?>" href="<?=$this->getSite('url') . 'games/' . $game['url'] . '/'?>"> 
                                            <figure class="box">
                                                <img alt="<?=$game['title']?>" src="<?php if($game['poster'] > 0){echo $this->miniatura($game['poster'], 100,150); }else{echo $games->getBoxes($game['id'])[0]['boxes'];}?>">
                                            </figure>
                                            <div class="info" style="background-image:url(--http://localhost/gamerscafe/resources/games/topo/stretched-1920-1080-90820_778_700x200.jpg)"> 
                                                <div class="info-dark"> 
                                                    <h3><?=$game['title']?></h3> 
                                                    <span class="plataforma">ps5</span> 
                                                    <div class="data">Lançamento previsto para <?=$this->dateFormat($game['release_date'])?></div> 
                                                    <div data-release="<?=$game['release_date']?>" class="contador"></div> 
                                                </div> 
                                            </div> 
                                        </a>
                                    </article>
                                <?php } ?>
                            </div>
                        </div>
                    </section>  
                    <?php }?>     
                    <section class="bloco-lateral menu-inside">
                        <h3>
                            Análises
                            <span class="subtitulo">Nossas últimas análises</span>
                        </h3>
                        <div class="row">
                            <div class="col-md">
                                <?php  foreach($reviews['lista'] as &$review){?>
                                <article class="bloco-analise-sec"> 
                                    <div class="sombra">
                                        <a href="<?=$this->getSite('url') . 'games/' . $review['url'] . '/analise/'?>" title="<?=$review['title']?>"> 
                                            <span class="number-type-1" style="background-image:url(http://localhost/ffcrystal/resources/images/numbType1/cc.png)"></span>
                                            <h3>
                                                <?=$review['title']?>
                                                <span><?=$review['description']?></span>
                                            </h3>
                                            <div class="nota-analise circulo" data-score="<?=$review['score']?>"></div>
                                        </a>
                                    </div>
                                </article>
                                <?php } ?>
                            </div>
                        </div>
                    </section>                    
                    <section class="bloco-lateral lateral-personagens menu-inside">
                        <h3>
                            Personagens
                            <span class="subtitulo">Últimos personagens cadastrados</span>
                        </h3>
                        <div class="row">
                            <div class="col-md">
                                <?=$corpoListaBlock['html']?>
                            </div>
                        </div>
                    </section>                    
                    <section class="bloco-lateral lateral-membros menu-inside">
                        <h3>
                            Novos Membros
                            <span class="subtitulo">Últimos membros cadastrados na nossa comunidade.</span>
                        </h3>
                        <div class="row">
                            <?php  foreach($listaUsuarios as &$usuario){
                                $level = $userProfile->level($usuario['exp']);
                                $usuario['level'] = $level['level'];
                                $usuario['level_perc'] = intval(((($level['next'] - $level['prev']) > 0) ? (($usuario['exp'] * 100)/$level['next']) : 0)); ?>
                                <div class="col-6">
                                    <div class="usuario-capsula">
                                        <figure class="usuario-avatar">
                                            <a href="<?=$this->getSite('url') . 'membros/' . $usuario['username'] . '/'?>"><img src="<?=(!empty($usuario['avatar']) ? $usuario['avatar'] : $this->getSite('url') . 'resources/images/no-image.png')?>"></a>
                                            <span class="avatar-level" data-bs-toggle="tooltip" data-bs-placement="top" alt="Level: <?=$usuario['level']?> / <?=$usuario['level_perc']?>%" data-bs-title="Level: <?=$usuario['level']?> / <?=$usuario['level_perc']?>%"><?=$usuario['level']?></span>
                                        </figure>
                                        <div class="block-user-info">
                                            <div class="name">
                                                <a href="<?=$this->getSite('url') . 'membros/' . $usuario['username'] . '/'?>">
                                                    <?=(!empty($usuario['name']) ? $usuario['name'] : $usuario['username'])?>
                                                    <?php if($usuario['system_users_id'] > 0){?><i class="bi bi-patch-check-fill icon-verified" data-bs-toggle="tooltip" data-bs-placement="top" alt="Usuário verificado" data-bs-title="Usuário verificado"></i><?php }?>
                                                </a>
                                            </div>
                                            <div class="usuario">@<?=$usuario['username']?></div>
                                            <div class="lvl">
                                                <!-- <div class="num"><?=$usuario['level']?></div> -->
                                                <div class="barra" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Level: <?=$usuario['level']?> / <?=$usuario['level_perc']?>%"><div class="barra-atual" style="width: <?=$usuario['level_perc']?>%;"></div></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php }?>
                        </div>
                    </section>                       
                    <!-- <section class="bloco-lateral views menu-inside">
                        <?=$views?>                 
                    </section>                     -->
                </aside>
            </div>
        </div>    
    </section>

    <script>
        function loadResults(poll){
            cj('.block-poll').addClass('active');
            cj('.seePollResults').css({'display': 'none'});
            var params = {
                poll: poll
            }
            const info = fetch(site_url() + 'crystal/context/polls/answers/', {
                method:'POST',
                body: JSON.stringify( params ) 
            })
            .then((response) => response.json())
            .then((info) => {
                return info;
            });
            
            const build = async () => {
                const _json = await info;
                cj('.block-poll').removeClass('active');
                cj('.polls .total-all-answers .all-answers-number').html(_json.total);
                if(_json.options.length !== 0){
                    _json.options.forEach(function(item){
                        cj('#total-' + item.id).html(item.total);
                        console.log('(item.total*100)/_json.total', (item.total*100)/_json.total + '%')
                        cj('#progress-bar-' + item.id).css({'width':(item.total*100)/_json.total + '%'});
                    })
                }
            };

            build();
        }
        function seePollResults(){
            localStorage.setItem('poll-<?=(isset($poll['question']['id']) ? $poll['question']['id'] : '0')?>', cj('.polls .answer.voted').attr('data-answer'));
            cj('.block-poll').removeClass('active');
            checkPoll();
        }
        function checkPoll(){
            var poll = <?=(!empty($poll['question']['id']) ? $poll['question']['id'] : 0)?>;
            var voted = (localStorage.getItem('poll-' + poll) !== null) ? localStorage.getItem('poll-' + poll) : false;
            if(voted !== false){
                loadResults(poll);
                cj('#button-voted').css({'display': 'block'});
                cj('#button-vote').css({'display': 'none'});
                cj('.polls').addClass('done');
                cj('[data-answer="' + voted + '"]').addClass('voted');
            }else{
                cj('.block-poll').removeClass('active');
            }
        }
        function votar(enquete){
            cj('.block-poll').addClass('active');
            var answerId = cj('.polls .answer.voted').attr('data-answer');
            localStorage.setItem('poll-' + enquete, cj('.polls .answer.voted').attr('data-answer'));
            var params = {
                poll: enquete,
                vote: answerId
            }
            const info = fetch(site_url() + 'crystal/context/polls/vote/', {
                method:'POST',
                body: JSON.stringify( params ) 
            })
            .then((response) => response.json())
            .then((info) => {
                return info;
            });
            
            const build = async () => {
                const _json = await info;
                if(_json.success){
                    cj('.block-poll').removeClass('active');
                    checkPoll();
                }
            };
            
            build();
        }
        docReady(function() {
            var featuresWidth = (parseInt(window.innerWidth) - 12) * 4

            checkPoll();
            cj('.seePollResults').on('click', function(){
                seePollResults();
            });
            cj('[data-news]').on('click', function(){
                var index = parseInt(cj(this).attr('data-news'))
                console.log('index', index);
                var featuresScroll = parseInt(featuresWidth/4) * index
                cj('[data-news]').removeClass('selecionado');
                cj(this).addClass('selecionado');
                cj('.capa-link').removeAttr('style')
                cj('.bloco-destaque').removeClass('selecionado')
                cj('[data-news="' + index + '"]').addClass('selecionado');
                // cj('.capa-link').css('z-index', 0);
                cj('[data-id="0"]').css({
                    'margin-left': '-' + (index !== 0 ? featuresScroll : 0) + 'px'
                });
            });

            cj('.polls .answer').on('click', function(){
                if(localStorage.getItem('poll-<?=(isset($poll['question']['id']) ? $poll['question']['id'] : '')?>') === null){
                    cj('.polls .answer').removeClass('voted');
                    cj(this).addClass('voted');
                }
            });

            //circulos de analises
            var notas = cj('.nota-analise').all();
            console.log(notas);
            notas.forEach(function(nota){
                var score = cj(nota).attr('data-score');
                new CircleProgress(nota, {
                    max: 10,
                    value: score,
                    textFormat: 'value',
                });                
            });
           
            //contadores
            setInterval(countdown, 1000);
        });

    </script>