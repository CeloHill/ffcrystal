<section class="sec-principal corpo-conteudo">
    <div class="container">
        <div class="row">
            <section class="col-md-8 col-principal">
                <h3 class="margin-neutro">
                    <?php if(defined('SERIE')){
                        echo '<span class="filtro">Série</span>' . $serie_titulo;
                     }elseif(defined('PLATAFORMA')){
                        echo '<span class="filtro">Plataforma</span>' . $serie_titulo;
                     }else{
                        echo 'Lista de Personagens';
                     }?>
                    <span class="subtitulo"><?php
                        if(defined('SERIE')){
                            echo 'Lista de personagens da série ' . $serie_titulo;
                        }elseif(defined('PLATAFORMA')){
                            echo 'Lista de personagens do ' . $serie_titulo . ' (' . strtoupper($_short) . ')';
                        }else{
                            echo 'Lista completa de Personagens';
                        }?>
                    </span>
                </h3>
                <div class="row">
                    <div class="col-md-12">
                        <div class="table-filter-field">
                            <div class="bloco-float-search">
                                <input id="context-search" placeholder="Procurar Personagens">
                                <span class="bt-pesquisa"><i class="bi bi-search"></i></span>
                                <span class="bt-fechar"><i class="bi bi-x"></i></span>
                            </div>  
                        </div>
                        <div class="game-lista personagens-lista">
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
                                        <a href="<?=(defined('SERIE') && $serie['id'] == SERIE) ? $this->getSite('url') . 'games/' : $this->getSite('url') . 'games/personagens/serie/' . $serie['id'] . '/';?>">
                                            <div class="optGrupo <?=(defined('SERIE') && $serie['id'] == SERIE) ? 'selecionado' : '';?>">
                                                <?=$serie['title']?><i class="bi bi-circle icone"></i><i class="bi bi-check2-circle icone-checked"></i>
                                            </div>
                                        </a>
                                    <?php }?>
                                    </div>
                                </div>
                                <div class="filtro-block">
                                    <div class="grupo" data-lista="lista-plataformas">Plataformas <i class="bi bi-chevron-down icone"></i></div>
                                    <div class="lista-slide <?=(defined('PLATAFORMA')) ? 'open' : '';?>" id="lista-plataformas">
                                    <?php foreach($plataformas_lista as $plataforma){?>
                                        <a href="<?=(defined('PLATAFORMA') && $plataforma['id'] == PLATAFORMA) ? $this->getSite('url') . 'games/' : $this->getSite('url') . 'games/personagens/plataforma/' . $plataforma['id'] . '/';?>">
                                            <div class="optGrupo <?=(defined('PLATAFORMA') && $plataforma['id'] == PLATAFORMA) ? 'selecionado' : '';?>">
                                                <?=$plataforma['title']?><i class="bi bi-circle icone"></i><i class="bi bi-check2-circle icone-checked"></i>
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
        contextSearch(site_url() + 'crystal/context/personagens/', function(_json, query){
            if(_json.total > 0){
                $('.game-lista').html(_json.html);
            }else{
                $('.game-lista').html('<div class="alerta">Nenhum resultado encontrado.</div>');
            }
            $('.paginacao-bloco .total .num-total').html((_json.total == 1) ? '1 item encontrado.' : _json.total + ' resultados.');
            Crystalize();
            tooltipUp();
            if(query.q.trim() == ''){
                $('#paginacao-mostrar').show();
                paginacao.init({
                    elemento: '#paginacao-mostrar', 
                    qtdTotal: <?=$corpoListaBlock['count']['total']?>, 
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
