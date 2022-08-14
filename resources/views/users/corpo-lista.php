<header class="container-fluid topo-interno conteudo-geral" style="background-image: url('<?=$this->getSite('url')?>/resources/images/topo-geral/topo-<?=(random_int(0,10))?>.jpg')">
    <div class="inner-shadow">
        <div class="container">
            <div class="col-md-12">
                <div class="info">
                    <h1 class="titulo" id="titulo-game">
                        Membros
                    </h1>
                </div>       
            </div>
        </div>
    </div>
</header>
<section class="menu-corpo conteudo">
    <div class="inner-menu">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    
                </div>
            </div>
        </div>
    </div>
</section>

<section class="sec-principal corpo-conteudo">
    <div class="container">
        <div class="row">
            <section class="col-md-8 col-principal">
                <h3 class="margin-neutro">
                    Membros
                    <span class="subtitulo">
                        Usuários da nossa comunidade
                    </span>
                </h3>
                <div class="row">
                    <div class="col-md-12">
                        <!-- <div class="table-filter-field">
                            <div class="bloco-float-search">
                                <input id="context-search" placeholder="Procurar Análises">
                                <span class="bt-pesquisa"><i class="bi bi-search"></i></span>
                                <span class="bt-fechar"><i class="bi bi-x"></i></span>
                            </div>  
                        </div> -->
                      <?php foreach($users['lista'] as $user){
                        $level = $this->level($user['exp']);
                        $user['level'] = $level['level'];
                        $user['level_perc'] = intval(((($level['next'] - $level['prev']) > 0) ? (($user['exp'] * 100)/$level['next']) : 0));
                      ?>
                        <div class="user-bloco">
                          <figure class="avatar">
                            <a href="<?=$this->getSite('url') . 'membros/' . $user['username'] . '/'?>">
                              <img src="<?=(!empty($user['avatar']) ? $user['avatar'] : $this->getSite('url') . 'resources/images/no-image.png')?>">
                            </a>
                            <span class="avatar-level" data-bs-toggle="tooltip" data-bs-placement="top" alt="Level: <?=$user['level']?> / <?=$user['level_perc']?>%" data-bs-title="Level: <?=$user['level']?> / <?=$user['level_perc']?>%"><?=$user['level']?></span>
                          </figure>
                          <div class="info">
                            <div class="nome">
                              <a href="<?=$this->getSite('url') . 'membros/' . $user['username'] . '/'?>"><?=(empty($user['name'])) ? $user['username'] : $user['name']?></a>
                            </div>
                            <div class="username">
                              @<?=$user['username']?>
                            </div>
                            <div class="lvl">
                                <div class="barra" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Level: <?=$user['level']?> / <?=$user['level_perc']?>%"><div class="barra-atual" style="width: <?=$user['level_perc']?>%;"></div></div>
                            </div>
                          </div>
                        </div>
                        <?php }?>
                    </div>
                </div>
                <div class="paginacao-bloco" style="margin-top: 14px;">
                    <div class="total"><i class="bi bi-border-style"></i> <span class="num-total"> <?=$users['total']?> resultados.</span></div>
                    <span id="paginacao-mostrar"></span>
                </div>
            </section>
            <aside class="col-lg-4">
                <section class="bloco-lateral menu-inside">
                    <h3>
                        Junte-se a nossa comunidade
                        <span class="subtitulo">Registre-se agora mesmo e se junte a nossa comunidade!</span>
                    </h3>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="bloco-conteudo-dinamico menu-contexto">
                                <p>A Final Fantasy Crystal tem o objetivo de construir uma comunidade para gamers que amam não apenas os games de Final Fantasy, mas todos os gamers de todas as áreas e franquias.</p>
                                <p>Junte-se a nós agora mesmo e venha viver dentro da nossa comunidade. </p>
                            </div>
                        </div>
                    </div>
                </section>                       
            </aside>
        </div>
    </div>
</section>
<script src="<?=$this->getSite('url')?>resources/js/ffc-game-lista.js<?='?v=' . CGV?>"></script>

<script>
  function forcePriceLoader(){
    cj('.bt-force-price-load').html('<div class="loader"></div>');
    const info = fetch('<?=$this->getSite('url_api')?>/api/updatePricing', {
        method:'GET'
    })
    .then((response) => response.json())
    .then((info) => {
        return info;
    });
    
    const build = async () => {
      const _json = await info;
      cj('.bt-force-price-load').addClass('delete');
    };

    build();
  }
    docReady(function() {
        tooltipUp();  
      cj('.bt-force-price-load').on('click', function(){
        forcePriceLoader();
      });
        paginacao.init({
            elemento: '#paginacao-mostrar', 
            qtdTotal: <?=$users['total']?>, 
            link: true,
            selecionado: <?=(defined('PAGINA')) ? PAGINA : 1?>,
            qtdNumeros: 5,
            qtdPorPagina:<?=QTDPORPAGINA?>
        });
    });
</script>
