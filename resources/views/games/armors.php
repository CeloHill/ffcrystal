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
                                <input id="context-search" placeholder="Procurar Equipamento">
                                <span class="bt-pesquisa"><i class="bi bi-search"></i></span>
                                <span class="bt-fechar"><i class="bi bi-x"></i></span>
                            </div>  
                        </div>
                        <div id="damnList" class="context-search-results">
                            <?php foreach($armors['list'] as $armor){?>
                            <div class="container proto-table">
                                <?=$this->damnTable($armor, $config, 'json_armors_list', $game['url']); ?>
                            </div>
                            <div class="divisor-line"></div>
                            <?php }?>
                        </div>
                    </div>
                </div>
                <div class="paginacao-bloco">
                    <div class="total"><i class="bi bi-border-style"></i> <span class="num-total"><?=$armors['count']['total']?> equipamentos encontrados.</span></div>
                    <span id="paginacao-mostrar"></span>
                </div>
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
                                    <a title="<?=$categoria['title']?>" href="<?=$this->getSite('url') . 'games/' . $game['url'] . '/equipamentos/categoria/' . $this->url_slug($categoria['title']) . '/' . $categoria['id'];?>/" class="bloco-menu <?php if($category == $categoria['id']){echo 'selecionado';} ?>">
                                        <div class="interno">
                                            <span class="menu-lateral-icone game-icon <?=$categoria['icon']?>"></span>
                                            <span class="menu-lateral-texto"><?=$categoria['title']?></span>
                                            <span class="menu-lateral-total"><?=$categoria['total']?></span>
                                        </div>
                                    </a>
                                <?php }}?>
                                <?php if($game['menu']['Equipamentos']['armors'] > 0 && AREA !== 'equipamentos'){?>
                                    <a title="Equipamentos" href="<?=$this->getSite('url') . 'games/' . $game['url'] . '/equipamentos/';?>" class="bloco-menu <?php if(AREA == 'equipamentos'){echo 'selecionado';} ?>">
                                        <div class="interno">
                                            <span class="menu-lateral-icone game-icon game-icon-leather-armor"></span>
                                            <span class="menu-lateral-texto">Equipamentos</span>
                                            <span class="menu-lateral-total"><?=$game['menu']['Equipamentos']['armors']?></span>
                                        </div>
                                    </a>
                                <?php } if($game['menu']['Equipamentos']['accessories'] > 0 && AREA !== 'acessorios'){?>                                    
                                    <a title="Acessórios" href="<?=$this->getSite('url') . 'games/' . $game['url'] . '/acessorios/';?>" class="bloco-menu <?php if(AREA == 'acessorios'){echo 'selecionado';} ?>">
                                        <div class="interno">
                                            <span class="menu-lateral-icone game-icon game-icon-primitive-necklace"></span>
                                            <span class="menu-lateral-texto">Acessórios</span>
                                            <span class="menu-lateral-total"><?=$game['menu']['Equipamentos']['accessories']?></span>
                                        </div>
                                    </a>
                                <?php } if($game['menu']['Equipamentos']['weapons'] > 0){?>                                    
                                    <a title="Armas" href="<?=$this->getSite('url') . 'games/' . $game['url'] . '/armas/';?>" class="bloco-menu <?php if(AREA == 'armas'){echo 'selecionado';} ?>">
                                        <div class="interno">
                                            <span class="menu-lateral-icone game-icon game-icon-fragmented-sword"></span>
                                            <span class="menu-lateral-texto">Armas</span>
                                            <span class="menu-lateral-total"><?=$game['menu']['Equipamentos']['weapons']?></span>
                                        </div>
                                    </a>
                                <?php }?>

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
                                <?=$content['content']?>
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

        contextSearch(site_url() + 'crystal/context/<?php if(AREA == 'acessorios'){echo 'accessories';}else{echo 'armors';}?>/', function(_json, query){
            if(_json.total > 0){
                cj('#damnList').html(_json.html);
            }else{
                cj('#damnList').html('<div class="alerta">Nenhum resultado encontrado.</div>');
            }
            cj('.paginacao-bloco .total .num-total').html((_json.total == 1) ? '1 equipamento encontrado.' : _json.total + ' equipamentos encontrados.');
            Crystalize();
            tooltipUp();

            if(query.q.trim() == ''){
                cj('#paginacao-mostrar').show();
                paginacao.init({
                    elemento: '#paginacao-mostrar', 
                    qtdTotal: <?=$armors['count']['total']?>, 
                    selecionado: 1,
                    qtdNumeros: 5,
                    link: true,
                    qtdPorPagina:<?=QTDPORPAGINA?>
                });
            }
        }, params);

        paginacao.init({
            elemento: '#paginacao-mostrar', 
            qtdTotal: <?=$armors['count']['total']?>, 
            selecionado: <?=(defined('PAGINA')) ? PAGINA : 1?>,
            qtdNumeros: 5,
            link: true,
            qtdPorPagina:<?=QTDPORPAGINA?>
        });
        
    });  


</script>
