<?php

namespace App\Http\Controllers\API\games;

use App\Http\Controllers\Controller;
use App\GamesFolders;
use App\Games;
use App\Http\Controllers\API\ListagemController;
use App\Http\Controllers\API\FormController;

class GamesFoldersController extends Controller
{
    public function index(){
        $table       = 'games_folders';
        $filtro      = request('filter');
        $campos      = ['games_folders.id', 'games.title as game', 'games_id'];
        $leftJoin    = [['games', 'games_id', '=', 'games.id']];
        

        $listagem = new ListagemController($table);
        $listagem->setFields    ($campos);
        $listagem->setLeftJoin      ($leftJoin);
        $listagem->setListFields('id', 'Id', 'id', true, '6%');
        $listagem->setListFields('game', 'Game', 'game', true, 'auto');
        $listagem->setListFields('nibelActions', '<i class="fab fa-buffer"></i>', ['edit', 'delete'], false, '100px');
        if(!empty($filtro)){
            $where = [];
            if(isset($filtro['search'])){
                $where['search'] = [
                                    ['where'  => ['games.title', 'LIKE', $filtro['search'] . '%']],
                                ];
            }
            if(isset($filtro['game'])){
                $where['game'] = ['where' => ['games_id', '=', $filtro['game']]];
            }
            $listagem->setWhere($where);
        }

        $retorno  = $listagem->listagem(request('page'), request('pageSize'), request('orderBy'), request('order'));
        return response()->json($retorno);
    }

