<?php
namespace App\Controllers;

use App\Games;
use App\GamesCharacters;
use App\Files;
use App\controllers\GamesProfileController;
use App\GamesDynamicContent;
use App\GamesMagics;
use App\GamesArmors;
use App\GamesAccessories;


class GamesArmorsController extends GamesProfileController
{

    public function list($maq, $category = null){
        parent::profile($maq);
        
        $files        = new Files();
        $game = $this->getGame();

        $this->setBreadcrumbs(['title'=>'Games', 'url'=>$this->getSite('url') . 'games/']);
        $this->setBreadcrumbs(['title'=>$game['title'], 'url'=>$this->getSite('url') . 'games/' . $game['url'] . '/']);
        $this->setBreadcrumbs(['title'=>'Equipamentos', 'url'=>$this->getSite('url') . 'games/' . $game['url'] . '/equipamentos/']);

        $this->setSite('titulo', $game['title'] . ' Equipamentos - Save Crystal');
        $this->setSite('descricao', 'Lista de equipamentos de ' . $game['title'] . ', saiba onde encontrar e conheça todas as características de cada um deles.');
        $this->setSite('keywords', 'final fantasy, equipamentos, armors, ' . $game['title'] . ', ' . $game['alternative_titles'] . ', guides, análises, reviews, square enix, final fantasy series');
        if($game['main_art_url']){
            $this->setSite('share_img', $game['main_art_url']);
        }

        $_armors = $this->buildList($maq, $game['id'], $category);
        $armors = $_armors['armors'];
        $categorias = $_armors['categorias'];
        // print_r($armors[$key]['compatibility_list']); die();
        $config['currency']                 = $this->getConfig('currency');
        $config['currency_symbol_position'] = $this->getConfig('currency_symbol_position');
        $config['json_armors_list']         = $this->getConfig('json_armors_list');
        $config['armors_name']              = $this->getConfig('armors_name');
        $config['icon_max_width']           = $this->getConfig('icon_max_width');

        $modelAc    = new GamesAccessories();
        $acessorios = $modelAc->getAccessoriesByGame($game['id']);
        
        $dcList = new GamesDynamicContent();
        $dc     = $dcList->getContent($game['id'], 4);

        $_titulo_principal = 'Equipamentos';
        if($category !== null){
            foreach($categorias as $categoria){
                if($category == $categoria['id']){
                    $_titulo_principal = $categoria['title'];
                    $this->setBreadcrumbs(['title'=>$categoria['title'], 'url'=>'equipamentos']);
                }
            }
        }

        $_breadcrumbs = $this->getBreadcrumbs();
        $corpo_game = $this->view('games/armors', compact('armors', 'acessorios', 'category', '_titulo_principal', 'categorias', 'config', 'game', 'dc'));
        $body['site']  = $this->getSite(true);
        $body['html']  = $this->view('games/corpo-perfil', compact('game', 'corpo_game', '_breadcrumbs'));
        $body['breadcrumbs'] = $_breadcrumbs;
        return $body;
    }

