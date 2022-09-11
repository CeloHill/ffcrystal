<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\FileModel;
use App\FilesGames;
use App\FilesGamesCharacters;
use App\FilesGamesLocations;
use App\FilesGamesWeapons;
use App\FilesGamesEnemies;
use App\Games;
use App\FilesPath;
use Illuminate\Support\Facades\File; 
use App\SystemMenusPages;
use App\SystemMicropanels;
use App\SystemMicropanelsFields;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;
// use Illuminate\Routing\Url;
use Illuminate\Support\Facades\Route;
use App\GamesArmors;
use App\GamesArmorsCompatibility;
use App\GamesArmorsStarters;
use App\GamesArmorsBuy;
use App\GamesArmorsFind;
use App\GamesSkills;
use App\GamesMagics;
use App\GamesArmorsSkills;
use App\GamesArmorsMagics;
use App\GamesArmorsCategories;
use App\GamesCharacters;

class FormController extends Controller
{
    private $config      = [];
    private $fields      = [];
    private $panels      = [];
    private $rows        = [];
    private $groups      = [];
    private $body_panels = [];
    private $group_rows  = [];
    private $before_save = [];
    private $after_save  = [];

    public function getGroups(){
        return $this->groups;
    }

    public function createGroup($title, $id = false, $name = false, $visibility = true){
        $aux['title'] = $title;
        
        if($id !== false){
            $aux['id'] = $id;
        }
        
        if($name !== false){
            $aux['name'] = $name;
        }
        
        $aux['visibility'] = $visibility;

        $aux['rows'] = $this->getGroupRows();
        $this->groups['group'] = $aux;
        $this->cleanGroupRows();
        $this->setBodyPanels();
    }

    public function getFields(){
        return $this->fields;
    }

    private function cleanFields(){
        return $this->fields = [];
    }

    private function cleanRows(){
        return $this->rows = [];
    }

    private function cleanGroupRows(){
        return $this->group_rows = [];
    }

    private function cleanGroups(){
        return $this->groups = [];
    }

    private function cleanBodyPanels(){
        return $this->body_panels = [];
    }

    public function setFields($name, $label, $type, $value, $size, $required = false, $errorMessage = ''){
        $aux = [
            "label" => $label,
            "name" => $name,
            "type" => $type,
            "size" => $size,
            "required" => $required
        ];

        if($type == 'bool' && $value == 1){

            $aux["value"] = true;
            $aux["width"] = 90;

        }elseif($type == 'bool' && $value == 0){

            $aux["value"] = false;
            $aux["width"] = 90;

        }elseif($type !== 'bool'){

            $aux["value"] = $value;
            $aux["width"] = 90;

        }

        if($errorMessage == ''){
            $aux["error"] = false;
            $aux["errorMessage"] = $errorMessage;
        }else{
            $aux["error"] = true;
            $aux["errorMessage"] = $errorMessage;
        }

        $this->fields[] = $aux;
    }

    public function setIgnoreEmpty($bool)
    {
        // if a field with ignoreEmpty is true, when is insert, can be required, when is edited can be empty -> password register case
        $this->fields[array_key_last($this->fields)]["ignoreEmpty"] = $bool;
    }
    public function setList($list)
    {
        $this->fields[array_key_last($this->fields)]["list"] = $list;
    }

    public function setSearchable($searchable)
    {
        $this->fields[array_key_last($this->fields)]["searchable"] = $searchable;
    }

    public function setGroupFK($bool)
    {
        $this->fields[array_key_last($this->fields)]["groupFK"] = $bool;
    }

    public function setOnChange($fn)
    {
        $this->fields[array_key_last($this->fields)]["onChange"] = $fn;
    }

    public function setPlaceholder($placeholder)
    {
        $this->fields[array_key_last($this->fields)]["placeholder"] = $placeholder;
    }

    public function setSameRegister($bool = false)
    {
        $this->fields[array_key_last($this->fields)]["sameRegister"] = $bool;
    }

    public function setMicropanel($table)
    {
        $this->setAppend('button', '', ['function' => 'micropanel', 'params' => $table], 'fas fa-plus');
    }

    public function setParent($name)
    {
        $this->fields[array_key_last($this->fields)]["parent"] = $name;
    }

    public function setAppend($type, $content = '', $click = false, $icon = '', $class = 'btn-primary')
    {
        $this->fields[array_key_last($this->fields)]["append"] = ['type' => $type, 'icon' => $icon, 'class' => $class, 'content' => $content, 'onclick' => $click];
    }

    public function setPrepend($type, $content = '', $click = false, $icon = '', $class = 'btn-primary')
    {
        $this->fields[array_key_last($this->fields)]["prepend"] = ['type' => $type, 'icon' => $icon, 'class' => $class, 'content' => $content, 'onclick' => $click];
    }

    public function beforeSave($className, $method, $params = array())
    {
        $this->before_save[] = ['class' => $className, 'method' => $method, 'params' => $params];
    }

    public function afterSave($className, $method, $params = array())
    {
        $this->after_save[] = ['class' => $className, 'method' => $method, 'params' => $params];
    }

    public function getAfterSave()
    {
        $retorno = $this->after_save;
        
        if(count($retorno) == 0){
            $retorno = false;
        }

        return $this->after_save;
    }

    public function setWidth($width)
    {
        $this->fields[array_key_last($this->fields)]["width"] = $width;
    }

    public function setPath($path)
    {
        $this->fields[array_key_last($this->fields)]["path"] = $path;
    }

    public function setDisabled($disabled)
    {
        $this->fields[array_key_last($this->fields)]["disabled"] = $disabled;
    }

    public function setSource($source)
    {
        $this->fields[array_key_last($this->fields)]["source"] = $source;
    }

    public function setAspectRatio($width, $height)
    {
        $this->fields[array_key_last($this->fields)]["aspect_ratio"] = ['width' => $width, 'height' => $height];
    }

    public function setMask($mask)
    {
        $this->fields[array_key_last($this->fields)]["mask"] = $mask;
    }

    public function setHint($hint)
    {
        $this->fields[array_key_last($this->fields)]["hint"] = $hint;
    }

    public function setHeight($height)
    {
        $this->fields[array_key_last($this->fields)]["height"] = $height;
    }

    public function setMaxLength($maxLength)
    {
        $this->fields[array_key_last($this->fields)]["maxLength"]          = $maxLength;
        $this->fields[array_key_last($this->fields)]["maxLengthCountdown"] = 0;
    }

    public function setMax($max)
    {
        $this->fields[array_key_last($this->fields)]["max"] = $max;
    }

    public function setEK($key, $value, $params = '')
    { //extrakey
        $this->fields[array_key_last($this->fields)]["ek"] = ['key' => $key, 'value' => $value, 'params' => $params];
    }

    public function setMin($min)
    {
        $this->fields[array_key_last($this->fields)]["min"] = $min;
    }

    public function setRangeMax($max)
    {
        $this->fields[array_key_last($this->fields)]["rangeMax"] = $max;
    }

    public function setRangeMin($min)
    {
        $this->fields[array_key_last($this->fields)]["rangeMin"] = $min;
    }

    public function setRangeInterval($interval)
    {
        $this->fields[array_key_last($this->fields)]["rangeInterval"] = $interval;
    }

    public function builder($tab = false, $sv = 1)
    {
        $this->setConfig(['tab' => $tab, 'saveVersion' => $sv]);
    }

    public function getConfig()
    {
        return $this->config;
    }

    public function setConfig($config)
    {
        return $this->config = $config;
    }

    public function getGroupRows()
    {
        return $this->group_rows;
    }

    public function createGroupRow()
    {
        $rows = [
            "fields" => $this->getFields()
        ];
        $this->group_rows[] = $rows;
        $this->cleanFields();
    }

    public function getRows()
    {
        return $this->rows;
    }

    public function createRow()
    {
        $rows = [
            "fields" => $this->getFields()
        ];
        $this->rows = $rows;
        $this->cleanFields();
        $this->setBodyPanels();
    }

    public function getPanels()
    {
        return $this->panels;
    }

    public function createPanel($title)
    {
        $aux['title']  = $title;
        $aux['rows']   = $this->getBodyPanels();
        $this->cleanBodyPanels();        
        $this->panels[] = $aux;

    }

    public function getBodyPanels()
    {
        return $this->body_panels;
    }

    public function setBodyPanels()
    {
        $groups = $this->getGroups();
        $rows   = $this->getRows();
        
        if(count($groups) > 0){
            $aux  = $groups;
            $this->cleanGroups();
        }else{
            $aux  = $rows;
            $this->cleanRows();
        }
        
        $this->body_panels[] = $aux;
    }

