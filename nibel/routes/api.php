<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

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

// Route::middleware('auth:api')->get('/user', function (Request $request) {
//     return $request->user();
// });

Route::match(['get', 'post'],'login', 'API\user\UserController@login')->name('login');
Route::post('register', 'API\user\UserController@register');
Route::get('validateToken', 'API\user\UserController@validateToken')->middleware(['auth:api', 'cors']);
Route::get('miniatura/{id}/{width}/{height}', 'API\games\GamesLibraryController@miniatura');
Route::group(['middleware' => 'auth:api'], function(){

    Route::prefix('system')->group(function () {

        Route::get('menu', 'API\system\SystemController@menu');
        Route::get('menu/{menuAtual}', 'API\system\SystemController@menu');
        Route::post('menus', 'API\system\SystemController@menus');
        Route::post('formMenu', 'API\system\SystemController@formMenu');
        Route::post('formMenu/{id}', 'API\system\SystemController@formMenu');
        Route::post('formModulos', 'API\system\SystemController@formModulos');
        Route::post('formModulos/{id}', 'API\system\SystemController@formModulos');
        Route::post('modulos', 'API\system\SystemController@modulesList');
        Route::get('modules', 'API\system\SystemController@modules');
        Route::post('pages', 'API\system\SystemController@pageList');
        Route::get('pages/{module}/{menu}', 'API\system\SystemController@pages');
        Route::post('formMenuPages', 'API\system\SystemController@formMenuPages');
        Route::post('formMenuPages/{id}', 'API\system\SystemController@formMenuPages');
        Route::post('load_fields/{table}', 'API\system\SystemController@loadFields');
        Route::post('micropanels_list', 'API\system\SystemController@micropanelsList');
        Route::post('micropanels_form', 'API\system\SystemController@micropanelsForm');
        Route::post('micropanels_form/{id}', 'API\system\SystemController@micropanelsForm');
        Route::get('dashboard', 'API\system\SystemController@dashboard');
        Route::get('mentions/{query}', 'API\system\SystemController@mentions');
        Route::get('trophies/{query}', 'API\system\SystemController@trophies');

    });

    Route::prefix('news')->group(function () {
        Route::post('',              'API\news\NewsController@index');
        Route::post('form',          'API\news\NewsController@form');
        Route::post('form/{id}',     'API\news\NewsController@form');
        Route::post('library',       'API\news\NewsController@library');
        Route::post('library/{id}',  'API\news\NewsController@library');
    });  

    
    Route::prefix('trophiesTypes')->group(function () {
        Route::post('',             'API\TrophiesTypesController@index');
        Route::post('autocomplete', 'API\TrophiesTypesController@getForAutocomplete');
        Route::post('form',         'API\TrophiesTypesController@form');
        Route::post('form/{id}',    'API\TrophiesTypesController@form');
    }); 
    
    Route::prefix('trophies')->group(function () {
        Route::post('',             'API\TrophiesController@index');
        Route::post('autocomplete', 'API\TrophiesController@getForAutocomplete');
        Route::post('form',         'API\TrophiesController@form');
        Route::post('form/{id}',    'API\TrophiesController@form');
    }); 
    
    Route::prefix('newsCategories')->group(function () {
        Route::post('',             'API\news\NewsCategoriesController@index');
        Route::post('autocomplete', 'API\news\NewsCategoriesController@getCategories');
        Route::post('form',         'API\news\NewsCategoriesController@form');
        Route::post('form/{id}',    'API\news\NewsCategoriesController@form');
    }); 

    Route::prefix('users')->group(function () {
        Route::get('{user}', 'API\user\UserController@details');
        Route::get('{user}/avatar', 'API\user\UserController@avatar');
        Route::post('form', 'API\user\UserController@form');
        Route::post('form/{id}', 'API\user\UserController@form');
        Route::post('list', 'API\user\UserController@list');
    });

    Route::prefix('banners')->group(function () {
        Route::post('',             'API\banners\BannersController@index');
        Route::post('autocomplete', 'API\banners\BannersController@getForAutocomplete');
        Route::post('form',         'API\banners\BannersController@form');
        Route::post('form/{id}',    'API\banners\BannersController@form');
    });        

    Route::prefix('games')->group(function () {
        Route::post('',             'API\games\GamesController@index');
        Route::post('autocomplete', 'API\games\GamesController@getForAutocomplete');
        Route::post('form',         'API\games\GamesController@form');
        Route::post('form/{id}',    'API\games\GamesController@form');
    });        

    Route::prefix('gamesLibrary')->group(function () {
        Route::post('',             'API\games\GamesLibraryController@index');
        Route::post('autocomplete', 'API\games\GamesLibraryController@getGamesForAutocomplete');
        Route::post('form',         'API\games\GamesLibraryController@form');
        Route::post('form/{id}',    'API\games\GamesLibraryController@form');
        Route::post('library/{id}/{galeria}', 'API\games\GamesLibraryController@gameLibrary');
    });        

    Route::prefix('gamesGuidesChapters')->group(function () {
        Route::post('',             'API\games\GamesGuidesChaptersController@index');
        Route::post('autocomplete', 'API\games\GamesGuidesChaptersController@getForAutocomplete');
        Route::post('form',         'API\games\GamesGuidesChaptersController@form');
        Route::post('form/{id}',    'API\games\GamesGuidesChaptersController@form');
    });        

    Route::prefix('gamesCharactersRaces')->group(function () {
        Route::post('',             'API\games\GamesCharactersRacesController@index');
        Route::post('autocomplete', 'API\games\GamesCharactersRacesController@getForAutocomplete');
        Route::post('form',         'API\games\GamesCharactersRacesController@form');
        Route::post('form/{id}',    'API\games\GamesCharactersRacesController@form');
    });        

    Route::prefix('gamesSystemJobs')->group(function () {
        Route::post('',             'API\games\GamesSystemJobsController@index');
        Route::post('autocomplete', 'API\games\GamesSystemJobsController@getForAutocomplete');
        Route::post('form',         'API\games\GamesSystemJobsController@form');
        Route::post('form/{id}',    'API\games\GamesSystemJobsController@form');
    });        

    Route::prefix('gamesGuidesPages')->group(function () {
        Route::post('',             'API\games\GamesGuidesPagesController@index');
        Route::post('autocomplete', 'API\games\GamesGuidesPagesController@getForAutocomplete');
        Route::post('form',         'API\games\GamesGuidesPagesController@form');
        Route::post('form/{id}',    'API\games\GamesGuidesPagesController@form');
    });        

    Route::prefix('gamesCategories')->group(function () {
        Route::post('',             'API\games\GamesCategoriesController@index');
        Route::post('autocomplete', 'API\games\GamesCategoriesController@getCategories');
        Route::post('form',         'API\games\GamesCategoriesController@form');
        Route::post('form/{id}',    'API\games\GamesCategoriesController@form');
    });        

    Route::prefix('gamesArmors')->group(function () {
        Route::post('',             'API\games\GamesArmorsController@index');
        Route::post('autocomplete', 'API\games\GamesArmorsController@getForAutocomplete');
        Route::post('form',         'API\games\GamesArmorsController@form');
        Route::post('form/{id}',    'API\games\GamesArmorsController@form');
    });        

    Route::prefix('gamesAccessories')->group(function () {
        Route::post('',             'API\games\GamesAccessoriesController@index');
        Route::post('autocomplete', 'API\games\GamesAccessoriesController@getForAutocomplete');
        Route::post('form',         'API\games\GamesAccessoriesController@form');
        Route::post('form/{id}',    'API\games\GamesAccessoriesController@form');
    });        

    Route::prefix('gamesItens')->group(function () {
        Route::post('',             'API\games\GamesItensController@index');
        Route::post('autocomplete', 'API\games\GamesItensController@getForAutocomplete');
        Route::post('form',         'API\games\GamesItensController@form');
        Route::post('form/{id}',    'API\games\GamesItensController@form');
    });        

    Route::prefix('gamesItensCategories')->group(function () {
        Route::post('',             'API\games\GamesItensCategoriesController@index');
        Route::post('autocomplete', 'API\games\GamesItensCategoriesController@getForAutocomplete');
        Route::post('form',         'API\games\GamesItensCategoriesController@form');
        Route::post('form/{id}',    'API\games\GamesItensCategoriesController@form');
    });        

    Route::prefix('gamesTypes')->group(function () {
        Route::post('',             'API\games\GamesTypesController@index');
        Route::post('autocomplete', 'API\games\GamesTypesController@getTypes');
        Route::post('form',         'API\games\GamesTypesController@form');
        Route::post('form/{id}',    'API\games\GamesTypesController@form');
    });        

    Route::prefix('gamesSeries')->group(function () {
        Route::post('',             'API\games\GamesSeriesController@index');
        Route::post('autocomplete', 'API\games\GamesSeriesController@getSeries');
        Route::post('form',         'API\games\GamesSeriesController@form');
        Route::post('form/{id}',    'API\games\GamesSeriesController@form');
    });        

    Route::prefix('gamesCompanies')->group(function () {
        Route::post('',             'API\games\GamesCompaniesController@index');
        Route::post('autocomplete', 'API\games\GamesCompaniesController@getCompanies');
        Route::post('form',         'API\games\GamesCompaniesController@form');
        Route::post('form/{id}',    'API\games\GamesCompaniesController@form');
    });        

    Route::prefix('gamesStatus')->group(function () {
        Route::post('',             'API\games\GamesStatusController@index');
        Route::post('autocomplete', 'API\games\GamesStatusController@getStatus');
        Route::post('form',         'API\games\GamesStatusController@form');
        Route::post('form/{id}',    'API\games\GamesStatusController@form');
    });        

    Route::prefix('gamesConsoles')->group(function () {
        Route::post('',             'API\games\GamesConsolesController@index');
        Route::post('autocomplete', 'API\games\GamesConsolesController@getConsoles');
        Route::post('form',         'API\games\GamesConsolesController@form');
        Route::post('form/{id}',    'API\games\GamesConsolesController@form');
    });        

    Route::prefix('gamesRegions')->group(function () {
        Route::post('',             'API\games\GamesRegionsController@index');
        Route::post('autocomplete', 'API\games\GamesRegionsController@getRegions');
        Route::post('form',         'API\games\GamesRegionsController@form');
        Route::post('form/{id}',    'API\games\GamesRegionsController@form');
    });        

    Route::prefix('gamesCharacters')->group(function () {
        Route::post('',             'API\games\GamesCharactersController@index');
        Route::post('autocomplete', 'API\games\GamesCharactersController@getForAutocomplete');
        Route::post('form',         'API\games\GamesCharactersController@form');
        Route::post('form/{id}',    'API\games\GamesCharactersController@form');
    });        

    Route::prefix('gamesCharactersJobs')->group(function () {
        Route::post('',             'API\games\GamesCharactersJobsController@index');
        Route::post('autocomplete', 'API\games\GamesCharactersJobsController@getForAutocomplete');
        Route::post('form',         'API\games\GamesCharactersJobsController@form');
        Route::post('form/{id}',    'API\games\GamesCharactersJobsController@form');
    });        

    Route::prefix('gamesCharactersCategories')->group(function () {
        Route::post('',             'API\games\GamesCharactersCategoriesController@index');
        Route::post('autocomplete', 'API\games\GamesCharactersCategoriesController@getForAutocomplete');
        Route::post('form',         'API\games\GamesCharactersCategoriesController@form');
        Route::post('form/{id}',    'API\games\GamesCharactersCategoriesController@form');
    });        

    Route::prefix('gamesWeaponsCategories')->group(function () {
        Route::post('',             'API\games\GamesWeaponsCategoriesController@index');
        Route::post('autocomplete', 'API\games\GamesWeaponsCategoriesController@getForAutocomplete');
        Route::post('form',         'API\games\GamesWeaponsCategoriesController@form');
        Route::post('form/{id}',    'API\games\GamesWeaponsCategoriesController@form');
    });        

    Route::prefix('gamesWeapons')->group(function () {
        Route::post('',             'API\games\GamesWeaponsController@index');
        Route::post('autocomplete', 'API\games\GamesWeaponsController@getForAutocomplete');
        Route::post('form',         'API\games\GamesWeaponsController@form');
        Route::post('form/{id}',    'API\games\GamesWeaponsController@form');
    });        

    Route::prefix('gamesAccessories')->group(function () {
        Route::post('',             'API\games\GamesAccessoriesController@index');
        Route::post('autocomplete', 'API\games\GamesAccessoriesController@getForAutocomplete');
        Route::post('form',         'API\games\GamesAccessoriesController@form');
        Route::post('form/{id}',    'API\games\GamesAccessoriesController@form');
    });        

    Route::prefix('gamesFolders')->group(function () {
        Route::post('',             'API\games\GamesFoldersController@index');
        Route::post('autocomplete', 'API\games\GamesFoldersController@getForAutocomplete');
        Route::post('form',         'API\games\GamesFoldersController@form');
        Route::post('form/{id}',    'API\games\GamesFoldersController@form');
    });        

    Route::prefix('gamesArmors')->group(function () {
        Route::post('',             'API\games\GamesArmorsController@index');
        Route::post('autocomplete', 'API\games\GamesArmorsController@getForAutocomplete');
        Route::post('form',         'API\games\GamesArmorsController@form');
        Route::post('form/{id}',    'API\games\GamesArmorsController@form');
    });        

    Route::prefix('gamesArmorsCategories')->group(function () {
        Route::post('',             'API\games\GamesArmorsCategoriesController@index');
        Route::post('autocomplete', 'API\games\GamesArmorsCategoriesController@getForAutocomplete');
        Route::post('form',         'API\games\GamesArmorsCategoriesController@form');
        Route::post('form/{id}',    'API\games\GamesArmorsCategoriesController@form');
    });        

    Route::prefix('gamesItens')->group(function () {
        Route::post('',             'API\games\GamesItensController@index');
        Route::post('autocomplete', 'API\games\GamesItensController@getForAutocomplete');
        Route::post('form',         'API\games\GamesItensController@form');
        Route::post('form/{id}',    'API\games\GamesItensController@form');
    });        

    Route::prefix('gamesMagics')->group(function () {
        Route::post('',             'API\games\GamesMagicsController@index');
        Route::post('autocomplete', 'API\games\GamesMagicsController@getForAutocomplete');
        Route::post('form',         'API\games\GamesMagicsController@form');
        Route::post('form/{id}',    'API\games\GamesMagicsController@form');
    });        

    Route::prefix('gamesMagicsCategories')->group(function () {
        Route::post('',             'API\games\GamesMagicsCategoriesController@index');
        Route::post('autocomplete', 'API\games\GamesMagicsCategoriesController@getForAutocomplete');
        Route::post('form',         'API\games\GamesMagicsCategoriesController@form');
        Route::post('form/{id}',    'API\games\GamesMagicsCategoriesController@form');
    });        

    Route::prefix('gamesMagicsSkills')->group(function () {
        Route::post('',             'API\games\GamesMagicsSkillsController@index');
        Route::post('autocomplete', 'API\games\GamesMagicsSkillsController@getForAutocomplete');
        Route::post('form',         'API\games\GamesMagicsSkillsController@form');
        Route::post('form/{id}',    'API\games\GamesMagicsSkillsController@form');
    });        

    Route::prefix('gamesSkills')->group(function () {
        Route::post('',             'API\games\GamesSkillsController@index');
        Route::post('autocomplete', 'API\games\GamesSkillsController@getForAutocomplete');
        Route::post('form',         'API\games\GamesSkillsController@form');
        Route::post('form/{id}',    'API\games\GamesSkillsController@form');
    });        

    Route::prefix('gamesSkillsTypes')->group(function () {
        Route::post('',             'API\games\GamesSkillsTypesController@index');
        Route::post('autocomplete', 'API\games\GamesSkillsTypesController@getForAutocomplete');
        Route::post('form',         'API\games\GamesSkillsTypesController@form');
        Route::post('form/{id}',    'API\games\GamesSkillsTypesController@form');
    });        

    Route::prefix('gamesDynamicContent')->group(function () {
        Route::post('',             'API\games\GamesDynamicContentController@index');
        Route::post('autocomplete', 'API\games\GamesDynamicContentController@getForAutocomplete');
        Route::post('form',         'API\games\GamesDynamicContentController@form');
        Route::post('form/{id}',    'API\games\GamesDynamicContentController@form');
    });        

    Route::prefix('gamesConfigs')->group(function () {
        Route::post('',             'API\games\GamesConfigsController@index');
        Route::post('autocomplete', 'API\games\GamesConfigsController@getForAutocomplete');
        Route::post('form',         'API\games\GamesConfigsController@form');
        Route::post('form/{id}',    'API\games\GamesConfigsController@form');
    });        

    Route::prefix('gamesSummons')->group(function () {
        Route::post('',             'API\games\GamesSummonsController@index');
        Route::post('autocomplete', 'API\games\GamesSummonsController@getForAutocomplete');
        Route::post('form',         'API\games\GamesSummonsController@form');
        Route::post('form/{id}',    'API\games\GamesSummonsController@form');
    });        

    Route::prefix('gamesElements')->group(function () {
        Route::post('',             'API\games\GamesElementsController@index');
        Route::post('autocomplete', 'API\games\GamesElementsController@getForAutocomplete');
        Route::post('form',         'API\games\GamesElementsController@form');
        Route::post('form/{id}',    'API\games\GamesElementsController@form');
    });        

    Route::prefix('gamesEnemies')->group(function () {
        Route::post('',             'API\games\GamesEnemiesController@index');
        Route::post('autocomplete', 'API\games\GamesEnemiesController@getForAutocomplete');
        Route::post('form',         'API\games\GamesEnemiesController@form');
        Route::post('form/{id}',    'API\games\GamesEnemiesController@form');
    });        

    Route::prefix('gamesLocations')->group(function () {
        Route::post('',             'API\games\GamesLocationsController@index');
        Route::post('autocomplete', 'API\games\GamesLocationsController@autocomplete');
        Route::post('autocomplete/{id}', 'API\games\GamesLocationsController@autocomplete');
        Route::post('form',         'API\games\GamesLocationsController@form');
        Route::post('form/{id}',    'API\games\GamesLocationsController@form');
    });        

    Route::prefix('gamesReviews')->group(function () {
        Route::post('',             'API\games\GamesReviewsController@index');
        Route::post('autocomplete', 'API\games\GamesReviewsController@getRegions');
        Route::post('form',         'API\games\GamesReviewsController@form');
        Route::post('form/{id}',    'API\games\GamesReviewsController@form');
    });        

    Route::prefix('gamesReviewsExternos')->group(function () {
        Route::post('',             'API\games\GamesReviewsExternosController@index');
        Route::post('autocomplete', 'API\games\GamesReviewsExternosController@getRegions');
        Route::post('form',         'API\games\GamesReviewsExternosController@form');
        Route::post('form/{id}',    'API\games\GamesReviewsExternosController@form');
    });        

    Route::prefix('gamesReviewsSites')->group(function () {
        Route::post('',             'API\games\GamesReviewsSitesController@index');
        Route::post('autocomplete', 'API\games\GamesReviewsSitesController@getRegions');
        Route::post('form',         'API\games\GamesReviewsSitesController@form');
        Route::post('form/{id}',    'API\games\GamesReviewsSitesController@form');
    });        

    Route::prefix('gamesPriceList')->group(function () {
        Route::post('',             'API\games\GamesPriceController@index');
        Route::post('form',         'API\games\GamesPriceController@form');
        Route::post('form/{id}',    'API\games\GamesPriceController@form');
    });        

    Route::get('logout','API\user\UserController@logout');

    Route::post('fieldEdit',         'API\FormController@fieldEdit');

    Route::post('searchConsole',            'API\SearchConsoleController@index');
    Route::post('viewConsole',            'API\ViewConsoleController@index');

    Route::post('upload',            'API\FormController@upload');
    Route::post('upload/{folderId}', 'API\FormController@upload');
    Route::delete('upload/{id}',     'API\FormController@fileDelete');
    Route::get('upload',             'API\FormController@getFiles');
    Route::get('upload/list',        'API\FormController@getLastUploads');

    Route::get('getFile/{id}', 'API\FormController@getFile');
    Route::get('getFileData/{id}', 'API\FormController@getFileData');
    Route::post('cropper', 'API\FormController@cropper');

    Route::post('form/save/{module}/{menu}',      'API\FormController@saveOld');
    Route::post('form/save/{module}/{menu}/{id}', 'API\FormController@saveOld');
    Route::post('form/save2/{module}/{menu}',      'API\FormController@save');
    Route::post('form/save2/{module}/{menu}/{id}', 'API\FormController@save');
    Route::post('form/micropanel/{table}',        'API\FormController@micropanelForm');
    Route::post('form/micropanel/{table}/save',   'API\FormController@micropanelFormSave');
    Route::post('form/images/save',               'API\FormController@imageInfoSave');
    Route::post('form/{module}/{menu}',           'API\FormController@form');
    Route::post('form/{module}/{menu}/{id}',      'API\FormController@form');
    Route::get('form/getNextOrder/{table}/{fk}/{fkValue}',      'API\FormController@getNextOrder');

    Route::delete('delete/image/{id}',           'API\games\GamesLibraryController@delete');
    Route::delete('delete/images/',              'API\games\GamesLibraryController@delete');
    Route::delete('delete/{modulo}/{menu}/{id}', 'API\ListagemController@delete');
    Route::delete('delete/{modulo}/{menu}',      'API\ListagemController@delete');

    // Route::get('logout', function (Request $request) {

    // });
});
