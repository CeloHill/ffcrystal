<?php
namespace App\Http\Controllers\API\user;
use Illuminate\Http\Request; 
use App\Http\Controllers\Controller; 
use App\User; 
use App\UsersAvatars; 
use Illuminate\Support\Facades\Auth;
use Validator;
use App\Http\Controllers\API\ListagemController;
use App\Http\Controllers\API\FormController;
use Illuminate\Support\Facades\DB;


class UserController extends Controller 
{
    // public function __construct()
    // {
    //     $this->middleware('userController');
    // }

    public $successStatus = 200;
    
    /** 
     * login api 
     * 
     * @return \Illuminate\Http\Response 
     */ 
    public function redirectLogin()
    { 
        if(Auth::check()){
            return response()->json(['success'=>'You need to redirect to login'], 200); 
        }
    }

    /** 
     * login api 
     * 
     * @return \Illuminate\Http\Response 
     */ 
    public function login(Request $request)
    { 
        if($request->isMethod('post')){
            $data = $request->validate([
                'email' => 'email|required',
                'password' => 'required'
            ]);

            if (!auth()->attempt($data)) {
                return response(['error_message' => 'Incorrect Details. Please try again']);
            }

            $user = Auth::user(); 
            $usuario['id']      = Auth::id(); 
            $usuario['email']   = request('email'); 
            $usuario['avatar']  = $this->avatar()->getData()->Avatar;
            $usuario['name']    = $user->name;
            $usuario['token']   = auth()->user()->createToken('API Token')->accessToken;
            $usuario['success'] = Auth::check();
            return response()->json(['user' => $usuario], $this-> successStatus); 
        } 

        if($request->isMethod('get')){
            return response()->json(['error'=>'You must send data to make login via POST'], 401); 
        }
    }

    public function validateToken(Request $request)
    {
        // $token = $request->bearerToken();
        
        if (Auth::check()) {
            return response()->json(['message'=>'Valid Token'], 200); 
        }else{
            return response()->json(['message'=>'Invalid Token'], 401);   
        }        
    }

    public function logout()
    { 
        if (Auth::check()) {
            Auth::user()->token()->revoke();
            $response = 'You have been succesfully logged out!';
            return response()->json(['error'=>$response], 200); 
        }else{
            return response()->json(['error'=>'You are not logged in '], 401);   
        }
    }
    
    /** 
     * Register api 
     * 
     * @return \Illuminate\Http\Response 
     */ 
    public function register(Request $request) 
    { 
        if(Auth::check()){
            $validator = Validator::make($request->all(), [ 
                'name' => 'required', 
                'email' => 'required|email', 
                'password' => 'required', 
                'c_password' => 'required|same:password', 
            ]);

            if ($validator->fails()) { 
                return response()->json(['error'=>$validator->errors()], 401);            
            }
            
            $input = $request->all(); 
            $input['password'] = bcrypt($input['password']); 
            $user = User::create($input); 
            $success['token'] =  $user->createToken('MyApp')-> accessToken; 
            $success['name'] =  $user->name;

            return response()->json(['success'=>$success], $this-> successStatus); 
        }else{
            return response()->json(['error'=>'You are logged In, shouldn\'t need to register.'], 401);  
        }
    }
    
    /** 
     * details api 
     * 
     * @return \Illuminate\Http\Response 
     */ 
    public function details($user) 
    { 
        // $user = Auth::user(); 
        $retorno = \DB::table('users')->where('id', $user)->limit(1)->get(array('id', 'name', 'sex')); 
        return response()->json(['success' => $retorno], $this-> successStatus); 
    } 

    public function getSexForm($sex)
    {
        $retorno = '';

        if($sex == 0){
            $retorno = ['label' => 'Masculino', 'code' => 0];
        }elseif($sex == 1){
            $retorno = ['label' => 'Feminino', 'code' => 1];
        }elseif($sex == 2){
            $retorno = ['label' => 'Indefinido', 'code' => 2];
        }

        return $retorno;
    }

