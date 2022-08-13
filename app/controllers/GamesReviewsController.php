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

class GamesReviewsController extends GamesProfileController
{

    public function article($maq){
        parent::profile($maq);

        $game            = $this->getGame();
        $games           = new Games();
        $this->setSite('titulo', $game['title'] . ' Análise - Final Fantasy Crystal');
        $this->setSite('descricao', 'Análise completa de ' . $game['title'] . ', todos os detalhes, história, jogabilidade e mais.');
        $this->setSite('keywords', 'final fantasy, análise ' . $game['title'] . ', review ' . $game['title'] . ', análise, reviews, ' . $game['title'] . ', ' . $game['alternative_titles'] . ', guides, análises, reviews, square enix, final fantasy series');

        $this->setBreadcrumbs(['title'=>'Games', 'url'=>$this->getSite('url') . 'games/']);
        $this->setBreadcrumbs(['title'=>$game['title'], 'url'=>$this->getSite('url') . 'games/' . $game['url'] . '/']);
        $this->setBreadcrumbs(['title'=>'Análise', 'url'=>$this->getSite('url') . 'games/' . $game['url'] . '/analise/']);
        if($game['main_art_url']){
            $this->setSite('share_img', $game['main_art_url']);
        }

        $_breadcrumbs    = $this->getBreadcrumbs();
        $artigo          = $games->getReviewByGame($game['id']);
        if(!empty($artigo['iconUrl'])){
            $artigo['avatar'] = $artigo['iconUrl'];
        }else{
            $artigo['avatar'] = $artigo['file_url'];
        }
        // if($artigo['iconUrl'])
        $games->updateViewsReviews($artigo['id']);
        $criticas        = $games->getInternetScore($game['id']);
        $corpo_game = $this->view('games/analise', compact('game', 'artigo', 'criticas'));
        $body['site']  = $this->getSite(true);
        $body['html'] = $this->view('games/corpo-perfil', compact('game', 'corpo_game'));
        $body['breadcrumbs'] = $_breadcrumbs;
        return $body;

    }

    function reviewUser()
    {
        $retorno['success'] = false;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $post    = json_decode(file_get_contents('php://input'), true);
            $uMod    = new Games();
            $uMod->addGamerReview($post['game'], $post['review']);
            // $info    = $uMod->removeReaction($post['params']['id'], $post['params']['area'], $post['params']['userToken']);
            
            $retorno['success'] = true;
        }
        return json_encode($retorno);
    }


}