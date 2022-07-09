<?php
namespace App\Controllers;

use App\Games;
use App\GamesCharacters;
use App\GamesCharactersJobs;
use App\Files;
use App\controllers\GamesProfileController;
use App\controllers\GamesSkillsController;
use App\GamesDynamicContent;
use App\GamesMagics;
use App\GamesWeapons;
use App\GamesSkills;
use App\GamesSummons;

class GamesCharactersJobsController extends GamesProfileController
{

    public function list($maq){
        parent::profile($maq);
        
        $MPersonagens = new GamesCharactersJobs();
        $game = $this->getGame();

        $this->setBreadcrumbs(['title'=>'Games', 'url'=>$this->getSite('url') . 'games/']);
        $this->setBreadcrumbs(['title'=>$game['title'], 'url'=>$this->getSite('url') . 'games/' . $game['url'] . '/']);
        $this->setBreadcrumbs(['title'=>'Personagens', 'url'=>$this->getSite('url') . 'games/' . $game['url'] . '/personagens/']);

        $this->setSite('titulo', $game['title'] . ' Personagens - Final Fantasy Crystal');
        $this->setSite('descricao', 'Lista de personagens de ' . $game['title'] . ', tenha acesso a armas, habilidades dentre várias outras informações.');
        $this->setSite('keywords', 'final fantasy, personagens, lista de personagens, perfis de personagens ' . $game['title'] . ', ' . $game['alternative_titles'] . ', guides, análises, reviews, square enix, final fantasy series');
        if($game['main_art_url']){
            $this->setSite('share_img', $game['main_art_url']);
        }
        
        if(isset($game['parents']) && count($game['parents']) > 0 && ($game['games_types_id'] == 8 OR $game['games_types_id'] == 7 OR $game['games_types_id'] == 5 OR $game['games_types_id'] == 3 OR $game['games_types_id'] == 2)){
            foreach($game['parents'] as $_game){
                $parentChars = $MPersonagens->getJobsByGame($_game['id']);
                foreach($parentChars as $char){
                    $personagens[$char['id']] = $char;
                }
            }
        }else{
            $personagens = $MPersonagens->getJobsByGame($game['id']);
        }

        foreach($personagens as $key => $personagem){
            $personagens[$key]['url_full'] = $this->getSite('url') . 'games/' . $personagem['url'] . '/jobs/' . $this->url_slug($personagem['title']) . '/' . $personagem['id'];
        }
        
        $dcList       = new GamesDynamicContent();
        $dc           = $dcList->getContent($game['id'], 12);
        $_breadcrumbs = $this->getBreadcrumbs();

        $corpo_game = $this->view('games/jobs', compact('personagens', 'game', 'dc'));
        $body['site']  = $this->getSite(true);
        $body['html'] = $this->view('games/corpo-perfil', compact('game', 'corpo_game'));
        $body['breadcrumbs'] = $_breadcrumbs;
        return $body;

    }

    public function miniaturas($game)
    {
        $MPersonagens = new GamesCharacters();
        $personagens = $MPersonagens->getMiniaturas($game);

    }

