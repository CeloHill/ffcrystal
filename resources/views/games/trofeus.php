<section class="sec-principal corpo-conteudo">
    <div class="container">
        <div class="row">
            <section class="col-md-8 col-principal artigo-corpo">
                <?php $count = 0; foreach($trofeusGroup as $key => $trofeus){?>
                <h3 <?php if($count == 0){?>class="margin-neutro" <?php }?>>
                    <?=(empty($key)) ? 'Listagem de Troféus' : $key ?>
                    <span class="subtitulo">Lista dos troféus.</span>
                </h3>
                <div class="row">
                    <div class="col-md-12">
                        <div class="container-noticias-principal texto">
                            <?php 
                                foreach($trofeus as $trofeu){?>
                                    <div class="row-trophie-block">
                                        <div class="row-trophie">
                                            <div class="t-image">
                                                <?php if(!empty($trofeu['img'])){?>
                                                    <a href="<?=$this->getSite('url') . 'games/' . $game['url'] . '/trofeus/' . $this->url_slug($trofeu['name_en']) . '/' . $trofeu['id'] . '/'?>"><img src="<?=$trofeu['img']?>" alt="<?=(empty($trofeu['name_ptbr']) ? $trofeu['name_en'] : $trofeu['name_ptbr'])?>"></a>
                                                <?php }else{?>
                                                    <a href="<?=$this->getSite('url') . 'games/' . $game['url'] . '/trofeus/' . $this->url_slug($trofeu['name_en']) . '/' . $trofeu['id'] . '/'?>"><span class="no-image"><i class="bi bi-trophy-fill"></i></span></a>
                                                <?php }?>        
                                            </div>
                                            <div class="t-main-data">
                                                <div class="t-titulo">
                                                    <a href="<?=$this->getSite('url') . 'games/' . $game['url'] . '/trofeus/' . $this->url_slug($trofeu['name_en']) . '/' . $trofeu['id'] . '/'?>"><?=(empty($trofeu['name_ptbr']) ? $trofeu['name_en'] : $trofeu['name_ptbr'])?></a>
                                                </div>
                                                <div class="t-descricao">
                                                    <?=(empty($trofeu['requirement_ptbr']) ? $trofeu['requirement_en'] : $trofeu['requirement_ptbr'])?>           
                                                </div>
                                            </div>
                                            <div class="t-raridade">
                                                <div class="percentual"><?=$trofeu['rarity']?>%</div>
                                                <div class="texto-trophy"><?php
                                                if($trofeu['rarity'] >= 50){
                                                    echo 'Comum';
                                                }elseif($trofeu['rarity'] > 20){
                                                    echo 'Incomum';
                                                }elseif($trofeu['rarity'] > 10){
                                                    echo 'Raro';
                                                }elseif($trofeu['rarity'] > 5){
                                                    echo 'Muito Raro';
                                                }elseif($trofeu['rarity'] > 0){
                                                    echo 'Ultra Raro';
                                                }?></div>
                                            </div>
                                            <div class="t-type <?php if(!empty($trofeu['guide_ptbr']) || !empty($trofeu['guide_en'])){ echo 'img-on-top';}?>">
                                                <?php 
                                                        echo '<img alt="' . $trofeu['type'] . '" src="' . $this->getSite('url') . 'resources/images/psn-trophies/' . $trofeu['type'] . '.png">'
                                                ?>
                                            </div>
                                        </div>
                                        <?php if(!empty($trofeu['guide_ptbr']) || !empty($trofeu['guide_en'])){?>
                                        <div class="bloco-guia">
                                            <div class="t-descricao">
                                                <b>Guia</b>
                                            </div>
                                            <div class="t-descricao">
                                                <?=(empty($trofeu['guide_ptbr']) ? $trofeu['guide_en'] : $trofeu['guide_ptbr'])?>           
                                            </div>
                                        </div>
                                        <?php }?>
                                    </div>    
                                <?php }
                            ?>
                        </div>
                    </div>
                </div>
                <?php $count++; }?>
            </section>
            <aside class="col-lg-4">
                <section class="bloco-lateral menu-inside">
                    <h3>
                        Sobre os troféus
                        <span class="subtitulo">Algumas considerações</span>
                    </h3>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="bloco-conteudo-dinamico">
                                <p>Para os troféus, nós consideramos o inglês como a língua padrão. Em alguns casos a Square Enix oferece a versão português ou português brasileiro de todos os troféus, geralmente isso vem com as legendas do game. Nesse caso disponibilizamos a versão em português também.</p>
                                <p>Para os demais casos onde não existe a tradução oficial, nós traduziremos e mostraremos como você pode obter aquele troféu em específico.</p>
                                <p>A plataforma escolhida como base para a coleta de troféus é o PlayStation. PC e Xbox devem ser disponibilizados depois, porém acreditamos que seguem com a mesma lista e as mesmas regras.</p>
                            </div>
                        </div>
                    </div>                    
                </section>                    
                <section class="bloco-lateral">
                    <h3>
                        Sobre os Guias dos troféus
                        <span class="subtitulo">Muito cuidado com Spoilers</span>
                    </h3>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="bloco-conteudo-dinamico">
                                <p>Outro motivo que sempre vou pedir para você primeiro zerar e conhecer o game antes de ir atrás dos troféus é a quantidade de <b>Spoilers</b> as quais você acaba ficando exposto.</p>
                                <p>Nós sempre vamos optar por evitar ao máximo não revelar spoilers no guias, porém o próprio título do troféu pode conter Spoiler, então pedimos atenção dobrada.</p>
                            </div>
                        </div>
                    </div>                    
                </section>                    
                <?php foreach($dc as $content){?>
                <section class="bloco-lateral">
                    <h3>
                        <?=$content['title']?>
                        <span class="subtitulo"><?=$content['subtitle']?></span>
                    </h3>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="bloco-conteudo-dinamico  text-format">
                                <?=$content['content']?>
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
