<?php foreach($lista['lista'] as $item){
    $plataformas = $games->getConsoles($item['id']); ?>
    <div class="game-precos">
        <figure class="icone-game-titulo">
            <?php if(!empty($item['iconUrl'])){?><img src="<?=$item['iconUrl']?>" alt="<?=$item['title']?>"><?php }?>
            <?php if((isset($item['price']['steam']) && $item['price']['steam']['discount_percent'] > 0) || 
                     (isset($item['price']['psn']) && $item['price']['psn']['discount_percent'] > 0) || 
                     (isset($item['price']['iphone']) && $item['price']['iphone']['discount_percent'] > 0) || 
                     (isset($item['price']['nintendo']) && $item['price']['nintendo']['discount_percent'] > 0)){?>
                <span class="discount-alert" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Game com desconto"><i class="bi bi-exclamation-octagon-fill"></i></span>
                <?php }?>
        </figure>
        <div class="title">
          <a href="<?=$this->getSite('url') . 'games/' . $item['url'] . '/'?>"><?=$item['title']?></a>
        </div>        
        <div class="store"><?php if(isset($item['price']['steam'])){?><a href="<?=(isset($item['steam'])) ? $item['steam'] : '#'?>" class="<?=($item['price']['steam']['discount_percent'] > 0) ? 'discount' : ''?>" target="_blank"><?=$item['price']['steam']['final_formatted']?></a><?php }else{?>--<?php }?></div>
        <div class="store"><?php if(isset($item['price']['psn'])){?><a href="<?=(isset($item['psn'])) ? $item['psn'] : '#'?>" class="<?=($item['price']['psn']['discount_percent'] > 0) ? 'discount' : ''?>" target="_blank"><?=$item['price']['psn']['final_formatted']?></a><?php }else{?>--<?php }?></div>
        <div class="store"><?php if(isset($item['price']['apple_iphone'])){?><a href="<?=(isset($item['apple_iphone'])) ? $item['apple_iphone'] : '#'?>" class="<?=($item['price']['iphone']['discount_percent'] > 0) ? 'discount' : ''?>" target="_blank"><?=$item['iphone']['iphone']['final_formatted']?></a><?php }else{?>--<?php }?></div>
        <div class="store"><?php if(isset($item['price']['nintendo'])){?><a href="<?=(isset($item['nintendo_link'])) ? $item['nintendo_link'] : '#'?>" class="<?=($item['price']['nintendo']['discount_percent'] > 0) ? 'discount' : ''?>" target="_blank"><?=$item['price']['nintendo']['final_formatted']?></a><?php }else{?>--<?php }?></div>
    </div>
<?php } ?>