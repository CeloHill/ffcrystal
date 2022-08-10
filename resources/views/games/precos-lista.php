<section class="sec-principal corpo-conteudo">
    <div class="container">
        <div class="row">
            <section class="col-md-8 col-principal">
                <h3 class="margin-neutro">
                    Preços
                    <span class="subtitulo">
                        Preços disponíveis digitalmente nas stores oficiais
                    </span>
                </h3>
                <div class="row">
                    <div class="col-md-12">
                        <!-- <div class="table-filter-field">
                            <div class="bloco-float-search">
                                <input id="context-search" placeholder="Procurar Análises">
                                <span class="bt-pesquisa"><i class="bi bi-search"></i></span>
                                <span class="bt-fechar"><i class="bi bi-x"></i></span>
                            </div>  
                        </div> -->
                        <div class="game-lista">
                          <div class="game-precos header">
                              <figure class="icone-game-titulo">
                                  
                              </figure>
                              <div class="title">
                                GAME
                              </div>
                              <div class="store"><i class="bi bi-steam" data-bs-toggle="tooltip" data-bs-placement="top" title="Steam"></i></div>
                              <div class="store"><i class="bi bi-playstation" data-bs-toggle="tooltip" data-bs-placement="top" title="PlayStation Network"></i></div>
                              <div class="store"><i class="bi bi-apple" data-bs-toggle="tooltip" data-bs-placement="top" title="App Store para iPhone & iPad"></i></div>
                              <div class="store"><i class="bi bi-nintendo-switch" data-bs-toggle="tooltip" data-bs-placement="top" title="Nintendo eShop"></i></div>
                          </div>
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
                                        <a href="<?=(defined('SERIE') && $serie['id'] == SERIE) ? $this->getSite('url') . 'games/' : $this->getSite('url') . 'games/analises/serie/' . $serie['id'] . '/';?>">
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
                                        <a href="<?=(defined('PLATAFORMA') && $plataforma['id'] == PLATAFORMA) ? $this->getSite('url') . 'games/' : $this->getSite('url') . 'games/analises/plataforma/' . $plataforma['id'] . '/';?>">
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
                                        <a href="<?=(defined('PUBLICADOR') && $produtor['id'] == PUBLICADOR) ? $this->getSite('url') . 'games/' : $this->getSite('url') . 'games/desenvolvedor/' . $produtor['id'] . '/';?>">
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
            </aside>
        </div>
    </div>
</section>
<script src="<?=$this->getSite('url')?>resources/js/ffc-game-lista.js<?='?v=' . CGV?>"></script>

<script>
    docReady(function() {
        contextSearch(site_url() + 'crystal/context/analises/', function(_json, query){
            if(_json.total > 0){
                cj('.game-lista').html(_json.html);
            }else{
                cj('.game-lista').html('<div class="alerta">Nenhum resultado encontrado.</div>');
            }
            cj('.paginacao-bloco .total .num-total').html((_json.total == 1) ? '1 item encontrado.' : _json.total + ' resultados.');
            Crystalize();
            tooltipUp();
            ativarNota();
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
    // cj('#context-search').on('keyup', function(e){
    //     var query = cj(this).val();
    //     digitacao(function(){
    //         // var area  = cj('.dd3-procurar .select .opt-selecionado').attr('data-pesquisa');
    //         cj('.game-lista').html('<div class="box-table-loader"><div class="loader"></div></div>');
    //         cj('.paginacao-bloco .total .num-total').html('...');
    //         cj('#paginacao-mostrar').hide();
    //         $.ajax({
    //             type: 'POST',
    //             url: site_url() + 'crystal/context/analises/',
    //             data: 'q=' + query,
    //             dataType: 'json',
    //             success: function(retorno){
    //                 if(retorno.total > 0){
    //                     cj('.game-lista').html(retorno.html);
    //                 }else{
    //                     cj('.game-lista').html('<div class="alerta">Nenhum resultado encontrado.</div>');
    //                 }
    //                 cj('.paginacao-bloco .total .num-total').html((retorno.total == 1) ? '1 item encontrado.' : retorno.total + ' resultados.');
    //                 Crystalize();
    //                 tooltipUp();
    //                 if(query.trim() == ''){
    //                     cj('#paginacao-mostrar').show();
    //                     paginacao.init({
    //                         elemento: '#paginacao-mostrar', 
    //                         qtdTotal: <?=$corpoListaBlock['count']['total']?>, 
    //                         selecionado: 1,
    //                         qtdNumeros: 5,
    //                         link: true,
    //                         qtdPorPagina:<?=QTDPORPAGINA?>
    //                     });
    //                 }
    //                 ativarNota();
    //             }
    //         });
    //     }, 500 );
    // });
</script>
