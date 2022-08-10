<?php foreach($lista['lista'] as $item){
    $plataformas = $games->getConsoles($item['id']); ?>
    <div class="game-precos">
        <figure class="icone-game-titulo">
            <?php if(!empty($item['iconUrl'])){?><img src="<?=$item['iconUrl']?>" alt="<?=$item['title']?>"><?php }?>
        </figure>
        <div class="title">
          <a href="<?=$this->getSite('url') . 'games/' . $item['url'] . '/'?>"><?=$item['title']?></a>
        </div>
        <div class="store"><a href="<?=(isset($item['steam'])) ? $item['steam'] : '#'?>" target="_blank"><?=(isset($item['price']['steam'])) ? $item['price']['steam']['final_formatted'] : '--'?></a></div>
        <div class="store"><a href="<?=(isset($item['psn'])) ? $item['psn'] : '#'?>" target="_blank"><?=(isset($item['price']['psn'])) ? $item['price']['psn']['final_formatted'] : '--'?></div>
        <div class="store"><a href="<?=(isset($item['apple_iphone'])) ? $item['apple_iphone'] : '#'?>" target="_blank"><?=(isset($item['price']['iphone'])) ? $item['price']['iphone']['final_formatted'] : '--'?></a></div>
        <div class="store"><a href="<?=(isset($item['nintendo_link'])) ? $item['nintendo_link'] : '#'?>" target="_blank"><?=(isset($item['price']['nintendo'])) ? $item['price']['nintendo']['final_formatted'] : '--'?></a></div>
    </div>
<?php } ?>