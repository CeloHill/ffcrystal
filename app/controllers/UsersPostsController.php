<?php
namespace App\Controllers;

use App\Init\Init;
use App\Users;
use App\Games;
use App\NowPlaying;
use App\controllers\UsersController;

class UsersPostsController extends UsersController
{

    public function index($username)
    {
        parent::profile($username);
        $usuario = $this->getUsuario();
        $jogando = $this->getNowPlaying();

        $this->setSite('titulo', 'Final Fantasy Crystal - Membros - ' . $username);
        $this->setSite('descricao', 'Membro ' . $username);
        $this->setSite('keywords', 'membros comunidade, ' . $username);

        $this->setBreadcrumbs(['title'=>'Posts na comunidade', 'url'=>$this->getSite('url') . 'membros/']);


        // print_r($retorno['games']);

        $_breadcrumbs = $this->getBreadcrumbs();
        
        $corpoProfile  = $this->view('users/posts', compact('usuario'));
        $body['site']  = $this->getSite(true);
        $body['html']  = $this->view('users/corpo-perfil', compact('usuario', 'corpoProfile', 'jogando'));
        $body['breadcrumbs'] = $_breadcrumbs;

        return $body;
    }

}