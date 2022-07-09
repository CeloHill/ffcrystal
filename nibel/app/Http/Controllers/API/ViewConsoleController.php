<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\ViewConsole;
use App\Http\Controllers\API\ListagemController;

class ViewConsoleController extends Controller
{

    public function index()
    {
        $mTable      = new ViewConsole();
        $table       = $mTable->getTable();
        $filtro      = request('filter');
        $campos      = ['id', 'page', 'last_page', 'ip', 'ip2', 'agent'];
        $orderBy     = request('orderBy');
        $order       = request('order');
        if(empty(request('orderBy'))){
            $orderBy = 'id';
        }

        $listagem    = new ListagemController($table);
        $listagem->setFields    ($campos);
        $listagem->setListFields('id', 'Id', 'id', true, '6%');
        $listagem->setListFields('page', 'Página', 'page', true, false, false, false, 'main-data');
        $listagem->setListFields('last_page', 'Página Anterior', 'last_page', true);
        $listagem->setListFields('ip', 'IP', 'ip', true);
        $listagem->setListFields('ip2', 'IP 2', 'ip2', true);
        $listagem->setListFields('agent', 'Navegador', 'agent', true);
        $listagem->setListFields('created_at', 'data', 'agent', true);
        
        if(!empty($filtro)){
            $where = [];
            if(isset($filtro['search'])){
                $where['search'] = [
                                    ['where'    => [$table . '.page', 'LIKE', $filtro['search'] . '%']],
                                    // ['orWhere'  => [$table . '.last_page', 'LIKE', $filtro['search'] . '%']],
                                    ['orWhere'  => [$table . '.ip', 'LIKE', $filtro['search'] . '%']],
                                    ['orWhere'  => [$table . '.ip2', 'LIKE', $filtro['search'] . '%']],
                                    ['orWhere'  => [$table . '.agent', 'LIKE', $filtro['search'] . '%']],
                                ];
            }
            $listagem->setWhere($where);
        }

        $retorno  = $listagem->listagem(request('page'), request('pageSize'), $orderBy, $order);
        return response()->json($retorno);
    }
}