    public function form($id = 0)
    {
        $mTable     = new GamesFolders();
        $table      = $mTable->getTable();

        $game          = new Games();
        $formulario    = new FormController();
        $formulario->builder(true);
        
        $info = $formulario->getFieldsTable($id, $table, $mTable);

        $formulario->setFields($table.'.games_id', 'Game', 'select', $game->getForSelect($info->games_id, true), 6, true);
        $formulario->setSource('api/games/autocomplete');
        $formulario->setFields($table.'.sinopse_img', 'Imagem para Sinopse', 'files', [$info->sinopse_img], 6);
        $formulario->setMax(1);
        $formulario->setAspectRatio(416, 160);
        if($id > 0){
            $formulario->setPath('/guias/capas/' . $id . '/');    
        }else{
            $formulario->setPath('/guias/capas/{id}/');  
        }       
        $formulario->createRow();
        $formulario->setFields($table.'.characters_text_1', 'Personagens Texto 1', 'text', $info->characters_text_1, 6);
        $formulario->setFields($table.'.characters_text_2', 'Personagens Texto 2', 'text', $info->characters_text_2, 6);
        $formulario->createRow();
        $formulario->setFields($table.'.characters_text_3', 'Personagens Texto 3', 'text', $info->characters_text_3, 6);
        $formulario->setFields($table.'.characters_img', 'Imagem de Personagens', 'files', [$info->characters_img], 6);
        $formulario->setMax(1);
        if($id > 0){
            $formulario->setPath('/guias/capas/' . $id . '/');    
        }else{
            $formulario->setPath('/guias/capas/{id}/');  
        }       
        $formulario->createRow();
        $formulario->setFields($table.'.enemies_text_1', 'Inimigos Texto 1', 'text', $info->enemies_text_1, 6);
        $formulario->setFields($table.'.enemies_text_2', 'Inimigos Texto 2', 'text', $info->enemies_text_2, 6);
        $formulario->createRow();
        $formulario->setFields($table.'.enemies_text_3', 'Inimigos Texto 3', 'text', $info->enemies_text_3, 6);
        $formulario->setFields($table.'.enemies_img', 'Imagem de Inimigos', 'files', [$info->enemies_img], 6);
        $formulario->setMax(1);
        if($id > 0){
            $formulario->setPath('/guias/capas/' . $id . '/');    
        }else{
            $formulario->setPath('/guias/capas/{id}/');  
        }       
        $formulario->createRow();
        $formulario->setFields($table.'.libraries_text_1', 'Biblioteca Texto 1', 'text', $info->libraries_text_1, 6);
        $formulario->setFields($table.'.libraries_text_2', 'Biblioteca Texto 2', 'text', $info->libraries_text_2, 6);
        $formulario->createRow();
        $formulario->setFields($table.'.libraries_text_3', 'Biblioteca Texto 3', 'text', $info->libraries_text_3, 6);
        $formulario->setFields($table.'.libraries_img', 'Imagem de Biblioteca', 'files', [$info->libraries_img], 6);
        $formulario->setMax(1);
        if($id > 0){
            $formulario->setPath('/guias/capas/' . $id . '/');    
        }else{
            $formulario->setPath('/guias/capas/{id}/');  
        }       
        $formulario->createRow();
        $formulario->setFields($table.'.magics_text_1', 'Magias Texto 1', 'text', $info->magics_text_1, 6);
        $formulario->setFields($table.'.magics_text_2', 'Magias Texto 2', 'text', $info->magics_text_2, 6);
        $formulario->createRow();
        $formulario->setFields($table.'.magics_text_3', 'Magias Texto 3', 'text', $info->magics_text_3, 6);
        $formulario->setFields($table.'.magics_img', 'Imagem de Magias', 'files', [$info->magics_img], 6);
        $formulario->setMax(1);
        if($id > 0){
            $formulario->setPath('/guias/capas/' . $id . '/');    
        }else{
            $formulario->setPath('/guias/capas/{id}/');  
        }       
        $formulario->createRow();
        $formulario->setFields($table.'.armors_text_1', 'Equipamentos Texto 1', 'text', $info->armors_text_1, 6);
        $formulario->setFields($table.'.armors_text_2', 'Equipamentos Texto 2', 'text', $info->armors_text_2, 6);
        $formulario->createRow();
        $formulario->setFields($table.'.armors_text_3', 'Equipamentos Texto 3', 'text', $info->armors_text_3, 6);
        $formulario->setFields($table.'.armors_img', 'Imagem de Equipamentos', 'files', [$info->armors_img], 6);
        $formulario->setMax(1);
        if($id > 0){
            $formulario->setPath('/guias/capas/' . $id . '/');    
        }else{
            $formulario->setPath('/guias/capas/{id}/');  
        }       
        $formulario->createRow();
        $formulario->setFields($table.'.locations_text_1', 'Locais Texto 1', 'text', $info->locations_text_1, 6);
        $formulario->setFields($table.'.locations_text_2', 'Locais Texto 2', 'text', $info->locations_text_2, 6);
        $formulario->createRow();
        $formulario->setFields($table.'.locations_text_3', 'Locais Texto 3', 'text', $info->locations_text_3, 6);
        $formulario->setFields($table.'.locations_img', 'Imagem de Locais', 'files', [$info->locations_img], 6);
        $formulario->setMax(1);
        if($id > 0){
            $formulario->setPath('/guias/capas/' . $id . '/');    
        }else{
            $formulario->setPath('/guias/capas/{id}/');  
        }       
        $formulario->createRow();
        $formulario->setFields($table.'.items_text_1', 'Itens Texto 1', 'text', $info->items_text_1, 6);
        $formulario->setFields($table.'.items_text_2', 'Itens Texto 2', 'text', $info->items_text_2, 6);
        $formulario->createRow();
        $formulario->setFields($table.'.items_text_3', 'Itens Texto 3', 'text', $info->items_text_3, 6);
        $formulario->setFields($table.'.items_img', 'Imagem de Itens', 'files', [$info->items_img], 6);
        $formulario->setMax(1);
        if($id > 0){
            $formulario->setPath('/guias/capas/' . $id . '/');    
        }else{
            $formulario->setPath('/guias/capas/{id}/');  
        }       
        $formulario->createRow();

        $formulario->createPanel('Capa');
        
        return response()->json($formulario->getJson());
    }

}
