<?php

class Router
{
    private $url   = [];
    private $route = [];
    
    public function __construct($server)
    {
        if($server['HTTP_HOST'] == 'localhost'){
            $router = str_replace('/ffcrystal', '', $server['REQUEST_URI']);
        }else{
            $router = $server['REQUEST_URI'];
        }

        $eRouter = explode('/', $router);
        if(empty(end($eRouter))){
            $router = $eRouter;
            unset($router[array_key_last ($router)]);
        }else{
            $router = $eRouter;
        }
        
        //Preparando paginação
        define('QTDPORPAGINA', 20);
        $_pagina = (count($router) - 2);
        if($router[$_pagina] == 'pagina'){
            define('PAGINA', $router[($_pagina + 1)]);
            unset($router[$_pagina]);
            if(isset($router[$_pagina + 1])){
                unset($router[$_pagina + 1]);
            }
        }

        $position = array_search('order', $router);
        // echo $position; die();

        if ($position !== false) {
            $order = array_splice($router, $position);
        }

        if(isset($order[1])){
            define('ORDERBY', $order[1]);
            define('ORDER', $order[2]);
        }

        // var_dump($order); die();
        
        $this->setUrl($router);
    }

    public function redirectToCrystal()
    {
        $server = $_SERVER;
        echo $server['SERVER_NAME'];
        if($server['HTTP_HOST'] !== 'localhost' && ($server['SERVER_NAME'] === 'www.ffcrystal.com' || $server['SERVER_NAME'] === 'ffcrystal.com' || $server['SERVER_NAME'] === 'savecrystal.com.br')){
            $redirectTo = 'https://www.savecrystal.com.br' . $server['REQUEST_URI'];
            header("Location: " . $redirectTo);
            exit();
        }
    }

    public function setRoute($path, $method)
    {
        $this->route[$path] = ['path' => explode('/',$path), 'controller' => explode('@', $method)[0], 'method' => explode('@', $method)[1]];
    }

    public function getRoute($path = '')
    {
        return $this->route;
    }

    public function getUrl()
    {
        return $this->url;
    }

    public function setUrl($url)
    {
        return $this->url = $url;
    }

