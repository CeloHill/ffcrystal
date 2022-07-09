<?php
namespace App\Controllers;

use App\Games;
use App\GamesCharacters;
use App\Files;
use App\controllers\GamesProfileController;
use App\controllers\GamesEnemiesController;
use App\GamesDynamicContent;
use App\GamesLocations;
use App\GamesGuidesChapters;
use App\GamesGuidesPages;
use App\GamesSkills;
use App\GamesSummons;
use App\News;

class GamesGuideController extends GamesProfileController
{

    public function main($maq, $guideId){
        parent::profile($maq);

        $game            = $this->getGame();
        $_breadcrumbs    = $this->getBreadcrumbs();

        $redirectTo = $this->getSite('url') . 'games/' . $game['url'] . '/detonado/';


        $this->setBreadcrumbs(['title'=>'Games', 'url'=>$this->getSite('url') . 'games/']);
        $this->setBreadcrumbs(['title'=>$game['title'], 'url'=>$this->getSite('url') . 'games/' . $game['url'] . '/']);
        $this->setBreadcrumbs(['title'=>'Detonado', 'url'=>$this->getSite('url') . 'games/' . $game['url'] . '/detonado/']); 

        $this->setSite('titulo', $game['title'] . ' Detonado - Final Fantasy Crystal');
        $this->setSite('descricao', 'Guia completo de ' . $game['title'] . '.');
        $this->setSite('keywords', 'final fantasy, ' . $game['title'] . ' passo a passo, ' . $game['title'] . ' passo-a-passo, ' . $game['title'] . ' detonado, ' . $game['title'] . ' zerado, walkthrough ' . $game['title'] . ', guias, ' . $game['title'] . ', ' . $game['alternative_titles'] . ', guides, análises, reviews, square enix, final fantasy series');
        
        $config['currency']                 = $this->getConfig('currency');
        $config['currency_symbol_position'] = $this->getConfig('currency_symbol_position');
        $config['magics_name']              = $this->getConfig('magics_name');
        $config['magics_name_singular']     = $this->getConfig('magics_name_singular');
        $config['icon_max_width']           = $this->getConfig('icon_max_width');
        
        $guideM      = new GamesGuidesChapters();
        $pageM       = new GamesGuidesPages();
        $locationM   = new GamesLocations();
        $buy         = [];
        $enemies     = [];
        if(is_numeric($guideId) && $guideId > 0){
            $locations = $pageM->getLocations($guideId);
            foreach($locations as $_local){
                $_w = $locationM->getWeaponsBuyByLocation($_local['games_locations_id']);
                $_i = $locationM->getItensBuyByLocation($_local['games_locations_id']);
                $_a = $locationM->getArmorsBuyByLocation($_local['games_locations_id']);
                $_m = $locationM->getMagicsBuyByLocation($_local['games_locations_id']);
                if(count($_w) > 0){
                    $buy[$_local['local']]['weapons'] = $_w;
                }
                if(count($_i) > 0){
                    $buy[$_local['local']]['items'] = $_i;
                }
                if(count($_a) > 0){
                    $buy[$_local['local']]['armors'] = $_a;
                }
                if(count($_m) > 0){
                    $buy[$_local['local']]['magics'] = $_m;
                }

                //enemies
                $_e = $locationM->getEnemiesByLocation($_local['games_locations_id']);
                if(count($_e) > 0){
                    $enemies[$_local['local']] = $_e;
                }
            }
            
        }elseif(!empty($guideId) && !is_numeric($guideId)){
            $this->redirect($redirectTo);
        }

        // print_r($enemies); die();
        $menu     = $guideM->getFullMenu($game['id']);
        $page     = $pageM->getContent($game['id'], $guideId);
        $pageM->updateViews($game['id'], $guideId);

        $dc = [];
        $corpo_game = $this->view('games/detonado', compact('menu', 'enemies', 'config', 'buy', 'guideId', 'game', 'page', 'dc'));

        $_breadcrumbs = $this->getBreadcrumbs();
        $body['site']  = $this->getSite(true);
        $body['html'] = $this->view('games/corpo-perfil', compact('game','corpo_game'));
        $body['breadcrumbs'] = $_breadcrumbs;
        return $body;

    }


}