    public function buildList($maq, $game, $category = null, $query = null, $id = null, $limit = QTDPORPAGINA, $filter = null){
        $magicsList = new GamesMagics();
        $armorsList = new GamesArmors();
        $armors     = $armorsList->getArmorsByGame($game, $category, $query, $id, $limit, $filter);
        $categorias = $armorsList->getCategories($game);

        foreach ($armors['list'] as $key => $armor){
            $armors['list'][$key]['buy_locations']  = $armorsList->getBuyLocationsByArmor($armor['id']);
            $armors['list'][$key]['find_locations'] = $armorsList->getFindLocationsByArmor($armor['id']);
            $armors['list'][$key]['skill_list']     = $armorsList->getSkillsByArmor($armor['id']);
            $armors['list'][$key]['link']           = $this->getSite('url') . 'games/' . $maq . '/equipamentos/' . $this->url_slug($armor['name']) . '/' . $armor['id'];

            $chars = $armorsList->getCompatibilityByArmor($armor['id']);
            foreach($chars as $keyc => $char){
                $chars[$keyc]['url_char'] = $this->getSite('url') . 'games/' . $maq . '/personagens/' . $this->url_slug($char['name']) . '/' . $char['id'];
            }
            $charss = $armorsList->getStartersByArmor($armor['id']);
            foreach($charss as $keyc => $char){
                $charss[$keyc]['url_char'] = $this->getSite('url') . 'games/' . $maq . '/personagens/' . $this->url_slug($char['name']) . '/' . $char['id'];
            }
            $enemiesDrop = $armorsList->getDropEnemyListByArmor($armor['id']);
            foreach($enemiesDrop as $keye => $e){
                $enemiesDrop[$keye]['url_enemy'] = $this->getSite('url') . 'games/' . $maq . '/inimigos/' . $this->url_slug($e['name']) . '/' . $e['id'];
            }
            $enemiesSteal = $armorsList->getStealEnemyListByArmor($armor['id']);
            foreach($enemiesSteal as $keye2 => $e){
                $enemiesSteal[$keye2]['url_enemy'] = $this->getSite('url') . 'games/' . $maq . '/inimigos/' . $this->url_slug($e['name']) . '/' . $e['id'];
            }
            $enemiesMorph = $armorsList->getMorphEnemyListByArmor($armor['id']);
            foreach($enemiesMorph as $keye3 => $e){
                $enemiesMorph[$keye3]['url_enemy'] = $this->getSite('url') . 'games/' . $maq . '/inimigos/' . $this->url_slug($e['name']) . '/' . $e['id'];
            }            
            $armors['list'][$key]['compatibility_list'] = $chars;            
            $armors['list'][$key]['starters_list']      = $charss;
            $armors['list'][$key]['enemy_drop']         = $enemiesDrop;  
            $armors['list'][$key]['steal_from']        = $enemiesSteal;  
            $armors['list'][$key]['morph_from']        = $enemiesMorph;  
            //steal_from, morph_from          
            // $armors[$key]['compatibility_list'] = $armorsList->getCompatibilityByArmor($armor['id']);
            $armors['list'][$key]['magics_list']        = $magicsList->getMagicsByArmor($armor['id']);
        }

        // $this->damnTable($armor, $config, 'json_armors_list', $game['url']);

        $retorno['categorias'] = $categorias;
        $retorno['armors']     = $armors;
        
        return $retorno;
    }

    public function miniaturas($game)
    {
        $MPersonagens = new GamesCharacters();
        $personagens = $MPersonagens->getMiniaturas($game);

    }

