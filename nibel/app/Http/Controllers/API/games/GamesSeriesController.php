<?php

namespace App\Http\Controllers\API\games;

use App\Http\Controllers\Controller;
use App\GamesSeries;
use App\Http\Controllers\API\ListagemController;
use App\Http\Controllers\API\FormController;
use Illuminate\Support\Facades\DB;

class GamesSeriesController extends Controller
{
    public function getSeries()
    {
        $Series = new GamesSeries();
        return response()->json($Series->getSeriesForTable());
    }

    public function index(){
        $table       = 'games_series';
        $filtro      = request('filter');
        $campos      = ['id', 'title'];

        if(empty(request('orderBy'))){
            $order = 'title';
        }

        $listagem    = new ListagemController($table);
        $listagem->setFields    ($campos);
        $listagem->setListFields('id', 'Id', 'id', true, '6%');
        $listagem->setListFields('title', 'Série', 'title', true, false, false, false, 'main-data');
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
    
    public function form($id = 0)
    {
        $mTable     = new GamesSeries();
        $table      = $mTable->getTable();

        $formulario = new FormController();
        $formulario->builder(true);
        $info = $formulario->getFieldsTable($id, $table, $mTable);
        
        $formulario->setFields($table . '.title', 'Título', 'text', $info->title, 12, true);
        $formulario->setMaxLength(30);  
        $formulario->createRow();  

        $formulario->setFields($table . '.description', 'Descrição', 'text', $info->description, 12);
        $formulario->createRow();

        $formulario->setFields($table . '.cover', 'Capa', 'files', [$info->cover], 6);
        $formulario->setAspectRatio(1920, 600);
        $formulario->setHint("A imagem precisa ter pelo menos 1920x600 pixels.");
        $formulario->setMax(1);

        $formulario->setFields($table . '.logo', 'Logo', 'files', [$info->logo], 6);
        $formulario->setMax(1);
        $formulario->createRow();


        $formulario->createPanel('Série');
        
        return response()->json($formulario->getJson());
    }

}
