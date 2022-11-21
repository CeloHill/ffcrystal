<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\user\UserController;
use App\Http\Controllers\API\games\GamesController;
use App\Http\Controllers\API\games\GamesLibraryController;
use App\Http\Controllers\API\games\GamesGuidesChaptersController;
use App\Http\Controllers\API\games\GamesCharactersRacesController;
use App\Http\Controllers\API\games\GamesSystemJobsController;
use App\Http\Controllers\API\games\GamesGuidesPagesController;
use App\Http\Controllers\API\games\GamesCategoriesController;
use App\Http\Controllers\API\games\GamesArmorsController;
use App\Http\Controllers\API\games\GamesItensCategoriesController;
use App\Http\Controllers\API\games\GamesTypesController;
use App\Http\Controllers\API\games\GamesSeriesController;
use App\Http\Controllers\API\games\GamesCompaniesController;
use App\Http\Controllers\API\games\GamesStatusController;
use App\Http\Controllers\API\games\GamesConsolesController;
use App\Http\Controllers\API\games\GamesRegionsController;
use App\Http\Controllers\API\games\GamesCharactersController;
use App\Http\Controllers\API\games\GamesCharactersJobsController;
use App\Http\Controllers\API\games\GamesCharactersCategoriesController;
use App\Http\Controllers\API\games\GamesWeaponsCategoriesController;
use App\Http\Controllers\API\games\GamesWeaponsController;
use App\Http\Controllers\API\games\GamesAccessoriesController;
use App\Http\Controllers\API\games\GamesItensController;
use App\Http\Controllers\API\games\GamesMagicsController;
use App\Http\Controllers\API\games\GamesArmorsCategoriesController;
use App\Http\Controllers\API\games\GamesFoldersController;
use App\Http\Controllers\API\games\GamesMagicsCategoriesController;
use App\Http\Controllers\API\games\GamesMagicsSkillsController;
use App\Http\Controllers\API\games\GamesSkillsController;
use App\Http\Controllers\API\games\GamesSkillsTypesController;
use App\Http\Controllers\API\games\GamesDynamicContentController;
use App\Http\Controllers\API\games\GamesConfigsController;
use App\Http\Controllers\API\games\GamesSummonsController;
use App\Http\Controllers\API\games\GamesElementsController;
use App\Http\Controllers\API\games\GamesEnemiesController;
use App\Http\Controllers\API\games\GamesSummonsSpecialSkillsController;
use App\Http\Controllers\API\games\GamesLocationsController;
use App\Http\Controllers\API\games\GamesStoresController;
use App\Http\Controllers\API\games\gamesLicensesController;
use App\Http\Controllers\API\games\gamesLicensesCategoriesController;
use App\Http\Controllers\API\games\GamesReviewsController;
use App\Http\Controllers\API\games\GamesReviewsExternosController;
use App\Http\Controllers\API\games\GamesReviewsSitesController;
use App\Http\Controllers\API\games\GamesPriceController;
use App\Http\Controllers\API\system\SystemController;
use App\Http\Controllers\API\system\SendListController;
use App\Http\Controllers\API\news\NewsController;
use App\Http\Controllers\API\news\NewsCategoriesController;
use App\Http\Controllers\API\TrophiesTypesController;
use App\Http\Controllers\API\TrophiesController;
use App\Http\Controllers\API\banners\BannersController;
use App\Http\Controllers\API\FormController;
use App\Http\Controllers\API\PollsController;
use App\Http\Controllers\API\ListagemController;
use App\Http\Controllers\API\ViewConsoleController;
use App\Http\Controllers\API\SearchConsoleController;
use App\Http\Controllers\API\integrations\IgdbController;
/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });
Route::match(['get', 'post'],'login', [UserController::class, 'login'])->name('login');
Route::post('register', [UserController::class, 'register']);
Route::get('validateToken', function () {
    return ['data' => 'Token is valid'];
})->middleware('auth:api', 'cors');
Route::get('miniatura/{id}/{width}/{height}', [GamesLibraryController::class, 'miniatura']);
Route::match(['get', 'post'],'integrations/igdb', [IgdbController::class, 'search']);
Route::get('updatePricing',[GamesController::class, 'updatePricing']);

