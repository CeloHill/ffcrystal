<?php

namespace App\Http\Controllers\API\games;

use App\Http\Controllers\Controller;
use App\GamesConsoles;
use App\Http\Controllers\API\ListagemController;
use App\Http\Controllers\API\FormController;

class GamesConsolesController extends Controller
{
    public function getConsoles()
    {
        $consoles   = new GamesConsoles();
        return response()->json($consoles->getConsolesForTable());
    }
    
    public function getPlataforma($game)
    {
        $model      = new GamesConsoles();
        $consoles = $model->getConsolesByGame($game);

        $retorno = [];

        foreach ($consoles as $console) {
            $retorno[]          = array('id' => $console->code, 'title' => $console->label, 'url' => array('plataforma' => $console->code));
        }

        return $retorno;
    }

    public function form($id = 0)
    {
        $mTable     = new GamesConsoles();
        $table      = $mTable->getTable();

        $formulario = new FormController();
        $formulario->builder(true);
        $info = $info = $formulario->getFieldsTable($id, $table, $mTable);
        
        $formulario->setFields($table . '.title', 'Título', 'text', $info->title, 8, true);
        $formulario->setMaxLength(30);  

        $formulario->setFields($table . '.short_title', 'Abreviação', 'text', $info->short_title, 4, true);
        $formulario->setMaxLength(7);  
        $formulario->createRow();  

        $formulario->setFields($table . '.company', 'Produtora', 'text', $info->company, 8, true);
        $formulario->setMaxLength(30);  

        $formulario->setFields($table . '.order', 'Ordem', 'text', $info->order, 4, true);
        $formulario->setMaxLength(3);  
        $formulario->createRow();  

        $formulario->setFields($table . '.cover', 'Capa', 'files', [$info->cover], 6);
        $formulario->setAspectRatio(1920, 600);
        $formulario->setHint("A imagem precisa ter pelo menos 1920x600 pixels.");
        $formulario->setMax(1);

        $formulario->setFields($table . '.logo', 'Logo', 'files', [$info->logo], 6);
        $formulario->setMax(1);
        $formulario->createRow();

        $formulario->setFields($table . '.active', '', 'bool', $info->active, 12);
        $formulario->setWidth(90);
        $formulario->createRow();

        $formulario->createPanel('Categoria');
        
        return response()->json($formulario->getJson());
    }

    public function index()
    {
        $table       = 'games_consoles';
        $filtro      = request('filter');
        $campos      = ['id', 'title', 'short_title', 'active', 'order', 'company'];
        $order       = request('orderBy');

        if(empty(request('orderBy'))){
            $order = 'title';
        }

        $listagem    = new ListagemController($table);
        $listagem->setFields    ($campos);
        $listagem->setListFields('id', 'Id', 'id', true, '6%');
        $listagem->setListFields('title', 'Console', ['title', 'short_title'], true, false, false, false, 'main-data');
        $listagem->setListFields('company', 'Produtora', 'company', true, '150px');
        $listagem->setListFields('order', 'Ordem', 'order', true, '100px');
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
}