    public function getNextOrder($table, $fk, $fkValue)
    {
        $next  = DB::table($table)
                    ->select('order', 'id')
                    ->orderBy('order', 'desc')
                    ->where($fk, '=', $fkValue)
                    ->first();
        if(!empty($next)){                    
            // foreach($next as $row){
            //     // echo $arquivo; die();
            //     $retorno = array('next' => $row->order+10);
            // }
            return response()->json($next); 
        }
    }

    public function getJson()
    {
        // print_r($this->getPanels());
        $formulario["config"] = $this->getConfig();
        $formulario["panels"] = $this->getPanels();
        $formulario["as"]     = Crypt::encryptString(json_encode($this->getAfterSave()));
        return $formulario;
    }

    public function url_slug($str, $options = array()) {
        // Make sure string is in UTF-8 and strip invalid UTF-8 characters
        // $str = mb_convert_encoding((string)$str, 'UTF-8', mb_list_encodings());
        
        $defaults = array(
            'delimiter' => '_',
            'limit' => null,
            'lowercase' => true,
            'replacements' => array(),
            'transliterate' => false,
        );

        // print_r(mb_list_encodings());
        // echo $str;
        
        // Merge options
        $options = array_merge($defaults, $options);
        
        $char_map = array(
            // Latin
            'À' => 'A', 'Á' => 'A', 'Â' => 'A', 'Ã' => 'A', 'Ä' => 'A', 'Å' => 'A', 'Æ' => 'AE', 'Ç' => 'C', 
            'È' => 'E', 'É' => 'E', 'Ê' => 'E', 'Ë' => 'E', 'Ì' => 'I', 'Í' => 'I', 'Î' => 'I', 'Ï' => 'I', 
            'Ð' => 'D', 'Ñ' => 'N', 'Ò' => 'O', 'Ó' => 'O', 'Ô' => 'O', 'Õ' => 'O', 'Ö' => 'O', 'Ő' => 'O', 
            'Ø' => 'O', 'Ù' => 'U', 'Ú' => 'U', 'Û' => 'U', 'Ü' => 'U', 'Ű' => 'U', 'Ý' => 'Y', 'Þ' => 'TH', 
            'ß' => 'ss', 
            'à' => 'a', 'á' => 'a', 'â' => 'a', 'ã' => 'a', 'ä' => 'a', 'å' => 'a', 'æ' => 'ae', 'ç' => 'c', 
            'è' => 'e', 'é' => 'e', 'ê' => 'e', 'ë' => 'e', 'ì' => 'i', 'í' => 'i', 'î' => 'i', 'ï' => 'i', 
            'ð' => 'd', 'ñ' => 'n', 'ò' => 'o', 'ó' => 'o', 'ô' => 'o', 'õ' => 'o', 'ö' => 'o', 'ő' => 'o', 
            'ø' => 'o', 'ù' => 'u', 'ú' => 'u', 'û' => 'u', 'ü' => 'u', 'ű' => 'u', 'ý' => 'y', 'þ' => 'th', 
            'ÿ' => 'y',
    
            // Latin symbols
            '©' => '(c)',
    
            // Greek
            'Α' => 'A', 'Β' => 'B', 'Γ' => 'G', 'Δ' => 'D', 'Ε' => 'E', 'Ζ' => 'Z', 'Η' => 'H', 'Θ' => '8',
            'Ι' => 'I', 'Κ' => 'K', 'Λ' => 'L', 'Μ' => 'M', 'Ν' => 'N', 'Ξ' => '3', 'Ο' => 'O', 'Π' => 'P',
            'Ρ' => 'R', 'Σ' => 'S', 'Τ' => 'T', 'Υ' => 'Y', 'Φ' => 'F', 'Χ' => 'X', 'Ψ' => 'PS', 'Ω' => 'W',
            'Ά' => 'A', 'Έ' => 'E', 'Ί' => 'I', 'Ό' => 'O', 'Ύ' => 'Y', 'Ή' => 'H', 'Ώ' => 'W', 'Ϊ' => 'I',
            'Ϋ' => 'Y',
            'α' => 'a', 'β' => 'b', 'γ' => 'g', 'δ' => 'd', 'ε' => 'e', 'ζ' => 'z', 'η' => 'h', 'θ' => '8',
            'ι' => 'i', 'κ' => 'k', 'λ' => 'l', 'μ' => 'm', 'ν' => 'n', 'ξ' => '3', 'ο' => 'o', 'π' => 'p',
            'ρ' => 'r', 'σ' => 's', 'τ' => 't', 'υ' => 'y', 'φ' => 'f', 'χ' => 'x', 'ψ' => 'ps', 'ω' => 'w',
            'ά' => 'a', 'έ' => 'e', 'ί' => 'i', 'ό' => 'o', 'ύ' => 'y', 'ή' => 'h', 'ώ' => 'w', 'ς' => 's',
            'ϊ' => 'i', 'ΰ' => 'y', 'ϋ' => 'y', 'ΐ' => 'i',
    
            // Turkish
            'Ş' => 'S', 'İ' => 'I', 'Ç' => 'C', 'Ü' => 'U', 'Ö' => 'O', 'Ğ' => 'G',
            'ş' => 's', 'ı' => 'i', 'ç' => 'c', 'ü' => 'u', 'ö' => 'o', 'ğ' => 'g', 
    
            // Russian
            'А' => 'A', 'Б' => 'B', 'В' => 'V', 'Г' => 'G', 'Д' => 'D', 'Е' => 'E', 'Ё' => 'Yo', 'Ж' => 'Zh',
            'З' => 'Z', 'И' => 'I', 'Й' => 'J', 'К' => 'K', 'Л' => 'L', 'М' => 'M', 'Н' => 'N', 'О' => 'O',
            'П' => 'P', 'Р' => 'R', 'С' => 'S', 'Т' => 'T', 'У' => 'U', 'Ф' => 'F', 'Х' => 'H', 'Ц' => 'C',
            'Ч' => 'Ch', 'Ш' => 'Sh', 'Щ' => 'Sh', 'Ъ' => '', 'Ы' => 'Y', 'Ь' => '', 'Э' => 'E', 'Ю' => 'Yu',
            'Я' => 'Ya',
            'а' => 'a', 'б' => 'b', 'в' => 'v', 'г' => 'g', 'д' => 'd', 'е' => 'e', 'ё' => 'yo', 'ж' => 'zh',
            'з' => 'z', 'и' => 'i', 'й' => 'j', 'к' => 'k', 'л' => 'l', 'м' => 'm', 'н' => 'n', 'о' => 'o',
            'п' => 'p', 'р' => 'r', 'с' => 's', 'т' => 't', 'у' => 'u', 'ф' => 'f', 'х' => 'h', 'ц' => 'c',
            'ч' => 'ch', 'ш' => 'sh', 'щ' => 'sh', 'ъ' => '', 'ы' => 'y', 'ь' => '', 'э' => 'e', 'ю' => 'yu',
            'я' => 'ya',
    
            // Ukrainian
            'Є' => 'Ye', 'І' => 'I', 'Ї' => 'Yi', 'Ґ' => 'G',
            'є' => 'ye', 'і' => 'i', 'ї' => 'yi', 'ґ' => 'g',
    
            // Czech
            'Č' => 'C', 'Ď' => 'D', 'Ě' => 'E', 'Ň' => 'N', 'Ř' => 'R', 'Š' => 'S', 'Ť' => 'T', 'Ů' => 'U', 
            'Ž' => 'Z', 
            'č' => 'c', 'ď' => 'd', 'ě' => 'e', 'ň' => 'n', 'ř' => 'r', 'š' => 's', 'ť' => 't', 'ů' => 'u',
            'ž' => 'z', 
    
            // Polish
            'Ą' => 'A', 'Ć' => 'C', 'Ę' => 'e', 'Ł' => 'L', 'Ń' => 'N', 'Ó' => 'o', 'Ś' => 'S', 'Ź' => 'Z', 
            'Ż' => 'Z', 
            'ą' => 'a', 'ć' => 'c', 'ę' => 'e', 'ł' => 'l', 'ń' => 'n', 'ó' => 'o', 'ś' => 's', 'ź' => 'z',
            'ż' => 'z',
    
            // Latvian
            'Ā' => 'A', 'Č' => 'C', 'Ē' => 'E', 'Ģ' => 'G', 'Ī' => 'i', 'Ķ' => 'k', 'Ļ' => 'L', 'Ņ' => 'N', 
            'Š' => 'S', 'Ū' => 'u', 'Ž' => 'Z',
            'ā' => 'a', 'č' => 'c', 'ē' => 'e', 'ģ' => 'g', 'ī' => 'i', 'ķ' => 'k', 'ļ' => 'l', 'ņ' => 'n',
            'š' => 's', 'ū' => 'u', 'ž' => 'z'
        );
        
        // Make custom replacements
        $str = preg_replace(array_keys($options['replacements']), $options['replacements'], $str);
        
        // Transliterate characters to ASCII
        if ($options['transliterate']) {
            $str = str_replace(array_keys($char_map), $char_map, $str);
        }
        
        // Replace non-alphanumeric characters with our delimiter
        $str = preg_replace('/[^\p{L}\p{Nd}]+/u', $options['delimiter'], $str);
        
        // Remove duplicate delimiters
        $str = preg_replace('/(' . preg_quote($options['delimiter'], '/') . '){2,}/', '$1', $str);
        
        // Truncate slug to max. characters
        $str = mb_substr($str, 0, ($options['limit'] ? $options['limit'] : mb_strlen($str, 'UTF-8')), 'UTF-8');
        
        // Remove delimiter from ends
        $str = trim($str, $options['delimiter']);
        
        return $options['lowercase'] ? mb_strtolower($str, 'UTF-8') : $str;
    }

