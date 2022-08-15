<section class="sec-principal corpo-conteudo">
    <div class="container">
        <div class="row">
            <section class="col-md-8 col-principal">
                <h3 class="margin-neutro">
                    Galerias
                    <span class="subtitulo">Imagens, artes e logos de <?=$game['title']?>.</span>
                </h3>
                <div class="row">
                    <div class="col-md-12 lista-galerias">
                        <div class="row">
                            <?php foreach($imagens['lista'] as $imagem){?>
                            <figure class="col-lg-4 col-6">
                                <a title="Galeria Image" href="<?=$imagem['img_url_full']?>" rel="shadowbox" id="<?=$imagem['id']?>">
                                    <img src="<?=$this->miniatura($imagem['id'], 250, 140);?>" alt="<?=$imagem['description']?>">
                                    <?php if(!empty($imagem['description'])){?>
                                        <figcaption><?=$imagem['description']?></figcaption>
                                    <?php }?>
                                </a>
                            </figure>                        
                            <?php }?>
                        </div>
                    </div>
                </div>
                <div class="paginacao-bloco">
                    <div class="total"><i class="bi bi-border-style"></i> <span class="num-total"><?=$imagens['total']?> resultados.</span></div>
                    <span id="paginacao-mostrar"></span>
                </div>
            </section>
            <aside class="col-lg-4">
                <section class="bloco-lateral menu-inside">
                    <h3>
                        Tipos
                        <span class="subtitulo">Selecione uma das opções abaixo.</span>
                    </h3>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="bloco-conteudo-dinamico menu-contexto">
                                <?php 
                                    foreach($categorias as $categoria){
                                        if($categoria['total'] > 0){?>
                                    <a title="<?=$categoria['title']?>" href="<?=$this->getSite('url') . 'games/' . $game['url'] . '/galerias/categoria/' . $this->url_slug($categoria['title']) . '/' . $categoria['id'];?>" class="bloco-menu <?php if(defined('CATEGORIA') && CATEGORIA == $categoria['id']){echo 'selecionado';} ?>">
                                        <div class="interno fa-icon">
                                            <span class="menu-lateral-icone <?=$categoria['icon']?>"></span>
                                            <span class="menu-lateral-texto"><?=$categoria['title']?></span>
                                            <span class="menu-lateral-total"><?=$categoria['total']?></span>
                                        </div>
                                    </a>
                                <?php }}?>
                            </div>
                        </div>
                    </div>
                </section>  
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

        paginacao.init({
            elemento: '#paginacao-mostrar', 
            qtdTotal: <?=$imagens['total']?>, 
            link: true,
            selecionado: <?=(defined('PAGINA')) ? PAGINA : 1?>,
            qtdNumeros: 5,
            qtdPorPagina:<?=QTDPORPAGINA?>
        });

    });  
    


</script>