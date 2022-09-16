<?php

namespace App\Http\Controllers\API\games;

use App\Http\Controllers\Controller;
use App\GamesConfigs;
use App\Games;
use App\GamesConfigsGuide;
use App\Http\Controllers\API\ListagemController;
use App\Http\Controllers\API\FormController;

class GamesConfigsController extends Controller
{
    public function index(){
        $table       = 'games_configs';
        $filtro      = request('filter');
        $campos      = ['games_configs.id', 'games.title as game', 'games_id'];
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
    
    public function listSummonsOptions($opt = ''){
        if(empty($opt)){
            return [['code' => 1, 'label' => 'Dentro do Perfil do Personagem no Corpo'], ['code' => 2, 'label' => 'Dentro do Perfil do Personagem na Lateral'], ['code' => 3, 'label' => 'Listagem Própria']];
        }else{
            $retorno = [];
            if($opt == 1){
                $retorno = ['code' => 1, 'label' => 'Dentro do Perfil do Personagem no Corpo'];
            }elseif($opt == 2){
                $retorno = ['code' => 2, 'label' => 'Dentro do Perfil do Personagem na Lateral'];
            }elseif($opt == 3){
                $retorno = ['code' => 3, 'label' => 'Listagem Própria'];
            }
            return $retorno;
        }
    }

    public function listMagicsOptions($opt = ''){
        if(empty($opt)){
            return [['code' => 1, 'label' => 'Dentro da Listagem das Magias'], ['code' => 2, 'label' => 'Dentro do Perfil do Personagem no Corpo'], ['code' => 3, 'label' => 'Dentro do Perfil do Personagem na Lateral'], ['code' => 4, 'label' => 'Listagem Própria']];
        }else{
            $retorno = [];
            if($opt == 1){
                $retorno = ['code' => 1, 'label' => 'Dentro da Listagem das Magias'];
            }elseif($opt == 2){
                $retorno = ['code' => 2, 'label' => 'Dentro do Perfil do Personagem no Corpo'];
            }elseif($opt == 3){
                $retorno = ['code' => 3, 'label' => 'Dentro do Perfil do Personagem na Lateral'];
            }elseif($opt == 4){
                $retorno = ['code' => 4, 'label' => 'Listagem Própria'];
            }
            return $retorno;
        }

    }

    public function listSkillsOptions($opt = ''){
        if(empty($opt)){
            return [['code' => 1, 'label' => 'Dentro do Perfil do Personagem no Corpo'], ['code' => 2, 'label' => 'Dentro do Perfil do Personagem na Lateral'], ['code' => 3, 'label' => 'Listagem Própria'], ['code' => 4, 'label' => 'Nunca listar']];
        }else{
            $retorno = [];
            if($opt == 1){
                $retorno = ['code' => 1, 'label' => 'Dentro do Perfil do Personagem no Corpo'];
            }elseif($opt == 2){
                $retorno = ['code' => 2, 'label' => 'Dentro do Perfil do Personagem na Lateral'];
            }elseif($opt == 3){
                $retorno = ['code' => 3, 'label' => 'Listagem Própria'];
            }elseif($opt == 4){
                $retorno = ['code' => 4, 'label' => 'Nunca listar'];
            }
            return $retorno;
        }

    }

    public function charPerLine($val)
    {
        if($val == 99){
            return ['code' => 99, 'label' => 'Sem limitador'];
        }elseif($val == 1){
            return ['code' => 1, 'label' => '1 por linha'];
        }elseif($val == 2){
            return ['code' => 2, 'label' => '2 por linha'];
        }elseif($val == 3){
            return ['code' => 3, 'label' => '3 por linha'];
        }else{
            return ['code' => 4, 'label' => '4 por linha'];
        }
    }

    public function form($id = 0)
    {
        $mTable     = new GamesConfigs();
        $table      = $mTable->getTable();

        $game          = new Games();
        $ConfigGuides  = new GamesConfigsGuide();
        $formulario    = new FormController();
        $formulario->builder(true);
        
        $info = $formulario->getFieldsTable($id, $table, $mTable);
        $infoGuide = $ConfigGuides->getDataByGamesConfigs($id);

        $formulario->setFields($table.'.games_id', 'Game', 'select', $game->getForSelect($info->games_id, true), 3, true);
        $formulario->setSource('api/games/autocomplete');
        $formulario->setFields($table.'.currency', 'Moeda', 'text', $info->currency, 3);
        $formulario->setFields($table.'.currency_symbol_position', 'Posição ', 'select', ($info->currency_symbol_position == 1) ? ['code' => 1, 'label' => 'No Começo'] : ['code' => 2, 'label' => 'No Fim'], 3);
        $formulario->setList([['code' => 1, 'label' => 'No Começo'], ['code' => 2, 'label' => 'No Fim']]);
        $formulario->setFields($table.'.qtd_characters_per_line', 'Personagens por linha ', 'select', $this->charPerLine($info->qtd_characters_per_line), 3);
        $formulario->setList([['code' => 99, 'label' => 'Sem limitador'], ['code' => 1, 'label' => '1 por linha'], ['code' => 2, 'label' => '2 por linha'], ['code' => 3, 'label' => '3 por linha'], ['code' => 4, 'label' => '4 por linha']]);
        $formulario->createRow();
        $formulario->setFields($table.'.skills_name', 'Nome de Habilidades', 'text', $info->skills_name, 3);
        $formulario->setFields($table.'.skills_name_singular', 'Nome de Habilidades (singular)', 'text', $info->skills_name_singular, 3);
        $formulario->setFields($table.'.summons_name', 'Nome dos Summons', 'text', $info->summons_name, 3);
        $formulario->setFields($table.'.summons_name_singular', 'Nome dos Summons (singular)', 'text', $info->summons_name_singular, 3);
        $formulario->createRow();
        $formulario->setFields($table.'.magics_name', 'Nome de Magias', 'text', $info->magics_name, 3);
        $formulario->setFields($table.'.magics_name_singular', 'Nome de Magias (singular)', 'text', $info->magics_name_singular, 3);
        $formulario->setFields($table.'.armors_name', 'Nome de Armaduras', 'text', $info->armors_name, 3);
        $formulario->setFields($table.'.armors_name_singular', 'Nome de Armaduras (singular)', 'text', $info->armors_name_singular, 3);
        $formulario->createRow();
        $formulario->setFields($table.'.hp_name', 'Nome HP', 'text', $info->hp_name, 3);
        $formulario->setFields($table.'.mp_name', 'Nome MP', 'text', $info->mp_name, 3);
        $formulario->setFields($table.'.ap_name', 'Nome AP', 'text', $info->ap_name, 3);
        $formulario->setFields($table.'.exp_name', 'Nome EXP', 'text', $info->exp_name, 3);
        $formulario->createRow();
        $formulario->setFields($table.'.icon_weapons', 'Ícone armas', 'files', [$info->icon_weapons], 3);
        $formulario->setMax(1);
        if($id > 0){
            $formulario->setPath('/games/guias/icones/' . $id . '/');    
        }else{
            $formulario->setPath('/games/guias/icones/{id}/');  
        }       
        $formulario->setFields($table.'.icon_armors', 'Ícone armaduras', 'files', [$info->icon_armors], 3);
        $formulario->setMax(1);
        if($id > 0){
            $formulario->setPath('/games/guias/icones/' . $id . '/');    
        }else{
            $formulario->setPath('/games/guias/icones/{id}/');  
        }       
        $formulario->setFields($table.'.icon_accessories', 'Ícone acessórios', 'files', [$info->icon_accessories], 3);
        $formulario->setMax(1);
        if($id > 0){
            $formulario->setPath('/games/guias/icones/' . $id . '/');    
        }else{
            $formulario->setPath('/games/guias/icones/{id}/');  
        }       
        $formulario->setFields($table.'.icon_itens', 'Ícone ítens', 'files', [$info->icon_itens], 3);
        $formulario->setMax(1);
        if($id > 0){
            $formulario->setPath('/games/guias/icones/' . $id . '/');    
        }else{
            $formulario->setPath('/games/guias/icones/{id}/');  
        }       
        $formulario->createRow();
        $formulario->setFields($table.'.place_list_skills', 'Listar habilidades em... ', 'select', $this->listSkillsOptions($info->place_list_skills), 3);
        $formulario->setList($this->listSkillsOptions());
        $formulario->setFields($table.'.place_list_magics', 'Listar magias em... ', 'select', $this->listMagicsOptions($info->place_list_magics), 3);
        $formulario->setList($this->listMagicsOptions());
        $formulario->setFields($table.'.place_list_summons', 'Listar summons em...', 'select', $this->listSummonsOptions($info->place_list_summons), 3);
        $formulario->setList($this->listSummonsOptions());
        $formulario->setFields($table.'.place_list_weapons', 'Listar armas em...', 'select', $this->listSummonsOptions($info->place_list_weapons), 3);
        $formulario->setList($this->listSummonsOptions());
        $formulario->createRow();
        $formulario->setFields($table.'.map', 'Mapa', 'files', [$info->map], 3);
        $formulario->setMax(1);
        if($id > 0){
            $formulario->setPath('/games/guias/maps/' . $id . '/');    
        }else{
            $formulario->setPath('/games/guias/maps/{id}/');  
        } 
        $formulario->setFields($table.'.icon_max_width', 'Max Width dos ícones', 'text', $info->icon_max_width, 3);
        $formulario->createRow();
        $formulario->setFields($table.'.json_weapons_list', 'Campos de Armas', 'code', $info->json_weapons_list, 6);
        $formulario->setHeight(800);
        $formulario->setFields($table.'.json_itens_list', 'Campos Ítens', 'code', $info->json_itens_list, 6);
        $formulario->createRow();
        $formulario->setFields($table.'.json_skills_list', 'Campos de Habilidades', 'code', $info->json_skills_list, 6);
        $formulario->setFields($table.'.json_magics_list', 'Campos de Magias', 'code', $info->json_magics_list, 6);
        $formulario->createRow();
        $formulario->setFields($table.'.json_accessories_list', 'Campos de Acessórios', 'code', $info->json_accessories_list, 6);
        $formulario->setFields($table.'.json_armors_list', 'Campos de Armaduras', 'code', $info->json_armors_list, 6);
        $formulario->createRow();
        $formulario->setFields($table.'.json_enemies_list', 'Campos de Inimigos', 'code', $info->json_enemies_list, 6);
        $formulario->setFields($table.'.json_licenses_list', 'Licenses', 'code', $info->json_licenses_list, 6);
        $formulario->createRow();
        $formulario->setFields($table.'.sell_price_rule', 'Regra do preço de venda', 'text', $info->sell_price_rule, 6);
        $formulario->createRow();
        $formulario->setFields($table.'.show_guide', '', 'bool', $info->show_guide, 12);
        $formulario->setWidth(90);
        $formulario->createRow();

        $formulario->createPanel('Configurações');

        $formulario->setFields('games_configs_guide.characters', 'Personagens', 'text', (!empty($infoGuide->characters)) ? $infoGuide->characters : null, 'auto');
        $formulario->setFields('games_configs_guide.enemies', 'Inimigos', 'text', (!empty($infoGuide->enemies)) ? $infoGuide->enemies : null, 'auto');
        $formulario->setFields('games_configs_guide.armors', 'Armaduras', 'text', (!empty($infoGuide->armors)) ? $infoGuide->armors : null, 'auto');
        $formulario->setFields('games_configs_guide.skills', 'NHabilidades', 'text', (!empty($infoGuide->skills)) ? $infoGuide->skills : null, 'auto');
        $formulario->setFields('games_configs_guide.weapons', 'Armas', 'text', (!empty($infoGuide->weapons)) ? $infoGuide->weapons : null, 'auto');
        $formulario->setFields('games_configs_guide.accessories', 'Acessórios', 'text', (!empty($infoGuide->accessories)) ? $infoGuide->accessories : null, 'auto');
        $formulario->setFields('games_configs_guide.magics', 'Magias', 'text', (!empty($infoGuide->magics)) ? $infoGuide->magics : null, 'auto');
        $formulario->setFields('games_configs_guide.summons', 'Summons', 'text', (!empty($infoGuide->summons)) ? $infoGuide->summons : null, 'auto');
        $formulario->setFields('games_configs_guide.items', 'Itens', 'text', (!empty($infoGuide->items)) ? $infoGuide->items : null, 'auto');
        $formulario->setFields('games_configs_guide.locations', 'Locais', 'text', (!empty($infoGuide->locations)) ? $infoGuide->locations : null, 'auto');
        $formulario->setFields('games_configs_guide.jobs', 'Jobs', 'text', (!empty($infoGuide->jobs)) ? $infoGuide->jobs : null, 'auto');
        $formulario->setFields('games_configs_guide.pages', 'Páginas', 'text', (!empty($infoGuide->pages)) ? $infoGuide->pages : null, 'auto');
        $formulario->createRow();

        $formulario->createPanel('Guia');
        
        return response()->json($formulario->getJson());
    }

}
