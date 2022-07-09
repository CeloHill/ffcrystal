<section class="sec-principal corpo-conteudo">
    <div class="container">
        <div class="row">
            <section class="col-md-8 col-principal">
                <section>
                    <h3 class="margin-neutro">
                        Lista de Acessórios
                        <span class="subtitulo">Lista completa de acessórios</span>
                    </h3>
                    <div class="row">
                        <div class="col-md-12">
                            <?php foreach($accessories as $accessory){?>
                            <div class="container proto-table">
                                <?=$this->damnTable($accessory, $config, 'json_weapons_list', $game['url']); ?>
                            </div>
                            <div class="divisor-line"></div>
                            <?php }?>
                        </div>
                    </div>
                </section>
            </section>
            <aside class="col-lg-4">
                <section class="bloco-lateral">
                    <h3>
                        Dinossauro
                        <span class="subtitulo">Menu do meu cu</span>
                    </h3>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="bloco-conteudo-dinamico  text-format">
                                <?=$content['content']?>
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
