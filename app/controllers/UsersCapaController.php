<?php
namespace App\Controllers;

use App\Init\Init;
use App\Users;
use App\NowPlaying;
use App\controllers\UsersController;

class UsersCapaController extends UsersController
{

    public function capa($username)
    {
        parent::profile($username);
        $usuario = $this->getUsuario();
        $jogando = $this->getNowPlaying();
        $this->setSite('titulo', 'Save Crystal - Membros - ' . $username);
        $this->setSite('descricao', 'Membro ' . $username);
        $this->setSite('keywords', 'membros comunidade, ' . $username);

        $this->setBreadcrumbs(['title'=>'Membros', 'url'=>$this->getSite('url') . 'membros/']);

        $uMod  = new Users();
        $following = (isset($_SESSION['id']) ? $uMod->checkUserFollowing($usuario['id']) : false);
        $retorno['listas'] = $uMod->getUsersGamesLists('*', $usuario['id'], 15);
        foreach($retorno['listas'] as $key => $lista){
            $retorno['games'][$lista['games_id']]['title']    = $lista['title'];
            $retorno['games'][$lista['games_id']]['url']      = $lista['url'];
            $retorno['games'][$lista['games_id']]['id']       = $lista['games_id'];
            $retorno['games'][$lista['games_id']]['listas'][] = $lista['users_games_lists_id'];
            $retorno['games'][$lista['games_id']]['capa']     = ($lista['poster'] > 0) ? $this->miniatura($lista['poster'], 200, 280) : '';
        }

        $_breadcrumbs = $this->getBreadcrumbs();
        
        $corpoProfile  = $this->view('users/profile', compact('usuario', 'retorno'));
        $body['site']  = $this->getSite(true);
        $body['html']  = $this->view('users/corpo-perfil', compact('usuario', 'corpoProfile', 'jogando', 'following'));
        $body['breadcrumbs'] = $_breadcrumbs;

        return $body;
    }

}