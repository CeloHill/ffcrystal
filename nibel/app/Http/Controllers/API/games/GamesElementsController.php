<?php

namespace App\Http\Controllers\API\games;

use App\Http\Controllers\Controller;
use App\GamesElements;
use App\Http\Controllers\API\ListagemController;
use App\Http\Controllers\API\FormController;

class GamesElementsController extends Controller
{
    public function index(){
        $table       = 'games_elements';
        $filtro      = request('filter');
        $campos      = ['id', 'title', 'alternative_titles', 'description','created_at', 'updated_at', 'deleted_at'];

        $listagem = new ListagemController($table);
        $listagem->setFields    ($campos);
        $listagem->setListFields('id', 'Id', 'id', true, '6%');
        $listagem->setListFields('title', 'Elemento', ['title', 'alternative_titles'], true, false, false, false, 'main-data');
        $listagem->setListFields('nibelActions', '<i class="fab fa-buffer"></i>', ['edit', 'delete'], false, '100px');
        if(!empty($filtro)){
            $where = [];
            if(isset($filtro['search'])){
                $where['search'] = [
                                    ['where'    => [$table . '.title', 'LIKE', $filtro['search'] . '%']],
                                    ['orWhere'  => [$table . '.alternative_titles', 'LIKE', $filtro['search'] . '%']],
                                ];
            }
            $listagem->setWhere($where);
        }

        $retorno  = $listagem->listagem(request('page'), request('pageSize'), request('orderBy'), request('order'));
        return response()->json($retorno);
    }
    
    public function form($id = 0)
    {
        $mTable     = new GamesElements();
        $table      = $mTable->getTable();

        $formulario    = new FormController();
        $formulario->builder(true);
        
        $info = $formulario->getFieldsTable($id, $table, $mTable);

        $formulario->setFields($table.'.title', 'Títulos', 'text', $info->title, 6, true);
        $formulario->setFields($table.'.alternative_titles', 'Títulos Alternativos', 'text', $info->alternative_titles, 6, true);
        $formulario->createRow();  
        $formulario->setFields($table.'.description', 'Descrição', 'editor', $info->description, 12, false);
        $formulario->createRow();  

        $formulario->createPanel('Elemento');
        
        return response()->json($formulario->getJson());
    }


    
    public function getForAutocomplete()
    {
        $model = new GamesElements();
        $games = $model->getForAutocomplete(request('query'));
        $retorno = [];
        foreach ($games as $game) {
            $retorno[] = array('code' => $game->code, 'label' => $game->label);
        }

        return response()->json($retorno);
    }

}
