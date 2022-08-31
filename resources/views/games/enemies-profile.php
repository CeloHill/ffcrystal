<section class="sec-principal corpo-conteudo">
    <div class="container">
        <div class="row">
            <section class="col-md-8 col-principal">
                <h3 class="margin-neutro">
                    <?=$itens['list'][0]['name']?>
                    <span class="subtitulo">Inimigo em <?=$game['title']?> </span>
                </h3>
                <div class="row">
                    <div class="col-md-12">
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
                <?php if(count($_enemies_next) > 0){?>
                <h3 class="margin-neutro">
                    Inimigos Próximos
                    <span class="subtitulo">Inimigos na mesma área que <?=$itens['list'][0]['name']?>.</span>
                </h3>
                <div class="row">
                    <div class="col-md-12">
                        <div id="damnList" class="context-search-results">
                            <?php foreach($_enemies_next['fullList']['list'] as $item){?>
                            <div class="container proto-table">
                                <?=$this->damnTable($item, $config, 'json_list', $game['url']); ?>
                            </div>
                            <div class="divisor-line"></div>
                            <?php }?>
                        </div>
                    </div>
                </div>
                <?php }?>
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
                <?php }?>
            </aside>
        </div>
    </div>
</section>
<script>
    docReady(function() {
        //setup before functions

    });  


</script>