    public function uploadWithPath($path = '', Request $request)
    {
        $retorno = false;
        if($request->hasFile('files')){
            // var_dump($request->file('files'));

            if(is_array($request->file('files'))){
                $files     = $request->file('files');
            }else{
                $files[]   = $request->file('files');    
            }

            $pathId    = $path;
            $gameTitle = '';

            if($request->post('game') > 0){
                $gameProfile = new Games;
                $gProfile    = $gameProfile->getData($request->post('game'));
                $gameTitle   = $gProfile->title;
            }

            if(empty($path)){
                $req_path = $request->post('path');
                if(!empty($req_path) && strpos($req_path,'{') == false){
                    $path     = $req_path;
                }else{
                    $path     = '/tmp/';
                }
            }else{
                if($path !== 'news'){
                    $db_path  = new FilesPath();
                    $_path    = $db_path->getById($path);
                    if($request->post('pathId') > 0){
                        $path     = $_path['path'] . '/' . $request->post('pathId') . '/';
                    }
                }else{
                    $path     = '/noticias/materia/';
                }
            }
            // print_r($files);
            // return false;
            foreach ($files as $file) {

                $name            = $file->getClientOriginalName();
                $extension       = $file->getClientOriginalExtension();
                $destinationPath = public_path($path);
                $fileSize        = $file->getSize();


                $arquivo = new FileModel;
                $arquivo->users_id       = Auth::user()->id;
                $arquivo->files_types_id = 1;
                $arquivo->title          = $name;
                $arquivo->original_title = $name;
                $arquivo->folder         = $path;
                $arquivo->extension      = $extension;
                $arquivo->description    = '';
                $arquivo->size           = $fileSize;
                $arquivo->active         = '1';
                $arquivo->save(); 
               
                $name   = explode('.', $name);
                if($request->post('game') > 0 && $pathId > 0){
                    $filesG                = new FilesGames;
                    $filesG->files_id      = $arquivo->id;
                    $filesG->files_path_id = $pathId;
                    $filesG->games_id      = $request->post('game');
                    $filesG->save();

                    $game = new Games();
                    $game->autoupdate($filesG);
                    // echo $this->url_slug($gameTitle);
                    $rename = $this->url_slug($gameTitle) . '_' . $arquivo->id . '.' . end($name);
                    $arquivo->update(['title' => $rename]);

                }else{
                    $rename = '';
                    $count = 1;
    
                    foreach ($name as $n){
    
                        if($count < count($name)){
                            $rename .= $n . '_'; 
                        }
                        $count++;
    
                    }
                    $rename = $rename . $arquivo->id . '.' . end($name);
    
                    $arquivo->update(['title' => $rename]);
                        
                }

                $file->move($destinationPath, $rename);
                $baseUrl   = url('/');

                $retorno[] = array('id'=> $arquivo->id, 'name' => $arquivo->title, 'size' => $arquivo->size, 'url' => $baseUrl . $arquivo->folder . '/' . $arquivo->title);
            }

            return $retorno;
        }else{
            return 'no files found...';
        }

    }

    public function upload(Request $request)
    {
        $retorno = false;
        $path = '';
        if($request->hasFile('files')){

            if(is_array($request->file('files'))){
                $files     = $request->file('files');
            }else{
                $files[]   = $request->file('files');    
            }

            $pathId    = $path;
            $gameTitle = '';

            if($request->post('game') > 0){
                $gameProfile = new Games;
                $gProfile    = $gameProfile->getData($request->post('game'));
                $gameTitle   = $gProfile->title;
            }

            if(empty($path)){
                $req_path = $request->post('path');
                if(!empty($req_path) && strpos($req_path,'{') == false){
                    $path     = $req_path;
                }else{
                    $path     = '/tmp/';
                }
            }else{
                if($path !== 'news'){
                    $db_path  = new FilesPath();
                    $_path    = $db_path->getById($path);
                    if($request->post('pathId') > 0){
                        $path     = $_path['path'] . '/' . $request->post('pathId') . '/';
                    }
                }else{
                    $path     = '/noticias/materia/';
                }
            }
            // print_r($files);
            // return false;
            foreach ($files as $file) {

                $name            = $file->getClientOriginalName();
                $extension       = $file->getClientOriginalExtension();
                $destinationPath = public_path($path);
                $fileSize        = $file->getSize();


                $arquivo = new FileModel;
                $arquivo->users_id       = Auth::user()->id;
                $arquivo->files_types_id = 1;
                $arquivo->title          = $name;
                $arquivo->original_title = $name;
                $arquivo->folder         = $path;
                $arquivo->extension      = $extension;
                $arquivo->description    = '';
                $arquivo->size           = $fileSize;
                $arquivo->active         = '1';
                $arquivo->save(); 
               
                $name   = explode('.', $name);
                if($request->post('game') > 0 && $pathId > 0){
                    $filesG                = new FilesGames;
                    $filesG->files_id      = $arquivo->id;
                    $filesG->files_path_id = $pathId;
                    $filesG->games_id      = $request->post('game');
                    $filesG->save();

                    $game = new Games();
                    $game->autoupdate($filesG);

                    $rename = $this->url_slug($gameTitle) . '_' . $arquivo->id . '.' . end($name);
                    $arquivo->update(['title' => $rename]);

                }else{
                    $rename = '';
                    $count = 1;
    
                    foreach ($name as $n){
    
                        if($count < count($name)){
                            $rename .= $n . '_'; 
                        }
                        $count++;
    
                    }
                    $rename = $rename . $arquivo->id . '.' . end($name);
    
                    $arquivo->update(['title' => $rename]);
                        
                }

                $file->move($destinationPath, $rename);
                $baseUrl   = url('/');

                $retorno[] = array('id'=> $arquivo->id, 'name' => $arquivo->title, 'size' => $arquivo->size, 'url' => $baseUrl . $arquivo->folder . '/' . $arquivo->title);
            }

            return $retorno;
        }else{
            return 'no files found...';
        }

    }

    public function getFiles(Request $request)
    {
        $req      = request('files');
        if(!empty($req)){
            if(count($req) > 0){
                $arquivos = FileModel::find($req);
                $retorno  = array();
                if(!empty($arquivos)){
                    // print_r($arquivos); die();
                    foreach($arquivos as $arquivo){
                        // echo $arquivo; die();
                        $retorno[] = array('id' => $arquivo->id, 'name' => $arquivo->title, 'size' => $arquivo->size, 'fullUrl' => url('/') . $arquivo->folder . $arquivo->title);
                    }
                }
                return response()->json($retorno); 
            }
        }
    }

    public function getLastUploads()
    {
        $arquivos = FileModel::latest()->take(60)->get();
        $retorno  = array();
        foreach($arquivos as $arquivo){
            // echo $arquivo; die();
            $retorno[] = array('id' => $arquivo->id, 'name' => $arquivo->title, 'size' => $arquivo->size, 'fullUrl' => url('/') . $arquivo->folder . $arquivo->title);
        }
        return response()->json($retorno); 
    }

    public function getFileData($id)
    {
        if($id > 0){
            $arquivos = FileModel::find($id);
            // $retorno  = [];
            if(!empty($arquivos)){
                
                $dataImage = file_get_contents(public_path() . $arquivos->folder . '/' . $arquivos->title);

                $file_info = new \finfo(FILEINFO_MIME_TYPE);
                $mime_type = $file_info->buffer(public_path() . $arquivos->folder . '/' . $arquivos->title);
                // echo $mime_type; die();

                $retorno['fuck'] = $mime_type;
                $retorno['img'] = base64_encode($dataImage);
                
            }   
            return response()->json($retorno); 
        }
    }

