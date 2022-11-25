<?php
namespace App\Controllers;

use App\Games;
use App\GamesCharacters;
use App\Files;
use App\controllers\GamesProfileController;
use App\GamesDynamicContent;
use App\GamesLocations;
use App\GamesWeapons;
use App\GamesSkills;
use App\GamesSummons;
use App\News;

class GamesNewsController extends GamesProfileController
{

    public function list($maq){
        parent::profile($maq);

        $game            = $this->getGame();
        $newsModel       = new News();
        $lista           = $newsModel->getList('', 5, [['table' => ', news_games g', 'where' => ' AND g.games_id = ' . $game['id'] . ' AND g.news_id = n.id']]);
        $newsPerLine = 3;
        $corpoListaNews  = $this->view('noticias/news-block-list', compact('lista', 'newsModel', 'newsPerLine'));


        $this->setBreadcrumbs(['title'=>'Games', 'url'=>$this->getSite('url') . 'games/']);
        $this->setBreadcrumbs(['title'=>$game['title'], 'url'=>$this->getSite('url') . 'games/' . $game['url'] . '/']);
        $this->setBreadcrumbs(['title'=>'Notícias & Artigos', 'url'=>$this->getSite('url') . 'games/' . $game['url'] . '/noticias/']);

        $this->setSite('titulo', $game['title'] . ' Notícias & Artigos - Save Crystal');
        $this->setSite('descricao', 'Notícias e artigos de ' . $game['title'] . '. Conheça mais sobre esse incrível universo.');
        $this->setSite('keywords', 'final fantasy, news, notícias, final fantasy news, notícias final fantasy, ' . $game['title'] . ', notícias ' . $game['title'] . ', ' . $game['alternative_titles'] . ', guides, análises, reviews, square enix, final fantasy series');
        if($game['main_art_url']){
            $this->setSite('share_img', $game['main_art_url']);
        }

        $corpo_game = $this->view('games/news', compact('game', 'corpoListaNews'));
        $_breadcrumbs    = $this->getBreadcrumbs();
        $body['site']  = $this->getSite(true);
        $body['html'] = $this->view('games/corpo-perfil', compact('game', 'corpo_game'));
        $body['breadcrumbs'] = $_breadcrumbs;
        return $body;

    }


}