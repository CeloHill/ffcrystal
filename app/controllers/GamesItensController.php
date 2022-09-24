<?php
namespace App\Controllers;

use App\Games;
use App\GamesItens;
use App\Files;
use App\controllers\GamesProfileController;
use App\GamesDynamicContent;
use App\GamesLocations;

class GamesItensController extends GamesProfileController
{

    public function innerProfile($maq, $name, $id)
    {
        parent::profile($maq);
        
        $game = $this->getGame();
        $redirectTo = $this->getSite('url') . 'games/' . $game['url'] . '/itens/';

        if(!is_numeric($id)){
            $this->redirect($redirectTo);
        }else{
            $model = new GamesItens();
            $profile    = $model->getProfile($id);
        }
        // print_r($profile); die();
        if(!isset($profile) || empty($profile)){
            $this->redirect($redirectTo);
        }else{
        
            $config['currency']                 = $this->getConfig('currency');
            $config['currency_symbol_position'] = $this->getConfig('currency_symbol_position');
            $config['json_list']                = $this->getConfig('json_weapons_list');
            $config['armors_name']              = $this->getConfig('armors_name');
            $config['magics_name']              = $this->getConfig('magics_name');
            $config['icon_max_width']           = $this->getConfig('icon_max_width');


            $model = new GamesItens();
            $profile    = $model->getProfile($id);

            $this->setBreadcrumbs(['title'=>'Games', 'url'=>$this->getSite('url') . 'games/']);
            $this->setBreadcrumbs(['title'=>$game['title'], 'url'=>$this->getSite('url') . 'games/' . $game['url'] . '/']);
            $this->setBreadcrumbs(['title'=>'Itens', 'url'=>$this->getSite('url') . 'games/' . $game['url'] . '/itens/']); 
            $this->setBreadcrumbs(['title'=>$profile['title'], 'url'=>$this->getSite('url') . 'games/' . $game['url'] . '/itens/' . $this->url_slug($profile['title']) . '/' . $id]); 

            $this->setSite('titulo', $game['title'] . ' Itens - ' . $profile['title'] . ' - Final Fantasy Crystal');
            $this->setSite('descricao', 'Saiba mais sobre ' . $profile['title'] . ' de ' . $game['title'] . '. Confira várias informações importantes aqui.');
            $this->setSite('keywords', 'final fantasy, itens, ' . $profile['title'] . ', guias, ' . $game['title'] . ', ' . $game['alternative_titles'] . ', guides, análises, reviews, square enix, final fantasy series');
            if($game['main_art_url']){
                $this->setSite('share_img', $game['main_art_url']);
            }


            $profile['buy_locations']  = $model->getBuyLocationsByItem($id);
            $profile['find_locations'] = $model->getFindLocationsByItem($id);
            $profile['link']           = $this->getSite('url') . 'games/' . $maq . '/itens/' . $this->url_slug($profile['title']) . '/' . $id;

            $enemiesDrop = $model->getDropEnemyListByItem($id);
            foreach($enemiesDrop as $keye => $e){
                $enemiesDrop[$keye]['url_enemy'] = $this->getSite('url') . 'games/' . $maq . '/inimigos/' . $this->url_slug($e['name']) . '/' . $e['id'];
            }
            
            $enemiesSteal = $model->getStealEnemyListByItem($id);
            foreach($enemiesSteal as $keye2 => $e){
                $enemiesSteal[$keye2]['url_enemy'] = $this->getSite('url') . 'games/' . $maq . '/inimigos/' . $this->url_slug($e['name']) . '/' . $e['id'];
            }          

            $profile['enemy_drop']         = $enemiesDrop;  
            $profile['steal_from']        = $enemiesSteal;  

            $dcList = new GamesDynamicContent();
            $dc     = $dcList->getContent($game['id'], 2);
            
            $_breadcrumbs = $this->getBreadcrumbs();
            $corpo_game = $this->view('games/itens-profile', compact('profile', 'config', 'game', 'dc'));
            $body['site']  = $this->getSite(true);
            $body['html']  = $this->view('games/corpo-perfil', compact('game', 'corpo_game', '_breadcrumbs'));
            $body['breadcrumbs'] = $_breadcrumbs;
            return $body;
        }
    }

