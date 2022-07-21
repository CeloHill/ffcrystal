<?php

namespace App\Http\Controllers\API\games;

use App\Http\Controllers\Controller;
use App\GamesCharactersCategories;
use App\Http\Controllers\API\ListagemController;
use App\Http\Controllers\API\FormController;

class GamesCharactersCategoriesController extends Controller
{
    public function index(){
        $table       = 'games_characters_categories';
        $filtro      = request('filter');
        $campos      = ['id', 'title'];

        $listagem    = new ListagemController($table);
        $listagem->setFields    ($campos);
        $listagem->setListFields('id', 'Id', 'id', true, '6%');
        $listagem->setListFields('title', 'Título', 'title', true, false, false, false, 'main-data');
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

        $retorno  = $listagem->listagem(request('page'), request('pageSize'), request('orderBy'), request('order'));
        return response()->json($retorno);
    }
    
    public function form($id = 0)
    {
        $mTable     = new GamesCharactersCategories();
        $table      = $mTable->getTable();

        $formulario = new FormController();
        $formulario->builder(true);
        
        $info = $formulario->getFieldsTable($id, $table, $mTable);
        
        $formulario->setFields('title', 'Título', 'text', $info->title, 6, true);
        $formulario->createRow();  

        $formulario->createPanel('Categoria');
        
        return response()->json($formulario->getJson());
    }

}
