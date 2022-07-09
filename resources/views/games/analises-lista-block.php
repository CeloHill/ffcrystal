<?php foreach($lista['lista'] as $item){
    $plataformas = $games->getConsoles($item['id']); ?>
        <div class="game-block">
            <figure class="icone-game-titulo">
                <img src="<?=$this->getSite('url')?>resources/images/ff-icones/<?=$item['id']?>.png" alt="<?=$item['title']?>">
            </figure>
            <div class="info">
                <div class="block-info-game">
                    <h4><a href="<?=$this->getSite('url') . 'games/' . $item['url'] . '/analise/'?>"><?=$item['rTitle']?></a></h4>
                    <div class="game">
                        <a href="<?=$this->getSite('url') . 'games/' . $item['url'] . '/'?>"><?=$item['title']?></a>
                    </div>
                </div>
                <div class="descricao">
                    <?=$item['description']?>
                </div>
            </div>
            <?php if(isset($item['score'])){?>
                <div class="nota-analise big circulo" data-score="<?php $s = explode(',', $item['score']); echo implode('.', $s)?>">
                </div>    
            <?php }?>
        </div>
<?php } ?>