<?php
namespace App\Controllers;

use App\Games;
use App\GamesCharacters;
use App\Files;
use App\controllers\GamesProfileController;
use App\controllers\GamesEnemiesController;
use App\GamesDynamicContent;
use App\GamesLocations;
use App\GamesWeapons;
use App\GamesSkills;
use App\GamesSummons;

class GamesLocationsController extends GamesProfileController
{

    public function list($maq){
        parent::profile($maq);
        
        $MLocais = new GamesLocations();
        $game = $this->getGame();

        $this->setBreadcrumbs(['title'=>'Games', 'url'=>$this->getSite('url') . 'games/']);
        $this->setBreadcrumbs(['title'=>$game['title'], 'url'=>$this->getSite('url') . 'games/' . $game['url'] . '/']);
        $this->setBreadcrumbs(['title'=>'Locais', 'url'=>$this->getSite('url') . 'games/' . $game['url'] . '/locais/']);

        $this->setSite('titulo', $game['title'] . ' Locais - Final Fantasy Crystal');
        $this->setSite('descricao', 'Lista de locais de ' . $game['title'] . ', tenha acesso a lojas com itens, valores, além de tesouros e outros detalhes dos locais.');
        $this->setSite('keywords', 'final fantasy, locais, lista de locais, lista de lugares ' . $game['title'] . ', ' . $game['alternative_titles'] . ', guides, análises, reviews, square enix, final fantasy series');
        if($game['main_art_url']){
            $this->setSite('share_img', $game['main_art_url']);
        }

        $lugares = $MLocais->getLocationsByGame($game['id']);
        
        foreach($lugares['list'] as $key => $local){
            // if($local['img_mini'] > 0){
            //     $img_mini = $files->getDataById($local['img_mini']);
            //     $personagens[$key]['img_mini_url'] = $this->getSite('url_api') . $img_mini['folder'] . $img_mini['title'];
            // }
            // if($local['img_list'] > 0){
            //     $img_list = $files->getDataById($local['img_list']);
            //     $personagens[$key]['img_list_url'] = $this->getSite('url_api') . $img_list['folder'] . $img_list['title'];
            // }
            // if($local['img_profile'] > 0){
            //     $img_profile = $files->getDataById($local['img_list']);
            //     $personagens[$key]['img_profile_url'] = $this->getSite('url_api') . $img_profile['folder'] . $img_profile['title'];
            // }

            $lugares['list'][$key]['url_full'] = $this->getSite('url') . 'games/' . $game['url'] . '/locais/' . $this->url_slug($local['title']) . '/' . $local['id'];
        }
        
        $dcList = new GamesDynamicContent();
        $dc     = $dcList->getContent($game['id'], 6);
        $_breadcrumbs = $this->getBreadcrumbs();

        $corpo_game = $this->view('games/locais', compact('lugares', 'game', 'dc'));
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

    public function map($maq)
    {
        parent::profile($maq);
        $game = $this->getGame();

        $this->setBreadcrumbs(['title'=>'Games', 'url'=>$this->getSite('url') . 'games/']);
        $this->setBreadcrumbs(['title'=>$game['title'], 'url'=>$this->getSite('url') . 'games/' . $game['url'] . '/']);
        $this->setBreadcrumbs(['title'=>'Mapas', 'url'=>$this->getSite('url') . 'games/' . $game['url'] . '/mapa/']);

        $this->setSite('titulo', $game['title'] . ' Mapas - Final Fantasy Crystal');
        $this->setSite('descricao', 'Mapas de ' . $game['title'] . '. Veja os locais nos mapas do game, assim como os tesouros escondidos em cada local.');
        $this->setSite('keywords', 'final fantasy, mapas, map, final fantasy map, mapa final fantasy, ' . $game['title'] . ', mapa ' . $game['title'] . ', ' . $game['alternative_titles'] . ', guides, análises, reviews, square enix, final fantasy series');
        if($game['main_art_url']){
            $this->setSite('share_img', $game['main_art_url']);
        }


        $config['currency']                 = $this->getConfig('currency');
        $config['currency_symbol_position'] = $this->getConfig('currency_symbol_position');
        $config['icon_max_width']           = $this->getConfig('icon_max_width');
        $mapaId  = $this->getConfig('map');
        $files    = new Files();
        $_mapa = $files->getDataById($mapaId);
        $config['mapa'] = $this->getSite('url_api') . $_mapa['folder'] . $_mapa['title'];

        $ModelLocais = new GamesLocations();
        $locais      = $ModelLocais->getLocationsByGame($game['id']);
        $weaponsBuy  = $ModelLocais->getWeaponsLocationsBuyByGame($game['id']);
        $weaponsFind = $ModelLocais->getWeaponsLocationsFindByGame($game['id']);
        $armorsBuy   = $ModelLocais->getArmorsLocationsBuyByGame($game['id']);
        $armorsFind  = $ModelLocais->getArmorsLocationsFindByGame($game['id']);
        $itensBuy    = $ModelLocais->getItemsLocationsBuyByGame($game['id']);
        $itensFind   = $ModelLocais->getItemsLocationsFindByGame($game['id']);


        foreach($locais['list'] as $key => $local){
            foreach($weaponsBuy as $weapon){
                if($weapon['location_id'] == $local['id']){
                    $locais['list'][$key]['weapons_buy'][] = $weapon;
                }
            }
            foreach($armorsBuy as $armor){
                if($armor['location_id'] == $local['id']){
                    $locais['list'][$key]['armors_buy'][] = $armor;
                }
            }
            foreach($armorsFind as $armor){
                if($armor['location_id'] == $local['id']){
                    $locais['list'][$key]['armors_find'][] = $armor;
                }
            }
            foreach($itensBuy as $item){
                if($item['location_id'] == $local['id']){
                    $locais['list'][$key]['items_buy'][] = $item;
                }
            }
            foreach($itensFind as $item){
                if($item['location_id'] == $local['id']){
                    $locais['list'][$key]['items_find'][] = $item;
                }
            }
            foreach($weaponsFind as $weapon){
                if($weapon['location_id'] == $local['id']){
                    $locais['list'][$key]['weapons_find'][] = $weapon;
                }
            }
        }

        // print_r($locais['list']);
        // die();

        $corpo_game = $this->view('games/mapa', compact('locais', 'weaponsBuy', 'game', 'config'));

        $body['html'] = $this->view('games/corpo-perfil', compact('game', 'corpo_game'));
        $body['site']  = $this->getSite(true);

        $_breadcrumbs = $this->getBreadcrumbs();
        $body['breadcrumbs'] = $_breadcrumbs;
        return $body;
    }

    public function buildList($maq, $game, $category = null, $query = null, $pageSize = 20, $id = null)
    {
        $MLocais = new GamesLocations();
        $lugares = $MLocais->getLocationsByGame($game, $category, $query, $pageSize, $id);
        
        foreach($lugares['list'] as $key => $local){
            // if($local['img_mini'] > 0){
            //     $img_mini = $files->getDataById($local['img_mini']);
            //     $personagens[$key]['img_mini_url'] = $this->getSite('url_api') . $img_mini['folder'] . $img_mini['title'];
            // }
            // if($local['img_list'] > 0){
            //     $img_list = $files->getDataById($local['img_list']);
            //     $personagens[$key]['img_list_url'] = $this->getSite('url_api') . $img_list['folder'] . $img_list['title'];
            // }
            // if($local['img_profile'] > 0){
            //     $img_profile = $files->getDataById($local['img_list']);
            //     $personagens[$key]['img_profile_url'] = $this->getSite('url_api') . $img_profile['folder'] . $img_profile['title'];
            // }

            $lugares['list'][$key]['url_full'] = $this->getSite('url') . 'games/' . $maq . '/locais/' . $this->url_slug($local['title']) . '/' . $local['id'];
        }

        // $retorno['categorias'] = $categorias;
        $retorno['fullList']   = $lugares;
        
        return $retorno;
    }

    public function localProfile($maq, $charName, $localId)
    {
        parent::profile($maq);
        $game       = $this->getGame();
        $redirectTo = $this->getSite('url') . 'games/' . $game['url'] . '/itens/';

        if(!is_numeric($localId)){
            $this->redirect($redirectTo);
        }else{
            $locationM   = new GamesLocations();
            $local        = $locationM->getLocationById($localId); 
        }

        if(empty($local)){
            $this->redirect($redirectTo);
        }else{
            $buy         = [];
            $enemies     = [];
            
            $_w = $locationM->getWeaponsBuyByLocation($localId);
            $_i = $locationM->getItensBuyByLocation($localId);
            $_a = $locationM->getArmorsBuyByLocation($localId);
            $_m = $locationM->getMagicsBuyByLocation($localId);

            $weaponsFind = $locationM->getWeaponsFindByLocation($localId);
            $armorsFind  = $locationM->getArmorsFindByLocation($localId);
            $itensFind   = $locationM->getItensFindByLocation($localId);
            $magicsFind  = $locationM->getMagicsFindByLocation($localId);

            if(count($_w) > 0){
                $buy['weapons'] = $_w;
            }
            if(count($_i) > 0){
                $buy['items'] = $_i;
            }
            if(count($_a) > 0){
                $buy['armors'] = $_a;
            }
            if(count($_m) > 0){
                $buy['magics'] = $_m;
            }

            if(count($weaponsFind) > 0){
                $buy['treasures']['weapons'] = $weaponsFind;
            }

            if(count($itensFind) > 0){
                $buy['treasures']['items']   = $itensFind;
            }

            if(count($armorsFind) > 0){
                $buy['treasures']['armors']  = $armorsFind;
            }

            if(count($magicsFind) > 0){
                $buy['treasures']['magics']  = $magicsFind;
            }

            // print_r($buy); die();

            $this->setSite('titulo', $game['title'] . ' ' . $local['title'] . ' - Final Fantasy Crystal');
            $this->setSite('descricao', 'Conheça mais sobre ' . $local['title'] . ' em ' . $game['title'] . ', tenha acesso a armas, habilidades dentre várias outras informações.');
            $this->setSite('keywords', 'final fantasy, personagem, perfil, ' . $local['title'] . ', ' . $game['title'] . ', ' . $game['alternative_titles'] . ', guides, análises, reviews, square enix, final fantasy series');
            if($game['main_art_url']){
                $this->setSite('share_img', $game['main_art_url']);
            }

            $this->setBreadcrumbs(['title'=>'Games', 'url'=>$this->getSite('url') . 'games/']);
            $this->setBreadcrumbs(['title'=>$game['title'], 'url'=>$this->getSite('url') . 'games/' . $game['url'] . '/']);
            $this->setBreadcrumbs(['title'=>'Locais', 'url'=>$this->getSite('url') . 'games/' . $game['url'] . '/locais/']);
            $this->setBreadcrumbs(['title'=>$local['title'], 'url'=>$this->getSite('url') . 'games/' . $game['url'] . '/locais/' . $this->url_slug($local['title']) . '/' . $local['id'] . '/']);

            $config['currency']                 = $this->getConfig('currency');
            $config['currency_symbol_position'] = $this->getConfig('currency_symbol_position');
            $config['json_list']                = $this->getConfig('json_enemies_list');
            $config['skills_name']              = $this->getConfig('skills_name');
            $config['magics_name']              = $this->getConfig('magics_name');
            $config['icon_max_width']           = $this->getConfig('icon_max_width');

            $inimigos   = new GamesEnemiesController();
            $_itens     = $inimigos->buildList($maq, $game['id'], ['location', $localId]);
            $itens      = $_itens['fullList'];

            $dcList = new GamesDynamicContent();
            $dc     = $dcList->getContent($game['id'], 1, $localId);

            $corpo_game = $this->view('games/local-profile', compact('dc', 'buy', 'itens', 'config', 'local', 'game'));

            $_breadcrumbs = $this->getBreadcrumbs();
            $body['site']  = $this->getSite(true);
            $body['html']  = $this->view('games/corpo-perfil', compact('game', 'corpo_game'));
            $body['breadcrumbs'] = $_breadcrumbs;

            return $body;
        }
    }
}