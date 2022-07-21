<?php

namespace App\Http\Controllers\API\games;

use App\Http\Controllers\Controller;
use App\GamesReviewsSites;
use App\Http\Controllers\API\ListagemController;
use App\Http\Controllers\API\FormController;

class GamesReviewsSitesController extends Controller
{
    public function form($id = 0)
    {
        $mTable     = new GamesReviewsSites();
        $table      = $mTable->getTable();

        $formulario = new FormController();
        $formulario->builder(true);
        $info = $formulario->getFieldsTable($id, $table, $mTable);
        
        $formulario->setFields($table . '.name', 'Site', 'text', $info->name, 6, true);
        $formulario->setMaxLength(100);  

        $formulario->setFields($table . '.url', 'URL', 'text', $info->url, 6, true);
        $formulario->setMaxLength(1200);  
        $formulario->createRow();  

        $formulario->createPanel('Site');
        
        return response()->json($formulario->getJson());
    }

    public function index()
    {
        $mTable      = new GamesReviewsSites();
        $table       = $mTable->getTable();
        $filtro      = request('filter');
        $campos      = $mTable->getFillable();
        $orderBy     = request('orderBy');
        $order       = request('order');
        
        if(empty(request('orderBy'))){
            $orderBy = 'id';
        }

            $order = 'desc';

        $listagem    = new ListagemController($table);
        $listagem->setFields    ($campos);
        $listagem->setListFields('id', 'Id', 'id', true, '6%');
        $listagem->setListFields('name', 'Site', 'name', true, false, false, false, 'main-data');
        $listagem->setListFields('url', 'Url', 'url', true, '350px');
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

        $retorno  = $listagem->listagem(request('page'), request('pageSize'), $orderBy, $order);
        return response()->json($retorno);
    }
}
