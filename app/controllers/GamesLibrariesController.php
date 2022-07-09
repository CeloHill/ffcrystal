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

class GamesLibrariesController extends GamesProfileController
{

    public function list($maq){
        parent::profile($maq);

        $game            = $this->getGame();
        $_breadcrumbs    = $this->getBreadcrumbs();

        $this->setBreadcrumbs(['title'=>'Games', 'url'=>$this->getSite('url') . 'games/']);
        $this->setBreadcrumbs(['title'=>$game['title'], 'url'=>$this->getSite('url') . 'games/' . $game['url'] . '/']);
        $this->setBreadcrumbs(['title'=>'Galerias', 'url'=>$this->getSite('url') . 'games/' . $game['url'] . '/galerias/']); 

        $this->setSite('titulo', $game['title'] . ' Galerias de Imagens - Final Fantasy Crystal');
        $this->setSite('descricao', 'Galerias de imagens, artworks, logos e wallpapers de ' . $game['title'] . '.');
        $this->setSite('keywords', 'final fantasy, galerias, bibliotecas, artes, artworks, logos, logos de final fantasy, artes de final fantasy, wallpapers final fantasy, guias, ' . $game['title'] . ', ' . $game['alternative_titles'] . ', guides, análises, reviews, square enix, final fantasy series');
        if(isset($game['main_art_url'])){
            $this->setSite('share_img', $game['main_art_url']);
        }

        $galList = new Files();
        $imagens = $galList->getGaleriaByGame($game['id']);
        $categorias = $galList->getCategories($game['id']);
        $corpo_game = $this->view('games/galerias', compact('categorias', 'game', 'imagens'));

        $_breadcrumbs = $this->getBreadcrumbs();
        $body['site']  = $this->getSite(true);
        $body['html'] = $this->view('games/corpo-perfil', compact('game', 'corpo_game'));
        $body['breadcrumbs'] = $_breadcrumbs;
        return $body;

    }


}