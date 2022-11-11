<section class="sec-principal corpo-conteudo">
    <div class="container">
        <div class="row">
            <section class="col-md-8 col-principal">
                <h3 class="margin-neutro">
                    Lista de Locais
                    <span class="subtitulo">Lista completa de locais</span>
                </h3>
                <div class="row">
                    <div class="col-md-12">
                        <div class="table-filter-field">
                            <div class="bloco-float-search">
                                <input id="context-search" placeholder="Procurar Local">
                                <span class="bt-pesquisa"><i class="bi bi-search"></i></span>
                                <span class="bt-fechar"><i class="bi bi-x"></i></span>
                            </div>  
                        </div>
                        <div  class="row context-search-results" id="damnList">
                            <?php
                                foreach($lugares['list'] as $local){?>
                                <div class="col-lg-4 col-md-4 col-6">
                                    <div class="personagem-bloco">
                                        <a title="<?=$local['title'] ?>" href="<?=$local['url_full']?>">
                                            <div class="capa" style="background-image:url(<?=$local['img_list_url'] ?>)">
                                                <div class="degrade">
                                                    <div class="info">
                                                        <div class="titulo"><?=$local['title'] ?></div>
                                                        <div class="descricao"><?=$local['division'] ?></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>
                <div class="paginacao-bloco">
                    <div class="total"><i class="bi bi-border-style"></i> <span class="num-total"><?=$lugares['count']['total']?> locais encontrados.</span></div>
                    <span id="paginacao-mostrar"></span>
                </div>
            </section>
            <aside class="col-lg-4">
                <?php foreach($dc as $content){?>
                <section class="bloco-lateral">
                    <h3>
                        <?=$content['title']?>
                        <span class="subtitulo"><?=$content['subtitle']?></span>
                    </h3>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="bloco-conteudo-dinamico  text-format">
                                <?=$content['content']?>
                            </div>
                        </div>
                    </div>
                </section>                       
                <?php } ?>
                <div class="banner-lateral" style="border-top: 0;">
                    <div class="box" id="crystal-banner-lateral">
                        <i class="bi bi-disc faster-spin"></i>
                    </div>
                </div>             
            </aside>
        </div>
    </div>
</section>
<script>
    docReady(function() {
        params = {
            maq: '<?=$game['url']?>',
            game:<?=$game['id']?>,
            category:'',
            baseUrl: "<?="$_SERVER[REQUEST_URI]"?>"
        }

        contextSearch(site_url() + 'crystal/context/locations/', function(_json, query){
            if(_json.total > 0){
                cj('#damnList').html(_json.html);
            }else{
                cj('#damnList').html('<div class="alerta">Nenhum resultado encontrado.</div>');
            }
            cj('.paginacao-bloco .total .num-total').html((_json.total == 1) ? '1 item encontrado.' : _json.total + ' resultados.');
            Crystalize();
            tooltipUp();
            if(query.q.trim() == ''){
                cj('#paginacao-mostrar').show();
                paginacao.init({
                    elemento: '#paginacao-mostrar', 
                    qtdTotal: <?=$lugares['count']['total']?>, 
                    selecionado: 1,
                    qtdNumeros: 5,
                    link: true,
                    qtdPorPagina:<?=QTDPORPAGINA?>
                });
            }
        }, params);

        paginacao.init({
            elemento: '#paginacao-mostrar', 
            qtdTotal: <?=$lugares['count']['total']?>, 
            selecionado: <?=(defined('PAGINA')) ? PAGINA : 1?>,
            qtdNumeros: 5,
            link: true,
            qtdPorPagina:<?=QTDPORPAGINA?>
        });

    });  


</script>
