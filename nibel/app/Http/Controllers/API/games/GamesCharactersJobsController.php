<?php

namespace App\Http\Controllers\API\games;

use App\Http\Controllers\Controller;
use App\GamesCharactersJobs;
use App\Http\Controllers\API\ListagemController;
use App\Http\Controllers\API\FormController;

class GamesCharactersJobsController extends Controller
{
    public function index(){
        $table       = 'games_characters_jobs';
        $filtro      = request('filter');
        $campos      = ['id', 'title', 'title_eng'];

        $listagem    = new ListagemController($table);
        $listagem->setFields    ($campos);
        $listagem->setListFields('id', 'Id', 'id', true, '6%');
        $listagem->setListFields('title', 'Título', 'title', true, false, false, false, 'main-data');
        $listagem->setListFields('title_eng', 'Título em inglês', 'title_eng', true);
        $listagem->setListFields('nibelActions', '<i class="fab fa-buffer"></i>', ['edit', 'delete'], false, '100px');
        if(!empty($filtro)){
            $where = [];
            if(isset($filtro['search'])){
                $where['search'] = [
                                    ['where'    => [$table . '.title', 'LIKE', $filtro['search'] . '%']],
                                    ['orWhere'  => [$table . '.title_eng', 'LIKE', $filtro['search'] . '%']],
                                ];
            }
            $listagem->setWhere($where);
        }

        $retorno  = $listagem->listagem(request('page'), request('pageSize'), request('orderBy'), request('order'));
        return response()->json($retorno);
    }
    
    public function form($id = 0)
    {
        $mTable     = new GamesCharactersJobs();
        $table      = $mTable->getTable();

        $formulario = new FormController();
        $formulario->builder(true);
        
        $info = $formulario->getFieldsTable($id, $table, $mTable);
        
        $formulario->setFields('title', 'Título', 'text', $info->title, 6, true);
        $formulario->setFields('title_eng', 'Título Inglês', 'text', $info->title, 6, true);
        $formulario->createRow();  

        $formulario->createPanel('Job');
        
        return response()->json($formulario->getJson());
    }

}
