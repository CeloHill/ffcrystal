<section class="sec-principal corpo-conteudo">
    <div class="container">
        <div class="row">
            <section class="col-md-8 col-principal">
                <h3 class="margin-neutro">
                    <?=$config['summons_name']?>
                    <span class="subtitulo">Lista completa de Summons de <?=$game['title']?></span>
                </h3>
                <div class="row">
                    <?php
                        foreach($summons as $summon){?>
                        <div class="col-lg-4 col-md-4 col-6">
                            <div class="personagem-bloco">
                                <a title="<?=$summon['name'] ?>" href="<?=$summon['url_full']?>">
                                    <div class="capa" style="background-image:url(<?=$summon['img_list_url'] ?>)">
                                        <div class="degrade">
                                            <div class="info">
                                                <div class="titulo"><?=$summon['name'] ?></div>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>
                    <?php } ?>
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
        //setup before functionsconfigs
    });  


</script>
