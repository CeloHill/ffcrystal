<?php
namespace App\Controllers;

use App\Games;
use App\GamesEnemies;
use App\Files;
use App\controllers\GamesProfileController;
use App\GamesDynamicContent;
use App\GamesLocations;

class GamesEnemiesController extends GamesProfileController
{
    public function innerProfile($maq, $name, $id)
    {
        parent::profile($maq);
        $game  = $this->getGame();
        $redirectTo = $this->getSite('url') . 'games/' . $game['url'] . '/inimigos/';

        if(!is_numeric($id)){
            $this->redirect($redirectTo);
        }else{
            $model      = new GamesEnemies();
            $profile    = $model->getProfile($id);
        }

        if(!isset($profile)){
            $this->redirect($redirectTo);
            exit();
        }else{
            $this->setSite('titulo', $game['title'] . ' ' . $profile['name'] . ' - Final Fantasy Crystal');
            $this->setSite('descricao', 'Saiba de tudo sobre ' . $profile['name'] . ' de ' . $game['title'] . ', conheça todos os status, locais, estratégias além de muitas outras informações.');
            $this->setSite('keywords', 'final fantasy, inimigos, enemies, ' . $profile['name'] . ', ' . $game['title'] . ', ' . $game['alternative_titles'] . ', guides, análises, reviews, square enix, final fantasy series');

            $this->setBreadcrumbs(['title'=>'Games', 'url'=>$this->getSite('url') . 'games/']);
            $this->setBreadcrumbs(['title'=>$game['title'], 'url'=>$this->getSite('url') . 'games/' . $game['url'] . '/']);
            $this->setBreadcrumbs(['title'=>'Inimigos', 'url'=>$this->getSite('url') . 'games/' . $game['url'] . '/inimigos/']);
            $this->setBreadcrumbs(['title'=>$profile['name'], 'url'=>$this->getSite('url') . 'games/' . $game['url'] . '/inimigos/' . $this->url_slug($profile['name']) . '/' . $id]);

            $game  = $this->getGame();

            $config['currency']                 = $this->getConfig('currency');
            $config['currency_symbol_position'] = $this->getConfig('currency_symbol_position');
            $config['json_armors_list']         = $this->getConfig('json_accessories_list');
            $config['armors_name']              = $this->getConfig('armors_name');
            $config['icon_max_width']           = $this->getConfig('icon_max_width');

            $profile['find_locations']     = $model->getFindLocationsByEnemy($id);
            $profile['levels']             = $model->getLevels($id);
            $profile['link']               = $this->getSite('url') . 'games/' . $maq . '/inimigos/' . $this->url_slug($profile['name']) . '/' . $id;
            $_info = $model->getLevelsInfos($id);
            $_aux = [];
            
            foreach($_info as $info){
                if(!empty($info['magic'])){
                    $_aux[$info['level']]['magics'][$info['magic_id']]      = ['url'=> $info['magic_id'], 'title' => $info['magic']];
                }

                if(!empty($info['item_drop'])){
                    $_aux[$info['level']]['itens_drop'][$info['item_drop_id']]  = ['url'=> $info['item_drop_id'], 'title' => $info['item_drop']];
                }

                if(!empty($info['item_steal'])){
                    $_aux[$info['level']]['itens_steal'][$info['item_steal_id']] = ['url'=> $info['item_steal_id'], 'title' => $info['item_steal']];
                }

                if(!empty($info['summon'])){
                    $_aux[$info['level']]['magics']['_' + $info['summon_id']]     = ['url'=> $info['summon_id'], 'title' => $info['summon']];
                }

                if(!empty($info['devour'])){
                    $_aux[$info['level']]['devours'][$info['summon_id']]     = ['title' => $info['summon']];
                }
            }

            foreach($_aux as $_k => $info_aux){
                if(isset($_aux[$_k]['magics'])){
                    $title = array();
                    foreach ($_aux[$_k]['magics'] as $key_aux => $row) {
                        $title[$key_aux]    = $row['title'];
                    }
        
                    array_multisort($title, SORT_ASC, $_aux[$_k]['magics']);
                }
                if(isset($_aux[$_k]['itens_drop'])){
                    $title = array();
                    foreach ($_aux[$_k]['itens_drop'] as $key_aux => $row) {
                        $title[$key_aux]    = $row['title'];
                    }
        
                    array_multisort($title, SORT_ASC, $_aux[$_k]['itens_drop']);
                }
                if(isset($_aux[$_k]['itens_steal'])){
                    $title = array();
                    foreach ($_aux[$_k]['itens_steal'] as $key_aux => $row) {
                        $title[$key_aux]    = $row['title'];
                    }
        
                    array_multisort($title, SORT_ASC, $_aux[$_k]['itens_steal']);
                }
            }


            $profile['levels_info'] = $_aux;

            foreach($_aux as $_k => $info_aux){
                $cfk = 0;
                foreach($profile['levels_info'] as $_k2 => $info2){
                    if($_k !== $_k2 && json_encode($info2) == json_encode($info_aux) && $cfk > 0){
                        unset($profile['levels_info'][$_k2]);
                    }
                    $cfk++;
                }
            }
            
            foreach($profile['levels_info'] as $_k2 => $info2){
                $profile['levels_info'][$_k2]['level'][] = ['title' => $_k2 . '+'];
                if(isset($profile['levels'][($_k2 % 10 == 0) ? ($_k2/10) : $_k2 ])){
                    $profile['levels_info'][$_k2]['devour'][] = ['title' => $profile['levels'][($_k2 % 10 == 0) ? ($_k2/10) : $_k2]['devour']];
                }
            }

            $enemiesDrop = $model->getDrops($id);
            $drop = [];
            $steal = [];
            $morph = [];
            foreach($enemiesDrop as $keye => $e){
                if($e['item_id_drop'] > 0){
                    $drop['item'][$e['item_id_drop']]    = [
                        'id' => $e['item_id_drop'], 
                        'title'=> $e['item_drop'], 
                        'url' => $this->getSite('url') . 'games/' . $maq . '/itens/' . $this->url_slug($e['item_drop']) . '/' . $e['item_id_drop']
                    ];
                }
                if($e['weapon_id_drop'] > 0){
                    $drop['weapon'][$e['weapon_id_drop']]    = [
                        'id' => $e['weapon_id_drop'], 
                        'title'=> $e['weapon_drop'], 
                        'url' => $this->getSite('url') . 'games/' . $maq . '/armas/' . $this->url_slug($e['weapon_drop']) . '/' . $e['weapon_id_drop']
                    ];
                }
                if($e['armor_id_drop'] > 0){
                    $drop['armor'][$e['armor_id_drop']]    = [
                        'id' => $e['armor_id_drop'], 
                        'title'=> $e['armor_drop'], 
                        'url' => $this->getSite('url') . 'games/' . $maq . '/equipamentos/' . $this->url_slug($e['armor_drop']) . '/' . $e['armor_id_drop']
                    ];
                }
                if($e['accessory_id_drop'] > 0){
                    $drop['accessory'][$e['accessory_id_drop']]    = [
                        'id' => $e['accessory_id_drop'], 
                        'title'=> $e['accessory_drop'], 
                        'url' => $this->getSite('url') . 'games/' . $maq . '/acessorios/' . $this->url_slug($e['accessory_drop']) . '/' . $e['accessory_id_drop']
                    ];
                }
                if($e['item_id_steal'] > 0){
                    $steal['item'][$e['item_id_steal']]    = [
                        'id' => $e['item_id_steal'], 
                        'title'=> $e['item_steal'], 
                        'url' => $this->getSite('url') . 'games/' . $maq . '/itens/' . $this->url_slug($e['item_steal']) . '/' . $e['item_id_steal']
                    ];
                }
                if($e['weapon_id_steal'] > 0){
                    $steal['weapon'][$e['weapon_id_steal']]    = [
                        'id' => $e['weapon_id_steal'], 
                        'title'=> $e['weapon_steal'], 
                        'url' => $this->getSite('url') . 'games/' . $maq . '/armas/' . $this->url_slug($e['weapon_steal']) . '/' . $e['weapon_id_steal']
                    ];
                }
                if($e['armor_id_steal'] > 0){
                    $steal['armor'][$e['armor_id_steal']]    = [
                        'id' => $e['armor_id_steal'], 
                        'title'=> $e['armor_steal'], 
                        'url' => $this->getSite('url') . 'games/' . $maq . '/equipamentos/' . $this->url_slug($e['armor_steal']) . '/' . $e['armor_id_steal']
                    ];
                }
                if($e['accessory_id_steal'] > 0){
                    $steal['accessory'][$e['accessory_id_steal']]    = [
                        'id' => $e['accessory_id_steal'], 
                        'title'=> $e['accessory_steal'], 
                        'url' => $this->getSite('url') . 'games/' . $maq . '/acessorios/' . $this->url_slug($e['accessory_steal']) . '/' . $e['accessory_id_steal']
                    ];
                }
                if($e['item_id_morph'] > 0){
                    $morph['item'][$e['item_id_morph']]    = [
                        'id' => $e['item_id_morph'], 
                        'title'=> $e['item_morph'], 
                        'url' => $this->getSite('url') . 'games/' . $maq . '/itens/' . $this->url_slug($e['item_morph']) . '/' . $e['item_id_morph']
                    ];
                }
                if($e['weapon_id_morph'] > 0){
                    $morph['weapon'][$e['weapon_id_morph']]    = [
                        'id' => $e['weapon_id_morph'], 
                        'title'=> $e['weapon_morph'], 
                        'url' => $this->getSite('url') . 'games/' . $maq . '/armas/' . $this->url_slug($e['weapon_morph']) . '/' . $e['weapon_id_morph']
                    ];
                }
                if($e['armor_id_morph'] > 0){
                    $morph['armor'][$e['armor_id_morph']]    = [
                        'id' => $e['armor_id_morph'], 
                        'title'=> $e['armor_morph'], 
                        'url' => $this->getSite('url') . 'games/' . $maq . '/equipamentos/' . $this->url_slug($e['armor_morph']) . '/' . $e['armor_id_morph']
                    ];
                }
                if($e['accessory_id_morph'] > 0){
                    $morph['accessory'][$e['accessory_id_morph']]    = [
                        'id' => $e['accessory_id_morph'], 
                        'title'=> $e['accessory_morph'], 
                        'url' => $this->getSite('url') . 'games/' . $maq . '/acessorios/' . $this->url_slug($e['accessory_morph']) . '/' . $e['accessory_id_morph']
                    ];
                }
            }
            $profile['itens_drop']  = $drop;  
            $profile['itens_steal'] = $steal;  
            $profile['itens_morph'] = $morph;  

            $dcList = new GamesDynamicContent();
            $dc     = $dcList->getContent($id, 4);

            $_titulo_principal = 'Armas';

            $_breadcrumbs = $this->getBreadcrumbs();
            $corpo_game = $this->view('games/enemies-profile', compact('profile', 'config', 'game', 'dc'));
            $body['site']  = $this->getSite(true);
            $body['html']  = $this->view('games/corpo-perfil', compact('game', 'corpo_game', '_breadcrumbs'));
            $body['breadcrumbs'] = $_breadcrumbs;
            return $body;
        }
    }

