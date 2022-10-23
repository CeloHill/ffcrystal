<?php
namespace App\Controllers;

use App\Games;
use App\GamesMagics;
use App\Files;
use App\controllers\GamesProfileController;
use App\GamesDynamicContent;
use App\GamesLocations;

class GamesMagicsController extends GamesProfileController
{

    public function list($maq, $category = null){
        parent::profile($maq);
        
        $files = new Files();
        $game  = $this->getGame();

        $this->setBreadcrumbs(['title'=>'Games', 'url'=>$this->getSite('url') . 'games/']);
        $this->setBreadcrumbs(['title'=>$game['title'], 'url'=>$this->getSite('url') . 'games/' . $game['url'] . '/']);
        $this->setBreadcrumbs(['title'=>'Magias', 'url'=>$this->getSite('url') . 'games/' . $game['url'] . '/magias/']);

        $this->setSite('titulo', $game['title'] . ' Magias - Save Crystal');
        $this->setSite('descricao', 'Magias de ' . $game['title'] . '. Veja detalhes, poder de força, locais onde encontrar e comprar.');
        $this->setSite('keywords', 'final fantasy, magias, magics, final fantasy magics, magias final fantasy, ' . $game['title'] . ', magias ' . $game['title'] . ', ' . $game['alternative_titles'] . ', guides, análises, reviews, square enix, final fantasy series');
        if($game['main_art_url']){
            $this->setSite('share_img', $game['main_art_url']);
        }


        $_magics    = $this->buildList($maq, $game['id'], $category);
        $itens      = $_magics['fullList'];
        $categorias = $_magics['categorias'];

        $config['currency']                 = $this->getConfig('currency');
        $config['currency_symbol_position'] = $this->getConfig('currency_symbol_position');
        $config['json_list']                = $this->getConfig('json_magics_list');
        $config['armors_name']              = $this->getConfig('armors_name');
        $config['icon_max_width']           = $this->getConfig('icon_max_width');


        $dcList = new GamesDynamicContent();
        $dc     = $dcList->getContent($game['id'], 7);

        $_titulo_principal = 'Magias';

        if($category !== null){
            foreach($categorias as $categoria){
                if($category == $categoria['id']){
                    $_titulo_principal = $categoria['title'];
                    $this->setBreadcrumbs(['title'=>$categoria['title'], 'url'=>'magics']);
                }
            }
        }

        $_breadcrumbs = $this->getBreadcrumbs();
        $corpo_game = $this->view('games/magics', compact('itens', 'category', 'categorias', '_titulo_principal', 'config', 'game', 'dc'));

        $body['site']  = $this->getSite(true);
        $body['html']  = $this->view('games/corpo-perfil', compact('game', 'corpo_game', '_breadcrumbs'));
        $body['breadcrumbs'] = $_breadcrumbs;
        return $body;
    }

    public function buildList($maq, $game, $category = null, $query = null, $limit = QTDPORPAGINA, $filter = null){
        $magicsList  = new GamesMagics();
        $lista       = $magicsList->getMagicsByGame($game, $category, $query, $limit, $filter);
        $categorias  = $magicsList->getCategories($game);

        foreach ($lista['list'] as $key => $item){
            $lista['list'][$key]['buy_locations']      = $magicsList->getBuyLocationsByMagic($item['id']);
            $lista['list'][$key]['find_locations']     = $magicsList->getFindLocationsByMagic($item['id']);
            $lista['list'][$key]['link']               = $this->getSite('url') . 'games/' . $maq . '/magias/' . $this->url_slug($item['title']) . '/' . $item['id'];
            $_skills                                   = $magicsList->getMagicSkillsByMagic($item['id']);
            foreach($_skills as $keys => $skill){
                $lista['list'][$key]['skills_list'][$keys]['skill_name'][] = ($skill['name'] != '[]') ? ['title' => '<i class="bi bi-sticky-fill habilidade-magia-descricao-icone" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-html="true" data-bs-title="<b class=\'titulo\'>' . $skill['name'] . ': </b>' . $skill['effect'] . '"></i>' . $skill['name']] : ['title' => '---'];
                $lista['list'][$key]['skills_list'][$keys]['skill_ap'][]   = ['title' =>'<img class="ap_icon" src="' . $skill['ap_icon'] . '">' . $skill['ap']];
                $lista['list'][$key]['skills_list'][$keys]['skill_mp'][]   = ['title' => $skill['mp'] . ' MP'];
            }
            // $lista['list'][$key]['skills_list']        = $magicsList->getMagicSkillsByMagic($item['id']);
            $chars                                     = $magicsList->getCompatibilityByMagic($item['id']);

            foreach($chars as $keyc => $char){
                $chars[$keyc]['url_char'] = $this->getSite('url') . 'games/' . $maq . '/personagens/' . $this->url_slug($char['name']) . '/' . $char['id'];
            }

            $lista['list'][$key]['compatibility_list'] = $chars;
        }

        // $this->damnTable($armor, $config, 'json_armors_list', $game['url']);
        // print_r($lista); die();
        $retorno['fullList']   = $lista;
        $retorno['categorias'] = $categorias;
        
        return $retorno;
    }

