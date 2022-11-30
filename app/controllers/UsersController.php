<?php
namespace App\Controllers;

use App\Init\Init;
use App\Users;
use App\NowPlaying;
use App\Games;

class UsersController extends Init
{
    private $usuario = '';
    private $nowPlaying = '';

    public function setUsuario($usuario){
        $this->usuario = $usuario;
    }

    public function getUsuario(){
        return $this->usuario;
    }

    public function setNowPlaying($game){
        $this->nowPlaying = $game;
    }

    public function getNowPlaying(){
        return $this->nowPlaying;
    }

    public function login($id)
    {
        $user  = new Users();
        $exec  = $user->getUser($id);
        if(count($exec) > 0){
            $level                = $this->level($exec['exp']);
            $_SESSION["users_id"] = $exec['id'];
            $_SESSION["name"]     = $exec['name'];
            $_SESSION["system_users_id"]     = $exec['system_users_id'];
            $_SESSION["username"] = $exec['username'];
            $_SESSION["email"]    = $exec['email'];
            $_SESSION["exp"]      = $exec['exp'];
            $_SESSION["level"]    = $level['level'];
            $_SESSION["level_perc"] = intval(((($level['next'] - $level['prev']) > 0) ? (($exec['exp'] * 100)/$level['next']) : 0));
            $_SESSION["avatar"]   = (!empty($exec['avatar'])) ? $exec['avatar'] : (!empty($exec['google_avatar']) ? $exec['google_avatar'] : $this->getSite('url') . 'resources/images/no-image.png');
            $_SESSION["time"]     = time();
        }

        return true;
    }

    public function profile($username)
    {
        $user = new Users;
        $usuario = $user->getUser($username);
        $level   = $this->level($usuario['exp']);
        $usuario['level']      = $level['level'];
        $usuario['level_perc'] = intval(((($level['next'] - $level['prev']) > 0) ? (($usuario['exp'] * 100)/$level['next']) : 0));
        if(count($usuario) == 0 || empty($username)){
            if($_SERVER['HTTP_HOST'] == 'localhost'){
                header("Location: http://localhost/ffcrystal/");
            }else{
                header("Location: https://" . $_SERVER['HTTP_HOST'] . "/");
            }
        }
        $usuario['social'] = $user->getUserSocial($usuario['id']);
        $usuario['followers'] = $user->totalFollowers($usuario['id'])['total'];
        $usuario['following'] = $user->totalFollowing($usuario['id'])['total'];
        $nMod = new NowPlaying();
        $jogando = '';
        if(isset($nMod->get($usuario['id'])[0])){
            $jogando = $nMod->get($usuario['id'])[0];
        }

        $this->setNowPlaying($jogando);
        $this->setUsuario($usuario);
    }

    public function gainExp($exp)
    {
        if(isset($_SESSION['users_id'])){
            $user = new Users;
            $user->gainExp($exp);
            $_SESSION['exp'] = $_SESSION['exp'] + $exp;
            $level           = $this->level($_SESSION['exp']);
            $_SESSION["level"]    = $level['level'];
            $_SESSION["level_perc"]    = intval(((($level['next'] - $level['prev']) > 0) ? (($_SESSION['exp'] * 100)/$level['next']) : 0));
        }
    }

    public function level($exp)
    {
        $retorno['prev']  = 0;
        $retorno['level'] = 1;
        $retorno['next']  = 100;
        if($exp < 230 && $exp >= 100){
            $retorno['prev'] = 100;
            $retorno['level'] = 2;
            $retorno['next']  = 230;
        }elseif($exp < 350 && $exp >= 230){
            $retorno['prev'] = 230;
            $retorno['level'] = 3;
            $retorno['next']  = 350;
        }elseif($exp < 600 && $exp >= 350){
            $retorno['prev'] = 350;
            $retorno['level'] = 4;
            $retorno['next']  = 600;
        }elseif($exp < 800 && $exp >= 650){
            $retorno['prev'] = 600;
            $retorno['level'] = 5;
            $retorno['next']  = 800;
        }elseif($exp < 1100 && $exp >= 800){
            $retorno['prev'] = 800;
            $retorno['level'] = 6;
            $retorno['next']  = 1100;
        }elseif($exp < 1450 && $exp >= 1100){
            $retorno['prev'] = 1100;
            $retorno['level'] = 7;
            $retorno['next']  = 1450;
        }elseif($exp < 1850 && $exp >= 1450){
            $retorno['prev'] = 1450;
            $retorno['level'] = 8;
            $retorno['next']  = 1850;
        }elseif($exp < 2400 && $exp >= 1850){
            $retorno['prev'] = 1850;
            $retorno['level'] = 9;
            $retorno['next']  = 2400;
        }elseif($exp < 3000 && $exp >= 2400){
            $retorno['prev'] = 2400;
            $retorno['level'] = 10;
            $retorno['next']  = 3000;
        }elseif($exp > 3000){
            $retorno['prev'] = 3000;
            $retorno['level'] = 11;
            $retorno['next']  = 300000;
        }

        return $retorno;
    }

    public function logout(){
        $_SESSION["users_id"] = '';
        $_SESSION["name"]     = '';
        $_SESSION["username"] = '';
        $_SESSION["email"]    = '';
        $_SESSION["avatar"]   = '';
        $_SESSION["time"]     = '';
        session_destroy();

        if($_SERVER['HTTP_HOST'] == 'localhost'){
            header("Location: http://localhost/ffcrystal/");
        }else{
            header("Location: https://" . $_SERVER['HTTP_HOST'] . "/");
        }
    }

    public function list(){
        $this->setSite('titulo', 'Save Crystal - Membros');
        $this->setSite('descricao', 'Lista de membros da comunicadade da Save Crystal.');
        $this->setSite('keywords', 'final fantasy, guides, análises, preços, promoção, square enix, final fantasy series, final fantasy vii, final fantasy viii remake, lista de games');

        $this->setBreadcrumbs(['title'=>'Games', 'url'=>$this->getSite('url')  . 'games/']);
        $this->setBreadcrumbs(['title'=>'Membros', 'url'=>$this->getSite('url')  . 'games/membros/']);

        $_breadcrumbs = $this->getBreadcrumbs();

        $users_model = new Users();
        $users = $users_model->getUsers();

        // print_r($corpoListaBlock); die();
        $body['site']    = $this->getSite(true);
        $body['html']    = $this->view('users/corpo-lista', compact('users', 'users_model'));
        $body['breadcrumbs'] = $_breadcrumbs;

        return $body;
    }
}