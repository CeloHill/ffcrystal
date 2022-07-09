<?php

$router  = $_SERVER['REQUEST_URI'];
if($_SERVER['HTTP_HOST'] == 'localhost'){
    $router = str_replace('/gamerscafe', '', $router);
}

$arquivo = '';
$eRouter = explode('/', $router);
if(empty(end($eRouter))){
    $router = $eRouter;
    unset($router[array_key_last ($router)]);
}else{
    $router = $eRouter;
}
// echo print_r($router);
//paginação
$_pagina = (count($router) - 2);
if($router[$_pagina] == 'pagina'){
    $_GET['pagina'] = $router[($_pagina + 1)];
}

$nibel   = false;


//VARIÁVEIS DE CONTROLE GAMERS CAFE
$_GC['sair'] = false;

//FIM VARIÁVEIS DE CONTROLE
switch ($router[1]) {
    // RewriteRule ^backstage/([^/]+)\/([^/]+)\/([^/]+)\/salvar/$                     /depoisdos30/backstage/menu.php?m=$1&a=$2&pg=$3&action=salvar&menu_atual=$2 [QSA,L]
    // RewriteRule ^backstage/([^/]+)\/([^/]+)\/([^/]+)\/([^/]+)\/salvar/$            /depoisdos30/backstage/menu.php?m=$1&a=$2&pg=$3&id=$4&action=salvar&menu_atual=$2 [QSA,L]
    // RewriteRule ^backstage/([^/]+)\/([^/]+)\/([^/]+)\/([^/]+)\/$                  /depoisdos30/backstage/menu.php?m=$1&a=$2&pg=$3&id=$4&menu_atual=$2 [QSA,L]
    // RewriteRule ^backstage/([^/]+)\/([^/]+)\/([^/]+)\/$                            /depoisdos30/backstage/menu.php?m=$1&a=$2&pg=$3&menu_atual=$2 [QSA,L]
    // RewriteRule ^backstage/([^/]+)\/([^/]+)\/$                                     /depoisdos30/backstage/menu.php?m=$1&a=$2&menu_atual=$2 [QSA,L]
    
    case 'backstage':
        if(isset($router[2])){
            $_GET['m'] = urldecode($router[2]);
        }
        if(isset($router[3])){
            $_GET['a'] = urldecode($router[3]);
            $_GET['menu_atual'] = urldecode($router[3]);
        }
        if(isset($router[4])){
            $_GET['pg'] = urldecode($router[4]);
        }
        if(isset($router[5]) && urldecode($router[5]) !== 'salvar'){
            $_GET['id'] = urldecode($router[5]);
        }elseif(isset($router[5]) && urldecode($router[5]) === 'salvar'){
            $_GET['action'] = urldecode($router[5]);
        }
        if(isset($router[6]) && !empty($router[6])){
            $_GET['action'] = urldecode($router[6]);
        }
        $nibel   = true;
        break;

    case 'pesquisa':
        if(isset($router[2])){
            $_query = urldecode($router[2]);
        }
        $arquivo = 'pesquisa/index.php';
        break;
    case 'login':
        $setLayout = 'BLOCO_LOGIN';
        $arquivo = 'login/login.php';
        break;
    case 'contatos':
        $arquivo = 'contatos/index.php';
        break;
    case 'termos':
        $arquivo = 'termos/index.php';
        break;
    case 'politica':
        $arquivo = 'politica/index.php';
        break;
    case 'registro':
        $setLayout = 'BLOCO_REGISTRO';
        $arquivo = 'login/login.php';
        break;
    case 'recuperar':
        $setLayout = 'BLOCO_RECUPERAR';
        $arquivo = 'login/login.php';
        break;
    case 'ativar':
        $arquivo = 'login/login.php';
        break;
    case 'comunidade':
        $arquivo = 'comunidade/index.php';
        if(isset($router[2])){
            if($router[2] == 'forum'){
                $arquivo = 'comunidade/forum.php';
            }else{
                $arquivo = 'comunidade/' . $router[2] . '.php';
            }
        }
        break;
    case 'sair':
        $_GC['sair'] = true;
        $arquivo = '../index.php';
        break;
    case 'config':
        if(isset($router[2])){
            $_GET['usuario'] = $router[2];
        }
        $arquivo = 'usuarios/editar.php';
        break;
    case 'profile':
        $arquivo = 'usuarios/perfil.php';
        break;
    case 'games':
        $arquivo = 'games/index.php';
        if(isset($router[2])){

            $_array_url = array('termo', 'plataforma', 'empresa', 'letra', 'categoria', 'serie', 'order', 'organizar');

            if($router[2] == 'guias'){

                $arquivo = 'games/game_guias.php';

            }elseif($router[2] == 'galerias'){

                $_GET['section'] = 'galerias';
                $arquivo = 'games/game_lista.php';
                
                if(isset($router[3])){
                    if(in_array($router[3], $_array_url)){

                        $_GET[$router[3]] = urldecode($router[4]);

                    }
                }

            }elseif($router[2] == 'analises'){

                $_GET['section'] = 'analises';
                $arquivo = 'games/game_analises.php';
                
                if(isset($router[3])){
                    if(in_array($router[3], $_array_url)){

                        $_GET[$router[3]] = urldecode($router[4]);

                    }
                }

            }elseif($router[2] == 'notas'){

                $_GET['section'] = 'notas';
                $arquivo = 'games/game_notas.php';
                
                if(isset($router[3])){
                    if(in_array($router[3], $_array_url)){

                        $_GET[$router[3]] = urldecode($router[4]);

                    }
                }

            }elseif($router[2] == 'lancamentos'){

                $_GET['section'] = 'lancamentos';
                $arquivo = 'games/game_lancamentos.php';
                
                if(isset($router[3])){
                    if(in_array($router[3], $_array_url)){

                        $_GET[$router[3]] = urldecode($router[4]);

                    }
                }

            }elseif(in_array($router[2], $_array_url)){

                if(isset($router[3])){

                    $_GET[$router[2]] = urldecode($router[3]);

                }

            }elseif (!empty($router[3]) && $router[3] === 'habilidades-gerais'){

                $arquivo = 'games/game_habilidades_gerais.php';
                $_GET['maq'] = $router[2];

            }elseif (!empty($router[3]) && $router[3] === 'guias'){

                $arquivo = 'games/game_detonados.php';
                $_GET['maq'] = $router[2];

            }elseif (!empty($router[3]) && $router[3] === 'chefes'){

                $arquivo = 'games/game_inimigos.php';
                $_GET['maq'] = $router[2];

            }elseif (!empty($router[2]) && $router[2] != 'pagina'){

                $arquivo = 'games/game_principal.php';
                $_GET['maq'] = $router[2];

                if (!empty($router[3]) && file_exists('controller/games/game_' . $router[3] . '.php')){
                    
                    $arquivo = 'games/game_' . $router[3] . '.php';
                    $_GET['section'] = $router[3];
                    
                }

            }
        }
        break;
    case 'guias':
        $arquivo = 'games/game_guias.php';
        if(isset($router[2])){

            $_array_url = array('termo', 'plataforma', 'empresa', 'letra', 'categoria', 'serie', 'order', 'organizar');

            if($router[2] == 'personagens'){

                $arquivo = 'games/game_guias_personagens.php';

            }elseif($router[2] == 'inimigos'){

                $arquivo = 'games/game_guias_inimigos.php';
                
                if(isset($router[3])){
                    if(in_array($router[3], $_array_url)){

                        $_GET[$router[3]] = urldecode($router[4]);

                    }
                }

            }elseif($router[2] == 'armas'){

                $arquivo = 'games/game_guias_armas.php';
                
                if(isset($router[3])){
                    if(in_array($router[3], $_array_url)){

                        $_GET[$router[3]] = urldecode($router[4]);

                    }
                }

            }elseif($router[2] == 'locais'){

                $arquivo = 'games/game_guias_locais.php';
                
                if(isset($router[3])){
                    if(in_array($router[3], $_array_url)){

                        $_GET[$router[3]] = urldecode($router[4]);

                    }
                }

            }
        }

        break;
    case 'noticias':
        $_noticia_id   = 0;
        $_categoria_id = 0;
        if(isset($router[2]) && $router[2] === 'categoria'){
            if(isset($router[3])){
                $_categoria_id = $router[3];
            }
        }elseif(isset($router[2])){
            if(isset($router[3])){
                $_noticia_id = $router[3];
            }
        }
        
        $arquivo = 'noticias/index.php';

        break;
    case 'videos':
        $arquivo = 'videos/index.php';
        break;
    default:
        $arquivo = '../index.php';
}
if($nibel){
    include 'backstage/menu.php';
}else{
    include 'controller/' . $arquivo;
}
