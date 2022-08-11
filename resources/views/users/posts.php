<script src="<?=$this->getSite('url')?>resources/js/components/forms/comment/form-comment.js<?php if($_SERVER['HTTP_HOST'] == 'localhost'){echo '?v=' . rand(0, 999999);}else{echo '?v=' . CGV; }?>"></script>
<script src="<?=$this->getSite('url')?>resources/js/components/boards/board-body.js<?php if($_SERVER['HTTP_HOST'] == 'localhost'){echo '?v=' . rand(0, 999999);}else{echo '?v=' . CGV; }?>"></script>
<section class="sec-principal corpo-conteudo posts-usuarios">
    <div class="container">
        <div class="row">
            <section class="col-md-8 gameByUsers">
                <h3 class="margin-neutro">
                    Meus Posts
                    <span class="subtitulo">Posts iniciados por <?=$usuario['username']?>.</span>
                </h3>
                <div class="row">
                  <div id="crystalBoard">
                    <crystal-board :filter_user="<?=$usuario['id']?>" layout="userProfile" :area="<?=(empty($area) ? 0 : $area)?>" :board="<?=(empty($board) ? '0' : $board)?>" site_url="<?=$this->getSite('url')?>" :user_id="'<?=(isset($_SESSION['users_id']) ? $_SESSION['users_id'] : '')?>'" :user_avatar="'<?=(isset($_SESSION['avatar']) ? $_SESSION['avatar'] : '')?>'"></crystal-board>
                  </div>
                  <script>
                    docReady(function(event) {
                      var crystalBoard = new Vue({
                        el: '#crystalBoard'
                      })
                    });
                  </script>
                </div>
            </section>
            <aside class="col-lg-4">
                <section class="bloco-lateral menu-inside">
                    <h3>
                        Informações
                        <span class="subtitulo">Informações sobre <?=$usuario['username']?>.</span>
                    </h3>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="bloco-lat-conteudo info-table divisor-top" id="sinopse-game">
                                <div class="line">
                                    <div class="header">Nome</div>
                                    <div class="info">
                                        <?=(!empty($usuario['name'])) ? $usuario['name'] : '<i>Não informado</i>'?>
                                    </div>
                                </div>
                                <div class="line">
                                    <div class="header">Sexo</div>
                                    <div class="info"> <?php 
                                        echo ($usuario['sex'] == 'M' ? 'Masculino' : ''); 
                                        echo ($usuario['sex'] == 'F' ? 'Feminino' : '');
                                        echo ($usuario['sex'] == 'I' ? 'Sem gênero definido' : '');
                                        echo (empty($usuario['sex']) || $usuario['sex'] == 'u' ? '<i>Não informado</i>' : '');
                                    ?></div>
                                </div>
                                <div class="line">
                                    <div class="header">Nascimento</div>
                                    <div class="info">
                                        <?=(!empty($usuario['birthday'])) ? $this->dateFormat($usuario['birthday']) . ' (' . $this->timeElapsed($usuario['birthday']) . ')'  : '<i>Não informado</i>'?>
                                    </div>
                                </div>
                                <div class="line">
                                    <div class="header">Cidade</div>
                                    <div class="info">
                                        <?=(!empty($usuario['city'])) ? $usuario['city'] : '<i>Não informado</i>'?>
                                    </div>
                                </div>
                                <div class="line">
                                    <div class="header">Biografia</div>
                                    <div class="info">
                                        <?=(!empty($usuario['biografy']) && $usuario['biografy'] !== 'null') ? $usuario['biografy'] : '<i>Não informado</i>'?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>              
                <?php if (
                    (isset($usuario['social']['playstation']) && !empty($usuario['social']['playstation'])) ||
                    (isset($usuario['social']['xbox']) && !empty($usuario['social']['xbox'])) ||
                    (isset($usuario['social']['nintendo']) && !empty($usuario['social']['nintendo'])) ||
                    (isset($usuario['social']['steam']) && !empty($usuario['social']['steam']))
                ) {?>
                <section class="bloco-lateral menu-inside">
                    <h3>
                        IDs em Videogames
                        <span class="subtitulo">Game IDs de  <?=$usuario['username']?>.</span>
                    </h3>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="bloco-lat-conteudo game-ids">
                                <div class="row">
                                    <?php if(isset($usuario['social']['playstation']) && !empty($usuario['social']['playstation'])){?>
                                        <div class="col-md-6 col-12">
                                            <span class="icone" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="PlayStation ID de <?=$usuario['username']?>"><i class="bi bi-playstation"></i></span>
                                            <span class="texto-plat"><?=$usuario['social']['playstation']?></span>
                                        </div>
                                    <?php }?>
                                    <?php if(isset($usuario['social']['xbox']) && !empty($usuario['social']['xbox'])){?>
                                        <div class="col-md-6 col-12">
                                            <span class="icone" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Xbox ID de <?=$usuario['username']?>"><i class="bi bi-xbox"></i></span>
                                            <span class="texto-plat"><?=$usuario['social']['xbox']?></span>
                                        </div>
                                    <?php }?>
                                    <?php if(isset($usuario['social']['nintendo']) && !empty($usuario['social']['nintendo'])){?>
                                        <div class="col-md-6 col-12">
                                            <span class="icone" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Nintendo Friend Code de <?=$usuario['username']?>"><i class="bi bi-nintendo-switch"></i></span>
                                            <span class="texto-plat"><?=$usuario['social']['nintendo']?></span>
                                        </div>
                                    <?php }?>
                                    <?php if(isset($usuario['social']['steam']) && !empty($usuario['social']['steam'])){?>
                                        <div class="col-md-6 col-12">
                                            <span class="icone" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Steam ID de <?=$usuario['username']?>"><i class="bi bi-steam"></i></span>
                                            <span class="texto-plat"><?=$usuario['social']['steam']?></span>
                                        </div>
                                    <?php }?>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
                <?php }?>                  
                <?php if (
                    (isset($usuario['social']['facebook']) && !empty($usuario['social']['facebook'])) ||
                    (isset($usuario['social']['twitter']) && !empty($usuario['social']['twitter'])) ||
                    (isset($usuario['social']['instagram']) && !empty($usuario['social']['instagram'])) ||
                    (isset($usuario['social']['youtube']) && !empty($usuario['social']['youtube'])) ||
                    (isset($usuario['social']['twitch']) && !empty($usuario['social']['twitch'])) ||
                    (isset($usuario['social']['site']) && !empty($usuario['social']['site']))
                ) {?>
                <section class="bloco-lateral menu-inside">
                    <h3>
                        Redes Sociais
                        <span class="subtitulo">Redes sociais de  <?=$usuario['username']?>.</span>
                    </h3>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="bloco-lat-conteudo social-net">
                                <div class="block-of-nets">
                                    <?php if(isset($usuario['social']['facebook']) && !empty($usuario['social']['facebook'])){?><a href="<?=$usuario['social']['facebook']?>" class="facebook" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Facebook de <?=$usuario['username']?>"><i class="bi bi-facebook"></i></a><?php }?>
                                    <?php if(isset($usuario['social']['twitter']) && !empty($usuario['social']['twitter'])){?><a href="<?=$usuario['social']['twitter']?>" class="twitter" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Twitter de <?=$usuario['username']?>"><i class="bi bi-twitter"></i></a><?php }?>
                                    <?php if(isset($usuario['social']['instagram']) && !empty($usuario['social']['instagram'])){?><a href="<?=$usuario['social']['instagram']?>" class="instagram" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Instagram de <?=$usuario['username']?>"><i class="bi bi-instagram"></i></a><?php }?>
                                    <?php if(isset($usuario['social']['youtube']) && !empty($usuario['social']['youtube'])){?><a href="<?=$usuario['social']['youtube']?>" class="youtube" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Youtube de <?=$usuario['username']?>"><i class="bi bi-youtube"></i></a><?php }?>
                                    <?php if(isset($usuario['social']['twitch']) && !empty($usuario['social']['twitch'])){?><a href="<?=$usuario['social']['twitch']?>" class="twitch" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Twitch de <?=$usuario['username']?>"><i class="bi bi-twitch"></i></a><?php }?>
                                    <?php if(isset($usuario['social']['site']) && !empty($usuario['social']['site'])){?><a href="<?=$usuario['social']['site']?>" class="site" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Site/Blog de <?=$usuario['username']?>"><i class="bi bi-link-45deg"></i></a><?php }?>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
                <?php }?>
            </aside>
        </div>
    </div>
</section>