    public function innerProfile($maq, $name, $id)
    {
        parent::profile($maq);
        
        $game = $this->getGame();

        $redirectTo = $this->getSite('url') . 'games/' . $game['url'] . '/equipamentos/';

        if(!is_numeric($id)){
            $this->redirect($redirectTo);
        }else{
            // $model      = new GamesArmors();
            // $profile    = $model->getProfile($id);
            $_armors  = $this->buildList($maq, $game['id'], null, null, $id);
            $armors   = $_armors['armors'];
            $filter = " AND a.id != $id";
            if($armors['list'][0]['games_armors_categories_id'] > 0){
                $filter .= " AND games_armors_categories_id = " . $armors['list'][0]['games_armors_categories_id'];
            }
            $_extraItems = $this->buildList($maq, $game['id'], null, null, null, 3, $filter);
            $extraItems = $_extraItems['armors'];
            $categorias = $_armors['categorias'];
        }

        // if(!isset($profile)){
        if(!isset($armors)){
            $this->redirect($redirectTo);
            exit();
        }else{

            if($game['main_art_url']){
                $this->setSite('share_img', $game['main_art_url']);
            }
    
            // print_r($armors[$key]['compatibility_list']); die();
            $config['currency']                 = $this->getConfig('currency');
            $config['currency_symbol_position'] = $this->getConfig('currency_symbol_position');
            $config['json_armors_list']         = $this->getConfig('json_armors_list');
            $config['armors_name']              = $this->getConfig('armors_name');
            $config['icon_max_width']           = $this->getConfig('icon_max_width');
    
            $modelAc    = new GamesAccessories();
            $acessorios = $modelAc->getAccessoriesByGame($game['id']);
            
            $dcList = new GamesDynamicContent();
            $dc     = $dcList->getContent($game['id'], 4);
    
            $_titulo_principal = 'Equipamentos';
            $category = null;

            $this->setBreadcrumbs(['title'=>'Games', 'url'=>$this->getSite('url') . 'games/']);
            $this->setBreadcrumbs(['title'=>$game['title'], 'url'=>$this->getSite('url') . 'games/' . $game['url'] . '/']);
            $this->setBreadcrumbs(['title'=>'Equipamentos', 'url'=>$this->getSite('url') . 'games/' . $game['url'] . '/equipamentos/']);
            $this->setBreadcrumbs(['title'=>$armors['list'][0]['name'], 'url'=>$this->getSite('url') . 'games/' . $game['url'] . '/equipamentos/' . $this->url_slug($armors['list'][0]['name']) . '/' . $armors['list'][0]['id'] . '/']);

            $this->setSite('titulo', $game['title'] . ' Equipamentos - ' . $armors['list'][0]['name'] . ' - Save Crystal');
            $this->setSite('descricao', 'Conheça mais sobre o equipamento ' . $armors['list'][0]['name'] . ' de ' . $game['title'] . ', saiba onde encontrar e conheça todas as características de cada um deles.');
            $this->setSite('keywords', 'final fantasy, equipamentos, armors, ' . $armors['list'][0]['name'] . ', ' . $game['title'] . ', ' . $game['alternative_titles'] . ', guides, análises, reviews, square enix, final fantasy series');


            // $profile['buy_locations']  = $model->getBuyLocationsByArmor($id);
            // $profile['find_locations'] = $model->getFindLocationsByArmor($id);
            // $profile['link']           = $this->getSite('url') . 'games/' . $maq . '/acessorios/' . $this->url_slug($profile['name']) . '/' . $id;

            // $chars = $model->getCompatibilityByArmor($id);
            // foreach($chars as $keyc => $char){
            //     $chars[$keyc]['url_char'] = $this->getSite('url') . 'games/' . $maq . '/personagens/' . $this->url_slug($char['name']) . '/' . $char['id'];
            // }

            // $charss = $model->getStartersByArmor($id);
            // foreach($charss as $keyc => $char){
            //     $charss[$keyc]['url_char'] = $this->getSite('url') . 'games/' . $maq . '/personagens/' . $this->url_slug($char['name']) . '/' . $char['id'];
            // }

            // $enemiesDrop = $model->getDropEnemyListByArmor($id);
            // foreach($enemiesDrop as $keye => $e){
            //     $enemiesDrop[$keye]['url_enemy'] = $this->getSite('url') . 'games/' . $maq . '/inimigos/' . $this->url_slug($e['name']) . '/' . $e['id'];
            // }

            // $enemiesSteal = $model->getStealEnemyListByArmor($id);
            // foreach($enemiesSteal as $keye2 => $e){
            //     $enemiesSteal[$keye2]['url_enemy'] = $this->getSite('url') . 'games/' . $maq . '/inimigos/' . $this->url_slug($e['name']) . '/' . $e['id'];
            // }

            // $enemiesMorph = $model->getMorphEnemyListByArmor($id);
            // foreach($enemiesMorph as $keye3 => $e){
            //     $enemiesMorph[$keye3]['url_enemy'] = $this->getSite('url') . 'games/' . $maq . '/inimigos/' . $this->url_slug($e['name']) . '/' . $e['id'];
            // }            
            
            // $profile['compatibility_list'] = $chars;            
            // $profile['starters_list']      = $charss;
            // $profile['enemy_drop']         = $enemiesDrop;  
            // $profile['steal_from']         = $enemiesSteal;  
            // $profile['morph_from']         = $enemiesMorph; 
            // $profile['magics_list']        = $magicModel->getMagicsByArmor($id);
            
            $_titulo_principal = 'Armas';

            $_breadcrumbs = $this->getBreadcrumbs();
            // $corpo_game = $this->view('games/armors-profile', compact('profile', 'config', 'game', 'dc'));
            $corpo_game = $this->view('games/armors-profile', compact('armors', 'extraItems', 'category', 'acessorios', '_titulo_principal', 'categorias', 'config', 'game', 'dc'));
            
            $body['site']  = $this->getSite(true);
            $body['html']  = $this->view('games/corpo-perfil', compact('game', 'corpo_game', '_breadcrumbs'));
            $body['breadcrumbs'] = $_breadcrumbs;
            return $body;
        }
    }


}