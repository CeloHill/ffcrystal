<?php
namespace App\Controllers;

use App\Games;
use App\GamesCharacters;
use App\Files;
use App\controllers\GamesProfileController;
use App\GamesDynamicContent;
use App\GamesMagics;
use App\GamesArmors;
use App\GamesWeapons;
use App\GamesAccessories;


class GamesWeaponsController extends GamesProfileController
{

    public function list($maq, $category = null){
        parent::profile($maq);
        
        $game = $this->getGame();

        $this->setSite('titulo', $game['title'] . ' Armas - Save Crystal');
        $this->setSite('descricao', 'Lista de Armas de ' . $game['title'] . ', dados completos de todas as armas.');
        $this->setSite('keywords', 'final fantasy, weapons ' . $game['title'] . ', armas ' . $game['title'] . ', equipamentos, ' . $game['title'] . ', ' . $game['alternative_titles'] . ', guides, análises, reviews, square enix, final fantasy series');
        if($game['main_art_url']){
            $this->setSite('share_img', $game['main_art_url']);
        }
        $this->setBreadcrumbs(['title'=>'Games', 'url'=>$this->getSite('url') . 'games/']);
        $this->setBreadcrumbs(['title'=>$game['title'], 'url'=>$this->getSite('url') . 'games/' . $game['url'] . '/']);
        $this->setBreadcrumbs(['title'=>'Armas', 'url'=>$this->getSite('url') . 'games/' . $game['url'] . '/armas/']);

        $_armas     = $this->buildList($maq, $game['id'], $category);
        $armas      = $_armas['lista'];
        $categorias = $_armas['categorias'];
        
        
        $config['currency']                 = $this->getConfig('currency');
        $config['currency_symbol_position'] = $this->getConfig('currency_symbol_position');
        $config['json_list']                = $this->getConfig('json_weapons_list');
        $config['armors_name']              = $this->getConfig('armors_name');
        $config['icon_max_width']           = $this->getConfig('icon_max_width');

        $model      = new GamesWeapons();
        $acessorios = $model->getList($game['id']);

        $dcList = new GamesDynamicContent();
        $dc     = $dcList->getContent($game['id'], 5);

        $_titulo_principal = 'Armas';
        if($category !== null){
            foreach($categorias as $categoria){
                if($category == $categoria['id']){
                    $_titulo_principal = $categoria['title'];
                    $this->setBreadcrumbs(['title'=>$categoria['title'], 'url'=>'equipamentos']);
                }
            }
        }

        $_breadcrumbs = $this->getBreadcrumbs();
        $corpo_game = $this->view('games/weapons', compact('armas', 'acessorios', 'category', '_titulo_principal', 'categorias', 'config', 'game', 'dc'));
        $body['site']  = $this->getSite(true);
        $body['html']  = $this->view('games/corpo-perfil', compact('game', 'corpo_game', '_breadcrumbs'));
        $body['breadcrumbs'] = $_breadcrumbs;
        return $body;
    }

