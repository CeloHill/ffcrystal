<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\FileModel;
use Illuminate\Support\Facades\File; 
use App\SystemMenusPages;
use Illuminate\Support\Facades\DB;
use phpDocumentor\Reflection\Types\Null_;
use Carbon\Carbon;


class ListagemController extends Controller
{
    private $table       = '';
    private $fields      = [];
    private $join        = [];
    private $left_join   = [];
    private $right_join  = [];
    private $field_alert = [];
    private $where       = [];
    private $group       = '';
    private $list_fields = [];
    private $form        = '';
    private $editables   = [];

    public function __construct($table = '') {        
        if(!empty($table)){
            $this->setTable($table);
        }
    }

    private function getTable(){
        return $this->table;
    }

    private function setTable($table){
        $this->table = $table;
    }

    public function getFields(){
        return $this->fields;
    }

    public function setFields($array){
        $this->fields = $array;
    }

    public function getForm(){
        return $this->form;
    }

    public function setEditables($array){
        $this->editables = $array;
    }

    public function getEditables(){
        return $this->editables;
    }

    public function setForm($form){
        $this->form = $form;
    }

    public function getLeftJoin(){
        return $this->left_join;
    }

    public function setLeftJoin($array){
        $this->left_join = $array;
    }

    public function getRightJoin(){
        return $this->right_join;
    }

    public function setRightJoin($array){
        $this->right_join = $array;
    }

    public function getJoin(){
        return $this->join;
    }

    public function setJoin($array){
        $this->join = $array;
    }

    public function getWhere(){
        return $this->where;
    }

    public function setWhere($array){
        $this->where = $array;
    }

    public function getGroup(){
        return $this->group;
    }

    public function setGroup($group){
        $this->group = $group;
    }

    public function setListFields($column_id, $title, $fields, $order = false, $width = false, $options = false, $url = '', $css = '', $type = false){
        $header = ['columnId' => $column_id, 'title' => $title];
        
        if($order !== false){
            $header['order'] = $order;
        }
        
        if($width !== false){
            $header['width'] = $width;
        }

        if($options !== false){
            $header['options'] = $options;
        }

        $this->list_fields['header'][] = $header;
        $this->list_fields['structure'][]   = ['columnId' => $column_id, 'title' => $fields, 'url' => $url, 'css' => $css, 'type' => $type, 'reveal' => false];
    }

    public function getListFields(){
        return $this->list_fields;
    }

    public function setAlert($field, $condition, $message)
    {
        $this->field_alert[] = ['campo' => $field, 'condition' => $condition, 'message' => $message];
    }

    public function getAlert()
    {
        return $this->field_alert;
    }

    public function orderBySpecials($table, $orderBy){
        
        $retorno = '';

        if($table == 'games'){
            if ($orderBy == 'serie') {
                $retorno = 'games_series.title';
            } elseif ($orderBy == 'category') {
                $retorno = 'games_categories.title';
            } elseif ($orderBy == 'plataforma') {
                $retorno = 'games_consoles.title';
            } else {
                $retorno = $table . '.' . $orderBy;
            }
        }else{
            if(empty($orderBy)){
                $retorno = $table . '.id';
            }else{
                $retorno = $table . '.' . $orderBy;
            }
        }

        return $retorno;
    }

