<?php
namespace App\Controllers;

use App\Init\Init;
use App\Games;
use App\Files;
use App\SearchConsole;
use App\controllers\GamesFolderController;

class GamesController extends Init
{
    private $game = [];

    public function setGame($game)
    {
        $this->game = $game;
    }

    public function getGame()
    {
        return $this->game;
    }

    public function  search($filter, $type = null, $area = null)
    {
        $_page = '';

        if(isset($_SERVER['HTTP_REFERER'])) {
            $_page = $_SERVER['HTTP_REFERER'];
        }elseif(isset($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $_page = $_SERVER['HTTP_X_FORWARDED_FOR'];
        }

        $games = new Games();

        $lista = $games->search(is_Array($filter) ? $filter['q'] : $filter, $type, $area);

        $search = new SearchConsole();
        $search->search(is_Array($filter) ? $filter['q'] : $filter, $_page);

        return $lista;
    }

    public function gamesBuildList($query = null)
    {
        $games = new Games();
        $lista = $games->getList($query);
        foreach($lista['lista'] as $k => $update){
            $lista['lista'][$k]['percent'] = $this->percentageDevelopment($update['id']);
            $lista['lista'][$k]['guide'] = $this->guideNumbersDone($update['id']);
            $lista['lista'][$k]['lists'] = $this->getTotalUsersListsByGame($update['id']);
            $lista['lista'][$k]['rank'] = $this->getRankByViews($update['id']);
        }
        // print_r($lista['lista']); die();
        $corpoLista    = $this->view('games/games-lista-block', compact('lista', 'games'));
        $retorno['html'] = $corpoLista;
        $retorno['count']['total'] = $lista['total'];
        return $retorno;
    }

    public function reviewsBuildList($query = null)
    {
        $games           = new Games();
        $lista           = $games->getReviews($query);
        $corpoLista      = $this->view('games/analises-lista-block', compact('lista', 'games'));
        $retorno['html'] = $corpoLista;
        $retorno['count']['total'] = $lista['total'];
        return $retorno;
    }

    public function pricingBuildList($query = null)
    {
        $games           = new Games();
        $pricing         = new GamesFolderController();
        $lista           = $games->getPricing($query);
        foreach($lista['lista'] as $k => $game){
            $lista['lista'][$k]['price'] = $pricing->getPricing($game['id']);
        }
        // print_r($lista); die();
        $corpoLista      = $this->view('games/precos-lista-block', compact('lista', 'games'));
        $retorno['html'] = $corpoLista;
        $retorno['count']['total'] = $lista['total'];
        return $retorno;
    }

    public function guideNumbers($game)
    {
        $games   = new Games();
        $guide = $games->gamesConfig($game);

        return $guide;
    }

    public function guideNumbersDone($game)
    {
        $games   = new Games();
        $guide = $games->getPercentTotalDone($game);

        return $guide;
    }

    public function percentageDevelopment($game)
    {
        $games   = new Games();
        $percent = $this->guideNumbers($game);
        $retorno = null;

        if(!empty($percent)){
            $total = $percent['characters'] + 
                    $percent['enemies'] +
                    $percent['armors'] +
                    $percent['skills'] +
                    $percent['weapons'] +
                    $percent['accessories'] +
                    $percent['magics'] +
                    $percent['summons'] +
                    $percent['items'] +
                    $percent['locations'] +
                    $percent['jobs'] +
                    $percent['pages'];

            $actualInfo = $games->getPercentTotalDone($game); 
            $actual = $actualInfo['characters'] + 
                    $actualInfo['enemies'] +
                    $actualInfo['armors'] +
                    $actualInfo['skills'] +
                    $actualInfo['weapons'] +
                    $actualInfo['accessories'] +
                    $actualInfo['magics'] +
                    $actualInfo['summons'] +
                    $actualInfo['items'] +
                    $actualInfo['locations'] +
                    $actualInfo['jobs'] +
                    $actualInfo['pages'];
            // echo $actual . ' / ';
            // echo $total;
            $retorno = intval(($actual*100)/$total);
            if($retorno > 100){
                $retorno = 100;
            }
        }
        return $retorno;
    }

    public function charactersBuildList($query = null, $pageSize = 20)
    {
        $games           = new Games();
        $lista           = $games->getCharacters($query, $pageSize);
        $corpoLista      = $this->view('games/personagens-lista-block', compact('lista', 'games'));
        $retorno['html'] = $corpoLista;
        $retorno['count']['total'] = $lista['total'];
        return $retorno;
    }

    public function getTotalUsersListsByGame($game)
    {
        $retorno = null;
        $games = new Games();
        $lista = $games->getTotalUserListsByGame($game);
        return $lista;

    }

    public function translateMonth()
    {
        $translate[1] = 'Janeiro';
        $translate[2] = 'Fevereiro';
        $translate[3] = 'Março';
        $translate[4] = 'Abril';
        $translate[5] = 'Maio';
        $translate[6] = 'Junho';
        $translate[7] = 'Julho';
        $translate[8] = 'Agosto';
        $translate[9] = 'Setembro';
        $translate[10] = 'Outubro';
        $translate[11] = 'Novembro';
        $translate[12] = 'Dezembro';
        
        return $translate;
    }

    public function translateRegion($region)
    {
        $translate['NA'] = 'na América do Norte';
        $translate['JP'] = 'no Japão';
        $translate['BR'] = 'no Brasil';
        $translate['EU'] = 'na Europa';
        $translate['AU'] = 'na Austrália';
        $translate['WW'] = 'mundialmente';
        $translate['KR'] = 'na Coréia';
        
        return $translate[$region];
    }

    public function charactersBirthdays($game = null)
    {
        $games = new Games();
        $lista = $games->charactersBirthdays($game);
        $retorno = [];

        foreach($lista as $date){
            $info = explode(' de ', $date['birthdate']);
            if(isset($info[1])){
                $retorno[] = ['day' => $info[0], 
                              'month' => (strlen(array_search(ucfirst($info[1]), $this->translateMonth())) == 2) ? array_search(ucfirst($info[1]), $this->translateMonth()) : str_pad(array_search(ucfirst($info[1]), $this->translateMonth()), 2, 0, STR_PAD_LEFT), 
                              'char' => $date['name'], 
                              'birthdate' => $date['birthdate'],
                              'type' => 'birthday',
                              'game_id' =>$date['games_id'],
                              'game_title' =>$date['game'],
                              'char_url' => $this->getSite('url') . 'games/' . $date['url'] . '/personagens/' . $this->url_slug($date['name']) . '/' . $date['id'] . '/',
                              'game_url' => $this->getSite('url') . 'games/' . $date['url'] . '/'
                            ];
            }
        }

        // print_r($retorno);

        return $retorno;
    }

    public function gameReleases()
    {
        $games = new Games();
        $lista = $games->gameReleases();
        $retorno = [];

        foreach($lista as $date){
            $info = explode('-', $date['release_date']);
            $found = false;
            if(isset($info[1])){
                foreach($retorno as $k => $check){
                    if($check['game_id'] == $date['games_id'] && $check['release_date'] == $date['release_date']){
                        $found = true;
                        $retorno[$k]['region'][] = [
                            'title' => $date['region'],
                            'abreviation' => $date['abreviation'],
                            'local' => $this->translateRegion($date['abreviation']),
                        ];
                    }  
                }
                $console_list = '';
                $lista_consoles = $games->gameReleasesPlataform($date['id']);
                // print_r($lista_consoles); die();
                if(isset($lista_consoles[0])){
                    foreach($lista_consoles as $console){
                        $console_list .= strtoupper($console['short_title']) . ', ';
                    }
                }
                $console_list = substr($console_list, 0, -2);
                if(!$found){
                    $retorno[] = ['day' => $info[2], 
                                'month' => $info[1], 
                                'year' => $info[0], 
                                'release_date' => $date['release_date'],
                                'past_years' => idate("Y") - $info[0],
                                'region' => [[
                                    'title' => $date['region'],
                                    'abreviation' => $date['abreviation'],
                                    'local' => $this->translateRegion($date['abreviation']),
                                ]],
                                'consoles' => $console_list,
                                'type' => 'release',
                                'game_id' =>$date['games_id'],
                                'game_title' =>$date['game'],
                                'game_url' => $this->getSite('url') . 'games/' . $date['url'] . '/'
                                ];
                }
            }
        }

        return $retorno;
    }

    public function todayInGames($game = null)
    {
        $retorno = null;
        $games = new Games();
        $lista = $games->getGamesCharactersBirthdays($game);
        if (!empty($lista)) {
            $retorno = $lista[0]['json'];
        }else{
            $retorno = $this->saveTodayInGames($game);
        }

        // print_r($retorno);
        // die();
        
        return json_decode($retorno, true);
    }

    public function saveTodayInGames($game = null)
    {
        $day = '03'; date("d");
        $month = '09'; date("m");
        $calendario = [];
        $retorno = [];
        $calendar = $this->charactersBirthdays($game);
        $releases = $this->gameReleases();
        $dates[] = date('d-m-Y', strtotime(date('d-m-Y') . ' + 2 days'));
        $dates[] = date('d-m-Y', strtotime(date('d-m-Y') . ' + 1 days'));
        $dates[] = date('d-m-Y');
        $dates[] = date('d-m-Y', strtotime(date('d-m-Y') . ' - 1 days'));
        $dates[] = date('d-m-Y', strtotime(date('d-m-Y') . ' - 2 days'));

        foreach($dates as $date){
            $_x = explode('-', $date);
            $retorno[$_x[0] . '/' . $_x[1]] = null;
            foreach($calendar as $date){
                if($_x[0] == $date['day'] && $_x[1] == $date['month']){
                    $retorno[$_x[0] . '/' . $_x[1]]['birthdays'][] = $date;
                }
            }
            foreach($releases as $date){
                if($_x[0] == $date['day'] && $_x[1] == $date['month']){
                    $retorno[$_x[0] . '/' . $_x[1]]['releases'][] = $date;
                }
            }
        }

        $retorno = json_encode($retorno);

        $games = new Games();
        $games->saveGamesCharactersBirthdays($retorno, $game);
        
        // echo date('d-m-Y', strtotime(date('d-m-Y') . ' + 3 days'));
        // echo json_encode($retorno); die();
        return $retorno;
    }

    public function reviews()
    {
        $this->setSite('titulo', 'Save Crystal - Games - Análises');
        $this->setSite('descricao', 'Lista das nossas análises dos games da série Final Fantasy. Conheça nossa opinião sobre cada um deles.');
        $this->setSite('keywords', 'final fantasy, guides, análises, reviews, square enix, final fantasy series, final fantasy vii, final fantasy viii remake, lista de games');

        $this->setBreadcrumbs(['title'=>'Games', 'url'=>$this->getSite('url')  . 'games/']);
        $this->setBreadcrumbs(['title'=>'Análises', 'url'=>$this->getSite('url')  . 'games/analises/']);

        $_breadcrumbs = $this->getBreadcrumbs();

        $games                 = new Games();
        $series                = $games->getSeries();
        $plataformas_lista     = $games->getConsolesList();
        $desenvolvedores_lista = $games->getCompanyByType('desenvolvedores');
        $publicadores_lista    = $games->getCompanyByType('publicadores');
        $categorias_lista      = $games->getCategoriesList();
        $serie_titulo          = '';
        $_short                = '';

        if(defined('SERIE')){
            $serie_titulo = $games->getSerieById(SERIE)['title'];
        }

        if(defined('PLATAFORMA')){
            $serie_titulo = $games->getConsoleById(PLATAFORMA)['title'];
            $_short =  $games->getConsoleById(PLATAFORMA)['short_title'];
        }

        $corpoListaBlock = $this->reviewsBuildList();
        // print_r($corpoListaBlock); die();
        $corpoLista      = $this->view('games/analises-lista', compact('categorias_lista', 'publicadores_lista', 'desenvolvedores_lista', 'corpoListaBlock', 'games', 'series', 'serie_titulo', '_short', 'plataformas_lista'));
        $body['site']    = $this->getSite(true);
        $body['html']    = $this->view('games/corpo-lista', compact('corpoLista'));
        $body['breadcrumbs'] = $_breadcrumbs;

        return $body;
    }

    public function pricing()
    {
        $this->setSite('titulo', 'Save Crystal - Games - Preços');
        $this->setSite('descricao', 'Lista de preços dos games em várias stores online.');
        $this->setSite('keywords', 'final fantasy, guides, análises, preços, promoção, square enix, final fantasy series, final fantasy vii, final fantasy viii remake, lista de games');

        $this->setBreadcrumbs(['title'=>'Games', 'url'=>$this->getSite('url')  . 'games/']);
        $this->setBreadcrumbs(['title'=>'Preços', 'url'=>$this->getSite('url')  . 'games/precos/']);

        $_breadcrumbs = $this->getBreadcrumbs();

        $games                 = new Games();
        $series                = $games->getSeries();
        $plataformas_lista     = $games->getConsolesList();
        $desenvolvedores_lista = $games->getCompanyByType('desenvolvedores');
        $publicadores_lista    = $games->getCompanyByType('publicadores');
        $categorias_lista      = $games->getCategoriesList();
        $serie_titulo          = '';
        $_short                = '';

        if(defined('SERIE')){
            $serie_titulo = $games->getSerieById(SERIE)['title'];
        }

        if(defined('PLATAFORMA')){
            $serie_titulo = $games->getConsoleById(PLATAFORMA)['title'];
            $_short =  $games->getConsoleById(PLATAFORMA)['short_title'];
        }

        $corpoListaBlock = $this->pricingBuildList();
        // print_r($corpoListaBlock); die();
        $corpoLista      = $this->view('games/precos-lista', compact('categorias_lista', 'publicadores_lista', 'desenvolvedores_lista', 'corpoListaBlock', 'games', 'series', 'serie_titulo', '_short', 'plataformas_lista'));
        $body['site']    = $this->getSite(true);
        $body['html']    = $this->view('games/corpo-lista', compact('corpoLista'));
        $body['breadcrumbs'] = $_breadcrumbs;

        return $body;
    }

    public function getRankByViews($game)
    {
        $rank = null;
        $games = new Games();
        $lista = $games->getRankByViews();
        foreach($lista as $game_rank){
            if($game_rank['id'] == $game){
                $rank = $game_rank['rank'];
            }
        }
        return $rank;
    }

    public function characters()
    {
        $this->setSite('titulo', 'Save Crystal - Games - Personagens');
        $this->setSite('descricao', 'Lista e todos os personagens da série Final Fantasy com seus perfils, armas, habilidades, tamanho entre outros atributos.');
        $this->setSite('keywords', 'final fantasy, guides, characters, personagens, final fantasy characters, square enix, final fantasy series, final fantasy vii, final fantasy viii remake, lista de games');

        $this->setBreadcrumbs(['title'=>'Games', 'url'=>$this->getSite('url')  . 'games/']);
        $this->setBreadcrumbs(['title'=>'Personagens', 'url'=>$this->getSite('url')  . 'games/personagens/']);

        $_breadcrumbs = $this->getBreadcrumbs();

        $games                 = new Games();
        $series                = $games->getSeries();
        $plataformas_lista     = $games->getConsolesList();
        $desenvolvedores_lista = $games->getCompanyByType('desenvolvedores');
        $publicadores_lista    = $games->getCompanyByType('publicadores');
        $categorias_lista      = $games->getCategoriesList();
        $serie_titulo          = '';
        $_short                = '';

        if(defined('SERIE')){
            $serie_titulo = $games->getSerieById(SERIE)['title'];
        }

        if(defined('PLATAFORMA')){
            $serie_titulo = $games->getConsoleById(PLATAFORMA)['title'];
            $_short =  $games->getConsoleById(PLATAFORMA)['short_title'];
        }

        $corpoListaBlock = $this->charactersBuildList();
        // print_r($corpoListaBlock); die();
        $corpoLista      = $this->view('games/personagens-lista', compact('categorias_lista', 'publicadores_lista', 'desenvolvedores_lista', 'corpoListaBlock', 'games', 'series', 'serie_titulo', '_short', 'plataformas_lista'));
        $body['site']    = $this->getSite(true);
        $body['html']    = $this->view('games/corpo-lista', compact('corpoLista'));
        $body['breadcrumbs'] = $_breadcrumbs;

        return $body;
    }

    public function index()
    {
        $this->setSite('titulo', 'Save Crystal - Games');
        $this->setSite('descricao', 'Lista completa dos games da série Final Fantasy');
        $this->setSite('keywords', 'final fantasy, guides, square enix, final fantasy series, final fantasy vii, final fantasy viii remake, lista de games');
        $this->setBreadcrumbs(['title'=>'Games', 'url'=>$this->getSite('url') . 'games/']);

        $_breadcrumbs = $this->getBreadcrumbs();

        $games = new Games();
        $lista = $games->getList();

        // print_r($lista); die();
        $series = $games->getSeries();
        $lancamentos  = $games->getGamesNextReleases();
        $plataformas_lista = $games->getConsolesList();
        $desenvolvedores_lista = $games->getCompanyByType('desenvolvedores');
        $publicadores_lista = $games->getCompanyByType('publicadores');
        $categorias_lista = $games->getCategoriesList();
        $serie_titulo = '';
        $_short = '';
        if(defined('SERIE')){
            $serie_titulo = (isset($games->getSerieById(SERIE)['title'])) ? $games->getSerieById(SERIE)['title'] : '';
            $this->setSite('titulo', 'Save Crystal - Games - Série - ' . $serie_titulo);
            $this->setSite('descricao', 'Lista de games da série ' . $serie_titulo );    
        }
        if(defined('PLATAFORMA')){
            $serie_titulo = $games->getConsoleById(PLATAFORMA)['title'];
            $_short =  $games->getConsoleById(PLATAFORMA)['short_title'];
            $this->setSite('titulo', 'Save Crystal - Games - ' . $serie_titulo);
            $this->setSite('descricao', 'Lista de games lançados para ' . $serie_titulo );    
        }
        
        if(defined('DESENVOLVEDOR')){
            $serie_titulo = $games->getCompanyById(DESENVOLVEDOR)['title'];
            $this->setSite('titulo', 'Save Crystal - Games desenvolvidos por ' . $serie_titulo);
            $this->setSite('descricao', 'Lista de games desenvolvidos por ' . $serie_titulo );    
        }

        if(defined('PUBLICADOR')){
            $serie_titulo = $games->getCompanyById(PUBLICADOR)['title'];
            $this->setSite('titulo', 'Save Crystal - Games publicados por ' . $serie_titulo);
            $this->setSite('descricao', 'Lista de games publicados por ' . $serie_titulo );    
        }

        if(defined('CATEGORIA')){
            $serie_titulo = $games->getCategoryById(CATEGORIA)['title'];
            $this->setSite('titulo', 'Save Crystal - Games - ' . $serie_titulo);
            $this->setSite('descricao', 'Lista de games da categoria ' . $serie_titulo );    
        }

        $corpoListaBlock = $this->gamesBuildList();

        $corpoLista    = $this->view('games/games-lista', compact('categorias_lista', 'publicadores_lista', 'desenvolvedores_lista', 'lista', 'lancamentos', 'corpoListaBlock', 'games', 'series', 'serie_titulo', '_short', 'plataformas_lista'));
        $body['site']  = $this->getSite(true);
        $body['html']  = $this->view('games/corpo-lista', compact('corpoLista'));
        $body['breadcrumbs'] = $_breadcrumbs;

        return $body;
    }


}