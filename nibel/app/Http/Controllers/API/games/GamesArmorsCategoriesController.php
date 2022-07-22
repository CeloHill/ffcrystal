<?php

namespace App\Http\Controllers\API\games;

use App\Http\Controllers\Controller;
use App\GamesArmorsCategories;
use App\Http\Controllers\API\ListagemController;
use App\Http\Controllers\API\FormController;

class GamesArmorsCategoriesController extends Controller
{
    public function index(){
        $table       = 'games_armors_categories';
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
        $mTable     = new GamesArmorsCategories();
        $table      = $mTable->getTable();

        $formulario = new FormController();
        $formulario->builder(true);
        
        $info = $formulario->getFieldsTable($id, $table, $mTable);
        
        $formulario->setFields($table.'.title', 'Título', 'text', $info->title, 4, true);
        $formulario->setFields($table.'.title_eng', 'Título Inglês', 'text', $info->title_eng, 4, true);
        $formulario->setFields($table.'.icon', 'Ícone', 'text', $info->title_eng, 4, true);
        $formulario->createRow();

        $formulario->createPanel('Categoria');
        
        return response()->json($formulario->getJson());
    }

    public function getForAutocomplete()
    {
        $model = new GamesArmorsCategories();
        $games = $model->getForAutocomplete(request('query'));
        $retorno = [];
        foreach ($games as $game) {
            $retorno[] = array('code' => $game->code, 'label' => $game->label);
        }

        return response()->json($retorno);
    }
}
