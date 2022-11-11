<section class="sec-principal corpo-conteudo">
    <div class="container">
        <div class="row">
            <section class="col-md-8 col-principal">
                <h3 class="margin-neutro">
                    Lista de <?=$_titulo_principal?>
                    <span class="subtitulo">Lista completa de <?=$_titulo_principal?></span>
                </h3>
                <div class="row">
                    <div class="col-md-12">
                        <div class="table-filter-field">
                            <div class="bloco-float-search">
                                <input id="context-search" placeholder="Procurar Magia">
                                <span class="bt-pesquisa"><i class="bi bi-search"></i></span>
                                <span class="bt-fechar"><i class="bi bi-x"></i></span>
                            </div>  
                        </div>
                        <div id="damnList" class="context-search-results">
                            <?php foreach($itens['list'] as $item){?>
                            <div class="container proto-table">
                                <?=$this->damnTable($item, $config, 'json_list', $game['url']); ?>
                            </div>
                            <div class="divisor-line"></div>
                            <?php }?>
                        </div>
                    </div>
                </div>
                <?php if($itens['count']['total'] > 1){?>
                <div class="paginacao-bloco">
                    <div class="total"><i class="bi bi-border-style"></i> <span class="num-total"><?=$itens['count']['total']?> magias encontradas.</span></div>
                    <span id="paginacao-mostrar"></span>
                </div>
                <?php }?>
            </section>
            <aside class="col-lg-4">
                <section class="bloco-lateral menu-inside">
                    <h3>
                        Categorias
                        <span class="subtitulo">Selecione uma das opções abaixo.</span>
                    </h3>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="bloco-conteudo-dinamico menu-contexto">
                                <?php foreach($categorias as $categoria){if($categoria['total'] > 0){?>
                                    <a title="<?=$categoria['title']?>" href="<?=$this->getSite('url') . 'games/' . $game['url'] . '/magias/categoria/' . $this->url_slug($categoria['title']) . '/' . $categoria['id'];?>/" class="bloco-menu  <?php if($categoria['icon'] === 0 || empty($categoria['icon'])){echo 'no-icon';} ?> <?php if($category == $categoria['id']){echo 'selecionado';} ?>">
                                        <div class="interno">
                                            <?php if($categoria['icon'] > 0 || $categoria['icon'] != ''){?>
                                                <span class="menu-lateral-icone game-icon"> <img alt="<?=$categoria['title']?>" src="<?=$categoria['icon']?>"></span>
                                            <?php }?>
                                            <span class="menu-lateral-texto"><?=$categoria['title']?></span>
                                            <span class="menu-lateral-total"><?=$categoria['total']?></span>
                                        </div>
                                    </a>
                                <?php }}?>
                            </div>
                        </div>
                    </div>
                </section>                    
                <?php foreach($dc as $content){?>
                <section class="bloco-lateral">
                    <h3>
                        <?=$content['title']?>
                        <span class="subtitulo"><?=$content['subtitle']?></span>
                    </h3>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="bloco-conteudo-dinamico  text-format">
                                <?=$this->TextToLink($content['content'], $game['url'])?>
                            </div>
                        </div>
                    </div>
                </section>                       
                <?php }?>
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
            category:'<?=$category?>',
            baseUrl: "<?="$_SERVER[REQUEST_URI]"?>"
        }

        contextSearch(site_url() + 'crystal/context/magics/', function(_json, query){
            if(_json.total > 0){
                cj('#damnList').html(_json.html);
            }else{
                cj('#damnList').html('<div class="alerta">Nenhum resultado encontrado.</div>');
            }
            cj('.paginacao-bloco .total .num-total').html((_json.total == 1) ? '1 magia encontrada.' : _json.total + ' magias encontradas.');
            Crystalize();
            tooltipUp();
            if(query.q.rim() == ''){
                cj('#paginacao-mostrar').show();
                paginacao.init({
                    elemento: '#paginacao-mostrar', 
                    qtdTotal: <?=$itens['count']['total']?>, 
                    selecionado: 1,
                    qtdNumeros: 5,
                    link: true,
                    qtdPorPagina:<?=QTDPORPAGINA?>
                });
            }
        }, params);

        paginacao.init({
            elemento: '#paginacao-mostrar', 
            qtdTotal: <?=$itens['count']['total']?>, 
            selecionado: <?=(defined('PAGINA')) ? PAGINA : 1?>,
            qtdNumeros: 5,
            link: true,
            qtdPorPagina:<?=QTDPORPAGINA?>
        });
        
    });  


</script>
