<?php

namespace App\Http\Controllers\API\system;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; 
use Illuminate\Support\Facades\DB;
use App\SystemMenus;
use App\SystemMenusPages;
use App\SystemModules;
use App\Http\Controllers\API\ListagemController;
use App\Http\Controllers\API\FormController;
use App\Http\Controllers\API\news\NewsController;
use App\SystemMicropanels;
use App\SystemAccess;
use App\SearchConsole;
use App\Reactions;
use App\User;
use App\Games;
use App\GamesAccessories;
use App\GamesArmors;
use App\GamesLocations;
use App\GamesCharacters;
use App\GamesWeapons;
use App\GamesItens;
use App\GamesEnemies;
use App\SystemMicropanelsFields;
use App\Trophies;

class SystemController extends Controller
{
    public $successStatus = 200;

        /** 
     * login api 
     * 
     * @return \Illuminate\Http\Response 
     */ 
    public function submenu($parentId)
    { 
        $menus = DB::table('system_menus')->select(DB::raw("system_menus.id, system_menus.system_menus_parent, system_menus.title, system_menus.icone, CONCAT('/',system_modules.path, '/', system_menus.url) as url, system_menus.description, system_menus.order"))
                                           ->join('system_modules', 'system_modules.id', '=', 'system_menus.system_modules_id')
                                           ->where('system_menus.active', '=', '1')
                                           ->where('system_menus.system_menus_parent', '=', $parentId)
                                           ->orderBy('order')
                                           ->get();
        if(count($menus) > 0){
            foreach($menus as $menu){

                $menu->submenu = $this->submenu($menu->id);
                $retorno[] = $menu;
    
            }             
            return $retorno;
        }else{
            return false;
        }

    }

    public function menus()
    {
        $table       = 'system_menus';
        $filtro      = request('filter');
        $campos      = ['system_menus.id', 'system_menus.title', 'system_menus.description', 'system_menus.url', 'system_menus.order', 'system_menus.model', 'system_menus.active', ['DB::raw' => '(SELECT title FROM system_menus sm WHERE sm.id = system_menus.system_menus_parent) as parent_title']];

        $listagem    = new ListagemController($table);
        $listagem->setFields    ($campos);
        $listagem->setListFields('id', 'Id', 'id', true, '6%');
        $listagem->setListFields('title', 'Menu', ['title', 'description'], true, false, false, false, 'main-data');
        $listagem->setListFields('parent_title', 'Menu Pai', 'parent_title', true, '210px');
        $listagem->setListFields('url', 'URL', 'url', true, '230px');
        $listagem->setListFields('model', 'Model', 'model', true, '200px');
        $listagem->setListFields('order', 'Ordem', 'order', true, '110px', false);
        $listagem->setListFields('active', 'Ativo', 'active', true, '110px');
        $listagem->setListFields('nibelActions', '<i class="fab fa-buffer"></i>', ['edit', 'delete'], false, '100px');
        if(!empty($filtro)){
            $where = [];
            if(isset($filtro['search'])){
                $where['search'] = [
                                    ['where'    => [$table . '.title', 'LIKE', $filtro['search'] . '%']],
                                    ['orWhere'  => [$table . '.description', 'LIKE', $filtro['search'] . '%']],
                                    ['orWhere'  => [$table . '.url', 'LIKE', $filtro['search'] . '%']],
                                ];
            }
            $listagem->setWhere($where);
        }

        $retorno  = $listagem->listagem(request('page'), request('pageSize'), request('orderBy'), request('order'));
        return response()->json($retorno);
    }

    public function menu($menuAtual = '')
    { 

        $menus = DB::table('system_menus')->select(DB::raw("system_menus.id, system_menus.system_menus_parent, system_menus.title, system_menus.icone, CONCAT('/',system_modules.path, '/', system_menus.url) as url, system_menus.description, system_menus.order"))
                                           ->join('system_modules', 'system_modules.id', '=', 'system_menus.system_modules_id')
                                           ->where('system_menus.active', '=', '1')
                                           ->where('system_menus.system_menus_parent', '=', 0)
                                           ->orderBy('order')
                                           ->get();
        $retorno = [];
        foreach($menus as $menu){

            $menu->submenu = $this->submenu($menu->id);
            $retorno['Menu'][] = $menu;

        } 
        if($menuAtual == '' || $menuAtual == 'undefined'){
            $retorno['Selected'] = array(1,4);
        }else{

            $parent = DB::table('system_menus')->select(DB::raw("system_menus.id, system_menus.system_menus_parent"))
                                                ->where('system_menus.url', 'LIKE', $menuAtual)
                                                ->orderBy('order')
                                                ->get();


            foreach($parent as $p){

                $intParent = $p->system_menus_parent;
                $menusAtivos[] = $p->id;
    
            } 
    
            while($intParent > 0){

                $check = 0;

                $parentAux = DB::table('system_menus')->select(DB::raw("system_menus.id, system_menus.system_menus_parent"))
                                                        ->where('system_menus.id', '=', $intParent)
                                                        ->orderBy('order')
                                                        ->get();

                foreach($parentAux as $pa){

                    $menusAtivos[] = $pa->id;
                    // echo $pa->system_menus_parent; die();
                    $check = $pa->system_menus_parent;
            
                }

                $intParent = $check;

            }

            $retorno['Selected'] = $menusAtivos;

        }

        return response()->json($retorno, $this->successStatus); 
        
    }

