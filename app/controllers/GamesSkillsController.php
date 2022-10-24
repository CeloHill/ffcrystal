<?php
namespace App\Controllers;

use App\Games;
use App\GamesCharacters;
use App\Files;
use App\controllers\GamesProfileController;
use App\GamesDynamicContent;
use App\GamesMagics;
use App\GamesSkills;
use App\GamesAccessories;


class GamesSkillsController extends GamesProfileController
{

    public function list($maq, $category = null){
        parent::profile($maq);
        
        $files        = new Files();
        $game = $this->getGame();

        $this->setBreadcrumbs(['title'=>'Games', 'url'=>$this->getSite('url') . 'games/']);
        $this->setBreadcrumbs(['title'=>$game['title'], 'url'=>$this->getSite('url') . 'games/' . $game['url'] . '/']);
        $this->setBreadcrumbs(['title'=>'Habilidades', 'url'=>'habilidades']);

        $this->setSite('titulo', $game['title'] . ' Habilidades - Save Crystal');
        $this->setSite('descricao', 'Lista de habilidades em ' . $game['title'] . '. Tenha acesso aos dados completos das habilidades presentes no game.');
        $this->setSite('keywords', 'final fantasy, habilidades ' . $game['title'] . ', abilities ' . $game['title'] . ', skills ' . $game['title'] . ', ' . $game['title'] . ', ' . $game['alternative_titles'] . ', guides, análises, reviews, square enix, final fantasy series');
        if($game['main_art_url']){
            $this->setSite('share_img', $game['main_art_url']);
        }

        $_skills    = $this->buildList($maq, $game['id'], $category);
        $skills     = $_skills['skills'];
        $categorias = $_skills['categorias'];
        // print_r($armors[$key]['compatibility_list']); die();
        $config['currency']                 = $this->getConfig('currency');
        $config['currency_symbol_position'] = $this->getConfig('currency_symbol_position');
        $config['json_skills_list']         = $this->getConfig('json_skills_list');
        $config['icon_max_width']           = $this->getConfig('icon_max_width');
      
        $dcList = new GamesDynamicContent();
        $dc     = $dcList->getContent($game['id'], 8);

        $_titulo_principal = 'Habilidades';
        if($category !== null){
            foreach($categorias as $categoria){
                if($category == $categoria['id']){
                    $_titulo_principal = $categoria['name'];
                    $this->setBreadcrumbs(['title'=>$categoria['name'], 'url'=>'equipamentos']);
                }
            }
        }

        $_breadcrumbs = $this->getBreadcrumbs();
        $corpo_game = $this->view('games/skills', compact('skills', 'category', '_titulo_principal', 'categorias', 'config', 'game', 'dc'));
        $body['site']  = $this->getSite(true);
        $body['html']  = $this->view('games/corpo-perfil', compact('game', 'corpo_game', '_breadcrumbs'));
        $body['breadcrumbs'] = $_breadcrumbs;
        return $body;
    }

    public function buildList($maq, $game, $category = null, $query = null, $job = 0, $limit = QTDPORPAGINA, $filter = null)
    {
        $skillsModel = new GamesSkills();
        $skills      = $skillsModel->getSkillsByGame($game, $category, $query, $limit, $job, $filter);
        $categorias  = $skillsModel->getCategories($game);

        // print_r($skills['list']); die();
        foreach ($skills['list'] as $key => $skill){
            $skills['list'][$key]['itens_required'] = $skillsModel->getItensBySkill($skill['id']);
            $skills['list'][$key]['link']           = $this->getSite('url') . 'games/' . $maq . '/habilidades/' . $this->url_slug($skill['title']) . '/' . $skill['id'];

            $chars = $skillsModel->getCompatibilityBySkill($skill['id']);
            foreach($chars as $keyc => $char){
                $chars[$keyc]['url_char'] = $this->getSite('url') . 'games/' . $maq . '/personagens/' . $this->url_slug($char['name']) . '/' . $char['id'];
            }

            $summons = $skillsModel->getSummonsStartersBySkill($skill['id']);
            foreach($summons as $keyc => $char){
                $summons[$keyc]['url_char'] = $this->getSite('url') . 'games/' . $maq . '/summons/' . $this->url_slug($char['name']) . '/' . $char['id'];
            }

            $skills['list'][$key]['starters_list'] = $summons;            
            $skills['list'][$key]['compatibility_list'] = $chars;            
        }

        $retorno['categorias'] = $categorias;
        $retorno['skills']     = $skills;
        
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
        $redirectTo = $this->getSite('url') . 'games/' . $game['url'] . '/habilidades/';

        if(!is_numeric($id)){
            $this->redirect($redirectTo);
        }else{
            $_skills    = $this->buildList($maq, $game['id'], ['id', $id]);
            $skills     = $_skills['skills'];

            $filter = " AND a.id != $id";
            
            if($skills['list'][0]['games_skills_types_id'] > 0){
                $filter .= " AND games_skills_types_id = " . $skills['list'][0]['games_skills_types_id'];
            }

            $_extraItems = $this->buildList($maq, $game['id'], null, null, 0, 3, $filter);
            $extraItems = $_extraItems['skills'];
        }

        if(!isset($skills['list'][0])){
            $this->redirect($redirectTo);
            exit();
        }else{
            $category   = null;
            $categorias = $_skills['categorias'];

            $this->setSite('titulo', $game['title'] . ' - Habilidades - ' . $skills['list'][0]['title'] . ' - Save Crystal');
            $this->setSite('descricao', 'Lista de habilidades em ' . $game['title'] . '. Tenha acesso aos dados completos das habilidades presentes no game.');
            $this->setSite('keywords', 'final fantasy, habilidades  ' . $skills['list'][0]['title'] . ' ' . $game['title'] . ', abilities ' . $game['title'] . ', skills ' . $game['title'] . ', ' . $game['title'] . ', ' . $game['alternative_titles'] . ', guides, análises, reviews, square enix, final fantasy series');
            if($game['main_art_url']){
                $this->setSite('share_img', $game['main_art_url']);
            }

            $this->setBreadcrumbs(['title'=>'Games', 'url'=>$this->getSite('url') . 'games/']);
            $this->setBreadcrumbs(['title'=>$game['title'], 'url'=>$this->getSite('url') . 'games/' . $game['url'] . '/']);
            $this->setBreadcrumbs(['title'=>'Habilidades', 'url'=>$this->getSite('url') . 'games/' . $game['url'] . '/habilidades/']);
            $this->setBreadcrumbs(['title'=>$skills['list'][0]['title'], 'url'=>$this->getSite('url') . 'games/' . $game['url'] . '/habilidades/']);

            $config['currency']                 = $this->getConfig('currency');
            $config['currency_symbol_position'] = $this->getConfig('currency_symbol_position');
            $config['json_skills_list']         = $this->getConfig('json_skills_list');
            $config['icon_max_width']           = $this->getConfig('icon_max_width');
        
            $dcList = new GamesDynamicContent();
            $dc     = $dcList->getContent($game['id'], 8);

            $_titulo_principal = 'Habilidades';

            $_breadcrumbs = $this->getBreadcrumbs();
            $corpo_game = $this->view('games/skills-profile', compact('skills', 'category', 'extraItems', '_titulo_principal', 'categorias', 'config', 'game', 'dc'));
            $body['site']  = $this->getSite(true);
            $body['html']  = $this->view('games/corpo-perfil', compact('game', 'corpo_game', '_breadcrumbs'));
            $body['breadcrumbs'] = $_breadcrumbs;
            return $body;
        }
    }


}