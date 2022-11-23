<section class="sec-principal corpo-conteudo">
    <div class="container">
        <div class="row">
            <section class="col-md-8 col-principal">
                <h3 class="margin-neutro">
                    Preços
                    <span class="subtitulo">
                        Preços disponíveis digitalmente nas stores oficiais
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
                        <div class="game-lista">
                          <div class="game-precos header">
                              <figure class="icone-game-titulo">
                                  
                              </figure>
                              <div class="title">
                                GAME
                              </div>
                              <div class="store"><i class="bi bi-steam" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Steam"></i></div>
                              <div class="store"><i class="bi bi-playstation" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="PlayStation Network"></i></div>
                              <div class="store"><i class="bi bi-apple" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="App Store para iPhone & iPad"></i></div>
                              <div class="store"><i class="bi bi-nintendo-switch" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Nintendo eShop"></i></div>
                          </div>
                          <?=$corpoListaBlock['html']?>
                        </div>
                    </div>
                </div>
                <div class="paginacao-bloco" style="margin-top: 14px;">
                    <div class="total"><i class="bi bi-border-style"></i> <span class="num-total"><?=$corpoListaBlock['count']['total']?> resultados.</span></div>
                    <span id="paginacao-mostrar"></span>
                </div>
            </section>
            <aside class="col-lg-4">
                <section class="bloco-lateral menu-inside">
                    <h3>
                        Direto no seu E-mail!
                        <span class="subtitulo">Não perca mais nenhuma promoção!</span>
                    </h3>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="bloco-conteudo-dinamico menu-contexto">
                                <p>A Save Crystal possui um sistema automático que identificará todos games na sua lista de desejos e toda vez que um game da sua lista entrar em promoção em uma das lojas que monitoramos, você receberá diretamente no seu e-mail um alerta.</p>
                                <p>Não precisa mais ficar preocupado em acessar essa página a todo momento, basta se tornar um membro e adicionar o game na sua lista de desejos e mais nada. Você será informado de cada desconto que seu game receber.</p>
                                <p>Para adicionar um game na sua lista de desejos, basta clicar no ícone abaixo e selecionar a lista de desejos.</p>
                                <p><img src="<?=$this->getSite('url')?>resources/images/FiNO_zYWIAE3QyE.png" style="width: 100%; border-radius: 5px; border: 1px solid #e5ecef;"></p>
                                <p>Nossa API consulta os preços online de 6 em 6 horas.</p>
                            </div>
                        </div>
                    </div>
                </section>                       
                <section class="bloco-lateral menu-inside">
                    <h3>
                        Sobre os preços
                        <span class="subtitulo">Alguns pontos que vale a pena saber.</span>
                    </h3>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="bloco-conteudo-dinamico menu-contexto">
                                <p>A Save Crystal captura dinamicamente os preços dos games, informando se está em promoção ou não e se estiver, mostramos o percentual de desconto (somente no perfil do game).</p>
                                <!-- <p>Se você está procurando preços do Xbox ou Google Play (para Android), infelizmente no momento não conseguimos mostrar estes valores, pois nossas APIs não contemplam os preços dessas stores. </p>
                                <p>Caso você queira saber o valor para Xbox e sistemas com Android, visite o perfil do jogo e lá clique no link onde mostra a disponbilidade digital. Esse link levará você diretamente para o perfil do game dentro dessas stores. Lá você poderá se informar e até mesmo executar a compra do game, se assim o quiser. </p> -->
                                <p>Os preços possuem uma variação de tempo de até 6 horas. </p>
                                <?php if(isset($_SESSION['system_users_id']) && $_SESSION['system_users_id'] == 1){?>
                                  <p><span class="bt-force-price-load">Forçar atualização de preços</span></p>
                                <?php }?>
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
            qtdTotal: <?=$corpoListaBlock['count']['total']?>, 
            link: true,
            selecionado: <?=(defined('PAGINA')) ? PAGINA : 1?>,
            qtdNumeros: 5,
            qtdPorPagina:<?=QTDPORPAGINA?>
        });
    });
    // cj('#context-search').on('keyup', function(e){
    //     var query = cj(this).val();
    //     digitacao(function(){
    //         // var area  = cj('.dd3-procurar .select .opt-selecionado').attr('data-pesquisa');
    //         cj('.game-lista').html('<div class="box-table-loader"><div class="loader"></div></div>');
    //         cj('.paginacao-bloco .total .num-total').html('...');
    //         cj('#paginacao-mostrar').hide();
    //         $.ajax({
    //             type: 'POST',
    //             url: site_url() + 'crystal/context/analises/',
    //             data: 'q=' + query,
    //             dataType: 'json',
    //             success: function(retorno){
    //                 if(retorno.total > 0){
    //                     cj('.game-lista').html(retorno.html);
    //                 }else{
    //                     cj('.game-lista').html('<div class="alerta">Nenhum resultado encontrado.</div>');
    //                 }
    //                 cj('.paginacao-bloco .total .num-total').html((retorno.total == 1) ? '1 item encontrado.' : retorno.total + ' resultados.');
    //                 Crystalize();
    //                 tooltipUp();
    //                 if(query.trim() == ''){
    //                     cj('#paginacao-mostrar').show();
    //                     paginacao.init({
    //                         elemento: '#paginacao-mostrar', 
    //                         qtdTotal: <?=$corpoListaBlock['count']['total']?>, 
    //                         selecionado: 1,
    //                         qtdNumeros: 5,
    //                         link: true,
    //                         qtdPorPagina:<?=QTDPORPAGINA?>
    //                     });
    //                 }
    //                 ativarNota();
    //             }
    //         });
    //     }, 500 );
    // });
</script>