    public function breadcrumbs($menuId, $retorno = [])
    {
        $menus = DB::table('system_menus')->select(DB::raw("system_menus.id, system_menus.system_menus_parent, system_menus.title, system_menus.icone, CONCAT('/',system_modules.path, '/', system_menus.url) as url, system_menus.description, system_menus.order"))
                                           ->join('system_modules', 'system_modules.id', '=', 'system_menus.system_modules_id')
                                           ->where('system_menus.active', '=', '1')
                                           ->where('system_menus.id', '=', $menuId)
                                           ->orderBy('order')
                                           ->get();

        foreach($menus as $menu){

            $retorno[] = array('title' => $menu->title, 'icon' => $menu->icone, 'link' => $menu->url);
            if($menu->system_menus_parent > 0){

                return $this->breadcrumbs($menu->system_menus_parent, $retorno);

            }

        } 

        $retorno[] = array('title' => 'Home', 'icon' => 'fas fa-home', 'link' => '');

        $retorno = array_reverse($retorno);

        return $retorno; 
    }

    public function pages($module, $menu)
    { 
 
        $configs = DB::table('system_menus_pages')->select(DB::raw("system_menus_pages.id, system_menus_pages.title, system_menus_pages.system_menus_id, system_menus_pages.subtitle, system_menus_pages.actions, system_menus_pages.title_singular, system_menus_pages.search_placeholder, system_menus_pages.api_main_url, system_menus_pages.api_form_url, system_menus_pages.active, system_modules.main_color, CONCAT('/', system_modules.path, '/', system_menus.url) as url"))
                                                   ->join('system_menus', 'system_menus.id', '=', 'system_menus_pages.system_menus_id')
                                                   ->join('system_modules', 'system_modules.id', '=', 'system_menus.system_modules_id')
                                                   ->where('system_menus_pages.active', '=', '1')
                                                   ->where('system_menus.url', '=', $menu)
                                                   ->where('system_modules.path', '=', $module)
                                                   ->get();
        $retorno = [];

        foreach($configs as $config){

            $config->breadcrumbs = $this->breadcrumbs($config->system_menus_id);
            $config->editor      = $this->editorConfigs();
            $retorno[] = $config;

        } 

        return response()->json($retorno, $this-> successStatus);        
        
    }

