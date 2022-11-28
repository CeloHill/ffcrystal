<?php 
    $url = explode('/', $_SERVER['REQUEST_URI']);

    function topCharacterIdentification($pos){
        $retorno = [];
        if ($pos == 1) {
            $retorno['game'] = 'Final Fantasy VII Remake';
            $retorno['char'] = 'Red XIII';
            $retorno['Copy'] = '©1997, 2019 SQUARE ENIX CO., LTD. All Rights Reserved.';
            $retorno['link'] = '/games/';
        } elseif ($pos == 2) {
            $retorno['game'] = 'Final Fantasy XV';
            $retorno['char'] = 'Ignis';
            $retorno['link'] = '/games/';
            $retorno['Copy'] = '©2016 SQUARE ENIX CO., LTD. All Rights Reserved.';
        } elseif ($pos == 3) {
            $retorno['game'] = 'Final Fantasy XV';
            $retorno['char'] = 'Cor Leonis';
            $retorno['link'] = '/games/';
            $retorno['Copy'] = '©2016 SQUARE ENIX CO., LTD. All Rights Reserved.';
        } elseif ($pos == 4) {
            $retorno['game'] = 'Final Fantasy XV';
            $retorno['char'] = 'Lunafreya';
            $retorno['link'] = '/games/';
            $retorno['Copy'] = '©2016 SQUARE ENIX CO., LTD. All Rights Reserved.';
        } elseif ($pos == 5) {
            $retorno['game'] = 'Final Fantasy VII Remake';
            $retorno['char'] = 'Cloud Strife';
            $retorno['link'] = '/games/';
            $retorno['Copy'] = '©1997, 2019 SQUARE ENIX CO., LTD. All Rights Reserved.';
        } elseif ($pos == 6) {
            $retorno['game'] = 'Final Fantasy VII Remake';
            $retorno['char'] = 'Barret Wallace';
            $retorno['link'] = '/games/';
            $retorno['Copy'] = '©1997, 2019 SQUARE ENIX CO., LTD. All Rights Reserved.';
        } elseif ($pos == 7) {
            $retorno['game'] = 'Final Fantasy VII Remake';
            $retorno['char'] = 'Tifa Lockheart';
            $retorno['link'] = '/games/';
            $retorno['Copy'] = '©1997, 2019 SQUARE ENIX CO., LTD. All Rights Reserved.';
        } elseif ($pos == 8) {
            $retorno['game'] = 'Final Fantasy VII Remake';
            $retorno['char'] = 'Aerith Gainsborough';
            $retorno['link'] = '/games/';
            $retorno['Copy'] = '©1997, 2019 SQUARE ENIX CO., LTD. All Rights Reserved.';
        } elseif ($pos == 9) {
            $retorno['game'] = 'Final Fantasy VII Remake';
            $retorno['char'] = 'Sephiroth';
            $retorno['link'] = '/games/';
            $retorno['Copy'] = '©1997, 2019 SQUARE ENIX CO., LTD. All Rights Reserved.';
        } elseif ($pos == 10) {
            $retorno['game'] = 'Final Fantasy VII Remake';
            $retorno['char'] = 'Rufus';
            $retorno['link'] = '/games/';
            $retorno['Copy'] = '©1997, 2019 SQUARE ENIX CO., LTD. All Rights Reserved.';
        } elseif ($pos == 11) {
            $retorno['game'] = 'Nier:Automata';
            $retorno['char'] = '2B e 9S';
            $retorno['link'] = '/games/';
            $retorno['Copy'] = '©SQUARE ENIX CO., LTD. All Rights Reserved.';
        } elseif ($pos == 12) {
            $retorno['game'] = 'Nier:Automata';
            $retorno['char'] = 'A2';
            $retorno['link'] = '/games/';
            $retorno['Copy'] = '©SQUARE ENIX CO., LTD. All Rights Reserved.';
        } elseif ($pos == 13) {
            $retorno['game'] = 'Nier:Automata';
            $retorno['char'] = 'Adam e Eve';
            $retorno['link'] = '/games/';
            $retorno['Copy'] = '©SQUARE ENIX CO., LTD. All Rights Reserved.';
        } elseif ($pos == 14) {
            $retorno['game'] = 'Nier:Automata';
            $retorno['char'] = 'Devola e Popola';
            $retorno['link'] = '/games/';
            $retorno['Copy'] = '©SQUARE ENIX CO., LTD. All Rights Reserved.';
        } elseif ($pos == 15) {
            $retorno['game'] = 'Tactics Ogre';
            $retorno['char'] = 'Denam Pavel';
            $retorno['link'] = '/games/';
            $retorno['Copy'] = '©SQUARE ENIX CO., LTD. All Rights Reserved.';
        } elseif ($pos == 16) {
            $retorno['game'] = 'Tactics Ogre';
            $retorno['char'] = 'Vyce Bozeck';
            $retorno['link'] = '/games/';
            $retorno['Copy'] = '©SQUARE ENIX CO., LTD. All Rights Reserved.';
        } elseif ($pos == 17) {
            $retorno['game'] = 'Persona 5';
            $retorno['char'] = 'Joker';
            $retorno['link'] = '/games/';
            $retorno['Copy'] = '©ATLUS. ©SEGA. All Rights Reserved.';
        } elseif ($pos == 18) {
            $retorno['game'] = 'Persona 5';
            $retorno['char'] = 'Morgana';
            $retorno['link'] = '/games/';
            $retorno['Copy'] = '©ATLUS. ©SEGA. All Rights Reserved.';
        } elseif ($pos == 19) {
            $retorno['game'] = 'Persona 5';
            $retorno['char'] = 'Joker e Violet';
            $retorno['link'] = '/games/';
            $retorno['Copy'] = '©ATLUS. ©SEGA. All Rights Reserved.';
        } elseif ($pos == 20) {
            $retorno['game'] = 'Persona 5';
            $retorno['char'] = 'Futaba Sakura';
            $retorno['link'] = '/games/';
            $retorno['Copy'] = '©ATLUS. ©SEGA. All Rights Reserved.';
        }

        return $retorno;
    }
    $_random = $this->getSite('logo_background');
    $topGame = topCharacterIdentification($_random);
    $topGame['random'] = $_random;
 ?>
