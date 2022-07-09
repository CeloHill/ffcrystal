<section class="sec-principal corpo-conteudo">
    <div class="container">
        <div class="row">
            <section class="col-md-8 col-principal">
                <h3 class="margin-neutro">
                    Boxes
                    <span class="subtitulo">Capas e Lançamentos.</span>
                </h3>
                <div class="row">
                    <div class="col-md-12">
                        <div class="container-boxes-principal">
                            <?php foreach($_boxes as $box){?>
                                <div class="boxes">
                                    <div class="plataforma"><?=$box['plataforma']['title'];?></div>
                                    <div class="boxes-main">
                                        <a href="<?=$box['main'];?>" rel="shadowbox">
                                            <figure><img title="Capa de <?=$game['title']?>" alt="Capa de <?=$game['title']?>" src="<?=$box['main'];?>"></figure>
                                        </a>
                                    </div>
                                    <div class="boxes-secondary">
                                        <?php if(isset($box['secondary'])){foreach($box['secondary'] as $sBox){?>
                                            <a href="<?=$sBox;?>" rel="shadowbox">
                                                <figure><img title="Capa de <?=$game['title']?>" alt="Capa de <?=$game['title']?>" src="<?=$sBox;?>"></figure>
                                            </a>
                                        <?php }}?>
                                    </div>
                                </div>
                            <?php }?>
                        </div>
                    </div>
                </div>
            </section>
            <aside class="col-lg-4">
                <div class="banner-lateral" style="border-top: 0;">
                    <div class="box" id="crystal-banner-lateral">
                        <i class="bi bi-disc faster-spin"></i>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</section>