    public function editorConfigs(){
        $retorno = array(
                        'plugins'   => array('advlist emoticons autoresize autolink lists link image charmap print preview anchor', 'searchreplace visualblocks code fullscreen', 'insertdatetime media table contextmenu paste code image media imagetools codesample pagebreak noneditable'),
                        'menubar'   => false,
                        'statusbar' => false,
                        'draggable_modal' => true,
                        'autoresize_on_init' => false,
                        // 'contextmenu' => 'bold italic | link removeformat',
                        'icons' => 'thin',
                        'noneditable_noneditable_class' => 'mceNonEditable',
                        'noneditable_editable_class' => 'mceEditable',
                        // 'theme' => 'advanced',
                        'content_css' => 'http://localhost/ffcrystal/resources/css/tinymce-custom.css', 
                        'content_css_cors' => true,
                        'content_style' => '.enemy-block-out{display: inline-block; width: calc(100% - 22px); border: 1px dashed #70cfeb; margin-bottom: 1rem; text-align: center; text-transform: uppercase; font-size: 12px; padding: 10px; color: #70cfeb;} .title-special{ font-family: \'Roboto Condensed\', Arial; font-weight: 600; position: relative; margin-top: 30px; float: left; width: 100%; } .message-tip::after, .message-info::after{ content: \'Dica\'; color: #be4444; border: 1px solid #fed5d8; padding: 2px 20px; border-radius: 25px; background-color: #FFFFFF; font-size: 13px; position: absolute; left: calc(50% - 35px); top: -14px; } .message-info::after{ content: \'Info\'; color: #7a79c1; border: 1px solid #cfd6fd; } .message-tip, .message-info{ margin-left: 20px; margin-right: 20px; background: #fed5d8; padding: 10px 22px; border-radius: 5px; color: #be4444; position: relative; min-width: calc(100% - 84px);  display: inline-block;} .message-info{ background: #cfd6fd; color: #7a79c1; } .trophy-block-out{ position: relative; border: 1px dashed #ff9646; padding: 10px 10px; margin-bottom: 30px; color: #ff9646; width: calc(100% - 22px); display:inline-block; font-size:12px; text-transform: uppercase; text-align: center; } .tox .tox-edit-area__iframe {margin-left: auto; margin-right: auto; position: relative;} .group-image .label .ref-label{font-size: 13px; text-indent: 0; left: 0; bottom: 0px; float: left; background: #232b35; padding: 0px 6px; border-radius: 4px; color: #26d8ed; margin-right: 11px;} .group-image .secundary-images .box-flex-holder{width:100%;} .group-image .secundary-images .box-image.selected{box-shadow: inset 0 0 0 2px #26d8ed;} .group-image .counter{position: absolute; font-size: 13px; text-indent: 0; left: 0; bottom: 0px; float: left; background: #26d8ed; padding: 2px 8px; border-radius: 0 4px 0 4px; color: #FFF;} .group-image .type-2 .secundary-images{padding-left: 15px; padding-right: 15px; width: calc(100% - 30px);} .label{ float: left; position:relative; width: calc(100% - 30px); color: #f3f7f9; font-size: 14px; margin-top: 15px; background: #2e3946; border-radius: 0 0 5px 5px; padding: 10px 15px;} .group-image .type-2{background-color: #384656; border-radius: 5px; float: left; width: 100%;} .group-image .main-image img, .group-image .secundary-images img{ max-width: 100%; border-radius: 5px; float: left;} .group-image .type-2 .main-image img{max-width: calc(100% - 4px); border: 2px solid #26d8ed;} .group-image .secundary-images, .group-image .main-image{ float: left; width: 100%; position:relative } .group-image .main-image{ margin-bottom: 15px; text-align:center } .group-image .secundary-images a{ width:100%; }  .group-image .secundary-images .box-image{ position: relative; background-repeat:no-repeat; background-position:center top; background-size:cover; padding-top:45%; width:100%; border-radius:5px; float: left; text-indent: -9999px; } .group-image .secundary-images{ display: flex; /* flex-wrap: wrap; */ gap: 15px; } .group-image{ float: left; width: 100%; margin-bottom: 25px; } a, a:active, a:visited, a:focus {color: #04bed4; text-decoration: none !important;} .quote-right{ font-size: 1.4rem; text-align: left; padding-right: 0rem; padding-left: 2rem; margin-left: 2rem; line-height: 1.8rem; font-weight: 600; letter-spacing: -.0625rem; border-left: 2px solid #dbe6ea; float: right; max-width: 40%; margin-top:0 }  .quote-left{ margin-top:0; font-size: 1.4rem; text-align: left; padding-left: 0rem; padding-right: 2rem; margin-right: 2rem; line-height: 1.8rem; font-weight: 600; letter-spacing: -.0625rem; border-right: 2px solid #dbe6ea; float: left; max-width: 40%; } .quote{font-size: 1.5rem; text-align: left; padding-left: 2rem; padding-right: 2rem; line-height: 2rem; font-weight: 600; letter-spacing: -.0625rem; border-top: 2px solid #dbe6ea; padding-top: 1rem; border-bottom: 2px solid #dbe6ea; padding-bottom: 1rem;} .mce-preview-object.mce-object-iframe, iframe{width:100% !important; border-radius: 5px; overflow: hidden;} ::-webkit-scrollbar {width: 6px; height: 6px; } ::-webkit-scrollbar-track { box-shadow: inset 0 0 3px rgba(0, 0, 0, 0.1); background: #f1f1f3;} ::-webkit-scrollbar-thumb {background-color: rgba(112, 128, 144, 0.4); border-radius: 10px;} body {padding-left: 70px !important; padding-right: 70px !important; font-family: Roboto, Arimo,Helvetica Neue,Helvetica,Arial,sans-serif; color: #232b36; line-height: 1.7; font-size: 16px; } figure{margin-left:0; margin-right:0; text-align: center;} .img-left img, .img-right img, .img-center img{ max-width: 100%; border-radius: 5px; } .img-center figcaption, .img-right figcaption, .img-left figcaption{ text-align: center; width: 100%; color: #a3b3bb; font-size: 14px; margin-top: 4px; } .artigo-corpo .texto .img-center{ width: 100%; } .img-left{ width: 30%; float: left; margin-right: 28px; margin-top: 5px; } .img-right{ width: 30%; float: right; margin-left: 28px; margin-top: 5px; } a, a:hover, a:visited, a:active{text-decoration:none} .img-left{ width: calc(30% + 100px); margin-left: -50px; } .img-right{ width: calc(30% + 100px); margin-right: -50px; } .texto { padding-left: 50px; padding-right: 50px; } .group-image{ width: calc(100% + 94px); margin-bottom: 25px; margin-left: -50px; } .message-tip, .message-info{ margin-left: -50px; width: calc(100% + 50px); margin-right: 0; } .trophy-block{ width: calc(100% + 100px); margin-left: -50px; } .trophy-block-out{width: calc(100% + 72px); margin-left: -50px;} .group-image .multiple-main-image a img{ max-width: 100%; border-radius: 5px; } .group-image .multiple-main-image a{ width: 100%; } .group-image .multiple-main-image{ display: flex; gap: 15px; }',
                        // 'height' => 600,
                        'skin' => 'naked',
                        'formats' => [
                            'h1' => ['block' => 'h1', 'classes' => 'texto_h1'],
                            'h2' => ['block' => 'h2', 'classes' => 'texto_h2'],
                            'h3' => ['block' => 'h3', 'classes' => 'texto_h3'],
                            'h4' => ['block' => 'h4', 'classes' => 'texto_h4']
                        ],
                        'style_formats' => [
                            ['title' => 'H1', 'format' => 'h1'],
                            ['title' => 'H2', 'format' => 'h2'],
                            ['title' => 'H3', 'format' => 'h3'],
                            ['title' => 'H4', 'format' => 'h4'],
                            ['title' => 'Blocos', 'items' => [
                                ['title' => 'Código', 'format' => 'code'],
                                ['title' => 'Pre', 'format' => 'pre'],
                                ['title' => 'Citação', 'format' => 'blockquote']
                            ]],
                            ['title' => 'Imagens', 'items' => [
                                ['title' => 'À esquerda', 'icon' => 'image', 'block' => 'figure', 'selector' => 'figure', 'exact'  => true, 'classes' => 'img-left'],
                                ['title' => 'À direita', 'icon' => 'image', 'block' => 'figure', 'selector' => 'figure', 'exact'  => true, 'classes' => 'img-right'],
                                ['title' => 'Centralizada', 'icon' => 'image', 'block' => 'figure', 'selector' => 'figure', 'exact'  => true, 'classes' => 'img-center']
                            ]],
                            ['title' => 'Especiais', 'items' => [
                                ['title' => 'Título Destaque H3', 'block' => 'h3', 'exact'  => true, 'classes' => 'title-special', 'merge_siblings' => true],
                                ['title' => 'Título Destaque H4', 'block' => 'h4', 'exact'  => true, 'classes' => 'title-special', 'merge_siblings' => true],
                                ['title' => 'Citação', 'block' => 'p', 'exact'  => true, 'classes' => 'quote', 'merge_siblings' => true],
                                ['title' => 'Citação Esquerda', 'block' => 'p', 'exact'  => true, 'classes' => 'quote-left', 'merge_siblings' => true],
                                ['title' => 'Citação Direita', 'block' => 'p', 'exact'  => true, 'classes' => 'quote-right', 'merge_siblings' => true],
                            ]],
                            ['title' => 'Mensagens', 'items' => [
                                ['title' => 'Informação', 'block' => 'p', 'exact'  => true, 'classes' => 'message-info', 'merge_siblings' => true],
                                ['title' => 'Dica', 'block' => 'p', 'exact'  => true, 'classes' => 'message-tip', 'merge_siblings' => true],
                            ]]
                        ],
                        // 'style_formats_merge' => false,
                        'min_height' => 100,
                        'max_height' => 1300,
                        // 'toolbar_location' => 'bottom',
                        // 'toolbar_mode' => 'floating',
                        // 'inline' => false,
                        // 'toolbar_persist' => false,
                        'toolbar_groups' => [
                            'formatgroup' => [
                                'icon' => 'format',
                                'tooltip' => 'Formatting',
                                'items' => 'bold italic underline strikethrough | forecolor backcolor | fontsizeselect | removeformat'
                            ],
                            'paragraphgroup' => [
                                'icon' => 'paragraph',
                                'tooltip' => 'Paragraph format',
                                'items' => 'styleselect | lineheight | bullist numlist | alignleft aligncenter alignright alignjustify'
                            ],
                            'insertgroup' => [
                                'icon' => 'plus',
                                'tooltip' => 'Insert',
                                'items' => 'link emoticons table image media | code codesample'
                            ]
                        ],
                        'toolbar' => 'formatgroup paragraphgroup insertgroup | crystalGallery crystalMentions crystalTrophies'
                   );

        return $retorno;
    }

