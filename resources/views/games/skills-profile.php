<section class="sec-principal corpo-conteudo">
    <div class="container">
        <div class="row">
            <section class="col-md-8 col-principal">
                <h3 class="margin-neutro">
                  <?=$skills['list'][0]['title']?>
                  <span class="subtitulo">Habilidade em <?=$game['title']?> </span>
                </h3>
                <div class="row">
                    <div class="col-md-12 hide-arrows">
                        <?php foreach($skills['list'] as $item){?>
                        <div class="container proto-table">
                            <?=$this->damnTable($item, $config, 'json_skills_list', $game['url']); ?>
                        </div>
                        <div class="divisor-line"></div>
                        <?php }?>
                    </div>
                </div>
                <h3 class="margin-neutro">
                    Alternativas para <?=$skills['list'][0]['title']?>
                    <span class="subtitulo">habilidades que podem servir como alteranativas para <?=$skills['list'][0]['title']?>em <?=$game['title']?>. </span>
                </h3>
                <div class="row">
                    <div class="col-md-12 hide-arrows">
                        <?php foreach($extraItems['list'] as $weaponx){?>
                            <div class="container proto-table">
                                <?=$this->damnTable($weaponx, $config, 'json_skills_list', $game['url']); ?>
                            </div>
                            <div class="divisor-line"></div>
                        <?php }?>
                    </div>
                </div>
            </section>
            <aside class="col-lg-4">                  
              <?php foreach($dc as $content){?>
              <section class="bloco-lateral">
                  <h3>
                      <?=$content['title']?>
                      <span class="subtitulo"><?=$content['subtitle']?></span>
                  </h3>
                  <div class="row">
                      <div class="col-md-12">
                          <div class="bloco-conteudo-dinamico  text-format">
                              <?=$this->TextToLink($content['content'], $game['url'])?>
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
<script>
    docReady(function() {
        params = {
            maq: '<?=$game['url']?>',
            game:<?=$game['id']?>,
            category:'<?=$category?>',
            baseUrl: "<?="$_SERVER[REQUEST_URI]"?>"
        }

        contextSearch(site_url() + 'crystal/context/skills/', function(_json, query){
            if(_json.total > 0){
                cj('#damnList').html(_json.html);
            }else{
                cj('#damnList').html('<div class="alerta">Nenhum resultado encontrado.</div>');
            }
            cj('.paginacao-bloco .total .num-total').html((_json.total == 1) ? '1 magia encontrada.' : _json.total + ' magias encontradas.');
            Crystalize();
            tooltipUp();
            if(query.q.rim() == ''){
                cj('#paginacao-mostrar').show();
                paginacao.init({
                    elemento: '#paginacao-mostrar', 
                    qtdTotal: <?=$itens['count']['total']?>, 
                    selecionado: 1,
                    qtdNumeros: 5,
                    link: true,
                    qtdPorPagina:<?=QTDPORPAGINA?>
                });
            }
        }, params);

        paginacao.init({
            elemento: '#paginacao-mostrar', 
            qtdTotal: <?=$itens['count']['total']?>, 
            selecionado: <?=(defined('PAGINA')) ? PAGINA : 1?>,
            qtdNumeros: 5,
            link: true,
            qtdPorPagina:<?=QTDPORPAGINA?>
        });
        
    });  


</script>
