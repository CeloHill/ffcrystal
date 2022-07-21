<?php

namespace App\Http\Controllers\API\games;

use App\Http\Controllers\Controller;
use App\GamesCompanies;
use Illuminate\Http\Request;
use App\Http\Controllers\API\ListagemController;
use App\Http\Controllers\API\FormController;

class GamesCompaniesController extends Controller
{
    public function getCompanies(Request $request)
    {
        $Companies = new GamesCompanies();
        return response()->json($Companies->getGamesCompanies(request('query')));
    }

    public function form($id = 0)
    {
        $mTable     = new GamesCompanies();
        $table      = $mTable->getTable();

        $formulario = new FormController();
        $formulario->builder(true);
        $info = $info = $formulario->getFieldsTable($id, $table, $mTable);
        
        $formulario->setFields($table . '.title', 'Título', 'text', $info->title, 12, true);
        $formulario->setMaxLength(250);  
        $formulario->createRow();  

        $formulario->setFields($table . '.description', 'Descrição', 'text', $info->description, 12, true);
        $formulario->setMaxLength(1500);  
        $formulario->createRow();  

        $formulario->setFields($table . '.website', 'Website', 'text', $info->website, 12, true);
        $formulario->setMaxLength(250);  

        $formulario->setFields($table . '.img_top', 'Capa', 'files', [$info->img_top], 6);
        $formulario->setAspectRatio(1920, 600);
        $formulario->setHint("A imagem precisa ter pelo menos 1920x600 pixels.");
        $formulario->setMax(1);

        $formulario->setFields($table . '.logo', 'Logo', 'files', [$info->logo], 6);
        $formulario->setMax(1);
        $formulario->createRow();

        $formulario->setFields($table . '.active', '', 'bool', $info->active, 12);
        $formulario->setWidth(90);
        $formulario->createRow();

        $formulario->createPanel('Empresa');
        
        return response()->json($formulario->getJson());
    }

    public function index()
    {
        $table       = 'games_companies';
        $filtro      = request('filter');
        $campos      = ['id', 'title', 'website', 'description','img_top', 'logo', 'active'];
        $order       = request('orderBy');

        if(empty(request('orderBy'))){
            $order = 'title';
        }

        $listagem    = new ListagemController($table);
        $listagem->setFields    ($campos);
        $listagem->setListFields('id', 'Id', 'id', true, '6%');
        $listagem->setListFields('title', 'Console', ['title', 'website'], true, false, false, false, 'main-data');
        $listagem->setListFields('website', 'Website', 'website', true, '250px');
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