    public function mentions($area, $query){
        $retorno      = [];
        $miniGen      = new NewsController();
        $formulario   = new FormController();
        $mGames       = new Games();
        $mPersonagens = new GamesCharacters();
        $mLocais      = new GamesLocations();
        $mWeapons     = new GamesWeapons();
        $mAccessories = new GamesAccessories();
        $mArmors      = new GamesArmors();
        $mItens       = new GamesItens();
        $mInimigos    = new GamesEnemies();
        if($area == 'Tudo' || $area == 'Games'){
            $resultado    = $mGames->mention($query);
            foreach($resultado as $key => $game){
                if($key < 9){
                    $retorno[] = $game;
                }
            }    
        }
        if($area == 'Tudo' || $area == 'Personagens'){
            $resultadoP   = $mPersonagens->mention($query);
            foreach($resultadoP as $key => $personagem){
                if($key < 9){
                    $retorno[] = $personagem;
                }
            }
    
        }
        if($area == 'Tudo' || $area == 'Locais'){
            $resultadoL   = $mLocais->mention($query);
            
            foreach($resultadoL as $key => $local){
                if($key < 9){
                    $retorno[] = $local;
                }
            }    
        }
        if($area == 'Tudo' || $area == 'Armas'){
            $resultadoW   = $mWeapons->mention($query);
            foreach($resultadoW as $key => $weapon){
                if($key < 9){
                    $retorno[] = $weapon;
                }
            }    
        }
        if($area == 'Tudo' || $area == 'Acessórios'){
            $resultadoW   = $mAccessories->mention($query);
            foreach($resultadoW as $key => $accessories){
                if($key < 9){
                    $retorno[] = $accessories;
                }
            }    
        }
        if($area == 'Tudo' || $area == 'Equipamentos'){
            $resultadoW   = $mArmors->mention($query);
            foreach($resultadoW as $key => $armor){
                if($key < 9){
                    $retorno[] = $armor;
                }
            }    
        }
        if($area == 'Tudo' || $area == 'Itens'){
            $resultadoI   = $mItens->mention($query);
            foreach($resultadoI as $key => $item){
                if($key < 9){
                    $retorno[] = $item;
                }
            }    
        }
        if($area == 'Tudo' || $area == 'Inimigos'){
            $resultadoE   = $mInimigos->mention($query);
            foreach($resultadoE as $key => $inimigo){
                if($key < 9){
                    $retorno[] = $inimigo;
                }
            }    
        }
                
        foreach($retorno as $k => $item){
            if($item->poster > 0){
                $retorno[$k]->img = $miniGen->miniatura($item->poster, 200, 300);
            }
            if($item->type == 'Personagem'){
                $retorno[$k]->url = $item->url . '/personagens/' . $formulario->url_slug($item->name) . '/' . $item->id . '/';
            }
            if($item->type == 'Local'){
                $retorno[$k]->url = $item->url . '/locais/' . $formulario->url_slug($item->name) . '/' . $item->id . '/';
            }
            if($item->type == 'Arma'){
                $retorno[$k]->url = $item->url . '/armas/' . $formulario->url_slug($item->name) . '/' . $item->id . '/';
            }
            if($item->type == 'Acessórios'){
                $retorno[$k]->url = $item->url . '/acessorios/' . $formulario->url_slug($item->name) . '/' . $item->id . '/';
            }
            if($item->type == 'Equipamentos'){
                $retorno[$k]->url = $item->url . '/equipamentos/' . $formulario->url_slug($item->name) . '/' . $item->id . '/';
            }
            if($item->type == 'Item'){
                $retorno[$k]->url = $item->url . '/itens/' . $formulario->url_slug($item->name) . '/' . $item->id . '/';
            }
            if($item->type == 'Inimigo'){
                $retorno[$k]->url = $item->url . '/inimigos/' . $formulario->url_slug($item->name) . '/' . $item->id . '/';
            }
        }

        return response()->json($retorno);
    }