<!DOCTYPE html>
<html lang="pt-br">
    <head>
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-2142967031161077"
     crossorigin="anonymous"></script>
        <?php if($_SERVER['HTTP_HOST'] !== 'localhost'){ ?>
        <!-- Google tag (gtag.js) -->
        <script async src="https://www.googletagmanager.com/gtag/js?id=G-XP6FRND2SC"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());

            gtag('config', 'G-XP6FRND2SC');
        </script>
        <?php }?>
        <title><?=$site['titulo']?></title>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="description" content="<?=$site['descricao']?>">
        <meta name="keywords" content="<?=$site['keywords']?>">
        <meta name="author" content="Save Crystal - Marcelo Hillesheim e Leonardo Stein Antunes Santos">
        <meta name="copyright" content="Save Crystal - Marcelo Hillesheim e Leonardo Stein Antunes Santos" />
        <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
        <meta name="resource-type" content="document">
        <meta name="revisit-after" content="2 days">
        <meta http-equiv="Content-Language" content="pt-br, en">
        <meta name="HandheldFriendly" content="true" /> 
        <meta name="robots" content="ALL">
        <meta name="referrer" content="origin">
        <meta name="theme-color" content="#151d28">
        <!-- <meta name="robots" content="max-image-preview:large"> -->
        <!-- <meta http-equiv="Content-Security-Policy" content="default-src 'self' <?=$this->getSite('url_api')?>; child-src 'self' <?=$this->getSite('url_api')?>; object-src 'self' <?=$this->getSite('url_api')?> script-src 'self' <?=$this->getSite('url_api')?>; connect-src 'self' <?=$this->getSite('url_api')?>; img-src 'self' <?=$this->getSite('url_api')?>; style-src 'self' <?=$this->getSite('url_api')?>;"> -->
        <link media="screen" href="<?=$this->getSite('url')?>resources/css/css.php<?php if($_SERVER['HTTP_HOST'] == 'localhost'){echo '?v=' . rand(0, 999999);}else{echo '?v=' . CGV; } if((isset($url[4]) && $url[4] == 'mapa') || (isset($url[3]) && $url[3] == 'mapa')){ echo '&m=t';} echo ((isset($url[2]) && $url[2] == 'games') || (isset($url[1]) && $url[1] == 'games') ? '&area=games_profile' : '')?>" type="text/css" rel="stylesheet">
        <link rel="canonical" href="<?="https://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]"?>" />
        <meta name="google-signin-client_id" content="945021511640-bed13v15tssu49dvvv7ffd8sl46gkfue.apps.googleusercontent.com">
        <meta property="og:title" content="<?=str_replace('"', "'", $site['titulo']);?>">
        <meta property="og:type" content="website">
        <meta property="og:description" content="<?=$site['descricao']?>">
        <meta property="og:site_name" content="Save Crystal">
        <meta property="og:url" content="<?="https://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]"?>">
        <meta property="og:image" content="<?=$site['share_img']?>">

        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:site" content="@thesavecrystal">
        <meta name="twitter:title" content="<?=str_replace('"', "'", $site['titulo']);?>">
        <meta name="twitter:description" content="<?=$site['descricao']?>">
        <meta name="twitter:image" content="<?=$site['share_img']?>">
        

        <link rel="icon" type="image/png" href="<?=$this->getSite('url')?>resources/images/icon-2.png" />
        <link rel="apple-touch-icon" href="<?=$this->getSite('url')?>resources/images/icon-apple-touch.png">

        <script src="<?=$this->getSite('url')?>resources/js/vue.min.js"></script>
        <script src="<?=$this->getSite('url')?>resources/js/axios_v0-19-2.min.js"></script>
        <?php if(isset($_SESSION['users_id'])){?>
        <script src="<?=$this->getSite('url')?>resources/js/vue-ctk-date-time-picker.min.js?v=1"></script>
        <script src="<?=$this->getSite('url')?>resources/js/vue-multiselect.min.js?v=1"></script>
        <script src="<?=$this->getSite('url')?>resources/js/crystal-connector.js"></script>
        <script src="<?=$this->getSite('url')?>resources/js/components/forms/switch.js<?php if($_SERVER['HTTP_HOST'] == 'localhost'){echo '?v=' . rand(0, 999999);}else{echo '?v=' . CGV; }?>"></script>
        <script src="<?=$this->getSite('url')?>resources/js/components/floating-menu.js<?php if($_SERVER['HTTP_HOST'] == 'localhost'){echo '?v=' . rand(0, 999999);}else{echo '?v=' . CGV; }?>"></script>
        <script src="<?=$this->getSite('url')?>resources/js/components/floating-modal.js<?php if($_SERVER['HTTP_HOST'] == 'localhost'){echo '?v=' . rand(0, 999999);}else{echo '?v=' . CGV; }?>"></script>
        <script src="<?=$this->getSite('url')?>resources/js/components/floating-modal-report.js<?php if($_SERVER['HTTP_HOST'] == 'localhost'){echo '?v=' . rand(0, 999999);}else{echo '?v=' . CGV; }?>"></script>
        <script src="<?=$this->getSite('url')?>resources/js/components/loader.js"></script>
        <script src="<?=$this->getSite('url')?>resources/js/components/nowPlaying/now-playing.js<?php if($_SERVER['HTTP_HOST'] == 'localhost'){echo '?v=' . rand(0, 999999);}else{echo '?v=' . CGV; }?>"></script>
        <script src="<?=$this->getSite('url')?>resources/js/components/updates/updates.js<?php if($_SERVER['HTTP_HOST'] == 'localhost'){echo '?v=' . rand(0, 999999);}else{echo '?v=' . CGV; }?>"></script>
        <script src="<?=$this->getSite('url')?>resources/js/components/user-screen.js<?php if($_SERVER['HTTP_HOST'] == 'localhost'){echo '?v=' . rand(0, 999999);}else{echo '?v=' . CGV; }?>"></script>
        <script src="<?=$this->getSite('url')?>resources/js/components/user-screen-edit.js<?php if($_SERVER['HTTP_HOST'] == 'localhost'){echo '?v=' . rand(0, 999999);}else{echo '?v=' . CGV; }?>"></script>
        <script src="<?=$this->getSite('url')?>resources/js/components/user-screen-games.js<?php if($_SERVER['HTTP_HOST'] == 'localhost'){echo '?v=' . rand(0, 999999);}else{echo '?v=' . CGV; }?>"></script>
        <script src="<?=$this->getSite('url')?>resources/js/components/user-screen-config.js<?php if($_SERVER['HTTP_HOST'] == 'localhost'){echo '?v=' . rand(0, 999999);}else{echo '?v=' . CGV; }?>"></script>
        <script src="<?=$this->getSite('url')?>resources/js/components/user-screen-social.js<?php if($_SERVER['HTTP_HOST'] == 'localhost'){echo '?v=' . rand(0, 999999);}else{echo '?v=' . CGV; }?>"></script>
        <script src="<?=$this->getSite('url')?>resources/js/components/user-screen-security.js<?php if($_SERVER['HTTP_HOST'] == 'localhost'){echo '?v=' . rand(0, 999999);}else{echo '?v=' . CGV; }?>"></script>
        <script src="<?=$this->getSite('url')?>resources/js/components/forms/datePicker.js<?php if($_SERVER['HTTP_HOST'] == 'localhost'){echo '?v=' . rand(0, 999999);}else{echo '?v=' . CGV; }?>"></script>
        <script src="<?=$this->getSite('url')?>resources/js/components/forms/modal/modal.js<?php if($_SERVER['HTTP_HOST'] == 'localhost'){echo '?v=' . rand(0, 999999);}else{echo '?v=' . CGV; }?>"></script>
        <script src="<?=$this->getSite('url')?>resources/js/components/forms/modal/modal-avatar.js<?php if($_SERVER['HTTP_HOST'] == 'localhost'){echo '?v=' . rand(0, 999999);}else{echo '?v=' . CGV; }?>"></script>
        <script src="<?=$this->getSite('url')?>resources/js/components/games/add-game-list.js<?php if($_SERVER['HTTP_HOST'] == 'localhost'){echo '?v=' . rand(0, 999999);}else{echo '?v=' . CGV; }?>"></script>
        <?php }?>
        <script src="<?=$this->getSite('url')?>resources/js/bootstrap5/popper.min.js?v=4"></script>
        <script src="<?=$this->getSite('url')?>resources/js/bootstrap5/bootstrap.min.js?v=4"></script>
        <script src="https://apis.google.com/js/api:client.js"></script>
        <?php if(
            (isset($url[4]) && $url[4] == 'personagens') || 
            (isset($url[3]) && $url[3] == 'personagens') || 
            (isset($url[4]) && $url[4] == 'jobs') || 
            (isset($url[3]) && $url[3] == 'jobs') || 
            (isset($url[4]) && $url[4] == 'summons') || 
            (isset($url[3]) && $url[3] == 'summons') || 
            (isset($url[4]) && $url[4] == 'locais') || 
            (isset($url[3]) && $url[3] == 'locais') || 
            (isset($url[4]) && $url[4] == 'mapa') || 
            (isset($url[3]) && $url[3] == 'mapa')){?>
        <script src="<?=$this->getSite('url')?>resources/js/jquery-3.6.0.min.js"></script>
        <?php }?>
        <?php if(
            (isset($url[4]) && $url[4] == 'inimigos') || 
            (isset($url[3]) && $url[3] == 'inimigos')){?>
        <script src="<?=$this->getSite('url')?>resources/js/chart.min.js?v=1"></script>
        <?php }?>
        <?php if((isset($url[2]) && $url[2] == 'games') || (isset($url[1]) && $url[1] == 'games') || (isset($url[3]) && $url[3] == 'games')){?>     
            <!-- <script src="<?=$this->getSite('url')?>resources/js/jquery-3.6.0.min.js"></script> -->
        <?php }?>
        <?php if((isset($url[4]) && $url[4] == 'personagens') || (isset($url[3]) && $url[3] == 'personagens') || (isset($url[4]) && $url[4] == 'jobs') || (isset($url[3]) && $url[3] == 'jobs')){?> 
        <script src="<?=$this->getSite('url')?>resources/js/glider.min.js"></script>
        <?php }?>    
        <?php if(defined('AREA_COMMUNITY') && (AREA_COMMUNITY == 'login' || AREA_COMMUNITY == 'registro')){?>
        <script src="<?=$this->getSite('url')?>resources/js/particles.min.js"></script>
        <?php }?>
        <script src="<?=$this->getSite('url')?>resources/js/ffc-doc.js<?php if($_SERVER['HTTP_HOST'] == 'localhost'){echo '?v=' . rand(0, 999999);}else{echo '?v=' . CGV;}?>"></script>
        <!-- <script async custom-element="amp-ad" src="https://cdn.ampproject.org/v0/amp-ad-0.1.js" crossorigin="anonymous"></script>
        <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-2142967031161077" crossorigin="anonymous"></script> -->
    </head>
    <body>
        <div class="bottom-navigation">
        </div>
        <div class="cookie-alerta link-dark-background">
            <span class="text-block">Conheça mais sobre nossa política ao utilizar cookies e outras tecnologias similares em <a href="<?=$this->getSite('url')?>politica/">Política de Privacidade</a> e, ao continuar navegando, você concorda com estas condições.</span>
            <span class="button-block"><span class="cookies-button">OK</span></span>
        </div>
    <!-- <body class="light"> -->
        <div class="side-menu-mobile">
            <div class="top-opts">
                <i class="bi bi-x bt-fechar" onclick="sideMenuMobile('close')"></i>
                <?php if(isset($_SESSION['users_id'])){?>
                <a href="<?=$this->getSite('url')?>logout/"><span class="bt-login">Sair</span></a>
                <?php }else{ ?>
                <a href="<?=$this->getSite('url')?>login/"><span class="bt-login">Login</span></a>
                <?php } ?>
            </div>
            <nav class="menu">
                <ul>
                    <?php if(isset($_SESSION['users_id'])){?>
                    <li>
                        <section class="logado" data-opt="edit">
                            <figure>
                                <img src="<?=$_SESSION['avatar']?>" id="avatar-corpo">
                            </figure>
                            <div class="user-info">
                                <div class="name">
                                    <?=$_SESSION['username']?>
                                </div>
                                <div class="lvl">
                                    <div class="num">Level <?=$_SESSION['level']?></div>
                                    <div class="barra"><div class="barra-atual" style="width: <?=$_SESSION['level_perc']?>%;"></div></div>
                                </div>
                            </div>                            
                        </section>
                    </li>
                    <?php } ?>
                    <li style="overflow: auto; display: none;">
                        <div class="bloco-mobile-menu-games">
                            <a href="<?=$this->getSite('url')?>games/finalfantasyxvi/" class="mobileffmenu mffxvi">Final Fantasy XV</a>
                            <a href="<?=$this->getSite('url')?>games/finalfantasyxv/" class="mobileffmenu mffxv">Final Fantasy XV</a>
                            <a href="<?=$this->getSite('url')?>games/finalfantasyxiv/" class="mobileffmenu mffxiv">Final Fantasy XIV</a>
                            <a href="<?=$this->getSite('url')?>games/finalfantasyxiii2/" class="mobileffmenu mffxiii2">Final Fantasy XIII-2</a>
                            <a href="<?=$this->getSite('url')?>games/finalfantasyxiii/" class="mobileffmenu mffxiii">Final Fantasy XIII</a>
                            <a href="<?=$this->getSite('url')?>games/finalfantasyxii/" class="mobileffmenu mffxii">Final Fantasy XII</a>
                            <a href="<?=$this->getSite('url')?>games/finalfantasyxi/" class="mobileffmenu mffxi">Final Fantasy XI</a>
                            <a href="<?=$this->getSite('url')?>games/finalfantasyx2/" class="mobileffmenu mffx2">Final Fantasy X-2</a>
                            <a href="<?=$this->getSite('url')?>games/finalfantasyx/" class="mobileffmenu mffx">Final Fantasy X</a>
                            <a href="<?=$this->getSite('url')?>games/finalfantasyix/" class="mobileffmenu mffix">Final Fantasy IX</a>
                            <a href="<?=$this->getSite('url')?>games/finalfantasyviii/" class="mobileffmenu mffviii">Final Fantasy VIII</a>
                            <a href="<?=$this->getSite('url')?>games/finalfantasyvii/" class="mobileffmenu mffvii">Final Fantasy VII</a>
                            <a href="<?=$this->getSite('url')?>games/finalfantasyvi/" class="mobileffmenu mffvi">Final Fantasy VI</a>
                            <a href="<?=$this->getSite('url')?>games/finalfantasyv/" class="mobileffmenu mffv">Final Fantasy V</a>
                            <a href="<?=$this->getSite('url')?>games/finalfantasyiv/" class="mobileffmenu mffiv">Final Fantasy IV</a>
                            <a href="<?=$this->getSite('url')?>games/finalfantasyiii/" class="mobileffmenu mffiii">Final Fantasy III</a>
                            <a href="<?=$this->getSite('url')?>games/finalfantasyii/" class="mobileffmenu mffii">Final Fantasy II</a>
                            <a href="<?=$this->getSite('url')?>games/finalfantasy/" class="mobileffmenu mffi">Final Fantasy I</a>
                        </div>
                    </li>
                    <li><a href="<?=$this->getSite('url')?>" class="" title="Principal">Home</a></li>
                    <li><a href="<?=$this->getSite('url')?>games/" class="" title="Games">Games</a></li>
                    <li><a href="<?=$this->getSite('url')?>noticias/" class="" title="Artigos">Artigos</a></li>
                    <li><a href="<?=$this->getSite('url')?>mognet/" class="" title="Fóruns">Fóruns</a></li>
                    <li><a href="<?=$this->getSite('url')?>membros/" class="" title="Membros">Membros</a></li>
                    <?php if(!isset($_SESSION['users_id'])){?>
                        <li class="registro"><a href="<?=$this->getSite('url')?>registro/" class="" title="Registre-se"><span>Registre-se</a></li>
                    <?php } ?>
                </ul>
            </nav>
        </div>
        <div class="side-search-mobile">
            <div class="top-opts">
                <div class="search-bar">
                    <div class="box-search-filter">
                        <div class="selected-option" data-area="Tudo" id="selected-area-mobile">Tudo</div>
                        <i class="bi bi-caret-down-fill icone-down"></i>
                        <div class="option-list">
                            <span>Tudo</span>
                            <span>Artigos</span>
                            <span>Games</span>
                            <span>Troféus</span>
                            <span>Detonados</span>
                            <span>Personagens</span>
                            <span>Summons</span>
                            <span>Armas</span>
                            <span>Equipamentos</span>
                            <span>Acessórios</span>
                            <span>Inimigos</span>
                            <span>Magias</span>
                            <span>Itens</span>
                            <span>Jobs</span>
                            <span>Habilidades</span>
                            <span>Locais</span>
                            <span>Usuários</span>
                        </div>
                    </div>
                    <input type="text" name="mobile_search_input" placeholder="O que você procura?" autocomplete="off" id="search-input">
                </div>
                <i class="bi bi-x bt-fechar" onclick="sideSearchMobile('close')"></i>
            </div>
            <nav class="menu-results">
                <ul>
                    <li>
                        
                    </li>
                </ul>
            </nav>
        </div>
        <header class="topo_site_mobile">
            <div class="icone-menu <?php if(isset($_SESSION['users_id'])){echo 'loggedin';}?>" onclick="sideMenuMobile('open')">
                <span class="menu-holder"><i class="bi bi-list"></i></span>
                <?php if(isset($_SESSION['users_id'])){?>
                    <figure class="avatar-mobile-fix">
                        <img src="<?=$_SESSION['avatar']?>">
                    </figure>
                <?php } ?>
            </div>
            <div class="logo">
                <a href="<?=$this->getSite('url')?>" title="Save Crystal"><img alt="Save Crystal" src="<?=$this->getSite('url')?>resources/images/mobile-logo-3.png"></a>
            </div>
            <div class="icone-search" onclick="sideSearchMobile('open')"><i class="bi bi-search"></i></div>
        </header>
        <div class="container-fluid barra-menu-global top-main">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <nav class="menu">
                            <div class="logo">
                                <a href="<?=$this->getSite('url')?>" title="Save Crystal"><img alt="Save Crystal" src="<?=$this->getSite('url')?>resources/images/logo-rodape-3.png"></a>
                            </div>
                            <ul>
                                <li><a href="<?=$this->getSite('url')?>" class="" title="Principal">Home</a></li>
                                <li><a href="<?=$this->getSite('url')?>games/" class="" title="Games">Games</a></li>
                                <li><a href="<?=$this->getSite('url')?>noticias/" class="" title="Artigos">Artigos</a></li>
                                <li><a href="<?=$this->getSite('url')?>mognet/" class="" title="Fóruns">Fóruns</a></li>
                                <li><a href="<?=$this->getSite('url')?>membros/" class="" title="Membros">Membros</a></li>
                                <!-- <li><img src="<?=$this->getSite('url')?>resources/images/mognet-central.gif" class="mognet-central-gif"><a href="<?=$this->getSite('url')?>mognet/" class="" style="padding-left: 50px;" title="Mognet Central">Comunidade</a></li> -->
                                <!-- <li><a href="<?=$this->getSite('url')?>noticias/" class="" title="Artigos">Trilhas Sonoras</a></li>
                                <li><a href="<?=$this->getSite('url')?>noticias/" class="" title="Artigos">Cinema & TV</a></li>
                                <li><a href="<?=$this->getSite('url')?>noticias/" class="" title="Artigos">Produtos</a></li>
                                <li><a href="<?=$this->getSite('url')?>noticias/" class="" title="Artigos">Pessoas</a></li>
                                <li><a href="<?=$this->getSite('url')?>noticias/" class="" title="Artigos">Eventos</a></li> -->
                            </ul>
                            <?php if(isset($_SESSION['users_id']) && $_SESSION['users_id'] == 1) {?>
                            <div class="price-last-update-check"><i class="bi bi-tags-fill"></i> Preços atualizados pela última vez há <?=$this->timeElapsed($priceLastUpdate)?>.</div>
                            <?php }?>
                            <?php if(defined('AREA_COMMUNITY') && (AREA_COMMUNITY == 'login' || AREA_COMMUNITY == 'registro')){?>
                            <ul style="float: right;">
                                <?php if(AREA_COMMUNITY == 'registro'){?>
                                <li><a href="<?=$this->getSite('url')?>login/" class="" title="Login">Login</a></li>
                                <?php }?>
                                <?php if(AREA_COMMUNITY == 'login'){?>
                                <li><a href="<?=$this->getSite('url')?>registro/" class="" title="Registro">Registro</a></li>
                                <?php }?>
                                <li><a href="<?=$this->getSite('url')?>termos/" class="" title="Termos de Uso">Termos de Uso</a></li>
                                <li><a href="<?=$this->getSite('url')?>politica/" class="" title="Política de Privacidade">Política de Privacidade</a></li>
                            </ul>
                            <?php }?>
                        </nav>
                        <?php if(!isset($_SESSION['users_id']) && !defined('AREA_COMMUNITY')){?>
                        <section class="login">
                            <a href="<?=$this->getSite('url')?>registro/">
                                <span class="registro-login registro">
                                    <span class="usuario-icone-login"><i class="bi bi-person-circle"></i></span>Registro
                                </span>
                            </a>
                            <div class="registro-login registro-login-last login">
                                Login
                                <article class="bloco-registro-login login">
                                    <div class="bloco-login">
                                        <article class="bloco-registro-login-cl registro" id="login-screen">
                                            <div class="bloco-interno">
                                                <header>
                                                    <h3>Login</h3>
                                                </header>
                                                <div class="form">
                                                    <div class="bloco-form">
                                                        <label>Usuário</label>
                                                        <input type="text" name="login" id="inputUsername-login" autocomplete="off" maxlength="20" required>
                                                        <span class="user-to-login-box">
                                                            <span class="username"></span>
                                                            <i class="bi bi-x icone-close"></i>
                                                        </span>
                                                        <div id="mensagem-username-log" class="alerta"></div>
                                                    </div>
                                                    <div class="bloco-form">
                                                        <label>Senha</label>
                                                        <input type="password" id="inputPassword-login" name="senha">
                                                        <div id="mensagem-password-log" class="alerta"></div>
                                                        <label style="padding-top: 6px;"><a href="<?=$this->getSite('url')?>login/recuperar/">Recuperar Senha</a></label>
                                                    </div>
                                                    <div class="bloco-form" style="padding-bottom: 0; border-bottom: 0;">
                                                        <button class="bt-enviar" id="bt-login">Login</button>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="login-externo" id="custom-bt-login">
                                                <span class="login-externo-google">Login com conta da Google</span>
                                            </div>
                                        </article>  
                                    </div>                                  
                                </article>                                
                            </div>
                        </section>
                        <?php }
                        if(isset($_SESSION['users_id'])){?>
                        <span id="crystalUpdates">
                            <crystal-updates></crystal-updates>
                        </span>
                        <span id="crystalNowPlaying">
                            <crystal-now-playing></crystal-now-playing>
                        </span>
                        <section class="logado">
                            <figure>
                                <img src="<?=$_SESSION['avatar']?>" id="avatar-corpo">
                            </figure>
                            <div class="info">
                                <div class="bloco-level">
                                    <span class="level"><?=$_SESSION['level']?></span>
                                </div>
                            </div>
                            <div class="user-box">
                                <div class="top-info">
                                    <figure>
                                        <img src="<?=$_SESSION['avatar']?>">
                                    </figure>
                                    <div class="user-info">
                                        <div class="name">
                                            <a href="<?=$this->getSite('url') . 'membros/' . $_SESSION['username'].'/'?>"><?=$_SESSION['username']?></a>
                                            <div class="list-opts">
                                                <?php if($_SESSION['system_users_id'] == 1){?>
                                                <i data-opt="backstage" class="opt bi bi-grid-1x2-fill" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Backstage"></i>
                                                <?php }?>
                                                <i data-opt="edit" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Editar Perfil" class="bi opt bi-pencil-square"></i>
                                                <i data-opt="config" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Configurações" class="bi opt bi-gear-wide"></i>
                                                <a href="<?=$this->getSite('url')?>logout/"><i class="bi opt bi-x" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Sair (Logout)" ></i></a>
                                            </div>
                                        </div>
                                        <div class="lvl">
                                            <div class="num">Level <?=$_SESSION['level']?></div>
                                            <div class="barra"><div class="barra-atual" style="width: <?=$_SESSION['level_perc']?>%;"></div></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="my-games-menu-block">
                                    <div class="my-games-menu">
                                        <span data-gameList="Favoritos" class="flex-box-in">
                                            <div class="bloco-lista">
                                                <div class="icone"><i class="bi bi-heart-fill"></i></div>
                                                <div class="nome">Favoritos</div>
                                            </div> 
                                        </span>
                                        <span data-gameList="Desejos" class="flex-box-in">
                                            <div class="bloco-lista">
                                                <div class="icone"><i class="bi bi-gift-fill"></i></div>
                                                <div class="nome">Desejos</div>
                                            </div> 
                                        </span>
                                        <span data-gameList="Zerados" class="flex-box-in">
                                            <div class="bloco-lista">
                                                <div class="icone"><i class="bi bi-flag-fill"></i></div>
                                                <div class="nome">Zerados</div>
                                            </div> 
                                        </span>
                                        <span data-gameList="Colecao" class="flex-box-in">
                                            <div class="bloco-lista">
                                                <div class="icone"><i class="bi bi-collection-fill"></i></div>
                                                <div class="nome">Coleção</div>
                                            </div> 
                                        </span>
                                    </div>  
                                </div>  
                            </div>
                        </section>
                        <?php }?>
                    </div>
                </div>
            </div>
        </div>        
        <header class="topo_site <?php if(defined('AREA_COMMUNITY') && (AREA_COMMUNITY == 'login' || AREA_COMMUNITY == 'registro')){echo 'small';}?>">
            <div class="container container-logo">
                <div class="row">
                    <div class="col-12">
                        <div class="background-logo" style="background-image: url(<?=$this->getSite('url')?>resources/images/logo-backgrounds/<?=$topGame['random'];?>-2.jpg?v=3);">
                            <div class="label-game-char">
                                <div class="game"><?=$topGame['game'];?></div>
                                <div class="char"><?=$topGame['char'];?></div>
                            </div>
                        </div>
                        <div class="logo">
                            <a href="<?=$this->getSite('url')?>" title="Save Crystal"><img alt="Save Crystal" src="<?=$this->getSite('url')?>resources/images/nova-logo.png?v=1"></a>
                        </div>
                        <div class="sc-search">
                            <?php if(!defined('AREA_COMMUNITY')){?>
                            <div class="bloco-pesquisa">
                                <div class="bloco">
                                    <div class="box-search-filter">
                                        <div class="selected-option" data-area="Tudo" id="selected-area">Tudo</div>
                                        <i class="bi bi-caret-down-fill icone-down"></i>
                                        <div class="option-list">
                                            <span>Tudo</span>
                                            <span>Artigos</span>
                                            <span>Games</span>
                                            <span>Troféus</span>
                                            <span>Detonados</span>
                                            <span>Personagens</span>
                                            <span>Summons</span>
                                            <span>Armas</span>
                                            <span>Equipamentos</span>
                                            <span>Acessórios</span>
                                            <span>Inimigos</span>
                                            <span>Magias</span>
                                            <span>Itens</span>
                                            <span>Jobs</span>
                                            <span>Habilidades</span>
                                            <span>Locais</span>
                                            <span>Usuários</span>
                                        </div>
                                    </div>
                                    <input placeholder="O que você procura?" autocomplete="off" type="text" name="gc-q">
                                    <span class="bt-pesquisa"><i class="bi bi-search"></i></span>
                                    <span class="bt-fechar"><i class="bi bi-x"></i></span>
                                </div>
                                <div class="resposta-pesquisa">
                                    <div class="lista-termo-pesquisa ppt">Procurando por "<span class="input-term"></span>"</div>
                                    <div class="lista-termo-pesquisa utp">Últimos termos pesquisados:</div>
                                    <div class="lista-ultimos-termos"></div>
                                    <div class="lista-resposta-pesquisa">
                                        
                                    </div>
                                    <a  title="Todos os Resultados" class="pesquisaMais" href="<?=$this->getSite('url')?>pesquisa/">Ver todos os Resultados</a>
                                </div>
                            </div>
                            <?php }?>  
                        </div>
                        <div class="menu-logos-ff" style="display: none;">
                            <ul class="menu-ff">
                                <!-- <li>
                                    <a href="<?=$this->getSite('url')?>games/finalfantasyxvi/" class="menu-numeros xvi" title="XVI">
                                        <span class="full-color"></span>
                                        <span class="num"></span>
                                    </a>
                                </li> -->
                                <li>
                                    <a href="<?=$this->getSite('url')?>games/finalfantasyxv/" class="menu-numeros xv" title="XV">
                                        <span class="full-color"></span>
                                        <span class="num"></span>
                                    </a>
                                </li>
                                <!-- <li class="disabled"> -->
                                <li>
                                    <a href="<?=$this->getSite('url')?>games/finalfantasyxivarealmreborn/" class="menu-numeros xiv" title="XIV">
                                        <span class="full-color"></span>
                                        <span class="num"></span>
                                    </a>
                                </li>
                                <li>
                                    <a href="<?=$this->getSite('url')?>games/finalfantasyxiii/" class="menu-numeros xiii" title="XIII">
                                        <span class="full-color"></span>
                                        <span class="num"></span>
                                    </a>
                                </li>
                                <li>
                                    <a href="<?=$this->getSite('url')?>games/finalfantasyxii/" class="menu-numeros xii" title="XII">
                                        <span class="full-color"></span>
                                        <span class="num"></span>
                                    </a>
                                </li>
                                <li>
                                    <a href="<?=$this->getSite('url')?>games/finalfantasyxi/" class="menu-numeros xi" title="XI">
                                        <span class="full-color"></span>
                                        <span class="num"></span>
                                    </a>
                                </li>
                                <li>
                                    <a href="<?=$this->getSite('url')?>games/finalfantasyx/" class="menu-numeros x" title="X">
                                        <span class="full-color"></span>
                                        <span class="num"></span>
                                    </a>
                                </li>
                                <li>
                                    <a href="<?=$this->getSite('url')?>games/finalfantasyix/" class="menu-numeros ix" title="IX">
                                        <span class="full-color"></span>
                                        <span class="num"></span>
                                    </a>
                                </li>
                                <li>
                                    <a href="<?=$this->getSite('url')?>games/finalfantasyviii/" class="menu-numeros viii" title="VIII">
                                        <span class="full-color" style="background-position: center 17px;"></span>
                                        <span class="num"></span>
                                    </a>
                                </li>
                                <li>
                                    <a href="<?=$this->getSite('url')?>games/finalfantasyvii/" class="menu-numeros vii" title="VII">
                                        <span class="full-color" style="background-position: center -4px;"></span>
                                        <span class="num"></span>
                                    </a>
                                </li>
                                <li>
                                    <a href="<?=$this->getSite('url')?>games/finalfantasyvi/" class="menu-numeros vi" title="VI">
                                        <span class="full-color" style="background-position: center -4px;"></span>
                                        <span class="num"></span>
                                    </a>
                                </li>
                                <!--
                                <li>
                                    <a href="<?=$this->getSite('url')?>videos/" class="menu-numeros v disabled" title="V">
                                        <span class="full-color"></span>
                                        <span class="num"></span>
                                    </a>
                                </li> -->
                            </ul>
                        </div>                        
                    </div>
                </div>
            </div>
            <?php if(!defined('AREA_COMMUNITY') || (defined('AREA_COMMUNITY') && AREA_COMMUNITY !== 'registro' && AREA_COMMUNITY == 'login')){?>
            <div class="container-fluid barra-menu-global">
                <div class="container">
                    <div class="row">
                        <div class="col-12">
                            <div style="display: none;">
                                <span class="shortcuts-header">Shortcuts</span>
                                <i class="add-shortcut bi bi-plus"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php }?>
        </header>
        <main>
            <?=$body['html']?>
        </main>
        <?php if(!defined('AREA_COMMUNITY') || (AREA_COMMUNITY !== 'login' && AREA_COMMUNITY !== 'registro')){?>
        <div class="col-lg-12 banner-rodape">
            <div class="banner-type-728-90" id="crystal-banner-rodape">
                <i class="bi bi-disc faster-spin"></i>
            </div>
        </div>
        <?php }?>
        <footer class="footer">
            <section class="breadcrumbs">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12 logo">
                            <ol itemscope itemtype="https://schema.org/BreadcrumbList">
                                <li itemprop="itemListElement" itemscope
                                    itemtype="https://schema.org/ListItem">
                                    <a itemprop="item" href="<?=$this->getSite('url')?>">
                                        <span itemprop="name">Home</span>
                                    </a>
                                    <meta itemprop="position" content="1" />
                                </li>
                                <span class="separator"><i class="bi bi-chevron-right"></i></span>
                                <?php 
                                    $count = 2;
                                    $_breadcrumbs = $body['breadcrumbs'];
                                    foreach($_breadcrumbs as $crumb){ ?>
                                <li itemprop="itemListElement" itemscope
                                    itemtype="https://schema.org/ListItem">
                                    <?php if(count($_breadcrumbs)+1 > $count){?>
                                        <a itemprop="item" href="<?=$crumb['url']?>">
                                            <span itemprop="name"><?=$crumb['title']?></span>
                                        </a>
                                    <?php }else{?>
                                        <span itemprop="name"><?=$crumb['title']?></span>
                                    <?php }?>
                                    <meta itemprop="position" content="<?=$count?>" />
                                </li>
                                <span class="separator"><i class="bi bi-chevron-right"></i></span>
                                <?php $count++;}?>
                            </ol> 
                        </div>
                    </div>
                </div>
            </section>
            <section class="block-footer-logo-menu">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12 logo">
                            <figure>
                                <img alt="Save Crystal" src="<?=$this->getSite('url')?>resources/images/logo-rodape-3.png">
                            </figure>
                            <nav class="opcoes">
                                <ul>
                                    <li><a title="Home" href="<?=$this->getSite('url')?>">Home</a></li>
                                    <!-- <li><a title="Vídes" href="<?=$this->getSite('url')?>videos/">Vídeos</a></li> -->
                                    <li><a title="Games" href="<?=$this->getSite('url')?>games/">Games</a></li>
                                    <!-- <li><a title="guias" href="<?=$this->getSite('url')?>guias/">Guias</a></li> -->
                                    <li><a title="Artigos" href="<?=$this->getSite('url')?>noticias/">Artigos</a></li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
            </section>
            <section class="copy">
                <div class="container">
                    <div class="row">
                        <div class="col-md-8 col-12 conteudo">
                            ©<?=date('Y')?> Save Crystal. Todos os Direitos Reservados. <a href="<?=$this->getSite('url')?>termos/" class="divisor">Termos de Uso</a> <a href="<?=$this->getSite('url')?>politica/">Política de Privacidade</a>
                        </div>
                        <div class="col-md-4 col-12 social">
                            <a title="Twiiter" href="https://twitter.com/thesavecrystal" target="_blank"><i class="bi bi-twitter"></i></a>
                            <a title="Facebook" href="https://www.facebook.com/thesavecrystal" target="_blank"><i class="bi bi-facebook"></i></a>
                            <a title="Instagram" href="https://www.instagram.com/thesavecrystal" target="_blank"><i class="bi bi-instagram"></i></a>
                        </div>
                    </div>
                </div>
            </section>
        </footer>
        <!-- <script src="<?=$this->getSite('url')?>resources/js/jquery.mCustomScrollbar.js" async></script> -->
        <?php if((isset($url[4]) && $url[4] == 'mapa') || (isset($url[3]) && $url[3] == 'mapa')){?>     
        <script src="<?=$this->getSite('url')?>resources/js/leaflet.js?v=1"></script>          
        <script src="<?=$this->getSite('url')?>resources/js/leaflet.markercluster.js?v=1"r></script>          
        <?php }?>
        <script src="<?=$this->getSite('url')?>resources/js/ffc.min.js<?php if($_SERVER['HTTP_HOST'] == 'localhost'){echo '?v=' . rand(0, 999999);}else{echo '?v=' . CGV;}?>"></script>
        <?php if((isset($url[2]) && $url[2] == 'games') || (isset($url[1]) && $url[1] == 'games') || (isset($url[3]) && $url[3] == 'games')){?>     
        <script src="<?=$this->getSite('url')?>resources/js/swipe-content.js"></script>          
        <script src="<?=$this->getSite('url')?>resources/js/timeliine.js"></script>          
        <?php }?>
        <div class="crystalblock">
            <div class="crystal-body">
                <div class="loader" style="display: none;"></div>
                <i class="bi bi-x close"></i>
                <div class="capa"></div>
                <div class="info">
                    <h4>carregando...</h4>
                    <div class="body">...</div>
                </div>
            </div>
        </div>
        <?php if(isset($_SESSION['users_id'])){?>
        <div id="crystalUserScreen">
            <crystal-user-screen tela="edit" ref="UserScreen"></crystal-user-screen>
        </div>
        <?php }?>
        <script>
            var crystal = [
                {
                    Id: '0',
                    Name: 'Carregando',
                    Body: 'Por favor, aguarde...',
                    Image: '',
                }
            ];

            var cj = cjs;
            docReady(function(event) {
                <?php if(isset($_SESSION['users_id'])){?>
                    Vue.component('vue-multiselect', window.VueMultiselect.default);
                    Vue.component('vue-ctk-date-time-picker', window['vue-ctk-date-time-picker']);

                    var screenUser = new Vue({
                        el: '#crystalUserScreen'
                    })

                    cj('*[data-opt="backstage"]').on('click', function(){
                        tooltipForceHide();
                        window.open('http://backstage.savecrystal.com.br/', '_blank');
                    })

                    cj('*[data-opt="edit"], .topo_site .logado .user-box .top-info figure img').on('click', function(){
                        tooltipForceHide();
                        screenUser.$refs.UserScreen.show('edit');
                        sideMenuMobile('close');
                    })

                    cj('*[data-opt="config"]').on('click', function(){
                        tooltipForceHide();
                        screenUser.$refs.UserScreen.show('config');
                    })
                    
                    cj('*[data-gameList="Favoritos"], *[data-gameList="Desejos"], *[data-gameList="Zerados"], *[data-gameList="Colecao"]').on('click', function(){
                        tooltipForceHide();
                        screenUser.$refs.UserScreen.show('games');
                    })
                    
                    var updatesModal = new Vue({
                        el: '#crystalUpdates'
                    })
                    
                    var nowPlayingModal = new Vue({
                        el: '#crystalNowPlaying'
                    });

                <?php }?>
                // axios.defaults.headers.common['Authorization'] = `Bearer ` + BASE_URL_TOKEN;
                // axios.defaults.headers.common['Accept-Language'] = AcceptLanguage
                
                cj('.cookie-alerta .cookies-button').on('click', function(){
                    cj('.cookie-alerta').removeClass('open');
                    localStorage.setItem('userAcceptCookies', true);
                });
                
                if(localStorage.getItem('userAcceptCookies') == null){
                    cj('.cookie-alerta').addClass('open');
                }

                <?php if(isset($_SESSION['users_id'])){?>
                axios.defaults.headers.common['Content-Type'] = 'application/x-www-form-urlencoded';
                axios.defaults.headers.common["Access-Control-Allow-Origin"] = "*";
                <?php }?> 
                var $box = cj('.crystalblock');

                cj('body').on('click', function(){
                    cj('.crystalblock').hide();
                });

                $box.on('click', function(e) {
                    e.stopPropagation();
                });  

                cj('.crystalblock .crystal-body .close').on('click', function(){
                    cj('.crystalblock').hide();
                });

                var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
                var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                    return new bootstrap.Tooltip(tooltipTriggerEl)
                });

                Crystalize();
            });
        </script>
    </body>
</html>
