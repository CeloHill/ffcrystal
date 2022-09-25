<section class="sec-principal corpo-conteudo">

    <div class="container">
        <div class="row">
            <section class="col-md-8 col-principal">
                <h3 class="margin-neutro">
                    <?=$armors['list'][0]['name']?>
                    <span class="subtitulo">Equipamento de <?=$game['title']?> </span>
                </h3>
                <div class="row">
                    <div class="col-md-12">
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
