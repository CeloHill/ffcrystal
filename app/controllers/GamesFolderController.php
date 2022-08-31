<?php
namespace App\Controllers;

use App\Games;
use App\GamesCharacters;
use App\GamesFolders;
use App\Files;
use App\controllers\GamesProfileController;
use App\GamesEnemies;
use App\GamesLibraries;
use App\News;
use App\GamesPricingByApis;
use App\Users;

class GamesFolderController extends GamesProfileController
{

    public function timeline($id){
        $game          = $this->getGame();
        $gamesModel    = new Games();
        $releaseDates  = $gamesModel->getReleaseDatesTimeline($game['id']);
        $retorno = [];
        $locais['NA'] = 'no Norte da América';
        $locais['JP'] = 'no Japão';
        $locais['AU'] = 'na Austrália';
        $locais['BR'] = 'no Brasil';
        $locais['EU'] = 'na Europa';
        $locais['WW'] = 'ao redor do mundo';
        $locais['KR'] = 'na Coréia';
        $locais['CH'] = 'na China';
        foreach($releaseDates as $date){
            $date_now = date("Y-m-d");

            if ($date_now > $date['release_date']) {
                $rdConsoles     = $gamesModel->getReleaseDatesConsoles($date['id']);
                $rdPubs         = $gamesModel->getReleaseDatesPublishers($date['id']);
                
                if(count($rdConsoles) > 1){
                    $_plataformas_t = 'multiplataforma';
                }else{
                    if(count($rdConsoles) > 0){
                        $_plataformas_t = ' para ' . $rdConsoles[0]['title'];
                    }
                }
                if(isset($rdPubs[0])){
                    $_pub_t = ' pela ' . $rdPubs[0]['title'];
                    
                    $_box = $gamesModel->getBoxes($game['id'], $rdConsoles[0]['id'], $date['games_regions_id']);

                    $retorno[] = [
                        'id'       => $date['id'],
                        'date'     => $this->dateFormat($date['release_date'], 'd/m'),
                        'year'     => $this->dateFormat($date['release_date'], 'Y'),
                        'title'    => 'Lançado ' . $locais[$date['abreviation']] . ' ' . $_plataformas_t,
                        'body'     => $game['title'] . ' é lançado ' . $_pub_t . ' ' . $locais[$date['abreviation']] . ' ' . $_plataformas_t . '.',
                        'img'      => (count($_box) > 0) ? $_box[0]['boxes'] : '',
                        'time_ext' => $this->dateFormat($date['release_date'], 'extenso'),
                        'time_ago' => $this->timeElapsed($date['release_date']),
                    ];
                }
            }
        }
        // print_r($retorno);
        // die();
        return $retorno;
    }

    public function getPricing($game){
        $retorno = [];
        $gamesIn = new GamesPricingByApis();
        $lista = $gamesIn->getDataByGame($game, 'steam');
        foreach($lista as $price){
            $retorno[$price['store']] = ['initial' => $price['initial'], 'final' => $price['final'], 'discount_percent' => $price['discount_percent'], 'initial_formatted' => $price['initial_formatted'], 'final_formatted' => $price['final_formatted']];
        }
        $lista = $gamesIn->getDataByGame($game, 'psn');
        foreach($lista as $price){
            $retorno[$price['store']] = ['initial' => $price['initial'], 'final' => $price['final'], 'discount_percent' => $price['discount_percent'], 'initial_formatted' => $price['initial_formatted'], 'final_formatted' => $price['final_formatted']];
        }
        $lista = $gamesIn->getDataByGame($game, 'iphone');
        foreach($lista as $price){
            $retorno[$price['store']] = ['initial' => $price['initial'], 'final' => $price['final'], 'discount_percent' => $price['discount_percent'], 'initial_formatted' => $price['initial_formatted'], 'final_formatted' => $price['final_formatted']];
        }
        $lista = $gamesIn->getDataByGame($game, 'nintendo');
        foreach($lista as $price){
            $retorno[$price['store']] = ['initial' => $price['initial'], 'final' => $price['final'], 'discount_percent' => $price['discount_percent'], 'initial_formatted' => $price['initial_formatted'], 'final_formatted' => $price['final_formatted']];
        }
        return $retorno;
    }

