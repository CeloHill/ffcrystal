<?php
namespace App\Controllers;

use App\Games;
use App\GamesCharacters;
use App\Files;
use App\controllers\GamesProfileController;
use App\GamesDynamicContent;
use App\GamesLocations;
use App\GamesGuidesChapters;
use App\GamesGuidesPages;
use App\GamesSkills;
use App\GamesSummons;
use App\News;
use App\Trophies;

class GamesTrofeusController extends GamesProfileController
{

    public function list($maq, $trophy = null, $trophyId = null){
        parent::profile($maq);

        $game            = $this->getGame();
        $_breadcrumbs    = $this->getBreadcrumbs();
        
        $guideM   = new Trophies();
        if($trophyId !== null){
            $trofeus  = [$guideM->getData($trophyId)];
        }else{
            $trofeus  = $guideM->get($game['id']);
        }
        $trofeusGroup = [];
        foreach($trofeus as $key => $trofeu){
            $trofeusGroup[$trofeu['group_name']][] = $trofeu;
        }

        if($trophyId > 0){
            $this->setBreadcrumbs(['title'=>'Games', 'url'=>$this->getSite('url') . 'games/']);
            $this->setBreadcrumbs(['title'=>$game['title'], 'url'=>$this->getSite('url') . 'games/' . $game['url'] . '/']);
            $this->setBreadcrumbs(['title'=>'Troféus', 'url'=>$this->getSite('url') . 'games/' . $game['url'] . '/trofeus/']); 
            $this->setBreadcrumbs(['title'=>(empty($trofeus[0]['name_ptbr']) ? $trofeus[0]['name_en'] : $trofeus[0]['name_ptbr']), 'url'=>$this->getSite('url') . 'games/' . $game['url'] . '/trofeus/']); 
            
            $this->setSite('titulo', $game['title'] . ' Troféus / Conquistas - ' . (empty($trofeus[0]['name_ptbr']) ? $trofeus[0]['name_en'] : $trofeus[0]['name_ptbr']) . ' - Final Fantasy Crystal');
            $this->setSite('descricao', 'Guia para o troféu ' . (empty($trofeus[0]['name_ptbr']) ? $trofeus[0]['name_en'] : $trofeus[0]['name_ptbr']) . ' de ' . $game['title'] . '.');
            $this->setSite('keywords', 'final fantasy, ' . (empty($trofeus[0]['name_ptbr']) ? $trofeus[0]['name_en'] : $trofeus[0]['name_ptbr']) . ' troféus, ' . $game['title'] . ' passo a passo, ' . $game['title'] . ' passo-a-passo, ' . $game['title'] . ' detonado, ' . $game['title'] . ' zerado, walkthrough ' . $game['title'] . ', guias, ' . $game['title'] . ', ' . $game['alternative_titles'] . ', guides, análises, reviews, square enix, final fantasy series');
        }else{
            $this->setBreadcrumbs(['title'=>'Games', 'url'=>$this->getSite('url') . 'games/']);
            $this->setBreadcrumbs(['title'=>$game['title'], 'url'=>$this->getSite('url') . 'games/' . $game['url'] . '/']);
            $this->setBreadcrumbs(['title'=>'Troféus', 'url'=>$this->getSite('url') . 'games/' . $game['url'] . '/trofeus/']); 
            
            $this->setSite('titulo', $game['title'] . ' Troféus / Conquistas - Final Fantasy Crystal');
            $this->setSite('descricao', 'Guia completo dos troféus de ' . $game['title'] . '.');
            $this->setSite('keywords', 'final fantasy, ' . $game['title'] . ' troféus, ' . $game['title'] . ' passo a passo, ' . $game['title'] . ' passo-a-passo, ' . $game['title'] . ' detonado, ' . $game['title'] . ' zerado, walkthrough ' . $game['title'] . ', guias, ' . $game['title'] . ', ' . $game['alternative_titles'] . ', guides, análises, reviews, square enix, final fantasy series');
        }

        // print_r($trofeusGroup);
        // die();
        $dc = [];
        $corpo_game = $this->view('games/trofeus', compact('trofeusGroup', 'game', 'dc'));

        $_breadcrumbs = $this->getBreadcrumbs();
        $body['site']  = $this->getSite(true);
        $body['html'] = $this->view('games/corpo-perfil', compact('game','corpo_game'));
        $body['breadcrumbs'] = $_breadcrumbs;
        return $body;

    }


}