<?php

namespace App\Http\Controllers\API\games;

use App\Http\Controllers\Controller;
use App\GamesReviews;
use App\GamesConsoles;
use App\Games;
use App\Http\Controllers\API\ListagemController;
use App\Http\Controllers\API\FormController;

class GamesReviewsController extends Controller
{
    public function getConsoles()
    {
        $consoles   = new GamesReviews();
        return response()->json($consoles->getConsolesForTable());
    }
    
    public function form($id = 0)
    {
        $mTable     = new GamesReviews();
        $table      = $mTable->getTable();

        $consoles   = new GamesConsoles();
        $game       = new Games();
        $formulario = new FormController();
        $formulario->builder(true);
        $info = $formulario->getFieldsTable($id, $table, $mTable);
        
        $formulario->setFields($table . '.games_id', 'Game', 'select', $game->getForSelect($info->games_id, true), 6, true);
        $formulario->setSource('api/games/autocomplete');
        $formulario->setDisabled(false);

        $formulario->setFields($table . '.games_consoles_id', 'Consoles', 'select', $consoles->getConsolesById($info->games_consoles_id), 6, true);
        $formulario->setList($consoles->getConsolesForTable());
        $formulario->setDisabled(false);

        $formulario->createRow();  

        $formulario->setFields($table . '.title', 'Título', 'text', $info->title, 12, true);
        $formulario->setMaxLength(100);  
        $formulario->createRow();  

        $formulario->setFields($table . '.description', 'Descrição', 'textarea', $info->description, 12, true);
        $formulario->setMaxLength(250);  
        $formulario->createRow();  

        $formulario->setFields($table . '.score', 'Nota', 'range-slider', $info->score, 12, true);
        $formulario->setRangeMax(10);
        $formulario->setRangeMin(1);
        $formulario->setRangeInterval(0.5);
        $formulario->createRow(); 

        $formulario->setFields($table . '.score_description', 'Descrição da nota', 'textarea', $info->score_description, 12, true);
        $formulario->setMaxLength(250);  
        $formulario->createRow();  

        $formulario->setFields($table . '.review', 'Análise', 'editor', $info->review, 12, true);
        $formulario->setMaxLength(250);  
        $formulario->createRow();  

        $formulario->setFields($table . '.cover_img', 'Capa', 'files', [$info->cover_img], 6);
        $formulario->setAspectRatio(1920, 600);
        $formulario->setHint("A imagem precisa ter pelo menos 1920x600 pixels.");
        if($id > 0){
            $formulario->setPath('/games/reviews/' . $id . '/');    
        }else{
            $formulario->setPath('/games/reviews/{id}/');  
        }        
        $formulario->setMax(1);

        // $formulario->setFields($table . '.featured_img', 'Imagem Destaque', 'files', [$info->featured_img], 6);
        // $formulario->setAspectRatio(1920, 600);
        // $formulario->setHint("A imagem precisa ter pelo menos 1920x600 pixels.");
        // $formulario->setMax(1);
        // if($id > 0){
        //     $formulario->setPath('/games/reviews/' . $id . '/');    
        // }else{
        //     $formulario->setPath('/games/reviews/{id}/');  
        // }        
        $formulario->setFields($table . '.featured_img_small', 'Miniatura Destaque', 'files', [$info->featured_img_small], 6);
        $formulario->setAspectRatio(300, 300);
        $formulario->setHint("A imagem precisa ter pelo menos 300x300 pixels.");
        $formulario->setMax(1);
        if($id > 0){
            $formulario->setPath('/games/reviews/' . $id . '/');    
        }else{
            $formulario->setPath('/games/reviews/{id}/');  
        }        
        $formulario->createRow();

        $formulario->setFields($table . '.good', 'Pontos Positivos', 'textarea', $info->good, 6, true);
        $formulario->setMaxLength(250);  

        $formulario->setFields($table . '.bad', 'Pontos Negativos', 'textarea', $info->bad, 6, true);
        $formulario->setMaxLength(250);  
        $formulario->createRow();  

        $formulario->setFields($table . '.conclusion', 'Conclusão', 'editor', $info->conclusion, 12, true);
        $formulario->setMaxLength(250);  
        $formulario->setHeight(100);
        $formulario->createRow();  

        $formulario->setFields($table . '.active', '', 'bool', $info->active, 12);
        $formulario->setWidth(90);
        $formulario->createRow();

        $formulario->createPanel('Review');
        $formulario->afterSave('Games', 'autoUpdate', $info->games_id);
        
        return response()->json($formulario->getJson());
    }

    public function index()
    {
        $mTable      = new GamesReviews();
        $table       = $mTable->getTable();
        $filtro      = request('filter');
        $campos      = ['users.name as user', 'games.title as game', 'games_reviews.id', 'games_reviews.users_id', 'games_reviews.games_id', 'games_reviews.games_consoles_id', 'games_reviews.title', 'games_reviews.cover_img', 'games_reviews.featured_img', 'games_reviews.featured_img_small', 'games_reviews.score', 'games_reviews.score_description', 'games_reviews.description', 'games_reviews.conclusion', 'games_reviews.review', 'games_reviews.good', 'games_reviews.bad', 'games_reviews.views', 'games_reviews.active'];
        $join        = [['games', 'games.id', '=', 'games_reviews.games_id'], ['users', 'users.id', '=', 'games_reviews.users_id']];
        $order       = request('orderBy');
        if(empty(request('orderBy'))){
            $order = 'id';
        }

        $listagem    = new ListagemController($table);
        $listagem->setFields    ($campos);
        $listagem->setJoin      ($join);
        $listagem->setListFields('id', 'Id', 'id', true, '6%');
        $listagem->setListFields('title', 'Análise', ['title', 'game'], true, false, false, false, 'main-data');
        $listagem->setListFields('score', 'Nota', 'score', true, '150px');
        $listagem->setListFields('user', 'Escritor', 'user', true, '150px');
        $listagem->setListFields('views', 'Views', 'views', true, '100px');
        $listagem->setListFields('active', 'Ativo', 'active', true, '150px');
        $listagem->setListFields('nibelActions', '<i class="fab fa-buffer"></i>', ['edit', 'delete'], false, '100px');
        if(!empty($filtro)){
            $where = [];
            if(isset($filtro['search'])){
                $where['search'] = [
                                    ['where'    => [$table . '.title', 'LIKE', $filtro['search'] . '%']],
                                ];
            }
            $listagem->setWhere($where);
        }

        $retorno  = $listagem->listagem(request('page'), request('pageSize'), $order, request('order'));
        return response()->json($retorno);
    }
}