    public function trophies($query){
        $retorno      = [];
        $mGames       = new Games();
        $mTrophies    = new Trophies();
        $miniGen      = new NewsController();
        $formulario   = new FormController();
        $resultado    = $mTrophies->mention($query);
        
        foreach($resultado as $key => $game){
            if($key < 9){
                $retorno[] = $game;
            }
        }

        foreach($retorno as $k => $item){
            if($item->image > 0){
                $retorno[$k]->img = $miniGen->miniatura($item->image, 100, 100);
                $retorno[$k]->title_slug = $formulario->url_slug($item->name_en);
            }
        }

        return response()->json($retorno);
    }

    public function loadFields($table){
        $columns  = DB::getSchemaBuilder()->getColumnListing($table);
        $obj      = [];

        foreach($columns as $column){
            $obj[] = ['code' => $column, 'label' => $column];
        }

        return $obj;

    }

    public function micropanelsForm($id = 0)
    {
        $Micropanels  = new SystemMicropanels();
        $MPFields     = new SystemMicropanelsFields();
        $table        = $Micropanels->getTable();            
        $table_fields = $MPFields->getTable();

        $tables_select = DB::select('SHOW TABLES');
        $_list_tables = [];
        foreach($tables_select as $table_list)
        {
            // print_r($table);
            $_list_tables[] = ['code' => $table_list->Tables_in_nibel_api, 'label' => $table_list->Tables_in_nibel_api];
        }        
        
        $formulario = new FormController();
        $formulario->builder();
        $info       = $formulario->getFieldsTable($id, $table, $Micropanels);
        $infoFields = $MPFields->getDataByMicropanel($id);

        $formulario->setFields($table . '.title', 'Título', 'text', $info->title, 3, true);
        $formulario->setFields($table . '.subtitle', 'Subtítulo', 'text', $info->subtitle, 3, true);
        $formulario->setFields($table . ".table_name", 'Tabela', 'select', (isset($info->table_name)) ? ['code' => $info->table_name, 'label' =>$info->table_name] : '', 3, true);
        $formulario->setList($_list_tables);
        $formulario->setOnChange('loadFields');
        $formulario->setFields($table . ".primary_key", 'Chave Primária', 'select', (isset($info->primary_key)) ? ['code' => $info->primary_key, 'label' =>$info->primary_key] : '', 3, true);
        $formulario->setList([]);
        $formulario->createRow();

        $formulario->setFields($table_fields . ".field[0]", 'Campo', 'select', (isset($infoFields[0]->field)) ? ['code' => $infoFields[0]->field, 'label' =>$infoFields[0]->field] : '', 2, true);
        $formulario->setList([]);
        $formulario->setFields($table_fields . ".name[0]", 'Nome', 'text', (isset($infoFields[0])) ? $infoFields[0]->name : '', 2, true);
        $formulario->setFields($table_fields . ".type[0]", 'Tipo', 'select', (isset($infoFields[0]->type)) ? ['code' => $infoFields[0]->type, 'label' =>$infoFields[0]->type] : '', 2, true);
        $formulario->setList([['code'=>'text', 'label'=>'Text'], ['code'=>'autocomplete', 'label'=>'Autocomplete']]);
        $formulario->setFields($table_fields . ".required[0]", 'Obrigatório', 'select', (isset($infoFields[0]->required)) ? ['code' => $infoFields[0]->required, 'label' =>($infoFields[0]->required === 0) ? 'False' : 'True'] : '', 2, true);
        $formulario->setList([['code'=>1, 'label'=>'True'], ['code'=>0, 'label'=>'False']]);
        $formulario->setFields($table_fields . ".source[0]", 'Source', 'text', (isset($infoFields[0])) ? $infoFields[0]->source : '', 2);
        $formulario->createRow();


        $formulario->setFields($table_fields . ".field[1]", 'Campo', 'select', (isset($infoFields[1]->field)) ? ['code' => $infoFields[1]->field, 'label' =>$infoFields[1]->field] : '', 2);
        $formulario->setList([]);
        $formulario->setFields($table_fields . ".name[1]", 'Nome', 'text', (isset($infoFields[1])) ? $infoFields[1]->name : '', 2);
        $formulario->setFields($table_fields . ".type[1]", 'Tipo', 'select', (isset($infoFields[1]->type)) ? ['code' => $infoFields[1]->type, 'label' =>$infoFields[1]->type] : '', 2);
        $formulario->setList([['code'=>'text', 'label'=>'Text'], ['code'=>'autocomplete', 'label'=>'Autocomplete']]);
        $formulario->setFields($table_fields . ".required[1]", 'Obrigatório', 'select', (isset($infoFields[1]->required)) ? ['code' => $infoFields[1]->required, 'label' =>($infoFields[1]->required === 0) ? 'False' : 'True'] : '', 2);
        $formulario->setList([['code'=>1, 'label'=>'True'], ['code'=>0, 'label'=>'False']]);
        $formulario->setFields($table_fields . ".source[1]", 'Source', 'text', (isset($infoFields[1])) ? $infoFields[1]->source : '', 2);
        $formulario->createRow();        
        // $formulario->createGroupRow();
        // $formulario->createGroup('Campo 1');
               
        // $formulario->setFields($table_fields . ".title", 'Campo', 'select', (isset($infoFields[1]->title)) ? ['code' => $infoFields[0]->title, 'label' =>$infoFields[0]->title] : '', 3, true);
        // $formulario->setList([]);
        // $formulario->setFields($table_fields . ".type", 'Tipo', 'select', (isset($infoFields[1]->type)) ? ['code' => $infoFields[1]->type, 'label' =>$infoFields[1]->type] : '', 3, true);
        // $formulario->setList([['code'=>'text', 'label'=>'Text'], ['code'=>'autocomplete', 'label'=>'Autocomplete']]);
        // $formulario->setFields($table_fields . ".required", 'Obrigatório', 'select', (isset($infoFields[1]->required)) ? ['code' => $infoFields[1]->required, 'label' =>($infoFields[1]->required === 0) ? 'False' : 'True'] : '', 3, true);
        // $formulario->setList([['code'=>1, 'label'=>'True'], ['code'=>0, 'label'=>'False']]);
        // $formulario->setFields($table_fields . ".source", 'Source', 'text', (isset($infoFields[1]->source)) ? ['code' => $infoFields[1]->source, 'label' =>$info->source] : '', 3);
        // $formulario->createGroupRow();
        // $formulario->createGroup('Campo 2');
               
        $formulario->setFields($table . ".active", 'Ativo', 'bool', $info->active, 12);
        $formulario->createRow();
        
        $formulario->createPanel('Criar Micropanel');

        return response()->json($formulario->getJson());
    }

