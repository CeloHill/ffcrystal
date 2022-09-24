<header class="container-fluid topo-interno game-profile-header" style="background-image: url(<?=(!empty($game['img_top_url'])) ? $game['img_top_url'] : ''?>)">
    <div class="inner-shadow">
        <div class="container">
            <div class="col-md-12 flex-box">
                <div class="info">
                    <?php if(isset($game['main_art_url'])){?>                        
                    <div class="box">
                        <img src="<?=$game['main_art_url']?>" alt="<?=$game['title']?>">
                        <?php if(isset($game['score'])){?>
                            <a class="nota-mobile-oficial" href="<?=$this->getSite('url') . 'games/' . $game['url']?>/analise/"><span >Nota oficial - <?=$game['score']?></span></a>
                        <?php }?>
                    </div>
                    <?php }?>
                    <h1 class="titulo" id="titulo-game">
                        <?=$game['title']?>
                    </h1>
                </div>
                <div class="block-info-grades">
                    <?php if(isset($_SESSION['system_users_id']) && $_SESSION['system_users_id'] == 1){?>
                        <a href="<?=$this->getSite('backstage') . '/?#/games/games/' . $game['id'] . '/edit/'?>" target="_blank"><i class="backstage-button opt bi bi-grid-1x2-fill"></i></a>
                    <?php } if(!isset($game['launch']) || (isset($game['launch']) && !$game['launch'])){?>
                    <div class="report-holder"> 
                        <div class="report"> 
                            <div class="bar-holder-report">
                                <div class="bar" style="height: <?=$game['report']['1']?>;"></div>
                            </div>
                            <div class="bar-holder-report">
                                <div class="bar" style="height: <?=$game['report']['2']?>;"></div>
                            </div>
                            <div class="bar-holder-report">
                                <div class="bar" style="height: <?=$game['report']['3']?>;"></div>
                            </div>
                            <div class="bar-holder-report">
                                <div class="bar" style="height: <?=$game['report']['4']?>;"></div>
                            </div>
                            <div class="bar-holder-report">
                                <div class="bar" style="height: <?=$game['report']['5']?>;"></div>
                            </div>
                            <div class="bar-holder-report">
                                <div class="bar" style="height: <?=$game['report']['6']?>;"></div>
                            </div>
                            <div class="bar-holder-report">
                                <div class="bar" style="height: <?=$game['report']['7']?>;"></div>
                            </div>
                            <div class="bar-holder-report">
                                <div class="bar" style="height: <?=$game['report']['8']?>;"></div>
                            </div>
                            <div class="bar-holder-report">
                                <div class="bar" style="height: <?=$game['report']['9']?>;"></div>
                            </div>
                            <div class="bar-holder-report">
                                <div class="bar" style="height: <?=$game['report']['10']?>;"></div>
                            </div>
                        </div>
                        <div class="report-total">
                            <?=$game['report']['total']?> votos
                        </div>
                    </div>
                    <?php }?>
                    <div class="block-scores">
                    <?php if(isset($game['score'])){?>
                        <div class="nota-analise big circulo" data-score="<?php $s = explode(',', $game['score']); $s = implode('.', $s); echo $s;?>">
                            <a href="<?=$this->getSite('url') . 'games/' . $game['url']?>/analise/"><span class="score-type oficial">Oficial</span></a>
                        </div>      
                    <?php }elseif(!isset($game['launch']) || !$game['launch']){ ?>
                        <div class="nota-analise big circulo" data-score="number">
                            <span class="score-type oficial">Oficial</span>
                        </div>
                    <?php }if(isset($game['internet_score']) && $game['internet_score'] !== false){?>
                        <div class="nota-analise big circulo midia" data-thick="3" data-size="80" data-score="<?php $s = explode(',', round($game['internet_score'], 2)); $s = implode('.', $s); echo $s;?>">
                            <?php if(isset($game['score'])){?>
                                <a href="<?=$this->getSite('url') . 'games/' . $game['url']?>/analise/internet/"><span class="score-type" style="margin-top: 13px;">Crítica</span></a>
                            <?php }else{?>
                                <span><span class="score-type" style="margin-top: 13px;">Crítica</span></span>
                            <?php }?>
                        </div>           
                    <?php }elseif(!isset($game['launch']) || !$game['launch']){ ?>
                        <div class="nota-analise big circulo midia" data-score="">
                            <span><span class="score-type" style="margin-top: 13px;">Crítica</span></span>
                        </div> 
                    <?php }?>
                    <?php if(isset($game['users_score']) && $game['users_score'] !== false){?>
                        <div class="nota-analise big circulo midia" data-thick="3" data-size="80" data-score="<?php $s = explode(',', round($game['users_score'], 2)); $s = implode('.', $s); echo $s;?>">
                            <?php if(isset($game['score'])){?>
                                <span class="score-type" style="margin-top: 13px;">Usuários</span>
                            <?php }else{?>
                                <span><span class="score-type" style="margin-top: 13px;">Usuários</span></span>
                            <?php }?>
                        </div>  
                    <?php }elseif(!isset($game['launch']) || !$game['launch']){ ?>
                        <div class="nota-analise big circulo midia" data-score="">
                            <span><span class="score-type" style="margin-top: 13px;">Usuários</span></span>
                        </div>     
                    <?php }?>
                    <?php  if(isset($game['launch']) && $game['launch'] !== false){?>
                        <div id="clock" data-release="<?=$game['launch']?>" class="contador"></div> 
                    <?php }?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