    public function innerProfile($maq, $charName, $charId)
    {
        parent::profile($maq);
        $game = $this->getGame();

        $redirectTo = $this->getSite('url') . 'games/' . $game['url'] . '/jobs/';

        if(!is_numeric($charId)){
            $this->redirect($redirectTo);
        }else{
            $MPersonagens = new GamesCharactersJobs();
            $personagem   = $MPersonagens->getJobById($charId);
        }

        if(!isset($personagem)){
            $this->redirect($redirectTo);
            exit();
        }else{
            $magicsList = new GamesMagics();
            $miniaturas   = $MPersonagens->getMiniaturas($game['id']);
            $portraits    = $MPersonagens->getPortraitsByJob($charId);
            $sprites      = $MPersonagens->getSpritesByJob($charId);
            $weaponsCategories = $MPersonagens->getJobWeapons($charId);
            $gearsCategories   = $MPersonagens->getJobGears($charId);
            $skillsCategories  = $MPersonagens->getJobSkills($charId);
            // print_r($weaponsCategories); die();

            $this->setSite('titulo', $game['title'] . ' - Jobs - ' . $personagem['title'] . ' - Final Fantasy Crystal');
            $this->setSite('descricao', 'Conheça mais sobre o Job ' . $personagem['title'] . ' de ' . $game['title'] . ', tenha acesso a armas, habilidades dentre várias outras informações.');
            $this->setSite('keywords', 'final fantasy, jobs, perfil, ' . $personagem['title'] . ', ' . $game['title'] . ', ' . $game['alternative_titles'] . ', guides, análises, reviews, square enix, final fantasy series');
            if(isset($personagem['img_principal_url'])){
                $this->setSite('share_img', $personagem['img_principal_url']);
            }

            $this->setBreadcrumbs(['title'=>'Games', 'url'=>$this->getSite('url') . 'games/']);
            $this->setBreadcrumbs(['title'=>$game['title'], 'url'=>$this->getSite('url') . 'games/' . $game['url'] . '/']);
            $this->setBreadcrumbs(['title'=>'Jobs', 'url'=>$this->getSite('url') . 'games/' . $game['url'] . '/jobs/']);
            $this->setBreadcrumbs(['title'=>$personagem['title'], 'url'=>$this->getSite('url') . 'games/' . $game['url'] . '/jobs/' . $this->url_slug($personagem['title']) . '/' . $personagem['id'] . '/']);

            $personagem['img_principal_url'] = $this->getSite('url_api') . $personagem['img_principal'];

            $config['qtd_characters_per_line']  = $this->getConfig('qtd_characters_per_line');
            $config['currency']                 = $this->getConfig('currency');
            $config['currency_symbol_position'] = $this->getConfig('currency_symbol_position');
            $config['json_weapons_list']        = $this->getConfig('json_weapons_list');
            $config['json_skills_list']         = $this->getConfig('json_skills_list');
            $config['skills_name']              = $this->getConfig('skills_name');
            $config['icon_max_width']           = $this->getConfig('icon_max_width');
            
            foreach($miniaturas as $key => $miniatura){
                $miniaturas[$key]['url_char'] = $this->getSite('url') . 'games/' . $game['url'] . '/jobs/' . $this->url_slug($miniatura['title']) . '/' . $miniatura['id'];
                if($miniatura['id'] == $charId){
                    $personagem['img_mini_url'] = $miniatura['img_principal'];
                }
            }
        
            // print_r($teste);
            // die();
            $galList = new Files();
            $imagens = $galList->getGaleriaByCharacter($charId, $game['id']);

            $dcList = new GamesDynamicContent();
            $dc     = $dcList->getContent($game['id'], 1, $charId);

            $suList  = new GamesSummons();
            $summons = $suList->getSummonCompatibilityByChar($charId);
            foreach($summons as $key => $summon){
                $summons[$key]['url'] = $this->getSite('url') . 'games/' . $game['url'] . '/summons/' . $this->url_slug($summon['name']) . '/' . $summon['id'];
            }

            // $this->getConfig('skills_name');
            $skillsList = new GamesSkills();
            $skills     = $skillsList->getCharactersSkillsByGame($game['id'], $charId, '(8,9)');

            $skillsController = new GamesSkillsController();

            $corpo_game = $this->view('games/jobs-profile', compact('personagem', 'game', 'gearsCategories', 'skillsController', 'skillsCategories', 'portraits', 'sprites', 'dc', 'miniaturas', 'config', 'weaponsCategories', 'skills', 'imagens', 'summons'));

            $_breadcrumbs = $this->getBreadcrumbs();
            $body['site']  = $this->getSite(true);
            $body['html']  = $this->view('games/corpo-perfil', compact('game', 'corpo_game'));
            $body['breadcrumbs'] = $_breadcrumbs;
            return $body;
        }
    }
}