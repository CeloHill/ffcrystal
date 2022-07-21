<?php

namespace App\Http\Controllers\API\games;

use App\Http\Controllers\Controller;
use App\GamesReviewsExternos;
use App\GamesReviewsSites;
use App\GamesConsoles;
use App\Games;
use App\Http\Controllers\API\ListagemController;
use App\Http\Controllers\API\FormController;

class GamesReviewsExternosController extends Controller
{
    public function getConsoles()
    {
        $consoles   = new GamesReviewsExternos();
        return response()->json($consoles->getConsolesForTable());
    }
    
    public function form($id = 0)
    {
        $mTable     = new GamesReviewsExternos();
        $table      = $mTable->getTable();

        $consoles   = new GamesConsoles();
        $sites      = new GamesReviewsSites();
        $game       = new Games();
        $formulario = new FormController();
        $formulario->builder(true);
        $info = $formulario->getFieldsTable($id, $table, $mTable);
        
        $formulario->setFields($table . '.games_id', 'Game', 'select', $game->getForSelect($info->games_id, true), 12, true);
        $formulario->setSource('api/games/autocomplete');
        $formulario->setDisabled(false);

        // $formulario->setFields('games_consoles_id', 'Consoles', 'multiple', $consoles->getConsolesByGame($info->games_id), 4, true);
        // $formulario->setList($consoles->getConsolesForTable());
        // $formulario->setDisabled(false);

        $formulario->createRow();  

        $formulario->setFields($table . '.title', 'Título', 'text', $info->title, 8, true);
        $formulario->setMaxLength(100);  

        $formulario->setFields($table . '.games_reviews_sites_id', 'Site', 'select', $sites->getSiteById($info->games_reviews_sites_id), 4, true);
        $formulario->setList($sites->getSiteForTable()); 
        $formulario->createRow();  

        $formulario->setFields($table . '.description', 'Descrição', 'textarea', $info->description, 12, true);
        $formulario->setMaxLength(500);  
        $formulario->createRow();  

        $formulario->setFields($table . '.score', 'Nota', 'range-slider', $info->score, 12, true);
        $formulario->setRangeMax(10);
        $formulario->setRangeMin(1);
        $formulario->setRangeInterval(0.1);
        $formulario->createRow(); 

        $formulario->setFields($table . '.original_score', 'Nota Original', 'text', $info->original_score, 4, true);
        $formulario->setMaxLength(10);  

        $formulario->setFields($table . '.url', 'URL', 'text', $info->url, 8, true);
        $formulario->setMaxLength(1200);  
        $formulario->createRow();  

        $formulario->createPanel('Review Externo');
        $formulario->afterSave('Games', 'autoUpdate', $info->games_id);
        
        return response()->json($formulario->getJson());
    }

    public function index()
    {
        $mTable      = new GamesReviewsExternos();
        $table       = $mTable->getTable();
        $filtro      = request('filter');
        $campos      = ['games_reviews_sites.name as site', 'games.title as game', 'games_reviews_externos.id', 'games_reviews_externos.games_id', 'games_reviews_externos.games_consoles_id', 'games_reviews_externos.score', 'games_reviews_externos.title', 'games_reviews_externos.original_score', 'games_reviews_externos.date_review'];
        $join        = [['games_reviews_sites', 'games_reviews_sites.id', '=', 'games_reviews_externos.games_reviews_sites_id'], ['games', 'games.id', '=', 'games_reviews_externos.games_id']];
        $order       = request('orderBy');
        if(empty(request('orderBy'))){
            $order = 'id';
        }
        $listagem    = new ListagemController($table);
        $listagem->setFields    ($campos);
        $listagem->setJoin      ($join);
        $listagem->setListFields('id', 'Id', 'id', true, '6%');
        $listagem->setListFields('game', 'Review', ['game', 'title'], true, false, false, false, 'main-data');
        $listagem->setListFields('site', 'Site', 'site', true, '200px');
        $listagem->setListFields('score', 'Nota', 'score', true, '150px');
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