    public function getFile($id)
    {
        if($id > 0){
            $arquivos   = FileModel::find($id);
            $characters = new FilesGamesCharacters;
            $locations  = new FilesGamesLocations;
            $enemies    = new FilesGamesEnemies;
            $retorno  = array();
            if(!empty($arquivos)){
                // print_r($arquivos); die();
                // foreach($arquivos as $arquivo){
                //     echo $arquivo; die();
                $editable_title = explode('_', $arquivos->title);
                $new_title      = '';
                $count          = 1;

                $retorno['id']          = $arquivos->id;
                $retorno['url']         = isset($_SERVER['HTTPS']) ? 'https://' . $_SERVER['HTTP_HOST'] . $arquivos->folder . $arquivos->title : 'http://' . $_SERVER['HTTP_HOST'] . $arquivos->folder . $arquivos->title;
                $retorno['title']       = $arquivos->title;
                $retorno['description'] = $arquivos->description;
                $retorno['characters']  = $characters->getByFile($arquivos->id);
                $retorno['locations']   = $locations->getByFile($arquivos->id);
                $retorno['enemies']     = $enemies->getByFile($arquivos->id);
                $tit = explode('_', $arquivos->title);
                $retorno['notEditable'] = '_' . end($tit);

                foreach($editable_title as $t){

                    if($count < count($editable_title)){
                        $new_title .= $t . '_';
                    }
                    $count++;

                }

                $retorno['editable'] = rtrim($new_title, "_");
                // }
            }
            return response()->json($retorno); 
        }
    }

    public function deleteFiles($id, $file, $field)
    {
        // echo $id . '|' . $file  . '|' . $field;
        if($id !== 'undefined'){
            $dbField = explode('.', $field);
            $route = Route::current();
            $route = explode('/', $route->action['prefix'])[1];
            
            $model = "App\\{$this->findClassModel($route)}";
            $data  = app($model);
            $file = $data->getData($id);
            // echo print_r($file);
            $file->{$dbField[1]} = '';
            $file->save(); 
        }
        return response()->json($file);
    }

    public function fileDelete($id)
    {
        $arquivo = FileModel::find($id);
        // ('folder', 'title', 'id')->where('id', $id);
        $filename = public_path($arquivo->folder) . '/'. $arquivo->title;
        if(File::delete($filename)){
            $arquivo::where('id', $id)->delete();
        }

    }
    
    public function imageThumb($image, $width = false, $height = false, $recortar = true, $forcar_geracao = false){
        $imagem = $this->getImagem();
        
        $_img = explode ('.', $imagem['arq_nome']);
        $img = $_img[0] . '_' . $width . 'x' . $height . '.' . end($_img);
        
        if(!file_exists($_SERVER['DOCUMENT_ROOT'] . $arquivo['folder'] . '/' . $img)){
            $sufixo = $this->resizeImage($image, $recortar, true, $width, $height);
        }elseif($forcar_geracao === true){
            @unlink($_SERVER['DOCUMENT_ROOT'] . $arquivo['folder'] . '/' . $img);
            $sufixo = $this->resizeImage($image, $recortar, true, $width, $height);
        }
        
        if(!empty($sufixo)){
            $img = $_img[0] . $sufixo . '.' . end($_img);
        }
        return $imagem['arq_pasta'] . $img;        
    }

    public function resizeImage($image, $recortar = false, $miniatura = false, $width = false, $height = false, $sufixo = '')
    {    
        $default['width']  = 237;
        $default['height'] = 200;         

        $arquivo = FileModel::find($image);

        list($or_w, $or_h) = getimagesize($_SERVER['DOCUMENT_ROOT'] . '/public' . $arquivo['folder'] . $arquivo['title']);
        $nome_arquivo = explode('.', $arquivo['title']);
        $ext = end($nome_arquivo);

        // return response()->json(['response' => $or_w .' | | '. $or_h]);
        // die();
        
        if(!file_exists($_SERVER['DOCUMENT_ROOT'] . 'public/' . $arquivo['folder'] . $arquivo['title'])){
            $retorno = ['error' => 'image (' . $_SERVER['DOCUMENT_ROOT'] . '/public' . $arquivo['folder'] . $arquivo['title'] . ') not found'];
        }else{

            if($recortar){
                
                if($height === false){
                    $height = $default['height'];
                }
    
                if($width === false){
                    $width = $default['width'];
                }        

                $percentual = ($width*100)/$or_w;
                $percentual = explode(".", $percentual);
                $percentual = $percentual[0]+1;
    
                $novo_h = ($or_h*$percentual)/100;
                $novo_h = explode(".", $novo_h);
                $novo_h = $novo_h[0]+1;
    
                $percentual = ($height*100)/$or_h;
                $percentual = explode(".", $percentual);
                $percentual = $percentual[0]+1;
    
                $novo_w = ($or_w*$percentual)/100;
                $novo_w = explode(".", $novo_w);
                $novo_w = $novo_w[0]+1;
    
                if($novo_h < $height){
                    $novo_h = $height;
                }

                if($novo_w < $width){
                    $novo_w = $width;
                }
                
            }else{

                $novo_w = $width;
                $novo_h = $height;

            }
            
            if($height === false){

                $percentual = ($width*100)/$or_w;
                $percentual = explode(".", $percentual);
                $percentual = $percentual[0]+1;
    
                $novo_h = ($or_h*$percentual)/100;
                $novo_h = explode(".", $novo_h);
                $novo_h = $novo_h[0]+1;

            }
            
            if($width === false){

                $percentual = ($height*100)/$or_h;
                $percentual = explode(".", $percentual);
                $percentual = $percentual[0]+1;

                $novo_w = ($or_w*$percentual)/100;
                $novo_w = explode(".", $novo_w);
                $novo_w = $novo_w[0]+1;

            }
            
            if($miniatura){

                if($height === false && $width !== false){

                    $sufixo = '_' . $width . 'x' . $novo_h;

                }else if($height === false && $width === false){

                    $sufixo = '_' . $novo_w . 'x' . $novo_h;

                }else if($height !== false && $width === false){

                    $sufixo = '_' . $novo_w . 'x' . $height;

                }else{

                    $sufixo = '_' . $width . 'x' . $height;

                }
            }
            
            if($height === false && $width !== false){
    
                $this->imageCrop($image, $novo_w, $novo_h, 0, 0, true, $miniatura, $recortar, $width, $novo_h, $sufixo);
    
            }else if($height === false && $width === false){
    
                $this->imageCrop($image, $novo_w, $novo_h, 0, 0, true, $miniatura, $recortar, $novo_w, $novo_h, $sufixo);
    
            }else if($height !== false && $width === false){
    
                $this->imageCrop($image, $novo_w, $novo_h, 0, 0, true, $miniatura, $recortar, $novo_w, $height, $sufixo);
    
            }else{
    
                // $this->imageCrop($image, $novo_w, $novo_h, 0, 0, true, $miniatura, $recortar, $width, $height, $sufixo);
                //           $this->Crop($novo_w, $novo_h, 0, 0, $miniatura, $recortar, $th_w, $th_h, $sufixo);
    
            }
            

            // return response()->json(['response' => $image .' | ' . $novo_w .' | ' . $novo_h .' | ' . $miniatura .' | ' . $recortar .' | ' . $width .' | ' . $height . ' | '. $sufixo ]);
            return response()->json(['status' => 'success' ]);
        }            
    
    }

    public function cropper(Request $request)
    {
        if(request('info')){
            $retorno = request('info');
            
            $this->imageCrop($retorno['id'], round($retorno['cropWidth']), round($retorno['cropHeight']), $retorno['x'], $retorno['y']);
            return $this->resizeImage($retorno['id'], false, false, $retorno['finalWidth'], $retorno['finalHeight']);
        }else{
            return response()->json(["status" => 'error']);
        }
    }

