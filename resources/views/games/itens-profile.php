<section class="sec-principal corpo-conteudo">
    <div class="container">
        <div class="row">
            <section class="col-md-8 col-principal">
                <h3 class="margin-neutro">
                    <?=$profile['title']?>
                    <span class="subtitulo">Item de <?=$game['title']?> </span>
                </h3>
                <div class="row">
                    <div class="col-md-12 hide-arrows">
                        <?php foreach($itens['list'] as $item){?>
                        <div class="container proto-table">
                            <?=$this->damnTable($item, $config, 'json_list', $game['url']); ?>
                        </div>
                        <div class="divisor-line"></div>
                        <?php }?>
                    </div>
                </div>
                <h3 class="margin-neutro">
                    Alternativas para <?=$profile['title']?>
                    <span class="subtitulo">Itens que podem servir como alteranativas para <?=$profile['title']?> em <?=$game['title']?>. </span>
                </h3>
                <div class="row">
                    <div class="col-md-12 hide-arrows">
                        <?php foreach($extraItems['list'] as $weaponx){?>
                            <div class="container proto-table">
                                <?=$this->damnTable($weaponx, $config, 'json_list', $game['url']); ?>
                            </div>
                            <div class="divisor-line"></div>
                        <?php }?>
                    </div>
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
