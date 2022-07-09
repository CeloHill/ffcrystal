<?php
namespace App\Controllers;

use App\Games;
use App\GamesCharacters;
use App\Files;
use App\controllers\GamesProfileController;
use App\GamesDynamicContent;
use App\GamesAccessories;


class GamesAccessoriesController extends GamesProfileController
{

    public function list($maq, $category = null){
        parent::profile($maq);
        
        $files = new Files();
        $game  = $this->getGame();
        $this->setSite('titulo', $game['title'] . ' Equipamentos - Acessórios - Final Fantasy Crystal');
        $this->setSite('descricao', 'Lista de equipamentos de ' . $game['title'] . ', saiba onde encontrar e conheça todas as características de cada um deles.');
        $this->setSite('keywords', 'final fantasy, acessórios, accessories, ' . $game['title'] . ', ' . $game['alternative_titles'] . ', guides, análises, reviews, square enix, final fantasy series');
        if($game['main_art_url']){
            $this->setSite('share_img', $game['main_art_url']);
        }
        
        $this->setBreadcrumbs(['title'=>'Games', 'url'=>$this->getSite('url') . 'games/']);
        $this->setBreadcrumbs(['title'=>$game['title'], 'url'=>$this->getSite('url') . 'games/' . $game['url'] . '/']);
        $this->setBreadcrumbs(['title'=>'Acessórios', 'url'=>$this->getSite('url') . 'games/' . $game['url'] . '/acessorios/']);

        $_accessories = $this->buildList($maq, $game['id'], $category);
        $accessories  = $_accessories['fullList'];
        $armors       = $accessories;
        $categorias   = [];
        $category   = null;
        $acessorios = $accessories;
        // print_r($accessories[$key]['compatibility_list']); die();
        $config['currency']                 = $this->getConfig('currency');
        $config['currency_symbol_position'] = $this->getConfig('currency_symbol_position');
        $config['json_armors_list']         = $this->getConfig('json_accessories_list');
        $config['armors_name']              = $this->getConfig('armors_name');
        $config['icon_max_width']           = $this->getConfig('icon_max_width');

        $dcList = new GamesDynamicContent();
        $dc     = $dcList->getContent($game['id'], 4);

        $_titulo_principal = 'Acessórios';

        $_breadcrumbs = $this->getBreadcrumbs();
        $corpo_game = $this->view('games/armors', compact('armors', 'acessorios', 'category', 'categorias', '_titulo_principal', 'config', 'game', 'dc'));
        $body['site']  = $this->getSite(true);
        $body['html']  = $this->view('games/corpo-perfil', compact('game', 'corpo_game', '_breadcrumbs'));
        $body['breadcrumbs'] = $_breadcrumbs;
        return $body;
    }

    public function buildList($maq, $game, $category = null, $query = null){
        $model = new GamesAccessories();
        $accessories     = $model->getAccessoriesByGame($game, $query);

        foreach ($accessories['list'] as $key => $accessory){
            $accessories['list'][$key]['buy_locations']  = $model->getBuyLocationsByAccessory($accessory['id']);
            $accessories['list'][$key]['find_locations'] = $model->getFindLocationsByAccessory($accessory['id']);
            $accessories['list'][$key]['link']           = $this->getSite('url') . 'games/' . $maq . '/acessorios/' . $this->url_slug($accessory['title']) . '/' . $accessory['id'];

            $chars = $model->getCompatibilityByAccessory($accessory['id']);
            foreach($chars as $keyc => $char){
                $chars[$keyc]['url_char'] = $this->getSite('url') . 'games/' . $maq . '/personagens/' . $this->url_slug($char['name']) . '/' . $char['id'];
            }

            $charss = $model->getStartersByAccessory($accessory['id']);
            foreach($charss as $keyc => $char){
                $charss[$keyc]['url_char'] = $this->getSite('url') . 'games/' . $maq . '/personagens/' . $this->url_slug($char['name']) . '/' . $char['id'];
            }

            $enemiesDrop = $model->getDropEnemyListByAccessory($accessory['id']);
            foreach($enemiesDrop as $keye => $e){
                $enemiesDrop[$keye]['url_enemy'] = $this->getSite('url') . 'games/' . $maq . '/inimigos/' . $this->url_slug($e['name']) . '/' . $e['id'];
            }

            $enemiesSteal = $model->getStealEnemyListByAccessory($accessory['id']);
            foreach($enemiesSteal as $keye2 => $e){
                $enemiesSteal[$keye2]['url_enemy'] = $this->getSite('url') . 'games/' . $maq . '/inimigos/' . $this->url_slug($e['name']) . '/' . $e['id'];
            }

            $enemiesMorph = $model->getMorphEnemyListByAccessory($accessory['id']);
            foreach($enemiesMorph as $keye3 => $e){
                $enemiesMorph[$keye3]['url_enemy'] = $this->getSite('url') . 'games/' . $maq . '/inimigos/' . $this->url_slug($e['name']) . '/' . $e['id'];
            }            
            $accessories['list'][$key]['compatibility_list'] = $chars;            
            $accessories['list'][$key]['starters_list']      = $charss;
            $accessories['list'][$key]['enemy_drop']         = $enemiesDrop;  
            $accessories['list'][$key]['steal_from']         = $enemiesSteal;  
            $accessories['list'][$key]['morph_from']         = $enemiesMorph;  
            // $accessories['list'][$key]['magics_list']        = $magicsList->getMagicsByAccessory($accessory['id']);
        }

        // $this->damnTable($accessory, $config, 'json_accessories_list', $game['url']);

        $retorno['fullList']     = $accessories;
        
        return $retorno;
    }