    public function profile($maq){
        parent::profile($maq);
        
        $MPersonagens  = new GamesCharacters();
        $ModelFolder   = new GamesFolders();
        $files         = new Files();
        $gamesModel    = new Games();
        $enemiesModel  = new GamesEnemies();
        $libraryModel  = new GamesLibraries();
        $usuario       = new Users();
        $game          = $this->getGame();
        $game['parents'] = $gamesModel->getParentGames($game['id']);
        $folder        = $ModelFolder->getDataByGame($game['id']);
        $counter       = $ModelFolder->countData($game['id']);
        $boxes         = $gamesModel->getBoxes($game['id']);
        
        $produtores   = $gamesModel->getCompanies($game['id'], 'producers');
        $publishers   = $gamesModel->getCompanies($game['id'], 'publishers');
        $categories   = $gamesModel->getCategories($game['id']);
        $releaseDates = $gamesModel->getReleaseDates($game['id']);
        $plataformas  = $gamesModel->getConsoles($game['id']);
        $inimigos     = $enemiesModel->getEnemiesByGame($game['id'], 2, null, null, null, null, 3);
        $galerias     = $libraryModel->getByGame($game['id'], 9);
        $timeline     = $this->timeline($game['id']);
        $child        = $gamesModel->checkChild($game['id']);
        $price        = $this->getPricing($game['id']);

        $reviewOficial = $gamesModel->getReviewOficial($game['id']);

        $newsModel       = new News();
        $lista           = $newsModel->getList('', 5, [['table' => ', news_games g', 'where' => ' AND g.games_id = ' . $game['id'] . ' AND g.news_id = n.id']]);
        $corpoListaNews  = $this->view('noticias/news-block-list', compact('lista', 'newsModel'));

        foreach ($inimigos['list'] as $key => $item){
            $inimigos['list'][$key]['link']  = $this->getSite('url') . 'games/' . $maq . '/inimigos/' . $this->url_slug($item['name']) . '/' . $item['id'];
        }

        foreach($releaseDates as $key => $date){
            $releaseDates[$key]['release_date'] = $this->dateFormat($date['release_date']);
        }

        $newOrderRelease = [];
        foreach($releaseDates as $key => $date){
            $newOrderRelease[$date['abreviation']][] = $date;
        }

        $userRate = 0;
        if(isset($_SESSION['users_id'])){
            $userRate = $usuario->getUsersGamesRates($game['id']);
        }
        $usersWhoRated = $gamesModel->getUsersWhoRated($game['id']);

        // print_r($releaseDates); die();

        $this->setBreadcrumbs(['title'=>'Games', 'url'=>$this->getSite('url') . 'games/']);
        $this->setBreadcrumbs(['title'=>$game['title'], 'url'=>$this->getSite('url') . 'games/' . $game['url'] . '/']);
        // $this->setBreadcrumbs(['title'=>'Boxes (Capas) & artes', 'url'=>$this->getSite('url') . 'games/' . $game['url'] . '/']);

        $this->setSite('titulo', $game['title'] . ' - Final Fantasy Crystal');
        $this->setSite('descricao', 'Conheça tudo sobre ' . $game['title'] . '. Personagens, Guias, Chefes e muito mais.');
        $this->setSite('keywords', 'final fantasy, capas de ' . $game['title'] . ', enemies, boxes, capas, guias, ' . $game['title'] . ', ' . $game['alternative_titles'] . ', guides, análises, reviews, square enix, final fantasy series');
        if(isset($game['main_art_url'])){
            $this->setSite('share_img', $game['main_art_url']);
        }
        $miniaturas = $MPersonagens->getMiniaturas($game['id'], 4);
        foreach($miniaturas as $key => $miniatura){
            $miniaturas[$key]['url_char'] = $this->getSite('url') . 'games/' . $game['url'] . '/personagens/' . $this->url_slug($miniatura['name']) . '/' . $miniatura['id'];
        }

        $_breadcrumbs = $this->getBreadcrumbs();
        $corpo_game = $this->view('games/capa', compact('child','price', 'reviewOficial', 'usersWhoRated', 'userRate', 'timeline', 'corpoListaNews', 'folder', 'inimigos', 'galerias', 'produtores', 'plataformas', 'newOrderRelease', 'gamesModel', 'publishers', 'categories', 'miniaturas', 'boxes', 'game', 'counter'));
        $body['site']  = $this->getSite(true);
        $body['html']  = $this->view('games/corpo-perfil', compact('game', 'corpo_game'));
        $body['breadcrumbs'] = $_breadcrumbs;
        return $body;

    }

    public function boxes($maq){
        parent::profile($maq);

        $game    = $this->getGame();
        $mGame   = new Games();
        $boxes   = $mGame->getBoxes($game['id']); 
        $boxesNM = $mGame->getBoxesGeral($game['id']); 
        $_boxes  = [];

        foreach($boxes as $box){
            $_boxes[$box['games_consoles_id']]['main'] = $box['boxes'];
            $_boxes[$box['games_consoles_id']]['plataforma'] = ['title' => $box['plataforma'], 'short'=>$box['short_title']];
        }

        foreach($boxesNM as $box){
            $_boxes[$box['games_consoles_id']]['secondary'][] = $box['boxes'];
        }


        $this->setBreadcrumbs(['title'=>'Games', 'url'=>$this->getSite('url') . 'games/']);
        $this->setBreadcrumbs(['title'=>$game['title'], 'url'=>$this->getSite('url') . 'games/' . $game['url'] . '/']);
        $this->setBreadcrumbs(['title'=>'Capas', 'url'=>$this->getSite('url') . 'games/' . $game['url'] . '/boxes/']);

        $this->setSite('titulo', $game['title'] . ' Boxes e Lançamentos - Final Fantasy Crystal');
        $this->setSite('descricao', 'Conheça as capas de' . $game['title'] . ', veja para todas as plataformas e quando foram lançadas.');
        $this->setSite('keywords', 'final fantasy, inimigos, enemies, boxes, capas, ' . $game['title'] . ', ' . $game['alternative_titles'] . ', guides, análises, reviews, square enix, final fantasy series');
        if(isset($game['main_art_url'])){
            $this->setSite('share_img', $game['main_art_url']);
        }


        $_breadcrumbs  = $this->getBreadcrumbs();
        $corpo_game    = $this->view('games/boxes', compact('_boxes', 'game'));

        $body['site']  = $this->getSite(true);
        $body['html']  = $this->view('games/corpo-perfil', compact('game', 'corpo_game'));
        $body['breadcrumbs'] = $_breadcrumbs;
        return $body;

    }


}