    public function list($maq, $category = null){
        parent::profile($maq);
        
        $files = new Files();
        $game  = $this->getGame();

        $this->setBreadcrumbs(['title'=>'Games', 'url'=>$this->getSite('url') . 'games/']);
        $this->setBreadcrumbs(['title'=>$game['title'], 'url'=>$this->getSite('url') . 'games/' . $game['url'] . '/']);
        $this->setBreadcrumbs(['title'=>'Itens', 'url'=>$this->getSite('url') . 'games/' . $game['url'] . '/itens/']); 

        $this->setSite('titulo', $game['title'] . ' Itens - Final Fantasy Crystal');
        $this->setSite('descricao', 'Lista de itens de ' . $game['title'] . '. Confira várias informações importantes aqui.');
        $this->setSite('keywords', 'final fantasy, itens, guias, ' . $game['title'] . ', ' . $game['alternative_titles'] . ', guides, análises, reviews, square enix, final fantasy series');
        if($game['main_art_url']){
            $this->setSite('share_img', $game['main_art_url']);
        }


        $_itens     = $this->buildList($maq, $game['id'], $category);
        $itens      = $_itens['fullList'];
        $categorias = $_itens['categorias'];

        $config['currency']                 = $this->getConfig('currency');
        $config['currency_symbol_position'] = $this->getConfig('currency_symbol_position');
        $config['json_list']                = $this->getConfig('json_itens_list');
        $config['armors_name']              = $this->getConfig('armors_name');
        $config['icon_max_width']           = $this->getConfig('icon_max_width');

        // print_r($config);

        // echo $game['id']; die();
        $dcList = new GamesDynamicContent();
        $dc     = $dcList->getContent($game['id'], 2);

        $_titulo_principal = 'Itens';

        if($category !== null){
            foreach($categorias as $categoria){
                if($category == $categoria['id']){
                    $_titulo_principal = $categoria['title'];
                    $this->setBreadcrumbs(['title'=>$categoria['title'], 'url'=>'itens']);
                }
            }
        }

        $_breadcrumbs = $this->getBreadcrumbs();
        $corpo_game = $this->view('games/itens', compact('itens', 'category', '_titulo_principal', 'categorias', 'config', 'game', 'dc'));
        $body['site']  = $this->getSite(true);
        $body['html']  = $this->view('games/corpo-perfil', compact('game', 'corpo_game', '_breadcrumbs'));
        $body['breadcrumbs'] = $_breadcrumbs;
        return $body;
    }

    public function buildList($maq, $game, $category = null, $query = null){
        $model = new GamesItens();
        $lista      = $model->getItensByGame($game, $category, $query);
        $categorias = $model->getCategories($game);

        foreach ($lista['list'] as $key => $item){
            $lista['list'][$key]['buy_locations']  = $model->getBuyLocationsByItem($item['id']);
            $lista['list'][$key]['find_locations'] = $model->getFindLocationsByItem($item['id']);
            $lista['list'][$key]['link']           = $this->getSite('url') . 'games/' . $maq . '/itens/' . $this->url_slug($item['title']) . '/' . $item['id'];

            $enemiesDrop = $model->getDropEnemyListByItem($item['id']);
            foreach($enemiesDrop as $keye => $e){
                $enemiesDrop[$keye]['url_enemy'] = $this->getSite('url') . 'games/' . $maq . '/inimigos/' . $this->url_slug($e['name']) . '/' . $e['id'];
            }
            $enemiesSteal = $model->getStealEnemyListByItem($item['id']);
            foreach($enemiesSteal as $keye2 => $e){
                $enemiesSteal[$keye2]['url_enemy'] = $this->getSite('url') . 'games/' . $maq . '/inimigos/' . $this->url_slug($e['name']) . '/' . $e['id'];
            }          
            $lista['list'][$key]['enemy_drop']         = $enemiesDrop;  
            $lista['list'][$key]['steal_from']        = $enemiesSteal;  
        }

        $retorno['categorias'] = $categorias;
        $retorno['fullList']   = $lista;
        
        return $retorno;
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