<?php

namespace App\Http\Controllers\API\games;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Games;
use App\GamesConsoles;
use App\GamesPriceList;
use App\Http\Controllers\API\ListagemController;
use App\Http\Controllers\API\FormController;

class GamesPriceController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {   
        $table       = 'games_price_list';
        $filtro      = request('filter');
        $campos      = ['games_price_list.id', 'games_price_list.url', 'games_price_list.price', ['DB::raw' => '(SELECT title FROM games g WHERE g.id = games_price_list.games_id) as game_title'], ['DB::raw' => '(SELECT name FROM games_price_list_companies c WHERE c.id = games_price_list.games_price_list_companies_id) as company_name']];
        $order   = request('orderBy');
        if(empty(request('orderBy'))){
            $order = 'url';
        }

        $listagem    = new ListagemController($table);
        $listagem->setFields    ($campos);
        $listagem->setListFields('id', 'Id', 'id', true, '6%');
        $listagem->setListFields('game_title', 'Game', 'game_title', true, false, false, false, 'main-data');
        $listagem->setListFields('company_name', 'Loja', 'company_name', true, '210px');
        $listagem->setListFields('price', 'Preço', 'price', true, '230px');
        $listagem->setListFields('nibelActions', '<i class="fab fa-buffer"></i>', ['edit', 'delete'], false, '100px');
        if(!empty($filtro)){
            $where = [];
            if(isset($filtro['search'])){
                $where['search'] = [
                                    ['where'    => [$table . '.url', 'LIKE', $filtro['search'] . '%']],
                                    ['orWhere'  => [$table . '.game_title', 'LIKE', $filtro['search'] . '%']],
                                    ['orWhere'  => [$table . '.price', 'LIKE', $filtro['search'] . '%']],
                                ];
            }
            $listagem->setWhere($where);
        }

        $retorno  = $listagem->listagem(request('page'), request('pageSize'), $order, request('order'));
        return response()->json($retorno);
    }

    public function form($id = 0)
    {
        $Games      = new Games();
        $gPrices    = new GamesPriceList();
        $table      = $gPrices->getTable();

        if($id > 0){
            $info = $gPrices->getPrices($id);
            if(is_null($info)){
                $columns  = DB::getSchemaBuilder()->getColumnListing($table);
                $obj      = [];

                foreach($columns as $column){
                    $obj[$column] = '';
                }

                $info = (object)$obj;
            }
            
        }else{
            $columns  = DB::getSchemaBuilder()->getColumnListing($table);
            $obj      = [];

            foreach($columns as $column){
                $obj[$column] = '';
            }

            $info = (object)$obj;
        }

        $consoles   = new GamesConsoles();
        $formulario = new FormController();
        $formulario->builder(true);
        
        $formulario->setFields($table . '.games_id', 'Game', 'autocomplete', $info->games_id, 6, true);
        $formulario->setSource("api/games/autocomplete");
        $formulario->setSearchable(true);
        $formulario->setFields($table . '.games_consoles_id', 'Plataforma', 'select', $info->games_consoles_id, 6, true);
        $formulario->setList($consoles->getConsolesForTable());
        $formulario->setSearchable(true);
        $formulario->createRow(); 

        $formulario->setFields($table . '.url', 'URL', 'text', $info->url, 12, true);
        $formulario->setMaxLength(2048);  
        $formulario->createRow();  

        $formulario->createPanel('Preços');
        $formulario->afterSave('GamesPriceList', 'captureStoreInfo');
        
        return response()->json($formulario->getJson());
    }

    public function getPrices()
    {
        $Prices = new GamesPriceList();
        return response()->json($Prices->getPricesForTable());
    }
    
}