    public function imageCrop($image, $width, $height, $x, $y, $resize = false, $miniatura = false, $recortar = false, $recorte_w = false, $recorte_h = false, $sufixo = '',  $qualidade = 90)
    {
        $arquivo = FileModel::find($image);
       
        if(!file_exists($_SERVER['DOCUMENT_ROOT'] . '/public' . $arquivo['folder'] . $arquivo['title'])){

            $retorno = ['error' => 'image (' . $_SERVER['DOCUMENT_ROOT'] . '/public' . $arquivo['folder'] . $arquivo['title'] . ') not found'];

        }else{

            list($or_w, $or_h) = getimagesize($_SERVER['DOCUMENT_ROOT'] . '/public' . $arquivo['folder'] . $arquivo['title']);

            $nome_arquivo = explode('.', $arquivo['title']);
            $ext = end($nome_arquivo);

            $img = $nome_arquivo[0].$sufixo.".".end($nome_arquivo);
            
            if($miniatura || $resize){
                $width_destino  = $or_w;
                $height_destino = $or_h;
            }else{
                $width_destino  = $width;
                $height_destino = $height;            
            }
            
            if($recortar){
                $corta_w = $recorte_w;
                $corta_h = $recorte_h;
                $pos_x1  = 0;
            }else{
                $corta_w = $width;
                $corta_h = $height;            
                $pos_x1  = 0;
            }
            
            switch($ext){
                case "gif":
                    $or_image = imagecreatefromgif($_SERVER['DOCUMENT_ROOT'] . '/public' . $arquivo['folder'] . $arquivo['title']);
                    $rs_image = imagecreatetruecolor($corta_w, $corta_h);
                    imagecopyresampled($rs_image, $or_image, $pos_x1, 0, $x, $y, $width, $height, $width_destino, $height_destino);
    
                    imagegif($rs_image, $_SERVER['DOCUMENT_ROOT'] . '/public' . $arquivo['folder'] . $img);
                break;
                case "jpg":
                case "jpeg":
                    $or_image = imagecreatefromjpeg($_SERVER['DOCUMENT_ROOT'] . '/public' . $arquivo['folder'] . $arquivo['title']);
                    $rs_image = imagecreatetruecolor($corta_w, $corta_h);
                    imagecopyresampled($rs_image, $or_image, $pos_x1, 0, $x, $y, $width, $height, $width_destino, $height_destino);
    
                    imagejpeg($rs_image, $_SERVER['DOCUMENT_ROOT'] . '/public' . $arquivo['folder'] . $img, $qualidade);
                break;
                case "png":
                    $or_image = imagecreatefrompng($_SERVER['DOCUMENT_ROOT'] . '/public' . $arquivo['folder'] . $arquivo['title']);
                    imagealphablending($or_image, true);
                    
                    $rs_image = imagecreatetruecolor($corta_w, $corta_h);
                    imagealphablending($rs_image, false);
                    imagesavealpha($rs_image, true);  
    
                    imagecopyresampled($rs_image, $or_image, $pos_x1, 0, $x, $y, $width, $height, $width_destino, $height_destino);
    
                    imagepng($rs_image, $_SERVER['DOCUMENT_ROOT'] . '/public' . $arquivo['folder'] . $img);         
                break;
                case "bmp":
                    $img = $nome_arquivo[0].$sufixo.".jpg";
                    //$or_image = imagecreatefromjpeg($this->ImageCreateFromBMP($_SERVER['DOCUMENT_ROOT'] . $arquivo['folder'] . '/' . $arquivo['title']));
                    $rs_image = $this->ImageCreateFromBMP($_SERVER['DOCUMENT_ROOT'] . '/public' . $arquivo['folder'] . $arquivo['title']);
                    //imagecopyresampled($rs_image, $or_image, $pos_x1, 0, $x, $pos_y2, $width, $height, $width_destino, $height_destino);
    
                    imagejpeg($rs_image, $_SERVER['DOCUMENT_ROOT'] . '/public' . $arquivo['folder'] . $img, $qualidade);
                    
                    // Atualizar no banco de dados a extensão do arquivo e seu nome
                    // $sql='UPDATE arquivo SET arq_extensao = \'jpg\', arq_nome = \'' . $img . '\' WHERE id_arquivo = ' . $image;
                    // $up = $db->prepare($sql);
                    // $up->execute();
                break;
            }    
            if($rs_image != ''){
                imagedestroy($rs_image);
            }
            $retorno = array("status" => "success");
        }            

        return response()->json($retorno); 

    }

    public function formFieldType($data_type, $column_type, $name){
        $retorno = '';
        if($data_type == 'varchar' || $data_type == 'int' || $data_type == 'bigint' || ($data_type == 'tinyint' && $name !== 'active')){
            $retorno = 'text';
        }elseif($data_type == 'timestamp'){
            $retorno = 'date';
        }elseif($name == 'active'){
            $retorno = 'bool';
        }

        return $retorno;

    }
    
