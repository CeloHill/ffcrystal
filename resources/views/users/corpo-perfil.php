<header class="container-fluid topo-interno game-profile-header user-set" style="background-image:url('<?=$usuario['avatar']?>')">
    <div class="inner-shadow">
        <div class="container">
            <div class="col-md-12">
                <div class="info">
                    <div class="avatar">
                        <figure>
                            <img src="<?=(!empty($usuario['avatar']) ? $usuario['avatar'] : $this->getSite('url') . 'resources/images/no-image.png')?>" alt="<?=$usuario['username']?>">
                        </figure>
                        <?php if(isset($jogando['id'])){?>
                        <span class="gamer-playing" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Jogando <?=$jogando['title']?>"><i class="bi bi-controller"></i></span>
                        <?php }?>
                    </div>
                    <div class="usuario-info">
                        <h1><?=(!empty($usuario['name']) ? $usuario['name'] : '<span class="no-name">Usuário sem nome</span>')?><?php if($usuario['system_users_id'] > 0){?><i class="bi bi-patch-check-fill icon-verified"  data-bs-toggle="tooltip" data-bs-placement="top" alt="Usuário verificado" data-bs-title="Usuário verificado"></i><?php }?></h1>
                        <div class="nome-completo">@<?=$usuario['username']?></div>
                        <!-- <div class="linha-info">Data de Nascimento: <i>Data de Nascimento não definida</i></div> -->
                        <!-- <div class="linha-info">Sexo: Masculino</div> -->
                        <div class="lvl">
                            <div class="num">Level <?=$usuario['level']?></div>
                            <div class="barra"><div class="barra-atual" style="width: <?=$usuario['level_perc']?>%;"></div></div>
                        </div>
                        <div class="followers-numbers">
                            <span><?=($usuario['followers'] == 1) ? '<b>1</b> Seguidor' : '<b>' . $usuario['followers'] . '</b> Seguidores'?></span>
                            <span>Seguindo <b><?=$usuario['following']?></b></span>
                        </div>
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
                        <ul class="-primary box-shadow">
                            <?php if(!isset($_SESSION['users_id'])){?>
                            <li class="addbt" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Faça Login para se Conectar">
                                <span class="selecionado">
                                    <span class="bloco"> 
                                        <i class="bi bi-tropical-storm"></i>
                                        <i class="bi bi-shield-lock log-icone"></i>
                                    </span>
                                </span>
                            </li>
                            <?php }elseif($_SESSION['users_id'] === $usuario['id']){?>
                            <li class="addbt editbt gold" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Editar Profile">
                                <span class="selecionado">
                                    <span class="bloco"> 
                                        <i class="bi bi-pencil-square"></i>
                                    </span>
                                </span>
                            </li>
                            <?php }else{?>
                            <li class="gold addbt2 left" style="display: <?=($following['total'] > 0 ? 'block' : 'none') ?>;" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="<?="Deixar de seguir @{$usuario['username']}"?>">
                                <span class="selecionado">
                                    <span class="bloco"> 
                                        <i class="bi bi-tropical-storm"></i>
                                        <i class="bi bi-x-circle left-user"></i>
                                    </span>
                                </span>
                            </li>
                            <li class="gold addbt" style="display: <?=($following['total'] > 0 ? 'none' : 'block') ?>;" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="<?="Seguir @{$usuario['username']}"?>">
                                <span class="selecionado">
                                    <span class="bloco"> 
                                        <i class="bi bi-tropical-storm"></i>
                                    </span>
                                </span>
                            </li>
                            <?php }?>
                            <li class="menu-principal-game-p <?=(AREA == '') ? 'selecionado' : ''?>"><a title="Capa" href="<?=$this->getSite('url') . 'membros/' . $usuario['username'] . '/'?>">Profile</a></li>
                            <li class="menu-principal-game-p <?=(AREA == 'games') ? 'selecionado' : ''?>"><a title="Games" href="<?=$this->getSite('url') . 'membros/' . $usuario['username'] . '/games/'?>">Games</a></li>
                            <li class="menu-principal-game-p <?=(AREA == 'comunidade') ? 'selecionado' : ''?>"><a title="Posts" href="<?=$this->getSite('url') . 'membros/' . $usuario['username'] . '/posts/'?>">Posts</a></li>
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
          container.classList.add('--jsfied')
    if(primaryItems.length > 0){
        primary.insertAdjacentHTML('beforeend', `
        <li class="-more">
            <button type="button" aria-haspopup="true" aria-expanded="false">
            Mais <span style="margin-left: 10px;"><i class="bi bi-chevron-down"></i></span>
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
            const primaryWidth = container.offsetWidth
            primaryItems.forEach((item, i) => {
                if(primaryWidth >= stopWidth + item.offsetWidth) {
                    stopWidth += item.offsetWidth
                } else {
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

    function unfollow(){
        cj('.addbt2.left').on('click', function(){
            const info = fetch(site_url() + 'crystal/unfollowUser/<?=$usuario['id']?>/', {
                method:'POST'
            })
            .then((response) => response.json())
            .then((info) => {
                return info;
            });
            
            const build = async () => {
                const _json = await info;
                if(_json.success){
                    cj('.addbt2').hide();
                    cj('.addbt').show()
                }
            };
            
            build();
        })
    }

    function follow(){
        cj('.addbt').on('click', function(){
            const info = fetch(site_url() + 'crystal/followUser/<?=$usuario['id']?>/', {
                method:'POST'
            })
            .then((response) => response.json())
            .then((info) => {
                return info;
            });
            
            const build = async () => {
                const _json = await info;
                if(_json.success){
                    cj('.addbt2').show();
                    cj('.addbt').hide()
                }
            };
            
            build();
        })
    }

    docReady(function() {
        <?php if($_SESSION['users_id'] !== $usuario['id']){?>
        unfollow()
        follow()
        
        <?php }else{?>
            cj('.addbt').on('click', function(){
                cj('*[data-opt="edit"]').on('click')
            });
        <?php }?>
    });
</script>

<?=$corpoProfile?>