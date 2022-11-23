<?php

namespace App\Http\Controllers\API\games;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Games;
use App\GamesConsoles;
use App\GamesTypes;
use App\GamesCompanies;
use App\GamesStatus;
use App\GamesRegions;
use App\GamesCategories;
use App\GamesReleaseDates;
use App\GamesSeries;
use App\GamesLinks;
use App\GamesBoxes;
use App\GamesParents;
use App\GamesMainBoxes;
use App\UsersGamesListsGames;
use App\GamesReleaseDatesConsoles;
use App\GamesPricingByApis;
use App\Http\Controllers\API\ListagemController;
use App\Http\Controllers\API\system\SendListController;
use App\Http\Controllers\API\FormController;
use App\SendList;

class GamesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {   
        // DB::enableQueryLog();
        $table       = 'games';
        $filtro      = request('filter');
        $campos      = ['games.id', 'games_consoles.title as console', 'games_series.title as serie', 'games.games_series_id', 'games.games_categories_id', 'games.title', 'games.alternative_titles', 'games.url', 'games.active', 'games.views'];
        $left_join   = [['games_series', 'games_series.id', '=', 'games.games_series_id']];
        $join        = [['games_categories_list', 'games_categories_list.games_id', '=', 'games.id'], ['games_categories', 'games_categories.id', '=', 'games_categories_list.games_categories_id'], ['games_consoles_list', 'games_consoles_list.games_id', '=', 'games.id'], ['games_consoles', 'games_consoles.id', '=', 'games_consoles_list.games_consoles_id']];

        $consoles    = new GamesConsoles();
        $categorias  = new GamesCategories();
        $series      = new GamesSeries();        
        $listagem    = new ListagemController($table);        
        $listagem->setFields    ($campos);
        $listagem->setLeftJoin  ($left_join);
        $listagem->setJoin      ($join);
        $listagem->setGroup     ($table . '.id');
        $listagem->setListFields('id', 'Id', 'id', true, '6%');
        $listagem->setListFields('title', 'Game', ['title', 'alternative_titles'], true, false, false, false, 'main-data');
        $listagem->setListFields('plataforma', 'Plataformas', ['controller' => 'App\Http\Controllers\API\games\GamesConsolesController', 'method' => 'getPlataforma', 'var' => 'id'], true, '210px', ['list' => $consoles->getConsolesForTable(), 'type' => 'select', 'value' => ''], false, false, 'multiple');
        $listagem->setListFields('category', 'Categoria', ['controller' => 'App\Http\Controllers\API\games\GamesCategoriesController', 'method' => 'getCategory', 'var' => 'id'], true, '210px', ['list' => $categorias->getCategoriesForTable(), 'type' => 'select', 'value' => ''], false, false, 'multiple');
        $listagem->setListFields('serie', 'Seriado', 'serie', true, '210px', ['list' => $series->getSeriesForTable(), 'type' => 'select', 'value' => ''], ['serie' => 'games_series_id']);
        $listagem->setListFields('views', 'Views', 'views', true, '110px');
        $listagem->setListFields('active', 'Ativo', 'active', true, '110px');
        $listagem->setListFields('nibelActions', '<i class="fab fa-buffer"></i>', ['edit', 'delete'], false, '100px');
        if(!empty($filtro)){
            $where = [];
            if(isset($filtro['search'])){
                $where['search'] = [
                                    ['where'    => [$table . '.title', 'LIKE', $filtro['search'] . '%']],
                                    ['orWhere'  => [$table . '.alternative_titles', 'LIKE', $filtro['search'] . '%']],
                                    ['orWhere'  => ['games_series.title', 'LIKE', $filtro['search'] . '%']],
                                    ['orWhere'  => ['games_categories.title', 'LIKE', $filtro['search'] . '%']],
                                    ['orWhere'  => ['games_consoles.title', 'LIKE', $filtro['search'] . '%']],
                                ];
            }
            if(isset($filtro['category'])){
                $where['category'] = ['where' => ['games_categories_list.games_categories_id', '=', $filtro['category']]];
            }
            if(isset($filtro['plataforma'])){
                $where['plataforma'] = ['where' => ['games_consoles_list.games_consoles_id', '=',$filtro['plataforma']]];
            }
            if(isset($filtro['serie'])){
                $where['serie'] = ['where' => ['games.games_series_id', '=', $filtro['serie']]];
            }
            $listagem->setWhere($where);
        }