<section class="menu-corpo">
    <div class="inner-menu">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <nav class="boxmenu tabs">
                        <span class="opt-menu-mobile"><i class="bi bi-list"></i>Menu Game</span>
                        <ul class="-primary box-shadow <?=$game['menu']['total'] > 5 ? 'menu-full': ''?> ">
                            <?php if(!isset($_SESSION['users_id'])){?>
                                <li class="addbt" data-bs-toggle="tooltip" data-bs-placement="top" style="width:57px" data-bs-title="Faça Login">
                                    <span class="selecionado">
                                        <span class="bloco"> 
                                            <i class="bi bi-controller"></i>
                                            <i class="bi bi-shield-lock log-icone"></i>
                                        </span>
                                    </span>
                                </li>
                            <?php }else{?>
                                <crystal-add-game-list game="<?=$game['id']?>" id="crystalAddGameList" style="width:57px"></crystal-add-game-list>
                            <?php }?>
                                                                              <li class="menu-principal-game-p <?=(AREA == 'capa') ? 'selecionado' : ''?>"><a title="Capa" href="<?=$this->getSite('url') . 'games/' . $game['url']?>/"><span class=text-block>Capa</span></a></li>
                            <?php if($game['menu']['Analise']['show']){?>     <li class="menu-principal-game-p <?=(AREA == 'analise') ? 'selecionado' : ''?>"><a title="Análise" href="<?=$this->getSite('url') . 'games/' . $game['url']?>/analise/"><span class=text-block>Análise</span></a></li><?php }?>
                            <?php if($game['menu']['Expansoes']['show']){?>   
                                <li class="menu-principal-game-p open-submenu">
                                    <a title="Expansões" href="#"><span class=text-block>Expansões<span style="margin-left: 10px;"><i class="bi bi-chevron-down"></i></span></span></a>
                                    <ul class="submenu menu-expansao">
                                        <?php foreach($game['menu']['Expansoes']['lista'] as $expansao){?>
                                        <li class="menu-expansao-in"><a title="Expansões" href="<?=$this->getSite('url') . 'games/' . $expansao['url'] . '/'?>"><span class=text-block><?=$expansao['title']?></span></a></li>
                                        <?php }?>
                                    </ul>
                                </li>
                            <?php }?>
                            <?php if($game['menu']['DLCs']['show']){?>   
                                <li class="menu-principal-game-p open-submenu">
                                    <a title="DLCs" href="#">DLCs<span style="margin-left: 10px;"><i class="bi bi-chevron-down"></i></span></a>
                                    <ul class="submenu menu-expansao">
                                        <?php foreach($game['menu']['DLCs']['lista'] as $expansao){?>
                                        <li class="menu-expansao-in"><a title="Expansões" href="<?=$this->getSite('url') . 'games/' . $expansao['url'] . '/'?>"><span class=text-block><?=$expansao['title']?></span></a></li>
                                        <?php }?>
                                    </ul>
                                </li>
                            <?php }?>
                            <?php if($game['menu']['Detonado']['show']){?>    <li class="menu-principal-game-p <?=(AREA == 'detonado') ? 'selecionado' : ''?>"><a title="Detonado" href="<?=$this->getSite('url') . 'games/' . $game['url']?>/detonado/"><span class=text-block>Detonado</span></a></li><?php }?>
                            <?php if($game['menu']['Trofeus']['show']){?>     <li class="menu-principal-game-p <?=(strtolower(AREA) == 'trofeus') ? 'selecionado' : ''?>"><a title="Troféus" href="<?=$this->getSite('url') . 'games/' . $game['url']?>/trofeus/"><span class=text-block>Troféus</span></a></li><?php }?>
                            <?php if($game['menu']['Personagens']['show']){?> <li class="menu-principal-game-p <?=(strtolower(AREA) == 'personagens') ? 'selecionado' : ''?>"><a title="Personagens" href="<?=$this->getSite('url') . 'games/' . $game['url']?>/personagens/"><span class=text-block>Personagens</span></a></li><?php }?>
                            <?php if($game['menu']['Jobs']['show']){?>        <li class="menu-principal-game-p <?=(AREA == 'jobs') ? 'selecionado' : ''?>"><a title="Jobs" href="<?=$this->getSite('url') . 'games/' . $game['url']?>/jobs/"><span class=text-block>Jobs</span></a></li><?php }?>
                            <?php if($game['menu']['Summons']['show']){?>     <li class="menu-principal-game-p <?=(AREA == 'summons') ? 'selecionado' : ''?>"><a title="<?=$game['menu']['Summons']['name']?>" href="<?=$this->getSite('url') . 'games/' . $game['url']?>/summons/"><span class=text-block><?=$game['menu']['Summons']['name']?></span></a></li><?php }?>
                            <?php if($game['menu']['Habilidades']['show']){?> <li class="menu-principal-game-p <?=(AREA == 'habilidades') ? 'selecionado' : ''?>"><a title="Habilidades" href="<?=$this->getSite('url') . 'games/' . $game['url']?>/habilidades/"><span class=text-block>Habilidades</span></a></li><?php }?>
                            <?php if($game['menu']['Itens']['show']){?>       <li class="menu-principal-game-p <?=(AREA == 'itens') ? 'selecionado' : ''?>"><a title="Itens" href="<?=$this->getSite('url') . 'games/' . $game['url']?>/itens/"><span class=text-block>Itens</span></a></li><?php }?>
                            <?php if($game['menu']['Equipamentos']['show']){?><li class="menu-principal-game-p <?=(AREA == 'equipamentos' || AREA == 'acessorios' || AREA == 'armas') ? 'selecionado' : ''?>"><a title="<?=$game['menu']['Equipamentos']['name']?>" href="<?=$this->getSite('url') . 'games/' . $game['url']?>/<?=$game['menu']['Equipamentos']['url']?>/"><span class=text-block><?=$game['menu']['Equipamentos']['name']?></span></a></li><?php }?>
                            <?php if($game['menu']['Licencas']['show']){?><li class="menu-principal-game-p <?=(AREA == 'Licencas') ? 'selecionado' : ''?>"><a title="Licenças" href="<?=$this->getSite('url') . 'games/' . $game['url'] . '/licencas/';?>"><span class=text-block>Licenças</span></a></li><?php }?>
                            <?php if($game['menu']['Inimigos']['show']){?>    <li class="menu-principal-game-p <?=(AREA == 'inimigos') ? 'selecionado' : ''?>"><a title="Inimigos" href="<?=$this->getSite('url') . 'games/' . $game['url']?>/inimigos/"><span class=text-block>Inimigos</span></a></li><?php }?>
                            <?php if($game['menu']['Soundtracks']['show']){?> <li class="menu-principal-game-p <?=(AREA == 'soundtracks') ? 'selecionado' : ''?>"><a title="Soundtracks" href="<?=$this->getSite('url') . 'games/' . $game['url']?>/soundtracks/"><span class=text-block>Soundtracks</span></a></li><?php }?>
                            <?php if($game['menu']['Magias']['show']){?>      <li class="menu-principal-game-p <?=(AREA == 'magias') ? 'selecionado' : ''?>"><a title="<?=$game['menu']['Magias']['name']?>"  href="<?=$this->getSite('url') . 'games/' . $game['url']?>/magias/"><span class=text-block><?=$game['menu']['Magias']['name']?></span></a></li><?php }?>
                            <?php if($game['menu']['Locais']['show']){?>      <li class="menu-principal-game-p <?=(AREA == 'locais') ? 'selecionado' : ''?>"><a title="Locais" href="<?=$this->getSite('url') . 'games/' . $game['url']?>/locais/"><span class=text-block>Locais</span></a></li><?php }?>
                            <?php if($game['menu']['Mapa']['show']){?>        <li class="menu-principal-game-p <?=(AREA == 'mapa') ? 'selecionado' : ''?>"><a title="Mapa" href="<?=$this->getSite('url') . 'games/' . $game['url']?>/mapa/"><span class=text-block>Mapa</span></a></li><?php }?>
                            <?php if($game['menu']['Guias']['show']){?>       <li class="menu-principal-game-p <?=(AREA == 'guias') ? 'selecionado' : ''?>"><a title="Guias" href="<?=$this->getSite('url') . 'games/' . $game['url']?>/guias/"><span class=text-block>Guias</span></a></li><?php }?>
                            <?php if($game['menu']['Videos']['show']){?>      <li class="menu-principal-game-p <?=(AREA == 'videos') ? 'selecionado' : ''?>"><a title="Vídeos" href="<?=$this->getSite('url') . 'games/' . $game['url']?>/videos/"><span class=text-block>Vídeos</span></a></li><?php }?>
                            <?php if($game['menu']['Galerias']['show']){?>    <li class="menu-principal-game-p <?=(AREA == 'galerias') ? 'selecionado' : ''?>"><a title="Galerias" href="<?=$this->getSite('url') . 'games/' . $game['url']?>/galerias/"><span class=text-block>Galerias</span></a></li><?php }?>
                            <?php if($game['menu']['Imagens']['show']){?>    <li class="menu-principal-game-p <?=(AREA == 'galerias' && CATEGORIA == '1') ? 'selecionado' : ''?>"><a title="Galerias" href="<?=$this->getSite('url') . 'games/' . $game['url']?>/galerias/categoria/imagens/1/"><span class=text-block>Imagens</span></a></li><?php }?>
                            <?php if($game['menu']['Artworks']['show']){?>    <li class="menu-principal-game-p <?=(AREA == 'galerias' && CATEGORIA == '2') ? 'selecionado' : ''?>"><a title="Galerias" href="<?=$this->getSite('url') . 'games/' . $game['url']?>/galerias/categoria/artworks/2/"><span class=text-block>Artworks</span></a></li><?php }?>
                            <?php if($game['menu']['Logos']['show']){?>    <li class="menu-principal-game-p <?=(AREA == 'galerias' && CATEGORIA == '3') ? 'selecionado' : ''?>"><a title="Galerias" href="<?=$this->getSite('url') . 'games/' . $game['url']?>/galerias/categoria/logos/3/"><span class=text-block>Logos</span></a></li><?php }?>
                            <?php if($game['menu']['Artigos']['show']){?>     <li class="menu-principal-game-p last-opt <?=(AREA == 'noticias') ? 'selecionado' : ''?>"><a title="Artigos" href="<?=$this->getSite('url') . 'games/' . $game['url']?>/noticias/"><span class=text-block>Artigos</span></a></li><?php }?>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</section>
