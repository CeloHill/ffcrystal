<section class="sec-principal corpo-conteudo">
    <div class="container">
        <div class="row">
            <section class="col-md-8 col-principal">
                <h3 class="margin-neutro">
                    Lista de Jobs
                    <span class="subtitulo">Lista completa de jobs</span>
                </h3>
                <div class="row">
                    <?php
                        foreach($personagens as $personagem){?>
                        <div class="col-lg-3 col-md-3 col-6">
                            <div class="personagem-bloco jobs">
                                <a title="<?=$personagem['title'] ?>" href="<?=$personagem['url_full']?>">
                                    <div class="capa" style="background-image:url(<?=$personagem['img_list_url'] ?>)">
                                        <div class="degrade">
                                            <div class="info">
                                                <div class="titulo" data-gId="<?=$personagem['gId']?>"><?=$personagem['title'] ?></div>
                                            </div>
                                            <?php if($personagem['gId'] !== $game['id']){?>
                                            <span class="flag-game-outter">
                                                <?=$personagem['game'] ?>
                                            </span>
                                            <?php }?>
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
</script>