    public function load(){
        $share = [
            'titulo'    => 'Save Crystal',
            'descricao' => 'Guia para games de aventura, RPG, JRPG entre outros conectados ao fundo de fantasia.',
            'url'       => 'http://www.savecrystal.com.br/',
            'img'       => 'https://www.savecrystal.com.br/resources/images/logo.png',
        ];
        $url       = $this->getUrl();
        $fullUrl   = implode('/', $url);
        $fullUrl   = substr($fullUrl, 1);
        $controllerMethod = '';
        $_area = '';
        $ajax_crystal = false;
        // print_r($url);
        $baseUrl = null;
        switch ($url[1]) {
            case 'crystal':
                $ajax_crystal = true;
                if(isset($url[2])){
                    if($url[2] == 'context'){
                        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                            $_REQUEST = json_decode(file_get_contents('php://input'), true);
                            $baseUrl = (isset($_REQUEST['baseUrl']) ? $_REQUEST['baseUrl'] : null);
                            if($url[3] == 'armors'){
                                $controllerMethod = 'GamesArmorsController@buildList';
                                $_area = 'crystal';
                                $vars = [$_REQUEST['maq'],$_REQUEST['game'], $_REQUEST['category'], $_REQUEST['q']];
                            }elseif($url[3] == 'search'){
                                $controllerMethod = 'GamesController@search';
                                $_area = 'crystal';
                                $vars = [(empty($_REQUEST['q']) ? $_POST : $_REQUEST['q']), (!empty($url[4]) ? $url[4] : null), (empty($_REQUEST['area']) ? $_POST : $_REQUEST['area'])];
                            }elseif($url[3] == 'getGameUpdates'){
                                $controllerMethod = 'GamesProfileController@checkGameUpdates';
                                $_area = 'crystal';
                                $vars = [$_REQUEST['game'], $_REQUEST['page'], (isset($_REQUEST['limit']) ? $_REQUEST['limit'] : 10)];
                            }elseif($url[3] == 'review-game'){
                                $controllerMethod = 'GamesReviewsController@reviewUser';
                                $_area = 'crystal';
                                $vars = [$_REQUEST['game'], $_REQUEST['review']];
                            }elseif($url[3] == 'itens'){
                                $controllerMethod = 'GamesItensController@buildList';
                                $_area = 'crystal';
                                $vars = [$_REQUEST['maq'],$_REQUEST['game'], $_REQUEST['category'], $_REQUEST['q']];
                            }elseif($url[3] == 'forcePriceLoader'){
                                $controllerMethod = 'GamesController@updatePricing';
                                $_area = 'crystal';
                                $vars = [];
                            }elseif($url[3] == 'polls'){
                                if(isset($url[4]) && $url[4] ==  'vote'){
                                    $controllerMethod = 'PollsController@vote';
                                    $_area = 'crystal';
                                    $vars = [$_REQUEST['poll'], $_REQUEST['vote']];
                                }elseif($url[4] ==  'answers'){
                                    $controllerMethod = 'PollsController@answers';
                                    $_area = 'crystal';
                                    $vars = [$_REQUEST['poll']];
                                }
                            }elseif($url[3] == 'locations'){
                                $controllerMethod = 'GamesLocationsController@buildList';
                                $_area = 'crystal';
                                $vars = [$_REQUEST['maq'],$_REQUEST['game'], $_REQUEST['category'], $_REQUEST['q']];
                            }elseif($url[3] == 'weapons'){
                                $controllerMethod = 'GamesWeaponsController@buildList';
                                $_area = 'crystal';
                                $vars = [$_REQUEST['maq'],$_REQUEST['game'], $_REQUEST['category'], $_REQUEST['q']];
                            }elseif($url[3] == 'enemies'){
                                $controllerMethod = 'GamesEnemiesController@buildList';
                                $_area = 'crystal';
                                $vars = [$_REQUEST['maq'],$_REQUEST['game'], $_REQUEST['category'], null, null, null, $_REQUEST['q']];
                            }elseif($url[3] == 'magics'){
                                $controllerMethod = 'GamesMagicsController@buildList';
                                $_area = 'crystal';
                                $vars = [$_REQUEST['maq'],$_REQUEST['game'], $_REQUEST['category'], $_REQUEST['q']];
                            }elseif($url[3] == 'accessories'){
                                $controllerMethod = 'GamesAccessoriesController@buildList';
                                $_area = 'crystal';
                                $vars = [$_REQUEST['maq'],$_REQUEST['game'], $_REQUEST['category'], $_REQUEST['q']];
                            }elseif($url[3] == 'queue'){
                                $controllerMethod = 'EmailController@executeEmailList';
                                $_area = 'crystal';
                                $vars = [];
                            }elseif($url[3] == 'games'){
                                $controllerMethod = 'GamesController@gamesBuildList';
                                $_area = 'crystal';
                                $vars = [$_REQUEST['q']];
                            }elseif($url[3] == 'skills'){
                                $controllerMethod = 'GamesSkillsController@buildList';
                                $_area = 'crystal';
                                $vars = [$_REQUEST['maq'],$_REQUEST['game'], $_REQUEST['category'], $_REQUEST['q']];
                            }elseif($url[3] == 'analises'){
                                $controllerMethod = 'GamesController@reviewsBuildList';
                                $_area = 'crystal';
                                $vars = [$_REQUEST['q']];
                            }elseif($url[3] == 'personagens'){
                                $controllerMethod = 'GamesController@charactersBuildList';
                                $_area = 'crystal';
                                $vars = [$_REQUEST['q']];
                            }elseif($url[3] == 'news'){
                                $controllerMethod = 'NewsController@newsBuildList';
                                $_area = 'crystal';
                                $vars = [$_REQUEST['q']];
                            }
                        }
                    }else{
                        $controllerMethod = 'CrystalController@' . $url[2];
                        $_area = 'crystal';
                        $vars = [isset($url[3]) ? $url[3] : '', isset($url[4]) ? $url[4] : '', isset($url[5]) ? $url[5] : ''];
                    }
                }
                break;
            case 's':
                $controllerMethod = 'BannersController@link';
                $vars = [isset($url[2]) ? $url[2] : ''];
                break;
            case 'mognet':
                $controllerMethod = 'BoardsController@index';
                define('AREA_FORUNS', 'login');
                $vars = [isset($url[2]) ? $url[2] : '', isset($url[3]) ? $url[3] : '', isset($url[4]) ? $url[4] : ''];                
                break;
            case 'link':
                $controllerMethod = 'LinksController@external';
                $vars = [isset($url[2]) ? $url[2] : '', isset($url[3]) ? $url[3] : '', isset($url[4]) ? $url[4] : ''];                
                break;
            case 'login':
                define('AREA_COMMUNITY', 'login');
                $controllerMethod = 'PrincipalController@login';
                $vars = [isset($url[2]) ? $url[2] : '', isset($url[3]) ? $url[3] : '', isset($url[4]) ? $url[4] : ''];                
                break;
            case 'ativar':
                $controllerMethod = 'PrincipalController@ativar';
                define('AREA_COMMUNITY', 'login');
                $vars = [isset($url[2]) ? $url[2] : '', isset($url[3]) ? $url[3] : '', isset($url[4]) ? $url[4] : ''];                
                break;
            case 'logout':
                $controllerMethod = 'UsersController@logout';
                define('AREA_COMMUNITY', 'logout');
                $vars = [];                
                break;
            case 'registro':
                $controllerMethod = 'PrincipalController@signup';
                define('AREA_COMMUNITY', 'registro');
                $vars = [];                
                break;
            case 'termos':
                $controllerMethod = 'PrincipalController@terms';
                $vars = [];
                break;
            case 'membros':
                if(!isset($url[2])){
                    $controllerMethod = 'UsersController@list';
                    $vars = [];
                }else{
                    if(isset($url[3]) && $url[3] ==  'games'){
                        $controllerMethod = 'UsersGamesController@games';
                        $_area = 'games';
                    }elseif(isset($url[3]) && $url[3] ==  'posts'){
                        $controllerMethod = 'UsersPostsController@index';
                        $_area = 'comunidade';
                    }else{
                        $controllerMethod = 'UsersCapaController@capa';
                    }
                    $vars = [isset($url[2]) ? $url[2] : ''];
                }
                break;
            case 'politica':
                $controllerMethod = 'PrincipalController@privacy';
                $vars = [];
                break;
            case 'search':
                $controllerMethod = 'SearchController@list';
                $vars = [];
                break;
            case 'noticias':
                if(!isset($url[2])){
                    $controllerMethod = 'NewsController@list';
                    $vars = [];
                }elseif($url[2] == 'categoria'){
                    $controllerMethod = 'NewsController@list';
                    $vars = [];                
                    define('CATEGORIA', $url[3]);    
                }else{
                    $controllerMethod = 'NewsController@article';
                    $vars = [$url[3]];
                }
                break;
            case 'games':
                if(!isset($url[2])){
                    $controllerMethod = 'GamesController@index';
                    $_area = 'Games';
                    
                    $vars = []; 
                }elseif($url[2] == 'serie' ){
                    $controllerMethod = 'GamesController@index';
                    $_area = 'Games';
                    $vars = []; 
                    define('SERIE', $url[3]);
                }elseif($url[2] == 'plataforma' ){
                    $controllerMethod = 'GamesController@index';
                    $_area = 'Games';
                    $vars = []; 
                    define('PLATAFORMA', $url[3]);
                }elseif($url[2] == 'desenvolvedor' || $url[2] == 'publicador'){
                    $controllerMethod = 'GamesController@index';
                    $_area = 'Games';
                    $vars = []; 
                    if($url[2] == 'desenvolvedor'){
                        define('DESENVOLVEDOR', $url[3]);
                    }elseif($url[2] == 'publicador'){
                        define('PUBLICADOR', $url[3]);
                    }
                }elseif($url[2] == 'categoria'){
                    $controllerMethod = 'GamesController@index';
                    $_area = 'Games';
                    $vars = []; 
                    define('CATEGORIA', $url[3]);
                }elseif($url[2] == 'analises' ){
                    $controllerMethod = 'GamesController@reviews';
                    $_area = 'Analises';
                    $vars = []; 
                    if(isset($url[3]) && $url[3] == 'plataforma'){
                        define('PLATAFORMA', $url[4]);
                    }
                    if(isset($url[3]) && $url[3] == 'serie'){
                        define('SERIE', $url[4]);
                    }
                }elseif($url[2] == 'precos' ){
                    $controllerMethod = 'GamesController@pricing';
                    $_area = 'Preços';
                    $vars = []; 
                    if(isset($url[3]) && $url[3] == 'plataforma'){
                        define('PLATAFORMA', $url[4]);
                    }
                    if(isset($url[3]) && $url[3] == 'serie'){
                        define('SERIE', $url[4]);
                    }
                }elseif($url[2] == 'personagens' ){
                    $controllerMethod = 'GamesController@characters';
                    $_area = 'Personagens';
                    $vars = []; 
                    if(isset($url[3]) && $url[3] == 'plataforma'){
                        define('PLATAFORMA', $url[4]);
                    }
                    if(isset($url[3]) && $url[3] == 'serie'){
                        define('SERIE', $url[4]);
                    }
                    if(isset($url[3]) && $url[3] == 'game'){
                        define('GAME', $url[4]);
                    }
                }else{
                    $_array_url = array('termo', 'plataforma', 'empresa', 'letra', 'categoria', 'serie', 'order', 'organizar');
                    if(isset($url[3]) && !in_array($url[2], $_array_url)){
                        $_area = $url[3];
                        if($url[3] == 'personagens'){
                            $vars = [$url[2]];   
                            $controllerMethod = 'GamesCharactersController@list'; 
                            if(isset($url[5])){
                                $vars = [$url[2], $url[4], $url[5]];
                                $controllerMethod = 'GamesCharactersController@charProfile';
                            }
                        }elseif($url[3] == 'jobs'){
                            $vars = [$url[2]];   
                            $controllerMethod = 'GamesCharactersJobsController@list'; 
                            if(isset($url[5])){
                                $vars = [$url[2], $url[4], $url[5]];
                                $controllerMethod = 'GamesCharactersJobsController@innerProfile';
                            }
                        }elseif($url[3] == 'trofeus'){
                            $vars = [$url[2]];
                            $controllerMethod = 'GamesTrofeusController@list';
                            if(isset($url[5]) && $url[4] == 'categoria'){
                                $vars = [$url[2], $url[6]];
                            }elseif(isset($url[5])){
                                $vars = [$url[2], $url[4], $url[5]];
                                $controllerMethod = 'GamesTrofeusController@list';                            
                            }
                        }elseif($url[3] == 'equipamentos'){
                            $vars = [$url[2]];
                            $controllerMethod = 'GamesArmorsController@list';
                            if(isset($url[5]) && $url[4] == 'categoria'){
                                $vars = [$url[2], $url[6]];
                            }elseif(isset($url[5])){
                                $vars = [$url[2], $url[4], $url[5]];
                                $controllerMethod = 'GamesArmorsController@innerProfile';                            
                            }
                        }elseif($url[3] == 'habilidades'){
                            $vars = [$url[2]];
                            $controllerMethod = 'GamesSkillsController@list';
                            if(isset($url[5]) && $url[4] == 'categoria'){
                                $vars = [$url[2], $url[6]];    
                                define('CATEGORIA', $url[6]); 
                            }elseif(isset($url[5])){
                                $vars = [$url[2], $url[4], $url[5]];
                                $controllerMethod = 'GamesSkillsController@innerProfile';
                            }
                        }elseif($url[3] == 'acessorios'){
                            $vars = [$url[2]];
                            $controllerMethod = 'GamesAccessoriesController@list';

                            if(isset($url[5]) && $url[4] == 'categoria'){
                                $vars = [$url[2], $url[6]];
                            }elseif(isset($url[5])){
                                $vars = [$url[2], $url[4], $url[5]];
                                $controllerMethod = 'GamesAccessoriesController@innerProfile';                            
                            }
                        }elseif($url[3] == 'noticias'){
                            $vars = [$url[2]];
                            $controllerMethod = 'GamesNewsController@list';
                        }elseif($url[3] == 'analise'){
                            $vars = [$url[2]];
                            $controllerMethod = 'GamesReviewsController@article';
                        }elseif($url[3] == 'boxes'){
                            $vars = [$url[2]];
                            $controllerMethod = 'GamesFolderController@boxes';
                        }elseif($url[3] == 'galerias'){
                            $vars = [$url[2]];
                            $controllerMethod = 'GamesLibrariesController@list';
                            if(isset($url[5]) && $url[4] == 'categoria'){
                                $vars = [$url[2], $url[6]];
                                define('CATEGORIA', $url[6]);
                            }elseif(isset($url[5])){
                                $vars = [$url[2], $url[4], $url[5]];
                            }
                        }elseif($url[3] == 'detonado'){
                            $vars = [$url[2], (isset($url[5]) ? $url[5] : null)];
                            $controllerMethod = 'GamesGuideController@main';
                        }elseif($url[3] == 'armas'){
                            $vars = [$url[2]];
                            $controllerMethod = 'GamesWeaponsController@list';
                            if(isset($url[5]) && $url[4] == 'categoria'){
                                $vars = [$url[2], $url[6]];
                            }elseif(isset($url[5])){
                                $vars = [$url[2], $url[4], $url[5]];
                                $controllerMethod = 'GamesWeaponsController@innerProfile';
                            }
                        }elseif($url[3] == 'mapa'){
                            $vars = [$url[2]];
                            $controllerMethod = 'GamesLocationsController@map';
                        }elseif($url[3] == 'locais'){
                            $vars = [$url[2]];
                            $controllerMethod = 'GamesLocationsController@list';
                            if(isset($url[5])){
                                $vars = [$url[2], $url[4], $url[5]];
                                $controllerMethod = 'GamesLocationsController@localProfile';
                            }
                        }elseif($url[3] == 'licencas'){
                            $vars = [$url[2]];
                            $controllerMethod = 'GamesLicensesController@list';
                                if(isset($url[5]) && $url[4] == 'categoria'){
                                    $vars = [$url[2], $url[6]];
                                }elseif(isset($url[5])){
                                    $vars = [$url[2], $url[4], $url[5]];
                                    $controllerMethod = 'GamesLicensesController@licenseProfile';
                                }
                        }elseif($url[3] == 'itens'){
                            if(!isset($vars)){
                                $vars = [$url[2]];
                                $controllerMethod = 'GamesItensController@list';
                                
                                if(isset($url[5]) && $url[4] == 'categoria'){
                                    $vars = [$url[2], $url[6]];
                                }elseif(isset($url[5])){
                                    $vars = [$url[2], $url[4], $url[5]];
                                    $controllerMethod = 'GamesItensController@innerProfile';                            
                                }
                            }
                        }elseif($url[3] == 'inimigos'){
                            if(!isset($vars)){
                                $vars = [$url[2]];
                                $controllerMethod = 'GamesEnemiesController@list';
                                if(isset($url[5]) && $url[4] == 'categoria'){
                                    $vars = [$url[2], $url[6]];
                                }elseif(isset($url[5]) && $url[4] == 'classe'){
                                    $vars = [$url[2], null, $url[6]];
                                }elseif(isset($url[5])){
                                    $vars = [$url[2], $url[4], $url[5]];
                                    $controllerMethod = 'GamesEnemiesController@innerProfile';
                                }
                            }
                        }elseif($url[3] == 'magias'){
                            if(!isset($vars)){
                                $vars = [$url[2]];
                                $controllerMethod = 'GamesMagicsController@list';
                                if(isset($url[5]) && $url[4] == 'categoria'){
                                    $vars = [$url[2], $url[6]];
                                }elseif(isset($url[5])){
                                    $vars = [$url[2], $url[4], $url[5]];
                                    $controllerMethod = 'GamesMagicsController@innerProfile';
                                }
                            }
                        }elseif($url[3] == 'summons'){
                            if(!isset($vars)){
                                $vars = [$url[2]];
                                $controllerMethod = 'GamesSummonsController@list';
                                if(isset($url[5])){
                                    $vars = [$url[2], $url[4], $url[5]];
                                    $controllerMethod = 'GamesSummonsController@summonProfile';
                                }
                            }
                        }
                    }else{
                        $controllerMethod = 'GamesFolderController@profile';
                        $_area = 'capa';
                        
                        $vars = [$url[2]]; 
                    }
                }

                break;
            // default:
            //     $controllerMethod = '';
            //     $vars = ''; 
            //     echo 'meu cu'; die();

        }
        // print_r($vars);
        if(!empty($controllerMethod)){
            require 'app/init/starter.php';
            $_controller = ['controller' => explode('@', $controllerMethod)[0], 'method' => explode('@', $controllerMethod)[1]];
            $className  = 'App\\controllers\\' . $_controller['controller'];
            $controller = new $className();
            $_count     = count($vars);
            // print_r($controllerMethod); die();
            define('AREA', $_area);

            if($_count == 0){
                $body = $controller->{$_controller['method']}();
            }elseif($_count == 1){
                $body = $controller->{$_controller['method']}($vars[0]);    
            }elseif($_count == 2){
                $body = $controller->{$_controller['method']}($vars[0], $vars[1]);    
            }elseif($_count == 3){
                $body = $controller->{$_controller['method']}($vars[0], $vars[1], $vars[2]);    
            }elseif($_count == 4){
                $body = $controller->{$_controller['method']}($vars[0], $vars[1], $vars[2], $vars[3]);    
            }elseif($_count == 5){
                $body = $controller->{$_controller['method']}($vars[0], $vars[1], $vars[2], $vars[3], $vars[4]);    
            }elseif($_count == 6){
                $body = $controller->{$_controller['method']}($vars[0], $vars[1], $vars[2], $vars[3], $vars[4], $vars[5]);    
            }elseif($_count == 7){
                $body = $controller->{$_controller['method']}($vars[0], $vars[1], $vars[2], $vars[3], $vars[4], $vars[5], $vars[6]);    
            }elseif($_count == 8){
                $body = $controller->{$_controller['method']}($vars[0], $vars[1], $vars[2], $vars[3], $vars[4], $vars[5], $vars[6], $vars[7]);    
            }elseif($_count == 9){
                $body = $controller->{$_controller['method']}($vars[0], $vars[1], $vars[2], $vars[3], $vars[4], $vars[5], $vars[6], $vars[7], $vars[8]);    
            }elseif($_count == 10){
                $body = $controller->{$_controller['method']}($vars[0], $vars[1], $vars[2], $vars[3], $vars[4], $vars[5], $vars[6], $vars[7], $vars[8], $vars[9]);    
            }elseif($_count == 11){
                $body = $controller->{$_controller['method']}($vars[0], $vars[1], $vars[2], $vars[3], $vars[4], $vars[5], $vars[6], $vars[7], $vars[8], $vars[9], $vars[10]);    
            }
            if($ajax_crystal){
                // todo se o método $_controller['method'] executar a damnTable com os dados que a mesma precisa. O buildList deve oferecer os dados da damntable
                if($_controller['method'] == 'buildList' || $_controller['method'] == 'gamesBuildList' || $_controller['method'] == 'newsBuildList' || $_controller['method'] == 'reviewsBuildList' || $_controller['method'] == 'charactersBuildList'){
                    $html = '';
                    if($_controller['controller'] == 'GamesArmorsController'){
                        $_table_list = $body['armors'];
                        $retorno = $app->damnTable($_table_list, null,'json_armors_list', $_REQUEST['maq'], $_REQUEST['game'], $baseUrl);

                        foreach($_table_list['list'] as $armor){
                            $html .= '<div class="container proto-table">' . 
                                $app->damnTable($armor, null,'json_armors_list', $_REQUEST['maq'], $_REQUEST['game'], $baseUrl) .
                            '</div>
                            <div class="divisor-line"></div>';
                        }
                    }elseif($_controller['controller'] == 'GamesItensController'){
                        $_table_list = $body['fullList'];
                        $retorno = $app->damnTable($_table_list, null,'json_itens_list', $_REQUEST['maq'], $_REQUEST['game'], $baseUrl);

                        foreach($_table_list['list'] as $item){
                            $html .= '<div class="container proto-table">' . 
                                $app->damnTable($item, null,'json_itens_list', $_REQUEST['maq'], $_REQUEST['game'], $baseUrl) .
                            '</div>
                            <div class="divisor-line"></div>';
                        }
                    }elseif($_controller['controller'] == 'GamesLocationsController'){
                        $_table_list = $body['fullList'];
                        $retorno = $app->damnTable($_table_list, null,'json_itens_list', $_REQUEST['maq'], $_REQUEST['game'], $baseUrl);

                        foreach($_table_list['list'] as $local){
                            $html .= '<div class="col-lg-4 col-md-4 col-6">
                                        <div class="personagem-bloco">
                                            <a title="'.$local['title'].'" href="'.$local['url_full'].'">
                                                <div class="capa" style="background-image:url('.$local['img_list_url'] .')">
                                                    <div class="degrade">
                                                        <div class="info">
                                                            <div class="titulo">'.$local['title'].'</div>
                                                            <div class="descricao">'.$local['division'].'</div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    </div>';
                        }
                    }elseif($_controller['controller'] == 'GamesSkillsController'){
                        $_table_list = $body['skills'];
                        $retorno = $app->damnTable($_table_list, null,'json_skills_list', $_REQUEST['maq'], $_REQUEST['game'], $baseUrl);

                        foreach($_table_list['list'] as $item){
                            $html .= '<div class="container proto-table">' . 
                                $app->damnTable($item, null,'json_skills_list', $_REQUEST['maq'], $_REQUEST['game'], $baseUrl) .
                            '</div>
                            <div class="divisor-line"></div>';
                        }
                    }elseif($_controller['controller'] == 'GamesWeaponsController'){
                        $_table_list = $body['lista'];
                        $retorno = $app->damnTable($_table_list, null,'json_weapons_list', $_REQUEST['maq'], $_REQUEST['game'], $baseUrl);

                        foreach($_table_list['list'] as $item){
                            $html .= '<div class="container proto-table">' . 
                                $app->damnTable($item, null,'json_weapons_list', $_REQUEST['maq'], $_REQUEST['game'], $baseUrl) .
                            '</div>
                            <div class="divisor-line"></div>';
                        }
                    }elseif($_controller['controller'] == 'GamesEnemiesController'){
                        $_table_list = $body['fullList'];
                        $retorno = $app->damnTable($_table_list, null,'json_enemies_list', $_REQUEST['maq'], $_REQUEST['game'], $baseUrl);

                        foreach($_table_list['list'] as $item){
                            $html .= '<div class="container proto-table">' . 
                                $app->damnTable($item, null,'json_enemies_list', $_REQUEST['maq'], $_REQUEST['game'], $baseUrl) .
                            '</div>
                            <div class="divisor-line"></div>';
                        }
                    }elseif($_controller['controller'] == 'GamesMagicsController'){
                        $_table_list = $body['fullList'];
                        $retorno = $app->damnTable($_table_list, null,'json_magics_list', $_REQUEST['maq'], $_REQUEST['game'], $baseUrl);

                        foreach($_table_list['list'] as $item){
                            $html .= '<div class="container proto-table">' . 
                                $app->damnTable($item, null,'json_magics_list', $_REQUEST['maq'], $_REQUEST['game'], $baseUrl) .
                            '</div>
                            <div class="divisor-line"></div>';
                        }
                    }elseif($_controller['controller'] == 'GamesController'){
                        $_table_list = $body;
                        $html        = $_table_list['html'];
                    }elseif($_controller['controller'] == 'NewsController'){
                        $_table_list = $body;
                        $html        = $_table_list['html'];
                    }elseif($_controller['controller'] == 'GamesAccessoriesController'){
                        $_table_list = $body['fullList'];
                        $retorno = $app->damnTable($_table_list, null,'json_accessories_list', $_REQUEST['maq'], $_REQUEST['game'], $baseUrl);

                        foreach($_table_list['list'] as $item){
                            $html .= '<div class="container proto-table">' . 
                                $app->damnTable($item, null,'json_accessories_list', $_REQUEST['maq'], $_REQUEST['game'], $baseUrl) .
                            '</div>
                            <div class="divisor-line"></div>';
                        }
                    }
                    $_json['html']  = $html;
                    $_json['total'] = $_table_list['count']['total'];
                    echo json_encode($_json);
                }elseif($_controller['method'] == 'search'){
                    echo json_encode($body);
                }else{
                    print_r($body);
                }
                die();
            }
            $app->gainExp(2);
            $app->setSite('titulo', $body['site']['titulo']);
            $app->setSite('descricao', $body['site']['descricao']);
            $app->setSite('keywords', $body['site']['keywords']);
            $app->setSite('share_img', (!empty($body['site']['share_img'])) ? $body['site']['share_img'] : 'https://www.savecrystal.com.br/resources/images/logo.png');
            echo $app->corpo(compact('body', 'share'));                
        }else{
            header("HTTP/1.0 404 Not Found");
            echo '<span style="font-family:Roboto">URL não cadastrada <b>' . $fullUrl . '</b> </span>';
        }
    }

    public function loadOld()
    {
        $url       = $this->getUrl();
        $url_count = count(array_filter($url)); 
        $routes    = $this->getRoute();
        $fullUrl   = implode('/', $url);
        $fullUrl   = substr($fullUrl, 1);

        if(isset($routes[$fullUrl])){
            echo 'carrega essa caralha';
        }else{
            $vars          = [];
            $final_url     = [];
            $str_url_route = '';

            // foreach($routes as $key => $p_route){
            //     if(substr($p_route, 0, 1) == '{'){
            //         $str_url_route .= '!';
            //     }else{
            //         $str_url_route .= '' . $p_route;
            //     }
            // }
            $aux = [];
            foreach($url as $uKey => $uPiece){
                foreach($routes  as $rKey => $router){
                    if(count(array_filter($router['path'])) == $url_count){  
                        foreach($router['path']  as $rKey2 => $route){
                            if(isset($route) && $route == $uPiece){
                                $aux[$uKey] = $uPiece;
                            }else{
                                if(!isset($aux[$uKey]) && $rKey2 == $uKey && substr($route, 0, 1) == '{'){
                                    $aux[$uKey] = $route; 
                                    continue;
                                }else{
                                    echo $uKey .  ', ';
                                }
                            }
                        }
                    }
                }
            }
            // $fullUrl = implode('/', end($aux));
            // echo count(array_filter($router['path'])) . ' - ' . $url_count;
            print_r($aux);
            // print_r($routes);
            die();
            foreach($routes as $rKey => $route){
                // if(count(array_filter($route['path'])) == $url_count){                    
                //     foreach($url as $key => $piece){
                //         if($key > 0 & count($final_url) < (count($url) - 1)){
                //             if(substr($route['path'][$key], 0, 1) == '{'){
                //                 $final_url[$route['path'][$key]] = $route['path'][$key];
                //                 $vars[] = $piece;
                //             }elseif($route['path'][$key] == $piece){
                //                 $final_url[$route['path'][$key]] = $route['path'][$key];
                //             }else{
                //                 continue;
                //             }
                //         }
                //     }
                // }else{
                //     continue;
                // }
            }

            $fullUrl = '/' . implode('/', $final_url);
        }
        // $str_url   = '';
        // foreach($final_url as $key => $p_route){
        //     if(substr($p_route, 0, 1) == '{'){
        //         $str_url .= '/!';
        //     }else{
        //         $str_url .= '/' . $p_route;
        //     }
        // }
        // echo print_r($url); die();
        // echo $str_url; die();
        if(isset($routes[$fullUrl])){
            require 'app/init/starter.php';
            $className  = 'App\\controllers\\' . $routes[$fullUrl]['controller'];
            $controller = new $className();
            $_count     = count($vars);

            if($_count == 0){
                $body = $controller->{$routes[$fullUrl]['method']}();
            }elseif($_count == 1){
                $body = $controller->{$routes[$fullUrl]['method']}($vars[0]);    
            }elseif($_count == 2){
                $body = $controller->{$routes[$fullUrl]['method']}($vars[0], $vars[1]);    
            }elseif($_count == 3){
                $body = $controller->{$routes[$fullUrl]['method']}($vars[0], $vars[1], $vars[2]);    
            }elseif($_count == 4){
                $body = $controller->{$routes[$fullUrl]['method']}($vars[0], $vars[1], $vars[2], $vars[3]);    
            }
            echo $app->corpo(compact('body', 'share'));                
        }else{
            echo '<span style="font-family:Roboto">URL não cadastrada <b>' . $fullUrl . '</b> </span>';
        }
    }
}

$route = new Router($_SERVER);
$route->redirectToCrystal();
// $route->setRoute('/', 'PrincipalController@index');
// $route->setRoute('/games', 'GamesController@index');
// $route->setRoute('/games/{maq}', 'GamesFolderController@profile');
// $route->setRoute('/games/{maq}/personagens', 'GamesCharactersController@list');
// $route->setRoute('/games/{maq}/personagens/{charName}/{charId}', 'GamesCharactersController@charProfile');
// $route->setRoute('/games/{maq}/equipamentos', 'GamesArmorsController@list');
// $route->setRoute('/games/{maq}/equipamentos/{type}', 'GamesArmorsController@typeList');
// $route->setRoute('/games/{maq}/equipamentos/{type}/{category}', 'GamesArmorsController@categoryList');
// $route->setRoute('/games/{maq}/equipamentos/{type}/{category}/{accessory}/{accessoryId}', 'GamesArmorsController@armorProfile');
// $route->setRoute('/games/{maq}/magias', 'GamesMagicsController@profile');
// $route->setRoute('/games/{maq}/itens', 'GamesItensController@profile');

$route->load();