Route::group(['middleware' => 'auth:api'], function(){

    Route::prefix('system')->group(function () {

        Route::get('menu', [SystemController::class, 'menu']);
        Route::get('menu/{menuAtual}', [SystemController::class, 'menu']);
        Route::post('menus', [SystemController::class, 'menus']);
        Route::post('formMenu', [SystemController::class, 'formMenu']);
        Route::post('formMenu/{id}', [SystemController::class, 'formMenu']);
        Route::post('formModulos', [SystemController::class, 'formModulos']);
        Route::post('formModulos/{id}', [SystemController::class, 'formModulos']);
        Route::post('modulos', [SystemController::class, 'modulesList']);
        Route::get('modules', [SystemController::class, 'modules']);
        Route::post('pages', [SystemController::class, 'pageList']);
        Route::get('pages/{module}/{menu}', [SystemController::class, 'pages']);
        Route::post('formMenuPages', [SystemController::class, 'formMenuPages']);
        Route::post('formMenuPages/{id}', [SystemController::class, 'formMenuPages']);
        Route::post('load_fields/{table}', [SystemController::class, 'loadFields']);
        Route::post('micropanels_list', [SystemController::class, 'micropanelsList']);
        Route::post('micropanels_form', [SystemController::class, 'micropanelsForm']);
        Route::post('micropanels_form/{id}', [SystemController::class, 'micropanelsForm']);
        Route::get('dashboard', [SystemController::class, 'dashboard']);
        Route::get('mentions/{categoria}/{query}', [SystemController::class, 'mentions']);
        Route::get('trophies/{query}', [SystemController::class, 'trophies']);
        Route::post('sendList',  [SendListController::class, 'add']);
        Route::post('sendList/add',  [SendListController::class, 'add']);
    });

    // Route::prefix('sendList')->group(function () {
    //     Route::post('',              [SendListController::class, 'index']);
    //     Route::post('form',          [SendListController::class, 'form']);
    //     Route::post('form/{id}',     [SendListController::class, 'form']);
    // });  

    Route::prefix('news')->group(function () {
        Route::post('',              [NewsController::class, 'index']);
        Route::post('form',          [NewsController::class, 'form']);
        Route::post('form/{id}',     [NewsController::class, 'form']);
        Route::post('library',       [NewsController::class, 'library']);
        Route::post('library/{id}',  [NewsController::class, 'library']);
        Route::delete('{id}/upload/{file}/{field}',        [FormController::class, 'deleteFiles']);
    });  

    Route::prefix('polls')->group(function () {
        Route::post('',              [PollsController::class, 'index']);
        Route::post('autocomplete',  [PollsController::class, 'getForAutocomplete']);
        Route::post('form',          [PollsController::class, 'form']);
        Route::post('form/{id}',     [PollsController::class, 'form']);
        Route::delete('{id}/upload/{file}/{field}', [FormController::class, 'deleteFiles']);
    });  

    
    Route::prefix('trophiesTypes')->group(function () {
        Route::post('',             [TrophiesTypesController::class, 'index']);
        Route::post('autocomplete', [TrophiesTypesController::class, 'getForAutocomplete']);
        Route::post('form',         [TrophiesTypesController::class, 'form']);
        Route::post('form/{id}',    [TrophiesTypesController::class, 'form']);
        Route::delete('{id}/upload/{file}/{field}',        [FormController::class, 'deleteFiles']);
    }); 
    
    Route::prefix('trophies')->group(function () {
        Route::post('',             [TrophiesController::class, 'index']);
        Route::post('autocomplete', [TrophiesController::class, 'getForAutocomplete']);
        Route::post('form',         [TrophiesController::class, 'form']);
        Route::post('form/{id}',    [TrophiesController::class, 'form']);
        Route::delete('{id}/upload/{file}/{field}',        [FormController::class, 'deleteFiles']);
    }); 
    
    Route::prefix('newsCategories')->group(function () {
        Route::post('',             [NewsCategoriesController::class, 'index']);
        Route::post('autocomplete', [NewsCategoriesController::class, 'getCategories']);
        Route::post('form',         [NewsCategoriesController::class, 'form']);
        Route::post('form/{id}',    [NewsCategoriesController::class, 'form']);
        Route::delete('{id}/upload/{file}/{field}',        [FormController::class, 'deleteFiles']);
    }); 

    Route::prefix('users')->group(function () {
        Route::get('{user}', [UserController::class, 'details']);
        Route::get('{user}/avatar', [UserController::class, 'avatar']);
        Route::post('form', [UserController::class, 'form']);
        Route::post('form/{id}', [UserController::class, 'form']);
        Route::post('list', [UserController::class, 'list']);
        Route::post('site', [UserController::class, 'listSite']);
        Route::delete('{id}/upload/{file}/{field}',        [FormController::class, 'deleteFiles']);
    });

    Route::prefix('banners')->group(function () {
        Route::post('',             [BannersController::class, 'index']);
        Route::post('autocomplete', [BannersController::class, 'getForAutocomplete']);
        Route::post('form',         [BannersController::class, 'form']);
        Route::post('form/{id}',    [BannersController::class, 'form']);
        Route::delete('{id}/upload/{file}/{field}',        [FormController::class, 'deleteFiles']);
    });        

    Route::prefix('games')->group(function () {
        Route::post('',             [GamesController::class, 'index']);
        Route::post('autocomplete', [GamesController::class, 'getForAutocomplete']);
        Route::post('form',         [GamesController::class, 'form']);
        Route::post('form/{id}',    [GamesController::class, 'form']);
        Route::delete('{id}/upload/{file}/{field}',        [FormController::class, 'deleteFiles']);
    });        

    Route::prefix('gamesStores')->group(function () {
        Route::post('',             [GamesStoresController::class, 'index']);
        Route::post('autocomplete', [GamesStoresController::class, 'getForAutocomplete']);
        Route::post('form',         [GamesStoresController::class, 'form']);
        Route::post('form/{id}',    [GamesStoresController::class, 'form']);
        Route::delete('{id}/upload/{file}/{field}',        [FormController::class, 'deleteFiles']);
    });        

    Route::prefix('gamesLicenses')->group(function () {
        Route::post('',             [GamesLicensesController::class, 'index']);
        Route::post('autocomplete', [GamesLicensesController::class, 'getForAutocomplete']);
        Route::post('autocomplete/{id}', [GamesLicensesController::class, 'getForAutocomplete']);
        Route::post('form',         [GamesLicensesController::class, 'form']);
        Route::post('form/{id}',    [GamesLicensesController::class, 'form']);
        Route::delete('{id}/upload/{file}/{field}',        [FormController::class, 'deleteFiles']);
    });        

    Route::prefix('gamesLicensesCategories')->group(function () {
        Route::post('',             [GamesLicensesCategoriesController::class, 'index']);
        Route::post('autocomplete', [GamesLicensesCategoriesController::class, 'getForAutocomplete']);
        Route::post('autocomplete/{id}', [GamesLicensesCategoriesController::class, 'getForAutocomplete']);
        Route::post('form',         [GamesLicensesCategoriesController::class, 'form']);
        Route::post('form/{id}',    [GamesLicensesCategoriesController::class, 'form']);
        Route::delete('{id}/upload/{file}/{field}',        [FormController::class, 'deleteFiles']);
    });        

    Route::prefix('gamesLibrary')->group(function () {
        Route::post('',             [GamesLibraryController::class, 'index']);
        Route::post('autocomplete', [GamesLibraryController::class, 'getGamesForAutocomplete']);
        Route::post('form',         [GamesLibraryController::class, 'form']);
        Route::post('form/{id}',    [GamesLibraryController::class, 'form']);
        Route::post('library/{id}/{galeria}', [GamesLibraryController::class, 'gameLibrary']);
        Route::delete('{id}/upload/{file}/{field}',        [FormController::class, 'deleteFiles']);
    });        

    Route::prefix('gamesGuidesChapters')->group(function () {
        Route::post('',             [GamesGuidesChaptersController::class, 'index']);
        Route::post('autocomplete', [GamesGuidesChaptersController::class, 'getForAutocomplete']);
        Route::post('form',         [GamesGuidesChaptersController::class, 'form']);
        Route::post('form/{id}',    [GamesGuidesChaptersController::class, 'form']);
        Route::delete('{id}/upload/{file}/{field}',        [FormController::class, 'deleteFiles']);
    });        

    Route::prefix('gamesCharactersRaces')->group(function () {
        Route::post('',             [GamesCharactersRacesController::class, 'index']);
        Route::post('autocomplete', [GamesCharactersRacesController::class, 'getForAutocomplete']);
        Route::post('form',         [GamesCharactersRacesController::class, 'form']);
        Route::post('form/{id}',    [GamesCharactersRacesController::class, 'form']);
        Route::delete('{id}/upload/{file}/{field}',        [FormController::class, 'deleteFiles']);
    });        

    Route::prefix('gamesSystemJobs')->group(function () {
        Route::post('',             [GamesSystemJobsController::class, 'index']);
        Route::post('autocomplete', [GamesSystemJobsController::class, 'getForAutocomplete']);
        Route::post('form',         [GamesSystemJobsController::class, 'form']);
        Route::post('form/{id}',    [GamesSystemJobsController::class, 'form']);
        Route::delete('{id}/upload/{file}/{field}',        [FormController::class, 'deleteFiles']);
    });        

    Route::prefix('gamesGuidesPages')->group(function () {
        Route::post('',             [GamesGuidesPagesController::class, 'index']);
        Route::post('autocomplete', [GamesGuidesPagesController::class, 'getForAutocomplete']);
        Route::post('form',         [GamesGuidesPagesController::class, 'form']);
        Route::post('form/{id}',    [GamesGuidesPagesController::class, 'form']);
        Route::delete('{id}/upload/{file}/{field}',        [FormController::class, 'deleteFiles']);
    });        

    Route::prefix('gamesCategories')->group(function () {
        Route::post('',             [GamesCategoriesController::class, 'index']);
        Route::post('autocomplete', [GamesCategoriesController::class, 'getCategories']);
        Route::post('form',         [GamesCategoriesController::class, 'form']);
        Route::post('form/{id}',    [GamesCategoriesController::class, 'form']);
        Route::delete('{id}/upload/{file}/{field}',        [FormController::class, 'deleteFiles']);
    });        

    Route::prefix('gamesArmors')->group(function () {
        Route::post('',             [GamesArmorsController::class, 'index']);
        Route::post('autocomplete', [GamesArmorsController::class, 'getForAutocomplete']);
        Route::post('autocomplete/{id}', [GamesArmorsController::class, 'getForAutocomplete']);
        Route::post('form',         [GamesArmorsController::class, 'form']);
        Route::post('form/{id}',    [GamesArmorsController::class, 'form']);
        Route::post('clone',        [GamesArmorsController::class, 'clone']);
        Route::delete('{id}/upload/{file}/{field}',        [FormController::class, 'deleteFiles']);
    });        

    Route::prefix('gamesAccessories')->group(function () {
        Route::post('',             [GamesAccessoriesController::class, 'index']);
        Route::post('autocomplete', [GamesAccessoriesController::class, 'getForAutocomplete']);
        Route::post('form',         [GamesAccessoriesController::class, 'form']);
        Route::post('form/{id}',    [GamesAccessoriesController::class, 'form']);
        Route::delete('{id}/upload/{file}/{field}',        [FormController::class, 'deleteFiles']);
    });        

    Route::prefix('gamesItens')->group(function () {
        Route::post('',             [GamesItensController::class, 'index']);
        Route::post('autocomplete', [GamesItensController::class, 'getForAutocomplete']);
        Route::post('autocomplete/{id}', [GamesItensController::class, 'getForAutocomplete']);
        Route::post('form',         [GamesItensController::class, 'form']);
        Route::post('form/{id}',    [GamesItensController::class, 'form']);
        Route::delete('{id}/upload/{file}/{field}',        [FormController::class, 'deleteFiles']);
    });        

    Route::prefix('gamesItensCategories')->group(function () {
        Route::post('',             [GamesItensCategoriesController::class, 'index']);
        Route::post('autocomplete', [GamesItensCategoriesController::class, 'getForAutocomplete']);
        Route::post('form',         [GamesItensCategoriesController::class, 'form']);
        Route::post('form/{id}',    [GamesItensCategoriesController::class, 'form']);
        Route::delete('{id}/upload/{file}/{field}',        [FormController::class, 'deleteFiles']);
    });        

    Route::prefix('gamesTypes')->group(function () {
        Route::post('',             [GamesTypesController::class, 'index']);
        Route::post('autocomplete', [GamesTypesController::class, 'getTypes']);
        Route::post('form',         [GamesTypesController::class, 'form']);
        Route::post('form/{id}',    [GamesTypesController::class, 'form']);
        Route::delete('{id}/upload/{file}/{field}',        [FormController::class, 'deleteFiles']);
    });        

    Route::prefix('gamesSeries')->group(function () {
        Route::post('',             [GamesSeriesController::class, 'index']);
        Route::post('autocomplete', [GamesSeriesController::class, 'getSeries']);
        Route::post('form',         [GamesSeriesController::class, 'form']);
        Route::post('form/{id}',    [GamesSeriesController::class, 'form']);
        Route::delete('{id}/upload/{file}/{field}',        [FormController::class, 'deleteFiles']);
    });        

    Route::prefix('gamesCompanies')->group(function () {
        Route::post('',             [GamesCompaniesController::class, 'index']);
        Route::post('autocomplete', [GamesCompaniesController::class, 'getCompanies']);
        Route::post('form',         [GamesCompaniesController::class, 'form']);
        Route::post('form/{id}',    [GamesCompaniesController::class, 'form']);
        Route::delete('{id}/upload/{file}/{field}',        [FormController::class, 'deleteFiles']);
    });        

    Route::prefix('gamesStatus')->group(function () {
        Route::post('',             [GamesStatusController::class, 'index']);
        Route::post('autocomplete', [GamesStatusController::class, 'getStatus']);
        Route::post('form',         [GamesStatusController::class, 'form']);
        Route::post('form/{id}',    [GamesStatusController::class, 'form']);
        Route::delete('{id}/upload/{file}/{field}',        [FormController::class, 'deleteFiles']);
    });        

    Route::prefix('gamesConsoles')->group(function () {
        Route::post('',             [GamesConsolesController::class, 'index']);
        Route::post('autocomplete', [GamesConsolesController::class, 'getConsoles']);
        Route::post('form',         [GamesConsolesController::class, 'form']);
        Route::post('form/{id}',    [GamesConsolesController::class, 'form']);
        Route::delete('{id}/upload/{file}/{field}',        [FormController::class, 'deleteFiles']);
    });        

    Route::prefix('gamesRegions')->group(function () {
        Route::post('',             [GamesRegionsController::class, 'index']);
        Route::post('autocomplete', [GamesRegionsController::class, 'getRegions']);
        Route::post('form',         [GamesRegionsController::class, 'form']);
        Route::post('form/{id}',    [GamesRegionsController::class, 'form']);
        Route::delete('{id}/upload/{file}/{field}',        [FormController::class, 'deleteFiles']);
    });        

    Route::prefix('gamesCharacters')->group(function () {
        Route::post('',             [GamesCharactersController::class, 'index']);
        Route::post('autocomplete', [GamesCharactersController::class, 'getForAutocomplete']);
        Route::post('form',         [GamesCharactersController::class, 'form']);
        Route::post('form/{id}',    [GamesCharactersController::class, 'form']);
        Route::delete('{id}/upload/{file}/{field}',        [FormController::class, 'deleteFiles']);
    });        

    Route::prefix('gamesCharactersJobs')->group(function () {
        Route::post('',             [GamesCharactersJobsController::class, 'index']);
        Route::post('autocomplete', [GamesCharactersJobsController::class, 'getForAutocomplete']);
        Route::post('form',         [GamesCharactersJobsController::class, 'form']);
        Route::post('form/{id}',    [GamesCharactersJobsController::class, 'form']);
        Route::delete('{id}/upload/{file}/{field}',        [FormController::class, 'deleteFiles']);
    });        

    Route::prefix('gamesCharactersCategories')->group(function () {
        Route::post('',             [GamesCharactersCategoriesController::class, 'index']);
        Route::post('autocomplete', [GamesCharactersCategoriesController::class, 'getForAutocomplete']);
        Route::post('form',         [GamesCharactersCategoriesController::class, 'form']);
        Route::post('form/{id}',    [GamesCharactersCategoriesController::class, 'form']);
        Route::delete('{id}/upload/{file}/{field}',        [FormController::class, 'deleteFiles']);
    });        

    Route::prefix('gamesWeaponsCategories')->group(function () {
        Route::post('',             [GamesWeaponsCategoriesController::class, 'index']);
        Route::post('autocomplete', [GamesWeaponsCategoriesController::class, 'getForAutocomplete']);
        Route::post('form',         [GamesWeaponsCategoriesController::class, 'form']);
        Route::post('form/{id}',    [GamesWeaponsCategoriesController::class, 'form']);
        Route::delete('{id}/upload/{file}/{field}',        [FormController::class, 'deleteFiles']);
    });        

    Route::prefix('gamesWeapons')->group(function () {
        Route::post('',             [GamesWeaponsController::class, 'index']);
        Route::post('autocomplete', [GamesWeaponsController::class, 'getForAutocomplete']);
        Route::post('autocomplete/{id}', [GamesWeaponsController::class, 'getForAutocomplete']);
        Route::post('form',         [GamesWeaponsController::class, 'form']);
        Route::post('form/{id}',    [GamesWeaponsController::class, 'form']);
        Route::delete('{id}/upload/{file}/{field}',        [FormController::class, 'deleteFiles']);
    });        

    Route::prefix('gamesAccessories')->group(function () {
        Route::post('',             [GamesAccessoriesController::class, 'index']);
        Route::post('autocomplete', [GamesAccessoriesController::class, 'getForAutocomplete']);
        Route::post('autocomplete/{id}', [GamesAccessoriesController::class, 'getForAutocomplete']);
        Route::post('form',         [GamesAccessoriesController::class, 'form']);
        Route::post('form/{id}',    [GamesAccessoriesController::class, 'form']);
        Route::delete('{id}/upload/{file}/{field}',        [FormController::class, 'deleteFiles']);
    });        

    Route::prefix('gamesFolders')->group(function () {
        Route::post('',             [GamesFoldersController::class, 'index']);
        Route::post('autocomplete', [GamesFoldersController::class, 'getForAutocomplete']);
        Route::post('form',         [GamesFoldersController::class, 'form']);
        Route::post('form/{id}',    [GamesFoldersController::class, 'form']);
        Route::delete('{id}/upload/{file}/{field}',        [FormController::class, 'deleteFiles']);
    });        

    Route::prefix('gamesArmorsCategories')->group(function () {
        Route::post('',             [GamesArmorsCategoriesController::class, 'index']);
        Route::post('autocomplete', [GamesArmorsCategoriesController::class, 'getForAutocomplete']);
        Route::post('form',         [GamesArmorsCategoriesController::class, 'form']);
        Route::post('form/{id}',    [GamesArmorsCategoriesController::class, 'form']);
        Route::delete('{id}/upload/{file}/{field}',        [FormController::class, 'deleteFiles']);
    });        

    Route::prefix('gamesItens')->group(function () {
        Route::post('',             [GamesItensController::class, 'index']);
        Route::post('autocomplete', [GamesItensController::class, 'getForAutocomplete']);
        Route::post('form',         [GamesItensController::class, 'form']);
        Route::post('form/{id}',    [GamesItensController::class, 'form']);
        Route::delete('{id}/upload/{file}/{field}',        [FormController::class, 'deleteFiles']);
    });        

    Route::prefix('gamesMagics')->group(function () {
        Route::post('',             [GamesMagicsController::class, 'index']);
        Route::post('autocomplete', [GamesMagicsController::class, 'getForAutocomplete']);
        Route::post('form',         [GamesMagicsController::class, 'form']);
        Route::post('form/{id}',    [GamesMagicsController::class, 'form']);
        Route::delete('{id}/upload/{file}/{field}',        [FormController::class, 'deleteFiles']);
    });        

    Route::prefix('gamesMagicsCategories')->group(function () {
        Route::post('',             [GamesMagicsCategoriesController::class, 'index']);
        Route::post('autocomplete', [GamesMagicsCategoriesController::class, 'getForAutocomplete']);
        Route::post('form',         [GamesMagicsCategoriesController::class, 'form']);
        Route::post('form/{id}',    [GamesMagicsCategoriesController::class, 'form']);
        Route::delete('{id}/upload/{file}/{field}',        [FormController::class, 'deleteFiles']);
    });        

    Route::prefix('gamesMagicsSkills')->group(function () {
        Route::post('',             [GamesMagicsSkillsController::class, 'index']);
        Route::post('autocomplete', [GamesMagicsSkillsController::class, 'getForAutocomplete']);
        Route::post('form',         [GamesMagicsSkillsController::class, 'form']);
        Route::post('form/{id}',    [GamesMagicsSkillsController::class, 'form']);
        Route::delete('{id}/upload/{file}/{field}',        [FormController::class, 'deleteFiles']);
    });        

    Route::prefix('gamesSkills')->group(function () {
        Route::post('',             [GamesSkillsController::class, 'index']);
        Route::post('autocomplete', [GamesSkillsController::class, 'getForAutocomplete']);
        Route::post('form',         [GamesSkillsController::class, 'form']);
        Route::post('form/{id}',    [GamesSkillsController::class, 'form']);
        Route::delete('{id}/upload/{file}/{field}',        [FormController::class, 'deleteFiles']);
    });        

    Route::prefix('gamesSkillsTypes')->group(function () {
        Route::post('',             [GamesSkillsTypesController::class, 'index']);
        Route::post('autocomplete', [GamesSkillsTypesController::class, 'getForAutocomplete']);
        Route::post('form',         [GamesSkillsTypesController::class, 'form']);
        Route::post('form/{id}',    [GamesSkillsTypesController::class, 'form']);
        Route::delete('{id}/upload/{file}/{field}',        [FormController::class, 'deleteFiles']);
    });        

    Route::prefix('gamesDynamicContent')->group(function () {
        Route::post('',             [GamesDynamicContentController::class, 'index']);
        Route::post('autocomplete', [GamesDynamicContentController::class, 'getForAutocomplete']);
        Route::post('form',         [GamesDynamicContentController::class, 'form']);
        Route::post('form/{id}',    [GamesDynamicContentController::class, 'form']);
        Route::delete('{id}/upload/{file}/{field}',        [FormController::class, 'deleteFiles']);
    });        

    Route::prefix('gamesConfigs')->group(function () {
        Route::post('',             [GamesConfigsController::class, 'index']);
        Route::post('autocomplete', [GamesConfigsController::class, 'getForAutocomplete']);
        Route::post('form',         [GamesConfigsController::class, 'form']);
        Route::post('form/{id}',    [GamesConfigsController::class, 'form']);
        Route::delete('{id}/upload/{file}/{field}',        [FormController::class, 'deleteFiles']);
    });        

    Route::prefix('gamesSummonsSpecialSkills')->group(function () {
        Route::post('',             [GamesSummonsSpecialSkillsController::class, 'index']);
        Route::post('autocomplete', [GamesSummonsSpecialSkillsController::class, 'getForAutocomplete']);
        Route::post('form',         [GamesSummonsSpecialSkillsController::class, 'form']);
        Route::post('form/{id}',    [GamesSummonsSpecialSkillsController::class, 'form']);
        Route::delete('{id}/upload/{file}/{field}',        [FormController::class, 'deleteFiles']);
    });        

    Route::prefix('gamesSummons')->group(function () {
        Route::post('',             [GamesSummonsController::class, 'index']);
        Route::post('autocomplete', [GamesSummonsController::class, 'getForAutocomplete']);
        Route::post('form',         [GamesSummonsController::class, 'form']);
        Route::post('form/{id}',    [GamesSummonsController::class, 'form']);
        Route::post('specialSkills/',    [GamesSummonsSpecialSkillsController::class, 'form']);
        Route::post('specialSkills/{id}',    [GamesSummonsSpecialSkillsController::class, 'form']);
        Route::delete('{id}/upload/{file}/{field}',        [FormController::class, 'deleteFiles']);
    });        

    Route::prefix('gamesElements')->group(function () {
        Route::post('',             [GamesElementsController::class, 'index']);
        Route::post('autocomplete', [GamesElementsController::class, 'getForAutocomplete']);
        Route::post('form',         [GamesElementsController::class, 'form']);
        Route::post('form/{id}',    [GamesElementsController::class, 'form']);
        Route::delete('{id}/upload/{file}/{field}',        [FormController::class, 'deleteFiles']);
    });        

    Route::prefix('gamesEnemies')->group(function () {
        Route::post('',             [GamesEnemiesController::class, 'index']);
        Route::post('autocomplete', [GamesEnemiesController::class, 'getForAutocomplete']);
        Route::post('form',         [GamesEnemiesController::class, 'form']);
        Route::post('form/{id}',    [GamesEnemiesController::class, 'form']);
        Route::delete('{id}/upload/{file}/{field}',        [FormController::class, 'deleteFiles']);
    });        

    Route::prefix('gamesLocations')->group(function () {
        Route::post('',             [GamesLocationsController::class, 'index']);
        Route::post('autocomplete', [GamesLocationsController::class, 'autocomplete']);
        Route::post('autocomplete/{id}', [GamesLocationsController::class, 'autocomplete']);
        Route::post('form',         [GamesLocationsController::class, 'form']);
        Route::post('form/{id}',    [GamesLocationsController::class, 'form']);
        Route::delete('{id}/upload/{file}/{field}',        [FormController::class, 'deleteFiles']);
    });        

    Route::prefix('gamesReviews')->group(function () {
        Route::post('',             [GamesReviewsController::class, 'index']);
        Route::post('autocomplete', [GamesReviewsController::class, 'getRegions']);
        Route::post('form',         [GamesReviewsController::class, 'form']);
        Route::post('form/{id}',    [GamesReviewsController::class, 'form']);
        Route::delete('{id}/upload/{file}/{field}',        [FormController::class, 'deleteFiles']);
    });        

    Route::prefix('gamesReviewsExternos')->group(function () {
        Route::post('',             [GamesReviewsExternosController::class, 'index']);
        Route::post('autocomplete', [GamesReviewsExternosController::class, 'getRegions']);
        Route::post('form',         [GamesReviewsExternosController::class, 'form']);
        Route::post('form/{id}',    [GamesReviewsExternosController::class, 'form']);
        Route::delete('{id}/upload/{file}/{field}',        [FormController::class, 'deleteFiles']);
    });        

    Route::prefix('gamesReviewsSites')->group(function () {
        Route::post('',             [GamesReviewsSitesController::class, 'index']);
        Route::post('autocomplete', [GamesReviewsSitesController::class, 'getRegions']);
        Route::post('form',         [GamesReviewsSitesController::class, 'form']);
        Route::post('form/{id}',    [GamesReviewsSitesController::class, 'form']);
        Route::delete('{id}/upload/{file}/{field}',        [FormController::class, 'deleteFiles']);
    });        

    Route::prefix('gamesPriceList')->group(function () {
        Route::post('',             [GamesPriceController::class, 'index']);
        Route::post('form',         [GamesPriceController::class, 'form']);
        Route::post('form/{id}',    [GamesPriceController::class, 'form']);
        Route::delete('{id}/upload/{file}/{field}',        [FormController::class, 'deleteFiles']);
    });        

    Route::get('logout', [UserController::class, 'logout']);

    Route::post('fieldEdit',         [FormController::class, 'fieldEdit']);

    Route::post('searchConsole',            [SearchConsoleController::class, 'index']);
    Route::post('viewConsole',            [ViewConsoleController::class, 'index']);

    Route::post('uploadWithPath/{folderId}', [FormController::class, 'uploadWithPath']);
    Route::post('upload',            [FormController::class, 'upload']);
    Route::delete('upload/{id}',     [FormController::class, 'fileDelete']);
    Route::get('upload',             [FormController::class, 'getFiles']);
    Route::get('upload/list',        [FormController::class, 'getLastUploads']);

    Route::get('getFile/{id}', [FormController::class, 'getFile']);
    Route::get('getFileData/{id}', [FormController::class, 'getFileData']);
    Route::post('cropper', [FormController::class, 'cropper']);

    Route::post('form/save/{module}/{menu}',      [FormController::class, 'saveOld']);
    Route::post('form/save/{module}/{menu}/{id}', [FormController::class, 'saveOld']);
    Route::post('form/save2/{module}/{menu}',      [FormController::class, 'save']);
    Route::post('form/save2/{module}/{menu}/{id}', [FormController::class, 'save']);
    Route::post('form/micropanel/{table}',        [FormController::class, 'micropanelForm']);
    Route::post('form/micropanel/{table}/save',   [FormController::class, 'micropanelFormSave']);
    Route::post('form/images/save',               [FormController::class, 'imageInfoSave']);
    Route::post('form/{module}/{menu}',           [FormController::class, 'form']);
    Route::post('form/{module}/{menu}/{id}',      [FormController::class, 'form']);
    Route::get('form/getNextOrder/{table}/{fk}/{fkValue}',      [FormController::class, 'getNextOrder']);

    Route::delete('delete/image/{id}',           [GamesLibraryController::class, 'delete']);
    Route::post('deleteMany/images/',              [GamesLibraryController::class, 'deleteMany']);
    Route::delete('delete/{modulo}/{menu}/{id}', [ListagemController::class, 'delete']);
    Route::delete('delete/{modulo}/{menu}',      [ListagemController::class, 'delete']);

    // Route::get('logout', function (Request $request) {

    // });
});