    public function list($maq, $category = null, $class = null){
        parent::profile($maq);
        
        $files = new Files();
        $game  = $this->getGame();

        $this->setSite('titulo', $game['title'] . ' Inimigos - Final Fantasy Crystal');
        $this->setSite('descricao', 'Lista de inimigos de ' . $game['title'] . ', conheça todos os status, locais, estratégias além de muitas outras informações.');
        $this->setSite('keywords', 'final fantasy, inimigos, enemies, ' . $game['title'] . ', ' . $game['alternative_titles'] . ', guides, análises, reviews, square enix, final fantasy series');
        $this->setBreadcrumbs(['title'=>'Games', 'url'=>$this->getSite('url') . 'games/']);
        $this->setBreadcrumbs(['title'=>$game['title'], 'url'=>$this->getSite('url') . 'games/' . $game['url'] . '/']);
        $this->setBreadcrumbs(['title'=>'Inimigos', 'url'=>$this->getSite('url') . 'games/' . $game['url'] . '/inimigos/']);
        if($game['main_art_url']){
            $this->setSite('share_img', $game['main_art_url']);
        }

        $_itens     = $this->buildList($maq, $game['id'], $category, $class);
        $itens      = $_itens['fullList'];
        $categoria  = '';

        $config['currency']                 = $this->getConfig('currency');
        $config['currency_symbol_position'] = $this->getConfig('currency_symbol_position');
        $config['json_list']                = $this->getConfig('json_enemies_list');
        $config['armors_name']              = $this->getConfig('armors_name');


        $dcList = new GamesDynamicContent();
        $dc     = $dcList->getContent($game['id'], 10);

        $_titulo_principal = 'Inimigos';

        if($category !== null){
            $categoria = 'boss';
            $_titulo_principal = 'Chefes';
        }

        $_breadcrumbs = $this->getBreadcrumbs();
        $corpo_game = $this->view('games/enemies', compact('itens', 'category', 'categoria', '_titulo_principal', 'config', 'game', 'dc'));
        $body['site']  = $this->getSite(true);
        $body['html']  = $this->view('games/corpo-perfil', compact('game', 'corpo_game', '_breadcrumbs'));
        $body['breadcrumbs'] = $_breadcrumbs;
        return $body;
    }

