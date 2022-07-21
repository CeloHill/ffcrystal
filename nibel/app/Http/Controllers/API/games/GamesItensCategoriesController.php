<?php

namespace App\Http\Controllers\API\games;

use App\Http\Controllers\Controller;
use App\GamesItensCategories;
use App\Http\Controllers\API\ListagemController;
use App\Http\Controllers\API\FormController;

class GamesItensCategoriesController extends Controller
{
    public function index(){
        $table       = 'games_itens_categories';
        $filtro      = request('filter');
        $campos      = ['id', 'title', 'title_singular', 'title_eng'];
        

        $armors   = new GamesItensCategories();
        $listagem = new ListagemController($table);
        $listagem->setFields    ($campos);
        $listagem->setListFields('id', 'Id', 'id', true, '6%');
        $listagem->setListFields('title', 'Categoria', 'title', true, false, false, false, 'main-data');
        $listagem->setListFields('title_singular', 'Nome (Singular)', 'title_singular', true);
        $listagem->setListFields('title_eng', 'Nome (Inglês)', 'title_eng', true, '200px');
        $listagem->setListFields('nibelActions', '<i class="fab fa-buffer"></i>', ['edit', 'delete'], false, '100px');
        if(!empty($filtro)){
            $where = [];
            if(isset($filtro['search'])){
                $where['search'] = [
                                    ['where'    => [$table . '.name', 'LIKE', $filtro['search'] . '%']],
                                    ['orWhere'  => [$table . '.title_singular', 'LIKE', $filtro['search'] . '%']],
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
        $mTable     = new GamesItensCategories();
        $table      = $mTable->getTable();

        $formulario    = new FormController();
        $formulario->builder(true);
        
        $info = $formulario->getFieldsTable($id, $table, $mTable);

        $formulario->setFields($table.'.title', 'Nome', 'text', $info->title, 4, true);
        $formulario->setFields($table.'.title_singular', 'Nome Singular', 'text', $info->title_singular, 4, true);
        $formulario->setFields($table.'.title_eng', 'Nome (Inglês)', 'text', $info->title_eng, 4, true);
        $formulario->createRow();  
        $formulario->setFields($table.'.description', 'Descrição', 'textarea', $info->description, 12, false);  
        $formulario->createRow();  

        $formulario->createPanel('Categoria de Ítens');
        
        return response()->json($formulario->getJson());
    }

}
