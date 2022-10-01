<section class="sec-principal corpo-conteudo">
    <div class="container">
        <div class="row">
            <section class="col-md-8 col-principal">
                <h3 class="margin-neutro">
                    <?php if(defined('SERIE')){
                        echo '<span class="filtro">Série</span>' . $serie_titulo;
                     }elseif(defined('PLATAFORMA')){
                        echo '<span class="filtro">Plataforma</span>' . $serie_titulo;
                     }elseif(defined('DESENVOLVEDOR')){
                        echo '<span class="filtro">Desenvolvedor</span>' . $serie_titulo;
                     }elseif(defined('PUBLICADOR')){
                        echo '<span class="filtro">Publicador</span>' . $serie_titulo;
                     }elseif(defined('CATEGORIA')){
                        echo '<span class="filtro">Categoria</span>' . $serie_titulo;
                     }else{
                        echo 'Lista de Games';
                     }?>
                    <span class="subtitulo"><?php
                        if(defined('SERIE')){
                            echo 'Lista de games da série ' . $serie_titulo;
                        }elseif(defined('PLATAFORMA')){
                            echo 'Lista de games do ' . $serie_titulo . ' (' . strtoupper($_short) . ')';
                        }elseif(defined('DESENVOLVEDOR')){
                            echo 'Lista de games desenvolvidos por ' . $serie_titulo;
                        }elseif(defined('PUBLICADOR')){
                            echo 'Lista de games publicados por ' . $serie_titulo;
                        }elseif(defined('PUBLICADOR')){
                            echo 'Lista de games de ' . $serie_titulo;
                        }else{
                            echo 'Lista completa de Games';
                        }?>
                    </span>
                </h3>
                <div class="row">
                    <div class="col-md-12">
                        <div class="table-filter-field">
                            <div class="bloco-float-search">
                                <input id="context-search" placeholder="Procurar Games">
                                <span class="bt-pesquisa"><i class="bi bi-search"></i></span>
                                <span class="bt-fechar"><i class="bi bi-x"></i></span>
                            </div>  
                            <div class="order-block select-list">
                                <span class="selecionado" placeholder="<i class='bi bi-filter'></i>"></span>
                                <i class="bi bi-caret-down-fill icone-down"></i>
                                <ul>
                                    <li value="added:DESC" class="<?=(!defined('ORDERBY')) ? 'selected' : ''?>">Recentemente Adicionados</li>
                                    <li value="updated:DESC" class="<?=(defined('ORDERBY') && ORDERBY == 'updated') ? 'selected' : ''?>">Recentemente Atualizados</li>
                                    <li value="titles:ASC" class="<?=(defined('ORDERBY') && ORDERBY == 'titles') ? 'selected' : ''?>">Títulos</li>
                                    <li value="views:DESC" class="<?=(defined('ORDERBY') && ORDERBY == 'views') ? 'selected' : ''?>">Ranking</li>
                                </ul>
                            </div>
                        </div>
                        <div class="game-lista">
                            <?=$corpoListaBlock['html']?>
                        </div>
                    </div>
                </div>
                <div class="paginacao-bloco">
                    <div class="total"><i class="bi bi-border-style"></i> <span class="num-total"><?=$corpoListaBlock['count']['total']?> resultados.</span></div>
                    <span id="paginacao-mostrar"></span>
                </div>
            </section>
            <aside class="col-lg-4">
                <section class="bloco-lateral menu-inside">
                    <h3>
                        Filtros
                        <span class="subtitulo">Selecione um filtro abaixo.</span>
                    </h3>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="bloco-conteudo-dinamico menu-contexto">
                                <div class="filtro-block">
                                    <div class="grupo" data-lista="lista-series">Séries <i class="bi bi-chevron-down icone"></i></div>
                                    <div class="lista-slide  <?=(defined('SERIE')) ? 'open' : '';?>" id="lista-series">
                                    <?php foreach($series as $serie){?>
                                        <a href="<?=(defined('SERIE') && $serie['id'] == SERIE) ? $this->getSite('url') . 'games/' : $this->getSite('url') . 'games/serie/' . $serie['id'] . '/';?>">
                                            <div class="optGrupo <?=(defined('SERIE') && $serie['id'] == SERIE) ? 'selecionado' : '';?>">
                                                <?=$serie['title']?><i class="bi bi-circle icone"></i><i class="bi bi-check2-circle icone-checked"></i>
                                                <span class="total"><?=$serie['total']?></span>
                                            </div>
                                        </a>
                                    <?php }?>
                                    </div>
                                </div>
                                <div class="filtro-block">
                                    <div class="grupo" data-lista="lista-plataformas">Plataformas <i class="bi bi-chevron-down icone"></i></div>
                                    <div class="lista-slide <?=(defined('PLATAFORMA')) ? 'open' : '';?>" id="lista-plataformas">
                                    <?php foreach($plataformas_lista as $plataforma){?>
                                        <a href="<?=(defined('PLATAFORMA') && $plataforma['id'] == PLATAFORMA) ? $this->getSite('url') . 'games/' : $this->getSite('url') . 'games/plataforma/' . $plataforma['id'] . '/';?>">
                                            <div class="optGrupo <?=(defined('PLATAFORMA') && $plataforma['id'] == PLATAFORMA) ? 'selecionado' : '';?>">
                                                <?=$plataforma['title']?><i class="bi bi-circle icone"></i><i class="bi bi-check2-circle icone-checked"></i>
                                                <span class="total"><?=$plataforma['total']?></span>
                                            </div>
                                        </a>
                                    <?php }?>
                                    </div>
                                </div>
                                <div class="filtro-block">
                                    <div class="grupo" data-lista="lista-desenvolvedores">Desenvolvedores <i class="bi bi-chevron-down icone"></i></div>
                                    <div class="lista-slide <?=(defined('DESENVOLVEDOR')) ? 'open' : '';?>" id="lista-desenvolvedores">
                                    <?php foreach($desenvolvedores_lista as $produtor){?>
                                        <a href="<?=(defined('DESENVOLVEDOR') && $produtor['id'] == DESENVOLVEDOR) ? $this->getSite('url') . 'games/' : $this->getSite('url') . 'games/desenvolvedor/' . $produtor['id'] . '/';?>">
                                            <div class="optGrupo <?=(defined('DESENVOLVEDOR') && $produtor['id'] == DESENVOLVEDOR) ? 'selecionado' : '';?>">
                                                <?=$produtor['title']?><i class="bi bi-circle icone"></i><i class="bi bi-check2-circle icone-checked"></i>
                                            </div>
                                        </a>
                                    <?php }?>
                                    </div>
                                </div>
                                <div class="filtro-block">
                                    <div class="grupo" data-lista="lista-publicadores">Publicadores <i class="bi bi-chevron-down icone"></i></div>
                                    <div class="lista-slide <?=(defined('PUBLICADOR')) ? 'open' : '';?>" id="lista-publicadores">
                                    <?php foreach($publicadores_lista as $produtor){?>
                                        <a href="<?=(defined('PUBLICADOR') && $produtor['id'] == PUBLICADOR) ? $this->getSite('url') . 'games/' : $this->getSite('url') . 'games/publicador/' . $produtor['id'] . '/';?>">
                                            <div class="optGrupo <?=(defined('PUBLICADOR') && $produtor['id'] == PUBLICADOR) ? 'selecionado' : '';?>">
                                                <?=$produtor['title']?><i class="bi bi-circle icone"></i><i class="bi bi-check2-circle icone-checked"></i>
                                            </div>
                                        </a>
                                    <?php }?>
                                    </div>
                                </div>
                                <div class="filtro-block">
                                    <div class="grupo" data-lista="lista-categorias">Categorias <i class="bi bi-chevron-down icone"></i></div>
                                    <div class="lista-slide <?=(defined('CATEGORIA')) ? 'open' : '';?>" id="lista-categorias">
                                    <?php foreach($categorias_lista as $produtor){?>
                                        <a href="<?=(defined('CATEGORIA') && $produtor['id'] == CATEGORIA) ? $this->getSite('url') . 'games/' : $this->getSite('url') . 'games/categoria/' . $produtor['id'] . '/';?>">
                                            <div class="optGrupo <?=(defined('CATEGORIA') && $produtor['id'] == CATEGORIA) ? 'selecionado' : '';?>">
                                                <?=$produtor['title']?><i class="bi bi-circle icone"></i><i class="bi bi-check2-circle icone-checked"></i>
                                            </div>
                                        </a>
                                    <?php }?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section> 
                <?php if(count($lancamentos) > 0){?>    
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
            </aside>
        </div>
    </div>
</section>
<script src="<?=$this->getSite('url')?>resources/js/ffc-game-lista.js<?='?v=' . CGV?>"></script>
<script>
    docReady(function() {
        setInterval(countdown, 1000);
        contextSearch(site_url() + 'crystal/context/games/', function(_json, query){
            if(_json.total > 0){
                cj('.game-lista').html(_json.html);
            }else{
                cj('.game-lista').html('<div class="alerta">Nenhum resultado encontrado.</div>');
            }
            cj('.paginacao-bloco .total .num-total').html((_json.total == 1) ? '1 item encontrado.' : _json.total + ' resultados.');
            Crystalize();
            tooltipUp();
            if(query.q.trim() == ''){
                cj('#paginacao-mostrar').show();
                paginacao.init({
                    elemento: '#paginacao-mostrar', 
                    qtdTotal:  <?=$corpoListaBlock['count']['total']?>, 
                    selecionado: 1,
                    qtdNumeros: 5,
                    link: true,
                    qtdPorPagina:<?=QTDPORPAGINA?>
                });
            }
        });
        paginacao.init({
            elemento: '#paginacao-mostrar', 
            qtdTotal: <?=$corpoListaBlock['count']['total']?>, 
            link: true,
            selecionado: <?=(defined('PAGINA')) ? PAGINA : 1?>,
            qtdNumeros: 5,
            qtdPorPagina:<?=QTDPORPAGINA?>
        });
    });  
    


</script>
