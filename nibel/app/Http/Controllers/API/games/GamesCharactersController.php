<?php

namespace App\Http\Controllers\API\games;

use App\Http\Controllers\Controller;
use App\GamesWeaponsCategories;
use App\GamesCharactersCategories;
use App\GamesCharactersJobs;
use App\GamesSystemJobs;
use App\GamesCharactersRaces;
use App\GamesCharacters;
use App\GamesLocations;
use App\GamesCharactersSprites;
use App\GamesCharactersPortraits;
use App\Games;
use App\People;
use App\Http\Controllers\API\ListagemController;
use App\Http\Controllers\API\FormController;

class GamesCharactersController extends Controller
{
    public function index(){
        $table       = 'games_characters';
        $filtro      = request('filter');
        $campos      = ['games.title as game', 'games_characters_categories.title as category', 'games_characters.id', 'games_id', 'games_characters_parent_id', 'games_characters_jobs_id', 'games_characters_categories_id', 'games_weapons_categories_id', 'people_id', 'name', 'name_jp', 'quote', 'birthplace', 'birthdate', 'age', 'img_mini', 'order', 'games_characters.active'];
        $join        = [
                            ['games_characters_categories', 'games_characters_categories.id', '=', 'games_characters.games_characters_categories_id'],
                       ];
        $leftJoin    = [['games', 'games.id', '=', 'games_characters.games_id']];

        $games       = new Games();
        $chracters   = new GamesCharacters();
        $listagem    = new ListagemController($table);
        $listagem->setFields    ($campos);
        $listagem->setLeftJoin  ($leftJoin);
        $listagem->setJoin      ($join);
        $listagem->setEditables ([$table . '.order']);
        $listagem->setListFields('id', 'Id', 'id', true, '6%');
        $listagem->setListFields('name', 'Personagem', ['name', 'category'], true, false, false, false, 'main-data');
        $listagem->setListFields('game', 'Game', ['controller' => 'App\Games', 'method' => 'getGameForTableList', 'var' => 'games_id'], true, '250px', ['list' => $chracters->getGameForSelect(), 'type' => 'select', 'value' => ''], false, false, 'multiple');
        $listagem->setListFields('order', 'Order', 'order', true, '110px');
        $listagem->setListFields('active', 'Ativo', 'active', true, '110px');
        $listagem->setListFields('nibelActions', '<i class="fab fa-buffer"></i>', ['edit', 'delete'], false, '100px');
        if(!empty($filtro)){
            $where = [];
            if(isset($filtro['search'])){
                $where['search'] = [
                                    ['where'    => [$table . '.name', 'LIKE', $filtro['search'] . '%']],
                                    ['orWhere'  => ['games.title', 'LIKE', $filtro['search'] . '%']],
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
        $mTable     = new GamesCharacters();
        $table      = $mTable->getTable();

        $game       = new Games();
        $jobs       = new GamesCharactersJobs();
        $systemJobs = new GamesSystemJobs();
        $races      = new GamesCharactersRaces();
        $people     = new People();
        $locations  = new GamesLocations();
        $sprites    = new GamesCharactersSprites();
        $portraits  = new GamesCharactersPortraits();
        $weapons    = new GamesWeaponsCategories();
        $categories = new GamesCharactersCategories();
        $formulario = new FormController();
        $formulario->builder(true);
        
        $info = $formulario->getFieldsTable($id, $table, $mTable);
        $info->jobs    = $jobs->getCharactersJobsById($info->games_characters_jobs_id);
        
        $formulario->setFields($table . '.games_id', 'Game', 'select', $game->getForSelect($info->games_id, true), 3, true);
        $formulario->setSource('api/games/autocomplete');
        $formulario->setFields($table . '.games_characters_parent_id', 'Personagem Pai', 'select', $mTable->getCharactersById($info->games_characters_parent_id, true), 3);
        $formulario->setList($mTable->getCharactersForTable(true));
        $formulario->setHint("Caso esse registro seja de um personagem fora de seu game original, selecione o registro original dele.");
        $formulario->setFields($table . '.name', 'Nome', 'text', $info->name, 3, true);
        $formulario->setMaxLength(250);  
        $formulario->setFields($table . '.games_characters_categories_id', 'Categoria', 'select', $categories->getCharactersCategoriesById($info->games_characters_categories_id), 3, true);
        $formulario->setList($categories->getCharactersCategoriesForTable());

        $formulario->createRow();  

        $formulario->setFields($table . '.games_characters_race_id', 'Raça', 'select', $races->getForSelect($info->games_characters_race_id, true), 3);
        $formulario->setSource('api/gamesCharactersRaces/autocomplete');
        $formulario->setFields($table . '.games_system_jobs_id', 'Job Inicial', 'select', $systemJobs->getForSelect($info->games_system_jobs_id, true), 3);
        $formulario->setSource('api/gamesSystemJobs/autocomplete');
        $formulario->setFields($table . '.games_weapons_categories_id', 'Tipo de Armas', 'select', $weapons->getWeaponsCategoriesById($info->games_weapons_categories_id), 3, true);
        $formulario->setList($weapons->getWeaponsCategoriesForTable());
        $formulario->setMicropanel('games_weapons_categories');
        $formulario->setFields($table . '.games_characters_jobs_id', 'Profissão', 'select', $info->jobs, 3);
        $formulario->setList($jobs->getCharactersJobsForTable());
        $formulario->setMicropanel('games_characters_jobs');
        $formulario->createRow();

        $formulario->setFields($table . '.name_jp', 'Nome Japonês', 'text', $info->name_jp, 3);
        $formulario->setMaxLength(250); 
        $formulario->setFields($table . '.people_id', 'Criador', 'select', $people->getPeopleById($info->people_id), 3);
        $formulario->setList($people->getPeopleForTable());
        $formulario->setMicropanel('people');
        $formulario->setFields($table . '.birthplace', 'Cidade Natal', 'select', $locations->getLocationsById($info->birthplace), 3);
        $formulario->setSource('api/gamesLocations/autocomplete');
        $formulario->setMicropanel('games_locations');
        $formulario->setFields($table . '.birthdate', 'Data de Nascimento', 'text', $info->birthdate, 3);
        $formulario->setMaxLength(100); 
        $formulario->createRow();        
        
        $formulario->setFields($table . '.dub_jp', 'Dublador Japonês', 'select', $people->getPeopleById($info->dub_jp), 4);
        $formulario->setList($people->getPeopleForTable());
        $formulario->setMicropanel('people');
        $formulario->setFields($table . '.dub_eng', 'Dublador Inglês', 'select', $people->getPeopleById($info->dub_eng), 4);
        $formulario->setList($people->getPeopleForTable());
        $formulario->setMicropanel('people');
        $formulario->setFields($table . '.dub_pt', 'Dublador Brasileiro', 'select', $people->getPeopleById($info->dub_pt), 4);
        $formulario->setList($people->getPeopleForTable());
        $formulario->setMicropanel('people');
        $formulario->createRow();

        $formulario->setFields($table . '.quote', 'Frase Destaque', 'text', $info->quote, 4);
        $formulario->setMaxLength(250);  
        
        $formulario->setFields($table . '.age', 'Idade', 'text', $info->age, 2);
        $formulario->setMaxLength(11); 
        $formulario->setFields($table . '.blood', 'Sangue', 'text', $info->blood, 2);
        $formulario->setMaxLength(5); 
        $formulario->setFields($table . '.height', 'Altura', 'text', $info->height, 2);
        $formulario->setMaxLength(4);
        $formulario->setFields($table . '.weight', 'Peso', 'text', $info->weight, 2);
        $formulario->setMaxLength(4);
        $formulario->createRow();  

        $formulario->setFields($table . '.img_mini', 'Imagem Miniatura', 'files', [$info->img_mini], 4);
        // $formulario->setAspectRatio(1920, 600);
        // $formulario->setHint("A imagem precisa ter pelo menos 1920x600 pixels.");
        if($id > 0){
            $formulario->setPath('/games/personagens/' . $id . '/');    
        }else{
            $formulario->setPath('/games/personagens/{id}/');  
        }        
        $formulario->setMax(1);

        $formulario->setFields($table . '.img_list', 'Imagem Lista', 'files', [$info->img_list], 4);
        // $formulario->setAspectRatio(1920, 600);
        // $formulario->setHint("A imagem precisa ter pelo menos 1920x600 pixels.");
        if($id > 0){
            $formulario->setPath('/games/personagens/' . $id . '/');    
        }else{
            $formulario->setPath('/games/personagens/{id}/');  
        }
        $formulario->setMax(1);

        $formulario->setFields($table . '.img_profile', 'Imagem Profile', 'files', [$info->img_profile], 4);
        // $formulario->setAspectRatio(1920, 600);
        // $formulario->setHint("A imagem precisa ter pelo menos 1920x600 pixels.");
        if($id > 0){
            $formulario->setPath('/games/personagens/' . $id . '/');    
        }else{
            $formulario->setPath('/games/personagens/{id}/');  
        }
        $formulario->setMax(1);
        $formulario->createRow();

        $formulario->setFields('games_characters_portraits.files_id', 'Portraits', 'files', $this->getImagesFromBase($portraits->getByCharacter($info->id)), 4);
        if($id > 0){
            $formulario->setPath('/games/personagens/' . $id . '/');    
        }else{
            $formulario->setPath('/games/personagens/{id}/');  
        }
        $formulario->setMax(100);
        
        $formulario->setFields('games_characters_sprites.files_id', 'Sprites', 'files', $this->getImagesFromBase($sprites->getByCharacter($info->id)), 4);
        if($id > 0){
            $formulario->setPath('/games/personagens/' . $id . '/');    
        }else{
            $formulario->setPath('/games/personagens/{id}/');  
        }
        $formulario->setMax(100);
        $formulario->createRow();

        $formulario->setFields($table . '.biography', 'Biografia', 'editor', $info->biography, 12);
        $formulario->createRow();

        $formulario->setFields($table . '.order', 'Ordem', 'text', $info->order, 2);
        $formulario->setMaxLength(4);
        $formulario->createRow();

        $formulario->setFields($table . '.active', '', 'bool', $info->active, 12);
        $formulario->setWidth(90);
        $formulario->createRow();

        $formulario->createPanel('Personagem');
        $formulario->afterSave('Games', 'autoUpdate', $info->games_id);
        
        return response()->json($formulario->getJson());
    }

    public function getImagesFromBase($obj)
    {
        $retorno = [];
        foreach($obj as $img){
            $retorno[] = $img->files_id;
        }

        return $retorno;
    }
    
    public function getForAutocomplete()
    {
        $model = new GamesCharacters();
        $games = $model->getForAutocomplete(request('query'));
        $retorno = [];
        foreach ($games as $game) {
            $retorno[] = array('code' => $game->code, 'label' => $game->label);
        }

        return response()->json($retorno);
    }

}