    public function buildList($maq, $game, $category = null, $class = null, $query = null, $pageSize = 20, $id = null)
    {
        $model      = new GamesEnemies();
        $lista      = $model->getEnemiesByGame($game, $category, $class, $query, $pageSize, $id);
        
        foreach ($lista['list'] as $key => $item){
            $lista['list'][$key]['find_locations']     = $model->getFindLocationsByEnemy($item['id']);
            $lista['list'][$key]['types']              = $model->getEnemiesCategories($item['id']);
            $lista['list'][$key]['levels']             = $model->getLevels($item['id']);
            $lista['list'][$key]['link']               = $this->getSite('url') . 'games/' . $maq . '/inimigos/' . $this->url_slug($item['name']) . '/' . $item['id'];
            $_info = $model->getLevelsInfos($item['id']);
            $_aux = [];
            foreach($_info as $info){
                if(!empty($info['magic'])){
                    $_aux[$info['level']]['magics'][$info['magic_id']]      = ['url'=> $info['magic_id'], 'title' => $info['magic']];
                }

                if(!empty($info['item_drop'])){
                    $_aux[$info['level']]['itens_drop'][$info['item_drop_id']]  = ['url'=> $info['item_drop_id'], 'title' => $info['item_drop']];
                }

                if(!empty($info['item_steal'])){
                    $_aux[$info['level']]['itens_steal'][$info['item_steal_id']] = ['url'=> $info['item_steal_id'], 'title' => $info['item_steal']];
                }

                if(!empty($info['summon'])){
                    $_aux[$info['level']]['magics']['_' + $info['summon_id']]     = ['url'=> $info['summon_id'], 'title' => $info['summon']];
                }

                if(!empty($info['devour'])){
                    $_aux[$info['level']]['devours'][$info['summon_id']]     = ['title' => $info['summon']];
                }
            }

            foreach($_aux as $_k => $info_aux){
                if(isset($_aux[$_k]['magics'])){
                    $title = array();
                    foreach ($_aux[$_k]['magics'] as $key_aux => $row) {
                        $title[$key_aux]    = $row['title'];
                    }
        
                    array_multisort($title, SORT_ASC, $_aux[$_k]['magics']);
                }
                if(isset($_aux[$_k]['itens_drop'])){
                    $title = array();
                    foreach ($_aux[$_k]['itens_drop'] as $key_aux => $row) {
                        $title[$key_aux]    = $row['title'];
                    }
        
                    array_multisort($title, SORT_ASC, $_aux[$_k]['itens_drop']);
                }
                if(isset($_aux[$_k]['itens_steal'])){
                    $title = array();
                    foreach ($_aux[$_k]['itens_steal'] as $key_aux => $row) {
                        $title[$key_aux]    = $row['title'];
                    }
        
                    array_multisort($title, SORT_ASC, $_aux[$_k]['itens_steal']);
                }
            }


            $lista['list'][$key]['levels_info'] = $_aux;

            // print_r($lista['list'][$key]['level_info']);
            // echo '---';
            // print_r($_aux);
            // die();
            foreach($_aux as $_k => $info_aux){
                $cfk = 0;
                foreach($lista['list'][$key]['levels_info'] as $_k2 => $info2){
                    if($_k !== $_k2 && json_encode($info2) == json_encode($info_aux) && $cfk > 0){
                        unset($lista['list'][$key]['levels_info'][$_k2]);
                    }
                    // if(json_encode($info2) !== json_encode($info_aux)){
                    //     $lista['list'][$key]['levels_info'][$_k2]['level'][] = ['title' => $_k];
                    // }
                    $cfk++;
                }
            }
            
            foreach($lista['list'][$key]['levels_info'] as $_k2 => $info2){
                $lista['list'][$key]['levels_info'][$_k2]['level'][] = ['title' => $_k2 . '+'];
                if(isset($lista['list'][$key]['levels'][($_k2 % 10 == 0) ? ($_k2/10) : $_k2 ])){
                    $lista['list'][$key]['levels_info'][$_k2]['devour'][] = ['title' => $lista['list'][$key]['levels'][($_k2 % 10 == 0) ? ($_k2/10) : $_k2]['devour']];
                }
            }
            // print_r($lista['list'][$key]['levels_info']);
            // die();
            // print_r($lista['list']);
            // die();
            $enemiesDrop = $model->getDrops($item['id']);
            $drop = [];
            $steal = [];
            $morph = [];
            foreach($enemiesDrop as $keye => $e){
                if($e['item_id_drop'] > 0){
                    $drop['item'][$e['item_id_drop']]    = [
                        'id' => $e['item_id_drop'], 
                        'title'=> $e['item_drop'], 
                        'url' => $this->getSite('url') . 'games/' . $maq . '/itens/' . $this->url_slug($e['item_drop']) . '/' . $e['item_id_drop']
                    ];
                }
                if($e['weapon_id_drop'] > 0){
                    $drop['weapon'][$e['weapon_id_drop']]    = [
                        'id' => $e['weapon_id_drop'], 
                        'title'=> $e['weapon_drop'], 
                        'url' => $this->getSite('url') . 'games/' . $maq . '/armas/' . $this->url_slug($e['weapon_drop']) . '/' . $e['weapon_id_drop']
                    ];
                }
                if($e['armor_id_drop'] > 0){
                    $drop['armor'][$e['armor_id_drop']]    = [
                        'id' => $e['armor_id_drop'], 
                        'title'=> $e['armor_drop'], 
                        'url' => $this->getSite('url') . 'games/' . $maq . '/equipamentos/' . $this->url_slug($e['armor_drop']) . '/' . $e['armor_id_drop']
                    ];
                }
                if($e['accessory_id_drop'] > 0){
                    $drop['accessory'][$e['accessory_id_drop']]    = [
                        'id' => $e['accessory_id_drop'], 
                        'title'=> $e['accessory_drop'], 
                        'url' => $this->getSite('url') . 'games/' . $maq . '/acessorios/' . $this->url_slug($e['accessory_drop']) . '/' . $e['accessory_id_drop']
                    ];
                }
                if($e['item_id_steal'] > 0){
                    $steal['item'][$e['item_id_steal']]    = [
                        'id' => $e['item_id_steal'], 
                        'title'=> $e['item_steal'], 
                        'url' => $this->getSite('url') . 'games/' . $maq . '/itens/' . $this->url_slug($e['item_steal']) . '/' . $e['item_id_steal']
                    ];
                }
                if($e['weapon_id_steal'] > 0){
                    $steal['weapon'][$e['weapon_id_steal']]    = [
                        'id' => $e['weapon_id_steal'], 
                        'title'=> $e['weapon_steal'], 
                        'url' => $this->getSite('url') . 'games/' . $maq . '/armas/' . $this->url_slug($e['weapon_steal']) . '/' . $e['weapon_id_steal']
                    ];
                }
                if($e['armor_id_steal'] > 0){
                    $steal['armor'][$e['armor_id_steal']]    = [
                        'id' => $e['armor_id_steal'], 
                        'title'=> $e['armor_steal'], 
                        'url' => $this->getSite('url') . 'games/' . $maq . '/equipamentos/' . $this->url_slug($e['armor_steal']) . '/' . $e['armor_id_steal']
                    ];
                }
                if($e['accessory_id_steal'] > 0){
                    $steal['accessory'][$e['accessory_id_steal']]    = [
                        'id' => $e['accessory_id_steal'], 
                        'title'=> $e['accessory_steal'], 
                        'url' => $this->getSite('url') . 'games/' . $maq . '/acessorios/' . $this->url_slug($e['accessory_steal']) . '/' . $e['accessory_id_steal']
                    ];
                }
                if($e['item_id_morph'] > 0){
                    $morph['item'][$e['item_id_morph']]    = [
                        'id' => $e['item_id_morph'], 
                        'title'=> $e['item_morph'], 
                        'url' => $this->getSite('url') . 'games/' . $maq . '/itens/' . $this->url_slug($e['item_morph']) . '/' . $e['item_id_morph']
                    ];
                }
                if($e['weapon_id_morph'] > 0){
                    $morph['weapon'][$e['weapon_id_morph']]    = [
                        'id' => $e['weapon_id_morph'], 
                        'title'=> $e['weapon_morph'], 
                        'url' => $this->getSite('url') . 'games/' . $maq . '/armas/' . $this->url_slug($e['weapon_morph']) . '/' . $e['weapon_id_morph']
                    ];
                }
                if($e['armor_id_morph'] > 0){
                    $morph['armor'][$e['armor_id_morph']]    = [
                        'id' => $e['armor_id_morph'], 
                        'title'=> $e['armor_morph'], 
                        'url' => $this->getSite('url') . 'games/' . $maq . '/equipamentos/' . $this->url_slug($e['armor_morph']) . '/' . $e['armor_id_morph']
                    ];
                }
                if($e['accessory_id_morph'] > 0){
                    $morph['accessory'][$e['accessory_id_morph']]    = [
                        'id' => $e['accessory_id_morph'], 
                        'title'=> $e['accessory_morph'], 
                        'url' => $this->getSite('url') . 'games/' . $maq . '/acessorios/' . $this->url_slug($e['accessory_morph']) . '/' . $e['accessory_id_morph']
                    ];
                }
                // $enemiesDrop[$keye]['url'] = $this->getSite('url') . 'games/' . $maq . '/inimigos/' . $this->url_slug($e['name']) . '/' . $e['id'];
            }
            // $enemiesSteal = $model->getItemSteal($item['id']);
            // foreach($enemiesSteal as $keye2 => $e){
            //     $enemiesSteal[$keye2]['url_enemy'] = $this->getSite('url') . 'games/' . $maq . '/inimigos/' . $this->url_slug($e['name']) . '/' . $e['id'];
            // }          
            // $enemiesMorph = $model->getItemSteal($item['id']);
            // foreach($enemiesMorph as $keye2 => $e){
            //     $enemiesSteal[$keye2]['url_enemy'] = $this->getSite('url') . 'games/' . $maq . '/inimigos/' . $this->url_slug($e['name']) . '/' . $e['id'];
            // }          
            $lista['list'][$key]['itens_drop'] = $drop;  
            $lista['list'][$key]['itens_steal'] = $steal;  
            $lista['list'][$key]['itens_morph'] = $morph;  
            // $lista['list'][$key]['itens_morph'] = $enemiesMorph;  
        }

        // $retorno['categorias'] = $categorias;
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