        $retorno  = $listagem->listagem(request('page'), request('pageSize'), request('orderBy'), request('order'));
        // $queries = DB::getQueryLog();
        // return dd($queries);
        return response()->json($retorno);
    }

    public function getForAutocomplete()
    {
        $model = new Games();
        $games = $model->getForAutocomplete(request('query'));
        $retorno = [];
        foreach ($games as $game) {
            $retorno[] = array('code' => $game->code, 'label' => $game->label, 'img' => $game->img);
        }

        return response()->json($retorno);
    }

    public function checkConsole($consoles, $console){
        $retorno = false;

        if(!empty($consoles)){
            foreach($consoles as $p){
                if($console === $p->code){
                    $retorno = true;
                }
            }
        }

        return $retorno;
    }

    public function checkRegion($regions, $region){
        //process based on regions selected on game

        $retorno = false;
        if(!empty($regions)){
            foreach($regions as $r){
                if($region === $r->code){
                    $retorno = true;
                }
            }
        }
        return $retorno;

    }

    public function processReleaseDate($game)
    {

        $releaseDates  = new GamesReleaseDates();

        $dates = $releaseDates->getReleaseDatesByGame($game);
        $retorno = [];
        if(!empty($dates)){
            foreach($dates as $date){
                $retorno[$date->games_regions_id][] = ['id' => $date->id, 'release_date' => $date->release_date, 'games_regions_id' => $date->games_regions_id, 'title' => $date->title, 'abreviation' => $date->abreviation];
            }
            
            return $retorno;
        }else{
            return false;
        }
    }

    public function getReleaseDatesConsolesByGame($id, $release_date = null)
    {
        $model = new GamesReleaseDatesConsoles();
        $listas = $model->getReleaseDatesConsoleByGame($id, $release_date);
        $retorno = [];
        
        if(!is_null($listas)){
            if(!$listas->isEmpty()){
                foreach($listas as $lista){
                    $retorno[$lista->games_regions_id][] = ['code' => $lista->code, 'label' =>$lista->label];
                }
            }
        }
        return $retorno;
    }

    public function getBoxesGames($id, $region)
    {
        $lista      = new GamesBoxes();
        $lista_main = new GamesMainBoxes();
        $boxes      = $lista->getBoxesGames($id);
        $main_boxes = $lista_main->getBoxesGames($id, null, $region);
        $retorno = [];

        foreach($main_boxes as $box){
            $retorno['main'][$box->games_consoles_id] = $box->files_id;
        }

        foreach($boxes as $box){
            $retorno[$box->games_consoles_id][] = $box->files_id;
        }

        return $retorno;

    }

    public function updateExtraGameInfo($api, $game)
    {
        $games = new Games();
        $update = $games->getData($game);
        // print_r($api); die();
        if(empty($update->trophies_platinum)){
            $update->trophies_platinum = (isset($api['Platinum']) ? $api['Platinum'] : null);
        }
        if(empty($update->trophies_bronze)){
            $update->trophies_bronze = (isset($api['Bronze']) ? $api['Bronze'] : null);
        }
        if(empty($update->trophies_gold)){
            $update->trophies_gold = (isset($api['Gold']) ? $api['Gold'] : null);
        }
        if(empty($update->trophies_silver)){
            $update->trophies_silver = (isset($api['Silver']) ? $api['Silver'] : null);
        }
        
        if(empty($update->subtitle_lang)){
            $update->subtitle_lang = (isset($api['SubtitleLang']) ? $api['SubtitleLang'] : null);
        }
        if(empty($update->voice_lang)){
            $update->voice_lang = (isset($api['VoiceLang']) ? $api['VoiceLang'] : null);
        }
        if(empty($update->min_hours)){
            $update->min_hours = (isset($api['HoursLow']) ? $api['HoursLow'] : null);
        }
        if(empty($update->max_hours)){
            $update->max_hours = (isset($api['HoursHigh']) ? $api['HoursHigh'] : null);
        }
        if(empty($update->completion_hours)){
            $update->completion_hours = (isset($api['HoursCompletion']) ? $api['HoursCompletion'] : null);
        }
        $update->timestamps = false;
        $update->save();

    }

    public function updatePricing()
    {
        $retorno = [];
        $games = new Games();
        $lista = $games->getAllForApi();
        $listUpdatedGames = [];
        // $api = json_decode(file_get_contents('https://platprices.com/api.php?key=QMXhU9C95wW36ZdO4iBpmd2iBCgCUgLN&psnid=UP0082-CUSA23910_00-CHRONOCROSS00000&region=BR'), true);
        // return response()->json($api);
        foreach($lista as $k => $game){
            if(!empty($game['steam_id'])){
                $api = json_decode(file_get_contents('https://store.steampowered.com/api/appdetails?appids=' . $game['steam_id'] . '&cc=br'), true);
                // echo $retorno[$k];
                //steam
                $retorno[$k]['steam']['games_id'] = $game->id;
                $retorno[$k]['steam']['currency'] = $api[$game['steam_id']]['data']['price_overview']['currency'];
                $retorno[$k]['steam']['initial'] = $api[$game['steam_id']]['data']['price_overview']['initial'];
                $retorno[$k]['steam']['final'] = $api[$game['steam_id']]['data']['price_overview']['final'];
                $retorno[$k]['steam']['subscription'] = null;
                $retorno[$k]['steam']['discount_percent'] = $api[$game['steam_id']]['data']['price_overview']['discount_percent'];
                $retorno[$k]['steam']['initial_formatted'] = $api[$game['steam_id']]['data']['price_overview']['initial_formatted'];
                $retorno[$k]['steam']['final_formatted'] = $api[$game['steam_id']]['data']['price_overview']['final_formatted'];
                $retorno[$k]['steam']['subscription_formatted'] = null;
                
                $extra = [];
                $extra['SubtitleLang'] = $api[$game['steam_id']]['data']['supported_languages'];
                $this->updateExtraGameInfo($extra, $game['id']);
            }
            if(!empty($game['psn_id'])){
                $psn = json_decode(file_get_contents('https://platprices.com/api.php?key=QMXhU9C95wW36ZdO4iBpmd2iBCgCUgLN&psnid=' . $game['psn_id'] . '&region=BR'), true);
                //psn
                if(isset($psn['formattedBasePrice'])){
                    $initial_formatted = implode(',', explode('.', implode('R$ ', explode('R$', $psn['formattedBasePrice']))));
                    $final_formatted = implode(',', explode('.', implode('R$ ', explode('R$', $psn['formattedSalePrice']))));
                    $subscription_formatted = implode(',', explode('.', implode('R$ ', explode('R$', $psn['formattedPlusPrice']))));
                    $initial = implode('', explode('.', implode('', explode('R$', $psn['formattedBasePrice']))));
                    $final = implode('', explode('.', implode('', explode('R$', $psn['formattedSalePrice']))));
                    $subscription = implode('', explode('.', implode('', explode('R$', $psn['formattedPlusPrice']))));

                    $retorno[$k]['psn']['games_id'] = $game->id;
                    $retorno[$k]['psn']['currency'] = 'BRL';
                    $retorno[$k]['psn']['initial'] = $initial;
                    $retorno[$k]['psn']['final'] = $final;
                    $retorno[$k]['psn']['subscription'] = $subscription;
                    $retorno[$k]['psn']['discount_percent'] = (($initial !== $final) ? round(($final*100)/$initial) : 0);
                    $retorno[$k]['psn']['initial_formatted'] = $initial_formatted;
                    $retorno[$k]['psn']['final_formatted'] = $final_formatted;
                    $retorno[$k]['psn']['subscription_formatted'] = $subscription_formatted;
                    $this->updateExtraGameInfo($psn, $game['id']);
                }
            }
            if(!empty($game['iphone_id'])){
                $iphone = json_decode(file_get_contents('https://itunes.apple.com/lookup?id=' . $game['iphone_id'] . '&country=BR'), true);
                //psn
                // print_r($iphone['results'][0]);
                if(isset($iphone['results'][0]['price'])){
                    $initial_formatted = $iphone['results'][0]['formattedPrice'];
                    $final_formatted = $iphone['results'][0]['formattedPrice'];
                    $subscription_formatted = null;
                    $initial = implode('', explode('.', $iphone['results'][0]['price']));
                    $final = implode('', explode('.', $iphone['results'][0]['price']));
                    $subscription = null;

                    $retorno[$k]['iphone']['games_id'] = $game->id;
                    $retorno[$k]['iphone']['currency'] = 'BRL';
                    $retorno[$k]['iphone']['initial'] = $initial;
                    $retorno[$k]['iphone']['final'] = $final;
                    $retorno[$k]['iphone']['subscription'] = $subscription;
                    $retorno[$k]['iphone']['discount_percent'] = (($initial !== $final) ? round(($final*100)/$initial) : 0);
                    $retorno[$k]['iphone']['initial_formatted'] = $initial_formatted;
                    $retorno[$k]['iphone']['final_formatted'] = $final_formatted;
                    $retorno[$k]['iphone']['subscription_formatted'] = $subscription_formatted;
                }
            }
            if(!empty($game['nintendo_id'])){
                $nintendo = json_decode(file_get_contents('https://graph.nintendo.com/?operationName=ProductsBySku&variables=%7B%22locale%22%3A%22pt_BR%22%2C%22personalized%22%3Afalse%2C%22skus%22%3A%5B%22' . $game['nintendo_id'] . '%22%5D%7D&extensions=%7B%22persistedQuery%22%3A%7B%22version%22%3A1%2C%22sha256Hash%22%3A%22982a5fdc7168b6788793984bcf812ba74705ea645592d706876bb0c4c35ad205%22%7D%7D'), true);
                //psn
                // print_r($nintendo['data']['products'][0]);
                if(isset($nintendo['data']['products'][0]['prices'])){
                    $discount = $nintendo['data']['products'][0]['prices']['minimum']['discounted'];
                    $initial_formatted = 'R$ ' . implode(',', explode('.', number_format(floatval($nintendo['data']['products'][0]['prices']['minimum']['regularPrice']), 2)));
                    $final_formatted = 'R$ ' . implode(',', explode('.', number_format(floatval($nintendo['data']['products'][0]['prices']['minimum']['finalPrice']), 2)));
                    $subscription_formatted = null;
                    $initial = number_format($nintendo['data']['products'][0]['prices']['minimum']['regularPrice'], 2);
                    $final = number_format($nintendo['data']['products'][0]['prices']['minimum']['finalPrice'], 2);
                    $subscription = null;

                    $retorno[$k]['nintendo']['games_id'] = $game->id;
                    $retorno[$k]['nintendo']['currency'] = 'BRL';
                    $retorno[$k]['nintendo']['initial'] = $initial;
                    $retorno[$k]['nintendo']['final'] = $final;
                    $retorno[$k]['nintendo']['subscription'] = $subscription;
                    $retorno[$k]['nintendo']['discount_percent'] = $discount;
                    $retorno[$k]['nintendo']['initial_formatted'] = $initial_formatted;
                    $retorno[$k]['nintendo']['final_formatted'] = $final_formatted;
                    $retorno[$k]['nintendo']['subscription_formatted'] = $subscription_formatted;
                }
            }
        }

        foreach($retorno as $store){
            foreach($store as $k => $prc){
                $check = Games::where('id',$prc['games_id'])->select('active_discount')->get()->first();
                $gamesIn = new GamesPricingByApis();
                $gamesIn->games_id = $prc['games_id'];
                $gamesIn->store = $k;
                $gamesIn->currency = $prc['currency'];
                $gamesIn->discount_percent = $prc['discount_percent'];
                $gamesIn->initial = $prc['initial'];
                $gamesIn->final = $prc['final'];
                $gamesIn->subscription = $prc['subscription'];
                $gamesIn->initial_formatted = $prc['initial_formatted'];
                $gamesIn->final_formatted = $prc['final_formatted'];
                $gamesIn->subscription_formatted = $prc['subscription_formatted'];
                $gamesIn->save();

                $activatedDiscount = ($prc['discount_percent'] > 0 ? 1 : 0);
                if($activatedDiscount != $check->active_discount){
                    Games::where('id',$prc['games_id'])->update(['active_discount'=>$activatedDiscount]);
                    $listUpdatedGames[] = $prc['games_id'];
                }
            }
        }

        $this->addDiscountAlertToAllUsers($listUpdatedGames);
        $response = Http::post('https://www.savecrystal.com.br/crystal/context/queue/');
        
        // $retorno = json_decode(file_get_contents('https://platprices.com/api.php?key=<API key>&ppid=7704'), true);
        return response()->json($response);
    }

    public function addDiscountAlertToAllUsers ($gamesWithDiscount)
    {
        $list = [];
        $teste = [];
        $templatesBuildedByUser = [];
        $userGames = new UsersGamesListsGames();
        $listGamesByUser = $userGames->getGamesIdFromAllUsersList(1);
        
        foreach($listGamesByUser as $game){
            $list[$game['games_id']][] = $game;
        }
        // return response()->json([$list, $gamesWithDiscount]);

        if (count($list) > 0) {
            foreach($gamesWithDiscount as $game){
                $teste[] = array_key_exists($list[$game][0]['users_id'], $templatesBuildedByUser);
                if (array_key_exists($game,  $list) && array_key_exists($list[$game][0]['users_id'], $templatesBuildedByUser) === false) {
                    $mensagem = $this->princingEmailTemplate($list[$game][0]['username']);
                    $addToList = new SendList();
                    $addToList->users_id = $list[$game][0]['users_id'];
                    $addToList->email = $list[$game][0]['email'];
                    $addToList->subject = $mensagem['assunto'];
                    $addToList->body = $mensagem['html'];
                    $addToList->text = $mensagem['texto'];
                    $addToList->send_list_status_id = 1;
                    $addToList->save();
                    $templatesBuildedByUser[] = $list[$game][0]['users_id'];
                }
            }
        }
        // return response()->json($teste);
    }

    public function princingEmailTemplate ($usuario) 
    {
        $mensagem['html']  = '<html style="box-sizing: border-box;"><head style="box-sizing: border-box;">';
        $mensagem['html']  .= '<meta http-equiv="content-type" content="text/html; charset=utf-8" style="box-sizing: border-box;">';
        $mensagem['html']  .= '<!--[if gtemso 9]><xml><o:OfficeDocumentSettings><o:AllowPNG/><o:PixelsPerInch>96</o:PixelsPerInch></o:OfficeDocumentSettings></xml><![endif]-->';
        $mensagem['html']  .= '<style type="text/css">table, td { border-collapse:collapse;mso-table-lspace:0pt;mso-table-rspace:0pt; }</style>';
        $mensagem['html']  .= '</head>';
        $mensagem['html']  .= '<body style="pointer-events:none; box-sizing: border-box; background-color: #e6ecf4; padding: 0; margin: 0">';
        $mensagem['html']  .= '<center style="box-sizing: border-box; width: 100%; table-layout: fixed; -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%;">';
        $mensagem['html']  .= '<table align="center" border="0" cellpadding="0" cellspacing="0" width="100%" style="box-sizing: border-box; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; background: #d9e0e8; width: 100%;">';
        $mensagem['html']  .= '<tbody><tr style="box-sizing: border-box;"><td width="100%" style="box-sizing: border-box; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; width: 100%; text-align: left; padding-top: 30px;">';
        $mensagem['html']  .= '<table align="center" border="0" cellpadding="0" cellspacing="0" width="600" style="box-sizing: border-box; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; background: #e6ecf4; width: 600px;">';
        $mensagem['html']  .= '<tbody><tr style="box-sizing: border-box;">';
        $mensagem['html']  .= '<td width="600" style="box-sizing: border-box; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; width: 600px; text-align: left;">';
        $mensagem['html']  .= '<div style="box-sizing: border-box; width: 600px; min-width: 600px; max-width: 600px; margin: 0 auto;"><table align="center" cellpadding="0" cellspacing="0" style="box-sizing: border-box;  width: 600px; max-width: 600px; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; border: 0;">';
        $mensagem['html']  .= '<tbody style="box-sizing: border-box; border: 0;">';
        $mensagem['html']  .= '<tr style="box-sizing: border-box; border: 0;">';
        $mensagem['html']  .= '<td style="width: 600px; max-width: 600px; box-sizing: border-box; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; font-size: 14px; border: 0; padding-bottom: 0px;">';
        $mensagem['html']  .= '<table align="center" cellpadding="0" cellspacing="0" style="box-sizing: border-box;  width: 600px; max-width: 600px; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; border: 0;">';
        $mensagem['html']  .= '<tbody style="box-sizing: border-box; border: 0;">';
        $mensagem['html']  .= '<tr style="box-sizing: border-box; border: 0;">';
        $mensagem['html']  .= '<td style="width: 600px; max-width: 600px; box-sizing: border-box; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; font-size: 14px; border: 0; background-color:; padding-left:20px;  padding-right:20px;  padding-top:0px;  padding-bottom:0px;">';
        $mensagem['html']  .= '<table align="center" cellpadding="0" cellspacing="0" style="box-sizing: border-box;  width: 560px; max-width: 560px; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; border: 0;">';
        $mensagem['html']  .= '<tbody style="box-sizing: border-box; border: 0;">';
        $mensagem['html']  .= '<tr style="box-sizing: border-box; border: 0;"><td style="width: 560px; max-width: 560px; box-sizing: border-box; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; font-size: 14px; border: 0; " valign="top"><div class="bloco-editor-imagem" data-cin-width="" style="box-sizing: border-box; text-align: center; font-family: Arial; padding: 0; max-width: 560px; width: 560px; margin: 0; margin-bottom: 0px;">';
        $mensagem['html']  .= '<table border="0" cellpadding="0" cellspacing="0" style="background-color: ; box-sizing: border-box; mso-table-lspace: 0pt; mso-table-rspace: 0pt; border-collapse: collapse; margin: 0; width: 560px; max-width: 560px;">';
        $mensagem['html']  .= '<tbody style="box-sizing: border-box;">';
        $mensagem['html']  .= '<tr style="box-sizing: border-box;">';
        $mensagem['html']  .= '<td style="box-sizing: border-box; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; text-align: center; font-family: Arial; padding-right: 10px; padding-left: 10px; padding-bottom: 10px; padding-top: 10px; margin-bottom: 0px; max-width: 560px; width: 560px; margin: 0; font-size: 10.5pt;"><img width="160px" src="cid:logo.png"></td></tr></tbody></table></div></td></tr></tbody></table></td></tr></tbody></table></td></tr></tbody></table></div></td></tr></tbody></table></td></tr></tbody></table><table align="center" border="0" cellpadding="0" cellspacing="0" width="100%" style="box-sizing: border-box; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; width: 100%;">';
        $mensagem['html']  .= '<tbody><tr style="box-sizing: border-box;">';
        $mensagem['html']  .= '<td width="100%" style="box-sizing: border-box; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; width: 100%; text-align: left; padding-top: 0px;">';
        $mensagem['html']  .= '<table align="center" border="0" cellpadding="0" cellspacing="0" width="600" style="box-sizing: border-box; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; background: #d9e0e8; width: 600px; margin-bottom:30px">';
        $mensagem['html']  .= '<tbody><tr style="box-sizing: border-box;">';
        $mensagem['html']  .= '<td width="600" style="box-sizing: border-box; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; width: 600px; text-align: left;">';
        $mensagem['html']  .= '<div style="box-sizing: border-box; width: 600px; min-width: 600px; max-width: 600px; margin: 0 auto;"><table align="center" cellpadding="0" cellspacing="0" style="box-sizing: border-box;  width: 600px; max-width: 600px; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; border: 0;">';
        $mensagem['html']  .= '<tbody style="box-sizing: border-box; border: 0;">';
        $mensagem['html']  .= '<tr style="box-sizing: border-box; border: 0;">';
        $mensagem['html']  .= '<td style="width: 600px; max-width: 600px; box-sizing: border-box; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; font-size: 14px; border: 0; padding-bottom: 0px;">';
        $mensagem['html']  .= '<table align="center" cellpadding="0" cellspacing="0" style="box-sizing: border-box;  width: 600px; max-width: 600px; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; border: 0;">';
        $mensagem['html']  .= '<tbody style="box-sizing: border-box; border: 0;">';
        $mensagem['html']  .= '<tr style="box-sizing: border-box; border: 0;">';
        $mensagem['html']  .= '<td style="width: 600px; max-width: 600px; box-sizing: border-box; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; font-size: 14px; border: 0; background-color:#ffffff; padding-left:20px;  padding-right:20px;  padding-top:0px;  padding-bottom:0px;">';
        $mensagem['html']  .= '    <table align="center" cellpadding="0" cellspacing="0" style="box-sizing: border-box;  width: 560px; max-width: 560px; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; border: 0;">';
        $mensagem['html']  .= '    <tbody style="box-sizing: border-box; border: 0;">';
        $mensagem['html']  .= '    <tr style="box-sizing: border-box; border: 0;"><td style="width: 560px; max-width: 560px; box-sizing: border-box; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; font-size: 14px; border: 0; " valign="top">';
        $mensagem['html']  .= '<div class="bloco-editor-texto" data-cin-width="" style="box-sizing: border-box; text-align: center; font-family: Arial; padding: 0; max-width: 560px; width: 560px; margin: 0; margin-bottom: 0px;">';
        $mensagem['html']  .= '    <table border="0" cellpadding="0" cellspacing="0" style="background-color: ; box-sizing: border-box; mso-table-lspace: 0pt; mso-table-rspace: 0pt; border-collapse: collapse; margin: 0; width: 560px; max-width: 560px;">';
        $mensagem['html']  .= '        <tbody style="box-sizing: border-box;">';
        $mensagem['html']  .= '            <tr style="box-sizing: border-box;">';
        $mensagem['html']  .= '               <td style="box-sizing: border-box; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; text-align: left; font-family: Arial; padding-right: 10px; padding-left: 10px; padding-bottom: 10px; padding-top: 10px; margin-bottom: 0px; max-width: 560px; width: 560px; margin: 0; font-size: 10.5pt;">';
        $mensagem['html']  .= "<div><h3>Olá, " . trim($usuario) . "</h3>";
        $mensagem['html']  .= "<p>Games da sua lista de desejos na Save Crystal entraram em promoção!</p>";
        $mensagem['html']  .= "<p>Para ter acesso a lista de todos os games em promoção, acesse: </p>";
        $mensagem['html']  .= "<p><a href=\"https://www.savecrystal.com.br/games/precos/\">https://www.savecrystal.com.br/games/precos/</a></p>";
        $mensagem['html']  .= "<p>Atenciosamente,<br>Marcelo Hillesheim</p>";
        $mensagem['html']  .= "<p>Save Crystal - <a href=\"https://www.savecrystal.com.br/\">https://www.savecrystal.com.br/</a></p></div>";
        $mensagem['html']  .= '                </td>';
        $mensagem['html']  .= '            </tr>';
        $mensagem['html']  .= '        </tbody>';
        $mensagem['html']  .= '    </table>';
        $mensagem['html']  .= '</div>';
        $mensagem['html']  .= '</td></tr></tbody></table></td></tr></tbody></table></td></tr></tbody></table></div></td></tr></tbody></table></td></tr></tbody></table></center>';
        $mensagem['html']  .= '</body></html>';
        // echo $mensagem['html']; die();
        //CONTEÚDO HTML

        //CONTEÚDO TEXTO PLANO
        $mensagem['texto']  = "Olá, " . $usuario . ",\n\n";
        $mensagem['texto'] .= "Games da sua lista de desejos na Save Crystal entraram em promoção!.\n\n";
        $mensagem['texto'] .= "Para ter acesso a lista de todos os games em promoção, acesse:\n\n";
        $mensagem['texto'] .= "https://www.savecrystal.com.br/games/precos/\n\n";
        $mensagem['texto'] .= "\n\n";
        $mensagem['texto'] .= "Lembre-se, este link funcionará por somente 24 horas. Após esse tempo, será necessário requisitar novamente a recuperação da senha!\n\n";
        $mensagem['texto'] .= "Esperamos você na nossa comunidade!\n\n";
        $mensagem['texto'] .= "Atenciosamente,<br>Marcelo Hillesheim\n\n";

        $mensagem['assunto'] = 'Games da sua lista de desejos entraram em promoção! - Save Crystal';

        return $mensagem;
    }

    //TODO: OTIMIZAR A QUANTIDADE DE CONSULTAS AO DB
    public function form($id = 0)
    {
        $Region        = new GamesRegions();
        $Status        = new GamesStatus();
        $Series        = new GamesSeries();
        $consoles      = new GamesConsoles();
        $categorias    = new GamesCategories();
        $Types         = new GamesTypes();
        $Companies     = new GamesCompanies();
        $Links         = new GamesLinks();
        $Boxes         = new GamesBoxes();
        $parents       = new GamesParents();

        $regioes = $Region->getRegions();
        $releaseDates = $this->processReleaseDate($id);
        // return response()->json($releaseDates);
        if($id > 0){
            $games = new Games();
            $info             = $games->getData($id);
            $info->categories = $categorias->getCategoriesByGame($id);
            $info->type       = $Types->getTypesById($info->games_types_id);
            $info->consoles   = $consoles->getConsolesByGame($id);
            $info->regions    = $Region->getRegionsByGame($id);
            $info->producers  = $Companies->getProducersByGame($id);
            $info->links      = $Links->getLinks($id);
            $info->parent     = $games->getData($info->games_parent_id);
            $info->serie      = $Series->getSerieByGame($id);
            $info->status     = $Status->getStatusByGame($id);
            $info->parents    = $parents->getParentsByGame($id);
            // $info->publishers = $Region->getProducersByGame($id);
            // print_r($info->type); die();
        }else{
            $info = (object)[
                "title" => '',
                "alternative_titles" => '',
                "url" => '',
                "sinopse" => '',
                "features" => '',
                "players" => '',
                "categories" => '',
                "type" => '',
                "consoles" => '',
                "regions" => '',
                "producers" => '',
                "links" => '',
                "games_series_id" => 0,
                "serie" => '',
                "parent" => '',
                "parents" => '',
                "games_parent_id" => '',
                "main_art" => '',
                "poster" => '',
                "img_top" => '',
                "icon" => '',
                "status" => '',
                "min_hours" => '',
                "max_hours" => '',
                "completion_hours" => '',
                "subtitle_lang" => '',
                "voice_lang" => '',
                "trophies_platinum" => '',
                "trophies_silver" => '',
                "trophies_bronze" => '',
                "trophies_gold" => '',
                "active" => 1,
            ];
        }

        $formulario = new FormController();
        $formulario->builder(true,2);

        $formulario->setFields('games.title', 'Título', 'text', $info->title, 4, true);
        $formulario->setMaxLength(250);
        // $formulario->setAppend('button', '', false, 'fas fa-plus');
        $formulario->setFields('games.alternative_titles', 'Título Alternativos', 'text', $info->alternative_titles, 4);
        $formulario->setHint("Nomes em outros países, diferentes do original e abreviações.");
        $formulario->setFields('games.url', 'URL', 'text', $info->url, 4);
        $formulario->setHint("Antigo MAQ usado na versão anterior da Nibel.");
        $formulario->setMask("NNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNN");
        $formulario->createRow();

        $formulario->setFields('games_categories_list.games_categories_id', 'Categoria', 'multiple', $info->categories, 4, true);
        $formulario->setList($categorias->getCategoriesForTable());
        $formulario->setMicropanel('games_categories');
        $formulario->setFields('games.games_types_id', 'Tipo', 'select', $info->type, 4, true);
        $formulario->setOnChange('HabilitaGamesParentId');
        $formulario->setList($Types->getTypes());
        $formulario->setFields('games_parents.games_parent_id', 'Game Pai', 'multiple', $info->parents, 4, false);
        $formulario->setSource('api/games/autocomplete');
        $formulario->createRow();

        $formulario->setFields('games.sinopse', 'Sinopse', 'editor', $info->sinopse, 12, true);
        $formulario->createRow();

        $formulario->setFields('games_consoles_list.games_consoles_id', 'Consoles', 'multiple', $info->consoles, 6, true);
        $formulario->setList($consoles->getConsolesForTable());
        $formulario->setDisabled(false);
        $formulario->setOnChange('ConsoleListasECapas');

        $formulario->setFields('games_regions_list.games_regions_id', 'Regiões', 'multiple', $info->regions, 6, true);
        $formulario->setList($Region->getRegions());
        $formulario->setOnChange('HabilitaGrupoVisilibilidade');
        $formulario->createRow();

        $formulario->setFields('games_companies_producers.games_companies_id', 'Produtores', 'multiple', $info->producers, 6, true);
        $formulario->setSource("api/gamesCompanies/autocomplete");
        $formulario->setSearchable(true);
        $formulario->setMicropanel('games_companies');
        $formulario->setFields('games.poster', 'Poster', 'files', [$info->poster], 6);
        if($id > 0){
            $formulario->setPath('/games/artes/' . $id . '/');    
        }else{
            $formulario->setPath('/games/artes/{id}/');  
        }
        $formulario->setHint("A imagem precisa ter pelo menos 400x555 pixels.");
        $formulario->setMax(1);
        $formulario->createRow();
        $formulario->setFields('games.main_art', 'Logo', 'files', [$info->main_art], 4);
        if($id > 0){
            $formulario->setPath('/games/artes/' . $id . '/');    
        }else{
            $formulario->setPath('/games/artes/{id}/');  
        }
        // $formulario->setAspectRatio(200, 250);
        $formulario->setHint("A imagem precisa ter pelo menos 400x400 pixels.");
        $formulario->setMax(1);

        $formulario->setFields('games.img_top', 'Imagem Topo', 'files', [$info->img_top], 4);
        $formulario->setPath('/games/topo/');
        $formulario->setAspectRatio(1920, 600);
        $formulario->setHint("A imagem precisa ter pelo menos 1920x600 pixels.");
        $formulario->setMax(1);

        $formulario->setFields('games.icon', 'Ícone', 'files', [$info->icon], 4);
        $formulario->setPath('/games/topo/');
        $formulario->setAspectRatio(22, 22);
        $formulario->setHint("A imagem precisa ter pelo menos 22x22 pixels.");
        $formulario->setMax(1);
        $formulario->createRow();

        $formulario->setFields('games.games_status_id', 'Status', 'select', $info->status, 2);
        $formulario->setList($Status->getStatus());

        $formulario->setFields('games.games_series_id', 'Série', 'select', $info->serie, 4);
        $formulario->setSearchable(true);
        $formulario->setSource("api/gamesSeries/autocomplete");
        $formulario->setMicropanel('games_series');

        $formulario->setFields('games.features', 'Características', 'text', $info->features, 6);
        $formulario->createRow();

        $formulario->setFields('games.subtitle_lang', 'Idiomas das legendas', 'text', (isset($info->min_hours)) ? $info->subtitle_lang : '', 6);
        $formulario->setFields('games.voice_lang', 'Idiomas das vozes', 'text', (isset($info->max_hours)) ? $info->voice_lang : '', 6);
        $formulario->createRow();

        $formulario->setFields('games.steam_id', 'Steam ID', 'text', (isset($info->steam_id)) ? $info->steam_id : '', 'auto');
        $formulario->setFields('games.psn_id', 'PSN ID', 'text', (isset($info->psn_id)) ? $info->psn_id : '', 'auto');
        $formulario->setFields('games.xbox_id', 'Xbox ID', 'text', (isset($info->xbox_id)) ? $info->xbox_id : '', 'auto');
        $formulario->setFields('games.nintendo_id', 'Nintendo ID', 'text', (isset($info->nintendo_id)) ? $info->nintendo_id : '', 'auto');
        $formulario->setFields('games.iphone_id', 'Iphone ID', 'text', (isset($info->iphone_id)) ? $info->iphone_id : '', 'auto');
        $formulario->setFields('games.ipad_id', 'Ipad ID', 'text', (isset($info->ipad_id)) ? $info->ipad_id : '', 'auto');
        $formulario->setFields('games.google_play_id', 'G.Play ID', 'text', (isset($info->google_play_id)) ? $info->google_play_id : '', 'auto');
        $formulario->createRow();

        $formulario->setFields('games.trophies_platinum', 'Troféus de Platina', 'text', (isset($info->trophies_platinum)) ? $info->trophies_platinum : '', 2);
        $formulario->setFields('games.trophies_gold', 'Troféus de Ouro', 'text', (isset($info->trophies_gold)) ? $info->trophies_gold : '', 2);
        $formulario->setFields('games.trophies_silver', 'Troféus de Prata', 'text', (isset($info->trophies_silver)) ? $info->trophies_silver : '', 2);
        $formulario->setFields('games.trophies_bronze', 'Troféus de Bronze', 'text', (isset($info->trophies_bronze)) ? $info->trophies_bronze : '', 2);
        $formulario->createRow();

        $formulario->setFields('games.min_hours', 'Horas mínimas', 'text', (isset($info->min_hours)) ? $info->min_hours : '', 2);
        $formulario->setFields('games.max_hours', 'Horas máximas', 'text', (isset($info->max_hours)) ? $info->max_hours : '', 2);
        $formulario->setFields('games.completion_hours', 'Horas para completar', 'text', (isset($info->completion_hours)) ? $info->completion_hours : '', 2);
        $formulario->createRow();

        $formulario->setFields('games.active', '', 'bool', $info->active, 12);
        $formulario->setWidth(90);
        $formulario->createRow();
      
        $formulario->createPanel('Informações Básicas');

        $regionConsoles = $this->getReleaseDatesConsolesByGame($id);
        foreach($regioes as $r){
            if((isset($releaseDates[$r['code']]))){
                foreach($releaseDates[$r['code']] as $releaseDate){
                    $regionConsoles = $this->getReleaseDatesConsolesByGame($id, $releaseDate['id']);
                    $formulario->setFields('games_release_dates.release_date', 'Data de Lançamento', 'date', $releaseDate['release_date'], 3);
                    $formulario->setFields('games_release_dates_consoles.games_consoles_id', 'Consoles no Lançamento', 'multiple', (isset($regionConsoles[$r['code']])) ? $regionConsoles[$r['code']] : '', 9);
                    $formulario->setDisabled(false);
                    $formulario->setList($consoles->getConsolesForTable());
                    $formulario->setEK('games_release_dates_id', ['GamesReleaseDates', 'getLastId', null]);
                    $formulario->createGroupRow();

                    $formulario->setFields('games_companies_publishers.games_companies_id', 'Distribuidores', 'multiple', $Companies->getPublishersByGame($id, $r['code'], $releaseDate['id']), 12);
                    $formulario->setSource("api/gamesCompanies/autocomplete");
                    $formulario->setSearchable(true);
                    $formulario->setEK('games_release_dates_id', ['GamesReleaseDates', 'getLastId', null]);
                    $formulario->createGroupRow();
                    $formulario->createGroup($r['label'], $r['code'], 'games_release_dates.games_regions_id', $this->checkRegion($info->regions, $r['code']));
                }
            }else{
                $formulario->setFields('games_release_dates.release_date', 'Data de Lançamento', 'date', '', 3);
                $formulario->setFields('games_release_dates_consoles.games_consoles_id', 'Consoles no Lançamento', 'multiple', (isset($regionConsoles[$r['code']])) ? $regionConsoles[$r['code']] : '', 9);
                $formulario->setDisabled(false);
                $formulario->setList($consoles->getConsolesForTable());
                $formulario->setEK('games_release_dates_id', ['GamesReleaseDates', 'getLastId', null]);
                $formulario->createGroupRow();

                $formulario->setFields('games_companies_publishers.games_companies_id', 'Distribuidores', 'multiple', $Companies->getPublishersByGame($id, $r['code']), 12);
                $formulario->setSource("api/gamesCompanies/autocomplete");
                $formulario->setSearchable(true);
                $formulario->setEK('games_release_dates_id', ['GamesReleaseDates', 'getLastId', null]);
                $formulario->createGroupRow();
                $formulario->createGroup($r['label'], $r['code'], 'games_release_dates.games_regions_id', $this->checkRegion($info->regions, $r['code']));

            }
        }

        $formulario->createPanel('Localidade');

        $plataformas = $consoles->getConsolesForTable();
        // print_r($lista_boxes); 
        // echo 'dm: ' . $lista_boxes['main'][14];
        // die();
        foreach($plataformas as $p){
            $regCount = 0;
            foreach($regioes as $r){
                $lista_boxes = $this->getBoxesGames($id, $r['code']);
                $formulario->setFields('games_main_boxes.files_id', 'Capa ' . $r['label'], 'files', isset($lista_boxes['main'][$p['code']]) ? [$lista_boxes['main'][$p['code']]] : '', 6);
                $formulario->setMax(1);
                if($id > 0){
                    $formulario->setPath('/games/capas/' . $id . '/');    
                }else{
                    $formulario->setPath('/games/capas/{id}/');  
                }
                $formulario->setEK('games_regions_id', ['GamesRegions', 'getReturnId', $r['code']]);
                if($regCount == 1){
                    $formulario->createGroupRow();
                    $regCount = 0;
                }else{
                    $regCount++;
                }
            }
            $formulario->setFields('games_boxes.files_id', 'Outras Imagens da Capa', 'files', isset($lista_boxes[$p['code']]) ? $lista_boxes[$p['code']] : '', 6);
            $formulario->setMax(30);
            if($id > 0){
                $formulario->setPath('/games/capas/' . $id . '/');    
            }else{
                $formulario->setPath('/games/capas/{id}/');  
            }
            $formulario->createGroupRow();

            $formulario->createGroup($p['label'], $p['code'], 'games_boxes.games_consoles_id', $this->checkConsole($info->consoles, $p['code']));
        }
        $formulario->createPanel('Capas');

        $formulario->setFields('games_links.website', 'Website Oficial', 'text', (isset($info->links['website'])) ? $info->links['website'] : '', 4);
        $formulario->setPlaceholder("http://www...");
        $formulario->setSameRegister(true);

        $formulario->setFields('games_links.steam', 'Steam', 'text', (isset($info->links['steam'])) ? $info->links['steam'] : '', 4);
        $formulario->setPlaceholder("http://www...");
        $formulario->setSameRegister(true);

        $formulario->setFields('games_links.epic', 'Epic Store', 'text', (isset($info->links['epic'])) ? $info->links['epic'] : '', 4);
        $formulario->setPlaceholder("http://www...");
        $formulario->setSameRegister(true);
        $formulario->createRow();

        $formulario->setFields('games_links.apple_iphone', 'Apple Store (Iphone)', 'text', (isset($info->links['apple_iphone'])) ? $info->links['apple_iphone'] : '', 4);
        $formulario->setPlaceholder("http://www...");
        $formulario->setSameRegister(true);

        $formulario->setFields('games_links.apple_ipad', 'Apple Store (Ipad)', 'text', (isset($info->links['apple_ipad'])) ? $info->links['apple_ipad'] : '', 4);
        $formulario->setPlaceholder("http://www...");
        $formulario->setSameRegister(true);

        $formulario->setFields('games_links.android', 'Google Play', 'text', (isset($info->links['android'])) ? $info->links['android'] : '', 4);
        $formulario->setPlaceholder("http://www...");
        $formulario->setSameRegister(true);
        $formulario->createRow();

        $formulario->setFields('games_links.psn', 'PSN', 'text', (isset($info->links['psn'])) ? $info->links['psn'] : '', 4);
        $formulario->setPlaceholder("http://www...");
        $formulario->setSameRegister(true);

        $formulario->setFields('games_links.xbox_live', 'Xbox Live', 'text', (isset($info->links['xbox_live'])) ? $info->links['xbox_live'] : '', 4);
        $formulario->setPlaceholder("http://www...");
        $formulario->setSameRegister(true);

        $formulario->setFields('games_links.nintendo', 'Nintendo Store', 'text', (isset($info->links['nintendo'])) ? $info->links['nintendo'] : '', 4);
        $formulario->setPlaceholder("http://www...");
        $formulario->setSameRegister(true);
        $formulario->createRow();

        $formulario->createPanel('Online Stores');

        // $formulario->createPanel('Preços');
        $formulario->afterSave('Games', 'autoUpdate', $id);

        return response()->json($formulario->getJson());
    }

    public function restaurar()
    {
        // SQL GAMES
        // INSERT INTO nibel_api.games_characters_jobs (`id`, `title`, `title_eng`) SELECT id_game_personagem_job, gaj_nome, gaj_nome_original FROM gamers_cafe_oficial.game_personagem_job

        // SQL GAMES SERIES
        // INSERT INTO nibel_api.games_series (id, users_id, title, description, cover, logo) SELECT id_game_seriado, id_usuario_inclusao, gas_nome, gas_descricao, gas_capa, gas_logo FROM gamerscafeoficial.game_seriado

        // SQL GAMES CATEGORIES
        // INSERT INTO nibel_api.games_categories (id, games_categories_group_id, title) SELECT id_game_categoria, id_game_categoria_setor, cag_nome FROM gamerscafeoficial.game_categoria

        // SQL GAMES CATEGORIES
        // INSERT INTO nibel_api.games_categories (id, games_categories_group_id, title) SELECT id_game_categoria, id_game_categoria_setor, cag_nome FROM gamerscafeoficial.game_categoria
    }
}
