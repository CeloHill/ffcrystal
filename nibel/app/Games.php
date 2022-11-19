<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use App\GamesAccessories;
use App\GamesArmors;
use App\GamesBoxes;
use App\GamesCategoriesList;
use App\GamesCharacters;
use App\GamesCompaniesProducers;
use App\GamesCompaniesPublishers;
use App\GamesConfigs;
use App\GamesConsolesList;
use App\GamesDynamicContent;
use App\GamesEnemies;
use App\GamesItens;
use App\GamesLinks;
use App\GamesLocations;
use App\GamesMagics;
use App\GamesMainBoxes;
use App\GamesPriceList;
use App\GamesRegionsList;
use App\GamesReleaseDates;
use App\GamesReleaseDatesConsoles;
use App\GamesReviews;
use App\GamesReviewsExternos;
use App\GamesSkills;
use App\GamesSummons;
use App\GamesWeapons;
use App\Http\Controllers\API\FormController;
use App\Http\Controllers\API\system\UpdatesController;

class Games extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    
    protected $table = 'games';
    protected $fillable = ['id', 'active_discount', 'trophies_platinum', 'trophies_bronze', 'trophies_gold','trophies_silver','subtitle_lang','voice_lang', 'min_hours', 'max_hours', 'completion_hours', 'users_id', 'icon', 'steam_id', 'psn_id', 'xbox_id', 'nintendo_id', 'google_play_id', 'iphone_id', 'ipad_id', 'games_series_id', 'games_categories_id', 'games_types_id', 'games_status_id', 'games_parent_id', 'title', 'alternative_titles', 'url', 'sinopse', 'img_top', 'main_art', 'poster', 'players', 'online', 'website', 'features', 'views', 'active', 'created_at', 'updated_at', 'deleted_at'];

    public function getForAutocomplete($query)
    {
        return DB::table('games')
                 ->select('games.id as code', 'games.title as label', DB::raw('CONCAT("' . url('/') . '", files.folder, files.title) as img'))
                 ->join('files', 'files.id', '=', 'games.main_art')
                 ->where('games.title', 'LIKE',  '%' . $query . '%')
                 ->orWhere('games.alternative_titles', 'LIKE', $query . '%')
                 ->limit(30)
                 ->get();
    }    

    public function mention($query)
    {
        return DB::table('games')
                 ->select('id', 'title', 'url', DB::raw('"Game" as type, false as selected'), 'games.poster')->where('title', 'LIKE',  '%' . $query . '%')
                 ->orWhere('games.alternative_titles', 'LIKE', '%' . $query . '%')
                 ->limit(20)
                 ->get();
    }    

    public function getData($id)
    {
        return $this->select($this->fillable)
                    ->where('id', $id)
                    ->first();
    }

    public function getAllForApi()
    {
        return $this->select($this->fillable)
                    ->whereRaw('games.steam_id != "" OR games.psn_id != "" OR games.xbox_id != "" OR games.nintendo_id != "" OR games.google_play_id != "" OR games.iphone_id != "" OR games.ipad_id != ""')
                    ->limit(10000)
                    ->get();
    }

    public function getByNews($id)
    {
        return $this::join('news_games', 'games_id', '=', 'games.id')
                    ->where('games.active', 1)
                    ->where('news_games.news_id', $id)
                    ->orderby('games.title', 'asc')
                    ->get(['games.id as code', 'games.title as label']);     
    }

    public function getSpoilersByNews($id)
    {
        return $this::join('news_spoilers', 'games_id', '=', 'games.id')
                    ->where('games.active', 1)
                    ->where('news_spoilers.news_id', $id)
                    ->orderby('games.title', 'asc')
                    ->get(['games.id as code', 'games.title as label']);     
    }

    public function getForSelect($id = 0, $form = true)
    {
        if($id > 0){
            return $this::where('active', 1)
                        ->where('id', $id)
                        ->orderby('title', 'asc')
                        ->get(['id as code', 'title as label']);

        }else{
            if(!$form){
                return $this::where('active', 1)
                            ->orderby('title', 'asc')
                            ->get(['id as code', 'title as label']);
            }else{
                return false;
            }
        }
    }

    public function getGameForTableList($id)
    {
        $games   = $this->where('id', $id)->get(['id', 'title']);
        $retorno = [];

        foreach ($games as $game) {
            $retorno[] = array('id' => $game->id, 'title' => $game->title, 'url' => array('game' => $game->id));
        }

        return $retorno;
    }

    public function deleteById($id)
    {
        if(is_array($id)){
            foreach($id as $registro){
                $accessories = new GamesAccessories();
                $accessories->deleteByFK('games_id', $registro);
                $armors = new GamesArmors();
                $armors->deleteByFK('games_id', $registro);
                $boxes = new GamesBoxes();
                $boxes->deleteByFK('games_id', $registro);
                $categories = new GamesCategoriesList();
                $categories->deleteByFK('games_id', $registro);
                $characters = new GamesCharacters();
                $characters->deleteByFK('games_id', $registro);
                $producers = new GamesCompaniesProducers();
                $producers->deleteByFK('games_id', $registro);
                $publishers = new GamesCompaniesPublishers();
                $publishers->deleteByFK('games_id', $registro);
                $configs = new GamesConfigs();
                $configs->deleteByFK('games_id', $registro);
                $consoles = new GamesConsolesList();
                $consoles->deleteByFK('games_id', $registro);
                $dc = new GamesDynamicContent();
                $dc->deleteByFK('games_id', $registro);
                $enemies = new GamesEnemies();
                $enemies->deleteByFK('games_id', $registro);
                $itens = new GamesItens();
                $itens->deleteByFK('games_id', $registro);
                $links = new GamesLinks();
                $links->deleteByFK('games_id', $registro);
                $locations = new GamesLocations();
                $locations->deleteByFK('games_id', $registro);
                $magics = new GamesMagics();
                $magics->deleteByFK('games_id', $registro);
                $mainBoxes = new GamesMainBoxes();
                $mainBoxes->deleteByFK('games_id', $registro);
                $priceList = new GamesPriceList();
                $priceList->deleteByFK('games_id', $registro);
                $regionList = new GamesRegionsList();
                $regionList->deleteByFK('games_id', $registro);
                $RD = new GamesReleaseDates();
                $RD->deleteByFK('games_id', $registro);
                $RDC = new GamesReleaseDatesConsoles();
                $RDC->deleteByFK('games_id', $registro);
                $Rv = new GamesReviews();
                $Rv->deleteByFK('games_id', $registro);
                $RE = new GamesReviewsExternos();
                $RE->deleteByFK('games_id', $registro);
                $Skills = new GamesSkills();
                $Skills->deleteByFK('games_id', $registro);
                $Summons = new GamesSummons();
                $Summons->deleteByFK('games_id', $registro);
                $Weapons = new GamesWeapons();
                $Weapons->deleteByFK('games_id', $registro);
                $this->where('id', $registro)->delete();
            }
            return true;
        }else{
            $accessories = new GamesAccessories();
            $accessories->deleteByFK('games_id', $id);
            $armors = new GamesArmors();
            $armors->deleteByFK('games_id', $id);
            $boxes = new GamesBoxes();
            $boxes->deleteByFK('games_id', $id);
            $categories = new GamesCategoriesList();
            $categories->deleteByFK('games_id', $id);
            $characters = new GamesCharacters();
            $characters->deleteByFK('games_id', $id);
            $producers = new GamesCompaniesProducers();
            $producers->deleteByFK('games_id', $id);
            $publishers = new GamesCompaniesPublishers();
            $publishers->deleteByFK('games_id', $id);
            $configs = new GamesConfigs();
            $configs->deleteByFK('games_id', $id);
            $consoles = new GamesConsolesList();
            $consoles->deleteByFK('games_id', $id);
            $dc = new GamesDynamicContent();
            $dc->deleteByFK('games_id', $id);
            $enemies = new GamesEnemies();
            $enemies->deleteByFK('games_id', $id);
            $itens = new GamesItens();
            $itens->deleteByFK('games_id', $id);
            $links = new GamesLinks();
            $links->deleteByFK('games_id', $id);
            $locations = new GamesLocations();
            $locations->deleteByFK('games_id', $id);
            $magics = new GamesMagics();
            $magics->deleteByFK('games_id', $id);
            $mainBoxes = new GamesMainBoxes();
            $mainBoxes->deleteByFK('games_id', $id);
            $priceList = new GamesPriceList();
            $priceList->deleteByFK('games_id', $id);
            $regionList = new GamesRegionsList();
            $regionList->deleteByFK('games_id', $id);
            $RD = new GamesReleaseDates();
            $RD->deleteByFK('games_id', $id);
            $RDC = new GamesReleaseDatesConsoles();
            $RDC->deleteByFK('games_id', $id);
            $Rv = new GamesReviews();
            $Rv->deleteByFK('games_id', $id);
            $RE = new GamesReviewsExternos();
            $RE->deleteByFK('games_id', $id);
            $Skills = new GamesSkills();
            $Skills->deleteByFK('games_id', $id);
            $Summons = new GamesSummons();
            $Summons->deleteByFK('games_id', $id);
            $Weapons = new GamesWeapons();
            $Weapons->deleteByFK('games_id', $id);            
        return $this->where('id', $id)->delete();
        }
    }

    public function autoUpdate($game){
        if(!empty($game->games_id) && $game->games_id > 0){
            $game = $this->find($game->games_id);
            $game->touch();

            $update = new UpdatesController();
            $update->addAfterSave($game, ['games']);
        }
    }

    public function deleteByFK($fk, $id)
    {
        $getId = $this->where($fk, $id)->select(['id'])->get();
        foreach($getId as $dId){
            $this->deleteById($dId->id);
        }
    }

}