    public function form($id = 0)
    {
        $Model  = new User();
        $Avatar = new UsersAvatars();
        $table  = $Model->getTable();            

        if($id > 0){
            $info = $Model->getUser($id);
            if(is_null($info)){
                $columns  = DB::getSchemaBuilder()->getColumnListing($table);
                $obj      = [];

                foreach($columns as $column){
                    $obj[$column] = '';
                }

                $info = (object)$obj;
                $info->files_id = '';
            }
            
        }else{
            $columns  = DB::getSchemaBuilder()->getColumnListing($table);
            $obj      = [];

            foreach($columns as $column){
                $obj[$column] = '';
            }

            $info = (object)$obj;
            $info->files_id = '';
        }
        
        $formulario = new FormController();
        $formulario->builder();

        $formulario->setFields($table . ".name", 'Nome', 'text', $info->name, 6, true);
        $formulario->setMaxLength(191);
        $formulario->setFields($table . ".email", 'E-Mail', 'text', $info->email, 6, true);
        $formulario->setMaxLength(191);
        $formulario->createRow();

        $formulario->setFields($table . ".birthday", 'Data de Nascimento', 'date', $info->birthday, 6);
        $formulario->setFields($table . ".sex", 'Sexo', 'select', $this->getSexForm($info->sex), 6);
        $formulario->setList([['label' => 'Indefinido', 'code' => 2], ['label' => 'Masculino', 'code' =>0], ['label' => 'Feminino', 'code' =>1]]);
        $formulario->setMaxLength(191);
        $formulario->createRow();

        $formulario->setFields($table . ".biografy", 'Biografia', 'textarea', $info->biografy, 12);
        $formulario->setMaxLength(191);
        $formulario->createRow();
        
        $formulario->setFields("users_avatars.files_id", 'Avatar', 'files', [$info->files_id], 12);
        if($id > 0){
            $formulario->setPath('/usuarios/avatar/' . $id . '/');    
        }else{
            $formulario->setPath('/usuarios/avatar/{id}/');  
        }
        $formulario->setMax(1);
        $formulario->setAspectRatio(200, 200);
        $formulario->createRow();
        
        $formulario->setFields($table . ".active", 'Ativo', 'bool', $info->active, 12);
        $formulario->createRow();
        
        $formulario->createPanel('Informações Básicas');

        $formulario->setFields($table . ".password", 'Senha', 'password', '', 3, false);
        $formulario->setMaxLength(191);
        $formulario->setIgnoreEmpty(true);
        $formulario->setFields("repeat_password", 'Confirme a senha', 'password', '', 3, false);
        $formulario->setMaxLength(191);
        $formulario->createRow();

        $formulario->createPanel('Resetar Senha');

        return response()->json($formulario->getJson());

    }

    public function sex($sex)
    {   
        if($sex == 0){
            return 'Masculino';
        }else{
            return 'Feminino';
        }
    }

