<?php foreach($lista['lista'] as $item){
    $plataformas = $games->getConsoles($item['id']); ?>
        <div class="game-block">
            <a href="<?= $this->getSite('url') . 'games/' . $item['url'] . '/personagens/' . $this->url_slug($item['name']) . '/' . $item['cid'] . '/'?>" title="<?=$item['title']?>">
                <figure class="characters">
                    <img alt="<?=$item['title']?>" class="lazy" src="<?=$item['avatar']?>">
                </figure>
            </a>
            <div class="info">
                <div class="block-info-game">
                    <h4><a href="<?= $this->getSite('url') . 'games/' . $item['url'] . '/personagens/' . $this->url_slug($item['name']) . '/' . $item['cid'] . '/'?>"><?=$item['name']?></a></h4>
                    <div class="game">
                        <a href="<?=$this->getSite('url') . 'games/' . $item['url'] . '/'?>"><?=$item['title']?></a>
                    </div>
                </div>
            </div>
        </div>
<?php } ?>