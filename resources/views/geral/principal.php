    <article itemprop="itemListElement" itemscope itemtype="http://schema.org/NewsArticle">
        <div class="destaque-principal">
        <?php foreach($destaques['lista'] as $k => $destaque){?>
            <a style="<?php if($k == 0){ echo 'z-index: 1; height:100%'; } ?>" itemprop="mainEntityOfPage" data-id="<?=$destaque['id']?>" href="<?=$destaque['link']?>" class="capa-link">
                <meta itemprop="datePublished" content="<?=gmdate("Y-m-d\TH:i:s\Z", strtotime($destaque['created_at']));?>" />
                <meta itemprop="dateModified" content="<?=gmdate("Y-m-d\TH:i:s\Z", strtotime($destaque['updated_at']));?>>" />
                <span itemprop="publisher"  itemscope itemtype="https://schema.org/Organization">
                    <meta itemprop="name" content="Final Fantasy Crystal" />  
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
        <?php }?>
        </div>
        <section class="menu-corpo principal  destaques-principal">
            <div class="inner-menu">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12">
                            <nav class="boxmenu tabs">
                                <ul class="-primary box-shadow">
                                    <?php foreach($destaques['lista'] as $k => $destaque){?>
                                        <li class="menu-principal-game-p <?php if($k == 0){ echo 'selecionado'; } ?>" data-news="<?=$destaque['id']?>"><span class="fake-a" title="<?=$destaque['title']?>"><?=$destaque['title']?></span></li>
                                    <?php }?>
                                </ul>
                            </nav>  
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
                        <?php foreach($updates['lista'] as $_game){ ?>
                        <div class="col-md-2 col-5">
                            <a href="<?=$this->getSite('url') . 'games/' . $_game['url'] . '/'?>">
                                <div class="box-profile">
                                    <div class="box-game" style="background-image:url('<?=($_game['poster'] > 0) ? $this->miniatura($_game['poster'], 200, 280) : ''?>')">
                                        <span></span>
                                        <?php if($_game['guides_inactive_pages'] > 0){?>
                                            <img alt="<?=$_game['title']?>" class="emdesenvolvimento" src="<?=$this->getSite('url') ?>resources/images/emdesenvolvimento.png">
                                            <div class="devPercent"><?php echo intval(($_game['guides_active_pages']*100)/($_game['guides_inactive_pages']+$_game['guides_active_pages']))?>%</div>
                                        <?php }?>
                                    </div>
                                    <div class="title"><?=$_game['title']?></div>
                                </div>
                            </a>
                        </div>
                        <?php }?>
                    </div>
                </section>
            </div>
        </div>
    </section>
    <section class="sec-principal corpo-conteudo">
        <div class="container">
            <div class="row">
                <section class="col-lg-8 col-md-12 col-principal lista-noticias">
                    <header>
                        <h1 class="margin-neutro">
                            Últimos Artigos
                            <span class="subtitulo">Nossos artigos e notícias mais recentes.</span>
                        </h1>
                    </header>
                    <div class="container-noticias-principal">
                        <?=$principalNews?>
                    </div>
                </section>
                <aside class="col-lg-4">
                    <?php if(count($lancamentos)){?>
                    <section class="bloco-lateral menu-inside">
                        <h3>
                            Próximos Lançamentos
                            <span class="subtitulo">Games que estão por vir</span>
                        </h3>
                        <div class="row">
                            <div class="col-md">
                                <?php foreach($lancamentos as $k => $game){?>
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
                                <?php }?>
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
                                <?php foreach($reviews['lista'] as $review){?>
                                <article class="bloco-analise-sec"> 
                                    <div class="sombra">
                                        <a href="<?=$this->getSite('url') . 'games/' . $review['url'] . '/analise/'?>" title="<?=$review['title']?>"> 
                                            <span class="number-type-1" style="background-image:url(http://localhost/ffcrystal/resources/images/numbType1/cc.png)"></span>
                                            <h3>
                                                <?=$review['title']?>
                                                <span><?=$review['description']?></span>
                                            </h3>
                                            <div class="nota-analise circulo" data-score="<?php $s = explode(',', $review['score']); echo implode('.', $s)?>"></div>
                                        </a>
                                    </div>
                                </article>
                                <?php }?>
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
                            <?php foreach($listaUsuarios as $usuario){
                                $level = $userProfile->level($usuario['exp']);
                                $usuario['level'] = $level['level'];
                                $usuario['level_perc'] = intval(((($level['next'] - $level['prev']) > 0) ? (($usuario['exp'] * 100)/$level['next']) : 0)); ?>
                                <div class="col-6">
                                    <div class="usuario-capsula">
                                        <figure class="usuario-avatar">
                                            <a href="<?=$this->getSite('url') . 'membros/' . $usuario['username'] . '/'?>"><img src="<?=(!empty($usuario['avatar']) ? $usuario['avatar'] : $this->getSite('url') . 'resources/images/no-image.png')?>"></a>
                                            <span class="avatar-level" data-bs-toggle="tooltip" data-bs-placement="top" alt="Level: <?=$usuario['level']?> / <?=$usuario['level_perc']?>%" title="Level: <?=$usuario['level']?> / <?=$usuario['level_perc']?>%"><?=$usuario['level']?></span>
                                        </figure>
                                        <div class="block-user-info">
                                            <div class="name">
                                                <a href="<?=$this->getSite('url') . 'membros/' . $usuario['username'] . '/'?>">
                                                    <?=(!empty($usuario['name']) ? $usuario['name'] : '<span class="no-name">Usuário sem nome</span>')?>
                                                    <?php if($usuario['system_users_id'] > 0){?><i class="bi bi-patch-check-fill icon-verified" data-bs-toggle="tooltip" data-bs-placement="top" alt="Usuário verificado" title="Usuário verificado"></i><?php }?>
                                                </a>
                                            </div>
                                            <div class="usuario">@<?=$usuario['username']?></div>
                                            <div class="lvl">
                                                <!-- <div class="num"><?=$usuario['level']?></div> -->
                                                <div class="barra" data-bs-toggle="tooltip" data-bs-placement="top" title="Level: <?=$usuario['level']?> / <?=$usuario['level_perc']?>%"><div class="barra-atual" style="width: <?=$usuario['level_perc']?>%;"></div></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php }?>
                        </div>
                    </section>                    
                    <section class="bloco-lateral menu-inside">
                        <h3>
                            Os mais jogados
                            <span class="subtitulo">Games mais jogados pela nossa comunidade.</span>
                        </h3>
                        <div class="row">
                            <div class="col-md">
                                <?php $count = 1; foreach($topNowPlaying as $top){
                                    $usersWhoPlayed = $games->getUsersWhoPlayed($top['game_id']);?>
                                    <div class="top-games played">
                                        <div class="number"><?=($count == 1 ? '<img src="' . $this->getSite("url") . 'resources/images/primeiro-lugar-2.gif">' : $count . '.')?></div>
                                        <div class="game-title">
                                            <div class="game-title-block"><a href="<?=$this->getSite('url') . 'games/' . $top['url'] . '/'?>"><?=$top['title']?></a></div>
                                        </div>
                                        <div class="rate">
                                            <div class="users-who-rated">
                                                <?php foreach($usersWhoPlayed as $user_r){?>
                                                    <a href="<?=$this->getSite('url') . 'membros/' . $user_r['username'] . '/'?>" >
                                                        <img src="<?=(!empty($user_r['avatar']) ? $user_r['avatar'] : $this->getSite('url') . 'resources/images/no-image.png')?>" data-bs-toggle="tooltip" data-bs-placement="top" title="<?='@' . $user_r['username'] ?>">
                                                    </a>
                                                <?php }?>
                                            </div>
                                        </div>
                                    </div>
                                <?php $count++;}?>
                            </div>
                        </div>
                    </section>                    
                    <section class="bloco-lateral menu-inside">
                        <h3>
                            Os mais bem avaliados
                            <span class="subtitulo">Games com as melhores avaliações pela nossa comunidade.</span>
                        </h3>
                        <div class="row">
                            <div class="col-md">
                                <?php $count = 1; foreach($topWellRated as $top){
                                    $usersWhoRated = $games->getUsersWhoRated($top['id']);?>
                                    <div class="top-games">
                                        <div class="number"><?=($count == 1 ? '<img src="' . $this->getSite("url") . 'resources/images/primeiro-lugar.gif">' : $count . '.')?></div>
                                        <div class="game-title">
                                            <div class="game-title-block"><a href="<?=$this->getSite('url') . 'games/' . $top['url'] . '/'?>"><?=$top['title']?></a></div>
                                        </div>
                                        <div class="rate">
                                            <div class="nota-analise circulo" data-score="<?php $s = explode(',', $top['media']); echo implode('.', $s)?>"></div>
                                            <div class="users-who-rated">
                                                <?php foreach($usersWhoRated as $user_r){?>
                                                    <a href="<?=$this->getSite('url') . 'membros/' . $user_r['username'] . '/'?>" >
                                                        <img src="<?=(!empty($user_r['avatar']) ? $user_r['avatar'] : $this->getSite('url') . 'resources/images/no-image.png')?>" data-bs-toggle="tooltip" data-bs-placement="top" title="<?='@' . $user_r['username'] . ': ' . $user_r['rate']?>" data-rate="<?='@' . $user_r['username'] . ': ' . $user_r['rate']?>">
                                                    </a>
                                                <?php }?>
                                            </div>
                                        </div>
                                    </div>
                                <?php $count++;}?>
                            </div>
                        </div>
                    </section>                    
                </aside>
            </div>
        </div>    
    </section>

    <script>
        docReady(function() {
            cj('[data-news]').on('click', function(){
                cj('[data-news]').removeClass('selecionado');
                cj(this).addClass('selecionado');
                cj('.capa-link').removeAttr('style')
                cj('.capa-link').css('z-index', 0);
                cj('[data-id="' + cj(this).attr('data-news') + '"]').css({
                    'z-index': 1,
                    'height': '100%'
                });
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