    public function micropanelsList(Request $request)
    {
        $table   = 'system_micropanels';
        $filtro  = request('filter');
        $campos  = [$table . '.id', $table . '.title', $table . '.subtitle', $table . '.table_name', $table . '.primary_key', $table . '.field', $table . '.active'];
        $order   = request('orderBy');
        if(empty(request('orderBy'))){
            $order = 'table_name';
        }
        
        $listagem    = new ListagemController($table);
        $listagem->setFields    ($campos);
        $listagem->setListFields('id', 'Id', 'id', true, '6%');
        $listagem->setListFields('title', 'Título', ['title', 'subtitle'], true, false, false, false, 'main-data');
        $listagem->setListFields('table_name', 'Tabela', 'table_name', true, false, false, false, 'main-data');
        $listagem->setListFields('primary_key', 'Chave Primária', 'primary_key', true, '210px', false);
        $listagem->setListFields('field', 'Campo', 'field', true, '210px', false);
        $listagem->setListFields('active', 'Ativo', 'active', true, '110px');
        $listagem->setListFields('nibelActions', '<i class="fab fa-buffer"></i>', ['edit', 'delete'], false, '100px');
        if(!empty($filtro)){
            $where = [];
            if(isset($filtro['search'])){
                $where['search'] = [
                                    ['where'    => [$table . '.table_name', 'LIKE', $filtro['search'] . '%']],
                                    ['orWhere'  => [$table . '.primary_key', 'LIKE', $filtro['search'] . '%']],
                                    ['orWhere'  => [$table . '.field', 'LIKE', $filtro['search'] . '%']],
                                ];
            }
            $listagem->setWhere($where);
        }

        $retorno  = $listagem->listagem(request('page'), request('pageSize'), $order, request('order'));
        return response()->json($retorno);
    }    

    public function pageList(Request $request)
    {
        $table       = 'system_menus_pages';
        $filtro      = request('filter');
        $campos      = [$table . '.id', $table . '.title', $table . '.subtitle', $table . '.actions', $table . '.title_singular', $table . '.search_placeholder', $table . '.api_main_url', $table . '.active', 'system_menus.title as menu'];
        $join        = [['system_menus', 'system_menus.id', '=', 'system_menus_pages.system_menus_id']];
        
        $listagem    = new ListagemController($table);
        $listagem->setFields    ($campos);
        $listagem->setJoin      ($join);
        $listagem->setListFields('id', 'Id', 'id', true, '6%');
        $listagem->setListFields('title', 'Página', ['title', 'subtitle'], true, false, false, false, 'main-data');
        $listagem->setListFields('api_main_url', 'URL API', 'api_main_url', true, '210px', false);
        $listagem->setListFields('menu', 'Menu', 'menu', true, '210px', false);
        $listagem->setListFields('active', 'Ativo', 'active', true, '110px');
        $listagem->setListFields('nibelActions', '<i class="fab fa-buffer"></i>', ['edit', 'delete'], false, '100px');
        if(!empty($filtro)){
            $where = [];
            if(isset($filtro['search'])){
                $where['search'] = [
                                    ['where'    => [$table . '.title', 'LIKE', $filtro['search'] . '%']],
                                    ['orWhere'  => [$table . '.subtitle', 'LIKE', $filtro['search'] . '%']],
                                    ['orWhere'  => [$table . '.api_main_url', 'LIKE', $filtro['search'] . '%']],
                                ];
            }
            $listagem->setWhere($where);
        }

        $retorno  = $listagem->listagem(request('page'), request('pageSize'), request('orderBy'), request('order'));
        return response()->json($retorno);
    }    