    public function innerProfile($maq, $name, $id)
    {
        parent::profile($maq);
        
        $game = $this->getGame();

        $redirectTo = $this->getSite('url') . 'games/' . $game['url'] . '/acessorios/';

        if(!is_numeric($id)){
            $this->redirect($redirectTo);
        }else{
            $model = new GamesAccessories();
            $profile    = $model->getProfile($id);
        }

        if(!isset($profile)){
            $this->redirect($redirectTo);
            exit();
        }else{

            $this->setSite('titulo', $game['title'] . ' Equipamentos - Acessórios - ' . $profile['title'] . ' - Final Fantasy Crystal');
            $this->setSite('descricao', 'Conheça mais sobre o equipamento ' . $profile['title'] . ' de ' . $game['title'] . ', saiba onde encontrar e conheça todas as características de cada um deles.');
            $this->setSite('keywords', 'final fantasy, equipamentos, accessories, ' . $game['title'] . ', ' . $game['alternative_titles'] . ', guides, análises, reviews, square enix, final fantasy series');

            $this->setBreadcrumbs(['title'=>'Games', 'url'=>$this->getSite('url') . 'games/']);
            $this->setBreadcrumbs(['title'=>$game['title'], 'url'=>$this->getSite('url') . 'games/' . $game['url'] . '/']);
            $this->setBreadcrumbs(['title'=>'Acessórios', 'url'=>$this->getSite('url') . 'games/' . $game['url'] . '/acessorios/']);
            $this->setBreadcrumbs(['title'=>$profile['title'], 'url'=>$this->getSite('url') . 'games/' . $game['url'] . '/acessorios/' . $this->url_slug($profile['title']) . '/' . $profile['id'] . '/']);
            
            $config['currency']                 = $this->getConfig('currency');
            $config['currency_symbol_position'] = $this->getConfig('currency_symbol_position');
            $config['json_list']                = $this->getConfig('json_weapons_list');
            $config['armors_name']              = $this->getConfig('armors_name');
            $config['magics_name']              = $this->getConfig('magics_name');
            $config['icon_max_width']           = $this->getConfig('icon_max_width');


            $profile['buy_locations']  = $model->getBuyLocationsByAccessory($id);
            $profile['find_locations'] = $model->getFindLocationsByAccessory($id);
            $profile['link']           = $this->getSite('url') . 'games/' . $maq . '/acessorios/' . $this->url_slug($profile['title']) . '/' . $id;

            $chars = $model->getCompatibilityByAccessory($id);
            foreach($chars as $keyc => $char){
                $chars[$keyc]['url_char'] = $this->getSite('url') . 'games/' . $maq . '/personagens/' . $this->url_slug($char['name']) . '/' . $char['id'];
            }

            $charss = $model->getStartersByAccessory($id);
            foreach($charss as $keyc => $char){
                $charss[$keyc]['url_char'] = $this->getSite('url') . 'games/' . $maq . '/personagens/' . $this->url_slug($char['name']) . '/' . $char['id'];
            }

            $enemiesDrop = $model->getDropEnemyListByAccessory($id);
            foreach($enemiesDrop as $keye => $e){
                $enemiesDrop[$keye]['url_enemy'] = $this->getSite('url') . 'games/' . $maq . '/inimigos/' . $this->url_slug($e['name']) . '/' . $e['id'];
            }

            $enemiesSteal = $model->getStealEnemyListByAccessory($id);
            foreach($enemiesSteal as $keye2 => $e){
                $enemiesSteal[$keye2]['url_enemy'] = $this->getSite('url') . 'games/' . $maq . '/inimigos/' . $this->url_slug($e['name']) . '/' . $e['id'];
            }

            $enemiesMorph = $model->getMorphEnemyListByAccessory($id);
            foreach($enemiesMorph as $keye3 => $e){
                $enemiesMorph[$keye3]['url_enemy'] = $this->getSite('url') . 'games/' . $maq . '/inimigos/' . $this->url_slug($e['name']) . '/' . $e['id'];
            }            
            $profile['compatibility_list'] = $chars;            
            $profile['starters_list']      = $charss;
            $profile['enemy_drop']         = $enemiesDrop;  
            $profile['steal_from']         = $enemiesSteal;  
            $profile['morph_from']         = $enemiesMorph;  
            
            $dcList = new GamesDynamicContent();
            $dc     = $dcList->getContent($game['id'], 4);

            $_breadcrumbs = $this->getBreadcrumbs();
            $corpo_game = $this->view('games/accessories-profile', compact('profile', 'config', 'game', 'dc'));
            $body['site']  = $this->getSite(true);
            $body['html']  = $this->view('games/corpo-perfil', compact('game', 'corpo_game', '_breadcrumbs'));
            $body['breadcrumbs'] = $_breadcrumbs;
            return $body;
        }
    }

    public function miniaturas($game)
    {
        $MPersonagens = new GamesCharacters();
        $personagens = $MPersonagens->getMiniaturas($game);

    }

    public function EquiProfile($maq, $name, $id)
    {
        parent::profile($maq);
        echo 'uhuuummmm...';
    }

}