<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\SearchConsole;
use App\Http\Controllers\API\ListagemController;

class SearchConsoleController extends Controller
{

    public function index()
    {
        $mTable      = new SearchConsole();
        $table       = $mTable->getTable();
        $filtro      = request('filter');
        $campos      = ['id', 'query', 'page', 'created_at', 'users_id'];
        $orderBy     = request('orderBy');
        $order       = request('order');
        if(empty(request('orderBy'))){
            $orderBy = 'id';
        }

        $listagem    = new ListagemController($table);
        $listagem->setFields    ($campos);
        $listagem->setListFields('id', 'Id', 'id', true, '6%');
        $listagem->setListFields('query', 'Query', 'query', true, '200px', false, false, 'main-data');
        $listagem->setListFields('page', 'Página de Origem', 'page', true);
        $listagem->setListFields('users_id', 'Usuário', 'users_id', true);
        $listagem->setListFields('created_at', 'Em', 'created_at', true, '210px', false, false,'', 'datetime');
        
        if(!empty($filtro)){
            $where = [];
            if(isset($filtro['search'])){
                $where['search'] = [
                                    ['where'    => [$table . '.query', 'LIKE', $filtro['search'] . '%']],
                                ];
            }
            $listagem->setWhere($where);
        }

        $retorno  = $listagem->listagem(request('page'), request('pageSize'), $orderBy, $order);
        return response()->json($retorno);
    }
}
