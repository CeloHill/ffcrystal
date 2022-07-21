<?php

namespace App\Http\Controllers\API\games;

use App\Http\Controllers\Controller;
use App\GamesCategories;
use App\Http\Controllers\API\ListagemController;
use App\Http\Controllers\API\FormController;

class GamesCategoriesController extends Controller
{
    public function index(){
        $table       = 'games_categories';
        $filtro      = request('filter');
        $campos      = ['id', 'title', 'active'];
        $order       = request('orderBy');

        if(empty(request('orderBy'))){
            $order = 'title';
        }

        $listagem    = new ListagemController($table);
        $listagem->setFields    ($campos);
        $listagem->setListFields('id', 'Id', 'id', true, '6%');
        $listagem->setListFields('title', 'Categoria', 'title', true, false, false, false, 'main-data');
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

    public function getCategories()
    {
        $categorias = new GamesCategories();
        return response()->json($categorias->getCategoriesForTable());
    }
    
    public function getCategory($game)
    {
        $model      = new GamesCategories();
        $categories = $model->getCategoriesByGame($game);

        $retorno = [];
        // print_r($consoles);
        // die();
        foreach ($categories as $category) {
            $retorno[]          = array('id' => $category->code, 'title' => $category->label, 'url' => array('category' => $category->code));
        }

        return $retorno;
    }

    public function form($id = 0)
    {
        $mTable     = new GamesCategories();
        $table      = $mTable->getTable();

        $formulario = new FormController();
        $formulario->builder(true);
        $info = $info = $formulario->getFieldsTable($id, $table, $mTable);
        
        $formulario->setFields($table . '.title', 'Título', 'text', $info->title, 12, true);
        $formulario->setMaxLength(30);  
        $formulario->createRow();  

        $formulario->setFields($table . '.active', '', 'bool', $info->active, 12);
        $formulario->setWidth(90);
        $formulario->createRow();

        $formulario->createPanel('Categoria');
        
        return response()->json($formulario->getJson());
    }

}