    public function innerProfile($maq, $name, $id)
    {
        parent::profile($maq);

        $game     = $this->getGame();
        $redirectTo = $this->getSite('url') . 'games/' . $game['url'] . '/magias/';

        if(!is_numeric($id)){
            $this->redirect($redirectTo);
        }else{
            $_magics  = $this->buildList($maq, $game['id'], ['id', $id]);
            $itens      = $_magics['fullList'];

            $filter = " AND a.id != $id";
            
            if($itens['list'][0]['games_magics_categories_id'] > 0){
                $filter .= " AND games_magics_categories_id = " . $itens['list'][0]['games_magics_categories_id'];
            }

            $_extraItems = $this->buildList($maq, $game['id'], null, null, 3, $filter);
            $extraItems = $_extraItems['fullList'];
        }
        // echo $id; die();

        if(!isset($itens['list'][0])){
            $this->redirect($redirectTo);
            exit();
        }else{
            $categorias = $_magics['categorias'];

            $config['currency']                 = $this->getConfig('currency');
            $config['currency_symbol_position'] = $this->getConfig('currency_symbol_position');
            $config['json_list']                = $this->getConfig('json_magics_list');
            $config['armors_name']              = $this->getConfig('armors_name');


            $dcList = new GamesDynamicContent();
            $dc     = $dcList->getContent($game['id'], 7);

            $_titulo_principal = 'Magias';

            $category = null;

            $this->setBreadcrumbs(['title'=>'Games', 'url'=>$this->getSite('url') . 'games/']);
            $this->setBreadcrumbs(['title'=>$game['title'], 'url'=>$this->getSite('url') . 'games/' . $game['url'] . '/']);
            $this->setBreadcrumbs(['title'=>'Magias', 'url'=>$this->getSite('url') . 'games/' . $game['url'] . '/magias/']);
            $this->setBreadcrumbs(['title'=>$itens['list'][0]['title'], 'url'=>$this->getSite('url') . 'games/' . $game['url'] . '/magias/']);

            $this->setSite('titulo', $game['title'] . ' Magias - ' . $itens['list'][0]['title'] . ' - Save Crystal');
            $this->setSite('descricao', 'Magias de ' . $game['title'] . '. Veja detalhes, poder de força, locais onde encontrar e comprar.');
            $this->setSite('keywords', 'final fantasy, magias, magics, final fantasy magics, magias final fantasy, ' . $game['title'] . ', magias ' . $game['title'] . ', ' . $game['alternative_titles'] . ', guides, análises, reviews, square enix, final fantasy series');
            if($game['main_art_url']){
                $this->setSite('share_img', $game['main_art_url']);
            }        

            $_breadcrumbs = $this->getBreadcrumbs();
            $corpo_game = $this->view('games/magics-profile', compact('itens', 'extraItems', 'category', 'categorias', '_titulo_principal', 'config', 'game', 'dc'));

            $body['site']  = $this->getSite(true);
            $body['html']  = $this->view('games/corpo-perfil', compact('game', 'corpo_game', '_breadcrumbs'));
            $body['breadcrumbs'] = $_breadcrumbs;
            return $body;
        }
    }

}