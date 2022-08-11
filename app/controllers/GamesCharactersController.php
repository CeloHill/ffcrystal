<?php
namespace App\Controllers;

use App\Games;
use App\GamesCharacters;
use App\Files;
use App\controllers\GamesProfileController;
use App\GamesDynamicContent;
use App\GamesMagics;
use App\GamesWeapons;
use App\GamesSkills;
use App\GamesSummons;

class GamesCharactersController extends GamesProfileController
{

    public function list($maq){
        parent::profile($maq);
        
        $MPersonagens = new GamesCharacters();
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
                $parentChars = $MPersonagens->getCharactersByGame($_game['id']);
                foreach($parentChars as $char){
                    $personagens[$char['id']] = $char;
                }
            }
        }else{
            $personagens = $MPersonagens->getCharactersByGame($game['id']);
        }
        
        foreach($personagens as $key => $personagem){
            $personagens[$key]['url_full'] = $this->getSite('url') . 'games/' . $personagem['url'] . '/personagens/' . $this->url_slug($personagem['name']) . '/' . $personagem['id'];
        }
        
        $dcList       = new GamesDynamicContent();
        $dc           = $dcList->getContent($game['id'], 1);
        $_breadcrumbs = $this->getBreadcrumbs();

        $corpo_game = $this->view('games/personagens', compact('personagens', 'game', 'dc'));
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

    public function charProfile($maq, $charName, $charId)
    {
        parent::profile($maq);
        $game = $this->getGame();

        $redirectTo = $this->getSite('url') . 'games/' . $game['url'] . '/personagens/';

        if(!is_numeric($charId)){
            $this->redirect($redirectTo);
        }else{
            $MPersonagens = new GamesCharacters();
            $personagem   = $MPersonagens->getCharactersById($charId);
        }

        if(!isset($personagem)){
            $this->redirect($redirectTo);
            exit();
        }else{
            // echo var_dump($personagem); die();
            $magicsList = new GamesMagics();
            $weapons_list = new GamesWeapons();
            $weapons      = $weapons_list->getWeaponsByCharacter($charId);
            foreach ($weapons as $key => $weapon){
                $weapons[$key]['buy_locations']  = $weapons_list->getBuyLocationsByWeapon($weapon['id']);
                $weapons[$key]['find_locations'] = $weapons_list->getFindLocationsByWeapon($weapon['id']);
                $weapons[$key]['itens_required'] = $weapons_list->getItensByWeapon($weapon['id']);
                $weapons[$key]['magics_list']    = $magicsList->getMagicsByWeapon($weapon['id']);
                $weapons[$key]['skill_list']     = $magicsList->getSkillsByWeapon($weapon['id']);
                $weapons[$key]['link']           = $this->getSite('url') . 'games/' . $game['url'] . '/armas/' . $this->url_slug($weapon['title']) . '/' . $weapon['id'];

                $enemiesDrop = $weapons_list->getDropEnemyListByWeapon($weapon['id']);
                foreach($enemiesDrop as $keye => $e){
                    $enemiesDrop[$keye]['url_enemy'] = $this->getSite('url') . 'games/' . $maq . '/inimigos/' . $this->url_slug($e['name']) . '/' . $e['id'];
                }

                $enemiesSteal = $weapons_list->getStealEnemyListByWeapon($weapon['id']);
                foreach($enemiesSteal as $keye2 => $e){
                    $enemiesSteal[$keye2]['url_enemy'] = $this->getSite('url') . 'games/' . $maq . '/inimigos/' . $this->url_slug($e['name']) . '/' . $e['id'];
                }

                $enemiesMorph = $weapons_list->getMorphEnemyListByWeapon($weapon['id']);
                foreach($enemiesMorph as $keye3 => $e){
                    $enemiesMorph[$keye3]['url_enemy'] = $this->getSite('url') . 'games/' . $maq . '/inimigos/' . $this->url_slug($e['name']) . '/' . $e['id'];
                }
                
                $weapons[$key]['enemy_drop']        = $enemiesDrop;  
                $weapons[$key]['steal_from']        = $enemiesSteal;  
                $weapons[$key]['morph_from']        = $enemiesMorph;  
            }
            // print_r($weapons); die();
            $miniaturas   = $MPersonagens->getMiniaturas($game['id']);
            $portraits    = $MPersonagens->getPortraitsByCharacter($charId);
            $sprites      = $MPersonagens->getSpritesByCharacter($charId);

            $this->setSite('titulo', $game['title'] . ' ' . $personagem['name'] . ' - Final Fantasy Crystal');
            $this->setSite('descricao', 'Conheça mais sobre ' . $personagem['name'] . ' de ' . $game['title'] . ', tenha acesso a armas, habilidades dentre várias outras informações.');
            $this->setSite('keywords', 'final fantasy, personagem, perfil, ' . $personagem['name'] . ', ' . $game['title'] . ', ' . $game['alternative_titles'] . ', guides, análises, reviews, square enix, final fantasy series');

            $this->setBreadcrumbs(['title'=>'Games', 'url'=>$this->getSite('url') . 'games/']);
            $this->setBreadcrumbs(['title'=>$game['title'], 'url'=>$this->getSite('url') . 'games/' . $game['url'] . '/']);
            $this->setBreadcrumbs(['title'=>'Personagens', 'url'=>$this->getSite('url') . 'games/' . $game['url'] . '/personagens/']);
            $this->setBreadcrumbs(['title'=>$personagem['name'], 'url'=>$this->getSite('url') . 'games/' . $game['url'] . '/personagens/' . $this->url_slug($personagem['name']) . '/' . $personagem['id'] . '/']);

            $personagem['img_principal_url'] = $this->getSite('url_api') . $personagem['img_principal'];
            if(isset($personagem['img_principal_url'])){
                $this->setSite('share_img', $personagem['img_principal_url']);
            }    

            $config['qtd_characters_per_line']  = $this->getConfig('qtd_characters_per_line');
            $config['currency']                 = $this->getConfig('currency');
            $config['currency_symbol_position'] = $this->getConfig('currency_symbol_position');
            $config['json_weapons_list']        = $this->getConfig('json_weapons_list');
            $config['skills_name']              = $this->getConfig('skills_name');
            $config['icon_max_width']           = $this->getConfig('icon_max_width');
            
            foreach($miniaturas as $key => $miniatura){
                $miniaturas[$key]['url_char'] = $this->getSite('url') . 'games/' . $miniatura['url'] . '/personagens/' . $this->url_slug($miniatura['name']) . '/' . $miniatura['id'];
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

            $corpo_game = $this->view('games/personagens-profile', compact('personagem', 'game', 'portraits', 'sprites', 'dc', 'miniaturas', 'config', 'weapons', 'skills', 'imagens', 'summons'));

            $_breadcrumbs = $this->getBreadcrumbs();
            $body['site']  = $this->getSite(true);
            $body['html']  = $this->view('games/corpo-perfil', compact('game', 'corpo_game'));
            $body['breadcrumbs'] = $_breadcrumbs;
            return $body;
        }
    }

}