    public function listSite()
    {
        $table       = 'users';
        $filtro      = request('filter');
        $campos      = [$table . '.id', $table . '.name', $table . '.username', $table . '.birthday', $table . '.sex', $table . '.email', $table . '.active', 'users_avatars.files_id', 'files.folder', 'files.title'];
        $join        = [['users_avatars', 'users_avatars.users_id', '=', 'users.id'], ['files', 'files.id', '=', 'users_avatars.files_id']];
        $order      = request('orderBy');
        if(empty(request('orderBy'))){
            $order = 'id';
        }

        $listagem    = new ListagemController($table);
        $listagem->setFields    ($campos);
        $listagem->setRightJoin ($join);
        $listagem->setListFields('id', 'Id', 'id', true, '6%');
        $listagem->setListFields('name', 'Name', ['name', 'email', 'img' => ['folder', 'title']], true, false, false, false, 'main-data');
        $listagem->setListFields('username', 'Usuário', 'username', true, '170px');
        $listagem->setListFields('birthday', 'Nascimento', 'birthday', true, '150px', false, false,'', 'date');
        $listagem->setListFields('sex', 'Sexo', ['controller' => 'App\Http\Controllers\API\user\UserController', 'method' => 'sex', 'var' => 'sex'], true, '280px');
        $listagem->setListFields('active', 'Ativo', 'active', true, '110px');
        $listagem->setListFields('nibelActions', '<i class="fab fa-buffer"></i>', ['edit', 'delete'], false, '100px');
        $where['search'] = [['where' => [$table . '.users_status_id', 'LIKE', 1]]];
        if(!empty($filtro)){
            $where = [];
            if(isset($filtro['search'])){
                $where['search'] = [
                                    ['orWhere'    => [$table . '.name', 'LIKE', $filtro['search'] . '%']],
                                    ['orWhere'  => [$table . '.email', 'LIKE', $filtro['search'] . '%']],
                                ];
            }
        }
        $listagem->setWhere($where);

        $retorno  = $listagem->listagem(request('page'), request('pageSize'), $order, request('order'));
        return response()->json($retorno);        
    }

    public function list()
    {
        $table       = 'users';
        $filtro      = request('filter');
        $campos      = [$table . '.id', $table . '.name', $table . '.username', $table . '.birthday', $table . '.sex', $table . '.email', $table . '.active', 'users_avatars.files_id', 'files.folder', 'files.title'];
        $join        = [['users_avatars', 'users_avatars.users_id', '=', 'users.id'], ['files', 'files.id', '=', 'users_avatars.files_id']];
        $order      = request('orderBy');
        if(empty(request('orderBy'))){
            $order = 'id';
        }

        $listagem    = new ListagemController($table);
        $listagem->setFields    ($campos);
        $listagem->setRightJoin ($join);
        $listagem->setListFields('id', 'Id', 'id', true, '6%');
        $listagem->setListFields('name', 'Name', ['name', 'email', 'img' => ['folder', 'title']], true, false, false, false, 'main-data');
        $listagem->setListFields('username', 'Usuário', 'username', true, '170px');
        $listagem->setListFields('birthday', 'Nascimento', 'birthday', true, '150px', false, false,'', 'date');
        $listagem->setListFields('sex', 'Sexo', ['controller' => 'App\Http\Controllers\API\user\UserController', 'method' => 'sex', 'var' => 'sex'], true, '110px');
        $listagem->setListFields('active', 'Ativo', 'active', true, '110px');
        $listagem->setListFields('nibelActions', '<i class="fab fa-buffer"></i>', ['edit', 'delete'], false, '100px');
        $where['search'] = [['where' => [$table . '.users_status_id', 'LIKE', 1]]];
        if(!empty($filtro)){
            $where = [];
            if(isset($filtro['search'])){
                $where['search'] = [
                                    ['orWhere'    => [$table . '.name', 'LIKE', $filtro['search'] . '%']],
                                    ['orWhere'  => [$table . '.email', 'LIKE', $filtro['search'] . '%']],
                                ];
            }
        }
        $listagem->setWhere($where);

        $retorno  = $listagem->listagem(request('page'), request('pageSize'), $order, request('order'));
        return response()->json($retorno);        
    }

    public function avatar($user = 0) 
    { 
        $retorno = '';
        // echo 'holy fuck!'; die();
        if($user == 0){
            $user = Auth::id();
        }

        $avatars = \DB::table('users_avatars')->join('files', 'users_avatars.files_id', '=', 'files.id')
                                              ->where('users_avatars.users_id', $user)
                                              ->orderby('users_avatars.id', 'desc')
                                              ->get(array('files.title', 'files.folder'));

        if($avatars->count() > 0){
            foreach($avatars as $avatar){

                $retorno = \URL::to('/') . $avatar->folder . '/' . $avatar->title;

            } 
        }else{
            $retorno = \URL::to('/') . '/img/avatars/neutral.jpg';
        }

        return response()->json(['Avatar' => $retorno]); 
    } 
}