    public function getFieldsTable($id, $table, $data)
    {
        
        if($id > 0){
            $info = $data->getData($id);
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
        return $info;
    }

    private function processValues($aux, $fields, $type = null, $array = null)
    {
        $retorno = [];
        $in_aux  = $aux;
        
        if(strpos($aux, '[') !== false){
            preg_match("/\\[(.*?)\\]/", $aux, $pos);
            $_title = explode('[', $aux);
            $in_aux = $_title[0];
        }

        if($type == 'password'){
                $retorno = array($in_aux => Hash::make($fields['value']));
        }else{
            if(isset($fields['ek']) && !empty($fields['value'])){
                $retorno = array($in_aux => array('ek' => $fields['ek'], 'value' => $fields['value']));
            }else{
                $_value = $fields['value'];
                if(!isset($fields['value'])){
                    $_value = '';
                }
                $retorno = array($in_aux => $_value);
            }
        }

        if($array !== null){
            $retorno = array_merge($array, $retorno);
        }

        return $retorno;
    }

    private function dataPrepare($data, $id)
    {
        $values['single'] = [];
        $values['group']  = [];
        // print_r($data); die();
        foreach($data as $fields){
            if(strpos($fields['name'], '.') !== false){

                if(isset($fields['ignore_empty']) && $fields['ignore_empty'] === true && empty($fields['value']) && $id > 0){
                    continue;
                }
                
                $aux = explode('.', $fields['name']);
                $_field_name = $aux[1];
                $_counter = 0;
                $pos = false;

                if(strpos($aux[1], '[') !== false){
                    preg_match("/\\[(.*?)\\]/", $aux[1], $pos);
                    $_title = explode('[', $aux[1]);
                    $_field_name = $_title[0];
                }

                if($fields['type'] == 'files'){
                    $files[] = $fields;
                }
                
                if(isset($fields['group'])){
                    $_group_value = (isset($fields['group_value'])) ? $fields['group_value'] : $_counter;
                    $_group_name  = (isset($fields['group_name'])) ? explode('.', $fields['group_name'])[1] : 'no_name_group';

                    if($pos !== false){
                        if(isset($fields['ek']) && !empty($fields['value'])){
                            $_array = [
                                $_field_name => $fields['value'],
                                'ek' => $fields['ek']
                            ];

                        }else{
                            $_array = [
                                $_field_name => $fields['value'],
                            ];
                        }
                        if($fields['same_register']){
                            $values['group'][$pos[1]][$_counter][$aux[0]]['same_register'][$_field_name] = $fields['value'];
                        }else{
                            $values['group'][$pos[1]][$_counter][$aux[0]][$_field_name] = $fields['value'];
                        }
                        $_counter++;
                    }else{
                        if(isset($fields['ek']) && !empty($fields['value'])){
                            $_array = [
                                'nibel_group' => [$_group_name => $_group_value],
                                $_field_name => $fields['value'],
                                'ek' => $fields['ek']
                            ];

                        }else{
                            $_array = [
                                'nibel_group' => [$_group_name => $_group_value],
                                $_field_name => $fields['value'],
                            ];
                        }
                        
                        if($fields['same_register']){
                            $values['group'][$_group_value][][$aux[0]]['same_register'] = $_array;
                        }else{
                            $values['group'][$_group_value][][$aux[0]] = $_array;
                        }
                    }
                }else{
                    if(array_key_exists($aux[0], $values)){
                        $values['single'][$aux[0]][0] = $this->processValues($_field_name, $fields, $fields['type'], $values[$aux[0]][0]);
                    }else{
                        if($fields['same_register']){
                            $values['single'][$aux[0]]['same_register'][]  = $this->processValues($_field_name, $fields, $fields['type']);
                        }else{
                            $values['single'][$aux[0]][]  = $this->processValues($_field_name, $fields, $fields['type']);
                        }
                    }
                }
            }
        }

        return $values;
    }

    private function getTable($menu, $module)
    {
        $menus  = DB::table('system_menus')->join('system_modules', 'system_modules.id', '=', 'system_menus.system_modules_id')
                                           ->where('system_menus.url', '=', $menu)
                                           ->where('system_modules.path', '=', $module)
                                           ->first();

        $model_call = "App\\$menus->model";
        $model = app($model_call);

        $table          = $model->getTable();

        return $table;
    }

    private function executeEK($EK)
    {
        $retorno = [];
        if(isset($EK['ek'])){
            if(is_array($EK['ek']['value'])){
                $_call = "App\\" . $EK['ek']['value'][0];
                $_model      = app($_call);
                $_retorno    = $_model->{$EK['ek']['value'][1]}((isset($EK['ek']['value'][2])) ? $EK['ek']['value'][2] : '');
                
                $retorno[$EK['ek']['key']] = $_retorno;
            }else{
                $retorno[$EK['ek']['key']] = $EK['ek']['value'];
            }
        }
        return $retorno;
    }

    private function processTableFields()
    {

    }

    private function findClassModel($key)
    {
        $dClass = explode('_', $key);
        $_class = '';

        foreach($dClass as $class){
            $_class .= ucfirst($class);
        }

        if($_class == 'Users'){
            $_class = 'User';
        }

        return $_class;
    }

    private function saveMainTable($key, $main_table_pk_value, $fields, $id, $_field_user_check){
        $model = "App\\" . $this->findClassModel($key);

        if($id > 0){
            $data = app($model)::find($main_table_pk_value);
        }else{
            $data = app($model)::create();
        }

        if($_field_user_check){
            $data->users_id = Auth::user()->id;
        }

        foreach($fields as $key2 => $field){
            foreach($field as $key3 => $value){
                if(is_array($value)){
                    if(isset($value[0])){
                        $data->{$key3} = $value[0];
                    }
                }else{
                    $data->{$key3} = $value;
                }
            }
        }

        $data->save();

        return $data;
    }

    private function deleteRelatedInfo($obj, $main_table_pk, $main_table_pk_value, $main_table)
    {
        $bases = [];
        foreach($obj as $key => $o){
            $_name = explode('.', $o['name']);
            $bases[$_name[0]] = '';
        }

        foreach($bases as $key => $tipos){
            if($key !== $main_table){
                $model = "App\\" . $this->findClassModel($key);
                $data  = app($model);
                $data->deleteByFK($main_table_pk, $main_table_pk_value);
            }
        }
        return $bases;
    }

    public function save(Request $request, $module, $menu, $id = '')
    {
        $table             = $this->getTable($menu, $module);
        $retorno['status'] = false;
        $_field_user_check = false;
        $user_id_field     = DB::select("SHOW COLUMNS FROM `" . $table . "` LIKE 'users_id'");

        if(isset($user_id_field[0])){
            $_field_user_check = true;
        }
        
        if (request('object')) {
            $obj = request('object');
            $as  = request('as'); //aftersave
            $bs  = request('bs'); //beforesave
            
            $main_table          = $table;
            $main_table_pk       = $table . '_id';
            $main_table_pk_value = $id;
            $files               = [];

            $values = $this->dataPrepare($obj, $id);

            // return response()->json($values);
            $this->deleteRelatedInfo($obj, $main_table_pk, $main_table_pk_value, $main_table);

            foreach($values as $keyT => $tipos){
                // return response()->json($tipos);
                foreach($tipos as $key => $fields){
                    if($keyT == 'single'){
                        // return response()->json($key);
                        //main table saving content...
                        if($key === $main_table){
                            $data = $this->saveMainTable($key, $main_table_pk_value, $fields, $id, $_field_user_check);
                            if($id == ''){
                                $id = $data->id;
                                $main_table_pk_value = $id;
                                if(!empty($as)){
                                    $as_array  = json_decode(Crypt::decryptString($as));

                                    if(!empty($as_array)){
                                        $as_class  = $as_array[0]->class;
                                        $as_method = $as_array[0]->method;
                                        $as_params = (isset($as_array[0]->params[0]) ? $as_array[0]->params : []);
                                        
                                        $as_model_call = "App\\$as_class";
                                        $as_model      = app($as_model_call);
                                        $as_retorno    = $as_model->{$as_method}($data, $as_params);
                                    }
                                }                        
                            }

                        }else{
                            $model = "App\\" . $this->findClassModel($key);
                            $data  = app($model);
                            $data->deleteByFK($main_table_pk, $main_table_pk_value);
                            $content = [];
                            // var_dump($fields);
                            foreach($fields as $key2 => $field){
                                $flag_save = false;
                                if($key2 == 'same_register'){
                                    $_new_content = [];
                                    $_new_content[$main_table_pk] = $main_table_pk_value;
                                    foreach($field as $aValue){ 
                                        foreach($aValue as $key4 => $value){ 
                                            $_new_content[$key4] = $value;
                                        }
                                    }
                                    // return var_dump($_new_content); die();
                                    $data::updateOrCreate($_new_content);
                                    $flag_save = true;
                                }else{
                                    foreach($field as $key3 => $value){
                                        if(is_array($value)){
                                            //save fields with array answer like multi selects...
                                            $content[$main_table_pk] = $main_table_pk_value;
                                                    
                                            foreach($value as $val){
                                                if(is_array($val)){
                                                    // return response()->json($value);
                                                    if(is_array($value['value'])){
                                                        $_new_content = [];
                                                        $_new_content[$main_table_pk] = $main_table_pk_value;
                                                        foreach($value['value'] as $val_in){
                                                            $_new_content = array_merge($_new_content, $this->executeEK($value));
                                                            $_new_content[$key3] = $val_in;
                                                            $data::updateOrCreate($_new_content);
                                                            $flag_save = true;        
                                                        }
                                                    }else{
                                                        $_new_content[$value['ek']['key']] = $value['ek']['value'];
                                                        $_new_content[$key3] = $value['value'];
                                                        $data::updateOrCreate($content);
                                                        $flag_save = true;
                                                    }
                                                }else{
                                                    $content[$key3] = $val;
                                                    $data::updateOrCreate($content);
                                                    $flag_save = true;
                                                }
                                            }
                                        }else{
                                            $content[$key2][$key3] = $value;
                                        }            
                                    }
                                }
                                if(!$flag_save){
                                    // if(is_array($content[$key2])){
                                    $checkVals = false;
                                    // print_r($content);
                                    if(isset($content[$key2])){
                                        foreach($content[$key2] as $c){
                                            if(!empty($c)){
                                                $checkVals = true;
                                            }
                                        }
                                    }else{
                                        $checkVals = true;
                                    }
                                    // }else{
                                        // echo $content;
                                        $content[$key2][$main_table_pk] = $main_table_pk_value;
                                    if($checkVals){
                                        $data::updateOrCreate($content[$key2]);
                                    }
                                }
                            }
                        }
                    }else{
                        foreach($fields as $_gKey => $_gFields){
                            foreach($_gFields as $__key => $__fields){
                                $model = "App\\" . $this->findClassModel($__key);
                                $data  = app($model);
                                // $data->deleteByFK($main_table_pk, $main_table_pk_value);
                                $flag_save = false;
                                // return response()->json($fields);
                                $_new_content = [];
                                foreach($__fields as $key2 => $field){
                                    if($key2 !== 'ek' && $key2 !== 'nibel_group' && $key2 !== 'same_register'){
                                        if(is_array($field)){
                                            $_new_content = [];
                                            $_new_content[$main_table_pk] = $main_table_pk_value;
                                            $_new_content = array_merge($_new_content, $this->executeEK($__fields));
                                            if(isset($__fields['nibel_group'])){
                                                if(!isset($__fields['nibel_group']['no_name_group'])){
                                                    $_new_content = array_merge($_new_content, $__fields['nibel_group']);
                                                }
                                            }
                                            // return response()->json($_new_content);
                                            foreach($field as $gValueA){
                                                $_new_content[$key2] = $gValueA;
                                                // return response()->json($_new_content);
                                                $data::updateOrCreate($_new_content);
                                                $flag_save = true;
                                            }
                                            // var_dump($_new_content);
                                        }else{
                                            if(!empty($field)){
                                                $_new_content = [];
                                                $_new_content[$main_table_pk] = $main_table_pk_value;
                                                $_new_content[$key2] = $field;
                                                if(isset($__fields['nibel_group'])){
                                                    if(!isset($__fields['nibel_group']['no_name_group'])){
                                                        $_new_content = array_merge($_new_content, $__fields['nibel_group']);
                                                    }
                                                }
                                                // return response()->json($_new_content);
                                                $data::updateOrCreate($_new_content);
                                                $flag_save = true;
                                            }
                                        }
                                    }elseif($key2 == 'same_register'){
                                        $_new_content = [];
                                        $_new_content[$main_table_pk] = $main_table_pk_value;
                                        $_new_content = array_merge($_new_content, $this->executeEK($__fields));
                                        
                                        // return response()->json($field);
                                        foreach($field as $sr_key => $sr_val){
                                            if($sr_key !== 'nibel_group'){
                                                if((is_array($sr_val) && isset($sr_val['code']))){
                                                    $_new_content[$sr_key] = $sr_val['code'];
                                                }elseif(is_array($sr_val)){
                                                    $_new_content[$sr_key] = $sr_val[0];
                                                }else{
                                                    $_new_content[$sr_key] = $sr_val;
                                                }
                                            }
                                            // return response()->json($_new_content);
                                        }
                                        // return response()->json($_new_content);
                                        $data::updateOrCreate($_new_content);
                                        $flag_save = true;
                                    // var_dump($_new_content);
                                    }
                                }
                                // if(!$flag_save){
                                //     $data::updateOrCreate($_new_content);
                                //     $flag_save = true;
                                // }
                            }                             
                        }                            
                    }
                }
            }
            $this->updateFilePath($files, $id);
            
        }

        return response()->json($values);
    }    

    public function saveOld(Request $request, $module, $menu, $id = '')
    {
        $retorno['status'] = false;
        $values = [];
        $menus  = DB::table('system_menus')->join('system_modules', 'system_modules.id', '=', 'system_menus.system_modules_id')
                                           ->where('system_menus.url', '=', $menu)
                                           ->where('system_modules.path', '=', $module)
                                           ->first();

        $model_call = "App\\$menus->model";
        $model = app($model_call);


        $table          = $model->getTable();
        $user_id_field  = DB::select("SHOW COLUMNS FROM `" . $table . "` LIKE 'users_id'");
        $_field_user_check = false;
        // DB::table('INFORMATION_SCHEMA.columns')->where('table_schema', 'nibel_api')->where('table_name', $table)->get();
        if(isset($user_id_field[0])){
        // $teste    = $columns[0]->Field;
            $_field_user_check = true;
        }

        if (request('object')) {
            $obj = request('object');
            $as  = request('as'); //aftersave
            $bs  = request('bs'); //beforesave
            
            $main_table          = $table;
            $main_table_pk       = $table . '_id';
            $main_table_pk_value = $id;
            $files               = [];

            foreach($obj as $key => $fields){
                if(strpos($fields['name'], '.') !== false){

                    if(isset($fields['ignore_empty']) && $fields['ignore_empty'] === true && empty($fields['value']) && $id > 0){
                        continue;
                    }
                    
                    $aux = explode('.', $fields['name']);

                    if($fields['type'] == 'files'){
                        $files[] = $fields;
                    }

                    if(isset($fields['group_name'])){
                        $values[$aux[0]][] = ['__NGF__' =>['__NG__' => [explode('.', $fields['group_name'])[1] => $fields['group_value']], 
                                                           '__NF__' => [$aux[1] => $fields['value']]
                                                          ]
                                             ];
                    }else{

                        if(array_key_exists($aux[0], $values)){
                            if($fields['type'] == 'password'){
                                $values[$aux[0]][0] = array_merge($values[$aux[0]][0], array($aux[1] => Hash::make($fields['value'])));
                            }else{
                                if(strpos($aux[1], '[') === false){
                                    if(isset($fields['ek']) && !empty($fields['value'])){
                                        $values[$aux[0]][0] = array_merge($values[$aux[0]][0], array($aux[1] => array('ek' => $fields['ek'], 'value' => $fields['value'])));
                                    }else{
                                        if(isset($fields['value'])){
                                            $values[$aux[0]][0] = array_merge($values[$aux[0]][0], array($aux[1] => $fields['value']));
                                        }else{
                                            $values[$aux[0]][0] = array_merge($values[$aux[0]][0], array($aux[1] => ''));
                                        }
                                    }
                                }else{
                                    preg_match("/\\[(.*?)\\]/", $aux[1], $pos);
                                    $_title = explode('[', $aux[1]);
                                    if(!isset($values[$aux[0]][$pos[1]])){
                                        if(isset($fields['ek']) && !empty($fields['value'])){
                                            $values[$aux[0]][$pos[1]] = array($_title[0] => array('ek' => $fields['ek'], 'value' => $fields['value']));
                                        }else{
                                            $values[$aux[0]][$pos[1]] = array($_title[0] => $fields['value']);
                                        }
                                    }else{
                                        if(isset($fields['ek']) && !empty($fields['value'])){
                                            $values[$aux[0]][$pos[1]] = array_merge($values[$aux[0]][$pos[1]], array($_title[0] => array('ek' => $fields['ek'], 'value' => $fields['value'])));
                                        }else{
                                            $values[$aux[0]][$pos[1]] = array_merge($values[$aux[0]][$pos[1]], array($_title[0] => $fields['value']));
                                        }
                                    }
                                }
                            }
                        }else{
                            if($fields['type'] == 'password'){
                                $values[$aux[0]][] = array($aux[1] => Hash::make($fields['value']));
                            }else{
                                if(strpos($aux[1], '[') === false){
                                    if(isset($fields['ek']) && !empty($fields['value'])){
                                        $values[$aux[0]][] = array($aux[1] => array('ek' => $fields['ek'], 'value' => $fields['value']));
                                    }else{
                                        if(!empty($fields['value'])){
                                            $values[$aux[0]][] = array($aux[1] => $fields['value']);
                                        }
                                    }
                                }else{
                                    preg_match("/\\[(.*?)\\]/", $aux[1], $pos);
                                    $_title = explode('[', $aux[1]);
                                    if(isset($fields['ek']) && !empty($fields['value'])){
                                        $values[$aux[0]][$pos[1]] = array($_title[0] => array('ek' => $fields['ek'], 'value' => $fields['value']));
                                    }else{
                                        $values[$aux[0]][$pos[1]] = array($_title[0] => $fields['value']);
                                    }
                                }
                            }
                        }
                        
                    }
                }
            }
            // return response()->json($values);
            foreach($values as $key => $fields){
                $dClass = explode('_', $key);
                $_class = '';

                foreach($dClass as $class){
                    $_class .= ucfirst($class);
                }

                if($_class == 'Users'){
                    $_class = 'User';
                }

                //main table saving content...
                if($key === $main_table){
                    $model = "App\\$_class";
                    if($id > 0){
                        $data = app($model)::find($main_table_pk_value);
                    }else{
                        $data = app($model)::create();
                    }
                    if($_field_user_check){
                        $data->users_id = Auth::user()->id;
                    }
                    foreach($fields as $key2 => $field){
                        foreach($field as $key3 => $value){
                            if(is_array($value)){
                                if(isset($value[0])){
                                    $data->{$key3} = $value[0];
                                }
                            }else{
                                $data->{$key3} = $value;
                            }
                        }
                    }
                    $data->save();
                    if(!empty($as)){
                        if($id == ''){
                            $id = $data->id;
                            $main_table_pk_value = $id;
                        }
                        $as_array  = json_decode(Crypt::decryptString($as));
                        // var_dump($as_array);
                        if(!empty($as_array)){
                            $as_class  = $as_array[0]->class;
                            $as_method = $as_array[0]->method;
                            $as_params = (isset($as_array[0]->params[0]) ? $as_array[0]->params : []);
                            
                            $as_model_call = "App\\$as_class";
                            $as_model      = app($as_model_call);
                            $as_retorno    = $as_model->{$as_method}($data, $as_params);
                        }
                    }
                }else{
                    $model = "App\\$_class";
                    $data = app($model);
                    $data->deleteByFK($main_table_pk, $main_table_pk_value);
                    $content = [];
                    foreach($fields as $key2 => $field){
                        $flag_save = false;
                        foreach($field as $key3 => $value){
                            if(is_array($value)){
                                if($key3 === '__NGF__'){
                                    // verificando fields em grupos
                                    $_new_content = [];
                                    foreach($value['__NG__'] as $gKey => $gField){
                                        $_new_content[$gKey] = $gField;
                                    }
                                    foreach($value['__NF__'] as $gKey => $gField){
                                        
                                        if(is_array($gField)){
                                            $content[$main_table_pk] = $main_table_pk_value;
                                            $_new_content[$main_table_pk] = $main_table_pk_value;
                                            foreach($gField as $gValue){
                                                $_new_content[$gKey] = $gValue;
                                                $data::updateOrCreate($_new_content);
                                                $flag_save = true;
                                            }
                                        }else{
                                            if(!empty($gField)){
                                                $_new_content[$main_table_pk] = $main_table_pk_value;
                                                $_new_content[$gKey] = $gField;
                                                $data::updateOrCreate($_new_content);
                                                $flag_save = true;
                                            }
                                        }
                                    } 
                                }else{
                                    //save fields with array answer like multi selects...
                                    $content[$main_table_pk] = $main_table_pk_value;
                                    
                                    foreach($value as $val){
                                        if(is_array($val)){
                                            // return response()->json($value);
                                            if(is_array($value['value'])){
                                                $_new_content = [];
                                                $_new_content[$main_table_pk] = $main_table_pk_value;
                                                foreach($value['value'] as $val_in){
                                                    if(is_array($value['ek']['value'])){
                                                        $ek_model_call = "App\\" . $value['ek']['value'][0];
                                                        $ek_model      = app($ek_model_call);
                                                        $ek_retorno    = $ek_model->{$value['ek']['value'][1]}((isset($value['ek']['value'][2])) ? $value['ek']['value'][2] : '');
                                                        
                                                        // return response()->json($ek_retorno);
                                                        $_new_content[$value['ek']['key']] = $ek_retorno;
                                                    }else{
                                                        $_new_content[$value['ek']['key']] = $value['ek']['value'];
                                                    }
                                                    $_new_content[$key3] = $val_in;
                                                    // return response()->json($content);
                                                    $data::updateOrCreate($_new_content);
                                                    $flag_save = true;        
                                                }
                                            }else{
                                                $_new_content[$value['ek']['key']] = $value['ek']['value'];
                                                $_new_content[$key3] = $value['value'];
                                                $data::updateOrCreate($content);
                                                $flag_save = true;
                                            }
                                        }else{
                                            $content[$key3] = $val;
                                            $data::updateOrCreate($content);
                                            $flag_save = true;
                                        }
                                    }
                                }
                            }else{
                                // echo $key2 . ' | ' . $key3 . ' | ' . $value . ']'; 
                                $content[$key2][$key3] = $value;
                            }
                        }
                        if(!$flag_save){
                            // if(is_array($content[$key2])){
                            $checkVals = false;
                            // print_r($content);
                            if(isset($content[$key2])){
                                foreach($content[$key2] as $c){
                                    if(!empty($c)){
                                        $checkVals = true;
                                    }
                                }
                            }else{
                                $checkVals = true;
                            }
                            // }else{
                                // echo $content;
                            $content[$key2][$main_table_pk] = $main_table_pk_value;
                            if($checkVals){
                                $data::updateOrCreate($content[$key2]);
                            }
                        }
                    }
                    $detelethis = $content;
                }
            }
            // return response()->json($files);
            $this->updateFilePath($files, $id);
            
        }

        return response()->json($values);
    }

    public function fieldEdit(Request $request){

        if($request->post('id')){
            $id   = request('id');
            $td   = request('td'); //aftersave
            $val  = request('val'); //beforesave
            
            $table_name = explode('.', $td['columnId']);
            $dClass = explode('_', $table_name[0]);
            $_class = '';
    
            foreach($dClass as $class){
                $_class .= ucfirst($class);
            }

            $model_call = "App\\$_class";
            $model = app($model_call)::find($id);
            $model->{$table_name[1]} = trim($val);
            $model->save();            

            $array = ['id' => $id, 'td' => $td, 'val' => $val];

            return response()->json($array);
        }
    }

    private function updateFilePath($files, $idRegister){
        foreach($files as $file){
            if(strpos($file['path'], '{id}') !== false){
                foreach($file['value'] as $id){
                    if($id > 0){
                        $file['new_path'] = str_replace("{id}", $idRegister, $file['path']);
                        if (!file_exists(public_path() . $file['new_path'])) {
                            // echo public_path() . $file['new_path'];
                            mkdir(public_path() . $file['new_path'], 0775);
                        }
                        $getFile = new FileModel();
                        $data = $getFile::find($id);
                        // return response()->json($data);
                        $actual_folder = public_path() . $data->folder . $data->title;
                        $new_folder    = public_path() . $file['new_path'] . $data->title;
                        rename($actual_folder, $new_folder);

                        $data->folder = $file['new_path'];
                        $data->save();
                    }
                }
            }
        }   
    }

    public function micropanelForm($table)
    {
        $micropanel        = new SystemMicropanels();
        $micropanel_fields = new SystemMicropanelsFields();
        $retorno['form']   = $micropanel->getMicropanelByTable($table);
        $retorno['fields'] = $micropanel_fields->getDataByMicropanel($retorno['form']->id);

        return response()->json($retorno);
    }

    public function micropanelFormSave($table, Request $request)
    {
        $micropanel = new SystemMicropanels();

        $micro = $micropanel->getMicropanelByTable($table);
        $micro->table_name;
        $micro->field;
        $micro->field_2;

        $dClass = explode('_', $micro->table_name);
        $_class = '';

        foreach($dClass as $class){
            $_class .= ucfirst($class);
        }

        $model = "App\\$_class";
        $insert = [];
        $dataSelect = '';
        $requestInfo = request('info');
        $_count = 0;
        foreach($requestInfo as $val){
            $insert = array_merge($insert, [explode('.', $val['field'])[1] => (is_array($val['value']) ? $val['value']['code'] : $val['value'])]);
            if($_count == 0){
                $dataSelect = $val['value'];
            }
            $_count++;
        }
        // return response()->json($insert);
        $data = app($model)::create();
        foreach($insert as $key => $val){
            $data->{$key}   = $val;    
        }
        // return response()->json($data);
        $data->save();
        $retorno = ['code' => $data->id, 'label' => $dataSelect];
        return response()->json($retorno);
    }

    public function form($module = '', $menu = '', $id = '')
    {
        if(($module == 'nibel' && $menu == 'paginas') || ($module == 'nibel' && $menu == 'menu')){
            
            $menus  = DB::table('system_menus')->join('system_modules', 'system_modules.id', '=', 'system_menus.system_modules_id')
                                               ->where('system_menus.url', '=', $menu)
                                               ->where('system_modules.path', '=', $module)
                                               ->first();

            // echo $module .  ' | ' . $menu;
            // echo response()->json($menus);
            $model = "App\\$menus->model";
            $SMP = app($model);

            $table    = $SMP->getTable();            
            $columns  = DB::table('INFORMATION_SCHEMA.columns')->where('table_schema', 'nibel_api')->where('table_name',$table)->get();
            
            // print_r($columns); die();
            $fullColumns = [];    
            foreach($columns as $column){
                $fullColumns[$column->COLUMN_NAME]['type']        = $column->DATA_TYPE;
                $fullColumns[$column->COLUMN_NAME]['limit']       = $column->CHARACTER_MAXIMUM_LENGTH;
                $fullColumns[$column->COLUMN_NAME]['key']         = $column->COLUMN_KEY;
                $fullColumns[$column->COLUMN_NAME]['required']    = ($column->IS_NULLABLE == 'NO') ? true : false;
                $fullColumns[$column->COLUMN_NAME]['column_type'] = $column->COLUMN_TYPE;
            }
        }
        $campo  = 0;
        $linha  = 0;
        foreach($fullColumns as $key => $column){
            if($key !== 'created_at' && $key !== 'updated_at' && $key !== 'deleted_at'){
                $aux[$linha]["fields"][$campo] =  [
                                        "label" => ucfirst(str_replace('_', ' ', $key)) . " (" . $key . ")",
                                        "name" => $table . '.' . $key,
                                        "type" => $this->formFieldType($column['type'], $column['column_type'], $key),
                                        "size" => "4",
                                        "required" => $column['required'],
                                        "value" => '',
                                        "error" => false,
                                        "errorMessage" => '',
                                        "width" => $key === 'active' ? 90 : false
                                    ];

                if($column['limit'] > 0){
                    $aux[$linha]["fields"][$campo]["maxLength"] = $column['limit'];
                    $aux[$linha]["fields"][$campo]["maxLengthCountdown"] = 0;
                }
            }
            if($campo < 2){
                $campo++;
            }else{
                $campo = 0;
                $linha++;
            }
        }

        $formulario = [
            "config" => [
                "tab" => false
            ],
            "panels" => [
                [
                    "title" => "Informações Básicas",
                    "rows"  => $aux
                ],
            ]
        ];


        return response()->json($formulario);
    }
    
    public function imageInfoSave(Request $request){
        $info    = request('data');
        $form    = $info['form'];
        $imageId = $info['image'];

        $_nome        = $form['fields'][0]['value'];
        $_descricao   = $form['fields'][4]['value'];
        $_personagens = (isset($form['fields'][1]['value'])) ? $form['fields'][1]['value'] : [];
        $_locais      = (isset($form['fields'][2]['value'])) ? $form['fields'][2]['value'] : [];
        $_inimigos    = (isset($form['fields'][3]['value'])) ? $form['fields'][3]['value'] : [];

        $images = new FileModel();
        $image  = $images->getFileById($imageId);
        
        $_image_new_name = $_nome . '_' . $image->id . '.' . $image->extension;
        
        rename(public_path() . $image->folder . $image->title, public_path() . $image->folder . $_image_new_name);
        
        $image->title       = $_image_new_name;
        $image->description = $_descricao;
        $image->save();

        $characters = new FilesGamesCharacters();
        $characters->deleteByFile($imageId);

        foreach($_personagens as $_personagem){
            $characters = new FilesGamesCharacters();
            $characters->files_id = $imageId;
            $characters->games_characters_id = $_personagem['code'];
            $characters->save();
        }

        $locations = new FilesGamesLocations();
        $locations->deleteByFile($imageId);

        foreach($_locais as $_local){
            $locations = new FilesGamesLocations();
            $locations->files_id = $imageId;
            $locations->games_locations_id = $_local['code'];
            $locations->save();
        }

        $inimigos = new FilesGamesEnemies();
        $inimigos->deleteByFile($imageId);

        foreach($_inimigos as $_inimigo){
            $inimigos = new FilesGamesEnemies();
            $inimigos->files_id = $imageId;
            $inimigos->games_enemies_id = $_inimigo['code'];
            $inimigos->save();
        }

        return true;
    }
}