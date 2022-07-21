<?php

namespace App\Http\Controllers\API\banners;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; 
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\API\ListagemController;
use App\Http\Controllers\API\FormController;
use App\Banners;

class BannersController extends Controller
{
    public function index(){
        $table       = 'banners';
        $filtro      = request('filter');
        $campos      = ['title', 'id', 'description', DB::raw("CONCAT(width, 'x', height) as dimension"), 'active', 'approved', 'refused', 'pause', 'views', 'clicks', 'created_at'];
        if(empty(request('orderBy'))){
            $orderBy = 'id';
        }
        $banners   = new Banners();
        $listagem  = new ListagemController($table);
        $listagem->setFields    ($campos);
        $listagem->setListFields('id', 'Id', 'id', true, '6%');
        $listagem->setListFields('title', 'Título', 'title', true, false, false, false, 'main-data');
        $listagem->setListFields('dimension', 'Dimensão', 'dimension', true, '130px');
        $listagem->setListFields('approved', 'Aprovado', 'approved', true, '130px');
        $listagem->setListFields('refused', 'Recusado', 'refused', true, '130px');
        $listagem->setListFields('pause', 'Pause', 'pause', true, '130px');
        $listagem->setListFields('views', 'Views', 'views', true, '110px');
        $listagem->setListFields('clicks', 'Clicks', 'clicks', true, '110px');
        $listagem->setListFields('active', 'Ativo', 'active', true, '110px');
        $listagem->setListFields('nibelActions', '<i class="fab fa-buffer"></i>', ['edit', 'delete'], false, '100px');
        if(!empty($filtro)){
            $where = [];
            if(isset($filtro['search'])){
                $where['search'] = [
                                    ['where'    => [$table . '.title', 'LIKE', $filtro['search'] . '%']]
                                ];
            }
            $listagem->setWhere($where);
        }

        $retorno  = $listagem->listagem(request('page'), request('pageSize'), $orderBy, request('order'));
        return response()->json($retorno);
    }
    
    public function form($id = 0)
    {
        $mTable     = new Banners();
        $table      = $mTable->getTable();

        $formulario = new FormController();
        $formulario->builder(true);
        
        $info = $formulario->getFieldsTable($id, $table, $mTable);

        $formulario->setFields($table.'.title', 'Titulo', 'text', $info->title, 6, true);
        $formulario->setFields($table.'.description', 'Descrição', 'text', $info->description, 6, true);
        $formulario->createRow();  
        $formulario->setFields($table.'.link', 'Link', 'text', $info->link, 6, false);
        $formulario->setFields($table.'.url_media', 'URL Mídia', 'text', $info->url_media, 6, false);
        $formulario->createRow(); 
        $formulario->setFields($table.'.width', 'Width', 'text', $info->width, 2, false);
        $formulario->setFields($table.'.height', 'Height', 'text', $info->height, 2, false);
        $formulario->createRow();         
        $formulario->setFields($table.'.ad_code', 'Código ADS', 'code', $info->ad_code, 12, false);
        $formulario->createRow();         
        $formulario->setFields($table . '.approved', 'Aprovado', 'bool', $info->approved, 4);
        $formulario->setWidth(90);
        $formulario->setFields($table . '.refused', 'Recusado', 'bool', $info->refused, 4);
        $formulario->setWidth(90);
        $formulario->setFields($table . '.pause', 'Pausado', 'bool', $info->pause, 4);
        $formulario->setWidth(90);
        $formulario->createRow();

        $formulario->setFields($table.'.active', '', 'bool', $info->active, 12);
        $formulario->setWidth(90);
        $formulario->createRow();

        $formulario->createPanel('Banners');
        // $formulario->afterSave('Games', 'autoUpdate', $info->games_id);
        
        return response()->json($formulario->getJson());
    }

}