    public function listagem($page = 1, $pageSize = 20, $orderBy = 'id', $order = 'desc')
    {
        $table      = $this->getTable();
        $join       = $this->getJoin();
        $right_join = $this->getRightJoin();
        $left_join  = $this->getLeftJoin();
        $where      = $this->getWhere();
        $group      = $this->getGroup();
        if(empty($orderBy)){
            $orderBy = 'id';
        }
        $pageSize   = $pageSize > 10  ? $pageSize : 20;

        $rows = DB::statement("SET SQL_MODE=''");
        $rows = DB::table($table);

        if(count($left_join) > 0){
            foreach($left_join as  $lj){
                $rows->leftJoin($lj[0], $lj[1], $lj[2], $lj[3]);
            }
        }
        
        if(count($right_join) > 0){
            foreach($right_join as  $rj){
                $rows->leftJoin($rj[0], $rj[1], $rj[2], $rj[3]);
            }
        }
        
        if(count($join) > 0){
            foreach($join as  $j){
                $rows->join($j[0], $j[1], $j[2], $j[3]);
            }
        }
        // echo $page; die();

        if(!empty($where)){
            $rows->when($where, function ($q, $where) {
                foreach ($where as $__w) {
                    if(count($__w) > 1){
                        $q->where(function ($query) use ($__w) {
                            foreach($__w as $key => $_w){
                                foreach($_w as $key => $w){
                                    if($key === 'where'){
                                        $query->where($w[0], $w[1], $w[2]);
                                    }elseif($key === 'orWhere'){
                                        $query->orWhere($w[0], $w[1], $w[2]);
                                    }
                                }
                            }
                        });
                    }else{
                        // echo print_r($__w);
                        if (array_key_exists(0,$__w)){
                            foreach($__w[0] as $key => $_w){
                            
                                if($key == 'where'){
                                    $q->where($_w[0], $_w[1], $_w[2]);
                                }elseif($key == 'orWhere'){
                                    $q->orWhere($_w[0], $_w[1], $_w[2]);
                                }
                            }    
                        }else{
                            foreach($__w as $key => $_w){
                            
                                if($key == 'where'){
                                    $q->where($_w[0], $_w[1], $_w[2]);
                                }elseif($key == 'orWhere'){
                                    $q->orWhere($_w[0], $_w[1], $_w[2]);
                                }
                            }    
                        }
                    }
                }
                return $q;
            }, function ($q) {
                return $q;
            });
        }

        $offset = ($page - 1) * $pageSize;
        // echo $offset . '|' . $pageSize; die();
        $rows->orderby($this->orderBySpecials($table, $orderBy), $order)
             ->offset($offset)
             ->limit($pageSize);

        if(!empty($group)){
            $rows->groupBy($this->getGroup());
        }

        $count = $rows->getCountForPagination();
        $campos = $this->getFields();
        $sql_campos = [];
        foreach($campos as $campo){
            if(is_array($campo)){
                if(isset($campo['DB::raw'])){
                    $sql_campos[] = DB::raw($campo['DB::raw']);
                }
            }else{
                $sql_campos[] = $campo;
            }
        }

        $rows  = $rows->get($sql_campos);

        $retorno['count'] = $count;
        $retorno['sql'] = $rows;
        
        $fields               = $this->getListFields();
        $retorno['header']    = $fields['header'];
        $retorno['form']      = $this->getForm();
        if($count > 0){
            $alerta = $this->getAlert(); 
            foreach($rows as $row){
                $aux  = [];
                $line = 0;
                foreach($fields['structure'] as $k => $structure){
                    if(!empty($structure) && $structure['columnId'] !== 'nibelActions'){
                        foreach($structure as $key => $field){
                            if(!empty($field)){
                                if(is_array($field)){
                                    if(isset($field['controller'])){
                                        $controller = $field['controller'];
                                        $controller = app($controller);
                                        $aux[$line][$key] = $controller->{$field['method']}($row->{$field['var']});
                                    }else{
                                        if(isset($field['img'])){
                                            if($key == 'title'){
                                                $aux[$line][$key] = [$row->{$field[0]}, ((isset($field[1])) ? $row->{$field[1]} : ''), 'img' => \URL::to('/') . $row->{$field['img'][0]} . '/' . $row->{$field['img'][1]}];
                                            }
                                        }elseif(!isset($field['img']) && isset($field[1])){
                                            if($key == 'title'){
                                                if(isset($field[2])){
                                                    $aux[$line][$key] = [$row->{$field[0]}, $row->{$field[1]}, $row->{$field[2]}];
                                                }else{
                                                    $aux[$line][$key] = [$row->{$field[0]}, $row->{$field[1]}];
                                                }
                                            }
                                        }else{
                                            if($key == 'url'){
                                                $key_url = array_keys($field);
                                                $aux[$line][$key] = [$key_url[0] => $row->{$field[$key_url[0]]}];
                                            }else{
                                                $aux[$line][$key] = $row->{$structure[0]};
                                            }
                                        }
                                    }
                                }else{
                                    if($key == 'title'){
                                        if($structure['type'] == 'date'){
                                            $aux[$line][$key] = Carbon::parse($row->{$field})->format('d/m/y');
                                        }elseif($structure['type'] == 'datetime'){
                                            $aux[$line][$key] = Carbon::parse($row->{$field})->format('d/m/y H:i:s');
                                        }else{                                    
                                            $aux[$line][$key] = $row->{$field};
                                        }
                                    }else{
                                        $aux[$line][$key] = $field;
                                    }
                                }
                            }else{
                                $aux[$line][$key] = '';
                                $aux[$line]['editable'] = array_search($structure['columnId'],$this->getEditables(),true);
                            }
                        }
                    } elseif($structure['columnId'] == 'nibelActions') {
                        $aux[$line]['columnId'] = $structure['columnId'];
                        $aux[$line]['css'] = $structure['css'];
                        $aux[$line]['editable'] = false;
                        $aux[$line]['reveal'] = $structure['reveal'];
                        $aux[$line]['title'] = 'Actions';
                        $aux[$line]['type'] = $structure['type'];
                        $aux[$line]['nibelActions'] = $structure['title'];
                    }
                    if(!empty($alerta)){
                        $alerta[0]['value']   = $row->{$alerta[0]['campo']};
                        $aux[$line]['alerta'] = $alerta;
                    }
                    $line++;
                }
                $retorno['rows'][] = $aux;
            }            
        }

        unset($retorno['sql']);

        return $retorno;        

    }


    public function delete($module, $menu, $id = null)
    {
        $menus  = DB::table('system_menus')->join('system_modules', 'system_modules.id', '=', 'system_menus.system_modules_id')
                                           ->where('system_menus.url', '=', $menu)
                                           ->where('system_modules.path', '=', $module)
                                           ->first();

        $model = "App\\$menus->model";
        $SMP   = app($model);

        if($id > 0){
            $SMP->deleteById($id);
        }else{
            $SMP->deleteById(request('registros'));
        }

    }    

}
