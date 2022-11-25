<section class="sec-principal corpo-conteudo">
    <div class="container">
        <div class="row">
            <section class="col-md-8 col-principal">
                <h3 class="margin-neutro">
                    <?php if(defined('CATEGORIA')){
                        echo '<span class="filtro">Categoria</span>' . $titulo_dinamico;
                     }else{
                        echo 'Lista de Artigos';
                     }?>
                    <span class="subtitulo"><?php
                        if(defined('CATEGORIA')){
                            echo 'Lista de artigos especiais e notícias em ' . $titulo_dinamico;
                        }else{
                            echo 'Lista de artigos especiais e notícias';
                        }?>
                    </span>
                </h3>
                <div class="row">
                    <div class="col-md-12">
                        <div class="table-filter-field">
                            <div class="bloco-float-search">
                                <input id="context-search" placeholder="Procurar Notícias">
                                <span class="bt-pesquisa"><i class="bi bi-search"></i></span>
                                <span class="bt-fechar"><i class="bi bi-x"></i></span>
                            </div>  
                        </div>
                        <div class="container-noticias-principal news-mutiple-lines row context-search-results">
                            <?=$corpoListaBlock['html']?>
                        </div>
                    </div>
                </div>
                <div class="paginacao-bloco">
                    <div class="total"><i class="bi bi-border-style"></i> <span class="num-total"><?=$corpoListaBlock['count']['total']?> resultados.</span></div>
                    <span id="paginacao-mostrar"></span>
                </div>
            </section>
            <aside class="col-lg-4 col-12">
                <section class="bloco-lateral menu-inside">
                    <h3>
                        Filtros
                        <span class="subtitulo">Selecione um filtro abaixo.</span>
                    </h3>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="bloco-conteudo-dinamico menu-contexto">
                                <div class="filtro-block">
                                    <div class="grupo" data-lista="lista-series">Categorias <i class="bi bi-chevron-down icone"></i></div>
                                    <div class="lista-slide  <?=(defined('CATEGORIA')) ? 'open' : '';?>" id="lista-series">
                                        <?php foreach($categorias as $categoria){?>
                                            <a href="<?=(defined('CATEGORIA') && $categoria['id'] == CATEGORIA) ? $this->getSite('url') . 'games/' : $this->getSite('url') . 'noticias/categoria/' . $categoria['id'] . '/';?>">
                                                <div class="optGrupo <?=(defined('CATEGORIA') && $categoria['id'] == CATEGORIA) ? 'selecionado' : '';?>">
                                                    <?=$categoria['title']?><i class="bi bi-circle icone"></i><i class="bi bi-check2-circle icone-checked"></i>
                                                    <span class="total"><?=$categoria['total']?></span>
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
<script>
    docReady(function() {
        //setup before functions
        cj('[data-lista]').on('click', function(){
            if(cj('#' + cj(this).attr('data-lista')).hasClass('open')){
                cj('#' + cj(this).attr('data-lista')).removeClass('open');
            }else{
                cj('#' + cj(this).attr('data-lista')).addClass('open');
            }
        });

        contextSearch(site_url() + 'crystal/context/news', function(_json, query){
            if(_json.total > 0){
                cj('.container-noticias-principal').html(_json.html);
            }else{
                cj('.container-noticias-principal').html('<div class="alerta">Nenhum resultado encontrado.</div>');
            }
            cj('.paginacao-bloco .total .num-total').html((_json.total == 1) ? '1 item encontrado.' : _json.total + ' resultados.');
            tooltipUp();
            if(query.trim() == ''){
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