    public function modules()
    { 
        if (Auth::check()) {
            $retorno = DB::table('system_modules')->select('id', 'title', 'path')->get();
            return response()->json(['Modules' => $retorno], $this-> successStatus); 
        }else{
            return response()->json(['error'=>'Unauthorized'], 401); 
        }
    }

    public function modulesList()
    { 
        
        $table       = 'system_modules';
        $filtro      = request('filter');
        $campos      = [$table . '.id', $table . '.title', $table . '.path', $table . '.main_color', $table . '.active'];
        
        $listagem    = new ListagemController($table);
        $listagem->setFields    ($campos);
        $listagem->setListFields('id', 'Id', 'id', true, '6%');
        $listagem->setListFields('title', 'Módulo', 'title', true, false, false, false, 'main-data');
        $listagem->setListFields('path', 'Path', 'path', true, '210px', false);
        $listagem->setListFields('active', 'Ativo', 'active', true, '110px');
        $listagem->setListFields('nibelActions', '<i class="fab fa-buffer"></i>', ['edit', 'delete'], false, '100px');
        if(!empty($filtro)){
            $where = [];
            if(isset($filtro['search'])){
                $where['search'] = [
                                    ['where'    => [$table . '.title', 'LIKE', $filtro['search'] . '%']],
                                    ['orWhere'  => [$table . '.path', 'LIKE', $filtro['search'] . '%']],
                                ];
            }
            $listagem->setWhere($where);
        }

        $retorno  = $listagem->listagem(request('page'), request('pageSize'), request('orderBy'), request('order'));
        return response()->json($retorno);
    }

    public function users()
    { 

        $retorno = DB::table('system_users')->select('id', 'title')->get();
        return response()->json(['Users' => $retorno], $this-> successStatus); 
        
    }

    public function menuWithParentsSelect($id = 0, $getVal = false)
    {
        $Menus   = new SystemMenus();
        $lista   = $Menus->getSystemMenusWithParents();
        $retorno = [];
        $select  = [];
        foreach($lista as $menu){
            
            if($menu->system_menus_parent == 0){
                $retorno[] = ['label' => $menu->label, 'code'  => $menu->code]; 
                foreach($lista as $menu2){
                    if($menu2->system_menus_parent == $menu->code){
                        $retorno[] = ['label' => '— ' . $menu2->label, 'code'  => $menu2->code]; 
                        foreach($lista as $menu3){
                            if($menu3->system_menus_parent == $menu2->code){
                                $retorno[] = ['label' => '—— ' . $menu3->label, 'code'  => $menu3->code]; 
                            }                    
                        }
                    }
                    
                }
    
            }
            if($menu->code == $id){
                $select = ['label' => $menu->label, 'code'  => $menu->code];
            }

        }

        if($id > 0) {
            return $select;
        }else{
            if($getVal == false){
                return $retorno;
            }
        }
    }

    public function formMenu($id = 0)
    {
        $Menus       = new SystemMenus();
        $Modules     = new SystemModules();
        $table       = $Menus->getTable();            

        if($id > 0){
            $info = $Menus->getMenu($id);
            if(is_null($info)){
                $columns  = DB::getSchemaBuilder()->getColumnListing($table);
                $obj      = [];

                foreach($columns as $column){
                    $obj[$column] = '';
                }

                $info = (object)$obj;
                $info->system_modules_title = '';
            }
            
        }else{
            $columns  = DB::getSchemaBuilder()->getColumnListing($table);
            $obj      = [];

            foreach($columns as $column){
                $obj[$column] = '';
            }

            $info = (object)$obj;
            $info->system_modules_title = '';
        }
        
        $formulario = new FormController();
        $formulario->builder();

        $formulario->setFields($table . ".system_modules_id", 'Módulo', 'select', (isset($info->system_modules_id)) ? ['code' => $info->system_modules_id, 'label' =>$info->system_modules_title] : '', 4, true);
        $formulario->setList($Modules->getSystemModulesForTable());
        $formulario->setFields($table . ".system_menus_parent", 'Menu Pai', 'select', (isset($info->system_menus_parent)) ? $this->menuWithParentsSelect($info->system_menus_parent, true) : '', 4);
        $formulario->setList($this->menuWithParentsSelect());
        $formulario->setFields($table . ".title", 'Título', 'text', $info->title, 4, true);
        $formulario->setMaxLength(250);
        $formulario->createRow();

        $formulario->setFields($table . ".order", 'Order', 'text', $info->order, 2, true);
        $formulario->setMaxLength(100);
        $formulario->setFields($table . ".model", 'Model', 'text', $info->model, 2);
        $formulario->setMaxLength(30);
        $formulario->setFields($table . ".icone", 'Ícone', 'text', $info->icone, 4);
        $formulario->setMaxLength(100);
        $formulario->setFields($table . ".url", 'URL', 'text', $info->url, 4);
        $formulario->setMaxLength(100);
        $formulario->createRow();
        
        $formulario->setFields($table . ".description", 'Descrição', 'textarea', $info->description, 12);
        $formulario->setMaxLength(60);
        $formulario->createRow();
               
        $formulario->setFields($table . ".active", 'Ativo', 'bool', $info->active, 12);
        $formulario->createRow();
        
        $formulario->createPanel('Informações Básicas');

        return response()->json($formulario->getJson());
    }    

