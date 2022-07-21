<?php

namespace App\Http\Controllers\API\games;

use App\Http\Controllers\Controller;
use App\GamesSkillsTypes;
use App\Http\Controllers\API\ListagemController;
use App\Http\Controllers\API\FormController;

class GamesSkillsTypesController extends Controller
{
    public function index(){
        $table       = 'games_skills_types';
        $filtro      = request('filter');
        $campos      = ['id','name'];

        $listagem = new ListagemController($table);
        $listagem->setFields    ($campos);
        $listagem->setListFields('id', 'Id', 'id', true, '6%');
        $listagem->setListFields('name', 'Tipo', 'name', true, false, false, false, 'main-data');
        $listagem->setListFields('nibelActions', '<i class="fab fa-buffer"></i>', ['edit', 'delete'], false, '100px');
        if(!empty($filtro)){
            $where = [];
            if(isset($filtro['search'])){
                $where['search'] = [
                                    ['where'    => [$table . '.name', 'LIKE', $filtro['search'] . '%']],
                                ];
            }
            $listagem->setWhere($where);
        }

        $retorno  = $listagem->listagem(request('page'), request('pageSize'), request('orderBy'), request('order'));
        return response()->json($retorno);
    }
    
    public function form($id = 0)
    {
        $mTable     = new GamesSkillsTypes();
        $table      = $mTable->getTable();

        $formulario    = new FormController();
        $formulario->builder(true);
        
        $info = $formulario->getFieldsTable($id, $table, $mTable);

        $formulario->setFields($table.'.name', 'Nome', 'text', $info->name, 12, true);
        $formulario->createRow();  
        $formulario->setFields($table.'.description', 'Descrição', 'textarea', $info->description, 12);
        $formulario->createRow();  

        $formulario->createPanel('Tipo de Habilidade');
        
        return response()->json($formulario->getJson());
    }

}
