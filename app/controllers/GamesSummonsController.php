<?php
namespace App\Controllers;

use App\Games;
use App\GamesSummons;
use App\GamesCharacters;
use App\controllers\GamesProfileController;
use App\GamesDynamicContent;
use App\GamesLocations;

class GamesSummonsController extends GamesProfileController
{

    public function list($maq){
        parent::profile($maq);
        
        $model = new GamesSummons();
        $game  = $this->getGame();

        $this->setSite('titulo', $game['title'] . ' Summons - Save Crystal');
        $this->setSite('descricao', 'Lista de Summons de ' . $game['title'] . ', com habilidades, locais onde encontrar dentre outras informações.');
        $this->setSite('keywords', 'final fantasy, summons ' . $game['title'] . ', GFs ' . $game['title'] . ', eidolons ' . $game['title'] . ',' . $game['title'] . ', ' . $game['alternative_titles'] . ', guides, análises, reviews, square enix, final fantasy series');

        $this->setBreadcrumbs(['title'=>'Games', 'url'=>$this->getSite('url') . 'games/']);
        $this->setBreadcrumbs(['title'=>$game['title'], 'url'=>$this->getSite('url') . 'games/' . $game['url'] . '/']);
        $this->setBreadcrumbs(['title'=>'Summons', 'url'=>$this->getSite('url') . 'games/' . $game['url'] . '/summons/']);
        if($game['main_art_url']){
            $this->setSite('share_img', $game['main_art_url']);
        }

        $config['summons_name'] = $this->getConfig('summons_name');

        $summons = $model->getList($game['id']);
        
        foreach($summons as $key => $summon){
            $summons[$key]['url_full'] = $this->getSite('url') . 'games/' . $game['url'] . '/summons/' . $this->url_slug($summon['name']) . '/' . $summon['id'];
        }

        $dcList = new GamesDynamicContent();
        $dc     = $dcList->getContent($game['id'], 9);

        $_titulo_principal = 'Summons';

        $_breadcrumbs = $this->getBreadcrumbs();
        $corpo_game = $this->view('games/summons', compact('_titulo_principal', 'summons','config', 'game', 'dc'));

        $body['site']  = $this->getSite(true);
        $body['html']  = $this->view('games/corpo-perfil', compact('game', 'corpo_game', '_breadcrumbs'));
        $body['breadcrumbs'] = $_breadcrumbs;
        return $body;
    }

    public function summonProfile($maq, $summonName, $summonId){
        parent::profile($maq);
        $game = $this->getGame();


        $config['qtd_characters_per_line']  = $this->getConfig('qtd_characters_per_line');
        $config['icon_max_width']           = $this->getConfig('icon_max_width');
        
        $redirectTo = $this->getSite('url') . 'games/' . $game['url'] . '/summons/';

        if(!is_numeric($summonId)){
            $this->redirect($redirectTo);
        }else{
            $model       = new GamesSummons();
            $profile     = $model->getProfile($summonId)[0];
        }

        if(!isset($profile)){
            $this->redirect($redirectTo);
            exit();
        }else{
            $menuLista     = $model->getMiniatura($game['id']);
            $powers        = $model->getPower($game['id']);
            $status        = $model->getStatusLevel($summonId);
            $personagens   = $model->getCharactersCompatibility($summonId);
            $skills        = $model->getSkills($summonId);
            $specialSkills = $model->getSpecialSkills($summonId);
            $weapons       = $model->getWeapons($summonId);
            $itens         = $model->getItems($summonId);
            $armors        = $model->getArmors($summonId);

            // print_r($powers); die();

            foreach($menuLista as $key => $summon){
                $menuLista[$key]['url'] = $this->getSite('url') . 'games/' . $maq . '/summons/' . $this->url_slug($summon['name']) . '/' . $summon['id'];
            }

            foreach($personagens as $key => $personagem){
                $personagens[$key]['url'] = $this->getSite('url') . 'games/' . $maq . '/personagens/' . $this->url_slug($personagem['name']) . '/' . $personagem['id'];
            }

            foreach($skills as $key => $skill){
                $skills[$key]['url'] = $this->getSite('url') . 'games/' . $maq . '/habilidades/' . $this->url_slug($skill['title']) . '/' . $skill['id'];
            }

            foreach($weapons as $key => $weapon){
                $weapons[$key]['url'] = $this->getSite('url') . 'games/' . $maq . '/armas/' . $this->url_slug($weapon['title']) . '/' . $weapon['id'];
            }

            foreach($itens as $key => $item){
                $itens[$key]['url'] = $this->getSite('url') . 'games/' . $maq . '/itens/' . $this->url_slug($item['title']) . '/' . $item['id'];
            }

            foreach($armors as $key => $armor){
                $armors[$key]['url'] = $this->getSite('url') . 'games/' . $maq . '/equipamentos/' . $this->url_slug($armor['name']) . '/' . $armor['id'];
            }

            foreach($powers as $key => $power){
                $powers[$key]['url'] = $this->getSite('url') . 'games/' . $maq . '/summons/' . $this->url_slug($power['name']) . '/' . $power['id'];
            }

            $this->setSite('titulo', $game['title'] . ' ' . $profile['name'] . ' - Save Crystal');
            $this->setSite('descricao', 'Conheça ' . $profile['name'] . ', summon em ' . $game['title'] . '. Fique por dentro de todos os status, poderes e mais informações.');
            $this->setSite('keywords', 'final fantasy, summon ' . $profile['name'] . ' ' . $game['title'] . ', GF ' . $profile['name'] . ' ' . $game['title'] . ', eidolon ' . $profile['name'] . ' ' . $game['title'] . ',' . $game['title'] . ', ' . $game['alternative_titles'] . ', guides, análises, reviews, square enix, final fantasy series');
            if($game['main_art_url']){
                $this->setSite('share_img', $profile['img_profile_url']);
            }
            $this->setBreadcrumbs(['title'=>'Games', 'url'=>$this->getSite('url') . 'games/']);
            $this->setBreadcrumbs(['title'=>$game['title'], 'url'=>$this->getSite('url') . 'games/' . $game['url'] . '/']);
            $this->setBreadcrumbs(['title'=>'Summons', 'url'=>$this->getSite('url') . 'games/' . $game['url'] . '/summons/']);
            $this->setBreadcrumbs(['title'=>$profile['name'], 'url'=>$this->getSite('url') . 'games/' . $game['url'] . '/summons/'. $this->url_slug($profile['name']) . '/' . $profile['id']]);


            // print_r($profile); die();
            // $personagem   = $MPersonagens->getCharactersById($summonId);

            // $this->setBreadcrumbs(['title'=>$personagem['name'], 'url'=>$this->url_slug($personagem['name'])]);

            // $personagem['img_principal_url'] = $this->getSite('url_api') . $personagem['img_principal'];
        
            $dcList = new GamesDynamicContent();
            $dc     = $dcList->getContent($game['id'], 14);
            // $dc     = $dcList->getContent($game['id'], 9, $summonId);
            // $dc     = $dcList->getContent($game['id'], 9);
            // print_r($powers);
            $corpo_game = $this->view('games/summons-profile', compact('menuLista', 'powers', 'weapons', 'itens', 'armors', 'specialSkills', 'skills', 'personagens', 'status', 'profile', 'game', 'config', 'dc'));

            $_breadcrumbs = $this->getBreadcrumbs();
            $body['site']  = $this->getSite(true);
            $body['html']  = $this->view('games/corpo-perfil', compact('game', 'corpo_game'));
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