<script>
    const container    = document.querySelector('.tabs')
    const primary      = container.querySelector('.-primary')
    const primaryItems = container.querySelectorAll('.-primary > li:not(.-more):not(.menu-expansao):not(.menu-expansao-in)')
    const getPaddings  = container.querySelector('.-primary > li:not(.-more):not(.menu-expansao):not(.menu-expansao-in) a')
    const extraPadding = parseInt(parseInt(window.getComputedStyle(getPaddings, null).getPropertyValue('padding-left'))+parseInt(window.getComputedStyle(getPaddings, null).getPropertyValue('padding-right')))
    
    if(primaryItems.length > 0){
        primary.insertAdjacentHTML('beforeend', `
        <li class="-more">
            <button type="button" aria-haspopup="true" aria-expanded="false">
                <i class="bi bi-plus-square" style="font-size: 17px;"></i></span>
            </button>
            <ul class="-secondary">
            ${primary.innerHTML}
            </ul>
        </li>
        `);

        const secondary      = container.querySelector('.-secondary')
        const secondaryItems = secondary.querySelectorAll('li')
        const allItems       = container.querySelectorAll('li')
        const LastItem       = allItems[(allItems.length-1)]
        const moreLi         = primary.querySelector('.-more')
        const moreBtn        = moreLi.querySelector('button')
        // console.log('moreBtn', moreBtn.offsetWidth, '57')
    
        moreBtn.addEventListener('click', (e) => {
            e.preventDefault()
            container.classList.toggle('--show-secondary')
            moreBtn.setAttribute('aria-expanded', container.classList.contains('--show-secondary'))
        })

        // adapt tabs

        const doAdapt = () => {
            LastItem.classList.add('last-opt')
            // reveal all items for the calculation
            allItems.forEach((item, i) => {
                item.classList.remove('--hidden')
                LastItem.classList.add('--last')
            })

            // hide items that won't fit in the Primary
            let stopWidth = moreBtn.offsetWidth
            let hiddenItems = []
            const primaryWidth = container.offsetWidth - 57 - allItems.length
            primaryItems.forEach((item, i) => {
                if(primaryWidth >= stopWidth + item.offsetWidth) {
                    if(item.firstElementChild.firstElementChild.className == 'text-block'){
                    
                    }
                    stopWidth += item.firstElementChild.firstElementChild.offsetWidth + extraPadding
                } else {
                    console.log('doAdapt', primaryWidth, item.width, stopWidth, stopWidth + item.offsetWidth, item)
                    item.classList.add('--hidden')
                    LastItem.classList.remove('--last')
                    hiddenItems.push(i)
                }
            })
            
            // toggle the visibility of More button and items in Secondary
            if(!hiddenItems.length) {
                moreLi.classList.add('--hidden')
                LastItem.classList.add('--last')
                container.classList.remove('--show-secondary')
                moreBtn.setAttribute('aria-expanded', false)
            } else {  
                secondaryItems.forEach((item, i) => {
                    if(!hiddenItems.includes(i)) {
                        item.classList.add('--hidden')
                    }
                })
            }
        }

        doAdapt() // adapt immediately on load
        window.addEventListener('resize', doAdapt) // adapt on window resize

        // hide Secondary on the outside click

        document.addEventListener('click', (e) => {
            let el = e.target
            while(el) {
                if(el === secondary || el === moreBtn) {
                    return;
                }
                el = el.parentNode
            }
            container.classList.remove('--show-secondary')
            moreBtn.setAttribute('aria-expanded', false)
        })
    }


    docReady(function(event) {
        //circulos de analises
        var notas = cj('.nota-analise').all();
        console.log(notas);
        if(notas !== undefined){
            notas.forEach(function(nota){
                var score = cj(nota).attr('data-score');
                console.log('score', score)
                if(score > 0) {
                    new CircleProgress(nota, {
                        min: 1,
                        max: 10,
                        value: score,
                        textFormat: 'value',
                        indeterminateText: '--'
                    });                
                }else{
                    new CircleProgress(nota, {
                        min: 1,
                        max: 10,
                        textFormat: 'value',
                        indeterminateText: '--'
                    });                
                }
            });
        }

        //contadores
        setInterval(countdown, 1000);

        <?php if(isset($_SESSION['users_id'])){?>
        var gameList = new Vue({
            el: '#crystalAddGameList'
        });
        <?php }?>
    });
</script>

<?=$corpo_game?>