    public function buildList($maq, $game, $category = null, $query = null, $id = null, $limit = QTDPORPAGINA, $filter = null){
        $magicModel = new GamesMagics();
        $model      = new GamesWeapons();
        $armas      = $model->getList($game, $category, $query, $id, $limit, $filter);
        $categorias = $model->getCategories($game);
        // print_r($armas); die();
        
        foreach ($armas['list'] as $key => $arma){
            $armas['list'][$key]['buy_locations']  = $model->getBuyLocationsByWeapon($arma['id']);
            $armas['list'][$key]['find_locations'] = $model->getFindLocationsByWeapon($arma['id']);
            $armas['list'][$key]['itens_required'] = $model->getItensByWeapon($arma['id']);
            $armas['list'][$key]['magics_list']    = $magicModel->getMagicsByWeapon($arma['id']);
            $armas['list'][$key]['skill_list']     = $magicModel->getSkillsByWeapon($arma['id']);
            $armas['list'][$key]['link']           = $this->getSite('url') . 'games/' . $maq . '/armas/' . $this->url_slug($arma['title']) . '/' . $arma['id'];

            $enemiesDrop = $model->getDropEnemyListByWeapon($arma['id']);
            foreach($enemiesDrop as $keye => $e){
                $enemiesDrop[$keye]['url_enemy'] = $this->getSite('url') . 'games/' . $maq . '/inimigos/' . $this->url_slug($e['name']) . '/' . $e['id'];
            }

            $enemiesSteal = $model->getStealEnemyListByWeapon($arma['id']);
            foreach($enemiesSteal as $keye2 => $e){
                $enemiesSteal[$keye2]['url_enemy'] = $this->getSite('url') . 'games/' . $maq . '/inimigos/' . $this->url_slug($e['name']) . '/' . $e['id'];
            }

            $enemiesMorph = $model->getMorphEnemyListByWeapon($arma['id']);
            foreach($enemiesMorph as $keye3 => $e){
                $enemiesMorph[$keye3]['url_enemy'] = $this->getSite('url') . 'games/' . $maq . '/inimigos/' . $this->url_slug($e['name']) . '/' . $e['id'];
            }
            
            $armas['list'][$key]['enemy_drop']        = $enemiesDrop;  
            $armas['list'][$key]['steal_from']        = $enemiesSteal;  
            $armas['list'][$key]['morph_from']        = $enemiesMorph;  
        }

        $retorno['lista']      = $armas;
        $retorno['categorias'] = $categorias;
        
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
        $redirectTo = $this->getSite('url') . 'games/' . $game['url'] . '/armas/';

        if(!is_numeric($id)){
            $this->redirect($redirectTo);
        }else{
            $model   = new GamesWeapons();
            $profile = $model->getProfile($id);
        }

        if(empty($profile)){
            $this->redirect($redirectTo);
            exit();
        }else{
            $_armas = $this->buildList($maq, $game['id'], null, null, $id);
            $armas = $_armas['lista'];
            $filter = " AND w.id != $id";
            if($armas['list'][0]['games_weapons_categories_id'] > 0){
                $filter .= " AND games_weapons_categories_id = " . $armas['list'][0]['games_weapons_categories_id'];
            }
            $_extraItems = $this->buildList($maq, $game['id'], null, null, null, 3, $filter);
            $extraItems = $_extraItems['lista'];
            $categorias = $_armas['categorias'];
            
            
            $config['currency']                 = $this->getConfig('currency');
            $config['currency_symbol_position'] = $this->getConfig('currency_symbol_position');
            $config['json_list']                = $this->getConfig('json_weapons_list');
            $config['armors_name']              = $this->getConfig('armors_name');
            $config['icon_max_width']           = $this->getConfig('icon_max_width');
    
            $model      = new GamesWeapons();
            $acessorios = $model->getList($game['id']);

            $magicModel = new GamesMagics();

            $this->setSite('titulo', $game['title'] . ' Arma - ' . $profile['title'] . ' - Save Crystal');
            $this->setSite('descricao', 'Tenha acesso a todos os dados da arma ' . $profile['title'] . ' de ' . $game['title'] . '.');
            $this->setSite('keywords', 'final fantasy, ' . $profile['title'] . ', arma ' . $profile['title'] . ' ' . $game['title'] . ', weapons ' . $game['title'] . ', armas ' . $game['title'] . ', equipamentos, ' . $game['title'] . ', ' . $game['alternative_titles'] . ', guides, análises, reviews, square enix, final fantasy series');
            if($game['main_art_url']){
                $this->setSite('share_img', $game['main_art_url']);
            }
            $this->setBreadcrumbs(['title'=>'Games', 'url'=>$this->getSite('url') . 'games/']);
            $this->setBreadcrumbs(['title'=>$game['title'], 'url'=>$this->getSite('url') . 'games/' . $game['url'] . '/']);
            $this->setBreadcrumbs(['title'=>'Armas', 'url'=>$this->getSite('url') . 'games/' . $game['url'] . '/armas/']);
            $this->setBreadcrumbs(['title'=>$profile['title'], 'url'=>$this->getSite('url') . 'games/' . $game['url'] . '/armas/'. $this->url_slug($profile['title']) . '/' . $profile['id']]);

            $dcList = new GamesDynamicContent();
            $dc     = $dcList->getContent($game['id'], 5);
            $dc2    = $dcList->getContent($game['id'], 18, 0, 1);

            $_titulo_principal = 'Armas';

            $_breadcrumbs = $this->getBreadcrumbs();
            // $corpo_game = $this->view('games/weapons-profile', compact('compatibilidade', 'profile', 'config', 'game', 'dc'));
            $corpo_game = $this->view('games/weapons-profile', compact('armas', 'extraItems', 'acessorios', '_titulo_principal', 'categorias', 'config', 'game', 'dc', 'dc2'));
            $body['site']  = $this->getSite(true);
            $body['html']  = $this->view('games/corpo-perfil', compact('game', 'corpo_game', '_breadcrumbs'));
            $body['breadcrumbs'] = $_breadcrumbs;
            return $body;
        }
    }

}