    public function formModulos($id = 0)
    {
        $Modules     = new SystemModules();
        $table       = $Modules->getTable();            

        if($id > 0){
            $info     = $Modules->getModules($id);
        }else{
            $columns  = DB::getSchemaBuilder()->getColumnListing($table);
            $obj      = [];

            foreach($columns as $column){
                $obj[$column] = '';
            }

            // die();
            $info = (object)$obj;
            $info->system_modules_title = '';
        }

        $formulario = new FormController();
        $formulario->builder();

        $formulario->setFields($table . ".title", 'Título', 'text', $info->title, 6, true);
        $formulario->setMaxLength(100);
        $formulario->setFields($table . ".path", 'URL Path', 'text', $info->path, 6);
        $formulario->setMaxLength(100);
        $formulario->createRow();

        $formulario->setFields($table . ".main_color", 'Cor Principal', 'code', $info->main_color, 12);
        $formulario->setMaxLength(100);
        $formulario->createRow();
               
        $formulario->setFields($table . ".active", 'Ativo', 'bool', $info->active, 12);
        $formulario->createRow();
        
        $formulario->createPanel('Informações Básicas');

        return response()->json($formulario->getJson());
    }    

    public function formMenuPages($id = 0)
    {
        $Menu        = new SystemMenus();
        $Pages       = new SystemMenusPages();
        $table       = $Pages->getTable();            

        if($id > 0){
            $info     = $Pages->getPage($id);
        }else{
            $columns  = DB::getSchemaBuilder()->getColumnListing($table);
            $obj      = [];
            foreach($columns as $column){
                $obj[$column] = '';
            }

            // die();
            $info = (object)$obj;
            $info->system_menus_title = '';
            $info->actions = '["add", "edit", "delete"]';
        }


        $formulario = new FormController();
        $formulario->builder();

        $formulario->setFields($table . ".system_menus_id", 'Menu', 'select', (isset($info->system_menus_id)) ? ['code' => $info->system_menus_id, 'label' =>$info->system_menus_title] : '', 4, true);
        $formulario->setList($Menu->getSystemMenusOnly());
        $formulario->createRow();

        $formulario->setFields($table . ".title", 'Título', 'text', (!empty($info->title) ? $info->title : ''), 4, true);
        $formulario->setMaxLength(250);
        $formulario->setOnChange('autoLoadInfoPaginas');
        $formulario->setFields($table . ".title_singular", 'Título Singular', 'text', $info->title_singular, 4);
        $formulario->setMaxLength(250);
        $formulario->setFields($table . ".subtitle", 'Subtítulo', 'text', $info->subtitle, 4);
        $formulario->setMaxLength(250);
        $formulario->createRow();

        $formulario->setFields($table . ".search_placeholder", 'Search Placeholder', 'text', $info->search_placeholder, 4, true);
        $formulario->setMaxLength(100);
        $formulario->setFields($table . ".api_main_url", 'Api Listagem', 'text', $info->api_main_url, 4);
        $formulario->setMaxLength(100);
        $formulario->setFields($table . ".api_form_url", 'Api Formulário', 'text', $info->api_form_url, 4);
        $formulario->setMaxLength(100);
        $formulario->createRow();
        $formulario->setFields($table . ".actions", 'Ações', 'code', $info->actions, 12, true);
        $formulario->createRow();
               
        
        $formulario->setFields($table . ".active", 'Ativo', 'bool', $info->active, 12);
        $formulario->createRow();
        
        $formulario->createPanel('Informações Básicas');

        return response()->json($formulario->getJson());
    }    

    public function dashboard()
    {
        $retorno   = [];
        $access    = new SystemAccess();
        $search    = new SearchConsole();
        $users     = new User();
        $reactions = new Reactions();
        $getAccess       = $access->getTotalViews();
        $getAccessNoBot  = $access->getTotalViewsNoBot();
        $getMoreAccessedPage  = $access->getMoreAccessedPage();
        $getSearches     = $search->getTotalSearches();
        $getMostSearchedTerms     = $search->getMostSearchedTerms();
        $getUsers        = $users->getUsers();
        $getReactions    = $reactions->getAllReactions();
        foreach($getAccess as $_in){
            $retorno['views'] = $_in->views;
        }
        foreach($getMostSearchedTerms as $_in){
            $retorno['mostSearchedTerms'][] = $_in;
        }
        foreach($getMoreAccessedPage as $_in){
            $retorno['moreAccessedPages'][] = $_in;
        }
        foreach($getAccessNoBot as $_in){
            $retorno['viewsNoBot'] = $_in->views;
        }
        foreach($getSearches as $_in){
            $retorno['searches'] = $_in->searches;
        }
        foreach($getUsers as $_in){
            $retorno['users'][] = $_in;
        }
        foreach($getReactions as $_in){
            $retorno['reactions'] = $_in->reactions;
        }
        return response()->json($retorno);
    }

}
